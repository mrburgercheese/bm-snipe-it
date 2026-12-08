<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use PDO;
use Throwable;

/**
 * Service integrasi langsung BMSnipe-IT <-> HESK ITSM Database (helpdesk).
 * Dirancang one-way & idempotent agar aman dari infinite loop maupun double-ticket/reply.
 */
class BmHeskTicketingService
{
    private string $host;
    private int $port;
    private string $database;
    private string $username;
    private string $password;
    private string $prefix;
    private string $baseUrl;
    private ?PDO $pdo = null;

    public const STATUS_MAP = [
        0 => 'New',
        1 => 'Waiting Reply',
        2 => 'Replied',
        3 => 'Resolved',
        4 => 'In Progress',
        5 => 'On Hold',
    ];

    public function __construct()
    {
        $this->host     = (string) env('HESK_DB_HOST', 'dbsaltic.royalcorp.co.id');
        $this->port     = (int) env('HESK_DB_PORT', 3306);
        $this->database = (string) env('HESK_DB_DATABASE', 'helpdesk');
        $this->username = (string) env('HESK_DB_USERNAME', 'root');
        $this->password = (string) env('HESK_DB_PASSWORD', 'Roy@l4b@d!');
        $this->prefix   = preg_replace('/[^A-Za-z0-9_]/', '', (string) env('HESK_TABLE_PREFIX', 'hesk_'));
        $this->baseUrl  = rtrim((string) env('HESK_BASE_URL', 'https://itsm.royalcorp.co.id'), '/');
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getTicketUrl(string $trackId): string
    {
        return $this->baseUrl . '/admin/admin_ticket.php?track=' . urlencode($trackId);
    }

    public function table(string $name): string
    {
        return $this->prefix . preg_replace('/[^A-Za-z0-9_]/', '', $name);
    }

    public function pdo(): PDO
    {
        if ($this->pdo instanceof PDO) {
            return $this->pdo;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $this->host,
            $this->port,
            $this->database
        );

        $this->pdo = new PDO($dsn, $this->username, $this->password, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT            => 8,
        ]);
        $this->pdo->exec("SET SESSION sql_mode = ''");

        return $this->pdo;
    }

