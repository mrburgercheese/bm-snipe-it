<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Asset;
use App\Models\Company;
use App\Models\Location;

class WindowsLicenseReportController extends Controller
{
    /**
     * Tampilkan Halaman Rangkuman Lisensi OS & Analisa Kepatuhan Windows
     */
    public function index(Request $request)
    {
        $prefix = DB::getTablePrefix();

        $selectedType = $request->input('license_type', 'all');
        $companyId = $request->input('company_id', 'all');
        $locationId = $request->input('location_id', 'all');
        $search = trim($request->input('search', ''));

        // Target Kategori PC / Laptop
        $targetCategories = ['PC DESKTOP', 'LAPTOP', 'Komputer', 'PC', 'Desktop', 'Server', 'Workstation'];

        // 1. Ambil Agregasi Global Statistik Lisensi
        $baseQuery = DB::table('assets')
            ->join('models', 'assets.model_id', '=', 'models.id')
            ->join('categories', 'models.category_id', '=', 'categories.id')
            ->whereNull('assets.deleted_at')
            ->where(function($q) use ($targetCategories) {
                $q->whereIn('categories.name', $targetCategories)
                  ->orWhereNotNull('assets._snipeit_jenis_lisensi_os_22');
            });

        // Rekap per Jenis Lisensi
        $licStats = (clone $baseQuery)
            ->select(
                DB::raw("COALESCE(NULLIF(" . $prefix . "assets._snipeit_jenis_lisensi_os_22, ''), 'Belum Terdata') as lic_type"),
                DB::raw("COUNT(" . $prefix . "assets.id) as total")
            )
            ->groupBy('lic_type')
            ->orderBy('total', 'DESC')
            ->get();

        $totalComputers = $licStats->sum('total');

        // Hitung Kategori Eksekutif
        $compliantCount = 0;
        $kmsCount = 0;
        $trialCount = 0;
        $untestedCount = 0;

        $breakdown = [];
        foreach ($licStats as $s) {
            $type = $s->lic_type;
            $cnt = (int)$s->total;
            $pct = $totalComputers > 0 ? round(($cnt / $totalComputers) * 100, 1) : 0;

            if (in_array($type, ['Retail: Digital License (HWID)', 'OEM:DM (UEFI BIOS Pabrikan)', 'Volume: MAK / GGWA', 'Retail: FPP / ESD (Key Manual)'])) {
                $compliantCount += $cnt;
                $color = 'success';
                $badge = 'bg-green';
            } elseif (strpos($type, 'KMS') !== false) {
                $kmsCount += $cnt;
                $color = 'primary';
                $badge = 'bg-blue';
            } elseif (strpos($type, 'Trial') !== false || strpos($type, 'Belum Teraktivasi') !== false) {
                $trialCount += $cnt;
                $color = 'danger';
                $badge = 'bg-red';
            } else {
                $untestedCount += $cnt;
                $color = 'warning';
                $badge = 'bg-yellow';
            }

            $breakdown[] = [
                'type' => $type,
                'count' => $cnt,
                'percentage' => $pct,
                'color' => $color,
                'badge' => $badge
            ];
        }

        // 2. Rekap per Edisi Windows (OS Caption)
        $osStats = (clone $baseQuery)
            ->select(
                DB::raw("COALESCE(NULLIF(" . $prefix . "assets._snipeit_operating_system_3, ''), 'Belum Terdata') as os_name"),
                DB::raw("COUNT(" . $prefix . "assets.id) as total")
            )
            ->groupBy('os_name')
            ->orderBy('total', 'DESC')
            ->get();

        $osBreakdown = [];
        foreach ($osStats as $os) {
            $osName = $os->os_name;
            $cnt = (int)$os->total;
            $pct = $totalComputers > 0 ? round(($cnt / $totalComputers) * 100, 1) : 0;
            $osBreakdown[] = [
                'name' => $osName,
                'count' => $cnt,
                'percentage' => $pct
            ];
        }

        // 3. Query Detail Aset untuk Tabel
        $selectedOs = $request->input('os_edition', 'all');
        $detailQuery = DB::table('assets')
            ->join('models', 'assets.model_id', '=', 'models.id')
            ->join('categories', 'models.category_id', '=', 'categories.id')
            ->leftJoin('users', 'assets.assigned_to', '=', 'users.id')
            ->leftJoin('locations', 'assets.location_id', '=', 'locations.id')
            ->leftJoin('companies', 'assets.company_id', '=', 'companies.id')
            ->whereNull('assets.deleted_at')
            ->where(function($q) use ($targetCategories) {
                $q->whereIn('categories.name', $targetCategories)
                  ->orWhereNotNull('assets._snipeit_jenis_lisensi_os_22');
            })
            ->select(
                'assets.id',
                'assets.asset_tag',
                'assets.name as asset_name',
                'models.name as model_name',
                'categories.name as category_name',
                'assets._snipeit_ip_address_2 as ip_address',
                'assets._snipeit_mac_address_1 as mac_address',
                'assets._snipeit_operating_system_3 as os_caption',
                'assets._snipeit_jenis_lisensi_os_22 as license_type',
                'assets._snipeit_partial_key_os_23 as partial_key',
                'users.id as user_id',
                'users.first_name',
                'users.last_name',
                'users.username',
                'locations.name as location_name',
                'companies.name as company_name'
            );

        if ($selectedType && $selectedType !== 'all') {
            if ($selectedType === 'Belum Terdata') {
                $detailQuery->where(function($q) {
                    $q->whereNull('assets._snipeit_jenis_lisensi_os_22')
                      ->orWhere('assets._snipeit_jenis_lisensi_os_22', '=', '');
                });
            } else {
                $detailQuery->where('assets._snipeit_jenis_lisensi_os_22', $selectedType);
            }
        }

        if ($selectedOs && $selectedOs !== 'all') {
            if ($selectedOs === 'Belum Terdata') {
                $detailQuery->where(function($q) {
                    $q->whereNull('assets._snipeit_operating_system_3')
                      ->orWhere('assets._snipeit_operating_system_3', '=', '');
                });
            } else {
                $detailQuery->where('assets._snipeit_operating_system_3', $selectedOs);
            }
        }

        if ($companyId && $companyId !== 'all') {
            $detailQuery->where('assets.company_id', $companyId);
        }

        if ($locationId && $locationId !== 'all') {
            $detailQuery->where('assets.location_id', $locationId);
        }

        if ($search !== '') {
            $detailQuery->where(function($q) use ($search) {
                $q->where('assets.asset_tag', 'like', "%{$search}%")
                  ->orWhere('assets.name', 'like', "%{$search}%")
                  ->orWhere('assets._snipeit_ip_address_2', 'like', "%{$search}%")
                  ->orWhere('assets._snipeit_partial_key_os_23', 'like', "%{$search}%")
                  ->orWhere('users.first_name', 'like', "%{$search}%")
                  ->orWhere('users.last_name', 'like', "%{$search}%")
                  ->orWhere('users.username', 'like', "%{$search}%");
            });
        }

        $assets = $detailQuery->orderBy('assets.asset_tag', 'ASC')->get();

        // Dropdown data
        $companies = DB::table('companies')->orderBy('name', 'ASC')->get(['id', 'name']);
        $locations = DB::table('locations')->orderBy('name', 'ASC')->get(['id', 'name']);
        $licenseTypes = collect($breakdown)->pluck('type')->unique();

        return view('custom.windows_license_summary', compact(
            'totalComputers',
            'compliantCount',
            'kmsCount',
            'trialCount',
            'untestedCount',
            'breakdown',
            'osBreakdown',
            'assets',
            'companies',
            'locations',
            'licenseTypes',
            'selectedType',
            'selectedOs',
            'companyId',
            'locationId',
            'search'
        ));
    }

