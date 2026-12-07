<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IspEvaluationController extends Controller
{
    public const INTERNET_CATEGORY_ID = 51;

    /**
     * Hitung kode semester aktif (YYYY-S1 / YYYY-S2)
     */
    public static function currentSemesterCode(): string
    {
        $year = (int) date('Y');
        $half = ((int) date('n') <= 6) ? 'S1' : 'S2';
        return "{$year}-{$half}";
    }

    /**
     * Konversi kode semester ke label manusia (contoh: 2026-S2 -> Jul - Des 2026)
     */
    public static function semesterLabel(string $code): string
    {
        if ($code === 'all') {
            return 'All Periode (2026+)';
        }
        if (! preg_match('/^(\d{4})-(S[12])$/', $code, $m)) {
            return $code;
        }
        return ($m[2] === 'S1' ? 'Jan - Jun ' : 'Jul - Des ') . $m[1];
    }

    /**
     * Daftar opsi periode mulai tahun 2026 hingga semester berjalan
     */
    private function buildPeriodOptions(): array
    {
        $currentYear = max(2026, (int) date('Y'));
        $currentHalf = ((int) date('n') <= 6) ? 1 : 2;
        $options = [];

        for ($y = 2026; $y <= $currentYear; $y++) {
            foreach ([1, 2] as $h) {
                if ($y === $currentYear && $h > $currentHalf) {
                    continue;
                }
                $code = "{$y}-S{$h}";
                $options[$code] = self::semesterLabel($code);
            }
        }

        return array_reverse($options, true);
    }

    /**
     * Halaman utama Evaluasi ISP (F-MSP-98/0)
     */
    public function index(Request $request)
    {
        $prefix = DB::getTablePrefix();
        $periodOptions = $this->buildPeriodOptions();
        $currentCode = self::currentSemesterCode();
        $periodCode = (string) $request->input('period', $currentCode);
        if ($periodCode !== 'all' && ! array_key_exists($periodCode, $periodOptions)) {
            $periodCode = $currentCode;
        }
        $periodLabel = self::semesterLabel($periodCode);
        $tab = in_array($request->input('tab'), ['pending', 'completed']) ? $request->input('tab') : 'pending';
        $search = trim((string) $request->input('search', ''));

        $allIspLicenses = DB::table('licenses as l')
            ->leftJoin('suppliers as s', 'l.supplier_id', '=', 's.id')
            ->whereNull('l.deleted_at')
            ->where('l.category_id', self::INTERNET_CATEGORY_ID)
            ->select([
                'l.id',
                'l.name',
                'l.serial',
                'l.expiration_date',
                'l.supplier_id',
                'l.notes',
                's.name as supplier_name',
            ])
            ->orderBy('l.name', 'ASC')
            ->get();

        $evalQuery = DB::table('bm_isp_evaluations as e')
            ->leftJoin('licenses as l', 'e.license_id', '=', 'l.id')
            ->leftJoin('suppliers as s', 'e.supplier_id', '=', 's.id')
            ->leftJoin('users as u', 'e.evaluated_by', '=', 'u.id')
            ->select([
                'e.*',
                'l.name as license_name',
                'l.expiration_date',
                's.name as supplier_name',
                DB::raw("CONCAT(" . $prefix . "u.first_name, ' ', COALESCE(" . $prefix . "u.last_name, '')) as evaluated_by_name"),
            ]);

        if ($periodCode !== 'all') {
            $evalQuery->where('e.period_code', $periodCode);
        }

        $evaluations = $evalQuery
            ->orderBy('e.period_code', 'DESC')
            ->orderBy('e.provider_name', 'ASC')
            ->get();

        // Hitung daftar pending (per periode atau gabungan seluruh periode 2026+)
        $targetPeriods = ($periodCode === 'all') ? $periodOptions : [$periodCode => $periodLabel];
        $donePairs = [];
        foreach ($evaluations as $ev) {
            $donePairs[$ev->period_code . '|' . (int) $ev->license_id] = true;
        }

        $pendingAll = collect();
        foreach ($targetPeriods as $pCode => $pLabel) {
            foreach ($allIspLicenses as $lic) {
                $key = $pCode . '|' . (int) $lic->id;
                if (isset($donePairs[$key])) {
                    continue;
                }
                $row = clone $lic;
                $row->target_period_code = $pCode;
                $row->target_period_label = $pLabel;
                $pendingAll->push($row);
            }
        }

        $pendingLicenses = $pendingAll->filter(function ($lic) use ($search) {
            if ($search === '') {
                return true;
            }
            $haystack = strtolower(($lic->name ?? '') . ' ' . ($lic->supplier_name ?? '') . ' ' . ($lic->target_period_label ?? '') . ' ' . ($lic->notes ?? ''));
            return str_contains($haystack, strtolower($search));
        })->values();

        $completedEvaluations = $evaluations->filter(function ($ev) use ($search) {
            if ($search === '') {
                return true;
            }
            $haystack = strtolower(($ev->provider_name ?? '') . ' ' . ($ev->license_name ?? '') . ' ' . ($ev->supplier_name ?? '') . ' ' . ($ev->period_label ?? '') . ' ' . ($ev->conclusion ?? ''));
            return str_contains($haystack, strtolower($search));
        })->values();

        $totalIspCount = $allIspLicenses->count();
        $completedCount = $evaluations->count();
        $pendingCount = $pendingAll->count();
        $belowMinCount = $evaluations->filter(fn($e) => (float) $e->avg_score < 3.0)->count();
        $periodSignature = ($periodCode !== 'all') ? $this->ensurePeriodSignature($periodCode) : null;

        return view('custom.isp_evaluation_index', compact(
            'periodOptions',
            'periodCode',
            'periodLabel',
            'tab',
            'search',
            'pendingLicenses',
            'completedEvaluations',
            'totalIspCount',
            'pendingCount',
            'completedCount',
            'belowMinCount',
            'periodSignature'
        ));
    }

    /**
     * Simpan / perbarui hasil evaluasi ISP untuk 1 license & periode
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'license_id' => 'required|integer|min:1',
            'period_code' => ['required', 'regex:/^\d{4}-S[12]$/'],
            'eval_date' => 'required|date',
            'uptime_pct' => 'nullable|numeric|min:0|max:100',
            'score_uptime' => 'required|integer|min:1|max:5',
            'score_bandwidth' => 'required|integer|min:1|max:5',
            'score_troubleshooting' => 'required|integer|min:1|max:5',
            'score_response' => 'required|integer|min:1|max:5',
            'score_price' => 'required|integer|min:1|max:5',
            'conclusion' => 'required|string|max:2000',
            'unit_head_name' => 'nullable|string|max:120',
            'dept_head_name' => 'nullable|string|max:120',
            'gm_name' => 'nullable|string|max:120',
        ]);

        $license = DB::table('licenses as l')
            ->leftJoin('suppliers as s', 'l.supplier_id', '=', 's.id')
            ->where('l.id', (int) $validated['license_id'])
            ->where('l.category_id', self::INTERNET_CATEGORY_ID)
            ->whereNull('l.deleted_at')
            ->select(['l.id', 'l.name', 'l.supplier_id', 's.name as supplier_name'])
            ->first();

        if (! $license) {
            return redirect()->back()->with('error', 'Data License INTERNET tidak ditemukan.');
        }

        $totalScore = (int) $validated['score_uptime']
            + (int) $validated['score_bandwidth']
            + (int) $validated['score_troubleshooting']
            + (int) $validated['score_response']
            + (int) $validated['score_price'];
        $avgScore = round($totalScore / 5, 2);
        $periodCode = $validated['period_code'];
        $periodLabel = self::semesterLabel($periodCode);
        $returnPeriod = (string) $request->input('return_period', $periodCode);
        $now = now();

        $existing = DB::table('bm_isp_evaluations')
            ->where('license_id', $license->id)
            ->where('period_code', $periodCode)
            ->first();

        $payload = [
            'supplier_id' => $license->supplier_id,
            'provider_name' => $license->name,
            'period_label' => $periodLabel,
            'eval_date' => $validated['eval_date'],
            'uptime_pct' => (isset($validated['uptime_pct']) && $validated['uptime_pct'] !== '') ? $validated['uptime_pct'] : null,
            'score_uptime' => (int) $validated['score_uptime'],
            'score_bandwidth' => (int) $validated['score_bandwidth'],
            'score_troubleshooting' => (int) $validated['score_troubleshooting'],
            'score_response' => (int) $validated['score_response'],
            'score_price' => (int) $validated['score_price'],
            'total_score' => $totalScore,
            'avg_score' => $avgScore,
            'conclusion' => trim($validated['conclusion']),
            'unit_head_name' => trim((string) ($validated['unit_head_name'] ?? '')) ?: null,
            'dept_head_name' => trim((string) ($validated['dept_head_name'] ?? '')) ?: null,
            'gm_name' => trim((string) ($validated['gm_name'] ?? '')) ?: null,
            'evaluated_by' => auth()->id() ?? 2,
            'updated_at' => $now,
        ];

        if ($existing) {
            DB::table('bm_isp_evaluations')->where('id', $existing->id)->update($payload);
            $msg = "Evaluasi [{$license->name}] periode {$periodLabel} berhasil diperbarui.";
        } else {
            $payload['license_id'] = $license->id;
            $payload['period_code'] = $periodCode;
            $payload['created_at'] = $now;
            DB::table('bm_isp_evaluations')->insert($payload);
            $msg = "Evaluasi [{$license->name}] periode {$periodLabel} tersimpan dan dipindahkan ke tab Sudah Dievaluasi.";
        }

        return redirect()
            ->route('isp.evaluation.index', ['period' => $returnPeriod, 'tab' => $existing ? 'completed' : 'pending'])
            ->with('success', $msg);
    }

    /**
     * Print satuan Form F-MSP-98/0
     */
    public function printSingle($id)
    {
        $evaluations = DB::table('bm_isp_evaluations as e')
            ->leftJoin('licenses as l', 'e.license_id', '=', 'l.id')
            ->leftJoin('suppliers as s', 'e.supplier_id', '=', 's.id')
            ->where('e.id', (int) $id)
            ->select(['e.*', 'l.name as license_name', 's.name as supplier_name'])
            ->get();

        if ($evaluations->isEmpty()) {
            abort(404, 'Data evaluasi ISP tidak ditemukan.');
        }

        $periodLabel = $evaluations->first()->period_label;
        $periodSignatures = DB::table('bm_isp_period_signatures')->get()->keyBy('period_code');
        return view('custom.isp_evaluation_print', compact('evaluations', 'periodLabel', 'periodSignatures'));
    }

    /**
     * Print massal seluruh Form F-MSP-98/0 dalam 1 periode atau All Periode
     */
    public function printPeriod(Request $request)
    {
        $periodCode = (string) $request->input('period', self::currentSemesterCode());
        $periodLabel = self::semesterLabel($periodCode);

        $q = DB::table('bm_isp_evaluations as e')
            ->leftJoin('licenses as l', 'e.license_id', '=', 'l.id')
            ->leftJoin('suppliers as s', 'e.supplier_id', '=', 's.id')
            ->select(['e.*', 'l.name as license_name', 's.name as supplier_name']);

        if ($periodCode !== 'all') {
            $q->where('e.period_code', $periodCode);
        }

        $evaluations = $q->orderBy('e.period_code', 'DESC')
            ->orderBy('e.provider_name', 'ASC')
            ->get();

        if ($evaluations->isEmpty()) {
            return redirect()
                ->route('isp.evaluation.index', ['period' => $periodCode, 'tab' => 'completed'])
                ->with('error', "Belum ada data evaluasi ISP untuk periode {$periodLabel} yang siap dicetak.");
        }

        $periodSignatures = DB::table('bm_isp_period_signatures')->get()->keyBy('period_code');
        return view('custom.isp_evaluation_print', compact('evaluations', 'periodLabel', 'periodSignatures'));
    }

    /**
     * Hapus evaluasi ISP (mengembalikan ISP ke daftar Menunggu Evaluasi)
     */
    public function destroy(Request $request, $id)
    {
        $row = DB::table('bm_isp_evaluations')->where('id', (int) $id)->first();
        if (! $row) {
            return redirect()->back()->with('error', 'Data evaluasi tidak ditemukan.');
        }

        $returnPeriod = (string) $request->input('return_period', $row->period_code);
        DB::table('bm_isp_evaluations')->where('id', (int) $id)->delete();

        return redirect()
            ->route('isp.evaluation.index', ['period' => $returnPeriod, 'tab' => 'pending'])
            ->with('success', "Evaluasi [{$row->provider_name}] dihapus dan dikembalikan ke daftar Menunggu Evaluasi.");
    }

    /**
     * Pastikan record tanda tangan periode tersedia beserta token rahasianya
     */
    private function ensurePeriodSignature(string $periodCode): object
    {
        $row = DB::table('bm_isp_period_signatures')->where('period_code', $periodCode)->first();
        if ($row) {
            return $row;
        }

        $now = now();
        $token = bin2hex(random_bytes(32));
        DB::table('bm_isp_period_signatures')->insert([
            'period_code' => $periodCode,
            'period_label' => self::semesterLabel($periodCode),
            'sign_token' => $token,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return DB::table('bm_isp_period_signatures')->where('period_code', $periodCode)->first();
    }

    /**
     * Reset / regenerate token link tanda tangan digital untuk periode tertentu
     */
    public function resetSignToken(Request $request)
    {
        $periodCode = (string) $request->input('period_code', self::currentSemesterCode());
        $this->ensurePeriodSignature($periodCode);

        DB::table('bm_isp_period_signatures')
            ->where('period_code', $periodCode)
            ->update([
                'sign_token' => bin2hex(random_bytes(32)),
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('isp.evaluation.index', ['period' => $periodCode, 'tab' => 'completed'])
            ->with('success', 'Link tanda tangan digital periode ' . self::semesterLabel($periodCode) . ' berhasil di-reset.');
    }

    /**
     * Hapus tanda tangan jabatan tertentu pada suatu periode
     */
    public function clearRoleSignature(Request $request)
    {
        $periodCode = (string) $request->input('period_code', '');
        $role = (string) $request->input('role', '');
        if (! in_array($role, ['unit_head', 'dept_head', 'gm'], true)) {
            return redirect()->back()->with('error', 'Role tanda tangan tidak valid.');
        }

        $sigRow = DB::table('bm_isp_period_signatures')->where('period_code', $periodCode)->first();
        if (! $sigRow) {
            return redirect()->back()->with('error', 'Data tanda tangan periode tidak ditemukan.');
        }

        $sigCol = "{$role}_sig";
        $nameCol = "{$role}_name";
        $timeCol = "{$role}_signed_at";
        $ipCol = "{$role}_ip";

        if (! empty($sigRow->$sigCol)) {
            $oldPath = public_path($sigRow->$sigCol);
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        DB::table('bm_isp_period_signatures')
            ->where('id', $sigRow->id)
            ->update([
                $sigCol => null,
                $nameCol => null,
                $timeCol => null,
                $ipCol => null,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('isp.evaluation.index', ['period' => $periodCode, 'tab' => 'completed'])
            ->with('success', 'Tanda tangan digital berhasil dihapus.');
    }

    /**
     * Halaman publik bertoken untuk menandatangani Form Evaluasi ISP per periode tanpa login
     */
    public function publicSignForm(string $token, Request $request)
    {
        $sig = DB::table('bm_isp_period_signatures')->where('sign_token', $token)->first();
        if (! $sig) {
            abort(404, 'Link tanda tangan tidak valid atau sudah di-reset.');
        }

        $requestedRole = (string) $request->query('role', '');
        $lockedRole = in_array($requestedRole, ['unit_head', 'dept_head', 'gm'], true) ? $requestedRole : null;

        $evaluations = DB::table('bm_isp_evaluations as e')
            ->leftJoin('suppliers as s', 'e.supplier_id', '=', 's.id')
            ->where('e.period_code', $sig->period_code)
            ->select(['e.*', 's.name as supplier_name'])
            ->orderBy('e.provider_name', 'ASC')
            ->get();

        return view('custom.isp_evaluation_public_sign', compact('sig', 'evaluations', 'lockedRole'));
    }

    /**
     * Simpan tanda tangan digital dari halaman publik bertoken
     */
    public function publicSignSubmit(string $token, Request $request)
    {
        $sig = DB::table('bm_isp_period_signatures')->where('sign_token', $token)->first();
        if (! $sig) {
            abort(404, 'Link tanda tangan tidak valid atau sudah di-reset.');
        }

        $validated = $request->validate([
            'role' => 'required|in:unit_head,dept_head,gm',
            'signer_name' => 'required|string|max:120',
            'signature_data' => 'required|string',
        ]);

        $rawData = $validated['signature_data'];
        if (! preg_match('/^data:image\/png;base64,([A-Za-z0-9+\/=]+)$/', $rawData, $m)) {
            return redirect()->back()->withInput()->with('error', 'Format tanda tangan tidak valid. Silakan gambar tanda tangan di kanvas.');
        }

        $binary = base64_decode($m[1], true);
        if ($binary === false || strlen($binary) < 80 || substr($binary, 0, 8) !== "\x89PNG\r\n\x1a\n") {
            return redirect()->back()->withInput()->with('error', 'Kanvas tanda tangan masih kosong atau tidak valid.');
        }

        $dir = public_path('uploads/isp_signatures');
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $role = $validated['role'];
        $sigCol = "{$role}_sig";
        $nameCol = "{$role}_name";
        $timeCol = "{$role}_signed_at";
        $ipCol = "{$role}_ip";

        // Kunci permanen: jika jabatan ini sudah pernah TTD, tolak penimpaan dari link publik
        if (! empty($sig->$sigCol)) {
            $roleNames = [
                'unit_head' => 'Unit Head IT',
                'dept_head' => 'Dept. Head IT',
                'gm' => 'GM PT BM',
            ];
            return redirect()
                ->route('isp.evaluation.public_sign', array_filter(['token' => $token, 'role' => $request->input('locked_role')]))
                ->with('error', "Tanda tangan {$roleNames[$role]} sudah terisi ({$sig->$nameCol}) dan terkunci. Untuk mengulang, admin IT harus menghapus tanda tangan lama terlebih dahulu dari BMSnipe-IT.");
        }

        $filename = $sig->period_code . '_' . $role . '_' . time() . '.png';
        file_put_contents($dir . '/' . $filename, $binary);
        $relPath = 'uploads/isp_signatures/' . $filename;
        $signerName = trim($validated['signer_name']);
        $clientIp = $this->resolveClientIp($request);
        $now = now();

        DB::table('bm_isp_period_signatures')
            ->where('id', $sig->id)
            ->update([
                $nameCol => $signerName,
                $sigCol => $relPath,
                $timeCol => $now,
                $ipCol => $clientIp,
                'updated_at' => $now,
            ]);

        $roleLabels = [
            'unit_head' => 'Unit Head IT',
            'dept_head' => 'Dept. Head IT',
            'gm' => 'GM PT BM',
        ];

        return redirect()
            ->route('isp.evaluation.public_sign', array_filter(['token' => $token, 'role' => $request->input('locked_role')]))
            ->with('success', "Terima kasih, tanda tangan {$roleLabels[$role]} ({$signerName}) berhasil disimpan untuk seluruh Form Evaluasi ISP periode {$sig->period_label}.");
    }

    /**
     * Ambil IP klien asli meskipun melewati reverse proxy / Cloudflare
     */
    private function resolveClientIp(Request $request): ?string
    {
        $candidates = [];
        foreach (['CF-Connecting-IP', 'X-Forwarded-For', 'X-Real-IP'] as $header) {
            $val = trim((string) $request->header($header, ''));
            if ($val !== '') {
                foreach (explode(',', $val) as $part) {
                    $candidates[] = trim($part);
                }
            }
        }
        $candidates[] = $request->ip();

        foreach ($candidates as $ip) {
            if (! empty($ip) && filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
        return $request->ip();
    }
}
