<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Service sinkronisasi FPB (Form Permintaan Biaya) langsung dari Lotus IMAP & Domino Web
 * ke tabel mandiri Snipe-IT (st76_bm_fpb_maintenance_queue), independen dari WP/BMKB.
 */
class BmFpbSyncService
{
    public const TABLE = 'bm_fpb_maintenance_queue';

    private string $imapHost;
    private int $imapPort;
    private string $imapUser;
    private string $imapPass;
    private string $dominoHost;
    private string $dominoUser;
    private string $dominoPass;
    private int $timeout;

    public function __construct()
    {
        $this->imapHost   = (string) env('BM_FPB_IMAP_HOST', '172.16.2.24');
        $this->imapPort   = (int) env('BM_FPB_IMAP_PORT', 993);
        $this->imapUser   = (string) env('BM_FPB_IMAP_USER', 'bakhtiyar');
        $this->imapPass   = (string) env('BM_FPB_IMAP_PASS', 'PapaRomeo!123');
        $this->dominoHost = rtrim((string) env('BM_FPB_DOMINO_HOST', 'https://wf.royalcorp.co.id'), '/');
        $this->dominoUser = (string) env('BM_FPB_DOMINO_USER', 'bakhtiyar');
        $this->dominoPass = (string) env('BM_FPB_DOMINO_PASS', 'PapaRomeo!123');
        $this->timeout    = (int) env('BM_FPB_TIMEOUT', 15);
    }

