<?php

namespace App\Http\Controllers;

use App\Models\Actionlog;
use App\Models\Asset;
use App\Models\Company;
use App\Models\Location;
use App\Models\Maintenance;
use App\Models\User;
use App\Services\BmHeskTicketingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class AnnualCleaningController extends Controller
{
    public const TABLE = 'bm_annual_cleanings';
    public const SETTINGS_TABLE = 'bm_annual_cleaning_settings';

    public const DEFAULT_CATEGORY_MAP = [
        'cctv'     => [16],
        'komputer' => [2, 15],
        'printer'  => [7, 8, 9, 25, 10, 11],
        'server'   => [24, 6],
    ];

    public const GROUP_LABELS = [
        'cctv'     => 'CCTV',
        'komputer' => 'Komputer (PC / Laptop)',
        'printer'  => 'Printer & Scanner',
        'server'   => 'Server & NVR',
    ];

    public const QUARTER_MONTHS = [
        'Q1' => ['start' => '01-01', 'end' => '03-31', 'label' => 'Q1 (Jan–Mar)'],
        'Q2' => ['start' => '04-01', 'end' => '06-30', 'label' => 'Q2 (Apr–Jun)'],
        'Q3' => ['start' => '07-01', 'end' => '09-30', 'label' => 'Q3 (Jul–Sep)'],
        'Q4' => ['start' => '10-01', 'end' => '12-31', 'label' => 'Q4 (Okt–Des)'],
    ];

    protected BmHeskTicketingService $hesk;

    public function __construct(BmHeskTicketingService $hesk)
    {
        $this->hesk = $hesk;
    }

    /**
     * Pastikan tabel modul cleaning tahunan & pengaturannya tersedia (prefix st76_).
     */
    public static function ensureTables(): void
    {
        $prefix = DB::getTablePrefix();

        if (!Schema::hasTable(self::TABLE)) {
            $full = $prefix . self::TABLE;
            DB::statement("
                CREATE TABLE IF NOT EXISTS `{$full}` (
                    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                    `tahun` SMALLINT UNSIGNED NOT NULL,
                    `kuartal_target` ENUM('Q1','Q2','Q3','Q4') NOT NULL DEFAULT 'Q1',
                    `asset_id` INT UNSIGNED NOT NULL,
                    `device_group` VARCHAR(32) NOT NULL DEFAULT 'komputer',
                    `status` VARCHAR(24) NOT NULL DEFAULT 'pending',
                    `tanggal_rencana` DATE NULL DEFAULT NULL,
                    `tanggal_pelaksanaan` DATE NULL DEFAULT NULL,
                    `staf_id` INT UNSIGNED NULL DEFAULT NULL,
                    `staf_nama` VARCHAR(120) NULL DEFAULT NULL,
                    `atasan_id` INT UNSIGNED NULL DEFAULT NULL,
                    `atasan_nama` VARCHAR(120) NULL DEFAULT NULL,
                    `kondisi` VARCHAR(100) NOT NULL DEFAULT 'Belum Pengecekan',
                    `checklist_json` LONGTEXT NULL DEFAULT NULL,
                    `catatan` TEXT NULL DEFAULT NULL,
                    `reply_message` TEXT NULL DEFAULT NULL,
                    `foto_before` VARCHAR(255) NULL DEFAULT NULL,
                    `foto_after` VARCHAR(255) NULL DEFAULT NULL,
                    `maintenance_id` INT UNSIGNED NULL DEFAULT NULL,
                    `hesk_ticket_id` INT UNSIGNED NULL DEFAULT NULL,
                    `hesk_trackid` VARCHAR(20) NULL DEFAULT NULL,
                    `hesk_category_id` SMALLINT UNSIGNED NULL DEFAULT NULL,
                    `hesk_owner_id` SMALLINT UNSIGNED NULL DEFAULT 0,
                    `hesk_due_date` DATETIME NULL DEFAULT NULL,
                    `hesk_ticket_status` TINYINT UNSIGNED NULL DEFAULT NULL,
                    `hesk_ticket_created_at` DATETIME NULL DEFAULT NULL,
                    `hesk_reply_id` INT UNSIGNED NULL DEFAULT NULL,
                    `hesk_resolved_at` DATETIME NULL DEFAULT NULL,
                    `hesk_last_synced_at` DATETIME NULL DEFAULT NULL,
                    `created_by` INT UNSIGNED NULL DEFAULT NULL,
                    `updated_by` INT UNSIGNED NULL DEFAULT NULL,
                    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uniq_annual_asset` (`tahun`, `asset_id`),
                    KEY `idx_tahun_kuartal_status` (`tahun`, `kuartal_target`, `status`),
                    KEY `idx_tanggal_pelaksanaan` (`tanggal_pelaksanaan`),
                    KEY `idx_hesk_trackid` (`hesk_trackid`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        }

        if (!Schema::hasTable(self::SETTINGS_TABLE)) {
            $fullSet = $prefix . self::SETTINGS_TABLE;
            DB::statement("
                CREATE TABLE IF NOT EXISTS `{$fullSet}` (
                    `setting_key` VARCHAR(64) NOT NULL,
                    `setting_value` LONGTEXT NULL,
                    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    PRIMARY KEY (`setting_key`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        }
    }

    public static function currentQuarter(): string
    {
        $m = (int) date('n');
        if ($m <= 3) return 'Q1';
        if ($m <= 6) return 'Q2';
        if ($m <= 9) return 'Q3';
        return 'Q4';
    }

    protected function getTargetOkrPct(): float
    {
        $val = DB::table(self::SETTINGS_TABLE)->where('setting_key', 'target_okr_pct')->value('setting_value');
        $pct = is_numeric($val) ? (float) $val : 100.0;
        return max(1.0, min(100.0, $pct));
    }

    protected function getCategoryMap(): array
    {
        $raw = DB::table(self::SETTINGS_TABLE)->where('setting_key', 'category_map')->value('setting_value');
        if ($raw) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $merged = [];
                foreach (self::DEFAULT_CATEGORY_MAP as $g => $defs) {
                    $merged[$g] = isset($decoded[$g]) && is_array($decoded[$g])
                        ? array_values(array_unique(array_map('intval', $decoded[$g])))
                        : $defs;
                }
                return $merged;
            }
        }
        return self::DEFAULT_CATEGORY_MAP;
    }

    protected function getReportSigners(): array
    {
        $defaults = [
            'left_label'  => 'Dilaksanakan Oleh,',
            'left_role'   => 'Staff IT',
            'left_name'   => '',
            'mid_label'   => 'Diperiksa Oleh,',
            'mid_role'    => 'Unit Head Hardware Infrastruktur',
            'mid_name'    => 'Bakhtiyar Sierad',
            'right_label' => 'Disetujui Oleh,',
            'right_role'  => 'Dept. Head IT / Manajemen',
            'right_name'  => '',
        ];

        $raw = DB::table(self::SETTINGS_TABLE)->where('setting_key', 'report_signers')->value('setting_value');
        if ($raw) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                foreach ($defaults as $k => $v) {
                    if (array_key_exists($k, $decoded) && is_string($decoded[$k])) {
                        $defaults[$k] = trim($decoded[$k]);
                    }
                }
            }
        }

        return $defaults;
    }

    protected function isBotStaffName(?string $name): bool
    {
        $n = strtolower(trim((string) $name));
        if ($n === '') {
            return true;
        }
        return (bool) preg_match('/\b(lexa|assistant|bot|system)\b|lexa-/i', $n);
    }

    protected function resolveDeviceGroup(int $categoryId, string $catName = ''): string
    {
        $map = $this->getCategoryMap();
        foreach ($map as $group => $ids) {
            if (in_array($categoryId, $ids, true)) {
                return $group;
            }
        }
        $lower = strtolower($catName);
        if (strpos($lower, 'cctv') !== false) return 'cctv';
        if (strpos($lower, 'printer') !== false || strpos($lower, 'scan') !== false) return 'printer';
        if (strpos($lower, 'server') !== false || strpos($lower, 'nvr') !== false || strpos($lower, 'dvr') !== false) return 'server';
        return 'komputer';
    }

    public static function getChecklistsByGroup(): array
    {
        return [
            'cctv' => [
                'lensa'    => 'Pembersihan Lensa & Housing Kamera',
                'konektor' => 'Cek Kabel & Konektor BNC/RJ45/Power',
                'focus'    => 'Cek Focus, Angle View & Bracket',
                'ir'       => 'Cek Infrared / Night Vision',
                'debu'     => 'Pembersihan Debu Unit & Adaptor',
            ],
            'komputer' => [
                'casing'   => 'Pembersihan Debu Casing, Fan & Heatsink',
                'periferal'=> 'Pembersihan Monitor, Keyboard & Mouse',
                'kabel'    => 'Kerapian Kabel Power & LAN',
                'suhu'     => 'Cek Suhu, Storage & Performa Sistem',
                'antivirus'=> 'Cek Status Antivirus & Update OS',
            ],
            'printer' => [
                'roller'   => 'Pembersihan Roller & Paper Tray',
                'head'     => 'Pembersihan Printhead / Toner / Ribbon',
                'body'     => 'Pembersihan Body & Sensor Kertas',
                'kabel'    => 'Cek Kabel USB / LAN & Power',
                'testprint'=> 'Test Print Kualitas Hasil Cetak',
            ],
            'server' => [
                'chassis'  => 'Pembersihan Debu Chassis, Filter & Fan',
                'cooling'  => 'Cek Suhu Ruang & Kondisi Cooling',
                'kabel'    => 'Kerapian Kabel Power Redundant & LAN/Fiber',
                'led'      => 'Cek Indikator LED PSU / RAID / Storage',
                'log'      => 'Cek Log Error Hardware & Status Backup',
            ],
        ];
    }

    /**
     * Bangun query utama lintas dashboard, cetak laporan A4, dan ekspor Excel.
     */
    protected function buildFilteredQuery(Request $request, int $tahun): array
    {
        $prefix     = DB::getTablePrefix();
        $filterMode = $request->input('filter_mode', 'okr'); // 'okr' | 'range'
        if (!in_array($filterMode, ['okr', 'range'], true)) {
            $filterMode = 'okr';
        }

        $kuartal     = strtoupper(trim((string) $request->input('kuartal', 'all')));
        if (!in_array($kuartal, ['ALL', 'Q1', 'Q2', 'Q3', 'Q4'], true)) {
            $kuartal = 'ALL';
        }

        $dateFrom = trim((string) $request->input('date_from', ''));
        $dateTo   = trim((string) $request->input('date_to', ''));

        // Jika pilih preset kuartal pada mode range tanpa isi manual tanggal, isi otomatis batas kuartal
        if ($filterMode === 'range' && $kuartal !== 'ALL' && ($dateFrom === '' || $dateTo === '')) {
            $qMeta    = self::QUARTER_MONTHS[$kuartal];
            $dateFrom = "{$tahun}-{$qMeta['start']}";
            $dateTo   = "{$tahun}-{$qMeta['end']}";
        }

        $deviceGroup = strtolower(trim((string) $request->input('device_group', 'all')));
        $companyId   = trim((string) $request->input('company_id', 'all'));
        $locationId  = trim((string) $request->input('location_id', 'all'));
        $status      = strtolower(trim((string) $request->input('status', 'all')));
        $search      = trim((string) $request->input('search', ''));

        $query = DB::table(self::TABLE . ' as c')
            ->join('assets as a', 'c.asset_id', '=', 'a.id')
            ->leftJoin('models as m', 'a.model_id', '=', 'm.id')
            ->leftJoin('categories as cat', 'm.category_id', '=', 'cat.id')
            ->leftJoin('locations as loc', 'a.location_id', '=', 'loc.id')
            ->leftJoin('locations as rtd_loc', 'a.rtd_location_id', '=', 'rtd_loc.id')
            ->leftJoin('companies as comp', 'a.company_id', '=', 'comp.id')
            ->where('c.tahun', $tahun)
            ->select([
                'c.*',
                'a.asset_tag',
                'a.name as asset_name',
                'a.serial as asset_serial',
                'a._snipeit_ip_address_2 as asset_ip',
                'a.company_id',
                'a.deleted_at as asset_deleted_at',
                'm.name as model_name',
                'cat.id as category_id',
                'cat.name as category_name',
                'comp.name as company_name',
                DB::raw("COALESCE({$prefix}loc.name, {$prefix}rtd_loc.name, '-') as location_name"),
            ]);

        if ($filterMode === 'okr' && $kuartal !== 'ALL') {
            $query->where('c.kuartal_target', $kuartal);
        } elseif ($filterMode === 'range') {
            if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
                $query->whereRaw("COALESCE({$prefix}c.tanggal_pelaksanaan, {$prefix}c.tanggal_rencana) >= ?", [$dateFrom]);
            }
            if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
                $query->whereRaw("COALESCE({$prefix}c.tanggal_pelaksanaan, {$prefix}c.tanggal_rencana) <= ?", [$dateTo]);
            }
        }

        if ($deviceGroup !== 'all' && isset(self::GROUP_LABELS[$deviceGroup])) {
            $query->where('c.device_group', $deviceGroup);
        }

        if ($companyId !== 'all' && is_numeric($companyId)) {
            $query->where('a.company_id', (int) $companyId);
        }

        if ($locationId !== 'all' && is_numeric($locationId)) {
            $locInt = (int) $locationId;
            $query->where(function ($q) use ($locInt) {
                $q->where('a.location_id', $locInt)
                  ->orWhere('a.rtd_location_id', $locInt);
            });
        }

        if ($status === 'pending' || $status === 'completed') {
            $query->where('c.status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('a.name', 'LIKE', "%{$search}%")
                  ->orWhere('a.asset_tag', 'LIKE', "%{$search}%")
                  ->orWhere('c.hesk_trackid', 'LIKE', "%{$search}%")
                  ->orWhere('c.staf_nama', 'LIKE', "%{$search}%")
                  ->orWhere('c.catatan', 'LIKE', "%{$search}%");
            });
        }

        $orderedQuery = $query
            ->orderByRaw("CASE WHEN {$prefix}c.status = 'pending' THEN 0 ELSE 1 END ASC")
            ->orderBy('c.kuartal_target', 'asc')
            ->orderBy('c.device_group', 'asc')
            ->orderBy('a.name', 'asc');

        $rows = (clone $orderedQuery)->get();

        return [
            'query'       => $orderedQuery,
            'rows'        => $rows,
            'filterMode'  => $filterMode,
            'kuartal'     => $kuartal,
            'dateFrom'    => $dateFrom,
            'dateTo'      => $dateTo,
            'deviceGroup' => $deviceGroup,
            'companyId'   => $companyId,
            'locationId'  => $locationId,
            'status'      => $status,
            'search'      => $search,
        ];
    }

    /**
     * Hitung scorecard OKR Q1–Q4 + ringkasan dinamis sesuai filter aktif.
     */
    protected function computeOkrScorecard(int $tahun, float $targetOkrPct, array $filtered = []): array
    {
        $baseQuery = DB::table(self::TABLE . ' as c')
            ->join('assets as a', 'c.asset_id', '=', 'a.id')
            ->where('c.tahun', $tahun);

        // Terapkan filter konteks non-kuartal (kelompok, PT, lokasi) ke kartu Q1–Q4 agar ikut dinamis
        $fGroup = $filtered['deviceGroup'] ?? 'all';
        $fComp  = $filtered['companyId'] ?? 'all';
        $fLoc   = $filtered['locationId'] ?? 'all';

        if ($fGroup !== 'all' && isset(self::GROUP_LABELS[$fGroup])) {
            $baseQuery->where('c.device_group', $fGroup);
        }
        if ($fComp !== 'all' && is_numeric($fComp)) {
            $baseQuery->where('a.company_id', (int) $fComp);
        }
        if ($fLoc !== 'all' && is_numeric($fLoc)) {
            $locInt = (int) $fLoc;
            $baseQuery->where(function ($q) use ($locInt) {
                $q->where('a.location_id', $locInt)
                  ->orWhere('a.rtd_location_id', $locInt);
            });
        }

        $all = $baseQuery->select([
                'c.kuartal_target',
                'c.status',
                'c.device_group',
                'c.tanggal_pelaksanaan',
                'c.hesk_trackid',
                'c.hesk_ticket_status',
            ])
            ->get();

        $quarters = [];
        foreach (self::QUARTER_MONTHS as $qKey => $qMeta) {
            $qRows      = $all->where('kuartal_target', $qKey);
            $qEndDate   = "{$tahun}-{$qMeta['end']}";
            $total      = $qRows->count();
            $completed  = $qRows->where('status', 'completed')->count();
            $pending    = $total - $completed;
            $onTime     = $qRows->where('status', 'completed')->filter(function ($r) use ($qEndDate) {
                return !empty($r->tanggal_pelaksanaan) && $r->tanggal_pelaksanaan <= $qEndDate;
            })->count();
            $carryOver  = $completed - $onTime;
            $pct        = $total > 0 ? round(($completed / $total) * 100, 1) : 0.0;

            $quarters[$qKey] = [
                'key'        => $qKey,
                'label'      => $qMeta['label'],
                'end_date'   => $qEndDate,
                'total'      => $total,
                'completed'  => $completed,
                'pending'    => $pending,
                'on_time'    => $onTime,
                'carry_over' => $carryOver,
                'pct'        => $pct,
                'passed'     => ($total > 0 && $pct >= $targetOkrPct),
            ];
        }

        $annTotal     = $all->count();
        $annCompleted = $all->where('status', 'completed')->count();
        $annPending   = $annTotal - $annCompleted;
        $annPct       = $annTotal > 0 ? round(($annCompleted / $annTotal) * 100, 1) : 0.0;
        $ticketed     = $all->filter(fn($r) => !empty($r->hesk_trackid))->count();
        $resolvedHesk = $all->filter(fn($r) => (int) ($r->hesk_ticket_status ?? -1) === 3)->count();

        $activeRows   = $filtered['rows'] ?? $all;
        $isFiltered   = (($filtered['filterMode'] ?? 'okr') === 'range')
            || (($filtered['kuartal'] ?? 'ALL') !== 'ALL')
            || (($filtered['deviceGroup'] ?? 'all') !== 'all')
            || (($filtered['companyId'] ?? 'all') !== 'all')
            || (($filtered['locationId'] ?? 'all') !== 'all')
            || (($filtered['status'] ?? 'all') !== 'all')
            || (($filtered['search'] ?? '') !== '');

        $fTotal     = $activeRows->count();
        $fCompleted = $activeRows->where('status', 'completed')->count();
        $fPending   = $fTotal - $fCompleted;
        $fPct       = $fTotal > 0 ? round(($fCompleted / $fTotal) * 100, 1) : 0.0;
        $fTicketed  = $activeRows->filter(fn($r) => !empty($r->hesk_trackid))->count();
        $fResolved  = $activeRows->filter(fn($r) => (int) ($r->hesk_ticket_status ?? -1) === 3)->count();

        $byGroup = [];
        foreach (self::GROUP_LABELS as $gKey => $gLabel) {
            $gRows = $activeRows->where('device_group', $gKey);
            $gTot  = $gRows->count();
            $gDone = $gRows->where('status', 'completed')->count();
            $byGroup[$gKey] = [
                'label'     => $gLabel,
                'total'     => $gTot,
                'completed' => $gDone,
                'pending'   => $gTot - $gDone,
                'pct'       => $gTot > 0 ? round(($gDone / $gTot) * 100, 1) : 0.0,
            ];
        }

        return [
            'quarters'      => $quarters,
            'annual'        => [
                'total'         => $annTotal,
                'completed'     => $annCompleted,
                'pending'       => $annPending,
                'pct'           => $annPct,
                'passed'        => ($annTotal > 0 && $annPct >= $targetOkrPct),
                'ticketed'      => $ticketed,
                'resolved_hesk' => $resolvedHesk,
            ],
            'filtered'      => [
                'is_filtered'   => $isFiltered,
                'total'         => $fTotal,
                'completed'     => $fCompleted,
                'pending'       => $fPending,
                'pct'           => $fPct,
                'passed'        => ($fTotal > 0 && $fPct >= $targetOkrPct),
                'ticketed'      => $fTicketed,
                'resolved_hesk' => $fResolved,
            ],
            'by_group'      => $byGroup,
            'target_okr_pct'=> $targetOkrPct,
        ];
    }

    /**
     * Halaman Utama: Dashboard Agenda Tahunan Cleaning Hardware & OKR Kuartalan.
     */
    public function index(Request $request)
    {
        self::ensureTables();

        $curYear = (int) date('Y');
        $minYear = 2020;
        $maxYear = max(2099, $curYear + 20);

        $tahun = (int) $request->input('tahun', $curYear);
        if ($tahun < $minYear || $tahun > $maxYear) {
            $tahun = $curYear;
        }

        $perPage = (int) $request->input('per_page', 25);
        if (!in_array($perPage, [25, 50, 100], true)) {
            $perPage = 25;
        }

        $targetOkrPct  = $this->getTargetOkrPct();
        $categoryMap   = $this->getCategoryMap();
        $reportSigners = $this->getReportSigners();
        $filtered      = $this->buildFilteredQuery($request, $tahun);
        $scorecard     = $this->computeOkrScorecard($tahun, $targetOkrPct, $filtered);

        $rows        = (clone $filtered['query'])->paginate($perPage)->appends($request->query());
        $filterMode  = $filtered['filterMode'];
        $kuartal     = $filtered['kuartal'];
        $dateFrom    = $filtered['dateFrom'];
        $dateTo      = $filtered['dateTo'];
        $deviceGroup = $filtered['deviceGroup'];
        $companyId   = $filtered['companyId'];
        $locationId  = $filtered['locationId'];
        $status      = $filtered['status'];
        $search      = $filtered['search'];

        $companies = Company::orderBy('name')->get(['id', 'name']);
        $locations = Location::orderBy('name')->get(['id', 'name']);
        $assetCategories = DB::table('categories')
            ->whereNull('deleted_at')
            ->where('category_type', 'asset')
            ->orderBy('name')
            ->get(['id', 'name']);

        $itStaffList = User::whereNull('deleted_at')
            ->where(function ($q) {
                $q->where('department_id', 1)
                  ->orWhere('jobtitle', 'LIKE', '%IT%')
                  ->orWhere('username', 'LIKE', '%it%')
                  ->orWhereIn('id', [2, 1991, 375, 87]);
            })
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'last_name', 'username', 'jobtitle']);

        $availableYears = DB::table(self::TABLE)
            ->select('tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun')
            ->map(fn($y) => (int) $y)
            ->toArray();

        for ($yr = $curYear - 1; $yr <= $curYear + 5; $yr++) {
            if (!in_array($yr, $availableYears, true)) {
                $availableYears[] = $yr;
            }
        }
        if (!in_array($tahun, $availableYears, true)) {
            $availableYears[] = $tahun;
        }
        rsort($availableYears);

        // Metadata HESK ITSM aktif (non-blocking cache 60 detik, aman jika cache file terkendala izin)
        $loadHeskMeta = function () {
            $conn = $this->hesk->testConnection();
            return [
                'ok'            => $conn['ok'],
                'error'         => $conn['ok'] ? '' : $conn['message'],
                'categories'    => $conn['ok'] ? $this->hesk->getActiveCategories() : [],
                'staff'         => $conn['ok'] ? $this->hesk->getStaffUsers() : [],
                'custom_fields' => $conn['ok'] ? $this->hesk->getActiveCustomFields() : [],
            ];
        };
        try {
            $heskMeta = Cache::remember('bm_annual_clean_hesk_meta_v1', 60, $loadHeskMeta);
        } catch (Throwable $ce) {
            $heskMeta = $loadHeskMeta();
        }

        $checklistsByGroup = self::getChecklistsByGroup();
        $currentQuarter    = self::currentQuarter();
        $heskBaseUrl       = $this->hesk->getBaseUrl();
        $heskStatusMap     = BmHeskTicketingService::STATUS_MAP;
        $groupLabels       = self::GROUP_LABELS;

        return view('custom.annual_cleaning_index', compact(
            'rows',
            'tahun',
            'availableYears',
            'filterMode',
            'kuartal',
            'dateFrom',
            'dateTo',
            'deviceGroup',
            'companyId',
            'locationId',
            'status',
            'search',
            'perPage',
            'scorecard',
            'targetOkrPct',
            'categoryMap',
            'reportSigners',
            'companies',
            'locations',
            'assetCategories',
            'itStaffList',
            'heskMeta',
            'checklistsByGroup',
            'currentQuarter',
            'heskBaseUrl',
            'heskStatusMap',
            'groupLabels'
        ));
    }

    /**
     * JSON Endpoint: Pencarian Perangkat Aktif untuk Device Picker Generate Jadwal.
     */
    public function pickerAssets(Request $request)
    {
        self::ensureTables();

        $tahun       = (int) $request->input('tahun', date('Y'));
        $group       = strtolower(trim((string) $request->input('device_group', 'all_target')));
        $categoryId  = trim((string) $request->input('category_id', 'all'));
        $companyId   = trim((string) $request->input('company_id', 'all'));
        $locationId  = trim((string) $request->input('location_id', 'all'));
        $search      = trim((string) $request->input('search', ''));
        $prefix      = DB::getTablePrefix();
        $categoryMap = $this->getCategoryMap();

        $targetCatIds = [];
        if ($categoryId !== 'all' && is_numeric($categoryId)) {
            $targetCatIds = [(int) $categoryId];
        } elseif ($group !== 'all' && isset($categoryMap[$group])) {
            $targetCatIds = $categoryMap[$group];
        } elseif ($group === 'all_target') {
            foreach ($categoryMap as $ids) {
                $targetCatIds = array_merge($targetCatIds, $ids);
            }
            $targetCatIds = array_values(array_unique($targetCatIds));
        }

        $scheduledAssetIds = DB::table(self::TABLE)
            ->where('tahun', $tahun)
            ->pluck('kuartal_target', 'asset_id')
            ->toArray();

        $query = DB::table('assets as a')
            ->join('models as m', 'a.model_id', '=', 'm.id')
            ->join('categories as cat', 'm.category_id', '=', 'cat.id')
            ->leftJoin('status_labels as sl', 'a.status_id', '=', 'sl.id')
            ->leftJoin('locations as loc', 'a.location_id', '=', 'loc.id')
            ->leftJoin('locations as rtd_loc', 'a.rtd_location_id', '=', 'rtd_loc.id')
            ->leftJoin('companies as comp', 'a.company_id', '=', 'comp.id')
            ->whereNull('a.deleted_at')
            ->where(function ($q) {
                $q->whereNull('sl.archived')->orWhere('sl.archived', 0);
            })
            ->select([
                'a.id',
                'a.asset_tag',
                'a.name',
                'a._snipeit_ip_address_2 as ip_address',
                'm.name as model_name',
                'cat.id as category_id',
                'cat.name as category_name',
                'comp.name as company_name',
                'sl.name as status_name',
                DB::raw("COALESCE({$prefix}loc.name, {$prefix}rtd_loc.name, '-') as location_name"),
            ]);

        if (!empty($targetCatIds)) {
            $query->whereIn('cat.id', $targetCatIds);
        }

        if ($companyId !== 'all' && is_numeric($companyId)) {
            $query->where('a.company_id', (int) $companyId);
        }

        if ($locationId !== 'all' && is_numeric($locationId)) {
            $locInt = (int) $locationId;
            $query->where(function ($q) use ($locInt) {
                $q->where('a.location_id', $locInt)
                  ->orWhere('a.rtd_location_id', $locInt);
            });
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('a.name', 'LIKE', "%{$search}%")
                  ->orWhere('a.asset_tag', 'LIKE', "%{$search}%")
                  ->orWhere('a.serial', 'LIKE', "%{$search}%")
                  ->orWhere('a._snipeit_ip_address_2', 'LIKE', "%{$search}%");
            });
        }

        $totalMatching = (clone $query)->count();
        $items = $query->orderBy('cat.name')->orderBy('a.name')->limit(400)->get();

        $results = [];
        foreach ($items as $item) {
            $aid     = (int) $item->id;
            $dGroup  = $this->resolveDeviceGroup((int) $item->category_id, (string) $item->category_name);
            $results[] = [
                'id'                => $aid,
                'asset_tag'         => $item->asset_tag,
                'name'              => $item->name ?: $item->model_name,
                'model_name'        => $item->model_name,
                'category_name'     => $item->category_name,
                'device_group'      => $dGroup,
                'device_group_label'=> self::GROUP_LABELS[$dGroup] ?? strtoupper($dGroup),
                'company_name'      => $item->company_name ?: '-',
                'location_name'     => $item->location_name ?: '-',
                'ip_address'        => $item->ip_address ?: '',
                'status_name'       => $item->status_name ?: '-',
                'already_scheduled' => isset($scheduledAssetIds[$aid]),
                'scheduled_quarter' => $scheduledAssetIds[$aid] ?? null,
            ];
        }

        return response()->json([
            'ok'             => true,
            'total_matching' => $totalMatching,
            'showing'        => count($results),
            'items'          => $results,
        ]);
    }

    /**
     * JSON Endpoint: Preview Konfirmasi Batch Sebelum Insert Jadwal & Tiket HESK.
     */
    public function previewGenerate(Request $request)
    {
        self::ensureTables();

        $assetIds = array_values(array_unique(array_filter(array_map('intval', (array) $request->input('asset_ids', [])))));
        if (empty($assetIds)) {
            return response()->json(['ok' => false, 'message' => 'Pilih minimal 1 perangkat terlebih dahulu.'], 422);
        }

        $tahun          = (int) $request->input('tahun', date('Y'));
        $kuartal        = strtoupper(trim((string) $request->input('kuartal_target', self::currentQuarter())));
        $heskCategoryId = (int) $request->input('hesk_category_id', 11);
        $heskOwnerId    = (int) $request->input('hesk_owner_id', 0);
        $dueDateInput   = trim((string) $request->input('due_date', ''));
        $createTicket   = (bool) $request->input('create_ticket', true);
        $prefix         = DB::getTablePrefix();

        $dueDate      = $this->hesk->computeDueDate($heskCategoryId, $dueDateInput ?: null);
        $activeFields = $createTicket ? $this->hesk->getActiveCustomFields() : [];

        $existingIds = DB::table(self::TABLE)
            ->where('tahun', $tahun)
            ->whereIn('asset_id', $assetIds)
            ->pluck('asset_id')
            ->map(fn($v) => (int) $v)
            ->toArray();

        $assets = DB::table('assets as a')
            ->join('models as m', 'a.model_id', '=', 'm.id')
            ->join('categories as cat', 'm.category_id', '=', 'cat.id')
            ->leftJoin('locations as loc', 'a.location_id', '=', 'loc.id')
            ->leftJoin('locations as rtd_loc', 'a.rtd_location_id', '=', 'rtd_loc.id')
            ->leftJoin('companies as comp', 'a.company_id', '=', 'comp.id')
            ->whereIn('a.id', $assetIds)
            ->whereNull('a.deleted_at')
            ->select([
                'a.id',
                'a.asset_tag',
                'a.name as asset_name',
                'a._snipeit_ip_address_2 as ip_address',
                'm.name as model_name',
                'cat.id as category_id',
                'cat.name as category_name',
                'comp.name as company_name',
                DB::raw("COALESCE({$prefix}loc.name, {$prefix}rtd_loc.name, '-') as location_name"),
            ])
            ->get();

        $previewRows = [];
        $willCreate  = 0;
        $skipped     = 0;

        foreach ($assets as $a) {
            $aid          = (int) $a->id;
            $isDup        = in_array($aid, $existingIds, true);
            $dGroup       = $this->resolveDeviceGroup((int) $a->category_id, (string) $a->category_name);
            $a->device_group = $dGroup;

            if ($isDup) {
                $skipped++;
            } else {
                $willCreate++;
            }

            $subject = $this->buildTicketSubject($tahun, $kuartal, $a);
            $customs = $createTicket ? $this->hesk->buildCustomFieldsForAsset($a, $heskCategoryId, $activeFields) : [];

            $previewRows[] = [
                'asset_id'      => $aid,
                'asset_tag'     => $a->asset_tag,
                'asset_name'    => $a->asset_name ?: $a->model_name,
                'device_group'  => self::GROUP_LABELS[$dGroup] ?? strtoupper($dGroup),
                'company_name'  => $a->company_name ?: '-',
                'location_name' => $a->location_name ?: '-',
                'duplicate'     => $isDup,
                'subject'       => $subject,
                'due_date'      => substr($dueDate, 0, 10),
                'custom2'       => $customs['custom2'] ?? '-',
                'custom3'       => $customs['custom3'] ?? 'HARDWARE',
                'custom5'       => $customs['custom5'] ?? '-',
                'custom6'       => $customs['custom6'] ?? '-',
                'custom7'       => html_entity_decode((string) ($customs['custom7'] ?? '-'), ENT_QUOTES, 'UTF-8'),
            ];
        }

        return response()->json([
            'ok'             => true,
            'tahun'          => $tahun,
            'kuartal_target' => $kuartal,
            'hesk_category'  => $heskCategoryId,
            'hesk_owner'     => $heskOwnerId,
            'due_date'       => substr($dueDate, 0, 10),
            'create_ticket'  => $createTicket,
            'will_create'    => $willCreate,
            'skipped'        => $skipped,
            'rows'           => $previewRows,
        ]);
    }

    /**
     * Eksekusi Generate Jadwal Tahunan + Auto-Create Tiket HESK (Idempotent & Anti-Loop).
     */
    public function generate(Request $request)
    {
        self::ensureTables();

        $maxYear = max(2099, (int) date('Y') + 20);
        $request->validate([
            'tahun'            => "required|integer|min:2020|max:{$maxYear}",
            'kuartal_target'   => 'required|in:Q1,Q2,Q3,Q4',
            'asset_ids'        => 'required|array|min:1',
            'hesk_category_id' => 'nullable|integer',
            'hesk_owner_id'    => 'nullable|integer',
            'due_date'         => 'nullable|date',
            'tanggal_rencana'  => 'nullable|date',
        ]);

        $tahun          = (int) $request->input('tahun');
        $kuartal        = strtoupper((string) $request->input('kuartal_target'));
        $assetIds       = array_values(array_unique(array_filter(array_map('intval', (array) $request->input('asset_ids')))));
        $createTicket   = $request->boolean('create_ticket', true);
        $heskCategoryId = (int) ($request->input('hesk_category_id') ?: 11);
        $heskOwnerId    = (int) ($request->input('hesk_owner_id') ?: 0);
        $dueDateInput   = trim((string) $request->input('due_date', ''));
        $tanggalRencana = trim((string) $request->input('tanggal_rencana', date('Y-m-d')));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalRencana)) {
            $tanggalRencana = date('Y-m-d');
        }

        $lock = Cache::lock("bm_annual_clean_gen_{$tahun}", 30);
        if (!$lock->get()) {
            return redirect()->back()->with('error', 'Proses generate jadwal lain sedang berjalan untuk tahun ini. Silakan tunggu beberapa detik.');
        }

        try {
            $prefix         = DB::getTablePrefix();
            $dueDate        = $this->hesk->computeDueDate($heskCategoryId, $dueDateInput ?: null);
            $activeFields   = $createTicket ? $this->hesk->getActiveCustomFields() : [];
            $heskUsers      = $createTicket ? $this->hesk->getStaffUsers() : [];
            $ownerLabel     = '';
            foreach ($heskUsers as $hu) {
                if ((int) $hu['id'] === $heskOwnerId) {
                    $ownerLabel = "{$hu['name']} ({$hu['user']})";
                    break;
                }
            }

            $actorUser      = auth()->user();
            $actorStaff     = $this->hesk->mapSnipeitUserToHeskStaff($actorUser);
            $actorLabel     = "{$actorStaff['name']} ({$actorStaff['user']})";

            $assets = DB::table('assets as a')
                ->join('models as m', 'a.model_id', '=', 'm.id')
                ->join('categories as cat', 'm.category_id', '=', 'cat.id')
                ->leftJoin('locations as loc', 'a.location_id', '=', 'loc.id')
                ->leftJoin('locations as rtd_loc', 'a.rtd_location_id', '=', 'rtd_loc.id')
                ->leftJoin('companies as comp', 'a.company_id', '=', 'comp.id')
                ->whereIn('a.id', $assetIds)
                ->whereNull('a.deleted_at')
                ->select([
                    'a.id',
                    'a.asset_tag',
                    'a.name as asset_name',
                    'a._snipeit_ip_address_2 as ip_address',
                    'm.name as model_name',
                    'cat.id as category_id',
                    'cat.name as category_name',
                    'comp.name as company_name',
                    DB::raw("COALESCE({$prefix}loc.name, {$prefix}rtd_loc.name, '-') as location_name"),
                ])
                ->get();

            $createdRows    = 0;
            $skippedRows    = 0;
            $ticketsCreated = 0;
            $ticketErrors   = [];

            foreach ($assets as $asset) {
                $aid = (int) $asset->id;

                // Hard guard duplikat per tahun
                $exists = DB::table(self::TABLE)
                    ->where('tahun', $tahun)
                    ->where('asset_id', $aid)
                    ->exists();

                if ($exists) {
                    $skippedRows++;
                    continue;
                }

                $deviceGroup         = $this->resolveDeviceGroup((int) $asset->category_id, (string) $asset->category_name);
                $asset->device_group = $deviceGroup;

                $rowId = DB::table(self::TABLE)->insertGetId([
                    'tahun'               => $tahun,
                    'kuartal_target'      => $kuartal,
                    'asset_id'            => $aid,
                    'device_group'        => $deviceGroup,
                    'status'              => 'pending',
                    'tanggal_rencana'     => $tanggalRencana,
                    'kondisi'             => 'Belum Pengecekan',
                    'hesk_category_id'    => $createTicket ? $heskCategoryId : null,
                    'hesk_owner_id'       => $createTicket ? $heskOwnerId : 0,
                    'hesk_due_date'       => $createTicket ? $dueDate : null,
                    'created_by'          => auth()->id(),
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ]);
                $createdRows++;

                $trackCreated = '';
                if ($createTicket) {
                    try {
                        $ticketPayload = $this->buildTicketPayload($asset, $tahun, $kuartal, $heskCategoryId, $heskOwnerId, $dueDate, $activeFields, $ownerLabel, $actorLabel, $actorStaff['id']);
                        $ticketRes     = $this->hesk->createTicket($ticketPayload);
                        $trackCreated  = (string) $ticketRes['trackid'];

                        DB::table(self::TABLE)->where('id', $rowId)->update([
                            'hesk_ticket_id'         => $ticketRes['ticket_id'],
                            'hesk_trackid'           => $trackCreated,
                            'hesk_ticket_status'     => 0,
                            'hesk_ticket_created_at' => $ticketRes['created_at'],
                            'hesk_last_synced_at'    => now(),
                            'updated_at'             => now(),
                        ]);
                        $ticketsCreated++;
                    } catch (Throwable $te) {
                        $ticketErrors[] = ($asset->asset_tag ?: "ID#{$aid}") . ': ' . $te->getMessage();
                    }
                }

                $this->recordSnipeitActionLog(
                    $aid,
                    'update',
                    "[Cleaning Tahunan {$tahun}] Jadwal {$kuartal} dibuat" . ($trackCreated !== '' ? " (Tiket HESK: {$trackCreated})" : ''),
                    ['tahun' => $tahun, 'kuartal' => $kuartal, 'trackid' => $trackCreated ?: null]
                );
            }

            $msg = "Generate agenda {$tahun} ({$kuartal}) selesai: {$createdRows} perangkat ditambahkan";
            if ($createTicket) {
                $msg .= ", {$ticketsCreated} tiket HESK otomatis dibuat";
            }
            if ($skippedRows > 0) {
                $msg .= " ({$skippedRows} perangkat dilewati karena sudah terdaftar di tahun {$tahun})";
            }
            $msg .= '.';

            $redir = redirect()->route('custom.annual_cleaning.index', ['tahun' => $tahun, 'kuartal' => $kuartal]);
            if (!empty($ticketErrors)) {
                return $redir->with('warning', $msg . ' Sebagian tiket gagal dibuat: ' . implode('; ', array_slice($ticketErrors, 0, 3)));
            }
            return $redir->with('success', $msg);
        } finally {
            $lock->release();
        }
    }

    /**
     * Buat tiket HESK untuk 1 item jadwal yang belum memiliki tiket (idempotent).
     */
    public function createSingleTicket(Request $request, $id)
    {
        self::ensureTables();

        $lock = Cache::lock("bm_annual_clean_ticket_{$id}", 15);
        if (!$lock->get()) {
            return redirect()->back()->with('error', 'Permintaan pembuatan tiket sedang diproses.');
        }

        try {
            $row = DB::table(self::TABLE)->where('id', $id)->first();
            if (!$row) {
                return redirect()->back()->with('error', 'Data jadwal cleaning tidak ditemukan.');
            }
            if (!empty($row->hesk_trackid)) {
                return redirect()->back()->with('info', "Tiket HESK sudah ada ({$row->hesk_trackid}).");
            }

            $prefix = DB::getTablePrefix();
            $asset  = DB::table('assets as a')
                ->join('models as m', 'a.model_id', '=', 'm.id')
                ->join('categories as cat', 'm.category_id', '=', 'cat.id')
                ->leftJoin('locations as loc', 'a.location_id', '=', 'loc.id')
                ->leftJoin('locations as rtd_loc', 'a.rtd_location_id', '=', 'rtd_loc.id')
                ->leftJoin('companies as comp', 'a.company_id', '=', 'comp.id')
                ->where('a.id', $row->asset_id)
                ->select([
                    'a.id',
                    'a.asset_tag',
                    'a.name as asset_name',
                    'a._snipeit_ip_address_2 as ip_address',
                    'm.name as model_name',
                    'cat.id as category_id',
                    'cat.name as category_name',
                    'comp.name as company_name',
                    DB::raw("COALESCE({$prefix}loc.name, {$prefix}rtd_loc.name, '-') as location_name"),
                ])
                ->first();

            if (!$asset) {
                return redirect()->back()->with('error', 'Aset Snipe-IT terkait tidak ditemukan.');
            }
            $asset->device_group = $row->device_group;

            $heskCategoryId = (int) ($request->input('hesk_category_id') ?: ($row->hesk_category_id ?: 11));
            $heskOwnerId    = (int) ($request->input('hesk_owner_id') ?: ($row->hesk_owner_id ?: 0));
            $dueDate        = $row->hesk_due_date ?: $this->hesk->computeDueDate($heskCategoryId);
            $activeFields   = $this->hesk->getActiveCustomFields();

            $actorStaff     = $this->hesk->mapSnipeitUserToHeskStaff(auth()->user());
            $actorLabel     = "{$actorStaff['name']} ({$actorStaff['user']})";
            $ownerLabel     = '';
            foreach ($this->hesk->getStaffUsers() as $hu) {
                if ((int) $hu['id'] === $heskOwnerId) {
                    $ownerLabel = "{$hu['name']} ({$hu['user']})";
                    break;
                }
            }

            $payload   = $this->buildTicketPayload($asset, (int) $row->tahun, (string) $row->kuartal_target, $heskCategoryId, $heskOwnerId, $dueDate, $activeFields, $ownerLabel, $actorLabel, $actorStaff['id']);
            $ticketRes = $this->hesk->createTicket($payload);

            DB::table(self::TABLE)->where('id', $id)->update([
                'hesk_ticket_id'         => $ticketRes['ticket_id'],
                'hesk_trackid'           => $ticketRes['trackid'],
                'hesk_category_id'       => $heskCategoryId,
                'hesk_owner_id'          => $heskOwnerId,
                'hesk_due_date'          => $ticketRes['due_date'],
                'hesk_ticket_status'     => 0,
                'hesk_ticket_created_at' => $ticketRes['created_at'],
                'hesk_last_synced_at'    => now(),
                'updated_by'             => auth()->id(),
                'updated_at'             => now(),
            ]);

            $this->recordSnipeitActionLog(
                (int) $row->asset_id,
                'update',
                "[Cleaning Tahunan {$row->tahun}] Tiket HESK {$ticketRes['trackid']} dibuat",
                ['tahun' => (int) $row->tahun, 'trackid' => $ticketRes['trackid']]
            );

            return redirect()->back()->with('success', "Tiket HESK {$ticketRes['trackid']} berhasil dibuat untuk {$asset->asset_tag}.");
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Gagal membuat tiket HESK: ' . $e->getMessage());
        } finally {
            $lock->release();
        }
    }

    /**
     * Realisasi & Reply Cleaning di BMSnipe-IT -> Auto-Create Maintenance Snipe-IT + Reply & Resolve Tiket HESK.
     */
    public function storeRealisasi(Request $request, $id)
    {
        self::ensureTables();

        $request->validate([
            'tanggal_pelaksanaan' => 'required|date',
            'staf_id'             => 'required|integer',
            'atasan_id'           => 'required|integer',
            'kondisi'             => 'required|string|max:100',
            'reply_message'       => 'nullable|string|max:5000',
            'foto_before'         => 'nullable|image|max:10240',
            'foto_after'          => 'nullable|image|max:10240',
        ]);

        $lock = Cache::lock("bm_annual_clean_item_{$id}", 20);
        if (!$lock->get()) {
            return redirect()->back()->with('error', 'Realisasi item ini sedang disimpan. Harap tunggu.');
        }

        try {
            $cleaning = DB::table(self::TABLE)->where('id', $id)->first();
            if (!$cleaning) {
                return redirect()->back()->with('error', 'Data jadwal cleaning tidak ditemukan.');
            }

            $staf     = User::find($request->staf_id);
            $stafNama = $staf ? ($staf->display_name ?: trim($staf->first_name . ' ' . $staf->last_name)) : 'Staf IT';

            $atasan     = User::find($request->atasan_id);
            $atasanNama = $atasan ? ($atasan->display_name ?: trim($atasan->first_name . ' ' . $atasan->last_name)) : 'Unit Head IT';

            // Upload Foto Opsional
            $uploadDir = public_path('uploads/cleaning_annual');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $fotoBeforeName = $cleaning->foto_before;
            if ($request->hasFile('foto_before')) {
                $file = $request->file('foto_before');
                $fotoBeforeName = 'annual_before_' . $id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $fotoBeforeName);
            }

            $fotoAfterName = $cleaning->foto_after;
            if ($request->hasFile('foto_after')) {
                $file = $request->file('foto_after');
                $fotoAfterName = 'annual_after_' . $id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $fotoAfterName);
            }

            // Checklist sesuai kategori perangkat
            $groupTemplates = self::getChecklistsByGroup();
            $tpl            = $groupTemplates[$cleaning->device_group] ?? $groupTemplates['komputer'];
            $checkedKeys    = (array) $request->input('checklist', []);
            $checklistState = [];
            $checklistLines = [];
            foreach ($tpl as $cKey => $cLabel) {
                $isOk                   = in_array($cKey, $checkedKeys, true) || isset($checkedKeys[$cKey]);
                $checklistState[$cKey]  = $isOk ? 1 : 0;
                $checklistLines[]       = "- {$cLabel}: " . ($isOk ? 'OK' : 'Tidak / Perlu Perhatian');
            }

            $catatan     = trim((string) $request->input('catatan', ''));
            $asset       = Asset::find($cleaning->asset_id);
            $assetName   = $asset ? ($asset->name ?: 'Perangkat IT') : 'Perangkat IT';
            $assetTag    = $asset ? ($asset->asset_tag ?: '-') : '-';
            $locName     = ($asset && $asset->location) ? $asset->location->name : (($asset && $asset->defaultLoc) ? $asset->defaultLoc->name : '-');
            $groupLabel  = self::GROUP_LABELS[$cleaning->device_group] ?? strtoupper($cleaning->device_group);

            $replyMessage = trim((string) $request->input('reply_message', ''));
            if ($replyMessage === '') {
                $replyMessage = "Cleaning Hardware Tahunan {$cleaning->tahun} ({$cleaning->kuartal_target}) telah selesai dilaksanakan.\n\n"
                    . "Perangkat: {$assetName} [{$assetTag}]\n"
                    . "Kategori: {$groupLabel}\n"
                    . "Lokasi: {$locName}\n"
                    . "Tanggal Pelaksanaan: {$request->tanggal_pelaksanaan}\n"
                    . "Kondisi Akhir: {$request->kondisi}\n\n"
                    . "Hasil Pengecekan:\n" . implode("\n", $checklistLines) . "\n\n"
                    . "Catatan: " . ($catatan !== '' ? $catatan : '-') . "\n"
                    . "Pelaksana: {$stafNama}\n\n"
                    . "Ticket Close\nBest Regards,\n{$stafNama}";
            }

            // 1. Auto-Sync ke Native Maintenance Snipe-IT (Rule 23 & Rule 40)
            $safeAssetName = str_replace('/', '-', $assetName);
            $titlePrefix   = !empty($cleaning->hesk_trackid) ? "{$cleaning->hesk_trackid} - " : '';
            $maintTitle    = mb_substr("{$titlePrefix}CLEANING HARDWARE {$cleaning->tahun} ({$cleaning->kuartal_target}) - {$safeAssetName}", 0, 190);

            $notesMaint = "Agenda Tahunan Cleaning Hardware {$cleaning->tahun} ({$cleaning->kuartal_target})\n"
                . ($cleaning->hesk_trackid ? "No. Tiket ITSM: {$cleaning->hesk_trackid}\n" : '')
                . "Kelompok: {$groupLabel}\n"
                . "Lokasi: {$locName}\n"
                . "Kondisi Akhir: {$request->kondisi}\n"
                . "Checklist Pengecekan:\n" . implode("\n", $checklistLines) . "\n"
                . "Pelaksana: {$stafNama}\n"
                . "Mengetahui: {$atasanNama}\n"
                . "Catatan: " . ($catatan !== '' ? $catatan : '-');

            $maint = $cleaning->maintenance_id ? Maintenance::find($cleaning->maintenance_id) : null;
            if (!$maint) {
                $maint = new Maintenance();
            }

            $maint->asset_id               = $cleaning->asset_id;
            $maint->supplier_id            = 2; // Rule 23: INTERN - PT BESTARI MULIA
            $maint->asset_maintenance_type = 'Pemeliharaan Rutin';
            $maint->name                   = $maintTitle;
            $maint->start_date             = $request->tanggal_pelaksanaan;
            $maint->completion_date        = $request->tanggal_pelaksanaan;
            $maint->is_warranty            = 0;
            $maint->cost                   = 0;
            if ($fotoAfterName) {
                $maint->image = $fotoAfterName;
            } elseif ($fotoBeforeName) {
                $maint->image = $fotoBeforeName;
            }
            $maint->notes      = $notesMaint;
            $maint->created_by = auth()->id() ?: $request->staf_id;
            $maint->save();

            // 2. Reply & Resolve ke HESK (Idempotent: hanya jika punya tiket DAN belum pernah reply via modul ini)
            $heskStatusMsg = '';
            $heskReplyId   = $cleaning->hesk_reply_id;
            $heskResolved  = $cleaning->hesk_resolved_at;
            $heskTickStat  = $cleaning->hesk_ticket_status;

            if (!empty($cleaning->hesk_trackid) && empty($cleaning->hesk_reply_id)) {
                try {
                    $heskStaff  = $this->hesk->mapSnipeitUserToHeskStaff($staf ?: auth()->user());
                    $resHesk    = $this->hesk->replyAndResolveTicket(
                        (int) ($cleaning->hesk_ticket_id ?? 0),
                        (string) $cleaning->hesk_trackid,
                        (int) $heskStaff['id'],
                        (string) $heskStaff['name'],
                        (string) $heskStaff['user'],
                        $replyMessage
                    );
                    $heskReplyId   = $resHesk['reply_id'];
                    $heskResolved  = $resHesk['resolved_at'];
                    $heskTickStat  = 3;
                    $heskStatusMsg = " dan tiket HESK {$cleaning->hesk_trackid} otomatis terjawab & Resolved";
                } catch (Throwable $he) {
                    $heskStatusMsg = " (catatan: update ke HESK {$cleaning->hesk_trackid} gagal: {$he->getMessage()})";
                }
            } elseif (!empty($cleaning->hesk_trackid) && !empty($cleaning->hesk_reply_id)) {
                $heskStatusMsg = " (data Maintenance Snipe-IT diperbarui; tiket {$cleaning->hesk_trackid} sudah Resolved sebelumnya, tidak kirim reply ganda)";
            }

            // 3. Update tabel lokal
            DB::table(self::TABLE)->where('id', $id)->update([
                'status'              => 'completed',
                'tanggal_pelaksanaan' => $request->tanggal_pelaksanaan,
                'staf_id'             => $request->staf_id,
                'staf_nama'           => $stafNama,
                'atasan_id'           => $request->atasan_id,
                'atasan_nama'         => $atasanNama,
                'kondisi'             => $request->kondisi,
                'checklist_json'      => json_encode($checklistState),
                'catatan'             => $catatan,
                'reply_message'       => $replyMessage,
                'foto_before'         => $fotoBeforeName,
                'foto_after'          => $fotoAfterName,
                'maintenance_id'      => $maint->id,
                'hesk_reply_id'       => $heskReplyId,
                'hesk_resolved_at'    => $heskResolved,
                'hesk_ticket_status'  => $heskTickStat,
                'hesk_last_synced_at' => now(),
                'updated_by'          => auth()->id(),
                'updated_at'          => now(),
            ]);

            return redirect()->back()->with(
                'success',
                "Realisasi cleaning {$assetName} berhasil disimpan ke Maintenance Snipe-IT (ID #{$maint->id}){$heskStatusMsg}."
            );
        } finally {
            $lock->release();
        }
    }

    /**
     * Sinkronisasi Read-Only Status Tiket dari HESK (Anti Infinite Loop: hanya tarik status tampilan).
     */
    public function syncHeskStatuses(Request $request)
    {
        self::ensureTables();

        $tahun = (int) $request->input('tahun', date('Y'));
        $rows  = DB::table(self::TABLE)
            ->where('tahun', $tahun)
            ->whereNotNull('hesk_trackid')
            ->where('hesk_trackid', '<>', '')
            ->get(['id', 'hesk_trackid', 'hesk_ticket_status', 'hesk_resolved_at']);

        if ($rows->isEmpty()) {
            return redirect()->back()->with('info', "Tidak ada tiket HESK terhubung untuk tahun {$tahun}.");
        }

        try {
            $trackIds  = $rows->pluck('hesk_trackid')->toArray();
            $remoteMap = $this->hesk->fetchTicketStatuses($trackIds);
            $updated   = 0;

            foreach ($rows as $r) {
                $tid = (string) $r->hesk_trackid;
                if (!isset($remoteMap[$tid])) {
                    continue;
                }
                $remote = $remoteMap[$tid];
                $newSt  = (int) $remote['status'];
                $upd    = [
                    'hesk_ticket_status'  => $newSt,
                    'hesk_last_synced_at' => now(),
                ];
                if ($newSt === 3 && empty($r->hesk_resolved_at) && !empty($remote['closedat'])) {
                    $upd['hesk_resolved_at'] = $remote['closedat'];
                }
                DB::table(self::TABLE)->where('id', $r->id)->update($upd);
                $updated++;
            }

            return redirect()->back()->with('success', "Status {$updated} tiket HESK berhasil disinkronkan (read-only).");
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Gagal membaca status dari HESK: ' . $e->getMessage());
        }
    }

    /**
     * Ubah Kuartal Target (Reschedule OKR) untuk item yang masih pending.
     */
    public function rescheduleQuarter(Request $request, $id)
    {
        self::ensureTables();

        $request->validate([
            'kuartal_target'  => 'required|in:Q1,Q2,Q3,Q4',
            'tanggal_rencana' => 'nullable|date',
        ]);

        $row = DB::table(self::TABLE)->where('id', $id)->first();
        if (!$row) {
            return redirect()->back()->with('error', 'Data jadwal tidak ditemukan.');
        }

        $upd = [
            'kuartal_target' => strtoupper((string) $request->kuartal_target),
            'updated_by'     => auth()->id(),
            'updated_at'     => now(),
        ];
        if (!empty($request->tanggal_rencana)) {
            $upd['tanggal_rencana'] = $request->tanggal_rencana;
        }

        DB::table(self::TABLE)->where('id', $id)->update($upd);
        $this->recordSnipeitActionLog(
            (int) $row->asset_id,
            'update',
            "[Cleaning Tahunan {$row->tahun}] Target kuartal diubah {$row->kuartal_target} -> {$upd['kuartal_target']}",
            ['tahun' => (int) $row->tahun, 'from' => $row->kuartal_target, 'to' => $upd['kuartal_target']]
        );
        return redirect()->back()->with('success', "Target kuartal berhasil diubah ke {$upd['kuartal_target']}.");
    }

    /**
     * Reset status cleaning lokal ke Pending (dan hapus Maintenance Snipe-IT jika ada).
     */
    public function resetRealisasi(Request $request, $id)
    {
        self::ensureTables();

        $cleaning = DB::table(self::TABLE)->where('id', $id)->first();
        if (!$cleaning) {
            return redirect()->back()->with('error', 'Data jadwal tidak ditemukan.');
        }

        if ($cleaning->maintenance_id) {
            $maint = Maintenance::find($cleaning->maintenance_id);
            if ($maint) {
                $maint->delete();
            }
        }

        DB::table(self::TABLE)->where('id', $id)->update([
            'status'              => 'pending',
            'tanggal_pelaksanaan' => null,
            'staf_id'             => null,
            'staf_nama'           => null,
            'atasan_id'           => null,
            'atasan_nama'         => null,
            'kondisi'             => 'Belum Pengecekan',
            'checklist_json'      => null,
            'catatan'             => null,
            'reply_message'       => null,
            'foto_before'         => null,
            'foto_after'          => null,
            'maintenance_id'      => null,
            'updated_by'          => auth()->id(),
            'updated_at'          => now(),
        ]);

        $this->recordSnipeitActionLog(
            (int) $cleaning->asset_id,
            'update',
            "[Cleaning Tahunan {$cleaning->tahun}] Realisasi di-reset ke Pending",
            ['tahun' => (int) $cleaning->tahun, 'kuartal' => $cleaning->kuartal_target]
        );

        return redirect()->back()->with('success', 'Status cleaning di-reset ke Pending dan record Maintenance terkait dihapus.');
    }

    /**
     * Hapus 1 baris jadwal yang masih pending & belum memiliki tiket (atau hapus item dari agenda tahun).
     */
    public function destroy(Request $request, $id)
    {
        self::ensureTables();
        $row = DB::table(self::TABLE)->where('id', $id)->first();
        if (!$row) {
            return redirect()->back()->with('error', 'Data jadwal tidak ditemukan.');
        }
        if ($row->status === 'completed') {
            return redirect()->back()->with('error', 'Jadwal yang sudah selesai tidak dapat dihapus langsung. Reset terlebih dahulu bila diperlukan.');
        }
        DB::table(self::TABLE)->where('id', $id)->delete();
        $this->recordSnipeitActionLog(
            (int) $row->asset_id,
            'update',
            "[Cleaning Tahunan {$row->tahun}] Perangkat dihapus dari agenda ({$row->kuartal_target})",
            ['tahun' => (int) $row->tahun, 'kuartal' => $row->kuartal_target]
        );
        return redirect()->back()->with('success', 'Perangkat berhasil dihapus dari agenda cleaning tahunan.');
    }

    /**
     * JSON Endpoint: Ambil riwayat log cleaning langsung dari tabel native st76_action_logs Snipe-IT (zero double-log).
     */
    public function actionLogs(Request $request)
    {
        $prefix = DB::getTablePrefix();
        $tahun  = trim((string) $request->input('tahun', ''));
        $search = trim((string) $request->input('search', ''));

        $query = DB::table('action_logs as l')
            ->leftJoin('users as u', 'l.created_by', '=', 'u.id')
            ->leftJoin('assets as a_item', function ($j) {
                $j->on('l.item_id', '=', 'a_item.id')
                  ->where('l.item_type', '=', Asset::class);
            })
            ->leftJoin('assets as a_target', function ($j) {
                $j->on('l.target_id', '=', 'a_target.id')
                  ->where('l.target_type', '=', Asset::class);
            })
            ->leftJoin('maintenances as m', function ($j) {
                $j->on('l.item_id', '=', 'm.id')
                  ->where('l.item_type', '=', Maintenance::class);
            })
            ->leftJoin(self::TABLE . ' as ac', 'm.id', '=', 'ac.maintenance_id')
            ->whereNull('l.deleted_at')
            ->where(function ($q) {
                $q->where('l.action_source', 'annual_cleaning')
                  ->orWhere('l.note', 'LIKE', '[Cleaning Tahunan%')
                  ->orWhere(function ($mq) {
                      $mq->where('l.item_type', Maintenance::class)
                         ->where(function ($sub) {
                             $sub->where('m.name', 'LIKE', '%CLEANING HARDWARE %')
                                 ->orWhereNotNull('ac.id');
                         });
                  });
            })
            ->select([
                'l.id',
                'l.action_type',
                'l.action_source',
                'l.item_type',
                'l.item_id',
                'l.note',
                'l.action_date',
                'l.created_at',
                'm.name as maint_name',
                DB::raw("TRIM(CONCAT(COALESCE({$prefix}u.first_name,''), ' ', COALESCE({$prefix}u.last_name,''))) as actor_name"),
                DB::raw("COALESCE({$prefix}a_item.id, {$prefix}a_target.id) as asset_id"),
                DB::raw("COALESCE({$prefix}a_item.asset_tag, {$prefix}a_target.asset_tag, '-') as asset_tag"),
                DB::raw("COALESCE({$prefix}a_item.name, {$prefix}a_target.name, '-') as asset_name"),
            ]);

        if ($tahun !== '' && is_numeric($tahun)) {
            $yr = (int) $tahun;
            $query->where(function ($q) use ($yr) {
                $q->where('l.note', 'LIKE', "[Cleaning Tahunan {$yr}]%")
                  ->orWhere('m.name', 'LIKE', "%CLEANING HARDWARE {$yr}%")
                  ->orWhere('ac.tahun', $yr);
            });
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search, $prefix) {
                $q->where('l.note', 'LIKE', "%{$search}%")
                  ->orWhere('m.name', 'LIKE', "%{$search}%")
                  ->orWhere('a_item.name', 'LIKE', "%{$search}%")
                  ->orWhere('a_item.asset_tag', 'LIKE', "%{$search}%")
                  ->orWhere('a_target.name', 'LIKE', "%{$search}%")
                  ->orWhere('a_target.asset_tag', 'LIKE', "%{$search}%")
                  ->orWhereRaw("CONCAT(COALESCE({$prefix}u.first_name,''), ' ', COALESCE({$prefix}u.last_name,'')) LIKE ?", ["%{$search}%"]);
            });
        }

        $logs = $query->orderBy('l.id', 'desc')->limit(150)->get()->map(function ($r) {
            $isMaint = ($r->item_type === Maintenance::class);
            return [
                'id'          => (int) $r->id,
                'waktu'       => $r->action_date ?: $r->created_at,
                'actor'       => trim((string) $r->actor_name) ?: 'System',
                'action_type' => $isMaint ? ('maintenance:' . $r->action_type) : $r->action_type,
                'asset_id'    => $r->asset_id,
                'asset_tag'   => $r->asset_tag,
                'asset_name'  => $r->asset_name,
                'detail'      => $isMaint ? ($r->maint_name ?: 'Maintenance Cleaning') : ($r->note ?: '-'),
                'source'      => $isMaint ? 'MaintenanceObserver' : ($r->action_source ?: 'annual_cleaning'),
            ];
        });

        return response()->json(['ok' => true, 'items' => $logs]);
    }

    /**
     * Catat aktivitas cleaning langsung ke tabel native st76_action_logs Snipe-IT (tanpa tabel log terpisah).
     */
    protected function recordSnipeitActionLog(int $assetId, string $actionType, string $note, array $meta = []): void
    {
        try {
            $log              = new Actionlog();
            $log->item_type   = Asset::class;
            $log->item_id     = $assetId;
            $log->created_at  = date('Y-m-d H:i:s');
            $log->action_date = date('Y-m-d H:i:s');
            $log->created_by  = auth()->id();
            $log->note        = $note;
            if (!empty($meta)) {
                $log->log_meta = json_encode($meta);
            }
            $log->setActionSource('annual_cleaning');
            $log->logaction($actionType);
        } catch (Throwable $e) {
            // Non-blocking: kegagalan penulisan log tidak boleh menggagalkan transaksi utama
        }
    }

    /**
     * Simpan pengaturan target % OKR & mapping kategori perangkat.
     */
    public function updateSettings(Request $request)
    {
        self::ensureTables();

        $targetPct = (float) $request->input('target_okr_pct', 100);
        $targetPct = max(1, min(100, $targetPct));

        DB::table(self::SETTINGS_TABLE)->updateOrInsert(
            ['setting_key' => 'target_okr_pct'],
            ['setting_value' => (string) $targetPct, 'updated_at' => now()]
        );

        $catInput = $request->input('category_map');
        if (is_array($catInput)) {
            $cleanMap = [];
            foreach (self::DEFAULT_CATEGORY_MAP as $g => $defs) {
                $cleanMap[$g] = isset($catInput[$g]) && is_array($catInput[$g])
                    ? array_values(array_unique(array_map('intval', $catInput[$g])))
                    : $defs;
            }
            DB::table(self::SETTINGS_TABLE)->updateOrInsert(
                ['setting_key' => 'category_map'],
                ['setting_value' => json_encode($cleanMap), 'updated_at' => now()]
            );
        }

        $signerInput = $request->input('report_signers');
        if (is_array($signerInput)) {
            $currentSigners = $this->getReportSigners();
            foreach ($currentSigners as $k => $v) {
                if (array_key_exists($k, $signerInput)) {
                    $currentSigners[$k] = trim((string) $signerInput[$k]);
                }
            }
            DB::table(self::SETTINGS_TABLE)->updateOrInsert(
                ['setting_key' => 'report_signers'],
                ['setting_value' => json_encode($currentSigners), 'updated_at' => now()]
            );
        }

        return redirect()->back()->with('success', "Pengaturan target OKR ({$targetPct}%), pemetaan kategori & penanda tangan laporan berhasil disimpan.");
    }

    /**
     * Halaman Cetak Laporan Formal A4 Landscape (Range Waktu & Rekap OKR Kuartal).
     */
    public function printReport(Request $request)
    {
        self::ensureTables();

        $tahun        = (int) $request->input('tahun', date('Y'));
        $targetOkrPct = $this->getTargetOkrPct();
        $filtered     = $this->buildFilteredQuery($request, $tahun);
        $scorecard    = $this->computeOkrScorecard($tahun, $targetOkrPct, $filtered);

        $rows        = $filtered['rows'];
        $filterMode  = $filtered['filterMode'];
        $kuartal     = $filtered['kuartal'];
        $dateFrom    = $filtered['dateFrom'];
        $dateTo      = $filtered['dateTo'];
        $deviceGroup = $filtered['deviceGroup'];

        $total     = $rows->count();
        $completed = $rows->where('status', 'completed')->count();
        $pending   = $total - $completed;
        $pct       = $total > 0 ? round(($completed / $total) * 100, 1) : 0.0;

        $savedSigners = $this->getReportSigners();

        // Pilih pelaksana terbanyak yang bukan akun bot/API
        $dominantStaff = '';
        $staffCounts   = [];
        foreach ($rows->where('status', 'completed') as $r) {
            $sn = trim((string) ($r->staf_nama ?? ''));
            if ($this->isBotStaffName($sn)) {
                continue;
            }
            $staffCounts[$sn] = ($staffCounts[$sn] ?? 0) + 1;
        }
        if (!empty($staffCounts)) {
            arsort($staffCounts);
            $dominantStaff = (string) array_key_first($staffCounts);
        }

        $loggedUserName = auth()->user()
            ? (auth()->user()->display_name ?: trim(auth()->user()->first_name . ' ' . auth()->user()->last_name))
            : '';
        if ($this->isBotStaffName($loggedUserName)) {
            $loggedUserName = '';
        }

        $autoLeftName = $savedSigners['left_name'] !== ''
            ? $savedSigners['left_name']
            : ($dominantStaff !== '' ? $dominantStaff : ($loggedUserName !== '' ? $loggedUserName : 'Moh. Zulham Fahmi'));

        $signers = [
            'left_label'  => trim((string) $request->input('sign_left_label', $savedSigners['left_label'])) ?: 'Dilaksanakan Oleh,',
            'left_role'   => trim((string) $request->input('sign_left_role', $savedSigners['left_role'])) ?: 'Staff IT',
            'left_name'   => trim((string) $request->input('sign_left_name', $autoLeftName)),
            'mid_label'   => trim((string) $request->input('sign_mid_label', $savedSigners['mid_label'])) ?: 'Diperiksa Oleh,',
            'mid_role'    => trim((string) $request->input('sign_mid_role', $savedSigners['mid_role'])) ?: 'Unit Head Hardware Infrastruktur',
            'mid_name'    => trim((string) $request->input('sign_mid_name', $savedSigners['mid_name'] ?: 'Bakhtiyar Sierad')),
            'right_label' => trim((string) $request->input('sign_right_label', $savedSigners['right_label'])) ?: 'Disetujui Oleh,',
            'right_role'  => trim((string) $request->input('sign_right_role', $savedSigners['right_role'])) ?: 'Dept. Head IT / Manajemen',
            'right_name'  => trim((string) $request->input('sign_right_name', $savedSigners['right_name'])),
        ];

        $defaultStaf   = $signers['left_name'];
        $defaultAtasan = $signers['mid_name'];
        $printedByName = $loggedUserName !== '' ? $loggedUserName : ($defaultAtasan ?: 'Admin IT');

        $periodeLabel = $filterMode === 'range'
            ? (($dateFrom ?: 'Awal') . ' s/d ' . ($dateTo ?: 'Sekarang'))
            : ($kuartal === 'ALL' ? "Tahun {$tahun} (Q1–Q4)" : "{$tahun} — " . (self::QUARTER_MONTHS[$kuartal]['label'] ?? $kuartal));

        $groupLabels   = self::GROUP_LABELS;
        $quarterMonths = self::QUARTER_MONTHS;
        $heskStatusMap = BmHeskTicketingService::STATUS_MAP;

        return view('custom.annual_cleaning_report', compact(
            'rows',
            'tahun',
            'filterMode',
            'kuartal',
            'dateFrom',
            'dateTo',
            'deviceGroup',
            'periodeLabel',
            'scorecard',
            'total',
            'completed',
            'pending',
            'pct',
            'targetOkrPct',
            'signers',
            'printedByName',
            'defaultStaf',
            'defaultAtasan',
            'groupLabels',
            'quarterMonths',
            'heskStatusMap'
        ));
    }

    /**
     * Ekspor Spreadsheet Excel (.xls) Sesuai Filter Range Waktu & OKR Kuartal.
     */
    public function exportExcel(Request $request)
    {
        self::ensureTables();

        $tahun        = (int) $request->input('tahun', date('Y'));
        $targetOkrPct = $this->getTargetOkrPct();
        $filtered     = $this->buildFilteredQuery($request, $tahun);
        $scorecard    = $this->computeOkrScorecard($tahun, $targetOkrPct, $filtered);

        $rows        = $filtered['rows'];
        $filterMode  = $filtered['filterMode'];
        $kuartal     = $filtered['kuartal'];
        $dateFrom    = $filtered['dateFrom'];
        $dateTo      = $filtered['dateTo'];
        $groupLabels = self::GROUP_LABELS;
        $heskStatusMap = BmHeskTicketingService::STATUS_MAP;

        $periodeSlug = $filterMode === 'range'
            ? (($dateFrom ?: 'all') . '_sd_' . ($dateTo ?: 'now'))
            : ($tahun . '_' . strtolower($kuartal));

        $filename = "Laporan_Cleaning_Hardware_Tahunan_{$periodeSlug}_" . date('Ymd_His') . '.xls';

        return response()
            ->view('custom.annual_cleaning_excel', compact(
                'rows',
                'tahun',
                'filterMode',
                'kuartal',
                'dateFrom',
                'dateTo',
                'scorecard',
                'targetOkrPct',
                'groupLabels',
                'heskStatusMap'
            ))
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    protected function buildTicketSubject(int $tahun, string $kuartal, object $asset): string
    {
        $name = trim((string) ($asset->asset_name ?: $asset->model_name ?: 'Hardware'));
        $tag  = trim((string) ($asset->asset_tag ?? ''));
        $loc  = trim((string) ($asset->location_name ?? ''));
        $parts = array_filter([
            'Requested',
            "Cleaning Hardware {$tahun} ({$kuartal})",
            $name,
            $tag !== '' ? "[{$tag}]" : '',
            ($loc !== '' && $loc !== '-') ? $loc : '',
        ]);
        return mb_substr(implode(' - ', $parts), 0, 250);
    }

    protected function buildTicketPayload(
        object $asset,
        int $tahun,
        string $kuartal,
        int $heskCategoryId,
        int $heskOwnerId,
        string $dueDate,
        array $activeFields,
        string $ownerLabel,
        string $actorLabel,
        int $actorStaffId
    ): array {
        $groupLabel = self::GROUP_LABELS[$asset->device_group ?? 'komputer'] ?? strtoupper((string) ($asset->device_group ?? 'Hardware'));
        $subject    = $this->buildTicketSubject($tahun, $kuartal, $asset);
        $customs    = $this->hesk->buildCustomFieldsForAsset($asset, $heskCategoryId, $activeFields);

        $msgLines = [
            "Agenda Tahunan Cleaning Hardware {$tahun} (Target OKR: {$kuartal}).",
            '',
            "Kode Aset: " . ($asset->asset_tag ?: '-'),
            "Nama Perangkat: " . ($asset->asset_name ?: $asset->model_name ?: '-'),
            "Kelompok: {$groupLabel}",
            "Kategori Snipe-IT: " . ($asset->category_name ?: '-'),
            "Perusahaan: " . ($asset->company_name ?: '-'),
            "Lokasi: " . ($asset->location_name ?: '-'),
            "Target Kuartal: {$kuartal}",
            "Target Due Date: " . substr($dueDate, 0, 10),
            '',
            'Tiket ini dibuat otomatis dari modul Cleaning Hardware Tahunan BMSnipe-IT.',
            'Realisasi dan penutupan tiket dilakukan langsung dari form Cleaning BMSnipe-IT.',
        ];

        return [
            'category'       => $heskCategoryId,
            'owner'          => $heskOwnerId,
            'owner_label'    => $ownerLabel,
            'actor_label'    => $actorLabel,
            'actor_staff_id' => $actorStaffId,
            'priority'       => '3',
            'due_date'       => $dueDate,
            'subject'        => $subject,
            'message'        => implode("\n", $msgLines),
            'name'           => 'BMSnipe-IT Cleaning Scheduler',
            'email'          => 'bm.it.notif@royalcorp.co.id',
            'customs'        => $customs,
        ];
    }
}
