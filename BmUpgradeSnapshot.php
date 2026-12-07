<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\HardwareAnalisaController;

class BmUpgradeSnapshot extends Command
{
    protected $signature = 'bm:upgrade-snapshot {--month= : Bulan snapshot format YYYY-MM (default bulan berjalan)} {--label=Closing Akhir Bulan (Auto) : Label sesi snapshot}';
    protected $description = 'Simpan snapshot bulanan Waiting List Upgrade Processor (append-only, rencana vs terealisasi) BMSnipe-IT';

    public function handle()
    {
        $month = $this->option('month') ?: date('Y-m');
        if (! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $this->error('Format bulan tidak valid. Gunakan YYYY-MM.');
            return 1;
        }

        $label = trim((string) ($this->option('label') ?: 'Closing Akhir Bulan (Auto)'));
        $controller = app(HardwareAnalisaController::class);
        $summary = $controller->storeMonthlyUpgradeSnapshot($month, 2, $label);
        $this->info("Snapshot upgrade [{$label}] bulan {$month} tersimpan: {$summary['completed_count']}/{$summary['planned_count']} selesai ({$summary['completion_rate']}%).");

        return 0;
    }
}
