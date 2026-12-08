<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Asset;
use App\Models\Maintenance;
use App\Observers\MaintenanceObserver;

class HardwareAnalisaController extends Controller
{
    /**
     * Daftar resmi jenis upgrade hardware (Single Source of Truth)
     */
    public static function upgradeTypes(): array
    {
        return [
            'processor' => [
                'label' => 'Processor / CPU',
                'short' => 'Processor',
                'badge' => 'label-warning',
                'color' => '#b45309',
                'bg' => '#fef3c7',
                'icon' => 'fas fa-microchip',
            ],
            'disk' => [
                'label' => 'Disk / Storage',
                'short' => 'Disk / Storage',
                'badge' => 'label-info',
                'color' => '#0369a1',
                'bg' => '#e0f2fe',
                'icon' => 'fas fa-hdd',
            ],
            'ram' => [
                'label' => 'RAM / Memori',
                'short' => 'RAM',
                'badge' => 'label-primary',
                'color' => '#4338ca',
                'bg' => '#e0e7ff',
                'icon' => 'fas fa-memory',
            ],
            'network' => [
                'label' => 'Network / Power',
                'short' => 'Network / Power',
                'badge' => 'label-success',
                'color' => '#047857',
                'bg' => '#d1fae5',
                'icon' => 'fas fa-network-wired',
            ],
            'other' => [
                'label' => 'Hardware Lainnya',
                'short' => 'Lainnya',
                'badge' => 'label-default',
                'color' => '#475569',
                'bg' => '#f1f5f9',
                'icon' => 'fas fa-tools',
            ],
        ];
    }

