<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Actionlog;
use App\Models\Asset;
use Carbon\Carbon;

class BmAssetReportController extends Controller
{
    /**
     * Pastikan user terautentikasi dan memiliki akses Reports / Assets
     */
    private function authorizeAccess()
    {
        if (!auth()->check() || (!auth()->user()->can('reports.view') && !auth()->user()->can('view', Asset::class))) {
            abort(403, 'Unauthorized.');
        }
    }

    /**
     * Bangun seluruh data Rekap Asset (Pivot Company x Kategori, KPI Status, & Audit Create/Delete)
     */
    private function buildReportData(Request $request, $detailLimit = 500)
    {
        $dateFromRaw = $request->input('date_from');
        $dateToRaw   = $request->input('date_to');
        $dateFrom    = (!empty($dateFromRaw) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFromRaw)) ? $dateFromRaw : null;
        $dateTo      = (!empty($dateToRaw) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateToRaw)) ? $dateToRaw : null;

        // 1. Pivot Company x Kategori dari aset aktif (Rule 14: Query Builder tanpa prefix manual)
        $pivotRows = DB::table('assets')
            ->join('models', 'assets.model_id', '=', 'models.id')
            ->join('categories', 'models.category_id', '=', 'categories.id')
            ->leftJoin('companies', 'assets.company_id', '=', 'companies.id')
            ->whereNull('assets.deleted_at')
            ->where('categories.category_type', 'asset')
            ->select(
                DB::raw("COALESCE(NULLIF(TRIM(" . DB::getTablePrefix() . "companies.name), ''), 'Tanpa Company') as company_name"),
                DB::raw("COALESCE(NULLIF(TRIM(" . DB::getTablePrefix() . "categories.name), ''), 'Tanpa Kategori') as category_name"),
                DB::raw('COUNT(*) as qty')
            )
            ->groupBy('company_name', 'category_name')
            ->get();

        $companyMap     = [];
        $categoryTotals = [];
        $grandTotal     = 0;

        foreach ($pivotRows as $row) {
            $companyName  = $row->company_name ?: 'Tanpa Company';
            $categoryName = $row->category_name ?: 'Tanpa Kategori';
            $qty          = (int) $row->qty;

            if (!isset($companyMap[$companyName])) {
                $companyMap[$companyName] = [];
            }
            $companyMap[$companyName][$categoryName] = ($companyMap[$companyName][$categoryName] ?? 0) + $qty;
            $categoryTotals[$categoryName] = ($categoryTotals[$categoryName] ?? 0) + $qty;
            $grandTotal += $qty;
        }

        // Urutkan alfabetis (Tanpa Company di paling bawah)
        if (!empty($companyMap)) {
            uksort($companyMap, static function ($a, $b) {
                if (strcasecmp($a, 'Tanpa Company') === 0) {
                    return 1;
                }
                if (strcasecmp($b, 'Tanpa Company') === 0) {
                    return -1;
                }
                return strcasecmp($a, $b);
            });
        }
        if (!empty($categoryTotals)) {
            uksort($categoryTotals, static function ($a, $b) {
                return strcasecmp($a, $b);
            });
        }
        $categoryNames = array_keys($categoryTotals);

        // 2. KPI Status Operasional Aset Aktif (7 = Dalam Perbaikan, 14 = Dipinjamkan)
        $repairTotal = DB::table('assets')->whereNull('deleted_at')->where('status_id', 7)->count();
        $loanTotal   = DB::table('assets')->whereNull('deleted_at')->where('status_id', 14)->count();

        // 3. Helper query audit Actionlog (Create & Delete) dengan withTrashed()
        $fetchActivity = static function ($actionType) use ($dateFrom, $dateTo, $detailLimit) {
            $q = Actionlog::where('item_type', Asset::class)
                ->where('action_type', $actionType)
                ->with([
                    'item' => function ($iq) {
                        $iq->withTrashed()->with(['model.category', 'company']);
                    },
                ])
                ->orderBy('created_at', 'desc')
                ->orderBy('id', 'desc');

            if ($dateFrom) {
                $q->whereDate('created_at', '>=', $dateFrom);
            }
            if ($dateTo) {
                $q->whereDate('created_at', '<=', $dateTo);
            }

            $totalCount = (clone $q)->count();
            $rows       = $q->limit($detailLimit)->get();

            return [$totalCount, $rows];
        };

        [$createdCount, $createdRows] = $fetchActivity('create');
        [$deletedCount, $deletedRows] = $fetchActivity('delete');

        // 4. Label periode dinamis
        $periodLabel = 'Semua Periode';
        if ($dateFrom && $dateTo) {
            $periodLabel = Carbon::parse($dateFrom)->format('d/m/Y') . ' s/d ' . Carbon::parse($dateTo)->format('d/m/Y');
        } elseif ($dateFrom) {
            $periodLabel = 'Mulai ' . Carbon::parse($dateFrom)->format('d/m/Y');
        } elseif ($dateTo) {
            $periodLabel = 'Sampai ' . Carbon::parse($dateTo)->format('d/m/Y');
        }

        return compact(
            'dateFrom',
            'dateTo',
            'periodLabel',
            'companyMap',
            'categoryNames',
            'categoryTotals',
            'grandTotal',
            'repairTotal',
            'loanTotal',
            'createdCount',
            'createdRows',
            'deletedCount',
            'deletedRows'
        );
    }

    /**
     * Halaman utama BM Aset Report (Rekap Pivot Company x Kategori & Audit Create/Delete)
     */
    public function index(Request $request)
    {
        $this->authorizeAccess();

        $isExcel = ($request->input('export') === 'excel' || $request->input('export') === '1');
        $data = $this->buildReportData($request, $isExcel ? 2000 : 500);

        if ($isExcel) {
            $filename = 'BM_Aset_Report_' . date('Ymd_His') . '.xls';
            $html = view('custom.bm_asset_report_excel', $data)->render();

            return response($html, 200, [
                'Content-Type'        => 'application/vnd.ms-excel; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Pragma'              => 'no-cache',
                'Expires'             => '0',
            ]);
        }

        return view('custom.bm_asset_report', $data);
    }

    /**
     * Halaman Cetak Laporan Presentasi PowerPoint 16:9 Siap PDF
     */
    public function printPresentation(Request $request)
    {
        $this->authorizeAccess();

        $data = $this->buildReportData($request, 500);

        // Siapkan baris company untuk paginasi slide (12 baris di Slide 1, 10 baris di slide lanjutan)
        $companyRows = [];
        foreach ($data['companyMap'] as $companyName => $categories) {
            $companyRows[] = [
                'company_name' => $companyName,
                'categories'   => $categories,
                'total'        => array_sum($categories),
            ];
        }

        $companyChunks = [];
        if (!empty($companyRows)) {
            $companyChunks[] = array_slice($companyRows, 0, 12);
            $remaining = array_slice($companyRows, 12);
            if (!empty($remaining)) {
                foreach (array_chunk($remaining, 10) as $chunk) {
                    $companyChunks[] = $chunk;
                }
            }
        } else {
            $companyChunks = [[]];
        }

        $createdList = $data['createdRows']->values()->all();
        $deletedList = $data['deletedRows']->values()->all();

        $createdChunks = !empty($createdList) ? array_chunk($createdList, 16) : [[]];
        $deletedChunks = !empty($deletedList) ? array_chunk($deletedList, 16) : [[]];

        $pivotPageCount = count($companyChunks);
        $slideCount     = $pivotPageCount + count($createdChunks) + count($deletedChunks);

        $data['companyChunks']  = $companyChunks;
        $data['createdChunks']  = $createdChunks;
        $data['deletedChunks']  = $deletedChunks;
        $data['pivotPageCount'] = $pivotPageCount;
        $data['slideCount']     = $slideCount;
        $data['printTime']      = date('d/m/Y H:i:s');

        return view('custom.bm_asset_report_ppt', $data);
    }
}