    /**
     * Ekspor Data Lisensi ke Excel / CSV
     */
    public function export(Request $request)
    {
        $prefix = DB::getTablePrefix();
        $selectedType = $request->input('license_type', 'all');
        $targetCategories = ['PC DESKTOP', 'LAPTOP', 'Komputer', 'PC', 'Desktop', 'Server', 'Workstation'];

        $query = DB::table('assets')
            ->join('models', 'assets.model_id', '=', 'models.id')
            ->join('categories', 'models.category_id', '=', 'categories.id')
            ->leftJoin('users', 'assets.assigned_to', '=', 'users.id')
            ->leftJoin('locations', 'assets.location_id', '=', 'locations.id')
            ->leftJoin('companies', 'assets.company_id', '=', 'companies.id')
            ->whereNull('assets.deleted_at')
            ->where(function($q) use ($targetCategories) {
                $q->whereIn('categories.name', $targetCategories)
                  ->orWhereNotNull('assets._snipeit_jenis_lisensi_os_22');
            })
            ->select(
                'assets.asset_tag',
                'assets.name as asset_name',
                'categories.name as category_name',
                'assets._snipeit_ip_address_2 as ip_address',
                'assets._snipeit_operating_system_3 as os_caption',
                'assets._snipeit_jenis_lisensi_os_22 as license_type',
                'assets._snipeit_partial_key_os_23 as partial_key',
                DB::raw("CONCAT(COALESCE(" . $prefix . "users.first_name, ''), ' ', COALESCE(" . $prefix . "users.last_name, '')) as user_name"),
                'locations.name as location_name',
                'companies.name as company_name'
            );

        if ($selectedType && $selectedType !== 'all') {
            $query->where('assets._snipeit_jenis_lisensi_os_22', $selectedType);
        }

        $records = $query->orderBy('assets.asset_tag', 'ASC')->get();

        $filename = "Audit_Lisensi_Windows_" . date('Ymd_His') . ".csv";
        $headers = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$filename}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($records) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
            fputcsv($file, ['Tag Aset', 'Nama Komputer', 'Kategori', 'Pengguna / Staf', 'Entitas PT', 'Lokasi', 'IP Address', 'Edisi Windows', 'Jenis Lisensi', 'Partial Key 5-Digit']);

            foreach ($records as $r) {
                fputcsv($file, [
                    $r->asset_tag,
                    $r->asset_name,
                    $r->category_name,
                    trim($r->user_name) ?: '-',
                    $r->company_name ?: '-',
                    $r->location_name ?: '-',
                    $r->ip_address ?: '-',
                    $r->os_caption ?: '-',
                    $r->license_type ?: 'Belum Terdata',
                    $r->partial_key ?: '-'
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
