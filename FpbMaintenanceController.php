<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Maintenance;
use App\Services\BmFpbSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Controller untuk menu Audit & Pemeliharaan -> Konfirmasi FPB Maintenance.
 * Menjembatani antrean FPB perbaikan perangkat cabang ke st76_maintenances secara terkontrol (Rule 18 & 29).
 */
class FpbMaintenanceController extends Controller
{
    public function index(Request $request)
    {
        BmFpbSyncService::ensureTable();

        $status = (string) $request->input('status', 'pending');
        $cabang = trim((string) $request->input('cabang', ''));
        $search = trim((string) $request->input('q', ''));

        $base = DB::table(BmFpbSyncService::TABLE);

        $counts = [
            'pending'       => (clone $base)->where('status', 'pending')->count(),
            'asset_missing' => (clone $base)->where('status', 'asset_missing')->count(),
            'recorded'      => (clone $base)->where('status', 'recorded')->count(),
            'ignored'       => (clone $base)->where('status', 'ignored')->count(),
            'all'           => (clone $base)->count(),
            'pending_cost'  => (float) (clone $base)->where('status', 'pending')->sum('biaya_item'),
        ];

        $cabangs = DB::table(BmFpbSyncService::TABLE)
            ->select('cabang')
            ->distinct()
            ->orderBy('cabang')
            ->pluck('cabang');

        $query = DB::table(BmFpbSyncService::TABLE . ' as q')
            ->leftJoin('assets as a', 'q.asset_id', '=', 'a.id')
            ->leftJoin('maintenances as m', 'q.maintenance_id', '=', 'm.id')
            ->select(
                'q.*',
                'a.asset_tag as linked_asset_tag',
                'a.name as linked_asset_name',
                'm.name as linked_maint_name'
            );

        if ($status !== 'all') {
            $query->where('q.status', $status);
        }
        if ($cabang !== '') {
            $query->where('q.cabang', $cabang);
        }
        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $like = '%' . $search . '%';
                $sub->where('q.fpb_no', 'like', $like)
                    ->orWhere('q.uraian_barang', 'like', $like)
                    ->orWhere('q.tujuan', 'like', $like)
                    ->orWhere('q.pic', 'like', $like)
                    ->orWhere('q.posted_by', 'like', $like);
            });
        }

        $items = $query
            ->orderByDesc('q.tanggal')
            ->orderByDesc('q.id')
            ->paginate(25)
            ->appends($request->query());

        $suppliers = DB::table('suppliers')
            ->whereNull('deleted_at')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        $maintenanceTypes = [
            'Repair',
            'Hardware Support',
            'Maintenance',
            'Software Support',
            'Upgrade',
            'Pemeliharaan Rutin',
        ];

        $lastSyncAt = DB::table(BmFpbSyncService::TABLE)->max('synced_at');

        return view('custom.fpb_maintenance_index', compact(
            'items',
            'counts',
            'cabangs',
            'status',
            'cabang',
            'search',
            'suppliers',
            'maintenanceTypes',
            'lastSyncAt'
        ));
    }

    /**
     * Trigger sinkronisasi FPB langsung dari Lotus IMAP & Domino Web via UI.
     */
    public function syncNow(Request $request, BmFpbSyncService $syncService)
    {
        $days = max(7, min(365, (int) $request->input('days', 45)));
        $res  = $syncService->sync($days, 150);

        if (empty($res['success'])) {
            return redirect()
                ->route('analisa.fpb_maintenance.index')
                ->with('error', $res['message'] ?? 'Sinkronisasi FPB gagal.');
        }

        return redirect()
            ->route('analisa.fpb_maintenance.index')
            ->with('success', $res['message']);
    }

    /**
     * Endpoint JSON untuk Smart Candidate Picker & Prefill Form Maintenance.
     */
    public function candidates(Request $request, int $id)
    {
        BmFpbSyncService::ensureTable();
        $item = DB::table(BmFpbSyncService::TABLE)->where('id', $id)->first();
        if (! $item) {
            return response()->json(['error' => 'Item FPB tidak ditemukan.'], 404);
        }

        $manualSearch = trim((string) $request->input('q', ''));
        $showAllBranch = (bool) $request->boolean('all_assets', false);

        $query = DB::table('assets as a')
            ->leftJoin('models as md', 'a.model_id', '=', 'md.id')
            ->leftJoin('categories as cat', 'md.category_id', '=', 'cat.id')
            ->leftJoin('locations as loc', 'a.location_id', '=', 'loc.id')
            ->leftJoin('locations as rloc', 'a.rtd_location_id', '=', 'rloc.id')
            ->leftJoin('users as u', function ($j) {
                $j->on('a.assigned_to', '=', 'u.id')
                  ->where('a.assigned_type', '=', 'App\\Models\\User');
            })
            ->whereNull('a.deleted_at')
            ->select(
                'a.id',
                'a.asset_tag',
                'a.name as asset_name',
                'a.serial',
                'md.name as model_name',
                'md.category_id',
                'cat.name as category_name',
                'loc.name as cur_location_name',
                'rloc.name as rtd_location_name',
                'u.first_name as user_first_name',
                'u.last_name as user_last_name'
            );

        if ($manualSearch !== '') {
            $like = '%' . $manualSearch . '%';
            $query->where(function ($sub) use ($like) {
                $sub->where('a.asset_tag', 'like', $like)
                    ->orWhere('a.name', 'like', $like)
                    ->orWhere('a.serial', 'like', $like)
                    ->orWhere('md.name', 'like', $like)
                    ->orWhere('loc.name', 'like', $like)
                    ->orWhere('rloc.name', 'like', $like)
                    ->orWhere('u.first_name', 'like', $like)
                    ->orWhere('u.last_name', 'like', $like);
            });
            $rows = $query->orderBy('a.asset_tag')->limit(40)->get();
        } else {
            if (! $showAllBranch) {
                $locTokens = $this->branchLocationTokens((string) $item->cabang);
                if (! empty($locTokens)) {
                    $query->where(function ($sub) use ($locTokens) {
                        foreach ($locTokens as $tok) {
                            $sub->orWhere('loc.name', 'like', '%' . $tok . '%')
                                ->orWhere('rloc.name', 'like', '%' . $tok . '%');
                        }
                    });
                }

                $catIds = $this->categoryIdsFor((string) $item->matched_category);
                if (! empty($catIds)) {
                    $query->whereIn('md.category_id', $catIds);
                }
            }

            $rows = $query->limit(250)->get();

            // Fallback: jika filter cabang+kategori terlalu ketat (0 hasil), longgarkan filter kategori dulu
            if ($rows->isEmpty() && ! $showAllBranch) {
                $fallbackQuery = DB::table('assets as a')
                    ->leftJoin('models as md', 'a.model_id', '=', 'md.id')
                    ->leftJoin('categories as cat', 'md.category_id', '=', 'cat.id')
                    ->leftJoin('locations as loc', 'a.location_id', '=', 'loc.id')
                    ->leftJoin('locations as rloc', 'a.rtd_location_id', '=', 'rloc.id')
                    ->leftJoin('users as u', function ($j) {
                        $j->on('a.assigned_to', '=', 'u.id')
                          ->where('a.assigned_type', '=', 'App\\Models\\User');
                    })
                    ->whereNull('a.deleted_at')
                    ->select(
                        'a.id',
                        'a.asset_tag',
                        'a.name as asset_name',
                        'a.serial',
                        'md.name as model_name',
                        'md.category_id',
                        'cat.name as category_name',
                        'loc.name as cur_location_name',
                        'rloc.name as rtd_location_name',
                        'u.first_name as user_first_name',
                        'u.last_name as user_last_name'
                    );

                $locTokens = $this->branchLocationTokens((string) $item->cabang);
                if (! empty($locTokens)) {
                    $fallbackQuery->where(function ($sub) use ($locTokens) {
                        foreach ($locTokens as $tok) {
                            $sub->orWhere('loc.name', 'like', '%' . $tok . '%')
                                ->orWhere('rloc.name', 'like', '%' . $tok . '%');
                        }
                    });
                }
                $rows = $fallbackQuery->limit(150)->get();
            }
        }

        // Hitung skor kecocokan terhadap uraian/tujuan FPB (misal: LQ310, L310, PAK PARNO, SEPTI)
        $fpbTokens = $this->extractSearchTokens($item->uraian_barang . ' ' . $item->tujuan);
        $catIds    = $this->categoryIdsFor((string) $item->matched_category);

        $scored = $rows->map(function ($r) use ($fpbTokens, $catIds) {
            $r->location_name = $r->cur_location_name ?: ($r->rtd_location_name ?: '-');
            $r->assigned_user = trim(($r->user_first_name ?? '') . ' ' . ($r->user_last_name ?? ''));
            $blob  = mb_strtolower(implode(' ', [
                $r->asset_tag ?? '',
                $r->asset_name ?? '',
                $r->model_name ?? '',
                $r->serial ?? '',
                $r->location_name ?? '',
                $r->assigned_user ?? '',
                $r->category_name ?? '',
            ]));

            $score = 0;
            if (! empty($catIds) && in_array((int) $r->category_id, $catIds, true)) {
                $score += 10;
            }
            $matchedHints = [];
            foreach ($fpbTokens as $tok) {
                if (str_contains($blob, $tok)) {
                    $score += (strlen($tok) >= 4 ? 15 : 8);
                    $matchedHints[] = $tok;
                }
            }
            $r->match_score = $score;
            $r->match_hints = $matchedHints;
            return $r;
        })->sortByDesc('match_score')->values()->take(35);

        $titleRaw  = "{$item->fpb_no} - {$item->uraian_barang}";
        $titleSafe = mb_substr(preg_replace('/\s+/', ' ', trim($titleRaw)), 0, 100);

        $notesLines = [
            '[KENDALA]',
            $item->tujuan ? $item->tujuan : $item->uraian_barang,
            '',
            '[TINDAKAN]',
            "Perbaikan/pengadaan komponen sesuai pengajuan {$item->fpb_no}: {$item->uraian_barang} (Qty: {$item->qty} {$item->satuan}).",
            "Cabang: {$item->cabang} | PIC: " . ($item->pic ?: '-') . " | Pemohon: " . ($item->posted_by ?: '-'),
            '',
            '[HASIL]',
            "Status Workflow FPB: {$item->status_workflow}. Sumber: Domino PengajuanBiaya.nsf" . ($item->domino_url ? " ({$item->domino_url})" : ''),
        ];

        $defaultType = stripos($item->uraian_barang . ' ' . $item->tujuan, 'cleaning') !== false
            ? 'Maintenance'
            : 'Repair';

        return response()->json([
            'item'       => $item,
            'candidates' => $scored,
            'prefill'    => [
                'name'                   => $titleSafe,
                'asset_maintenance_type' => $defaultType,
                'start_date'             => $item->tanggal ?: date('Y-m-d'),
                'completion_date'        => $item->status_workflow === 'Closed' ? ($item->tanggal ?: date('Y-m-d')) : '',
                'cost'                   => (float) $item->biaya_item,
                'supplier_id'            => 2, // INTERN - PT BESTARI MULIA (dapat diubah sebelum simpan)
                'notes'                  => implode("\n", $notesLines),
            ],
        ]);
    }

    /**
     * Konfirmasi & Simpan Maintenance Report ke st76_maintenances (Rule 18).
     */
    public function confirmMaintenance(Request $request, int $id)
    {
        BmFpbSyncService::ensureTable();
        $queue = DB::table(BmFpbSyncService::TABLE)->where('id', $id)->first();
        if (! $queue) {
            return redirect()->route('analisa.fpb_maintenance.index')->with('error', 'Data antrean FPB tidak ditemukan.');
        }

        $validated = $request->validate([
            'asset_id'               => 'required|integer|exists:assets,id',
            'name'                   => 'required|string|max:100',
            'asset_maintenance_type' => 'required|string|max:191',
            'start_date'             => 'required|date',
            'completion_date'        => 'nullable|date',
            'cost'                   => 'nullable|numeric|min:0',
            'supplier_id'            => 'nullable|integer|exists:suppliers,id',
            'notes'                  => 'nullable|string',
        ]);

        $asset = Asset::find($validated['asset_id']);
        if (! $asset) {
            return redirect()->route('analisa.fpb_maintenance.index')->with('error', 'Aset yang dipilih tidak ditemukan.');
        }

        $maintenance = new Maintenance();
        $maintenance->asset_id               = $asset->id;
        $maintenance->supplier_id            = $validated['supplier_id'] ?: null;
        $maintenance->asset_maintenance_type = $validated['asset_maintenance_type'];
        $maintenance->name                   = mb_substr(trim($validated['name']), 0, 100);
        $maintenance->is_warranty            = $request->boolean('is_warranty') ? 1 : 0;
        $maintenance->start_date             = $validated['start_date'];
        $maintenance->completion_date        = $validated['completion_date'] ?: null;
        $maintenance->cost                   = $validated['cost'] !== null ? (float) $validated['cost'] : 0.0;
        $maintenance->notes                  = $validated['notes'] ?? '';
        $maintenance->url                    = $queue->domino_url ?: null;
        $maintenance->created_by             = auth()->id();
        $maintenance->save();

        DB::table(BmFpbSyncService::TABLE)
            ->where('id', $id)
            ->update([
                'status'         => 'recorded',
                'asset_id'       => $asset->id,
                'maintenance_id' => $maintenance->id,
                'catatan_admin'  => trim((string) $request->input('catatan_admin', '')) ?: null,
                'confirmed_by'   => auth()->id(),
                'confirmed_at'   => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ]);

        return redirect()
            ->route('analisa.fpb_maintenance.index')
            ->with('success', "Maintenance ID #{$maintenance->id} berhasil dibuat untuk aset {$asset->asset_tag} ({$queue->fpb_no}).");
    }

    /**
     * Ubah status item antrean: ignored, asset_missing (Rule 29), atau kembalikan ke pending.
     */
    public function markStatus(Request $request, int $id)
    {
        BmFpbSyncService::ensureTable();
        $queue = DB::table(BmFpbSyncService::TABLE)->where('id', $id)->first();
        if (! $queue) {
            return redirect()->route('analisa.fpb_maintenance.index')->with('error', 'Data antrean FPB tidak ditemukan.');
        }

        $newStatus = (string) $request->input('status', 'ignored');
        if (! in_array($newStatus, ['pending', 'ignored', 'asset_missing'], true)) {
            return redirect()->route('analisa.fpb_maintenance.index')->with('error', 'Status tidak valid.');
        }

        DB::table(BmFpbSyncService::TABLE)
            ->where('id', $id)
            ->update([
                'status'        => $newStatus,
                'catatan_admin' => trim((string) $request->input('catatan_admin', '')) ?: $queue->catatan_admin,
                'confirmed_by'  => auth()->id(),
                'confirmed_at'  => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);

        $labelMap = [
            'ignored'       => 'diabaikan',
            'asset_missing' => 'ditandai Aset Belum Terdaftar (Pending Audit Aset)',
            'pending'       => 'dikembalikan ke antrean Pending',
        ];

        return redirect()
            ->route('analisa.fpb_maintenance.index', ['status' => $request->input('return_tab', 'pending')])
            ->with('success', "{$queue->fpb_no} (Item #{$queue->item_no}) berhasil {$labelMap[$newStatus]}.");
    }

    private function branchLocationTokens(string $cabang): array
    {
        $u = strtoupper($cabang);
        if (str_contains($u, 'YOGYA') || str_contains($u, 'JOGJA')) {
            return ['YOGYA', 'JOGJA'];
        }
        if (str_contains($u, 'MAKAS')) {
            return ['MAKAS'];
        }
        if (str_contains($u, 'MANADO')) {
            return ['MANADO'];
        }
        if (str_contains($u, 'KEDIRI')) {
            return ['KEDIRI'];
        }
        if (str_contains($u, 'JEMBER')) {
            return ['JEMBER'];
        }
        if (str_contains($u, 'BALI')) {
            return ['BALI'];
        }
        if (str_contains($u, 'SAMARINDA')) {
            return ['SAMARINDA'];
        }
        if (str_contains($u, 'PUSAT') || str_contains($u, 'KRIAN') || str_contains($u, 'SURABAYA')) {
            return ['KRIAN', 'PUSAT', 'SURABAYA', 'SBY', 'DC', 'BUSA', 'MATRASS', 'OFFICE', 'GEDUNG'];
        }
        return $cabang !== '' ? [$cabang] : [];
    }

    private function categoryIdsFor(string $matchedCategory): array
    {
        return match (strtoupper($matchedCategory)) {
            'PRINTER'   => [7, 8, 9, 25],
            'PC'        => [2],
            'LAPTOP'    => [15],
            'MONITOR'   => [3],
            'UPS'       => [33],
            'PROYEKTOR' => [17],
            'SCANNER'   => [10, 11],
            'CCTV'      => [6, 16],
            'JARINGAN'  => [12, 13, 14, 26, 28, 29, 32],
            default     => [],
        };
    }

    private function extractSearchTokens(string $text): array
    {
        $clean = preg_replace('/[^a-z0-9]+/i', ' ', mb_strtolower($text));
        $stop  = [
            'yang', 'dan', 'untuk', 'dengan', 'pada', 'dari', 'atau', 'karena',
            'ada', 'di', 'ke', 'servis', 'service', 'perbaikan', 'ganti', 'jasa',
            'inventaris', 'printer', 'komputer', 'laptop', 'kantor', 'lama', 'baru',
            'apabila', 'dipakai', 'print', 'kertas', 'sering', 'tidak', 'sudah',
        ];
        $tokens = [];
        foreach (explode(' ', trim($clean)) as $w) {
            if (strlen($w) >= 3 && ! in_array($w, $stop, true)) {
                $tokens[] = $w;
            }
        }
        return array_values(array_unique($tokens));
    }
}
