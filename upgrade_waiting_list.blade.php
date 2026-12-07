@extends('layouts/default')

{{-- Page title --}}
@section('title')
Waiting List Upgrade Processor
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
</style>

{{-- Header Banner --}}
<div class="row" style="margin-bottom: 14px;">
    <div class="col-md-8">
        <h3 style="margin-top: 0; font-weight: 800; color: #0f172a;">
            <i class="fa fa-list-alt text-yellow" style="margin-right: 6px;"></i>
            Waiting List Upgrade Processor
        </h3>
        <p style="color: #64748b; font-size: 13px; margin-bottom: 0;">
            Antrean aset PC/Laptop yang dijadwalkan upgrade CPU. Saat spesifikasi processor diperbarui (non-Pentium/Celeron/Atom), aset otomatis keluar ke Riwayat Selesai &amp; tercatat di Maintenance Report.
        </p>
    </div>
    <div class="col-md-4 text-right" style="padding-top: 6px;">
        <a href="{{ route('hardware.analisa.index') }}" class="btn btn-default btn-sm" style="font-weight: 600;">
            <i class="fa fa-plus-circle text-blue"></i> Pilih Aset di Analisa Hardware
        </a>
        <a href="{{ route('hardware.upgrade_waiting_list', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn btn-success btn-sm" style="font-weight: 600;">
            <i class="fa fa-file-excel-o"></i> Export Excel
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
                                                <th>Tag Aset</th>
                                                <th>Perangkat</th>
                                                <th>Perusahaan &amp; Lokasi</th>
                                                <th>CPU Sebelum</th>
                                                <th>CPU Sesudah</th>
                                                <th>Target / Catatan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($snapDetails as $d)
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
                                                    <td style="font-family: monospace; font-weight: 700;">{{ $d['asset_tag'] ?? '-' }}</td>
                                                    <td>{{ $d['asset_name'] ?? '-' }}</td>
                                                    <td>{{ ($d['company_name'] ?? '-') . ' - ' . ($d['location_name'] ?? '-') }}</td>
                                                    <td>{{ $d['cpu_before'] ?? '-' }}</td>
                                                    <td>{{ $d['cpu_after'] ?? '-' }}</td>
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
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;">
                <select name="company_id" class="form-control input-sm" onchange="this.form.submit()">
                    <option value="all">-- Semua Perusahaan --</option>
                    @foreach ($companies as $c)
                        <option value="{{ $c->id }}" {{ $companyId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-sm-6" style="margin-bottom: 8px;">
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
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari tag aset, nama PC, CPU, user, catatan...">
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
                    <th style="min-width: 150px;">Perangkat &amp; User</th>
                    <th style="min-width: 140px;">Perusahaan &amp; Lokasi</th>
                    @if ($tab === 'waiting')
                        <th style="min-width: 165px;">CPU Saat Masuk</th>
                        <th style="width: 110px;">Prioritas</th>
                        <th style="min-width: 160px;">Target Upgrade</th>
                        <th style="min-width: 220px;">Catatan</th>
                        <th style="width: 195px; text-align: center;">Aksi</th>
                    @else
                        <th style="min-width: 165px;">CPU Lama</th>
                        <th style="min-width: 165px;">CPU Baru</th>
                        <th style="min-width: 130px;">Tgl Selesai</th>
                        <th style="width: 140px; text-align: center;">Maintenance</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr data-wl-id="{{ $item->id }}">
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
                            <div style="font-size: 11.5px; color: #64748b;">
                                <i class="fa fa-user"></i> {{ trim($item->assigned_user) ?: 'Belum Digunakan' }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 600; color: #334155;">{{ $item->company_name ?: '-' }}</div>
                            <div style="font-size: 11.5px; color: #64748b;">{{ $item->location_name ?: '-' }}</div>
                        </td>

                        @if ($tab === 'waiting')
                            <td>
                                <span class="label label-warning" style="font-size: 11px;">{{ $item->cpu_before }}</span>
                                @if (!empty($item->ram_before))
                                    <div style="font-size: 11px; color: #64748b; margin-top: 3px;">RAM: {{ $item->ram_before }}</div>
                                @endif
                            </td>
                            <td>
                                <select class="form-control wl-inline-input wl-priority">
                                    <option value="high" {{ $item->priority === 'high' ? 'selected' : '' }}>High</option>
                                    <option value="medium" {{ $item->priority === 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="low" {{ $item->priority === 'low' ? 'selected' : '' }}>Low</option>
                                </select>
                            </td>
                            <td>
                                <textarea rows="1" class="form-control wl-inline-textarea wl-target" placeholder="Misal: Core i5 + SSD">{{ $item->target_upgrade }}</textarea>
                            </td>
                            <td>
                                <textarea rows="1" class="form-control wl-inline-textarea wl-notes" placeholder="Catatan...">{{ $item->notes }}</textarea>
                            </td>
                            <td style="text-align: center; white-space: nowrap;">
                                <button type="button" class="btn btn-primary btn-xs wl-btn-save" title="Simpan Prioritas/Target/Catatan">
                                    <i class="fa fa-save"></i>
                                </button>
                                <a href="{{ url('hardware/' . $item->asset_id . '/edit') }}" target="_blank" class="btn btn-warning btn-xs" style="font-weight: 600;" title="Edit Spek CPU Aset">
                                    <i class="fa fa-pencil"></i> Edit Spek
                                </a>
                                <button type="button" class="btn btn-danger btn-xs wl-btn-remove" title="Keluarkan dari Waiting List">
                                    <i class="fa fa-times"></i>
                                </button>
                            </td>
                        @else
                            <td>
                                <span class="label label-default" style="font-size: 11px;">{{ $item->cpu_before }}</span>
                                @if (!empty($item->ram_before) && !empty($item->ram_after))
                                    <div style="font-size: 11px; color: #64748b; margin-top: 3px;">RAM Lama: {{ $item->ram_before }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="label label-success" style="font-size: 11px;">{{ $item->cpu_after ?: $item->current_cpu }}</span>
                                @if (!empty($item->ram_after))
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
                        <td colspan="{{ $tab === 'waiting' ? 9 : 8 }}" style="text-align: center; padding: 40px 20px !important; color: #94a3b8;">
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
        autoResizeTextarea(ta);
        ta.addEventListener('input', function () {
            autoResizeTextarea(ta);
        });
    });

    document.querySelectorAll('.wl-btn-save').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var row = btn.closest('tr');
            var id = row.getAttribute('data-wl-id');
            var payload = {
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
                btn.innerHTML = '<i class="fa fa-check"></i>';
                setTimeout(function () { btn.innerHTML = '<i class="fa fa-save"></i>'; }, 1200);
                if (!res || !res.success) alert((res && res.message) ? res.message : 'Gagal menyimpan.');
            })
            .catch(function () {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-save"></i>';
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
});
</script>
@stop
