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
            'allProcessorVariants'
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
}
