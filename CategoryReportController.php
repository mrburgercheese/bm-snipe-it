<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Asset;
use App\Models\Category;
use App\Models\Company;
use App\Models\Location;
use App\Models\Statuslabel;

class CategoryReportController extends Controller
{
    /**
     * Tampilkan Halaman Report by Category (Live Akumulasi & Dynamic KPI Cards)
     */
    public function index(Request $request)
    {
        $prefix = DB::getTablePrefix();

        $categoryId = $request->input('category_id', 'all');
        $statusId = $request->input('status_id', 'all');
        $companyId = $request->input('company_id', 'all');
        $locationId = $request->input('location_id', 'all');
        $search = trim($request->input('search', ''));
        $perPage = in_array((int)$request->input('per_page'), [15, 25, 50, 100, 250]) ? (int)$request->input('per_page') : 25;

        // 1. Ambil Seluruh Kategori Aset Aktif Beserta Rekap Akumulasi per Status
        $categories = DB::table('categories')
            ->join('models', 'models.category_id', '=', 'categories.id')
            ->join('assets', 'assets.model_id', '=', 'models.id')
            ->whereNull('assets.deleted_at')
            ->where('categories.category_type', 'asset')
            ->select(
                'categories.id',
                'categories.name',
                DB::raw('COUNT(' . $prefix . 'assets.id) as total_assets'),
                DB::raw("SUM(CASE WHEN " . $prefix . "assets.status_id = 4 THEN 1 ELSE 0 END) as count_terpasang"),
                DB::raw("SUM(CASE WHEN " . $prefix . "assets.status_id = 2 THEN 1 ELSE 0 END) as count_stock"),
                DB::raw("SUM(CASE WHEN " . $prefix . "assets.status_id = 7 THEN 1 ELSE 0 END) as count_perbaikan"),
                DB::raw("SUM(CASE WHEN " . $prefix . "assets.status_id IN (3, 8, 16) THEN 1 ELSE 0 END) as count_rusak"),
                DB::raw("SUM(CASE WHEN " . $prefix . "assets.status_id IN (11, 12, 14, 15) THEN 1 ELSE 0 END) as count_lainnya"),
                DB::raw("SUM(CASE WHEN " . $prefix . "assets.purchase_cost IS NOT NULL AND " . $prefix . "assets.purchase_cost > 0 THEN " . $prefix . "assets.purchase_cost ELSE 0 END) as total_cost")
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('categories.name', 'ASC')
            ->get();

        // 2. Daftar Perusahaan, Lokasi, dan Status Label untuk Filter Dropdown
        $companies = DB::table('companies')->orderBy('name', 'ASC')->get(['id', 'name']);
        $locations = DB::table('locations')->orderBy('name', 'ASC')->get(['id', 'name']);
        $statusLabels = DB::table('status_labels')->orderBy('name', 'ASC')->get(['id', 'name']);

        // 3. Objek Kategori Terpilih (jika bukan 'all')
        $selectedCategory = null;
        if ($categoryId && $categoryId !== 'all') {
            $selectedCategory = DB::table('categories')->where('id', $categoryId)->first();
        }

        // 4. Hitung Metrik Dinamis KPI Cards (Menyesuaikan Filter Kategori, Company, Location)
        $kpiQuery = DB::table('assets')
            ->join('models', 'assets.model_id', '=', 'models.id')
            ->leftJoin('status_labels', 'assets.status_id', '=', 'status_labels.id')
            ->whereNull('assets.deleted_at');

        if ($categoryId && $categoryId !== 'all') {
            $kpiQuery->where('models.category_id', $categoryId);
        }
        if ($companyId && $companyId !== 'all') {
            $kpiQuery->where('assets.company_id', $companyId);
        }
        if ($locationId && $locationId !== 'all') {
            $kpiQuery->where('assets.location_id', $locationId);
        }

        $kpiData = (clone $kpiQuery)
            ->selectRaw("
                COUNT(*) as total_assets,
                SUM(CASE WHEN {$prefix}assets.status_id = 4 THEN 1 ELSE 0 END) as count_terpasang,
                SUM(CASE WHEN {$prefix}assets.status_id = 2 THEN 1 ELSE 0 END) as count_stock,
                SUM(CASE WHEN {$prefix}assets.status_id = 7 THEN 1 ELSE 0 END) as count_perbaikan,
                SUM(CASE WHEN {$prefix}assets.status_id IN (3, 8, 16) THEN 1 ELSE 0 END) as count_rusak,
                SUM(CASE WHEN {$prefix}assets.status_id IN (11, 12, 14, 15) THEN 1 ELSE 0 END) as count_lainnya,
                SUM(CASE WHEN {$prefix}assets.purchase_cost IS NOT NULL AND {$prefix}assets.purchase_cost > 0 THEN {$prefix}assets.purchase_cost ELSE 0 END) as total_valuation
            ")
            ->first();

        // 5. Query Data Tabel Aset (Menyesuaikan Seluruh Filter Termasuk Status & Pencarian)
        $assetsQuery = DB::table('assets')
            ->join('models', 'assets.model_id', '=', 'models.id')
            ->join('categories', 'models.category_id', '=', 'categories.id')
            ->leftJoin('companies', 'assets.company_id', '=', 'companies.id')
            ->leftJoin('locations', 'assets.location_id', '=', 'locations.id')
            ->leftJoin('status_labels', 'assets.status_id', '=', 'status_labels.id')
            ->leftJoin('users', function($join) {
                $join->on('assets.assigned_to', '=', 'users.id')
                     ->where('assets.assigned_type', '=', 'App\\Models\\User');
            })
            ->leftJoin('locations as assigned_loc', function($join) {
                $join->on('assets.assigned_to', '=', 'assigned_loc.id')
                     ->where('assets.assigned_type', '=', 'App\\Models\\Location');
            })
            ->whereNull('assets.deleted_at');

        if ($categoryId && $categoryId !== 'all') {
            $assetsQuery->where('models.category_id', $categoryId);
        }
        if ($companyId && $companyId !== 'all') {
            $assetsQuery->where('assets.company_id', $companyId);
        }
        if ($locationId && $locationId !== 'all') {
            $assetsQuery->where('assets.location_id', $locationId);
        }

        // Filter Status Terpilih (Mendukung preset kartu KPI maupun dropdown ID status)
        if ($statusId && $statusId !== 'all') {
            if ($statusId === 'terpasang') {
                $assetsQuery->where('assets.status_id', 4);
            } elseif ($statusId === 'stock') {
                $assetsQuery->where('assets.status_id', 2);
            } elseif ($statusId === 'perbaikan') {
                $assetsQuery->where('assets.status_id', 7);
            } elseif ($statusId === 'rusak') {
                $assetsQuery->whereIn('assets.status_id', [3, 8, 16]);
            } elseif ($statusId === 'lainnya') {
                $assetsQuery->whereIn('assets.status_id', [11, 12, 14, 15]);
            } elseif (is_numeric($statusId)) {
                $assetsQuery->where('assets.status_id', (int)$statusId);
            }
        }

        // Pencarian Teks Bebas
        if (!empty($search)) {
            $assetsQuery->where(function($q) use ($search, $prefix) {
                $q->where('assets.asset_tag', 'LIKE', "%{$search}%")
                  ->orWhere('assets.name', 'LIKE', "%{$search}%")
                  ->orWhere('assets.serial', 'LIKE', "%{$search}%")
                  ->orWhere('models.name', 'LIKE', "%{$search}%")
                  ->orWhere('categories.name', 'LIKE', "%{$search}%")
                  ->orWhere('companies.name', 'LIKE', "%{$search}%")
                  ->orWhere('locations.name', 'LIKE', "%{$search}%")
                  ->orWhere(DB::raw("CONCAT(COALESCE({$prefix}users.first_name, ''), ' ', COALESCE({$prefix}users.last_name, ''))"), 'LIKE', "%{$search}%")
                  ->orWhere('assigned_loc.name', 'LIKE', "%{$search}%")
                  ->orWhere('assets._snipeit_ip_address_2', 'LIKE', "%{$search}%");
            });
        }

        $selectFields = [
            'assets.id',
            'assets.asset_tag',
            'assets.name as asset_name',
            'assets.serial',
            'assets.image',
            'assets.status_id',
            'assets.assigned_to',
            'assets.assigned_type',
            'assets.purchase_cost',
            'assets.purchase_date',
            'assets._snipeit_ip_address_2 as ip_address',
            'models.name as model_name',
            'categories.id as category_id',
            'categories.name as category_name',
            'companies.name as company_name',
            'locations.name as location_name',
            'status_labels.name as status_name',
            DB::raw("CASE 
                WHEN {$prefix}assets.assigned_type = 'App\\\\Models\\\\User' THEN CONCAT(COALESCE({$prefix}users.first_name, ''), ' ', COALESCE({$prefix}users.last_name, ''))
                WHEN {$prefix}assets.assigned_type = 'App\\\\Models\\\\Location' THEN {$prefix}assigned_loc.name
                WHEN {$prefix}assets.assigned_type = 'App\\\\Models\\\\Asset' THEN 'Aset Lain'
                ELSE NULL
            END as assigned_to_name")
        ];

        // Eksekusi Pagination
        $assets = $assetsQuery->select($selectFields)
            ->orderBy('assets.asset_tag', 'ASC')
            ->paginate($perPage)
            ->appends($request->except('page'));

        // Response AJAX (Untuk perubahan kategori, filter, dan pagination dinamis tanpa reload)
        if ($request->ajax() || $request->input('ajax') == '1') {
            $tableHtml = view('custom.reports_by_category_table_partial', compact('assets', 'categoryId', 'statusId'))->render();

            return response()->json([
                'success' => true,
                'kpi' => [
                    'total_assets' => number_format((int)$kpiData->total_assets, 0, ',', '.'),
                    'count_terpasang' => number_format((int)$kpiData->count_terpasang, 0, ',', '.'),
                    'count_stock' => number_format((int)$kpiData->count_stock, 0, ',', '.'),
                    'count_perbaikan' => number_format((int)$kpiData->count_perbaikan, 0, ',', '.'),
                    'count_rusak' => number_format((int)$kpiData->count_rusak, 0, ',', '.'),
                    'count_lainnya' => number_format((int)$kpiData->count_lainnya, 0, ',', '.'),
                    'raw_total' => (int)$kpiData->total_assets,
                    'raw_terpasang' => (int)$kpiData->count_terpasang,
                    'raw_stock' => (int)$kpiData->count_stock,
                    'raw_perbaikan' => (int)$kpiData->count_perbaikan,
                    'raw_rusak' => (int)$kpiData->count_rusak,
                    'raw_lainnya' => (int)$kpiData->count_lainnya,
                    'total_valuation_formatted' => ((float)$kpiData->total_valuation > 0) ? 'Rp ' . number_format((float)$kpiData->total_valuation, 0, ',', '.') : 'Rp 0'
                ],
                'selected_category' => $selectedCategory ? $selectedCategory->name : 'Semua Kategori',
                'category_id' => $categoryId,
                'status_id' => $statusId,
                'table_html' => $tableHtml,
                'total_count' => $assets->total(),
                'first_item' => $assets->firstItem() ?: 0,
                'last_item' => $assets->lastItem() ?: 0
            ]);
        }

        // Response Halaman Penuh Standar
        return view('custom.reports_by_category', compact(
            'categories',
            'companies',
            'locations',
            'statusLabels',
            'selectedCategory',
            'kpiData',
            'assets',
            'categoryId',
            'statusId',
            'companyId',
            'locationId',
            'search',
            'perPage'
        ));
    }

    /**
     * Export Laporan Aset by Category ke File Excel (.xls)
     */
    public function exportExcel(Request $request)
    {
        $prefix = DB::getTablePrefix();

        $categoryId = $request->input('category_id', 'all');
        $statusId = $request->input('status_id', 'all');
        $companyId = $request->input('company_id', 'all');
        $locationId = $request->input('location_id', 'all');
        $search = trim($request->input('search', ''));

        // Query KPI Filter
        $kpiQuery = DB::table('assets')
            ->join('models', 'assets.model_id', '=', 'models.id')
            ->leftJoin('status_labels', 'assets.status_id', '=', 'status_labels.id')
            ->whereNull('assets.deleted_at');

        if ($categoryId && $categoryId !== 'all') {
            $kpiQuery->where('models.category_id', $categoryId);
        }
        if ($companyId && $companyId !== 'all') {
            $kpiQuery->where('assets.company_id', $companyId);
        }
        if ($locationId && $locationId !== 'all') {
            $kpiQuery->where('assets.location_id', $locationId);
        }

        $kpiData = (clone $kpiQuery)
            ->selectRaw("
                COUNT(*) as total_assets,
                SUM(CASE WHEN {$prefix}assets.status_id = 4 THEN 1 ELSE 0 END) as count_terpasang,
                SUM(CASE WHEN {$prefix}assets.status_id = 2 THEN 1 ELSE 0 END) as count_stock,
                SUM(CASE WHEN {$prefix}assets.status_id = 7 THEN 1 ELSE 0 END) as count_perbaikan,
                SUM(CASE WHEN {$prefix}assets.status_id IN (3, 8, 16) THEN 1 ELSE 0 END) as count_rusak,
                SUM(CASE WHEN {$prefix}assets.status_id IN (11, 12, 14, 15) THEN 1 ELSE 0 END) as count_lainnya,
                SUM(CASE WHEN {$prefix}assets.purchase_cost IS NOT NULL AND {$prefix}assets.purchase_cost > 0 THEN {$prefix}assets.purchase_cost ELSE 0 END) as total_valuation
            ")
            ->first();

        // Query Data Aset
        $assetsQuery = DB::table('assets')
            ->join('models', 'assets.model_id', '=', 'models.id')
            ->join('categories', 'models.category_id', '=', 'categories.id')
            ->leftJoin('companies', 'assets.company_id', '=', 'companies.id')
            ->leftJoin('locations', 'assets.location_id', '=', 'locations.id')
            ->leftJoin('status_labels', 'assets.status_id', '=', 'status_labels.id')
            ->leftJoin('users', function($join) {
                $join->on('assets.assigned_to', '=', 'users.id')
                     ->where('assets.assigned_type', '=', 'App\\Models\\User');
            })
            ->leftJoin('locations as assigned_loc', function($join) {
                $join->on('assets.assigned_to', '=', 'assigned_loc.id')
                     ->where('assets.assigned_type', '=', 'App\\Models\\Location');
            })
            ->whereNull('assets.deleted_at');

        if ($categoryId && $categoryId !== 'all') {
            $assetsQuery->where('models.category_id', $categoryId);
        }
        if ($companyId && $companyId !== 'all') {
            $assetsQuery->where('assets.company_id', $companyId);
        }
        if ($locationId && $locationId !== 'all') {
            $assetsQuery->where('assets.location_id', $locationId);
        }

        if ($statusId && $statusId !== 'all') {
            if ($statusId === 'terpasang') {
                $assetsQuery->where('assets.status_id', 4);
            } elseif ($statusId === 'stock') {
                $assetsQuery->where('assets.status_id', 2);
            } elseif ($statusId === 'perbaikan') {
                $assetsQuery->where('assets.status_id', 7);
            } elseif ($statusId === 'rusak') {
                $assetsQuery->whereIn('assets.status_id', [3, 8, 16]);
            } elseif ($statusId === 'lainnya') {
                $assetsQuery->whereIn('assets.status_id', [11, 12, 14, 15]);
            } elseif (is_numeric($statusId)) {
                $assetsQuery->where('assets.status_id', (int)$statusId);
            }
        }

        if (!empty($search)) {
            $assetsQuery->where(function($q) use ($search, $prefix) {
                $q->where('assets.asset_tag', 'LIKE', "%{$search}%")
                  ->orWhere('assets.name', 'LIKE', "%{$search}%")
                  ->orWhere('assets.serial', 'LIKE', "%{$search}%")
                  ->orWhere('models.name', 'LIKE', "%{$search}%")
                  ->orWhere('categories.name', 'LIKE', "%{$search}%")
                  ->orWhere('companies.name', 'LIKE', "%{$search}%")
                  ->orWhere('locations.name', 'LIKE', "%{$search}%")
                  ->orWhere(DB::raw("CONCAT(COALESCE({$prefix}users.first_name, ''), ' ', COALESCE({$prefix}users.last_name, ''))"), 'LIKE', "%{$search}%")
                  ->orWhere('assigned_loc.name', 'LIKE', "%{$search}%")
                  ->orWhere('assets._snipeit_ip_address_2', 'LIKE', "%{$search}%");
            });
        }

        $selectFields = [
            'assets.id',
            'assets.asset_tag',
            'assets.name as asset_name',
            'assets.serial',
            'assets.status_id',
            'assets.purchase_cost',
            'assets.purchase_date',
            'assets._snipeit_ip_address_2 as ip_address',
            'assets._snipeit_mac_address_1 as mac_address',
            'models.name as model_name',
            'categories.name as category_name',
            'companies.name as company_name',
            'locations.name as location_name',
            'status_labels.name as status_name',
            DB::raw("CASE 
                WHEN {$prefix}assets.assigned_type = 'App\\\\Models\\\\User' THEN CONCAT(COALESCE({$prefix}users.first_name, ''), ' ', COALESCE({$prefix}users.last_name, ''))
                WHEN {$prefix}assets.assigned_type = 'App\\\\Models\\\\Location' THEN {$prefix}assigned_loc.name
                WHEN {$prefix}assets.assigned_type = 'App\\\\Models\\\\Asset' THEN 'Aset Lain'
                ELSE NULL
            END as assigned_to_name")
        ];

        $assets = $assetsQuery->select($selectFields)
            ->orderBy('categories.name', 'ASC')
            ->orderBy('assets.asset_tag', 'ASC')
            ->limit(5000)
            ->get();

        $selectedCategory = ($categoryId && $categoryId !== 'all') ? DB::table('categories')->where('id', $categoryId)->first() : null;
        $categoryName = $selectedCategory ? $selectedCategory->name : 'SEMUA_KATEGORI';
        $filename = 'Laporan_Aset_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $categoryName) . '_' . date('Ymd_His') . '.xls';

        $html = view('custom.reports_by_category_excel', compact(
            'assets',
            'kpiData',
            'selectedCategory',
            'categoryName',
            'statusId',
            'search'
        ))->render();

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }
}
