<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Asset;
use App\Models\AssetModel;
use App\Models\Location;
use App\Models\Maintenance;
use App\Models\User;

class RackCleaningController extends Controller
{
    /**
     * Dapatkan prefix tabel database Snipe-IT
     */
    protected function getPrefix()
    {
        return DB::getTablePrefix();
    }

    /**
     * Dapatkan nama lengkap tabel cleaning dengan prefix
     */
    protected function getCleaningTable()
    {
        return $this->getPrefix() . 'bm_rack_cleanings';
    }

    /**
     * Dapatkan daftar Asset ID untuk Box Panel & Rack Jaringan yang berstatus aktif
     */
    protected function getTargetAssetIds()
    {
        return Asset::whereNull('deleted_at')
            ->whereIn('model_id', AssetModel::whereIn('category_id', [34, 35])->pluck('id'))
            ->pluck('id')
            ->toArray();
    }

    /**
     * Halaman Utama: Dashboard Jadwal & Realisasi Cleaning
     */
    public function index(Request $request)
    {
        $prefix = $this->getPrefix();
        $cleaningTable = $this->getCleaningTable();

        // 1. Tentukan Periode (Format: YYYY-MM, default bulan ini)
        $periode = $request->input('periode', date('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $periode)) {
            $periode = date('Y-m');
        }

        // 2. Auto-Generate Jadwal jika periode ini belum ada record sama sekali
        $countExisting = DB::table('bm_rack_cleanings')->where('periode', $periode)->count();
        if ($countExisting === 0) {
            $this->autoGeneratePeriod($periode);
        }

        // 3. Filter & Pencarian
        $statusFilter = $request->input('status', 'all');
        $locationFilter = $request->input('location_id', 'all');
        $search = trim($request->input('search', ''));

        $query = DB::table('bm_rack_cleanings as c')
            ->join('assets as a', 'c.asset_id', '=', 'a.id')
            ->leftJoin('models as m', 'a.model_id', '=', 'm.id')
            ->leftJoin('categories as cat', 'm.category_id', '=', 'cat.id')
            ->leftJoin('locations as loc', 'a.location_id', '=', 'loc.id')
            ->leftJoin('locations as rtd_loc', 'a.rtd_location_id', '=', 'rtd_loc.id')
            ->leftJoin('companies as comp', 'a.company_id', '=', 'comp.id')
            ->where('c.periode', $periode)
            ->whereNull('a.deleted_at')
            ->select([
                'c.*',
                'a.asset_tag',
                'a.name as asset_name',
                'a.image as asset_image',
                'm.name as model_name',
                'cat.name as category_name',
                'comp.name as company_name',
                DB::raw("COALESCE({$prefix}loc.name, {$prefix}rtd_loc.name, '-') as location_name"),
                'a.location_id'
            ]);

        // Filter Status
        if ($statusFilter === 'pending') {
            $query->where('c.status', 'pending');
        } elseif ($statusFilter === 'completed') {
            $query->where('c.status', 'completed');
        }

        // Filter Lokasi
        if ($locationFilter !== 'all' && !empty($locationFilter)) {
            $query->where(function($q) use ($locationFilter) {
                $q->where('a.location_id', $locationFilter)
                  ->orWhere('a.rtd_location_id', $locationFilter);
            });
        }

        // Pencarian Teks
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('a.name', 'LIKE', "%{$search}%")
                  ->orWhere('a.asset_tag', 'LIKE', "%{$search}%")
                  ->orWhere('c.catatan', 'LIKE', "%{$search}%")
                  ->orWhere('c.staf_nama', 'LIKE', "%{$search}%");
            });
        }

        $cleanings = $query->orderBy('c.status', 'asc')->orderBy('a.name', 'asc')->get();

        // 4. Hitung Statistik Bento KPI
        $allPeriodRecords = DB::table('bm_rack_cleanings')->where('periode', $periode)->get();
        $totalItems = $allPeriodRecords->count();
        $totalCompleted = $allPeriodRecords->where('status', 'completed')->count();
        $totalPending = $allPeriodRecords->where('status', 'pending')->count();
        $percentage = $totalItems > 0 ? round(($totalCompleted / $totalItems) * 100) : 0;

        // 5. Data Pendukung Dropdown
        $locations = Location::orderBy('name')->get(['id', 'name']);

        // Daftar Staf & Atasan IT
        $itStaffList = User::whereNull('deleted_at')
            ->where(function($q) {
                $q->where('department_id', 1)
                  ->orWhere('jobtitle', 'LIKE', '%IT%')
                  ->orWhere('username', 'LIKE', '%it%')
                  ->orWhereIn('id', [2, 1991, 375, 87]);
            })
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'last_name', 'username', 'jobtitle']);

        // Riwayat Periode yang Tersedia
        $availablePeriods = DB::table('bm_rack_cleanings')
            ->select('periode')
            ->distinct()
            ->orderBy('periode', 'desc')
            ->pluck('periode')
            ->toArray();

        if (!in_array($periode, $availablePeriods)) {
            array_unshift($availablePeriods, $periode);
        }

        return view('custom.cleaning_index', compact(
            'cleanings',
            'periode',
            'totalItems',
            'totalCompleted',
            'totalPending',
            'percentage',
            'locations',
            'itStaffList',
            'availablePeriods',
            'statusFilter',
            'locationFilter',
            'search'
        ));
    }

    /**
     * Generate / Sinkronisasi Jadwal Periode
     */
    public function generate(Request $request)
    {
        $periode = $request->input('periode', date('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $periode)) {
            $periode = date('Y-m');
        }

        $count = $this->autoGeneratePeriod($periode);

        return redirect()->route('custom.cleaning.index', ['periode' => $periode])
            ->with('success', "Jadwal cleaning periode {$periode} berhasil diperbarui ({$count} titik panel & rack disiapkan).");
    }

    /**
     * Helper privat untuk membuat jadwal aset aktif pada periode tertentu
     */
    protected function autoGeneratePeriod($periode)
    {
        $targetAssetIds = $this->getTargetAssetIds();
        $inserted = 0;

        foreach ($targetAssetIds as $assetId) {
            $exists = DB::table('bm_rack_cleanings')
                ->where('periode', $periode)
                ->where('asset_id', $assetId)
                ->exists();

            if (!$exists) {
                DB::table('bm_rack_cleanings')->insert([
                    'periode' => $periode,
                    'asset_id' => $assetId,
                    'status' => 'pending',
                    'tanggal_rencana' => date('Y-m-d'),
                    'kondisi' => 'Belum Pengecekan',
                    'catatan' => null,
                    'checklist_debu' => 0,
                    'checklist_kabel' => 0,
                    'checklist_fan' => 0,
                    'checklist_perangkat' => 0,
                    'checklist_led' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $inserted++;
            }
        }

        return $inserted;
    }

    /**
     * Simpan Realisasi Cleaning & Auto-Sync ke Native Snipe-IT Maintenance
     */
    public function storeRealisasi(Request $request, $id)
    {
        $cleaning = DB::table('bm_rack_cleanings')->where('id', $id)->first();
        if (!$cleaning) {
            return redirect()->back()->with('error', 'Data jadwal cleaning tidak ditemukan.');
        }

        $request->validate([
            'tanggal_pelaksanaan' => 'required|date',
            'staf_id' => 'required|integer',
            'atasan_id' => 'required|integer',
            'kondisi' => 'required|string|max:100',
            'foto_before' => 'nullable|image|max:10240',
            'foto_after' => 'nullable|image|max:10240',
        ]);

        $staf = User::find($request->staf_id);
        $stafNama = $staf ? ($staf->display_name ?: trim($staf->first_name . ' ' . $staf->last_name)) : 'Staf IT';

        $atasan = User::find($request->atasan_id);
        $atasanNama = $atasan ? ($atasan->display_name ?: trim($atasan->first_name . ' ' . $atasan->last_name)) : 'Unit Head IT';

        // Proses Upload Foto
        $uploadDir = public_path('uploads/cleaning');
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $fotoBeforeName = $cleaning->foto_before;
        if ($request->hasFile('foto_before')) {
            $file = $request->file('foto_before');
            $ext = $file->getClientOriginalExtension();
            $fotoBeforeName = 'cleaning_before_' . $id . '_' . time() . '.' . $ext;
            $file->move($uploadDir, $fotoBeforeName);
        }

        $fotoAfterName = $cleaning->foto_after;
        if ($request->hasFile('foto_after')) {
            $file = $request->file('foto_after');
            $ext = $file->getClientOriginalExtension();
            $fotoAfterName = 'cleaning_after_' . $id . '_' . time() . '.' . $ext;
            $file->move($uploadDir, $fotoAfterName);
        }

        $checklistDebu = $request->has('checklist_debu') ? 1 : 0;
        $checklistKabel = $request->has('checklist_kabel') ? 1 : 0;
        $checklistFan = $request->has('checklist_fan') ? 1 : 0;
        $checklistPerangkat = $request->has('checklist_perangkat') ? 1 : 0;
        $checklistLed = $request->has('checklist_led') ? 1 : 0;

        $catatan = trim($request->input('catatan', ''));

        // Update data cleaning lokal
        DB::table('bm_rack_cleanings')->where('id', $id)->update([
            'status' => 'completed',
            'tanggal_pelaksanaan' => $request->tanggal_pelaksanaan,
            'staf_id' => $request->staf_id,
            'staf_nama' => $stafNama,
            'atasan_id' => $request->atasan_id,
            'atasan_nama' => $atasanNama,
            'kondisi' => $request->kondisi,
            'checklist_debu' => $checklistDebu,
            'checklist_kabel' => $checklistKabel,
            'checklist_fan' => $checklistFan,
            'checklist_perangkat' => $checklistPerangkat,
            'checklist_led' => $checklistLed,
            'foto_before' => $fotoBeforeName,
            'foto_after' => $fotoAfterName,
            'catatan' => $catatan,
            'updated_by' => auth()->id(),
            'updated_at' => now(),
        ]);

        // Auto-Bridge ke Native Maintenance Snipe-IT
        $asset = Asset::find($cleaning->asset_id);
        $assetName = $asset ? $asset->name : 'Box Panel';
        $locationName = ($asset && $asset->location) ? $asset->location->name : '-';

        $notesMaint = "Pemeliharaan Rutin & Kebersihan Box Panel/Rack Periode: {$cleaning->periode}\n"
            . "Lokasi: {$locationName}\n"
            . "Kondisi: {$request->kondisi}\n"
            . "Poin Checklist:\n"
            . "- Pembersihan debu fisik luar dalam: " . ($checklistDebu ? 'OK' : 'Belum') . "\n"
            . "- Kerapian jalur kabel & patch cord: " . ($checklistKabel ? 'OK' : 'Belum') . "\n"
            . "- Kipas exhaust ventilasi: " . ($checklistFan ? 'Normal' : 'Tidak') . "\n"
            . "- Kondisi switch/router/OTB: " . ($checklistPerangkat ? 'Normal' : 'Ada Temuan') . "\n"
            . "- Indikator LED perangkat: " . ($checklistLed ? 'Normal' : 'Tidak') . "\n"
            . "Pelaksana: {$stafNama}\n"
            . "Mengetahui: {$atasanNama}\n"
            . "Catatan Temuan: " . ($catatan ?: '-');

        if ($cleaning->maintenance_id) {
            $maint = Maintenance::find($cleaning->maintenance_id);
        } else {
            $maint = new Maintenance();
        }

        if (!$maint) {
            $maint = new Maintenance();
        }

        $maint->asset_id = $cleaning->asset_id;
        $maint->supplier_id = 2; // Sesuai Rule 23: INTERN - PT BESTARI MULIA
        $maint->asset_maintenance_type = 'Pemeliharaan Rutin';
        $maint->name = "CLEANING BULANAN {$cleaning->periode} - {$assetName}";
        $maint->start_date = $request->tanggal_pelaksanaan;
        $maint->completion_date = $request->tanggal_pelaksanaan;
        $maint->is_warranty = 0;
        $maint->cost = 0;
        if ($fotoAfterName) {
            $maint->image = $fotoAfterName;
        } elseif ($fotoBeforeName) {
            $maint->image = $fotoBeforeName;
        }
        $maint->notes = $notesMaint;
        $maint->created_by = auth()->id() ?: $request->staf_id;
        $maint->save();

        // Update ID maintenance ke tabel cleaning
        DB::table('bm_rack_cleanings')->where('id', $id)->update([
            'maintenance_id' => $maint->id
        ]);

        return redirect()->route('custom.cleaning.index', ['periode' => $cleaning->periode])
            ->with('success', "Realisasi cleaning {$assetName} berhasil disimpan dan otomatis disinkronkan ke Maintenance Snipe-IT (ID #{$maint->id})!");
    }

    /**
     * Reset Realisasi Cleaning ke Pending
     */
    public function resetRealisasi(Request $request, $id)
    {
        $cleaning = DB::table('bm_rack_cleanings')->where('id', $id)->first();
        if (!$cleaning) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        // Hapus maintenance native jika ada
        if ($cleaning->maintenance_id) {
            $maint = Maintenance::find($cleaning->maintenance_id);
            if ($maint) {
                $maint->delete();
            }
        }

        DB::table('bm_rack_cleanings')->where('id', $id)->update([
            'status' => 'pending',
            'tanggal_pelaksanaan' => null,
            'staf_id' => null,
            'staf_nama' => null,
            'atasan_id' => null,
            'atasan_nama' => null,
            'kondisi' => 'Belum Pengecekan',
            'catatan' => null,
            'foto_before' => null,
            'foto_after' => null,
            'checklist_debu' => 0,
            'checklist_kabel' => 0,
            'checklist_fan' => 0,
            'checklist_perangkat' => 0,
            'checklist_led' => 0,
            'maintenance_id' => null,
            'updated_by' => auth()->id(),
            'updated_at' => now(),
        ]);

        return redirect()->route('custom.cleaning.index', ['periode' => $cleaning->periode])
            ->with('success', 'Status cleaning berhasil di-reset kembali ke Pending.');
    }

    /**
     * Halaman Cetak (Print View) Form Checklist & Laporan Bulanan
     */
    public function printReport(Request $request)
    {
        $periode = $request->input('periode', date('Y-m'));

        $prefix = $this->getPrefix();

        $cleanings = DB::table('bm_rack_cleanings as c')
            ->join('assets as a', 'c.asset_id', '=', 'a.id')
            ->leftJoin('models as m', 'a.model_id', '=', 'm.id')
            ->leftJoin('locations as loc', 'a.location_id', '=', 'loc.id')
            ->leftJoin('locations as rtd_loc', 'a.rtd_location_id', '=', 'rtd_loc.id')
            ->where('c.periode', $periode)
            ->whereNull('a.deleted_at')
            ->select([
                'c.*',
                'a.asset_tag',
                'a.name as asset_name',
                'm.name as model_name',
                DB::raw("COALESCE({$prefix}loc.name, {$prefix}rtd_loc.name, '-') as location_name")
            ])
            ->orderBy('c.status', 'asc')
            ->orderBy('a.name', 'asc')
            ->get();

        $total = $cleanings->count();
        $completed = $cleanings->where('status', 'completed')->count();
        $pending = $total - $completed;
        $percentage = $total > 0 ? round(($completed / $total) * 100) : 0;

        // Ambil nama staf & atasan dari data yang sudah selesai pertama kali sebagai default tanda tangan
        $firstCompleted = $cleanings->where('status', 'completed')->first();
        $defaultStaf = $firstCompleted ? $firstCompleted->staf_nama : 'Moh. Zulham Fahmi';
        $defaultAtasan = $firstCompleted ? $firstCompleted->atasan_nama : 'Bakhtiyar Sierad';

        // Format Label Periode (Bulan Bahasa Indonesia)
        $bulanIndo = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        $parts = explode('-', $periode);
        $periodeLabel = (isset($bulanIndo[$parts[1]]) ? $bulanIndo[$parts[1]] : $parts[1]) . ' ' . $parts[0];

        return view('custom.cleaning_print', compact(
            'cleanings',
            'periode',
            'periodeLabel',
            'total',
            'completed',
            'pending',
            'percentage',
            'defaultStaf',
            'defaultAtasan'
        ));
    }
}
