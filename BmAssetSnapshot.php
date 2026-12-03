<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\BmAssetReportController;

class BmAssetSnapshot extends Command
{
    protected $signature = 'bm:asset-snapshot {--month= : Bulan snapshot format YYYY-MM (default bulan berjalan)}';
    protected $description = 'Simpan snapshot bulanan pivot Company x Kategori aset BMSnipe-IT untuk audit traceability ISO 9001:2015';

    public function handle()
    {
        $month = $this->option('month') ?: date('Y-m');
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $this->error('Format bulan tidak valid. Gunakan YYYY-MM.');
            return 1;
        }

        $controller = app(BmAssetReportController::class);
        $path = $controller->captureMonthlySnapshot($month, 'CLI-Scheduler');
        $this->info("Snapshot aset bulan {$month} berhasil disimpan ke: {$path}");

        return 0;
    }
}
