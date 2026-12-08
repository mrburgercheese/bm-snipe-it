<?php

namespace App\Console\Commands;

use App\Services\BmFpbSyncService;
use Illuminate\Console\Command;

class SyncFpbMaintenanceCommand extends Command
{
    /**
     * Signature Artisan Command (independen dari WP/BMKB).
     */
    protected $signature = 'bm:sync-fpb
                            {--days=45 : Rentang hari email FPB ke belakang yang diperiksa}
                            {--limit=120 : Maksimal jumlah email FPB yang diinspeksi}';

    /**
     * Deskripsi command pada php artisan list.
     */
    protected $description = 'Sinkronisasi antrean FPB perbaikan hardware dari Lotus IMAP & Domino Web ke BMSnipe-IT';

    public function handle(BmFpbSyncService $syncService): int
    {
        $days  = max(1, (int) $this->option('days'));
        $limit = max(1, (int) $this->option('limit'));

        $this->info("[BM-FPB] Memulai sinkronisasi FPB ({$days} hari terakhir, max {$limit} email)...");

        $result = $syncService->sync($days, $limit);

        if (empty($result['success'])) {
            $this->error('[BM-FPB] Gagal: ' . ($result['message'] ?? 'Unknown error'));
            return self::FAILURE;
        }

        $this->info('[BM-FPB] ' . $result['message']);
        return self::SUCCESS;
    }
}