    public function testConnection(): array
    {
        try {
            $pdo = $this->pdo();
            $t   = $this->table('tickets');
            $pdo->query("SELECT 1 FROM `{$t}` LIMIT 1");
            return ['ok' => true, 'message' => 'Koneksi database HESK ITSM aktif.'];
        } catch (Throwable $e) {
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Ambil daftar kategori aktif langsung dari tabel hesk_categories.
     */
    public function getActiveCategories(): array
    {
        try {
            $t    = $this->table('categories');
            $stmt = $this->pdo()->query(
                "SELECT id, name, cat_order, type, default_due_date_amount, default_due_date_unit
                 FROM `{$t}`
                 ORDER BY cat_order ASC, id ASC"
            );
            return $stmt->fetchAll() ?: [];
        } catch (Throwable $e) {
            Log::warning('BmHeskTicketingService::getActiveCategories failed: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Ambil seluruh custom field yang berstatus aktif (`use = '1'`) dari hesk_custom_fields.
     */
    public function getActiveCustomFields(): array
    {
        try {
            $t    = $this->table('custom_fields');
            $stmt = $this->pdo()->query(
                "SELECT id, `use`, name, type, req, value, category
                 FROM `{$t}`
                 WHERE `use` = '1'
                 ORDER BY `order` ASC, id ASC"
            );
            $rows = $stmt->fetchAll() ?: [];
            foreach ($rows as &$row) {
                $nameArr = json_decode((string) ($row['name'] ?? ''), true);
                $valArr  = json_decode((string) ($row['value'] ?? ''), true);
                $catArr  = json_decode((string) ($row['category'] ?? ''), true);

                $row['label']           = is_array($nameArr) ? (string) (reset($nameArr) ?: ('Custom ' . $row['id'])) : (string) $row['name'];
                $row['options']         = is_array($valArr) && isset($valArr['select_options']) && is_array($valArr['select_options'])
                    ? $valArr['select_options']
                    : [];
                $row['max_length']      = is_array($valArr) && isset($valArr['max_length']) ? (int) $valArr['max_length'] : 255;
                $row['category_scopes'] = is_array($catArr) ? array_map('intval', $catArr) : [];
            }
            unset($row);

            return $rows;
        } catch (Throwable $e) {
            Log::warning('BmHeskTicketingService::getActiveCustomFields failed: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Ambil daftar staff aktif dari hesk_users.
     */
    public function getStaffUsers(): array
    {
        try {
            $t    = $this->table('users');
            $stmt = $this->pdo()->query(
                "SELECT id, user, name, email, isadmin, categories
                 FROM `{$t}`
                 ORDER BY name ASC"
            );
            return $stmt->fetchAll() ?: [];
        } catch (Throwable $e) {
            Log::warning('BmHeskTicketingService::getStaffUsers failed: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Mapping user Snipe-IT ke staff HESK (mengikuti Rule 40 + fallback match username/email).
     */
    public function mapSnipeitUserToHeskStaff($snipeUser): array
    {
        $hardMap = [
            2    => ['id' => 10, 'user' => 'bakhtiyar', 'name' => 'Bakhtiyar Sierad'],
            1991 => ['id' => 35, 'user' => 'moh.fahmi', 'name' => 'Zulham Fahmi'],
        ];

        $snipeId = $snipeUser ? (int) $snipeUser->id : 0;
        if (isset($hardMap[$snipeId])) {
            return $hardMap[$snipeId];
        }

        $users = $this->getStaffUsers();
        if ($snipeUser && !empty($users)) {
            $uname = strtolower(trim((string) ($snipeUser->username ?? '')));
            $email = strtolower(trim((string) ($snipeUser->email ?? '')));
            $fname = strtolower(trim((string) ($snipeUser->first_name ?? '')));

            foreach ($users as $hu) {
                if ($uname !== '' && strtolower(trim((string) $hu['user'])) === $uname) {
                    return ['id' => (int) $hu['id'], 'user' => (string) $hu['user'], 'name' => (string) $hu['name']];
                }
                if ($email !== '' && strtolower(trim((string) $hu['email'])) === $email) {
                    return ['id' => (int) $hu['id'], 'user' => (string) $hu['user'], 'name' => (string) $hu['name']];
                }
            }
            if ($fname !== '') {
                foreach ($users as $hu) {
                    if (strpos(strtolower((string) $hu['name']), $fname) !== false) {
                        return ['id' => (int) $hu['id'], 'user' => (string) $hu['user'], 'name' => (string) $hu['name']];
                    }
                }
            }
        }

        return ['id' => 10, 'user' => 'bakhtiyar', 'name' => 'Bakhtiyar Sierad'];
    }

    /**
     * Hitung due_date default sesuai aturan native kategori HESK (Rule 40: default +3 hari jika null).
     */
    public function computeDueDate(int $categoryId, ?string $overrideDate = null): string
    {
        if (!empty($overrideDate) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $overrideDate)) {
            return $overrideDate . ' 23:59:59';
        }

        $days = 3;
        $cats = $this->getActiveCategories();
        foreach ($cats as $cat) {
            if ((int) $cat['id'] === $categoryId && !empty($cat['default_due_date_amount'])) {
                $amt  = max(1, (int) $cat['default_due_date_amount']);
                $unit = strtolower((string) ($cat['default_due_date_unit'] ?? 'day'));
                $ts   = strtotime("+{$amt} {$unit}");
                if ($ts !== false) {
                    return date('Y-m-d 23:59:59', $ts);
                }
            }
        }

        return date('Y-m-d 23:59:59', strtotime("+{$days} days"));
    }

    /**
     * Petakan custom field aktif ITSM (custom1..custom50) berdasarkan data aset Snipe-IT & kategori HESK.
     */
    public function buildCustomFieldsForAsset(object $assetMeta, int $heskCategoryId, array $activeFields, array $overrides = []): array
    {
        $customs = [];
        for ($i = 1; $i <= 50; $i++) {
            $customs['custom' . $i] = '';
        }

        $companyName = trim((string) ($assetMeta->company_name ?? ''));
        $assetTag    = strtoupper(trim((string) ($assetMeta->asset_tag ?? '')));
        $locName     = trim((string) ($assetMeta->location_name ?? ''));
        $deviceGroup = strtolower(trim((string) ($assetMeta->device_group ?? '')));
        $catName     = trim((string) ($assetMeta->category_name ?? ''));
        $ipAddress   = trim((string) ($assetMeta->ip_address ?? ''));
        $phoneExt    = trim((string) ($overrides['custom4'] ?? ($assetMeta->user_phone ?? '')));

        foreach ($activeFields as $f) {
            $fid    = (int) $f['id'];
            $key    = 'custom' . $fid;
            $scopes = $f['category_scopes'] ?? [];
            $inCat  = empty($scopes) || in_array($heskCategoryId, $scopes, true);
            $opts   = $f['options'] ?? [];
            $maxLen = max(1, (int) ($f['max_length'] ?? 255));

            if (isset($overrides[$key]) && trim((string) $overrides[$key]) !== '') {
                $customs[$key] = mb_substr(trim((string) $overrides[$key]), 0, $maxLen);
                continue;
            }

            switch ($fid) {
                case 1: // Department
                    $customs[$key] = $this->matchOption($opts, 'Information Technology (IT)', 'Information Technology (IT)');
                    break;
                case 2: // Company Name
                    $customs[$key] = $this->resolveCompanyOption($opts, $companyName, $assetTag);
                    break;
                case 3: // Request Type
                    $customs[$key] = $this->matchOption($opts, 'HARDWARE', 'HARDWARE');
                    break;
                case 4: // Ext or Phone Number
                    $customs[$key] = $phoneExt !== '' ? mb_substr($phoneExt, 0, $maxLen) : ($inCat ? '-' : '');
                    break;
                case 5: // Branches
                    $customs[$key] = $this->resolveBranchOption($opts, $locName, $assetTag);
                    break;
                case 6: // IP Address or Any Desk ID (max_length 25)
                    $customs[$key] = $ipAddress !== '' ? mb_substr($ipAddress, 0, $maxLen) : ($inCat ? '-' : '');
                    break;
                case 7: // Category2 Hardware Subcategory (selalu diisi agar terbaca di laporan ITSM)
                    $customs[$key] = $this->resolveSubcategoryOption($opts, $deviceGroup, $catName);
                    break;
                default:
                    if ($inCat && !empty($opts)) {
                        $customs[$key] = (string) $opts[0];
                    }
                    break;
            }
        }

        return $customs;
    }

    private function matchOption(array $options, string $preferred, string $fallback): string
    {
        if (empty($options)) {
            return $fallback;
        }
        $prefLower = strtolower(html_entity_decode($preferred, ENT_QUOTES, 'UTF-8'));
        foreach ($options as $opt) {
            $optDecoded = strtolower(html_entity_decode((string) $opt, ENT_QUOTES, 'UTF-8'));
            if ($optDecoded === $prefLower) {
                return (string) $opt;
            }
        }
        foreach ($options as $opt) {
            $optDecoded = strtolower(html_entity_decode((string) $opt, ENT_QUOTES, 'UTF-8'));
            if (strpos($optDecoded, $prefLower) !== false || strpos($prefLower, $optDecoded) !== false) {
                return (string) $opt;
            }
        }
        return $fallback;
    }

    private function resolveCompanyOption(array $options, string $companyName, string $assetTag): string
    {
        $needle = $companyName;
        if ($needle === '') {
            if (strpos($assetTag, 'RAS') === 0) {
                $needle = 'PT. Royal Abadi Sejahtera';
            } elseif (strpos($assetTag, 'ACA') === 0) {
                $needle = 'PT. Anugerah Cemerlang Abadi';
            } elseif (strpos($assetTag, 'BCP') === 0) {
                $needle = 'PT. Bangun Cipta Primantara';
            } elseif (strpos($assetTag, 'CAM') === 0) {
                $needle = 'PT. Cemerlang Abadi Mulia';
            } else {
                $needle = 'PT. Bestari Mulia';
            }
        } else {
            // Normalisasi nama PT Snipe-IT (misal "PT. Bestari Mulia" vs "PT BESTARI MULIA")
            $norm = preg_replace('/[^a-z0-9 ]/', '', strtolower($needle));
            foreach ($options as $opt) {
                $optNorm = preg_replace('/[^a-z0-9 ]/', '', strtolower(html_entity_decode((string) $opt, ENT_QUOTES, 'UTF-8')));
                if ($optNorm !== '' && (strpos($optNorm, $norm) !== false || strpos($norm, $optNorm) !== false)) {
                    return (string) $opt;
                }
            }
        }

        return $this->matchOption($options, $needle, 'PT. Bestari Mulia');
    }

    private function resolveBranchOption(array $options, string $locName, string $assetTag): string
    {
        $haystack = strtolower($locName . ' ' . $assetTag);
        $aliasMap = [
            'bali'      => 'BALI',
            'denpasar'  => 'DENPASAR',
            'jember'    => 'JEMBER',
            'kediri'    => 'KEDIRI',
            'makasar'   => 'MAKASAR',
            'makassar'  => 'MAKASAR',
            '-mks'      => 'MAKASAR',
            'manado'    => 'MANADO',
            '-mnd'      => 'MANADO',
            'samarinda' => 'SAMARINDA',
            '-smd'      => 'SAMARINDA',
            'semarang'  => 'SEMARANG',
            '-smg'      => 'SEMARANG',
            'surabaya'  => 'SURABAYA',
            'yogyakarta'=> 'YOGYAKARTA',
            'jogja'     => 'YOGYAKARTA',
            'tangerang' => 'TANGERANG',
            'jakarta'   => 'JAKARTA',
            'cirebon'   => 'CIREBON',
            'cikampek'  => 'CIKAMPEK',
            'lampung'   => 'LAMPUNG',
            'medan'     => 'MEDAN',
            'palembang' => 'PALEMBANG',
            'pekanbaru' => 'PEKANBARU',
            'banyumas'  => 'BANYUMAS',
            'narogong'  => 'NAROGONG',
            'meruya'    => 'MERUYA',
            'sukabumi'  => 'SUKABUMI',
            'tasik'     => 'TASIK',
            'krian'     => 'PUSAT',
            'pusat'     => 'PUSAT',
            'sidoarjo'  => 'PUSAT',
        ];

        foreach ($aliasMap as $kw => $branch) {
            if (strpos($haystack, $kw) !== false) {
                return $this->matchOption($options, $branch, $branch);
            }
        }

        foreach ($options as $opt) {
            $optL = strtolower(trim((string) $opt));
            if ($optL !== '' && strpos($haystack, $optL) !== false) {
                return (string) $opt;
            }
        }

        return $this->matchOption($options, 'PUSAT', 'PUSAT');
    }

    private function resolveSubcategoryOption(array $options, string $deviceGroup, string $catName): string
    {
        $catL = strtolower($catName);
        if ($deviceGroup === 'cctv' || strpos($catL, 'cctv') !== false) {
            return $this->matchOption($options, 'Hardware - CCTV', 'Hardware - CCTV');
        }
        if (strpos($catL, 'scan') !== false) {
            return $this->matchOption($options, 'Hardware - Scanners', 'Hardware - Scanners');
        }
        if ($deviceGroup === 'printer' || strpos($catL, 'printer') !== false) {
            return $this->matchOption($options, 'Hardware - Printers', 'Hardware - Printers');
        }
        if (strpos($catL, 'router') !== false || strpos($catL, 'switch') !== false || strpos($catL, 'access point') !== false) {
            return $this->matchOption($options, 'Hardware - Internet', 'Hardware - Internet');
        }
        return $this->matchOption($options, 'Hardware - Computer & Peripherals', 'Hardware - Computer &amp; Peripherals');
    }

    /**
     * Generate trackid unik format HESK 10-char Base32 (XXX-XXX-XXXX).
     */
    public function generateUniqueTrackId(): string
    {
        $chars = 'AEUYBDGHJLMNPQRSTVWXZ23456789';
        $len   = strlen($chars);
        $table = $this->table('tickets');
        $stmt  = $this->pdo()->prepare("SELECT COUNT(*) FROM `{$table}` WHERE trackid = ?");

        for ($attempt = 0; $attempt < 20; $attempt++) {
            $raw = '';
            for ($i = 0; $i < 10; $i++) {
                $raw .= $chars[random_int(0, $len - 1)];
            }
            $trackid = substr($raw, 0, 3) . '-' . substr($raw, 3, 3) . '-' . substr($raw, 6, 4);
            $stmt->execute([$trackid]);
            if ((int) $stmt->fetchColumn() === 0) {
                return $trackid;
            }
        }

        throw new \RuntimeException('Gagal menghasilkan trackid unik HESK setelah 20 percobaan.');
    }

    /**
     * Konversi teks plain menjadi paragraf <p> HTML standar HESK.
     */
    public function formatHeskHtml(string $plainText): string
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", trim($plainText));
        if ($normalized === '') {
            return '<p>-</p>';
        }
        $lines = explode("\n", $normalized);
        $out   = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                $out[] = '<p>&nbsp;</p>';
            } else {
                $out[] = '<p>' . htmlspecialchars($trimmed, ENT_QUOTES, 'UTF-8') . '</p>';
            }
        }
        return implode("\n", $out);
    }

    /**
     * Buat tiket baru di database HESK ITSM.
     */
    public function createTicket(array $params): array
    {
        $pdo   = $this->pdo();
        $table = $this->table('tickets');

        $trackid    = $this->generateUniqueTrackId();
        $now        = date('Y-m-d H:i:s');
        $histTime   = date('d/m/Y H:i:s');
        $categoryId = (int) ($params['category'] ?? 11);
        $ownerId    = (int) ($params['owner'] ?? 0);
        $dueDate    = (string) ($params['due_date'] ?? $this->computeDueDate($categoryId));
        $subject    = mb_substr(trim((string) $params['subject']), 0, 250);
        $message    = trim((string) $params['message']);
        $msgHtml    = $this->formatHeskHtml($message);
        $reqName    = mb_substr(trim((string) ($params['name'] ?? 'BMSnipe-IT Annual Cleaning')), 0, 250);
        $reqEmail   = mb_substr(trim((string) ($params['email'] ?? 'bm.it.notif@royalcorp.co.id')), 0, 255);
        $priority   = (string) ($params['priority'] ?? '3');
        $customs    = $params['customs'] ?? [];

        $history = '<li class="smaller">' . $histTime . ' | submitted by Customer</li>';
        $assignedBy = null;
        if ($ownerId > 0) {
            $ownerLabel = trim((string) ($params['owner_label'] ?? ('Staff #' . $ownerId)));
            $actorLabel = trim((string) ($params['actor_label'] ?? 'BMSnipe-IT System'));
            $history   .= '<li class="smaller">' . $histTime . ' | assigned to ' . htmlspecialchars($ownerLabel, ENT_QUOTES, 'UTF-8') . ' by ' . htmlspecialchars($actorLabel, ENT_QUOTES, 'UTF-8') . '</li>';
            $assignedBy = (int) ($params['actor_staff_id'] ?? $ownerId);
        }

        $columns = [
            'trackid', 'name', 'email', 'category', 'priority', 'subject', 'message', 'message_html',
            'dt', 'lastchange', 'due_date', 'ip', 'language', 'status', 'openedby', 'replies', 'staffreplies',
            'owner', 'assignedby', 'time_worked', 'lastreplier', 'archive', 'locked', 'attachments', 'merged', 'history',
        ];
        $values = [
            $trackid, $reqName, $reqEmail, $categoryId, $priority, $subject, $message, $msgHtml,
            $now, $now, $dueDate, '172.16.152.45', null, 0, 0, 0, 0,
            $ownerId, $assignedBy, '00:00:00', '0', '0', '0', '', '', $history,
        ];

        for ($i = 1; $i <= 50; $i++) {
            $col       = 'custom' . $i;
            $columns[] = $col;
            $values[]  = (string) ($customs[$col] ?? '');
        }

        $placeholders = implode(', ', array_fill(0, count($columns), '?'));
        $colSql       = '`' . implode('`, `', $columns) . '`';

        $stmt = $pdo->prepare("INSERT INTO `{$table}` ({$colSql}) VALUES ({$placeholders})");
        $stmt->execute($values);

        return [
            'ticket_id'  => (int) $pdo->lastInsertId(),
            'trackid'    => $trackid,
            'created_at' => $now,
            'due_date'   => $dueDate,
        ];
    }

    /**
     * Posting balasan resmi ke hesk_replies dan resolve tiket ke status = 3 (Rule 40).
     */
    public function replyAndResolveTicket(
        int $ticketId,
        string $trackId,
        int $staffId,
        string $staffName,
        string $staffUser,
        string $replyText
    ): array {
        $pdo          = $this->pdo();
        $ticketsTable = $this->table('tickets');
        $repliesTable = $this->table('replies');

        // Cari tiket berdasarkan id atau trackid
        if ($ticketId > 0) {
            $stmt = $pdo->prepare("SELECT id, trackid, status, firstreply, firstreplyby, owner, history FROM `{$ticketsTable}` WHERE id = ? LIMIT 1");
            $stmt->execute([$ticketId]);
        } else {
            $stmt = $pdo->prepare("SELECT id, trackid, status, firstreply, firstreplyby, owner, history FROM `{$ticketsTable}` WHERE trackid = ? LIMIT 1");
            $stmt->execute([$trackId]);
        }
        $ticket = $stmt->fetch();
        if (!$ticket) {
            throw new \RuntimeException("Tiket HESK {$trackId} tidak ditemukan di database helpdesk.");
        }

        $resolvedTicketId = (int) $ticket['id'];
        $now              = date('Y-m-d H:i:s');
        $histTime         = date('d/m/Y H:i:s');
        $replyHtml        = $this->formatHeskHtml($replyText);

        $pdo->beginTransaction();
        try {
            $ins = $pdo->prepare(
                "INSERT INTO `{$repliesTable}` (`replyto`, `name`, `message`, `message_html`, `dt`, `attachments`, `staffid`, `read`)
                 VALUES (?, ?, ?, ?, ?, '', ?, '0')"
            );
            $ins->execute([
                $resolvedTicketId,
                $staffName,
                $replyText,
                $replyHtml,
                $now,
                $staffId,
            ]);
            $replyId = (int) $pdo->lastInsertId();

            $newHistLine = '<li class="smaller">' . $histTime . ' | status changed to Resolved by '
                . htmlspecialchars($staffName, ENT_QUOTES, 'UTF-8')
                . ' (' . htmlspecialchars($staffUser, ENT_QUOTES, 'UTF-8') . ')</li>';
            $updatedHistory = (string) ($ticket['history'] ?? '') . $newHistLine;

            $firstReplySql = empty($ticket['firstreply']) ? '`firstreply` = ?, `firstreplyby` = ?,' : '';
            $ownerSql      = ((int) ($ticket['owner'] ?? 0) === 0) ? '`owner` = ?,' : '';

            $updParams = [$now, $staffId, $staffId];
            if ($firstReplySql !== '') {
                $updParams[] = $now;
                $updParams[] = $staffId;
            }
            if ($ownerSql !== '') {
                $updParams[] = $staffId;
            }
            $updParams[] = $now;
            $updParams[] = $updatedHistory;
            $updParams[] = $resolvedTicketId;

            $updSql = "UPDATE `{$ticketsTable}`
                       SET `status` = 3,
                           `closedat` = ?,
                           `closedby` = ?,
                           `replierid` = ?,
                           {$firstReplySql}
                           {$ownerSql}
                           `lastreplier` = '1',
                           `lastchange` = ?,
                           `replies` = `replies` + 1,
                           `staffreplies` = `staffreplies` + 1,
                           `history` = ?
                       WHERE `id` = ?";

            $upd = $pdo->prepare($updSql);
            $upd->execute($updParams);

            $pdo->commit();

            return [
                'ticket_id'   => $resolvedTicketId,
                'reply_id'    => $replyId,
                'resolved_at' => $now,
            ];
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Read-only pull status tiket dari HESK untuk sinkronisasi satu arah (anti infinite loop).
     */
    public function fetchTicketStatuses(array $trackIds): array
    {
        $cleanIds = array_values(array_unique(array_filter(array_map('trim', $trackIds))));
        if (empty($cleanIds)) {
            return [];
        }

        $ticketsTable = $this->table('tickets');
        $placeholders = implode(', ', array_fill(0, count($cleanIds), '?'));
        $stmt         = $this->pdo()->prepare(
            "SELECT id, trackid, status, closedat, lastchange, owner, archive
             FROM `{$ticketsTable}`
             WHERE trackid IN ({$placeholders})"
        );
        $stmt->execute($cleanIds);
        $rows = $stmt->fetchAll() ?: [];

        $map = [];
        foreach ($rows as $row) {
            $map[(string) $row['trackid']] = $row;
        }
        return $map;
    }
}