    /**
     * Ambil ringkasan spesifikasi saat ini dari custom field Snipe-IT sesuai jenis upgrade
     */
    private function resolveAssetSpecForUpgradeType(object $asset, string $upgradeType): string
    {
        if ($upgradeType === 'processor') {
            return trim((string) ($asset->_snipeit_jenis_processor_12 ?? ''));
        }
        if ($upgradeType === 'disk') {
            $d1 = trim(trim((string) ($asset->_snipeit_jenis_disk_10 ?? '')) . ' ' . trim((string) ($asset->_snipeit_kapasitas_disk_9 ?? '')));
            $d2 = trim(trim((string) ($asset->_snipeit_jenis_disk_2_13 ?? '')) . ' ' . trim((string) ($asset->_snipeit_kapasitas_disk_2_14 ?? '')));
            return implode(' + ', array_filter([$d1, $d2]));
        }
        if ($upgradeType === 'ram') {
            return trim(trim((string) ($asset->_snipeit_jenis_ram_5 ?? '')) . ' ' . trim((string) ($asset->_snipeit_kapasitas_ram_4 ?? '')));
        }
        if ($upgradeType === 'network') {
            $ip = trim((string) ($asset->_snipeit_ip_address_2 ?? ''));
            return $ip !== '' ? 'IP: ' . $ip : '';
        }
        return '';
    }
    /**
     * Tampilkan Halaman Analisa Hardware Dinamis (Pemetaan Processor & Peremajaan Pentium/Legacy)
     */
    public function hardwareAnalysis(Request $request)
    {
        $prefix = DB::getTablePrefix();

        $cpuType = $request->input('cpu_type', 'pentium');
        $specificCpu = $request->input('specific_cpu', 'all');
        $companyId = $request->input('company_id', 'all');
        $locationId = $request->input('location_id', 'all');
        $statusId = $request->input('status_id', 'all');
        $search = trim($request->input('search', ''));
        $perPage = in_array((int)$request->input('per_page'), [25, 50, 100, 250]) ? (int)$request->input('per_page') : 25;

        // Base Query untuk seluruh aset aktif yang memiliki data processor
        $baseAssets = DB::table('assets')
            ->whereNull('assets.deleted_at')
            ->whereNotNull('assets._snipeit_jenis_processor_12')
            ->where('assets._snipeit_jenis_processor_12', '!=', '');

        // Hitung KPI Metrik Real-time (100% Dinamis dari Database)
        $countPentium = (clone $baseAssets)->where('assets._snipeit_jenis_processor_12', 'LIKE', '%Pentium%')->count();
        $countCeleronAtom = (clone $baseAssets)->where(function($q) {
            $q->where('assets._snipeit_jenis_processor_12', 'LIKE', '%Celeron%')
              ->orWhere('assets._snipeit_jenis_processor_12', 'LIKE', '%Atom%');
        })->count();
        $countNonCore = (clone $baseAssets)->where(function($q) {
            $q->where('assets._snipeit_jenis_processor_12', 'LIKE', '%Pentium%')
              ->orWhere('assets._snipeit_jenis_processor_12', 'LIKE', '%Celeron%')
              ->orWhere('assets._snipeit_jenis_processor_12', 'LIKE', '%Atom%');
        })->count();
        $countCore = (clone $baseAssets)->where(function($q) {
            $q->where('assets._snipeit_jenis_processor_12', 'LIKE', '%Core%')
              ->orWhere('assets._snipeit_jenis_processor_12', 'LIKE', '%i3%')
              ->orWhere('assets._snipeit_jenis_processor_12', 'LIKE', '%i5%')
              ->orWhere('assets._snipeit_jenis_processor_12', 'LIKE', '%i7%');
        })->count();
        $countAllWithCpu = (clone $baseAssets)->count();

        // Query untuk data tabel
        $query = (clone $baseAssets)
            ->leftJoin('models', 'assets.model_id', '=', 'models.id')
            ->leftJoin('categories', 'models.category_id', '=', 'categories.id')
            ->leftJoin('companies', 'assets.company_id', '=', 'companies.id')
            ->leftJoin('locations', 'assets.location_id', '=', 'locations.id')
            ->leftJoin('status_labels', 'assets.status_id', '=', 'status_labels.id')
            ->leftJoin('users', function($join) {
                $join->on('assets.assigned_to', '=', 'users.id')
                     ->where('assets.assigned_type', '=', 'App\\Models\\User');
            });

        // Filter CPU Family Preset
        if ($cpuType === 'pentium') {
            $query->where('assets._snipeit_jenis_processor_12', 'LIKE', '%Pentium%');
        } elseif ($cpuType === 'noncore') {
            $query->where(function($q) {
                $q->where('assets._snipeit_jenis_processor_12', 'LIKE', '%Pentium%')
                  ->orWhere('assets._snipeit_jenis_processor_12', 'LIKE', '%Celeron%')
                  ->orWhere('assets._snipeit_jenis_processor_12', 'LIKE', '%Atom%');
            });
        } elseif ($cpuType === 'celeron_atom') {
            $query->where(function($q) {
                $q->where('assets._snipeit_jenis_processor_12', 'LIKE', '%Celeron%')
                  ->orWhere('assets._snipeit_jenis_processor_12', 'LIKE', '%Atom%');
            });
        } elseif ($cpuType === 'core') {
            $query->where(function($q) {
                $q->where('assets._snipeit_jenis_processor_12', 'LIKE', '%Core%')
                  ->orWhere('assets._snipeit_jenis_processor_12', 'LIKE', '%i3%')
                  ->orWhere('assets._snipeit_jenis_processor_12', 'LIKE', '%i5%')
                  ->orWhere('assets._snipeit_jenis_processor_12', 'LIKE', '%i7%');
            });
        }

        // Filter Specific Processor Variant
        if ($specificCpu && $specificCpu !== 'all') {
            $query->where('assets._snipeit_jenis_processor_12', $specificCpu);
        }

        // Filter Company
        if ($companyId && $companyId !== 'all') {
            $query->where('assets.company_id', $companyId);
        }

        // Filter Location
        if ($locationId && $locationId !== 'all') {
            $query->where('assets.location_id', $locationId);
        }

        // Filter Status
        if ($statusId && $statusId !== 'all') {
            $query->where('assets.status_id', $statusId);
        }

        // Filter Search
        if (!empty($search)) {
            $query->where(function($q) use ($search, $prefix) {
                $q->where('assets.asset_tag', 'LIKE', "%{$search}%")
                  ->orWhere('assets.name', 'LIKE', "%{$search}%")
                  ->orWhere('assets._snipeit_jenis_processor_12', 'LIKE', "%{$search}%")
                  ->orWhere('assets._snipeit_jenis_ram_5', 'LIKE', "%{$search}%")
                  ->orWhere('companies.name', 'LIKE', "%{$search}%")
                  ->orWhere(DB::raw("CONCAT(" . $prefix . "users.first_name, ' ', COALESCE(" . $prefix . "users.last_name, ''))"), 'LIKE', "%{$search}%");
            });
        }

        // Master Data untuk Dropdown Filter
        $companies = DB::table('companies')->orderBy('name', 'ASC')->get(['id', 'name']);
        $locations = DB::table('locations')->orderBy('name', 'ASC')->get(['id', 'name']);
        $statuses = DB::table('status_labels')->orderBy('name', 'ASC')->get(['id', 'name']);

        // Distinct list of all processor values for fine-grained dropdown
        $allProcessorVariants = (clone $baseAssets)
            ->select('assets._snipeit_jenis_processor_12 as cpu', DB::raw('count(*) as count'))
            ->groupBy('assets._snipeit_jenis_processor_12')
            ->orderBy('count', 'desc')
            ->get();

        $selectFields = [
            'assets.id',
            'assets.asset_tag',
            'assets.name as asset_name',
            'assets._snipeit_jenis_processor_12 as processor',
            'assets._snipeit_jenis_ram_5 as ram_type',
            'assets._snipeit_kapasitas_ram_4 as ram_size',
            'assets._snipeit_kapasitas_disk_9 as disk_size',
            'assets._snipeit_jenis_disk_10 as disk_type',
            'models.name as model_name',
            'categories.name as category_name',
            'companies.name as company_name',
            'locations.name as location_name',
            'status_labels.name as status_name',
            'status_labels.id as status_id',
            DB::raw("CONCAT(" . $prefix . "users.first_name, ' ', COALESCE(" . $prefix . "users.last_name, '')) as assigned_user")
        ];

        // Export ke Excel (.xls)
        if ($request->input('export') === 'excel' || $request->input('export') === '1') {
            $filename = 'Analisa_Hardware_Processor_' . strtoupper($cpuType) . '_' . date('Ymd_His') . '.xls';
            $assets = (clone $query)->select($selectFields)->orderBy('companies.name', 'ASC')->orderBy('assets.asset_tag', 'ASC')->limit(2000)->get();

            $html = view('custom.hardware_analysis_excel', compact(
                'assets',
                'countPentium',
                'countCeleronAtom',
                'countNonCore',
                'countCore',
                'countAllWithCpu',
                'cpuType',
                'specificCpu',
                'search'
            ))->render();

            return response($html, 200, [
                'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]);
        }

        // Pagination
        $assets = (clone $query)
            ->select($selectFields)
            ->orderBy('companies.name', 'ASC')
            ->orderBy('assets.asset_tag', 'ASC')
            ->paginate($perPage)
            ->appends($request->all());

        $waitingAssetIds = DB::table('bm_upgrade_waiting_list')
            ->where('status', 'waiting')
            ->where('upgrade_type', 'processor')
            ->pluck('asset_id')
            ->toArray();

        return view('custom.hardware_analysis', compact(
            'assets',
            'countPentium',
            'countCeleronAtom',
            'countNonCore',
            'countCore',
            'countAllWithCpu',
            'cpuType',
            'specificCpu',
            'companyId',
            'locationId',
            'statusId',
            'search',
            'perPage',
            'companies',
            'locations',
            'statuses',
            'allProcessorVariants',
            'waitingAssetIds'
        ));
    }

    /**
     * Tampilkan Halaman Akumulasi Stok Komponen per Kategori
     */
    public function componentStockSummary(Request $request)
    {
        $allComponentCategories = \App\Models\Category::where('category_type', 'component')
            ->with(['components' => function($q) {
                $q->with(['location']);
            }])
            ->get()
            ->filter(function($cat) {
                return $cat->components->count() > 0;
            });

        // Hanya tampilkan kategori yang memiliki sisa stok ready > 0 (hilangkan kategori yang habis)
        $dashboardCategories = $allComponentCategories->filter(function($cat) {
            return $cat->components->sum(function($c) { return $c->numRemaining(); }) > 0;
        })->sortBy('name');

        // Hitung Bento KPI Stats
        $totalCategoriesCount = $dashboardCategories->count();
        $totalQtyAll = 0;
        $totalRemainingAll = 0;
        foreach ($dashboardCategories as $cat) {
            $totalQtyAll += $cat->components->sum('qty');
            $totalRemainingAll += $cat->components->sum(function($c) { return $c->numRemaining(); });
        }
        $totalUsedAll = max(0, $totalQtyAll - $totalRemainingAll);

        // Fitur Export ke Excel / Spreadsheet (.xls)
        if ($request->input('export') === 'excel' || $request->input('export') === '1') {
            $filename = 'Stok_Komponen_BMSnipeIT_' . date('Ymd_His') . '.xls';
            $html = view('custom.components_stock_excel', compact(
                'dashboardCategories',
                'totalCategoriesCount',
                'totalQtyAll',
                'totalRemainingAll',
                'totalUsedAll'
            ))->render();

            return response($html, 200, [
                'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]);
        }

        return view('custom.components_stock_summary', compact(
            'dashboardCategories',
            'totalCategoriesCount',
            'totalQtyAll',
            'totalRemainingAll',
            'totalUsedAll'
        ));
    }

    /**
     * Tampilkan Halaman Log Mutasi Komponen (Riwayat Checkout, Checkin, Create, Update, Delete)
     */
    public function componentMutationLog(Request $request)
    {
        $actionType = $request->input('action_type', 'all');
        $categoryId = $request->input('category_id', 'all');
        $search = trim($request->input('search', ''));
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $perPage = in_array((int)$request->input('per_page'), [25, 50, 100, 250]) ? (int)$request->input('per_page') : 25;

        // Base query untuk semua log mutasi komponen
        $baseLogQuery = \App\Models\Actionlog::where('item_type', 'App\Models\Component');

        // Hitung 4 Bento KPI Stats
        $totalLogsCount = (clone $baseLogQuery)->count();
        $totalCheckoutCount = (clone $baseLogQuery)->where('action_type', 'checkout')->count();
        $totalCheckinCount = (clone $baseLogQuery)->where('action_type', 'checkin from')->count();
        $totalCreateCount = (clone $baseLogQuery)->where('action_type', 'create')->count();

        // Query dengan eager loading relasi lengkap (termasuk soft-deleted)
        $query = (clone $baseLogQuery)
            ->with([
                'item' => function($q) {
                    $q->withTrashed()->with(['category', 'location']);
                },
                'target' => function($q) {
                    $q->withTrashed();
                },
                'adminuser' => function($q) {
                    $q->withTrashed();
                }
            ])
            ->orderBy('created_at', 'desc');

        // Filter Action Type
        if ($actionType && $actionType !== 'all') {
            $query->where('action_type', $actionType);
        }

        // Filter Category
        if ($categoryId && $categoryId !== 'all') {
            $query->whereHasMorph('item', [\App\Models\Component::class], function($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        // Filter Search (Part Name, Serial, Model, Target Asset Tag/Name, Admin User, Note)
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('note', 'LIKE', "%{$search}%")
                  ->orWhereHasMorph('item', [\App\Models\Component::class], function($iq) use ($search) {
                      $iq->where('name', 'LIKE', "%{$search}%")
                         ->orWhere('serial', 'LIKE', "%{$search}%")
                         ->orWhere('model_number', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHasMorph('target', [\App\Models\Asset::class], function($tq) use ($search) {
                      $tq->where('name', 'LIKE', "%{$search}%")
                         ->orWhere('asset_tag', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('adminuser', function($uq) use ($search) {
                      $uq->where('first_name', 'LIKE', "%{$search}%")
                         ->orWhere('last_name', 'LIKE', "%{$search}%")
                         ->orWhere('username', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Filter Date Range
        if (!empty($dateFrom)) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if (!empty($dateTo)) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        // Kategori Komponen untuk Dropdown Filter
        $componentCategories = \App\Models\Category::where('category_type', 'component')
            ->orderBy('name', 'ASC')
            ->get(['id', 'name']);

        // Fitur Export ke Excel (.xls)
        if ($request->input('export') === 'excel' || $request->input('export') === '1') {
            $filename = 'Log_Mutasi_Komponen_BMSnipeIT_' . date('Ymd_His') . '.xls';
            $logs = (clone $query)->limit(2000)->get();

            $html = view('custom.components_mutation_excel', compact(
                'logs',
                'componentCategories',
                'totalLogsCount',
                'totalCheckoutCount',
                'totalCheckinCount',
                'totalCreateCount',
                'actionType',
                'categoryId',
                'search',
                'dateFrom',
                'dateTo'
            ))->render();

            return response($html, 200, [
                'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]);
        }

        // Pagination
        $logs = $query->paginate($perPage)->appends($request->all());

        return view('custom.components_mutation_log', compact(
            'logs',
            'componentCategories',
            'totalLogsCount',
            'totalCheckoutCount',
            'totalCheckinCount',
            'totalCreateCount',
            'actionType',
            'categoryId',
            'search',
            'dateFrom',
            'dateTo',
            'perPage'
        ));
    }

    /**
     * Tampilkan Halaman Formal Laporan Mutasi Komponen (A4 Landscape Siap Cetak / PDF)
     */
    public function componentMutationReport(Request $request)
    {
        $actionType = $request->input('action_type', 'all');
        $categoryId = $request->input('category_id', 'all');
        $search = trim($request->input('search', ''));
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        // Base query
        $baseQuery = \App\Models\Actionlog::where('item_type', 'App\Models\Component');

        $query = (clone $baseQuery)
            ->with([
                'item' => function($q) {
                    $q->withTrashed()->with(['category', 'location']);
                },
                'target' => function($q) {
                    $q->withTrashed();
                },
                'adminuser' => function($q) {
                    $q->withTrashed();
                }
            ])
            ->orderBy('created_at', 'desc');

        if ($actionType && $actionType !== 'all') {
            $query->where('action_type', $actionType);
        }

        if ($categoryId && $categoryId !== 'all') {
            $query->whereHasMorph('item', [\App\Models\Component::class], function($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('note', 'LIKE', "%{$search}%")
                  ->orWhereHasMorph('item', [\App\Models\Component::class], function($iq) use ($search) {
                      $iq->where('name', 'LIKE', "%{$search}%")
                         ->orWhere('serial', 'LIKE', "%{$search}%")
                         ->orWhere('model_number', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHasMorph('target', [\App\Models\Asset::class], function($tq) use ($search) {
                      $tq->where('name', 'LIKE', "%{$search}%")
                         ->orWhere('asset_tag', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('adminuser', function($uq) use ($search) {
                      $uq->where('first_name', 'LIKE', "%{$search}%")
                         ->orWhere('last_name', 'LIKE', "%{$search}%")
                         ->orWhere('username', 'LIKE', "%{$search}%");
                  });
            });
        }

        if (!empty($dateFrom)) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if (!empty($dateTo)) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        // Ambil data laporan (maksimum 1500 baris untuk cetak formal)
        $logs = $query->limit(1500)->get();

        // Hitung statistik untuk rentang laporan
        $totalLogsCount = $logs->count();
        $totalCheckoutCount = $logs->where('action_type', 'checkout')->count();
        $totalCheckinCount = $logs->where('action_type', 'checkin from')->count();
        $totalCreateCount = $logs->where('action_type', 'create')->count();
        $totalQuantitySum = $logs->sum(function($l) { return $l->quantity ?: 1; });

        // Category Model jika ada filter kategori
        $selectedCategory = null;
        if ($categoryId && $categoryId !== 'all') {
            $selectedCategory = \App\Models\Category::find($categoryId);
        }

        // Format Periode Label Dinamis
        if (!empty($dateFrom) && !empty($dateTo)) {
            $periodeLabel = \Carbon\Carbon::parse($dateFrom)->format('d M Y') . ' s/d ' . \Carbon\Carbon::parse($dateTo)->format('d M Y');
        } elseif (!empty($dateFrom)) {
            $periodeLabel = 'Sejak ' . \Carbon\Carbon::parse($dateFrom)->format('d M Y');
        } elseif (!empty($dateTo)) {
            $periodeLabel = 'Sampai ' . \Carbon\Carbon::parse($dateTo)->format('d M Y');
        } else {
            $periodeLabel = 'Semua Riwayat Transaksi';
        }

        return view('custom.components_mutation_report', compact(
            'logs',
            'totalLogsCount',
            'totalCheckoutCount',
            'totalCheckinCount',
            'totalCreateCount',
            'totalQuantitySum',
            'actionType',
            'categoryId',
            'selectedCategory',
            'search',
            'dateFrom',
            'dateTo',
            'periodeLabel'
        ));
    }

    /**
     * Helper terpadu untuk membangun query & sanitasi filter Log Mutasi Aset
     */
    private function buildAssetMutationQuery(Request $request)
    {
        $actionType = $request->input('action_type', 'all');
        $categoryId = $request->input('category_id', 'all');
        $companyId  = $request->input('company_id', 'all');
        $search     = trim((string) $request->input('search', ''));

        $dateFromRaw = $request->input('date_from');
        $dateToRaw   = $request->input('date_to');
        $dateFrom    = (!empty($dateFromRaw) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFromRaw)) ? $dateFromRaw : null;
        $dateTo      = (!empty($dateToRaw) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateToRaw)) ? $dateToRaw : null;

        // Base query khusus mutasi Aset Utama (termasuk date range agar KPI mencerminkan periode aktif)
        $periodBaseQuery = \App\Models\Actionlog::where('item_type', Asset::class);

        if ($dateFrom) {
            $periodBaseQuery->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $periodBaseQuery->whereDate('created_at', '<=', $dateTo);
        }

        // Filter query utama dengan eager loading polymorphic aman (withTrashed)
        $query = (clone $periodBaseQuery)
            ->with([
                'item' => function ($q) {
                    $q->withTrashed()->with(['model.category', 'location', 'company']);
                },
                'target' => function ($q) {
                    $q->withTrashed();
                },
                'adminuser' => function ($q) {
                    $q->withTrashed();
                },
            ])
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc');

        if ($actionType && $actionType !== 'all') {
            $query->where('action_type', $actionType);
        }

        if ($categoryId && $categoryId !== 'all') {
            $query->whereHasMorph('item', [Asset::class], function ($q) use ($categoryId) {
                $q->withTrashed()->whereHas('model', function ($mq) use ($categoryId) {
                    $mq->where('category_id', $categoryId);
                });
            });
        }

        if ($companyId && $companyId !== 'all') {
            $query->whereHasMorph('item', [Asset::class], function ($q) use ($companyId) {
                $q->withTrashed()->where('company_id', $companyId);
            });
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('note', 'LIKE', "%{$search}%")
                  ->orWhereHasMorph('item', [Asset::class], function ($iq) use ($search) {
                      $iq->withTrashed()->where(function ($sub) use ($search) {
                          $sub->where('name', 'LIKE', "%{$search}%")
                              ->orWhere('asset_tag', 'LIKE', "%{$search}%")
                              ->orWhere('serial', 'LIKE', "%{$search}%");
                      });
                  })
                  ->orWhereHasMorph('target', [
                      Asset::class,
                      \App\Models\User::class,
                      \App\Models\Location::class,
                  ], function ($tq, $type) use ($search) {
                      $tq->withTrashed();
                      if ($type === Asset::class) {
                          $tq->where(function ($sub) use ($search) {
                              $sub->where('name', 'LIKE', "%{$search}%")
                                  ->orWhere('asset_tag', 'LIKE', "%{$search}%")
                                  ->orWhere('serial', 'LIKE', "%{$search}%");
                          });
                      } elseif ($type === \App\Models\User::class) {
                          $tq->where(function ($sub) use ($search) {
                              $sub->where('first_name', 'LIKE', "%{$search}%")
                                  ->orWhere('last_name', 'LIKE', "%{$search}%")
                                  ->orWhere('username', 'LIKE', "%{$search}%");
                          });
                      } elseif ($type === \App\Models\Location::class) {
                          $tq->where('name', 'LIKE', "%{$search}%");
                      }
                  })
                  ->orWhereHas('adminuser', function ($uq) use ($search) {
                      $uq->withTrashed()->where(function ($sub) use ($search) {
                          $sub->where('first_name', 'LIKE', "%{$search}%")
                              ->orWhere('last_name', 'LIKE', "%{$search}%")
                              ->orWhere('username', 'LIKE', "%{$search}%");
                      });
                  });
            });
        }

        return [
            'periodBaseQuery' => $periodBaseQuery,
            'query'           => $query,
            'actionType'      => $actionType,
            'categoryId'      => $categoryId,
            'companyId'       => $companyId,
            'search'          => $search,
            'dateFrom'        => $dateFrom,
            'dateTo'          => $dateTo,
        ];
    }

    /**
     * Tampilkan Halaman Log Mutasi Aset (In, Out, Create, Delete, Restore, Update)
     */
    public function assetMutationLog(Request $request)
    {
        if (!auth()->check() || !auth()->user()->can('view', Asset::class)) {
            abort(403, 'Unauthorized.');
        }

        $ctx = $this->buildAssetMutationQuery($request);
        $periodBaseQuery = $ctx['periodBaseQuery'];
        $query           = $ctx['query'];
        $actionType      = $ctx['actionType'];
        $categoryId      = $ctx['categoryId'];
        $companyId       = $ctx['companyId'];
        $search          = $ctx['search'];
        $dateFrom        = $ctx['dateFrom'];
        $dateTo          = $ctx['dateTo'];
        $perPage         = in_array((int) $request->input('per_page'), [25, 50, 100, 250]) ? (int) $request->input('per_page') : 25;

        // Bento KPI Stats (mengikuti rentang tanggal aktif)
        $totalLogsCount     = (clone $periodBaseQuery)->count();
        $totalCheckoutCount = (clone $periodBaseQuery)->where('action_type', 'checkout')->count();
        $totalCheckinCount  = (clone $periodBaseQuery)->where('action_type', 'checkin from')->count();
        $totalCreateCount   = (clone $periodBaseQuery)->where('action_type', 'create')->count();
        $totalDeleteCount   = (clone $periodBaseQuery)->where('action_type', 'delete')->count();

        $assetCategories = \App\Models\Category::where('category_type', 'asset')
            ->orderBy('name', 'ASC')
            ->get(['id', 'name']);

        $companies = \App\Models\Company::orderBy('name', 'ASC')->get(['id', 'name']);

        if ($request->input('export') === 'excel' || $request->input('export') === '1') {
            $filename = 'Log_Mutasi_Aset_BMSnipeIT_' . date('Ymd_His') . '.xls';
            $logs = (clone $query)->limit(2000)->get();

            $html = view('custom.assets_mutation_excel', compact(
                'logs',
                'assetCategories',
                'companies',
                'totalLogsCount',
                'totalCheckoutCount',
                'totalCheckinCount',
                'totalCreateCount',
                'totalDeleteCount',
                'actionType',
                'categoryId',
                'companyId',
                'search',
                'dateFrom',
                'dateTo'
            ))->render();

            return response($html, 200, [
                'Content-Type'        => 'application/vnd.ms-excel; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Pragma'              => 'no-cache',
                'Expires'             => '0',
            ]);
        }

        $logs = $query->paginate($perPage)->appends($request->all());

        return view('custom.assets_mutation_log', compact(
            'logs',
            'assetCategories',
            'companies',
            'totalLogsCount',
            'totalCheckoutCount',
            'totalCheckinCount',
            'totalCreateCount',
            'totalDeleteCount',
            'actionType',
            'categoryId',
            'companyId',
            'search',
            'dateFrom',
            'dateTo',
            'perPage'
        ));
    }

    /**
     * Tampilkan Halaman Formal Laporan Mutasi Aset (A4 Landscape Siap Cetak / PDF)
     */
    public function assetMutationReport(Request $request)
    {
        if (!auth()->check() || !auth()->user()->can('view', Asset::class)) {
            abort(403, 'Unauthorized.');
        }

        $ctx = $this->buildAssetMutationQuery($request);
        $query      = $ctx['query'];
        $actionType = $ctx['actionType'];
        $categoryId = $ctx['categoryId'];
        $companyId  = $ctx['companyId'];
        $search     = $ctx['search'];
        $dateFrom   = $ctx['dateFrom'];
        $dateTo     = $ctx['dateTo'];

        $logs = $query->limit(1500)->get();

        $totalLogsCount     = $logs->count();
        $totalCheckoutCount = $logs->where('action_type', 'checkout')->count();
        $totalCheckinCount  = $logs->where('action_type', 'checkin from')->count();
        $totalCreateCount   = $logs->where('action_type', 'create')->count();
        $totalDeleteCount   = $logs->where('action_type', 'delete')->count();

        $selectedCategory = ($categoryId && $categoryId !== 'all') ? \App\Models\Category::find($categoryId) : null;
        $selectedCompany  = ($companyId && $companyId !== 'all') ? \App\Models\Company::find($companyId) : null;

        if (!empty($dateFrom) && !empty($dateTo)) {
            $periodeLabel = \Carbon\Carbon::parse($dateFrom)->format('d M Y') . ' s/d ' . \Carbon\Carbon::parse($dateTo)->format('d M Y');
        } elseif (!empty($dateFrom)) {
            $periodeLabel = 'Sejak ' . \Carbon\Carbon::parse($dateFrom)->format('d M Y');
        } elseif (!empty($dateTo)) {
            $periodeLabel = 'Sampai ' . \Carbon\Carbon::parse($dateTo)->format('d M Y');
        } else {
            $periodeLabel = 'Semua Riwayat Transaksi';
        }

        return view('custom.assets_mutation_report', compact(
            'logs',
            'totalLogsCount',
            'totalCheckoutCount',
            'totalCheckinCount',
            'totalCreateCount',
            'totalDeleteCount',
            'actionType',
            'categoryId',
            'companyId',
            'selectedCategory',
            'selectedCompany',
            'search',
            'dateFrom',
            'dateTo',
            'periodeLabel'
        ));
    }

    /**
     * Halaman Waiting List Upgrade Hardware & Riwayat Selesai
     */
    public function upgradeWaitingList(Request $request)
    {
        $prefix = DB::getTablePrefix();
        $upgradeTypes = self::upgradeTypes();
        $tab = in_array($request->input('tab'), ['waiting', 'completed', 'snapshots']) ? $request->input('tab') : 'waiting';
        $upgradeType = array_key_exists((string) $request->input('upgrade_type'), $upgradeTypes) ? (string) $request->input('upgrade_type') : 'all';
        $companyId = $request->input('company_id', 'all');
        $locationId = $request->input('location_id', 'all');
        $priority = $request->input('priority', 'all');
        $search = trim((string) $request->input('search', ''));
        $perPage = in_array((int) $request->input('per_page'), [25, 50, 100, 250]) ? (int) $request->input('per_page') : 25;

        // KPI Metrics
        $totalWaiting = DB::table('bm_upgrade_waiting_list')->where('status', 'waiting')->count();
        $highPriority = DB::table('bm_upgrade_waiting_list')->where('status', 'waiting')->where('priority', 'high')->count();
        $completedThisMonth = DB::table('bm_upgrade_waiting_list')
            ->where('status', 'completed')
            ->whereYear('completed_at', date('Y'))
            ->whereMonth('completed_at', date('m'))
            ->count();
        $totalCompleted = DB::table('bm_upgrade_waiting_list')->where('status', 'completed')->count();
        $totalSnapshots = DB::table('bm_upgrade_snapshots')->count();

        $companies = DB::table('companies')->orderBy('name', 'ASC')->get(['id', 'name']);
        $locations = DB::table('locations')->orderBy('name', 'ASC')->get(['id', 'name']);

        if ($tab === 'snapshots') {
            $snapshots = DB::table('bm_upgrade_snapshots as s')
                ->leftJoin('users as u', 's.captured_by', '=', 'u.id')
                ->select([
                    's.*',
                    DB::raw("CONCAT(" . $prefix . "u.first_name, ' ', COALESCE(" . $prefix . "u.last_name, '')) as captured_by_name"),
                ])
                ->orderBy('s.captured_at', 'DESC')
                ->orderBy('s.id', 'DESC')
                ->get();

            // Hitung delta vs snapshot tepat sebelumnya (urutan terbaru -> terlama)
            for ($i = 0; $i < $snapshots->count(); $i++) {
                $curr = $snapshots[$i];
                $prev = $snapshots[$i + 1] ?? null;
                $curr->delta_planned = $prev ? ($curr->planned_count - $prev->planned_count) : null;
                $curr->delta_completed = $prev ? ($curr->completed_count - $prev->completed_count) : null;
                $curr->delta_waiting = $prev ? ($curr->waiting_count - $prev->waiting_count) : null;
            }

            if ($request->input('export') === 'excel' || $request->input('export') === '1') {
                $filename = 'Waiting_List_Upgrade_SNAPSHOT_BULANAN_' . date('Ymd_His') . '.xls';
                $items = collect();
                $html = view('custom.upgrade_waiting_list_excel', compact(
                    'items',
                    'snapshots',
                    'tab',
                    'upgradeTypes',
                    'totalWaiting',
                    'highPriority',
                    'completedThisMonth',
                    'totalCompleted'
                ))->render();

                return response($html, 200, [
                    'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                    'Pragma' => 'no-cache',
                    'Expires' => '0',
                ]);
            }

            $items = new \Illuminate\Pagination\LengthAwarePaginator([], 0, $perPage);

            return view('custom.upgrade_waiting_list', compact(
                'items',
                'snapshots',
                'tab',
                'upgradeTypes',
                'upgradeType',
                'companyId',
                'locationId',
                'priority',
                'search',
                'perPage',
                'companies',
                'locations',
                'totalWaiting',
                'highPriority',
                'completedThisMonth',
                'totalCompleted',
                'totalSnapshots'
            ));
        }

        $query = DB::table('bm_upgrade_waiting_list as wl')
            ->join('assets', 'wl.asset_id', '=', 'assets.id')
            ->leftJoin('models', 'assets.model_id', '=', 'models.id')
            ->leftJoin('categories', 'models.category_id', '=', 'categories.id')
            ->leftJoin('companies', 'assets.company_id', '=', 'companies.id')
            ->leftJoin('locations', 'assets.location_id', '=', 'locations.id')
            ->leftJoin('users as assigned_u', function ($join) {
                $join->on('assets.assigned_to', '=', 'assigned_u.id')
                     ->where('assets.assigned_type', '=', 'App\\Models\\User');
            })
            ->leftJoin('users as added_u', 'wl.added_by', '=', 'added_u.id')
            ->leftJoin('users as completed_u', 'wl.completed_by', '=', 'completed_u.id')
            ->where('wl.status', $tab);

        if ($upgradeType !== 'all') {
            $query->where('wl.upgrade_type', $upgradeType);
        }
        if ($companyId && $companyId !== 'all') {
            $query->where('assets.company_id', $companyId);
        }
        if ($locationId && $locationId !== 'all') {
            $query->where('assets.location_id', $locationId);
        }
        if ($tab === 'waiting' && $priority && $priority !== 'all') {
            $query->where('wl.priority', $priority);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search, $prefix) {
                $q->where('assets.asset_tag', 'LIKE', "%{$search}%")
                  ->orWhere('assets.name', 'LIKE', "%{$search}%")
                  ->orWhere('models.name', 'LIKE', "%{$search}%")
                  ->orWhere('categories.name', 'LIKE', "%{$search}%")
                  ->orWhere('wl.spec_before', 'LIKE', "%{$search}%")
                  ->orWhere('wl.spec_after', 'LIKE', "%{$search}%")
                  ->orWhere('wl.cpu_before', 'LIKE', "%{$search}%")
                  ->orWhere('wl.cpu_after', 'LIKE', "%{$search}%")
                  ->orWhere('wl.target_upgrade', 'LIKE', "%{$search}%")
                  ->orWhere('wl.notes', 'LIKE', "%{$search}%")
                  ->orWhere('companies.name', 'LIKE', "%{$search}%")
                  ->orWhere(DB::raw("CONCAT(" . $prefix . "assigned_u.first_name, ' ', COALESCE(" . $prefix . "assigned_u.last_name, ''))"), 'LIKE', "%{$search}%");
            });
        }

        $selectFields = [
            'wl.id',
            'wl.asset_id',
            'wl.upgrade_type',
            'wl.spec_before',
            'wl.spec_after',
            'wl.cpu_before',
            'wl.cpu_after',
            'wl.ram_before',
            'wl.ram_after',
            'wl.priority',
            'wl.target_upgrade',
            'wl.notes',
            'wl.status',
            'wl.maintenance_id',
            'wl.completed_at',
            'wl.created_at',
            DB::raw("COALESCE(NULLIF(" . $prefix . "wl.spec_before, ''), " . $prefix . "wl.cpu_before) as display_before"),
            DB::raw("COALESCE(NULLIF(" . $prefix . "wl.spec_after, ''), " . $prefix . "wl.cpu_after) as display_after"),
            'assets.asset_tag',
            'assets.name as asset_name',
            'assets._snipeit_jenis_processor_12 as current_cpu',
            'assets._snipeit_jenis_ram_5 as current_ram',
            'assets.deleted_at as asset_deleted_at',
            'models.name as model_name',
            'categories.name as category_name',
            'companies.name as company_name',
            'locations.name as location_name',
            DB::raw("CONCAT(" . $prefix . "assigned_u.first_name, ' ', COALESCE(" . $prefix . "assigned_u.last_name, '')) as assigned_user"),
            DB::raw("CONCAT(" . $prefix . "added_u.first_name, ' ', COALESCE(" . $prefix . "added_u.last_name, '')) as added_by_name"),
            DB::raw("CONCAT(" . $prefix . "completed_u.first_name, ' ', COALESCE(" . $prefix . "completed_u.last_name, '')) as completed_by_name"),
        ];

        if ($tab === 'waiting') {
            $query->orderByRaw("FIELD(" . $prefix . "wl.priority, 'high', 'medium', 'low')")
                  ->orderBy('wl.created_at', 'DESC');
        } else {
            $query->orderBy('wl.completed_at', 'DESC');
        }

        // Export Excel
        if ($request->input('export') === 'excel' || $request->input('export') === '1') {
            $filename = 'Waiting_List_Upgrade_' . strtoupper($tab) . '_' . date('Ymd_His') . '.xls';
            $items = (clone $query)->select($selectFields)->limit(2000)->get();
            $snapshots = collect();

            $html = view('custom.upgrade_waiting_list_excel', compact(
                'items',
                'snapshots',
                'tab',
                'upgradeTypes',
                'totalWaiting',
                'highPriority',
                'completedThisMonth',
                'totalCompleted'
            ))->render();

            return response($html, 200, [
                'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);
        }

        $items = $query->select($selectFields)->paginate($perPage)->appends($request->all());
        $snapshots = collect();

        return view('custom.upgrade_waiting_list', compact(
            'items',
            'snapshots',
            'tab',
            'upgradeTypes',
            'upgradeType',
            'companyId',
            'locationId',
            'priority',
            'search',
            'perPage',
            'companies',
            'locations',
            'totalWaiting',
            'highPriority',
            'completedThisMonth',
            'totalCompleted',
            'totalSnapshots'
        ));
    }

    /**
     * Laporan Formal Cetak / PDF Waiting List & Realisasi Upgrade Hardware (A4 Landscape)
     */
    public function upgradeWaitingListReport(Request $request)
    {
        $prefix = DB::getTablePrefix();
        $upgradeTypes = self::upgradeTypes();

        $scope = in_array($request->input('scope'), ['both', 'waiting', 'completed']) ? (string) $request->input('scope') : 'both';
        $upgradeType = array_key_exists((string) $request->input('upgrade_type'), $upgradeTypes) ? (string) $request->input('upgrade_type') : 'all';
        $companyId = $request->input('company_id', 'all');
        $locationId = $request->input('location_id', 'all');
        $priority = $request->input('priority', 'all');
        $search = trim((string) $request->input('search', ''));
        $periodPreset = (string) $request->input('period_preset', 'all');
        $dateFrom = trim((string) $request->input('date_from', ''));
        $dateTo = trim((string) $request->input('date_to', ''));

        if ($periodPreset === 'this_month') {
            $dateFrom = date('Y-m-01');
            $dateTo = date('Y-m-t');
        } elseif ($periodPreset === 'last_month') {
            $last = \Carbon\Carbon::now()->subMonthNoOverflow();
            $dateFrom = $last->copy()->startOfMonth()->format('Y-m-d');
            $dateTo = $last->copy()->endOfMonth()->format('Y-m-d');
        } elseif ($periodPreset === 'this_year') {
            $dateFrom = date('Y-01-01');
            $dateTo = date('Y-12-31');
        }

        $periodeLabel = 'Semua Waktu (Live Snapshot)';
        if ($dateFrom !== '' && $dateTo !== '') {
            $periodeLabel = \Carbon\Carbon::parse($dateFrom)->format('d M Y') . ' s/d ' . \Carbon\Carbon::parse($dateTo)->format('d M Y');
        } elseif ($dateFrom !== '') {
            $periodeLabel = 'Mulai ' . \Carbon\Carbon::parse($dateFrom)->format('d M Y');
        } elseif ($dateTo !== '') {
            $periodeLabel = 'Sampai ' . \Carbon\Carbon::parse($dateTo)->format('d M Y');
        }

        $buildQuery = function (string $statusFilter) use ($prefix, $upgradeType, $companyId, $locationId, $priority, $search, $dateFrom, $dateTo) {
            $q = DB::table('bm_upgrade_waiting_list as wl')
                ->join('assets', 'wl.asset_id', '=', 'assets.id')
                ->leftJoin('models', 'assets.model_id', '=', 'models.id')
                ->leftJoin('categories', 'models.category_id', '=', 'categories.id')
                ->leftJoin('companies', 'assets.company_id', '=', 'companies.id')
                ->leftJoin('locations', 'assets.location_id', '=', 'locations.id')
                ->leftJoin('users as assigned_u', function ($join) {
                    $join->on('assets.assigned_to', '=', 'assigned_u.id')
                         ->where('assets.assigned_type', '=', 'App\\Models\\User');
                })
                ->leftJoin('users as completed_u', 'wl.completed_by', '=', 'completed_u.id')
                ->where('wl.status', $statusFilter);

            if ($upgradeType !== 'all') {
                $q->where('wl.upgrade_type', $upgradeType);
            }
            if ($companyId && $companyId !== 'all') {
                $q->where('assets.company_id', $companyId);
            }
            if ($locationId && $locationId !== 'all') {
                $q->where('assets.location_id', $locationId);
            }
            if ($statusFilter === 'waiting' && $priority && $priority !== 'all') {
                $q->where('wl.priority', $priority);
            }
            if ($search !== '') {
                $q->where(function ($sub) use ($search, $prefix) {
                    $sub->where('assets.asset_tag', 'LIKE', "%{$search}%")
                        ->orWhere('assets.name', 'LIKE', "%{$search}%")
                        ->orWhere('models.name', 'LIKE', "%{$search}%")
                        ->orWhere('categories.name', 'LIKE', "%{$search}%")
                        ->orWhere('wl.spec_before', 'LIKE', "%{$search}%")
                        ->orWhere('wl.spec_after', 'LIKE', "%{$search}%")
                        ->orWhere('wl.cpu_before', 'LIKE', "%{$search}%")
                        ->orWhere('wl.cpu_after', 'LIKE', "%{$search}%")
                        ->orWhere('wl.target_upgrade', 'LIKE', "%{$search}%")
                        ->orWhere('wl.notes', 'LIKE', "%{$search}%")
                        ->orWhere('companies.name', 'LIKE', "%{$search}%")
                        ->orWhere(DB::raw("CONCAT(" . $prefix . "assigned_u.first_name, ' ', COALESCE(" . $prefix . "assigned_u.last_name, ''))"), 'LIKE', "%{$search}%");
                });
            }

            $dateCol = $statusFilter === 'completed' ? 'wl.completed_at' : 'wl.created_at';
            if ($dateFrom !== '') {
                $q->where($dateCol, '>=', $dateFrom . ' 00:00:00');
            }
            if ($dateTo !== '') {
                $q->where($dateCol, '<=', $dateTo . ' 23:59:59');
            }

            $q->select([
                'wl.id',
                'wl.asset_id',
                'wl.upgrade_type',
                'wl.spec_before',
                'wl.spec_after',
                'wl.cpu_before',
                'wl.cpu_after',
                'wl.ram_before',
                'wl.ram_after',
                'wl.priority',
                'wl.target_upgrade',
                'wl.notes',
                'wl.status',
                'wl.maintenance_id',
                'wl.completed_at',
                'wl.created_at',
                DB::raw("COALESCE(NULLIF(" . $prefix . "wl.spec_before, ''), " . $prefix . "wl.cpu_before) as display_before"),
                DB::raw("COALESCE(NULLIF(" . $prefix . "wl.spec_after, ''), " . $prefix . "wl.cpu_after) as display_after"),
                'assets.asset_tag',
                'assets.name as asset_name',
                'assets._snipeit_jenis_processor_12 as current_cpu',
                'models.name as model_name',
                'categories.name as category_name',
                'companies.name as company_name',
                'locations.name as location_name',
                DB::raw("CONCAT(" . $prefix . "assigned_u.first_name, ' ', COALESCE(" . $prefix . "assigned_u.last_name, '')) as assigned_user"),
                DB::raw("CONCAT(" . $prefix . "completed_u.first_name, ' ', COALESCE(" . $prefix . "completed_u.last_name, '')) as completed_by_name"),
            ]);

            if ($statusFilter === 'waiting') {
                $q->orderByRaw("FIELD(" . $prefix . "wl.priority, 'high', 'medium', 'low')")
                  ->orderBy('wl.created_at', 'DESC');
            } else {
                $q->orderBy('wl.completed_at', 'DESC');
            }

            return $q->limit(1500)->get();
        };

        $waitingItems = in_array($scope, ['both', 'waiting'], true) ? $buildQuery('waiting') : collect();
        $completedItems = in_array($scope, ['both', 'completed'], true) ? $buildQuery('completed') : collect();

        $totalWaiting = $waitingItems->count();
        $totalCompleted = $completedItems->count();
        $highPriorityCount = $waitingItems->where('priority', 'high')->count();
        $totalAll = $totalWaiting + $totalCompleted;
        $completionRate = $totalAll > 0 ? round(($totalCompleted / $totalAll) * 100, 1) : 0.0;

        $typeCounts = [];
        foreach ($upgradeTypes as $k => $meta) {
            $typeCounts[$k] = $waitingItems->where('upgrade_type', $k)->count() + $completedItems->where('upgrade_type', $k)->count();
        }

        $selectedCompany = ($companyId && $companyId !== 'all') ? DB::table('companies')->where('id', $companyId)->value('name') : 'Semua Perusahaan';
        $selectedLocation = ($locationId && $locationId !== 'all') ? DB::table('locations')->where('id', $locationId)->value('name') : 'Semua Lokasi';

        return view('custom.upgrade_waiting_list_report', compact(
            'waitingItems',
            'completedItems',
            'upgradeTypes',
            'scope',
            'upgradeType',
            'companyId',
            'locationId',
            'priority',
            'search',
            'periodeLabel',
            'selectedCompany',
            'selectedLocation',
            'totalWaiting',
            'totalCompleted',
            'highPriorityCount',
            'totalAll',
            'completionRate',
            'typeCounts'
        ));
    }

    /**
     * Endpoint AJAX pencarian seluruh aset aktif Snipe-IT untuk modal "+ Tambah Perangkat"
     */
    public function searchWaitingListAssets(Request $request)
    {
        $prefix = DB::getTablePrefix();
        $q = trim((string) $request->input('q', ''));

        $query = DB::table('assets as a')
            ->leftJoin('models as md', 'a.model_id', '=', 'md.id')
            ->leftJoin('categories as cat', 'md.category_id', '=', 'cat.id')
            ->leftJoin('companies as com', 'a.company_id', '=', 'com.id')
            ->leftJoin('locations as loc', 'a.location_id', '=', 'loc.id')
            ->leftJoin('users as u', function ($join) {
                $join->on('a.assigned_to', '=', 'u.id')
                     ->where('a.assigned_type', '=', 'App\\Models\\User');
            })
            ->whereNull('a.deleted_at')
            ->select([
                'a.id',
                'a.asset_tag',
                'a.name as asset_name',
                'a.serial',
                'md.name as model_name',
                'cat.name as category_name',
                'com.name as company_name',
                'loc.name as location_name',
                'a._snipeit_jenis_processor_12',
                'a._snipeit_jenis_ram_5',
                'a._snipeit_kapasitas_ram_4',
                'a._snipeit_jenis_disk_10',
                'a._snipeit_kapasitas_disk_9',
                'a._snipeit_jenis_disk_2_13',
                'a._snipeit_kapasitas_disk_2_14',
                'a._snipeit_ip_address_2',
                DB::raw("CONCAT(" . $prefix . "u.first_name, ' ', COALESCE(" . $prefix . "u.last_name, '')) as assigned_user"),
            ]);

        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(function ($sub) use ($like, $prefix) {
                $sub->where('a.asset_tag', 'LIKE', $like)
                    ->orWhere('a.name', 'LIKE', $like)
                    ->orWhere('a.serial', 'LIKE', $like)
                    ->orWhere('md.name', 'LIKE', $like)
                    ->orWhere('cat.name', 'LIKE', $like)
                    ->orWhere('loc.name', 'LIKE', $like)
                    ->orWhere('com.name', 'LIKE', $like)
                    ->orWhere(DB::raw("CONCAT(" . $prefix . "u.first_name, ' ', COALESCE(" . $prefix . "u.last_name, ''))"), 'LIKE', $like);
            });
        }

        $rows = $query->orderBy('a.asset_tag', 'ASC')->limit(25)->get();
        $ids = $rows->pluck('id')->toArray();

        $activeByAsset = [];
        if (! empty($ids)) {
            $activeRows = DB::table('bm_upgrade_waiting_list')
                ->whereIn('asset_id', $ids)
                ->where('status', 'waiting')
                ->get(['asset_id', 'upgrade_type']);
            foreach ($activeRows as $ar) {
                $activeByAsset[(int) $ar->asset_id][] = $ar->upgrade_type;
            }
        }

        $results = $rows->map(function ($a) use ($activeByAsset) {
            return [
                'id' => (int) $a->id,
                'asset_tag' => $a->asset_tag,
                'asset_name' => $a->asset_name ?: ($a->model_name ?: 'Asset #' . $a->id),
                'serial' => $a->serial ?: '-',
                'model_name' => $a->model_name ?: '-',
                'category_name' => $a->category_name ?: '-',
                'company_name' => $a->company_name ?: '-',
                'location_name' => $a->location_name ?: '-',
                'assigned_user' => trim((string) $a->assigned_user) ?: 'Belum Digunakan',
                'active_waiting_types' => array_values(array_unique($activeByAsset[(int) $a->id] ?? [])),
                'specs' => [
                    'processor' => $this->resolveAssetSpecForUpgradeType($a, 'processor'),
                    'disk' => $this->resolveAssetSpecForUpgradeType($a, 'disk'),
                    'ram' => $this->resolveAssetSpecForUpgradeType($a, 'ram'),
                    'network' => $this->resolveAssetSpecForUpgradeType($a, 'network'),
                    'other' => '',
                ],
            ];
        });

        return response()->json(['success' => true, 'assets' => $results]);
    }

    /**
     * Tambahkan 1 atau banyak aset ke Waiting List Upgrade
     */
    public function addToWaitingList(Request $request)
    {
        $upgradeTypes = self::upgradeTypes();
        $upgradeType = (string) $request->input('upgrade_type', 'processor');
        if (! array_key_exists($upgradeType, $upgradeTypes)) {
            $upgradeType = 'processor';
        }

        $assetIds = $request->input('asset_ids', $request->input('asset_id', []));
        if (! is_array($assetIds)) {
            $assetIds = [$assetIds];
        }
        $assetIds = array_values(array_unique(array_filter(array_map('intval', $assetIds))));

        if (empty($assetIds)) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Pilih minimal 1 aset terlebih dahulu.'], 422);
            }
            return redirect()->back()->with('error', 'Pilih minimal 1 aset terlebih dahulu.');
        }

        $existingWaiting = DB::table('bm_upgrade_waiting_list')
            ->whereIn('asset_id', $assetIds)
            ->where('upgrade_type', $upgradeType)
            ->where('status', 'waiting')
            ->pluck('asset_id')
            ->toArray();

        $assets = DB::table('assets')
            ->whereIn('id', $assetIds)
            ->whereNull('deleted_at')
            ->get([
                'id',
                '_snipeit_jenis_processor_12',
                '_snipeit_jenis_ram_5',
                '_snipeit_kapasitas_ram_4',
                '_snipeit_jenis_disk_10',
                '_snipeit_kapasitas_disk_9',
                '_snipeit_jenis_disk_2_13',
                '_snipeit_kapasitas_disk_2_14',
                '_snipeit_ip_address_2',
            ]);

        $now = now();
        $userId = auth()->id() ?? 2;
        $manualSpecBefore = trim((string) $request->input('spec_before', ''));
        $inserted = 0;

        foreach ($assets as $asset) {
            if (in_array((int) $asset->id, $existingWaiting, true)) {
                continue;
            }
            $autoSpec = $this->resolveAssetSpecForUpgradeType($asset, $upgradeType);
            $specBefore = ($manualSpecBefore !== '' && count($assetIds) === 1) ? $manualSpecBefore : $autoSpec;
            $specBeforeDisplay = $specBefore !== '' ? mb_substr($specBefore, 0, 255) : '-';

            DB::table('bm_upgrade_waiting_list')->insert([
                'asset_id' => $asset->id,
                'upgrade_type' => $upgradeType,
                'spec_before' => $specBeforeDisplay,
                'cpu_before' => $upgradeType === 'processor'
                    ? (trim((string) ($asset->_snipeit_jenis_processor_12 ?? '')) ?: $specBeforeDisplay)
                    : $specBeforeDisplay,
                'ram_before' => in_array($upgradeType, ['processor', 'ram'], true)
                    ? (trim((string) ($asset->_snipeit_jenis_ram_5 ?? '')) ?: null)
                    : null,
                'priority' => in_array($request->input('priority'), ['high', 'medium', 'low']) ? $request->input('priority') : 'medium',
                'target_upgrade' => trim((string) $request->input('target_upgrade', '')) ?: null,
                'notes' => trim((string) $request->input('notes', '')) ?: null,
                'status' => 'waiting',
                'added_by' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $inserted++;
        }

        $typeLabel = $upgradeTypes[$upgradeType]['short'];
        $msg = $inserted > 0
            ? "{$inserted} aset ({$typeLabel}) berhasil dimasukkan ke Waiting List Upgrade."
            : "Aset yang dipilih sudah berada di dalam Waiting List untuk jenis {$typeLabel}.";

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'inserted' => $inserted, 'message' => $msg]);
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Selesaikan item Waiting List secara manual (mendukung semua jenis: Disk NVR, RAM, Network, Lainnya, maupun Processor)
     */
    public function completeWaitingListItem(Request $request, $id)
    {
        $row = DB::table('bm_upgrade_waiting_list')
            ->where('id', (int) $id)
            ->where('status', 'waiting')
            ->first();

        if (! $row) {
            return response()->json(['success' => false, 'message' => 'Item Waiting List tidak ditemukan atau sudah selesai.'], 404);
        }

        $upgradeTypes = self::upgradeTypes();
        $typeKey = array_key_exists((string) ($row->upgrade_type ?? 'processor'), $upgradeTypes)
            ? (string) $row->upgrade_type
            : 'other';
        $typeMeta = $upgradeTypes[$typeKey];

        $specAfter = trim((string) $request->input('spec_after', ''));
        if ($specAfter === '') {
            return response()->json(['success' => false, 'message' => 'Spek / Kondisi Sesudah wajib diisi.'], 422);
        }
        $specAfter = mb_substr($specAfter, 0, 255);

        $completionNotes = trim((string) $request->input('completion_notes', ''));
        $createMaintenance = $request->boolean('create_maintenance', true);
        $userId = auth()->id() ?? 2;
        $today = date('Y-m-d');

        $beforeDisplay = trim((string) ($row->spec_before ?: $row->cpu_before ?: '-'));
        $maintenanceId = null;

        if ($createMaintenance) {
            $maintNotes = [
                "Upgrade selesai dari Waiting List Upgrade ({$typeMeta['label']}):",
                "- Kondisi Awal: {$beforeDisplay}",
                "- Kondisi Sesudah: {$specAfter}",
            ];
            if (! empty($row->target_upgrade)) {
                $maintNotes[] = "- Target Rencana: {$row->target_upgrade}";
            }
            if ($completionNotes !== '') {
                $maintNotes[] = "- Catatan: {$completionNotes}";
            } elseif (! empty($row->notes)) {
                $maintNotes[] = "- Catatan: {$row->notes}";
            }

            MaintenanceObserver::$suppressTelegram = true;
            try {
                $maintenance = new Maintenance();
                $maintenance->asset_id = $row->asset_id;
                $maintenance->supplier_id = 2; // INTERN - PT BESTARI MULIA
                $maintenance->asset_maintenance_type = 'Upgrade';
                $maintenance->name = 'UPGRADE HARDWARE - ' . strtoupper($typeMeta['short']);
                $maintenance->is_warranty = 0;
                $maintenance->start_date = $today;
                $maintenance->completion_date = $today;
                $maintenance->cost = 0;
                $maintenance->notes = implode("\n", $maintNotes);
                $maintenance->created_by = $userId;
                $maintenance->save();
                $maintenanceId = $maintenance->id;
            } finally {
                MaintenanceObserver::$suppressTelegram = false;
            }
        }

        $finalNotes = $row->notes;
        if ($completionNotes !== '') {
            $finalNotes = trim((string) $row->notes) !== ''
                ? trim((string) $row->notes) . "\n[Selesai] " . $completionNotes
                : $completionNotes;
        }

        $updatePayload = [
            'status' => 'completed',
            'spec_after' => $specAfter,
            'notes' => $finalNotes,
            'maintenance_id' => $maintenanceId,
            'completed_by' => $userId,
            'completed_at' => now(),
            'updated_at' => now(),
        ];
        if ($typeKey === 'processor') {
            $updatePayload['cpu_after'] = $specAfter;
        }

        DB::table('bm_upgrade_waiting_list')
            ->where('id', (int) $id)
            ->update($updatePayload);

        return response()->json([
            'success' => true,
            'maintenance_id' => $maintenanceId,
            'message' => $maintenanceId
                ? "Item ditandai Selesai dan dicatat ke Maintenance #{$maintenanceId}."
                : 'Item berhasil ditandai Selesai.',
        ]);
    }

    /**
     * Inline update Kondisi Awal, Priority, Target Upgrade, dan Catatan item Waiting List
     */
    public function updateWaitingListItem(Request $request, $id)
    {
        $row = DB::table('bm_upgrade_waiting_list')->where('id', (int) $id)->first();
        if (! $row) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }

        $priority = in_array($request->input('priority'), ['high', 'medium', 'low']) ? $request->input('priority') : $row->priority;
        $targetUpgrade = trim((string) $request->input('target_upgrade', ''));
        $notes = trim((string) $request->input('notes', ''));

        $payload = [
            'priority' => $priority,
            'target_upgrade' => $targetUpgrade !== '' ? $targetUpgrade : null,
            'notes' => $notes !== '' ? $notes : null,
            'updated_at' => now(),
        ];

        if ($request->has('spec_before')) {
            $specBefore = mb_substr(trim((string) $request->input('spec_before', '')), 0, 255);
            $specVal = $specBefore !== '' ? $specBefore : '-';
            $payload['spec_before'] = $specVal;
            $payload['cpu_before'] = $specVal;
        }

        DB::table('bm_upgrade_waiting_list')
            ->where('id', (int) $id)
            ->update($payload);

        return response()->json(['success' => true, 'message' => 'Data Waiting List berhasil diperbarui.']);
    }

    /**
     * Keluarkan aset dari Waiting List secara manual (status: cancelled)
     */
    public function removeFromWaitingList(Request $request, $id)
    {
        $updated = DB::table('bm_upgrade_waiting_list')
            ->where('id', (int) $id)
            ->where('status', 'waiting')
            ->update([
                'status' => 'cancelled',
                'updated_at' => now(),
            ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => (bool) $updated,
                'message' => $updated ? 'Aset dikeluarkan dari Waiting List.' : 'Item tidak ditemukan atau sudah selesai.',
            ]);
        }

        return redirect()->back()->with('success', 'Aset dikeluarkan dari Waiting List.');
    }

    /**
     * Endpoint POST untuk mengambil snapshot bulanan Waiting List Upgrade (Append-Only)
     */
    public function captureUpgradeSnapshot(Request $request)
    {
        $month = (string) $request->input('month', date('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        $label = trim((string) $request->input('snapshot_label', 'Update Progres'));
        if ($label === '') {
            $label = 'Update Progres';
        }
        $label = mb_substr($label, 0, 100);

        $summary = $this->storeMonthlyUpgradeSnapshot($month, auth()->id() ?? 2, $label);

        return redirect()
            ->route('hardware.upgrade_waiting_list', ['tab' => 'snapshots'])
            ->with('success', "Snapshot [{$label}] bulan {$month} tersimpan (tanpa menimpa riwayat sebelumnya): {$summary['completed_count']} selesai dari {$summary['planned_count']} rencana ({$summary['completion_rate']}%).");
    }

    /**
     * Simpan snapshot bulanan upgrade ke database (Append-Only Log)
     */
    public function storeMonthlyUpgradeSnapshot(string $month, ?int $userId = null, string $label = 'Update Progres'): array
    {
        $year = (int) substr($month, 0, 4);
        $mon = (int) substr($month, 5, 2);
        $monthStart = \Carbon\Carbon::createFromDate($year, $mon, 1)->startOfMonth()->toDateTimeString();
        $monthEnd = \Carbon\Carbon::createFromDate($year, $mon, 1)->endOfMonth()->endOfDay()->toDateTimeString();

        $baseJoin = function ($q) {
            return $q->join('assets', 'wl.asset_id', '=', 'assets.id')
                ->leftJoin('companies', 'assets.company_id', '=', 'companies.id')
                ->leftJoin('locations', 'assets.location_id', '=', 'locations.id')
                ->select([
                    'wl.asset_id',
                    'wl.upgrade_type',
                    'wl.spec_before',
                    'wl.spec_after',
                    'wl.cpu_before',
                    'wl.cpu_after',
                    'wl.priority',
                    'wl.target_upgrade',
                    'wl.notes',
                    'wl.status',
                    'wl.maintenance_id',
                    'wl.completed_at',
                    'wl.created_at',
                    'assets.asset_tag',
                    'assets.name as asset_name',
                    'companies.name as company_name',
                    'locations.name as location_name',
                ]);
        };

        $waitingRows = $baseJoin(DB::table('bm_upgrade_waiting_list as wl'))
            ->where('wl.status', 'waiting')
            ->where('wl.created_at', '<=', $monthEnd)
            ->orderBy('wl.created_at', 'ASC')
            ->get();

        $completedRows = $baseJoin(DB::table('bm_upgrade_waiting_list as wl'))
            ->where('wl.status', 'completed')
            ->whereYear('wl.completed_at', $year)
            ->whereMonth('wl.completed_at', $mon)
            ->orderBy('wl.completed_at', 'DESC')
            ->get();

        $waitingCount = $waitingRows->count();
        $completedCount = $completedRows->count();
        $plannedCount = $waitingCount + $completedCount;
        $highPriorityCount = $waitingRows->where('priority', 'high')->count();
        $completionRate = $plannedCount > 0 ? round(($completedCount / $plannedCount) * 100, 1) : 0.0;

        $carryoverCount = 0;
        $newAddedCount = 0;
        $details = [];

        foreach ($completedRows as $r) {
            $isCarryover = ($r->created_at < $monthStart);
            if ($isCarryover) {
                $carryoverCount++;
            } else {
                $newAddedCount++;
            }
            $beforeVal = trim((string) ($r->spec_before ?: $r->cpu_before ?: '-'));
            $afterVal = trim((string) ($r->spec_after ?: $r->cpu_after ?: '-'));
            $details[] = [
                'result' => 'completed',
                'origin' => $isCarryover ? 'carryover' : 'new',
                'asset_id' => $r->asset_id,
                'upgrade_type' => $r->upgrade_type ?? 'processor',
                'asset_tag' => $r->asset_tag,
                'asset_name' => $r->asset_name,
                'company_name' => $r->company_name,
                'location_name' => $r->location_name,
                'priority' => $r->priority,
                'spec_before' => $beforeVal,
                'spec_after' => $afterVal,
                'cpu_before' => $beforeVal,
                'cpu_after' => $afterVal,
                'target_upgrade' => $r->target_upgrade,
                'notes' => $r->notes,
                'maintenance_id' => $r->maintenance_id,
                'completed_at' => $r->completed_at,
            ];
        }
        foreach ($waitingRows as $r) {
            $isCarryover = ($r->created_at < $monthStart);
            if ($isCarryover) {
                $carryoverCount++;
            } else {
                $newAddedCount++;
            }
            $beforeVal = trim((string) ($r->spec_before ?: $r->cpu_before ?: '-'));
            $details[] = [
                'result' => 'waiting',
                'origin' => $isCarryover ? 'carryover' : 'new',
                'asset_id' => $r->asset_id,
                'upgrade_type' => $r->upgrade_type ?? 'processor',
                'asset_tag' => $r->asset_tag,
                'asset_name' => $r->asset_name,
                'company_name' => $r->company_name,
                'location_name' => $r->location_name,
                'priority' => $r->priority,
                'spec_before' => $beforeVal,
                'spec_after' => null,
                'cpu_before' => $beforeVal,
                'cpu_after' => null,
                'target_upgrade' => $r->target_upgrade,
                'notes' => $r->notes,
                'maintenance_id' => null,
                'completed_at' => null,
            ];
        }

        $now = now();
        DB::table('bm_upgrade_snapshots')->insert([
            'snapshot_month' => $month,
            'snapshot_label' => mb_substr($label, 0, 100),
            'planned_count' => $plannedCount,
            'carryover_count' => $carryoverCount,
            'new_added_count' => $newAddedCount,
            'waiting_count' => $waitingCount,
            'completed_count' => $completedCount,
            'high_priority_count' => $highPriorityCount,
            'completion_rate' => $completionRate,
            'details_json' => json_encode($details, JSON_UNESCAPED_UNICODE),
            'captured_by' => $userId ?? 2,
            'captured_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return [
            'snapshot_month' => $month,
            'snapshot_label' => $label,
            'planned_count' => $plannedCount,
            'carryover_count' => $carryoverCount,
            'new_added_count' => $newAddedCount,
            'waiting_count' => $waitingCount,
            'completed_count' => $completedCount,
            'completion_rate' => $completionRate,
        ];
    }

    /**
     * Hapus snapshot bulanan tertentu
     */
    public function deleteUpgradeSnapshot(Request $request, $id)
    {
        DB::table('bm_upgrade_snapshots')->where('id', (int) $id)->delete();

        return redirect()
            ->route('hardware.upgrade_waiting_list', ['tab' => 'snapshots'])
            ->with('success', 'Snapshot bulanan berhasil dihapus.');
    }
}
