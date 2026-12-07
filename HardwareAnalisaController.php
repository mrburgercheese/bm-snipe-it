<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Asset;

class HardwareAnalisaController extends Controller
{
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
     * Halaman Waiting List Upgrade Processor & Riwayat Selesai
     */
    public function upgradeWaitingList(Request $request)
    {
        $prefix = DB::getTablePrefix();
        $tab = in_array($request->input('tab'), ['waiting', 'completed', 'snapshots']) ? $request->input('tab') : 'waiting';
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
            ->leftJoin('companies', 'assets.company_id', '=', 'companies.id')
            ->leftJoin('locations', 'assets.location_id', '=', 'locations.id')
            ->leftJoin('users as assigned_u', function ($join) {
                $join->on('assets.assigned_to', '=', 'assigned_u.id')
                     ->where('assets.assigned_type', '=', 'App\\Models\\User');
            })
            ->leftJoin('users as added_u', 'wl.added_by', '=', 'added_u.id')
            ->leftJoin('users as completed_u', 'wl.completed_by', '=', 'completed_u.id')
            ->where('wl.status', $tab);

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
            'assets.asset_tag',
            'assets.name as asset_name',
            'assets._snipeit_jenis_processor_12 as current_cpu',
            'assets._snipeit_jenis_ram_5 as current_ram',
            'assets.deleted_at as asset_deleted_at',
            'models.name as model_name',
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
     * Tambahkan 1 atau banyak aset ke Waiting List Upgrade
     */
    public function addToWaitingList(Request $request)
    {
        $assetIds = $request->input('asset_ids', []);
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
            ->where('status', 'waiting')
            ->pluck('asset_id')
            ->toArray();

        $assets = DB::table('assets')
            ->whereIn('id', $assetIds)
            ->whereNull('deleted_at')
            ->get(['id', '_snipeit_jenis_processor_12', '_snipeit_jenis_ram_5']);

        $now = now();
        $userId = auth()->id() ?? 2;
        $inserted = 0;

        foreach ($assets as $asset) {
            if (in_array((int) $asset->id, $existingWaiting, true)) {
                continue;
            }
            DB::table('bm_upgrade_waiting_list')->insert([
                'asset_id' => $asset->id,
                'cpu_before' => trim((string) ($asset->_snipeit_jenis_processor_12 ?? '')) ?: '-',
                'ram_before' => trim((string) ($asset->_snipeit_jenis_ram_5 ?? '')) ?: null,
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

        $msg = $inserted > 0
            ? "{$inserted} aset berhasil dimasukkan ke Waiting List Upgrade."
            : 'Seluruh aset yang dipilih sudah berada di dalam Waiting List.';

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'inserted' => $inserted, 'message' => $msg]);
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Inline update Priority, Target Upgrade, dan Catatan item Waiting List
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

        DB::table('bm_upgrade_waiting_list')
            ->where('id', (int) $id)
            ->update([
                'priority' => $priority,
                'target_upgrade' => $targetUpgrade !== '' ? $targetUpgrade : null,
                'notes' => $notes !== '' ? $notes : null,
                'updated_at' => now(),
            ]);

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
            $details[] = [
                'result' => 'completed',
                'origin' => $isCarryover ? 'carryover' : 'new',
                'asset_id' => $r->asset_id,
                'asset_tag' => $r->asset_tag,
                'asset_name' => $r->asset_name,
                'company_name' => $r->company_name,
                'location_name' => $r->location_name,
                'priority' => $r->priority,
                'cpu_before' => $r->cpu_before,
                'cpu_after' => $r->cpu_after,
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
            $details[] = [
                'result' => 'waiting',
                'origin' => $isCarryover ? 'carryover' : 'new',
                'asset_id' => $r->asset_id,
                'asset_tag' => $r->asset_tag,
                'asset_name' => $r->asset_name,
                'company_name' => $r->company_name,
                'location_name' => $r->location_name,
                'priority' => $r->priority,
                'cpu_before' => $r->cpu_before,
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