    /**
     * Pastikan tabel antrean FPB tersedia di database Snipe-IT (prefix st76_).
     */
    public static function ensureTable(): void
    {
        if (Schema::hasTable(self::TABLE)) {
            return;
        }

        $prefix = DB::getTablePrefix();
        $fullTable = $prefix . self::TABLE;

        DB::statement("
            CREATE TABLE IF NOT EXISTS `{$fullTable}` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `fpb_no` VARCHAR(64) NOT NULL,
                `item_no` INT NOT NULL DEFAULT 1,
                `tanggal` DATE NOT NULL,
                `cabang` VARCHAR(100) NOT NULL,
                `department` VARCHAR(100) NULL DEFAULT NULL,
                `uraian_barang` TEXT NOT NULL,
                `tujuan` TEXT NULL DEFAULT NULL,
                `qty` DECIMAL(10,2) NOT NULL DEFAULT 1.00,
                `satuan` VARCHAR(32) NOT NULL DEFAULT 'PCS',
                `biaya_item` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                `biaya_fpb_total` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                `status_workflow` VARCHAR(64) NOT NULL DEFAULT 'Closed',
                `posted_by` VARCHAR(120) NULL DEFAULT NULL,
                `pic` VARCHAR(120) NULL DEFAULT NULL,
                `domino_url` TEXT NULL DEFAULT NULL,
                `matched_category` VARCHAR(50) NULL DEFAULT NULL,
                `matched_keywords` VARCHAR(255) NULL DEFAULT NULL,
                `status` VARCHAR(32) NOT NULL DEFAULT 'pending',
                `asset_id` INT UNSIGNED NULL DEFAULT NULL,
                `maintenance_id` INT UNSIGNED NULL DEFAULT NULL,
                `catatan_admin` TEXT NULL DEFAULT NULL,
                `confirmed_by` INT UNSIGNED NULL DEFAULT NULL,
                `confirmed_at` DATETIME NULL DEFAULT NULL,
                `synced_at` DATETIME NOT NULL,
                `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uk_fpb_item` (`fpb_no`, `item_no`),
                KEY `idx_status` (`status`),
                KEY `idx_cabang` (`cabang`),
                KEY `idx_tanggal` (`tanggal`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    /**
     * Jalankan sinkronisasi email FPB dari Lotus IMAP + detail Domino Web.
     *
     * @param int $daysBack Rentang hari ke belakang untuk pemeriksaan email (default 45 hari)
     * @param int $maxEmails Maksimal email FPB yang diperiksa dalam satu kali jalan
     * @return array
     */
    public function sync(int $daysBack = 45, int $maxEmails = 120): array
    {
        self::ensureTable();

        $ctx = stream_context_create([
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true,
            ],
        ]);

        $fp = @stream_socket_client(
            "ssl://{$this->imapHost}:{$this->imapPort}",
            $errno,
            $errstr,
            $this->timeout,
            STREAM_CLIENT_CONNECT,
            $ctx
        );

        if (! $fp) {
            return [
                'success' => false,
                'message' => "Gagal konek IMAP {$this->imapHost}:{$this->imapPort} ({$errstr} - {$errno})",
            ];
        }

        fgets($fp, 2048); // banner

        $cleanUser = str_replace(["\r", "\n"], '', $this->imapUser);
        $cleanPass = addcslashes(str_replace(["\r", "\n"], '', $this->imapPass), '"\\');

        $loginResp = $this->socketSendCmd($fp, 'F01', "LOGIN \"{$cleanUser}\" \"{$cleanPass}\"");
        if (strpos($loginResp, 'F01 OK') === false) {
            fclose($fp);
            return [
                'success' => false,
                'message' => 'Login IMAP Lotus gagal: ' . trim($loginResp),
            ];
        }

        $selectResp = $this->socketSendCmd($fp, 'F02', 'SELECT INBOX');
        if (strpos($selectResp, 'F02 OK') === false) {
            $this->socketSendCmd($fp, 'F99', 'LOGOUT');
            fclose($fp);
            return [
                'success' => false,
                'message' => 'Gagal memilih folder INBOX IMAP.',
            ];
        }

        $searchResp = $this->socketSendCmd($fp, 'F03', 'SEARCH SUBJECT "FPB"');
        $msgIds = [];
        if (preg_match('/\* SEARCH\s+(.*)/i', $searchResp, $sm)) {
            foreach (explode(' ', trim($sm[1])) as $p) {
                $p = trim($p);
                if (is_numeric($p)) {
                    $msgIds[] = (int) $p;
                }
            }
        }

        if (empty($msgIds)) {
            $this->socketSendCmd($fp, 'F99', 'LOGOUT');
            fclose($fp);
            return [
                'success'         => true,
                'inspected'       => 0,
                'matched_items'   => 0,
                'inserted'        => 0,
                'updated'         => 0,
                'skipped_non_it'  => 0,
                'message'         => 'Tidak ada email FPB ditemukan di INBOX.',
            ];
        }

        rsort($msgIds); // terbaru dulu

        $cutoffTs       = strtotime("-{$daysBack} days");
        $inspected      = 0;
        $matchedItems   = 0;
        $inserted       = 0;
        $updated        = 0;
        $skippedNonIt   = 0;
        $processedCodes = [];
        $logs           = [];
        $tagCounter     = 10;

        $ch = curl_init();

        foreach ($msgIds as $msgId) {
            if ($inspected >= $maxEmails) {
                break;
            }

            $hdrResp = $this->socketSendCmd($fp, 'H' . ($tagCounter++), "FETCH {$msgId} (BODY.PEEK[HEADER.FIELDS (SUBJECT DATE)])");
            $inspected++;

            // Gabungkan folded header lines (RFC 5322)
            $unfoldedHdr = preg_replace("/\r?\n[ \t]+/", ' ', $hdrResp);

            if (! preg_match('/FPB-[A-Z0-9]+-\d{4}-\d{4}/i', $unfoldedHdr, $mCode)) {
                continue;
            }
            $fpbCode = strtoupper($mCode[0]);

            // Cek batas tanggal email (karena $msgIds urut terbaru -> lama, stop bila sudah melewati rentang hari)
            if (preg_match('/Date:\s*([^\r\n]+)/i', $unfoldedHdr, $mDate)) {
                $mailTs = strtotime(trim($mDate[1]));
                if ($mailTs && $mailTs < $cutoffTs) {
                    continue;
                }
            }

            if (isset($processedCodes[$fpbCode])) {
                continue;
            }

            $bodyResp = $this->socketSendCmd($fp, 'B' . ($tagCounter++), "FETCH {$msgId} (BODY.PEEK[TEXT])");
            $decodedBody = quoted_printable_decode($bodyResp);

            $dominoUrl = '';
            if (preg_match('#https://wf\.royalcorp\.co\.id/[^\s"\'<>]+#i', $decodedBody, $mUrl)) {
                $dominoUrl = rtrim($mUrl[0], '=');
            }
            if ($dominoUrl === '') {
                continue;
            }

            $processedCodes[$fpbCode] = true;

            $detail = $this->fetchDominoDetail($dominoUrl, $fpbCode, $ch);
            if (! $detail) {
                continue;
            }

            $items = $detail['items_array'] ?? [];
            if (empty($items)) {
                $items = [[
                    'no'      => 1,
                    'nama'    => $detail['uraian_barang'],
                    'qty'     => (string) $detail['qty'],
                    'sat'     => $detail['satuan'],
                    'tujuan'  => '',
                    'nominal' => (string) $detail['biaya_total'],
                ]];
            }

            foreach ($items as $idx => $it) {
                $itemNo = is_numeric($it['no'] ?? null) ? (int) $it['no'] : ($idx + 1);
                $nama   = trim((string) ($it['nama'] ?? ''));
                $tujuan = trim((string) ($it['tujuan'] ?? ''));

                if ($nama === '' && $tujuan === '') {
                    continue;
                }

                $match = self::classifyMaintenanceCandidate($nama, $tujuan);
                if (! $match['is_candidate']) {
                    $skippedNonIt++;
                    continue;
                }

                $matchedItems++;
                $biayaItem = $this->parseIndonesianAmount((string) ($it['nominal'] ?? ''), (float) $detail['biaya_total'], count($items));
                $qtyVal    = is_numeric(str_replace(',', '.', (string) ($it['qty'] ?? '1')))
                    ? (float) str_replace(',', '.', (string) ($it['qty'] ?? '1'))
                    : 1.0;

                $res = $this->upsertQueueItem([
                    'fpb_no'           => $fpbCode,
                    'item_no'          => $itemNo,
                    'tanggal'          => $detail['tanggal'],
                    'cabang'           => $detail['cabang'],
                    'department'       => $detail['department'],
                    'uraian_barang'    => $nama,
                    'tujuan'           => $tujuan,
                    'qty'              => $qtyVal > 0 ? $qtyVal : 1.0,
                    'satuan'           => trim((string) ($it['sat'] ?? 'PCS')) ?: 'PCS',
                    'biaya_item'       => $biayaItem,
                    'biaya_fpb_total'  => (float) $detail['biaya_total'],
                    'status_workflow'  => $detail['status_workflow'],
                    'posted_by'        => $detail['posted_by'],
                    'pic'              => $detail['pic'],
                    'domino_url'       => $dominoUrl,
                    'matched_category' => $match['category'],
                    'matched_keywords' => implode(', ', $match['keywords']),
                ]);

                if ($res === 'inserted') {
                    $inserted++;
                } elseif ($res === 'updated') {
                    $updated++;
                }

                $logs[] = [
                    'fpb_no'   => $fpbCode,
                    'item_no'  => $itemNo,
                    'cabang'   => $detail['cabang'],
                    'uraian'   => $nama,
                    'category' => $match['category'],
                    'biaya'    => $biayaItem,
                    'action'   => $res,
                ];
            }
        }

        curl_close($ch);
        $this->socketSendCmd($fp, 'F99', 'LOGOUT');
        fclose($fp);

        return [
            'success'        => true,
            'inspected'      => $inspected,
            'matched_items'  => $matchedItems,
            'inserted'       => $inserted,
            'updated'        => $updated,
            'skipped_non_it' => $skippedNonIt,
            'logs'           => $logs,
            'message'        => "Sync selesai: {$inspected} email diperiksa, {$matchedItems} item perbaikan terdeteksi ({$inserted} baru, {$updated} diperbarui, {$skippedNonIt} non-maintenance dilewati).",
        ];
    }

    /**
     * Klasifikasi apakah item FPB adalah kandidat perbaikan/maintenance perangkat IT.
     */
    public static function classifyMaintenanceCandidate(string $nama, string $tujuan): array
    {
        $haystack = mb_strtolower(trim($nama . ' ' . $tujuan));

        // 1. Kata kunci aksi perbaikan / servis / penggantian komponen
        $repairKeywords = [
            'service', 'servis', 'perbaikan', 'perbaiki', 'reparasi', 'maintenance',
            'ganti', 'penggantian', 'mengganti', 'cleaning', 'reset bios', 'reset',
            'troubleshoot', 'rusak', 'mati total', 'hang', 'error', 'jasa',
            'printerhead', 'printhead', 'print head', 'mainboard', 'motherboard',
            'power supply', 'adaptor', 'adapter', 'baterai', 'battery',
            'keyboard', 'lcd', 'layar', 'ssd', 'ram', 'harddisk', 'hdd',
            'fan', 'cooler', 'roller', 'fuser', 'head printer', 'sparepart',
            'upgrade', 'pasang', 'bongkar',
        ];

        // 2. Kata kunci perangkat keras IT
        $deviceMap = [
            'PRINTER'   => ['printer', 'printhead', 'printerhead', 'head printer', 'epson', 'canon', 'brother', 'lq310', 'lq-310', 'l310', 'l3110', 'l3210', 'l120', 'l121', 'zebra', 'dot matrix', 'barcode printer', 'laserjet'],
            'LAPTOP'    => ['laptop', 'notebook', 'thinkpad', 'ideapad', 'vivobook', 'macbook'],
            'PC'        => ['pc ', ' pc', 'komputer', 'computer', 'cpu', 'desktop', 'rakitan', 'kasir', 'all in one', 'aio'],
            'MONITOR'   => ['monitor', 'led monitor', 'lcd monitor'],
            'UPS'       => ['ups ', ' ups', 'apc', 'prolink', 'ica ups', 'baterai ups'],
            'PROYEKTOR' => ['proyektor', 'projector', 'infocus', 'benq'],
            'SCANNER'   => ['scanner', 'scaner', 'barcode scanner'],
            'CCTV'      => ['cctv', 'nvr', 'dvr', 'kamera cctv', 'hikvision', 'dahua'],
            'JARINGAN'  => ['mikrotik', 'router', 'switch', 'access point', 'unifi', 'wifi', 'ruijie', 'htb', 'rack', 'panel jaringan', 'mesin absen', 'fingerprint'],
        ];

        // 3. Pengecualian item rutin habis pakai / non-perbaikan (kecuali eksplisit ada kata servis/perbaikan)
        $hardExclude = [
            'kertas hvs', 'kertas a4', 'kertas f4', 'thermal paper', 'struk',
            'tinta ', 'toner ', 'pita ', 'ribbon ', 'cartridge tinta',
            'internet', 'indihome', 'biznet', 'telkom', 'pulsa', 'paket data',
            'token listrik', 'materai', 'atk ', 'bolpoin', 'map ', 'amplop',
            'ongkir', 'ekspedisi', 'perjalanan dinas', 'bbm', 'bensin', 'tol ',
        ];

        $matchedRepair = [];
        foreach ($repairKeywords as $kw) {
            if (str_contains($haystack, $kw)) {
                $matchedRepair[] = $kw;
            }
        }

        $matchedDevice = [];
        $detectedCategory = null;
        foreach ($deviceMap as $cat => $kws) {
            foreach ($kws as $kw) {
                if (str_contains($haystack, $kw)) {
                    $matchedDevice[] = trim($kw);
                    if ($detectedCategory === null) {
                        $detectedCategory = $cat;
                    }
                }
            }
        }

        // Cek pengecualian jika bukan servis/perbaikan langsung
        $strongRepair = array_intersect($matchedRepair, ['service', 'servis', 'perbaikan', 'perbaiki', 'reparasi', 'maintenance', 'cleaning', 'troubleshoot', 'rusak', 'reset bios', 'printerhead', 'printhead', 'print head', 'head printer']);
        if (empty($strongRepair)) {
            foreach ($hardExclude as $ex) {
                if (str_contains($haystack, $ex)) {
                    return [
                        'is_candidate' => false,
                        'category'     => null,
                        'keywords'     => [],
                    ];
                }
            }
        }

        // Syarat masuk antrean:
        // (Ada kata perangkat IT + kata perbaikan/komponen) ATAU (ada kata servis/perbaikan spesifik perangkat)
        $isCandidate = (! empty($matchedDevice) && ! empty($matchedRepair))
            || ! empty(array_intersect($matchedRepair, ['printerhead', 'printhead', 'print head', 'head printer', 'reset bios']))
            || (! empty($matchedDevice) && in_array($detectedCategory, ['PRINTER', 'PC', 'LAPTOP', 'UPS', 'PROYEKTOR'], true) && str_contains($haystack, 'inventaris'));

        return [
            'is_candidate' => $isCandidate,
            'category'     => $detectedCategory ?? 'HARDWARE',
            'keywords'     => array_values(array_unique(array_merge($matchedDevice, $matchedRepair))),
        ];
    }

    /**
     * Simpan atau perbarui item antrean FPB tanpa menimpa status konfirmasi admin.
     */
    private function upsertQueueItem(array $data): string
    {
        $existing = DB::table(self::TABLE)
            ->where('fpb_no', $data['fpb_no'])
            ->where('item_no', $data['item_no'])
            ->first();

        $now = date('Y-m-d H:i:s');

        if ($existing) {
            DB::table(self::TABLE)
                ->where('id', $existing->id)
                ->update([
                    'tanggal'          => $data['tanggal'],
                    'cabang'           => $data['cabang'],
                    'department'       => $data['department'],
                    'uraian_barang'    => $data['uraian_barang'],
                    'tujuan'           => $data['tujuan'],
                    'qty'              => $data['qty'],
                    'satuan'           => $data['satuan'],
                    'biaya_item'       => $data['biaya_item'],
                    'biaya_fpb_total'  => $data['biaya_fpb_total'],
                    'status_workflow'  => $data['status_workflow'],
                    'posted_by'        => $data['posted_by'],
                    'pic'              => $data['pic'],
                    'domino_url'       => $data['domino_url'],
                    'matched_category' => $data['matched_category'],
                    'matched_keywords' => $data['matched_keywords'],
                    'synced_at'        => $now,
                    'updated_at'       => $now,
                ]);
            return 'updated';
        }

        // Cek apakah FPB ini sebelumnya sudah pernah diinput manual ke st76_maintenances
        $alreadyInMaint = DB::table('maintenances')
            ->whereNull('deleted_at')
            ->where(function ($q) use ($data) {
                $q->where('name', 'like', '%' . $data['fpb_no'] . '%')
                  ->orWhere('notes', 'like', '%' . $data['fpb_no'] . '%');
            })
            ->first();

        $status        = $alreadyInMaint ? 'recorded' : 'pending';
        $assetId       = $alreadyInMaint ? $alreadyInMaint->asset_id : null;
        $maintenanceId = $alreadyInMaint ? $alreadyInMaint->id : null;

        DB::table(self::TABLE)->insert([
            'fpb_no'           => $data['fpb_no'],
            'item_no'          => $data['item_no'],
            'tanggal'          => $data['tanggal'],
            'cabang'           => $data['cabang'],
            'department'       => $data['department'],
            'uraian_barang'    => $data['uraian_barang'],
            'tujuan'           => $data['tujuan'],
            'qty'              => $data['qty'],
            'satuan'           => $data['satuan'],
            'biaya_item'       => $data['biaya_item'],
            'biaya_fpb_total'  => $data['biaya_fpb_total'],
            'status_workflow'  => $data['status_workflow'],
            'posted_by'        => $data['posted_by'],
            'pic'              => $data['pic'],
            'domino_url'       => $data['domino_url'],
            'matched_category' => $data['matched_category'],
            'matched_keywords' => $data['matched_keywords'],
            'status'           => $status,
            'asset_id'         => $assetId,
            'maintenance_id'   => $maintenanceId,
            'synced_at'        => $now,
            'created_at'       => $now,
            'updated_at'       => $now,
        ]);

        return 'inserted';
    }

    /**
     * Scrape halaman dokumen FPB pada Domino Web (wf.royalcorp.co.id).
     */
    public function fetchDominoDetail(string $url, string $fpbCode, $curlHandle = null): ?array
    {
        $parsedTarget  = parse_url($url);
        $parsedAllowed = parse_url($this->dominoHost);

        if (
            empty($parsedTarget['host']) ||
            empty($parsedAllowed['host']) ||
            strtolower($parsedTarget['host']) !== strtolower($parsedAllowed['host'])
        ) {
            return null;
        }

        $ch = $curlHandle ?: curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD        => "{$this->dominoUser}:{$this->dominoPass}",
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_TIMEOUT        => $this->timeout,
        ]);

        $html     = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (! $curlHandle) {
            curl_close($ch);
        }

        if ($httpCode !== 200 || empty($html)) {
            Log::warning("BmFpbSyncService Domino fetch failed ({$httpCode}) for {$fpbCode}");
            return null;
        }

        $clean = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $html);
        $clean = preg_replace('/<style\b[^>]*>(.*?)<\/style>/is', '', $clean);
        $cleanText = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($clean), ENT_QUOTES, 'UTF-8')));

        $tglPengajuan = date('Y-m-d');
        if (preg_match('/Tgl Pengajuan\s*:\s*([0-9A-Za-z\-\/]+)/i', $cleanText, $mt)) {
            $parsedTgl = strtotime(trim($mt[1]));
            if ($parsedTgl) {
                $tglPengajuan = date('Y-m-d', $parsedTgl);
            }
        }

        $cabang = 'Bestari Pusat';
        if (preg_match('/Cabang\s*:\s*([A-Za-z0-9\s]+?)(?:Department|Status|Tgl|Nomor|$)/i', $cleanText, $mc)) {
            $cabang = $this->normalizeCabang(trim($mc[1]));
        }

        $dept = 'MIS / IT';
        if (preg_match('/Department Pembuat\s*:\s*([A-Za-z0-9\s\&\/]+?)(?:Bagian|Department|Cabang|Status|$)/i', $cleanText, $mdp)) {
            $dept = trim($mdp[1]);
        } elseif (preg_match('/Department Penerima\s*:\s*([A-Za-z0-9\s\&\/]+?)(?:Department|Cabang|Status|$)/i', $cleanText, $md)) {
            $dept = trim($md[1]);
        }

        $postedBy = '';
        if (preg_match('/Document Posted by\s+([^,]+)/i', $cleanText, $mp)) {
            $postedBy = trim($mp[1]);
        }

        $pic = '';
        if (preg_match('/Nama PIC\s*:\s*([A-Za-z0-9\s\.]+?)(?:Nama Atasan|Department|$)/i', $cleanText, $mpic)) {
            $pic = trim($mpic[1]);
        }

        $dom = new DOMDocument();
        @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
        $xpath = new DOMXPath($dom);

        $capturing = false;
        $items     = [];
        $itemNames = [];
        $totalQty  = 0;

        foreach ($xpath->query('//tr') as $r) {
            $text = trim(preg_replace('/\s+/', ' ', $r->textContent));
            if (stripos($text, 'ITEM DIAJUKAN') !== false && stripos($text, 'NOMINAL BIAYA') !== false) {
                $capturing = true;
                continue;
            }
            if ($capturing && stripos($text, 'TOTAL BIAYA') !== false) {
                break;
            }
            if ($capturing) {
                $tds = $xpath->query('.//td', $r);
                if ($tds->length >= 6) {
                    $itemNo  = trim($tds->item(0)->textContent);
                    $nama    = trim(preg_replace('/\s+/', ' ', $tds->item(1)->textContent));
                    $qtyStr  = trim($tds->item(2)->textContent);
                    $sat     = trim($tds->item(3)->textContent);
                    $tujuan  = trim(preg_replace('/\s+/', ' ', $tds->item(4)->textContent));
                    $nomStr  = $tds->length >= 7 ? trim($tds->item(6)->textContent) : '';

                    if ($nama !== '' && $itemNo !== '') {
                        $items[] = [
                            'no'      => $itemNo,
                            'nama'    => $nama,
                            'qty'     => $qtyStr,
                            'sat'     => $sat,
                            'tujuan'  => $tujuan,
                            'nominal' => $nomStr,
                        ];
                        $itemNames[] = $nama;
                        $totalQty += (float) str_replace(',', '.', $qtyStr);
                    }
                }
            }
        }

        $totalBiaya = 0.0;
        if (preg_match('/TOTAL BIAYA\s*(?:Rp\.?|Rp)?\s*([0-9\.\,]+)/i', $cleanText, $mtot)) {
            $totalBiaya = $this->parseIndonesianAmount($mtot[1], 0.0, 1);
        }

        $status = 'Closed';
        if (preg_match('/Status Workflow\s*:\s*([A-Za-z0-9\s]+?)(?:FORM|Perusahaan|Tgl|Nomor|Cabang|$)/i', $cleanText, $ms)) {
            $status = trim($ms[1]);
        }

        return [
            'fpb_no'          => $fpbCode,
            'tanggal'         => $tglPengajuan,
            'cabang'          => $cabang,
            'department'      => $dept,
            'uraian_barang'   => ! empty($itemNames) ? implode(', ', $itemNames) : 'Pengajuan Biaya IT',
            'qty'             => $totalQty > 0 ? $totalQty : 1.0,
            'satuan'          => ! empty($items[0]['sat']) ? $items[0]['sat'] : 'PCS',
            'biaya_total'     => $totalBiaya,
            'status_workflow' => $status,
            'posted_by'       => $postedBy,
            'pic'             => $pic,
            'items_array'     => $items,
        ];
    }

    private function normalizeCabang(string $raw): string
    {
        $u = strtoupper($raw);
        if (str_contains($u, 'PUSAT') || str_contains($u, 'KRIAN') || str_contains($u, 'SURABAYA') || str_contains($u, 'SBY')) {
            return 'Bestari Pusat';
        }
        if (str_contains($u, 'YOGYA') || str_contains($u, 'JOGJA')) {
            return 'BM Yogya';
        }
        if (str_contains($u, 'MAKAS')) {
            return 'Bestari Makasar';
        }
        if (str_contains($u, 'MANADO')) {
            return 'CAM Manado';
        }
        if (str_contains($u, 'KEDIRI')) {
            return 'BM Kediri';
        }
        if (str_contains($u, 'JEMBER')) {
            return 'BM Jember';
        }
        if (str_contains($u, 'BALI')) {
            return 'BM Bali';
        }
        if (str_contains($u, 'SAMARINDA')) {
            return 'BM Samarinda';
        }
        return ucwords(strtolower($raw));
    }

    private function parseIndonesianAmount(string $raw, float $fallbackTotal, int $itemCount): float
    {
        $clean = preg_replace('/[^0-9\.,]/', '', $raw);
        if ($clean === '') {
            return $itemCount === 1 ? $fallbackTotal : 0.0;
        }
        // Format Indonesia: "Rp 475.000,00" -> hilangkan pemisah ribuan ".", ubah "," jadi "."
        if (str_contains($clean, ',')) {
            $clean = str_replace('.', '', $clean);
            $clean = str_replace(',', '.', $clean);
        } else {
            // Jika hanya titik ribuan misal "475.000"
            $clean = str_replace('.', '', $clean);
        }
        return (float) $clean;
    }

    private function socketSendCmd($fp, string $tag, string $cmd, int $timeoutSec = 10): string
    {
        if (! is_resource($fp)) {
            return '';
        }
        stream_set_timeout($fp, $timeoutSec);
        fwrite($fp, "{$tag} {$cmd}\r\n");
        $res = '';
        while (! feof($fp)) {
            $line = fgets($fp, 2048);
            if ($line === false) {
                $meta = stream_get_meta_data($fp);
                if (! empty($meta['timed_out'])) {
                    break;
                }
                break;
            }
            $res .= $line;
            if (
                strpos($line, "{$tag} OK") !== false ||
                strpos($line, "{$tag} NO") !== false ||
                strpos($line, "{$tag} BAD") !== false
            ) {
                break;
            }
        }
        return $res;
    }
}
