@extends('layouts/default')

{{-- Page title --}}
@section('title')
Waiting List Upgrade Hardware
@parent
@stop

{{-- Page content --}}
@section('content')
<style>
    .wl-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        border: 1px solid #e2e8f0;
        margin-bottom: 20px;
        overflow: hidden;
    }
    .wl-kpi-box {
        background: #fff;
        border-radius: 10px;
        padding: 16px 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        display: flex;
        align-items: center;
        margin-bottom: 16px;
    }
    .wl-kpi-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-right: 15px;
        flex-shrink: 0;
    }
    .wl-kpi-label { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b; letter-spacing: 0.4px; }
    .wl-kpi-value { font-size: 24px; font-weight: 800; color: #0f172a; line-height: 1.2; }
    .wl-nav-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 14px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    .wl-tab-item {
        padding: 8px 16px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        background: #fff;
        border: 1px solid #cbd5e1;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .wl-tab-item.active {
        background: #0f172a;
        color: #fff;
        border-color: #0f172a;
    }
    .wl-filter-bar {
        padding: 14px 20px;
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
    }
    .table-wl { width: 100%; margin-bottom: 0; }
    .table-wl th {
        background: #f1f5f9;
        color: #334155;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 11px 12px !important;
        border-bottom: 2px solid #cbd5e1 !important;
        white-space: nowrap;
    }
    .table-wl td {
        padding: 11px 12px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12.5px;
    }
    .badge-tag {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 5px;
        font-family: monospace;
        font-size: 12px;
        font-weight: 700;
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }
    .wl-inline-input {
        font-size: 12px;
        height: 30px;
        padding: 4px 8px;
        border-radius: 5px;
    }
    .wl-inline-textarea {
        font-size: 12px;
        line-height: 1.45;
        min-height: 30px;
        padding: 5px 8px;
        border-radius: 5px;
        resize: none;
        overflow: hidden;
        width: 100%;
        white-space: pre-wrap;
        word-break: break-word;
        display: block;
    }
    /* Dark Mode Support (Snipe-IT html[data-theme="dark"]) */
    html[data-theme="dark"] .wl-card,
    html[data-theme="dark"] .wl-kpi-box {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }
    html[data-theme="dark"] .wl-kpi-label { color: #94a3b8 !important; }
    html[data-theme="dark"] .wl-kpi-value { color: #f8fafc !important; }
    html[data-theme="dark"] .wl-nav-tabs,
    html[data-theme="dark"] .wl-filter-bar {
        background: #0f172a !important;
        border-color: #334155 !important;
    }
    html[data-theme="dark"] .wl-tab-item {
        background: #1e293b !important;
        color: #cbd5e1 !important;
        border-color: #334155 !important;
    }
    html[data-theme="dark"] .wl-tab-item.active {
        background: #2563eb !important;
        color: #ffffff !important;
        border-color: #3b82f6 !important;
    }
    html[data-theme="dark"] .table-wl { background: #1e293b !important; }
    html[data-theme="dark"] .table-wl th {
        background: #0f172a !important;
        color: #cbd5e1 !important;
        border-bottom-color: #334155 !important;
    }
    html[data-theme="dark"] .table-wl td {
        border-bottom-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    html[data-theme="dark"] .table-wl tbody tr:hover { background: #263349 !important; }
    html[data-theme="dark"] .badge-tag {
        background: #172554 !important;
        color: #93c5fd !important;
        border-color: #1d4ed8 !important;
    }
    html[data-theme="dark"] .wl-card .form-control,
    html[data-theme="dark"] .wl-card select,
    html[data-theme="dark"] .wl-card input,
    html[data-theme="dark"] .wl-card textarea {
        background-color: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #475569 !important;
    }
    html[data-theme="dark"] .wl-card .btn-default {
        background-color: #1e293b !important;
        color: #e2e8f0 !important;
        border-color: #475569 !important;
    }
    html[data-theme="dark"] .wl-card [style*="background: #eff6ff"] {
        background: #0f172a !important;
        border-bottom-color: #334155 !important;
        color: #93c5fd !important;
    }
    html[data-theme="dark"] .wl-card [style*="background: #f8fafc"],
    html[data-theme="dark"] .wl-card [style*="background: #fff"] {
        background: #0f172a !important;
    }
    html[data-theme="dark"] .wl-card [style*="background: #e2e8f0"] {
        background: #334155 !important;
        color: #e2e8f0 !important;
    }
    html[data-theme="dark"] .wl-card [style*="color: #0f172a"],
    html[data-theme="dark"] .wl-card [style*="color: #334155"],
    html[data-theme="dark"] h3[style*="color: #0f172a"] {
        color: #f8fafc !important;
    }
    html[data-theme="dark"] .wl-card [style*="color: #64748b"],
    html[data-theme="dark"] .wl-card [style*="color: #475569"],
    html[data-theme="dark"] p[style*="color: #64748b"] {
        color: #94a3b8 !important;
    }
    html[data-theme="dark"] .modal-content {
        background-color: #1e293b !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }
    html[data-theme="dark"] .modal-header,
    html[data-theme="dark"] .modal-footer {
        border-color: #334155 !important;
        background-color: #0f172a !important;
    }
    html[data-theme="dark"] .modal-content .form-control {
        background-color: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #475569 !important;
    }
    html[data-theme="dark"] .wl-asset-picker-list {
        background: #0f172a !important;
        border-color: #334155 !important;
    }
    html[data-theme="dark"] .wl-asset-picker-item {
        border-bottom-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    html[data-theme="dark"] .wl-asset-picker-item:hover {
        background: #1e293b !important;
    }
    html[data-theme="dark"] .wl-selected-box {
        background: #0f172a !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }
    .wl-type-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }
    .wl-asset-picker-list {
        max-height: 220px;
        overflow-y: auto;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #fff;
        margin-top: 6px;
    }
    .wl-asset-picker-item {
        padding: 8px 12px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }
    .wl-asset-picker-item:last-child { border-bottom: none; }
    .wl-asset-picker-item:hover { background: #eff6ff; }
    .wl-selected-box {
        padding: 10px 12px;
        border-radius: 6px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        margin-bottom: 12px;
    }
    .wl-edit-only { display: none !important; }
    tr.is-editing .wl-view-only { display: none !important; }
    tr.is-editing .wl-edit-only { display: block !important; }
    tr.is-editing td.wl-actions-cell .wl-edit-only { display: inline-flex !important; gap: 4px; align-items: center; }
    tr.is-editing { background: #fffbeb !important; }
    html[data-theme="dark"] tr.is-editing { background: #1e293b !important; }
    .wl-priority-pill {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .wl-prio-high { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
    .wl-prio-medium { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
    .wl-prio-low { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
    html[data-theme="dark"] .wl-prio-high { background: #450a0a; color: #fca5a5; border-color: #7f1d1d; }
    html[data-theme="dark"] .wl-prio-medium { background: #451a03; color: #fcd34d; border-color: #78350f; }
    html[data-theme="dark"] .wl-prio-low { background: #334155; color: #cbd5e1; border-color: #475569; }
    .wl-info-text {
        white-space: pre-wrap;
        word-break: break-word;
        line-height: 1.45;
        color: #1e293b;
        font-size: 12.5px;
    }
    html[data-theme="dark"] .wl-info-text { color: #e2e8f0 !important; }
    .wl-info-empty { color: #94a3b8; font-style: italic; }
</style>

{{-- Header Banner --}}
<div class="row" style="margin-bottom: 14px;">
    <div class="col-md-7">
        <h3 style="margin-top: 0; font-weight: 800; color: #0f172a;">
            <i class="fa fa-list-alt text-yellow" style="margin-right: 6px;"></i>
            Waiting List Upgrade Hardware
        </h3>
        <p style="color: #64748b; font-size: 13px; margin-bottom: 0;">
            Antrean terpadu upgrade hardware (Processor, Disk/Storage NVR/Server, RAM, Network/Power, &amp; lainnya). Upgrade Processor otomatis selesai saat CPU diperbarui; jenis lain diselesaikan lewat tombol <strong>Selesai</strong>.
        </p>
    </div>
    <div class="col-md-5 text-right" style="padding-top: 6px; display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 6px;">
        <button type="button" id="btnOpenAddDeviceModal" class="btn btn-primary btn-sm" style="font-weight: 700;">
            <i class="fa fa-plus-circle"></i> Tambah Perangkat
        </button>
        <button type="button" id="btnOpenReportModal" class="btn btn-info btn-sm" style="font-weight: 700;">
            <i class="fas fa-print"></i> Generate Report
        </button>
        <a href="{{ route('hardware.analisa.index') }}" class="btn btn-default btn-sm" style="font-weight: 600;">
            <i class="fa fa-calculator text-blue"></i> Analisa Hardware
        </a>
        <a href="{{ route('hardware.upgrade_waiting_list', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn btn-success btn-sm" style="font-weight: 600;">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>
</div>

{{-- KPI Cards --}}
<div class="row">
    <div class="col-md-3 col-sm-6">
        <div class="wl-kpi-box">
            <div class="wl-kpi-icon" style="background: #fef3c7; color: #d97706;"><i class="fa fa-hourglass-half"></i></div>
            <div>
                <div class="wl-kpi-label">WAITING LIST AKTIF</div>
                <div class="wl-kpi-value">{{ number_format($totalWaiting) }} <small style="font-size: 13px; color: #94a3b8;">unit</small></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="wl-kpi-box">
            <div class="wl-kpi-icon" style="background: #fee2e2; color: #dc2626;"><i class="fa fa-exclamation-circle"></i></div>
            <div>
                <div class="wl-kpi-label">PRIORITAS HIGH</div>
                <div class="wl-kpi-value">{{ number_format($highPriority) }} <small style="font-size: 13px; color: #94a3b8;">unit</small></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="wl-kpi-box">
            <div class="wl-kpi-icon" style="background: #dcfce7; color: #16a34a;"><i class="fa fa-calendar"></i></div>
            <div>
                <div class="wl-kpi-label">SELESAI BULAN INI</div>
                <div class="wl-kpi-value">{{ number_format($completedThisMonth) }} <small style="font-size: 13px; color: #94a3b8;">unit</small></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="wl-kpi-box">
            <div class="wl-kpi-icon" style="background: #e0e7ff; color: #4f46e5;"><i class="fa fa-check-circle"></i></div>
            <div>
                <div class="wl-kpi-label">TOTAL RIWAYAT SELESAI</div>
                <div class="wl-kpi-value">{{ number_format($totalCompleted) }} <small style="font-size: 13px; color: #94a3b8;">unit</small></div>
            </div>
        </div>
    </div>
</div>

{{-- Main Card --}}
<div class="wl-card">
    {{-- Tabs --}}
    <div class="wl-nav-tabs" style="justify-content: space-between; align-items: center;">
        <div style="display: flex; flex-wrap: wrap; gap: 6px;">
            <a href="{{ route('hardware.upgrade_waiting_list', ['tab' => 'waiting']) }}" class="wl-tab-item {{ $tab === 'waiting' ? 'active' : '' }}">
                <i class="fa fa-hourglass-half"></i> Waiting List Aktif
                <span class="badge" style="background: {{ $tab === 'waiting' ? '#f59e0b' : '#cbd5e1' }}; color: {{ $tab === 'waiting' ? '#fff' : '#334155' }};">{{ $totalWaiting }}</span>
            </a>
            <a href="{{ route('hardware.upgrade_waiting_list', ['tab' => 'completed']) }}" class="wl-tab-item {{ $tab === 'completed' ? 'active' : '' }}">
                <i class="fa fa-check-circle"></i> Riwayat Selesai
                <span class="badge" style="background: {{ $tab === 'completed' ? '#10b981' : '#cbd5e1' }}; color: {{ $tab === 'completed' ? '#fff' : '#334155' }};">{{ $totalCompleted }}</span>
            </a>
            <a href="{{ route('hardware.upgrade_waiting_list', ['tab' => 'snapshots']) }}" class="wl-tab-item {{ $tab === 'snapshots' ? 'active' : '' }}">
                <i class="fa fa-camera"></i> Snapshot Bulanan
                <span class="badge" style="background: {{ $tab === 'snapshots' ? '#3b82f6' : '#cbd5e1' }}; color: {{ $tab === 'snapshots' ? '#fff' : '#334155' }};">{{ $totalSnapshots ?? 0 }}</span>
            </a>
        </div>
        <form method="POST" action="{{ route('hardware.upgrade_waiting_list.snapshot') }}" style="display: flex; align-items: center; flex-wrap: wrap; gap: 6px; margin: 0;">
            @csrf
            <input type="month" name="month" value="{{ date('Y-m') }}" class="form-control input-sm" style="width: 140px; height: 32px;" title="Pilih bulan snapshot">
            <select name="snapshot_label" class="form-control input-sm" style="width: 165px; height: 32px;" title="Label sesi snapshot">
                <option value="Rencana Awal">Rencana Awal</option>
                <option value="Update Progres" selected>Update Progres</option>
                <option value="Closing Akhir Bulan">Closing Akhir Bulan</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm" style="font-weight: 600;">
                <i class="fa fa-camera"></i> Ambil Snapshot
            </button>
        </form>
    </div>

    @if ($tab === 'snapshots')
        {{-- Snapshot Bulanan Table --}}
        <div style="padding: 12px 20px; background: #eff6ff; border-bottom: 1px solid #bfdbfe; font-size: 12.5px; color: #1e40af;">
            <i class="fa fa-info-circle"></i>
            <strong>Rekap Progress Bulanan (Append-Only / Tidak Menimpa):</strong> Setiap pengambilan snapshot menyimpan rekaman baru lengkap dengan Label Sesi, rincian <em>Carry-Over</em> (sisa bulan lalu) vs <em>Baru</em> (masuk bulan ini), serta Delta progres dibanding snapshot sebelumnya.
        </div>
        <div class="table-responsive">
            <table class="table table-wl">
                <thead>
                    <tr>
                        <th style="width: 40px; text-align: center;">No.</th>
                        <th style="min-width: 175px;">Bulan &amp; Label Sesi</th>
                        <th style="min-width: 165px; text-align: center;">Rencana (Carry-Over / Baru)</th>
                        <th style="width: 140px; text-align: center;">Berhasil Upgrade</th>
                        <th style="width: 140px; text-align: center;">Sisa Waiting</th>
                        <th style="min-width: 175px;">Capaian (%)</th>
                        <th style="min-width: 160px;">Waktu &amp; Oleh</th>
                        <th style="width: 165px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($snapshots as $snap)
                        @php
                            $monthLabel = \Carbon\Carbon::createFromFormat('Y-m', $snap->snapshot_month)->locale('id')->translatedFormat('F Y');
                            $snapDetails = json_decode($snap->details_json ?? '[]', true) ?: [];
                            $rate = (float) $snap->completion_rate;
                            $barColor = $rate >= 75 ? '#10b981' : ($rate >= 40 ? '#f59e0b' : '#3b82f6');
                            $snapLabel = $snap->snapshot_label ?? 'Update Progres';
                            $labelBadgeBg = stripos($snapLabel, 'Closing') !== false ? '#0f172a' : (stripos($snapLabel, 'Rencana') !== false ? '#4f46e5' : '#0284c7');
                        @endphp
                        <tr>
                            <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $loop->iteration }}</td>
                            <td>
                                <div style="font-weight: 800; color: #0f172a;">{{ $monthLabel }} <span style="font-size: 11px; color: #64748b; font-family: monospace;">({{ $snap->snapshot_month }})</span></div>
                                <div style="margin-top: 4px;">
                                    <span class="label" style="background: {{ $labelBadgeBg }}; font-size: 10.5px; padding: 2px 7px;">{{ $snapLabel }}</span>
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <div>
                                    <span class="badge" style="background: #1e293b; font-size: 12px; padding: 4px 10px;">{{ $snap->planned_count }} unit</span>
                                    @if (!is_null($snap->delta_planned) && $snap->delta_planned !== 0)
                                        <span style="font-size: 11px; font-weight: 700; color: {{ $snap->delta_planned > 0 ? '#0284c7' : '#64748b' }};">
                                            ({{ $snap->delta_planned > 0 ? '+' . $snap->delta_planned : $snap->delta_planned }})
                                        </span>
                                    @endif
                                </div>
                                <div style="font-size: 11px; color: #475569; margin-top: 4px;">
                                    <span title="Sisa antrean bulan lalu" style="color: #b45309; font-weight: 600;">CO: {{ $snap->carryover_count ?? 0 }}</span>
                                    &bull;
                                    <span title="Masuk bulan ini" style="color: #2563eb; font-weight: 600;">Baru: {{ $snap->new_added_count ?? 0 }}</span>
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge" style="background: #16a34a; font-size: 12px; padding: 4px 10px;">{{ $snap->completed_count }} selesai</span>
                                @if (!is_null($snap->delta_completed) && $snap->delta_completed !== 0)
                                    <div style="font-size: 11px; font-weight: 700; color: {{ $snap->delta_completed > 0 ? '#16a34a' : '#dc2626' }}; margin-top: 3px;">
                                        {{ $snap->delta_completed > 0 ? '+' . $snap->delta_completed : $snap->delta_completed }} vs sblmnya
                                    </div>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                <span class="badge" style="background: #d97706; font-size: 12px; padding: 4px 10px;">{{ $snap->waiting_count }} antre</span>
                                @if ($snap->high_priority_count > 0)
                                    <div style="font-size: 11px; color: #dc2626; margin-top: 3px; font-weight: 600;">{{ $snap->high_priority_count }} High Priority</div>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <div style="flex: 1; background: #e2e8f0; border-radius: 99px; height: 10px; overflow: hidden;">
                                        <div style="width: {{ min(100, $rate) }}%; background: {{ $barColor }}; height: 100%;"></div>
                                    </div>
                                    <strong style="min-width: 45px; text-align: right; color: #0f172a;">{{ number_format($rate, 1) }}%</strong>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #0f172a;">{{ $snap->captured_at ? \Carbon\Carbon::parse($snap->captured_at)->format('d M Y H:i') : '-' }}</div>
                                <div style="font-size: 11px; color: #64748b;">Oleh: {{ trim($snap->captured_by_name) ?: 'System' }}</div>
                            </td>
                            <td style="text-align: center; white-space: nowrap;">
                                <button type="button" class="btn btn-info btn-xs wl-btn-snap-detail" data-target="snap-detail-{{ $snap->id }}" style="font-weight: 600;">
                                    <i class="fa fa-eye"></i> Rincian ({{ count($snapDetails) }})
                                </button>
                                <form method="POST" action="{{ route('hardware.upgrade_waiting_list.snapshot.delete', $snap->id) }}" style="display: inline;" onsubmit="return confirm('Hapus snapshot {{ $snapLabel }} ({{ $snap->snapshot_month }})?')">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-xs" title="Hapus Snapshot"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <tr id="snap-detail-{{ $snap->id }}" style="display: none; background: #f8fafc;">
                            <td colspan="8" style="padding: 12px 20px !important;">
                                @if (count($snapDetails) > 0)
                                    <div style="font-weight: 700; color: #334155; margin-bottom: 8px;">
                                        Rincian Unit [{{ $snapLabel }}] &mdash; {{ $monthLabel }} ({{ $snap->completed_count }} Berhasil / {{ $snap->planned_count }} Rencana):
                                    </div>
                                    <table class="table table-bordered table-condensed" style="background: #fff; margin-bottom: 0; font-size: 12px;">
                                        <thead>
                                            <tr style="background: #e2e8f0;">
                                                <th>Status</th>
                                                <th>Sumber</th>
                                                <th>Jenis</th>
                                                <th>Tag Aset</th>
                                                <th>Perangkat</th>
                                                <th>Perusahaan &amp; Lokasi</th>
                                                <th>Kondisi Awal</th>
                                                <th>Kondisi Sesudah</th>
                                                <th>Target / Catatan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($snapDetails as $d)
                                                @php
                                                    $dType = $d['upgrade_type'] ?? 'processor';
                                                    $dTypeMeta = $upgradeTypes[$dType] ?? $upgradeTypes['other'];
                                                    $dBefore = $d['spec_before'] ?? $d['cpu_before'] ?? '-';
                                                    $dAfter = $d['spec_after'] ?? $d['cpu_after'] ?? '-';
                                                @endphp
                                                <tr>
                                                    <td>
                                                        @if (($d['result'] ?? '') === 'completed')
                                                            <span class="label label-success">Selesai</span>
                                                        @else
                                                            <span class="label label-warning">Waiting ({{ strtoupper($d['priority'] ?? 'medium') }})</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if (($d['origin'] ?? 'new') === 'carryover')
                                                            <span class="label label-default">Carry-Over</span>
                                                        @else
                                                            <span class="label label-primary">Baru</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="label {{ $dTypeMeta['badge'] }}">{{ $dTypeMeta['short'] }}</span>
                                                    </td>
                                                    <td style="font-family: monospace; font-weight: 700;">{{ $d['asset_tag'] ?? '-' }}</td>
                                                    <td>{{ $d['asset_name'] ?? '-' }}</td>
                                                    <td>{{ ($d['company_name'] ?? '-') . ' - ' . ($d['location_name'] ?? '-') }}</td>
                                                    <td>{{ $dBefore }}</td>
                                                    <td>{{ $dAfter }}</td>
                                                    <td>{{ trim(($d['target_upgrade'] ?? '') . ' ' . ($d['notes'] ?? '')) ?: '-' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @else
                                    <span class="text-muted">Tidak ada detail unit pada snapshot ini.</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 40px 20px !important; color: #94a3b8;">
                                <i class="fa fa-camera fa-3x" style="margin-bottom: 10px;"></i>
                                <div>Belum ada snapshot bulanan tersimpan. Klik <strong>Ambil Snapshot</strong> untuk menyimpan rekap bulan ini.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
    {{-- Filter Bar --}}
    <div class="wl-filter-bar">
        <form method="GET" action="{{ route('hardware.upgrade_waiting_list') }}" class="row" style="margin-bottom: 0;">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="col-md-2 col-sm-6" style="margin-bottom: 8px;">
                <select name="upgrade_type" class="form-control input-sm" onchange="this.form.submit()">
                    <option value="all">-- Semua Jenis --</option>
                    @foreach ($upgradeTypes as $typeKey => $typeMeta)
                        <option value="{{ $typeKey }}" {{ $upgradeType === $typeKey ? 'selected' : '' }}>{{ $typeMeta['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6" style="margin-bottom: 8px;">
                <select name="company_id" class="form-control input-sm" onchange="this.form.submit()">
                    <option value="all">-- Semua Perusahaan --</option>
                    @foreach ($companies as $c)
                        <option value="{{ $c->id }}" {{ $companyId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6" style="margin-bottom: 8px;">
                <select name="location_id" class="form-control input-sm" onchange="this.form.submit()">
                    <option value="all">-- Semua Lokasi --</option>
                    @foreach ($locations as $l)
                        <option value="{{ $l->id }}" {{ $locationId == $l->id ? 'selected' : '' }}>{{ $l->name }}</option>
                    @endforeach
                </select>
            </div>
            @if ($tab === 'waiting')
                <div class="col-md-2 col-sm-6" style="margin-bottom: 8px;">
                    <select name="priority" class="form-control input-sm" onchange="this.form.submit()">
                        <option value="all">-- Semua Prioritas --</option>
                        <option value="high" {{ $priority === 'high' ? 'selected' : '' }}>High</option>
                        <option value="medium" {{ $priority === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="low" {{ $priority === 'low' ? 'selected' : '' }}>Low</option>
                    </select>
                </div>
            @endif
            <div class="col-md-{{ $tab === 'waiting' ? '4' : '6' }} col-sm-6" style="margin-bottom: 8px;">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari tag aset, nama perangkat, spek, user, catatan...">
                    <span class="input-group-btn">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Cari</button>
                        <a href="{{ route('hardware.upgrade_waiting_list', ['tab' => $tab]) }}" class="btn btn-default" title="Reset"><i class="fa fa-refresh"></i></a>
                    </span>
                </div>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table table-wl">
            <thead>
                <tr>
                    <th style="width: 40px; text-align: center;">No.</th>
                    <th style="width: 120px;">Tag Aset</th>
                    <th style="min-width: 165px;">Perangkat &amp; User</th>
                    <th style="min-width: 135px;">Perusahaan &amp; Lokasi</th>
                    <th style="width: 125px;">Jenis Upgrade</th>
                    @if ($tab === 'waiting')
                        <th style="min-width: 160px;">Kondisi Awal</th>
                        <th style="width: 105px;">Prioritas</th>
                        <th style="min-width: 160px;">Target Upgrade</th>
                        <th style="min-width: 210px;">Catatan</th>
                        <th style="width: 230px; text-align: center;">Aksi</th>
                    @else
                        <th style="min-width: 160px;">Kondisi Awal</th>
                        <th style="min-width: 160px;">Kondisi Sesudah</th>
                        <th style="min-width: 130px;">Tgl Selesai</th>
                        <th style="width: 130px; text-align: center;">Maintenance</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    @php
                        $itemType = $item->upgrade_type ?? 'processor';
                        $typeMeta = $upgradeTypes[$itemType] ?? $upgradeTypes['other'];
                        $beforeText = trim((string) ($item->display_before ?? $item->spec_before ?? $item->cpu_before ?? '')) ?: '-';
                        $afterText = trim((string) ($item->display_after ?? $item->spec_after ?? $item->cpu_after ?? '')) ?: ($itemType === 'processor' ? ($item->current_cpu ?: '-') : '-');
                    @endphp
                    <tr data-wl-id="{{ $item->id }}"
                        data-asset-tag="{{ $item->asset_tag }}"
                        data-asset-name="{{ $item->asset_name ?: '-' }}"
                        data-type-label="{{ $typeMeta['label'] }}"
                        data-before="{{ $beforeText }}"
                        data-target="{{ $item->target_upgrade ?? '' }}">
                        <td style="text-align: center; color: #64748b; font-weight: 600;">
                            {{ ($items->currentPage() - 1) * $items->perPage() + $loop->iteration }}
                        </td>
                        <td>
                            <a href="{{ route('hardware.show', $item->asset_id) }}" target="_blank" class="badge-tag">
                                {{ $item->asset_tag }}
                            </a>
                        </td>
                        <td>
                            <div style="font-weight: 700; color: #0f172a;">{{ $item->asset_name ?: '-' }}</div>
                            @if (!empty($item->category_name) || !empty($item->model_name))
                                <div style="font-size: 11px; color: #64748b;">
                                    {{ $item->category_name ?: '' }}{{ (!empty($item->category_name) && !empty($item->model_name)) ? ' • ' : '' }}{{ $item->model_name ?: '' }}
                                </div>
                            @endif
                            <div style="font-size: 11.5px; color: #64748b;">
                                <i class="fa fa-user"></i> {{ trim($item->assigned_user) ?: 'Belum Digunakan' }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 600; color: #334155;">{{ $item->company_name ?: '-' }}</div>
                            <div style="font-size: 11.5px; color: #64748b;">{{ $item->location_name ?: '-' }}</div>
                        </td>
                        <td>
                            <span class="wl-type-badge" style="background: {{ $typeMeta['bg'] }}; color: {{ $typeMeta['color'] }}; border: 1px solid {{ $typeMeta['color'] }}33;">
                                <i class="{{ $typeMeta['icon'] }}"></i> {{ $typeMeta['short'] }}
                            </span>
                        </td>

                        @if ($tab === 'waiting')
                            <td>
                                <div class="wl-view-only">
                                    <span class="label label-warning wl-view-before" style="font-size: 11px; white-space: normal; display: inline-block; text-align: left;">{{ $beforeText }}</span>
                                    @if ($itemType === 'processor' && !empty($item->ram_before))
                                        <div style="font-size: 11px; color: #64748b; margin-top: 3px;">RAM: {{ $item->ram_before }}</div>
                                    @endif
                                </div>
                                <div class="wl-edit-only">
                                    <input type="text" class="form-control wl-inline-input wl-spec-before" value="{{ $beforeText }}" maxlength="255" placeholder="Kondisi awal...">
                                </div>
                            </td>
                            <td>
                                @php
                                    $prioClass = $item->priority === 'high' ? 'wl-prio-high' : ($item->priority === 'low' ? 'wl-prio-low' : 'wl-prio-medium');
                                @endphp
                                <div class="wl-view-only">
                                    <span class="wl-priority-pill {{ $prioClass }} wl-view-priority">{{ ucfirst($item->priority) }}</span>
                                </div>
                                <div class="wl-edit-only">
                                    <select class="form-control wl-inline-input wl-priority">
                                        <option value="high" {{ $item->priority === 'high' ? 'selected' : '' }}>High</option>
                                        <option value="medium" {{ $item->priority === 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="low" {{ $item->priority === 'low' ? 'selected' : '' }}>Low</option>
                                    </select>
                                </div>
                            </td>
                            <td>
                                <div class="wl-view-only wl-info-text wl-view-target">{!! trim((string) $item->target_upgrade) !== '' ? nl2br(e($item->target_upgrade)) : '<span class="wl-info-empty">-</span>' !!}</div>
                                <div class="wl-edit-only">
                                    <textarea rows="1" class="form-control wl-inline-textarea wl-target" placeholder="Misal: Core i5 / HDD 4TB">{{ $item->target_upgrade }}</textarea>
                                </div>
                            </td>
                            <td>
                                <div class="wl-view-only wl-info-text wl-view-notes">{!! trim((string) $item->notes) !== '' ? nl2br(e($item->notes)) : '<span class="wl-info-empty">-</span>' !!}</div>
                                <div class="wl-edit-only">
                                    <textarea rows="1" class="form-control wl-inline-textarea wl-notes" placeholder="Catatan...">{{ $item->notes }}</textarea>
                                </div>
                            </td>
                            <td class="wl-actions-cell" style="text-align: center; white-space: nowrap;">
                                <div class="wl-view-only" style="display: inline-flex; gap: 4px; align-items: center;">
                                    <button type="button" class="btn btn-success btn-xs wl-btn-complete" style="font-weight: 600;" title="Tandai Selesai &amp; Catat Maintenance">
                                        <i class="fa fa-check"></i> Selesai
                                    </button>
                                    <button type="button" class="btn btn-warning btn-xs wl-btn-edit" title="Edit Baris Ini">
                                        <i class="fa fa-pencil"></i>
                                    </button>
                                    <a href="{{ url('hardware/' . $item->asset_id . '/edit') }}" target="_blank" class="btn btn-default btn-xs" title="Edit Spek Aset di Snipe-IT">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger btn-xs wl-btn-remove" title="Keluarkan dari Waiting List">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </div>
                                <div class="wl-edit-only">
                                    <button type="button" class="btn btn-primary btn-xs wl-btn-save" style="font-weight: 700;" title="Simpan Perubahan">
                                        <i class="fa fa-save"></i> Save
                                    </button>
                                    <button type="button" class="btn btn-default btn-xs wl-btn-cancel" title="Batal Edit">
                                        Batal
                                    </button>
                                </div>
                            </td>
                        @else
                            <td>
                                <span class="label label-default" style="font-size: 11px; white-space: normal; display: inline-block; text-align: left;">{{ $beforeText }}</span>
                                @if ($itemType === 'processor' && !empty($item->ram_before) && !empty($item->ram_after))
                                    <div style="font-size: 11px; color: #64748b; margin-top: 3px;">RAM Lama: {{ $item->ram_before }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="label label-success" style="font-size: 11px; white-space: normal; display: inline-block; text-align: left;">{{ $afterText }}</span>
                                @if ($itemType === 'processor' && !empty($item->ram_after))
                                    <div style="font-size: 11px; color: #16a34a; margin-top: 3px;">RAM Baru: {{ $item->ram_after }}</div>
                                @endif
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #0f172a;">
                                    {{ $item->completed_at ? \Carbon\Carbon::parse($item->completed_at)->format('d M Y H:i') : '-' }}
                                </div>
                                <div style="font-size: 11px; color: #64748b;">
                                    Oleh: {{ trim($item->completed_by_name) ?: 'System' }}
                                </div>
                            </td>
                            <td style="text-align: center;">
                                @if (!empty($item->maintenance_id))
                                    <a href="{{ url('hardware/' . $item->asset_id . '#maintenances') }}" target="_blank" class="btn btn-info btn-xs" style="font-weight: 600;">
                                        <i class="fa fa-wrench"></i> #{{ $item->maintenance_id }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $tab === 'waiting' ? 10 : 9 }}" style="text-align: center; padding: 40px 20px !important; color: #94a3b8;">
                            <i class="fa fa-inbox fa-3x" style="margin-bottom: 10px;"></i>
                            <div>Belum ada data pada tab {{ $tab === 'waiting' ? 'Waiting List Aktif' : 'Riwayat Selesai' }}.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($items->hasPages())
        <div style="padding: 12px 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <div style="font-size: 12px; color: #64748b;">
                Menampilkan <strong>{{ $items->firstItem() }}</strong> &ndash; <strong>{{ $items->lastItem() }}</strong> dari <strong>{{ number_format($items->total()) }}</strong> aset
            </div>
            <div>{!! $items->links() !!}</div>
        </div>
    @endif
    @endif
</div>

{{-- Modal: Generate Report Cetak / PDF --}}
<div class="modal fade" id="wlReportModal" tabindex="-1" role="dialog" aria-labelledby="wlReportModalLabel">
    <div class="modal-dialog" role="document">
        <form method="GET" action="{{ route('hardware.upgrade_waiting_list.report') }}" target="_blank" class="modal-content">
            <div class="modal-header" style="background: #0284c7; color: #fff;">
                <button type="button" class="close" data-dismiss="modal" style="color: #fff; opacity: 0.8;">&times;</button>
                <h4 class="modal-title" id="wlReportModalLabel" style="font-weight: 700;">
                    <i class="fas fa-print"></i> Generate Laporan Waiting List Upgrade
                </h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label style="font-weight: 700;">Cakupan Data Laporan</label>
                    <select name="scope" class="form-control">
                        <option value="both" selected>Gabungan (Waiting List Aktif + Realisasi Selesai)</option>
                        <option value="waiting">Hanya Waiting List Aktif</option>
                        <option value="completed">Hanya Realisasi Selesai</option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label style="font-weight: 700;">Jenis Upgrade</label>
                            <select name="upgrade_type" class="form-control">
                                <option value="all">-- Semua Jenis --</option>
                                @foreach ($upgradeTypes as $typeKey => $typeMeta)
                                    <option value="{{ $typeKey }}" {{ $upgradeType === $typeKey ? 'selected' : '' }}>{{ $typeMeta['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label style="font-weight: 700;">Periode Data</label>
                            <select name="period_preset" id="wlReportPeriodPreset" class="form-control">
                                <option value="all" selected>Semua Waktu (Live)</option>
                                <option value="this_month">Bulan Ini ({{ date('M Y') }})</option>
                                <option value="last_month">Bulan Lalu</option>
                                <option value="this_year">Tahun Ini ({{ date('Y') }})</option>
                                <option value="custom">Pilih Tanggal Manual</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row" id="wlReportCustomDateRow" style="display: none;">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label style="font-weight: 700;">Dari Tanggal</label>
                            <input type="date" name="date_from" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label style="font-weight: 700;">Sampai Tanggal</label>
                            <input type="date" name="date_to" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label style="font-weight: 700;">Perusahaan</label>
                            <select name="company_id" class="form-control">
                                <option value="all">-- Semua Perusahaan --</option>
                                @foreach ($companies as $c)
                                    <option value="{{ $c->id }}" {{ $companyId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label style="font-weight: 700;">Lokasi</label>
                            <select name="location_id" class="form-control">
                                <option value="all">-- Semua Lokasi --</option>
                                @foreach ($locations as $l)
                                    <option value="{{ $l->id }}" {{ $locationId == $l->id ? 'selected' : '' }}>{{ $l->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="priority" value="{{ $priority }}">
                <input type="hidden" name="search" value="{{ $search }}">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-info" style="font-weight: 700;">
                    <i class="fas fa-external-link-alt"></i> Buka Pratinjau &amp; Cetak PDF
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Tambah Perangkat ke Waiting List Upgrade --}}
<div class="modal fade" id="wlAddModal" tabindex="-1" role="dialog" aria-labelledby="wlAddModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: #0f172a; color: #fff;">
                <button type="button" class="close" data-dismiss="modal" style="color: #fff; opacity: 0.8;">&times;</button>
                <h4 class="modal-title" id="wlAddModalLabel" style="font-weight: 700;">
                    <i class="fa fa-plus-circle text-yellow"></i> Tambah Perangkat ke Waiting List Upgrade
                </h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label style="font-weight: 700;">1. Cari &amp; Pilih Aset Snipe-IT (NVR, Server, Switch, PC, Laptop, UPS, dll.)</label>
                    <div class="input-group">
                        <input type="text" id="wlAssetSearchInput" class="form-control" placeholder="Ketik Tag Aset, Nama NVR/PC, Serial, Model, Kategori, atau Lokasi...">
                        <span class="input-group-btn">
                            <button type="button" id="wlBtnDoSearchAsset" class="btn btn-primary"><i class="fa fa-search"></i> Cari</button>
                        </span>
                    </div>
                    <div id="wlAssetSearchResults" class="wl-asset-picker-list" style="display: none;"></div>
                </div>

                <div id="wlSelectedAssetBox" class="wl-selected-box" style="display: none;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px;">
                        <div>
                            <span id="wlSelTag" class="badge-tag"></span>
                            <strong id="wlSelName" style="margin-left: 6px; font-size: 13.5px;"></strong>
                            <div id="wlSelMeta" style="font-size: 12px; color: #64748b; margin-top: 4px;"></div>
                        </div>
                        <button type="button" id="wlBtnClearSelected" class="btn btn-default btn-xs">Ganti Aset</button>
                    </div>
                    <div id="wlSelDuplicateWarn" class="text-danger" style="font-size: 12px; font-weight: 700; margin-top: 6px; display: none;"></div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label style="font-weight: 700;">2. Jenis Upgrade <span class="text-danger">*</span></label>
                            <select id="wlAddUpgradeType" class="form-control">
                                @foreach ($upgradeTypes as $typeKey => $typeMeta)
                                    <option value="{{ $typeKey }}">{{ $typeMeta['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label style="font-weight: 700;">3. Prioritas</label>
                            <select id="wlAddPriority" class="form-control">
                                <option value="high">High (Mendesak)</option>
                                <option value="medium" selected>Medium (Normal)</option>
                                <option value="low">Low (Terjadwal)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label style="font-weight: 700;">4. Kondisi / Spek Saat Ini <small class="text-muted">(otomatis terisi jika ada di custom field, dapat diedit)</small></label>
                    <input type="text" id="wlAddSpecBefore" class="form-control" maxlength="255" placeholder="Contoh NVR: 1x HDD 2TB (Penuh / Health Warning)">
                </div>

                <div class="form-group">
                    <label style="font-weight: 700;">5. Target Upgrade</label>
                    <input type="text" id="wlAddTargetUpgrade" class="form-control" maxlength="255" placeholder="Contoh: Tambah HDD 4TB SkyHawk / Upgrade ke Core i5 + SSD">
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-weight: 700;">6. Catatan / Alasan Upgrade</label>
                    <textarea id="wlAddNotes" class="form-control" rows="2" placeholder="Contoh: Rekaman NVR saat ini hanya bertahan 5 hari..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <button type="button" id="wlBtnSubmitAddDevice" class="btn btn-primary" style="font-weight: 700;" disabled>
                    <i class="fa fa-plus-circle"></i> Masukkan ke Waiting List
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Selesaikan Item Waiting List --}}
<div class="modal fade" id="wlCompleteModal" tabindex="-1" role="dialog" aria-labelledby="wlCompleteModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: #065f46; color: #fff;">
                <button type="button" class="close" data-dismiss="modal" style="color: #fff; opacity: 0.8;">&times;</button>
                <h4 class="modal-title" id="wlCompleteModalLabel" style="font-weight: 700;">
                    <i class="fa fa-check-circle"></i> Selesaikan Upgrade Hardware
                </h4>
            </div>
            <div class="modal-body">
                <input type="hidden" id="wlCompleteId" value="">
                <div class="wl-selected-box">
                    <div>
                        <span id="wlCompTag" class="badge-tag"></span>
                        <strong id="wlCompName" style="margin-left: 6px;"></strong>
                    </div>
                    <div style="font-size: 12px; color: #64748b; margin-top: 6px;">
                        <strong>Jenis:</strong> <span id="wlCompType"></span> &bull;
                        <strong>Kondisi Awal:</strong> <span id="wlCompBefore"></span>
                    </div>
                    <div id="wlCompTargetWrap" style="font-size: 12px; color: #64748b; margin-top: 2px;">
                        <strong>Target Rencana:</strong> <span id="wlCompTarget"></span>
                    </div>
                </div>

                <div class="form-group">
                    <label style="font-weight: 700;">Spek / Kondisi Sesudah Upgrade <span class="text-danger">*</span></label>
                    <input type="text" id="wlCompleteSpecAfter" class="form-control" maxlength="255" placeholder="Contoh: 2x HDD 4TB Surveillance (Total 8TB)">
                </div>

                <div class="form-group">
                    <label style="font-weight: 700;">Catatan Penyelesaian <small class="text-muted">(opsional)</small></label>
                    <textarea id="wlCompleteNotes" class="form-control" rows="2" placeholder="Contoh: HDD terpasang di Bay 2, rekaman normal..."></textarea>
                </div>

                <div class="checkbox" style="margin-bottom: 0;">
                    <label style="font-weight: 600;">
                        <input type="checkbox" id="wlCompleteCreateMaint" checked>
                        Catat otomatis ke Maintenance Report Snipe-IT (Tipe: Upgrade, Supplier: INTERN - PT BESTARI MULIA)
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <button type="button" id="wlBtnSubmitComplete" class="btn btn-success" style="font-weight: 700;">
                    <i class="fa fa-check"></i> Konfirmasi Selesai
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.wl-btn-snap-detail').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-target');
            var el = document.getElementById(targetId);
            if (!el) return;
            el.style.display = (el.style.display === 'none' || el.style.display === '') ? 'table-row' : 'none';
        });
    });
    function autoResizeTextarea(el) {
        if (!el) return;
        el.style.height = 'auto';
        el.style.height = Math.max(30, el.scrollHeight) + 'px';
    }

    document.querySelectorAll('.wl-inline-textarea').forEach(function (ta) {
        ta.addEventListener('input', function () {
            autoResizeTextarea(ta);
        });
    });

    function enterEditMode(row) {
        row._origValues = {
            spec_before: row.querySelector('.wl-spec-before').value,
            priority: row.querySelector('.wl-priority').value,
            target_upgrade: row.querySelector('.wl-target').value,
            notes: row.querySelector('.wl-notes').value
        };
        row.classList.add('is-editing');
        row.querySelectorAll('.wl-inline-textarea').forEach(autoResizeTextarea);
        var targetInput = row.querySelector('.wl-target');
        if (targetInput) targetInput.focus();
    }

    function cancelEditMode(row) {
        if (row._origValues) {
            row.querySelector('.wl-spec-before').value = row._origValues.spec_before;
            row.querySelector('.wl-priority').value = row._origValues.priority;
            row.querySelector('.wl-target').value = row._origValues.target_upgrade;
            row.querySelector('.wl-notes').value = row._origValues.notes;
        }
        row.classList.remove('is-editing');
    }

    document.querySelectorAll('.wl-btn-edit').forEach(function (btn) {
        btn.addEventListener('click', function () {
            enterEditMode(btn.closest('tr'));
        });
    });

    document.querySelectorAll('.wl-btn-cancel').forEach(function (btn) {
        btn.addEventListener('click', function () {
            cancelEditMode(btn.closest('tr'));
        });
    });

    document.querySelectorAll('.wl-btn-save').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var row = btn.closest('tr');
            var id = row.getAttribute('data-wl-id');
            var payload = {
                spec_before: row.querySelector('.wl-spec-before').value,
                priority: row.querySelector('.wl-priority').value,
                target_upgrade: row.querySelector('.wl-target').value,
                notes: row.querySelector('.wl-notes').value
            };
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
            fetch('{{ url('analisa/upgrade-waiting-list') }}/' + id + '/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-save"></i> Save';
                if (!res || !res.success) {
                    alert((res && res.message) ? res.message : 'Gagal menyimpan.');
                    return;
                }
                var cleanBefore = payload.spec_before.trim() || '-';
                var cleanTarget = payload.target_upgrade.trim();
                var cleanNotes = payload.notes.trim();

                row.querySelector('.wl-view-before').textContent = cleanBefore;
                row.setAttribute('data-before', cleanBefore);
                row.setAttribute('data-target', cleanTarget);

                var prioEl = row.querySelector('.wl-view-priority');
                prioEl.textContent = payload.priority.charAt(0).toUpperCase() + payload.priority.slice(1);
                prioEl.className = 'wl-priority-pill wl-view-priority ' +
                    (payload.priority === 'high' ? 'wl-prio-high' : (payload.priority === 'low' ? 'wl-prio-low' : 'wl-prio-medium'));

                var targetEl = row.querySelector('.wl-view-target');
                targetEl.innerHTML = cleanTarget ? escapeHtml(cleanTarget).replace(/\n/g, '<br>') : '<span class="wl-info-empty">-</span>';

                var notesEl = row.querySelector('.wl-view-notes');
                notesEl.innerHTML = cleanNotes ? escapeHtml(cleanNotes).replace(/\n/g, '<br>') : '<span class="wl-info-empty">-</span>';

                row.classList.remove('is-editing');
            })
            .catch(function () {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-save"></i> Save';
                alert('Kesalahan jaringan.');
            });
        });
    });

    document.querySelectorAll('.wl-btn-remove').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!confirm('Keluarkan aset ini dari Waiting List Upgrade?')) return;
            var row = btn.closest('tr');
            var id = row.getAttribute('data-wl-id');
            fetch('{{ url('analisa/upgrade-waiting-list') }}/' + id + '/remove', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res && res.success) {
                    window.location.reload();
                } else {
                    alert((res && res.message) ? res.message : 'Gagal mengeluarkan aset.');
                }
            });
        });
    });

    // === Modal Generate Report ===
    var btnOpenReport = document.getElementById('btnOpenReportModal');
    if (btnOpenReport) {
        btnOpenReport.addEventListener('click', function () {
            $('#wlReportModal').modal('show');
        });
    }
    var periodPresetEl = document.getElementById('wlReportPeriodPreset');
    var customDateRowEl = document.getElementById('wlReportCustomDateRow');
    if (periodPresetEl && customDateRowEl) {
        periodPresetEl.addEventListener('change', function () {
            customDateRowEl.style.display = (periodPresetEl.value === 'custom') ? 'block' : 'none';
        });
    }

    // === Modal Tambah Perangkat ===
    var selectedAsset = null;
    var specBeforeManual = false;
    var searchTimer = null;
    var searchInput = document.getElementById('wlAssetSearchInput');
    var searchResults = document.getElementById('wlAssetSearchResults');
    var selectedBox = document.getElementById('wlSelectedAssetBox');
    var typeSelect = document.getElementById('wlAddUpgradeType');
    var specBeforeInput = document.getElementById('wlAddSpecBefore');
    var submitAddBtn = document.getElementById('wlBtnSubmitAddDevice');
    var dupWarnEl = document.getElementById('wlSelDuplicateWarn');

    var specPlaceholders = {
        processor: 'Contoh: Intel Pentium G3250 @ 3.20GHz',
        disk: 'Contoh NVR/PC: 1x HDD 2TB (Penuh / Health Warning)',
        ram: 'Contoh: DDR4 4GB Single Channel',
        network: 'Contoh: Switch 100Mbps / UPS 600VA Baterai Drop',
        other: 'Contoh: PSU 350W / Fan Pendingin Berisik'
    };

    function refreshSelectedAssetState() {
        var t = typeSelect.value;
        specBeforeInput.placeholder = specPlaceholders[t] || '';
        if (!selectedAsset) {
            submitAddBtn.disabled = true;
            dupWarnEl.style.display = 'none';
            return;
        }
        if (!specBeforeManual) {
            specBeforeInput.value = (selectedAsset.specs && selectedAsset.specs[t]) ? selectedAsset.specs[t] : '';
        }
        var already = (selectedAsset.active_waiting_types || []).indexOf(t) !== -1;
        if (already) {
            dupWarnEl.textContent = 'Perangkat ini sudah ada di Waiting List Aktif untuk jenis "' + typeSelect.options[typeSelect.selectedIndex].text + '". Pilih jenis upgrade lain.';
            dupWarnEl.style.display = 'block';
            submitAddBtn.disabled = true;
        } else {
            dupWarnEl.style.display = 'none';
            submitAddBtn.disabled = false;
        }
    }

    function selectAssetForModal(asset) {
        selectedAsset = asset;
        specBeforeManual = false;
        document.getElementById('wlSelTag').textContent = asset.asset_tag;
        document.getElementById('wlSelName').textContent = asset.asset_name;
        document.getElementById('wlSelMeta').textContent =
            (asset.category_name || '-') + ' • ' + (asset.model_name || '-') +
            ' | ' + (asset.company_name || '-') + ' - ' + (asset.location_name || '-') +
            ' | User: ' + (asset.assigned_user || '-');
        selectedBox.style.display = 'block';
        searchResults.style.display = 'none';
        refreshSelectedAssetState();
    }

    function runAssetSearch(q) {
        searchResults.style.display = 'block';
        searchResults.innerHTML = '<div style="padding: 10px 12px; color: #64748b; font-size: 12px;"><i class="fa fa-spinner fa-spin"></i> Mencari aset di BMSnipe-IT...</div>';
        fetch('{{ route('hardware.upgrade_waiting_list.search_assets') }}?q=' + encodeURIComponent(q || ''), {
            headers: { 'Accept': 'application/json' }
        })
        .then(function (r) { return r.json(); })
        .then(function (res) {
            var list = (res && res.assets) ? res.assets : [];
            if (list.length === 0) {
                searchResults.innerHTML = '<div style="padding: 12px; color: #94a3b8; font-size: 12px; text-align: center;">Tidak ada aset aktif yang cocok.</div>';
                return;
            }
            searchResults.innerHTML = '';
            list.forEach(function (a) {
                var row = document.createElement('div');
                row.className = 'wl-asset-picker-item';
                var activeBadges = (a.active_waiting_types && a.active_waiting_types.length > 0)
                    ? '<span class="label label-warning">Antre: ' + a.active_waiting_types.join(', ') + '</span>'
                    : '';
                row.innerHTML =
                    '<div>' +
                        '<div><span class="badge-tag">' + escapeHtml(a.asset_tag) + '</span> <strong style="margin-left: 6px;">' + escapeHtml(a.asset_name) + '</strong></div>' +
                        '<div style="font-size: 11px; color: #64748b; margin-top: 2px;">' +
                            escapeHtml(a.category_name + ' • ' + a.model_name + ' | ' + a.company_name + ' - ' + a.location_name) +
                        '</div>' +
                    '</div>' +
                    '<div style="text-align: right; flex-shrink: 0;">' + activeBadges + '</div>';
                row.addEventListener('click', function () {
                    selectAssetForModal(a);
                });
                searchResults.appendChild(row);
            });
        })
        .catch(function () {
            searchResults.innerHTML = '<div style="padding: 12px; color: #dc2626; font-size: 12px;">Gagal memuat daftar aset.</div>';
        });
    }

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    document.getElementById('btnOpenAddDeviceModal').addEventListener('click', function () {
        selectedAsset = null;
        specBeforeManual = false;
        searchInput.value = '';
        specBeforeInput.value = '';
        document.getElementById('wlAddTargetUpgrade').value = '';
        document.getElementById('wlAddNotes').value = '';
        document.getElementById('wlAddPriority').value = 'medium';
        selectedBox.style.display = 'none';
        submitAddBtn.disabled = true;
        $('#wlAddModal').modal('show');
        runAssetSearch('');
        setTimeout(function () { searchInput.focus(); }, 300);
    });

    document.getElementById('wlBtnClearSelected').addEventListener('click', function () {
        selectedAsset = null;
        specBeforeManual = false;
        specBeforeInput.value = '';
        selectedBox.style.display = 'none';
        refreshSelectedAssetState();
        runAssetSearch(searchInput.value);
    });

    document.getElementById('wlBtnDoSearchAsset').addEventListener('click', function () {
        runAssetSearch(searchInput.value);
    });

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            runAssetSearch(searchInput.value);
        }, 280);
    });

    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(searchTimer);
            runAssetSearch(searchInput.value);
        }
    });

    typeSelect.addEventListener('change', function () {
        specBeforeManual = false;
        refreshSelectedAssetState();
    });

    specBeforeInput.addEventListener('input', function () {
        specBeforeManual = true;
    });

    submitAddBtn.addEventListener('click', function () {
        if (!selectedAsset) return;
        submitAddBtn.disabled = true;
        submitAddBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';
        fetch('{{ route('hardware.upgrade_waiting_list.add') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                asset_ids: [selectedAsset.id],
                upgrade_type: typeSelect.value,
                spec_before: specBeforeInput.value,
                priority: document.getElementById('wlAddPriority').value,
                target_upgrade: document.getElementById('wlAddTargetUpgrade').value,
                notes: document.getElementById('wlAddNotes').value
            })
        })
        .then(function (r) { return r.json(); })
        .then(function (res) {
            if (res && res.success) {
                window.location.href = '{{ route('hardware.upgrade_waiting_list', ['tab' => 'waiting']) }}';
            } else {
                submitAddBtn.disabled = false;
                submitAddBtn.innerHTML = '<i class="fa fa-plus-circle"></i> Masukkan ke Waiting List';
                alert((res && res.message) ? res.message : 'Gagal menambahkan perangkat.');
            }
        })
        .catch(function () {
            submitAddBtn.disabled = false;
            submitAddBtn.innerHTML = '<i class="fa fa-plus-circle"></i> Masukkan ke Waiting List';
            alert('Kesalahan jaringan.');
        });
    });

    // === Modal Selesaikan Item ===
    document.querySelectorAll('.wl-btn-complete').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var row = btn.closest('tr');
            document.getElementById('wlCompleteId').value = row.getAttribute('data-wl-id');
            document.getElementById('wlCompTag').textContent = row.getAttribute('data-asset-tag');
            document.getElementById('wlCompName').textContent = row.getAttribute('data-asset-name');
            document.getElementById('wlCompType').textContent = row.getAttribute('data-type-label');
            document.getElementById('wlCompBefore').textContent = row.getAttribute('data-before');
            var targetVal = row.getAttribute('data-target') || '';
            document.getElementById('wlCompTarget').textContent = targetVal || '-';
            document.getElementById('wlCompleteSpecAfter').value = targetVal;
            document.getElementById('wlCompleteNotes').value = '';
            document.getElementById('wlCompleteCreateMaint').checked = true;
            $('#wlCompleteModal').modal('show');
        });
    });

    var submitCompleteBtn = document.getElementById('wlBtnSubmitComplete');
    submitCompleteBtn.addEventListener('click', function () {
        var id = document.getElementById('wlCompleteId').value;
        var specAfter = document.getElementById('wlCompleteSpecAfter').value.trim();
        if (!specAfter) {
            alert('Spek / Kondisi Sesudah Upgrade wajib diisi.');
            document.getElementById('wlCompleteSpecAfter').focus();
            return;
        }
        submitCompleteBtn.disabled = true;
        submitCompleteBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memproses...';
        fetch('{{ url('analisa/upgrade-waiting-list') }}/' + id + '/complete', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                spec_after: specAfter,
                completion_notes: document.getElementById('wlCompleteNotes').value,
                create_maintenance: document.getElementById('wlCompleteCreateMaint').checked
            })
        })
        .then(function (r) { return r.json(); })
        .then(function (res) {
            if (res && res.success) {
                window.location.reload();
            } else {
                submitCompleteBtn.disabled = false;
                submitCompleteBtn.innerHTML = '<i class="fa fa-check"></i> Konfirmasi Selesai';
                alert((res && res.message) ? res.message : 'Gagal menyelesaikan item.');
            }
        })
        .catch(function () {
            submitCompleteBtn.disabled = false;
            submitCompleteBtn.innerHTML = '<i class="fa fa-check"></i> Konfirmasi Selesai';
            alert('Kesalahan jaringan.');
        });
    });
});
</script>
@stop
