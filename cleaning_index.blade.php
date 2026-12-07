@extends('layouts/default')

@section('title')
Maintenance Cleaning Box Panel & Rack Jaringan
@parent
@stop

@section('header_right')
<div class="btn-group pull-right">
    <a href="{{ route('custom.cleaning.print', ['periode' => $periode]) }}" target="_blank" class="btn btn-primary btn-sm" style="margin-right: 6px; border-radius: 4px; font-weight: 600;">
        <i class="fa fa-print"></i> Cetak Form Checklist
    </a>
    <form action="{{ route('custom.cleaning.generate') }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Generate / perbarui jadwal untuk periode {{ $periode }}?');">
        {{ csrf_field() }}
        <input type="hidden" name="periode" value="{{ $periode }}">
        <button type="submit" class="btn btn-default btn-sm" style="border-radius: 4px; font-weight: 600;">
            <i class="fa fa-refresh text-blue"></i> Sinkron Jadwal Aset
        </button>
    </form>
</div>
@stop

@section('content')
<style>
    /* KPI Cards - High Contrast & Crystal Clear Visibility */
    .kpi-card {
        border-radius: 10px;
        padding: 18px 22px;
        color: #ffffff !important;
        margin-bottom: 20px;
        box-shadow: 0 4px 14px rgba(0,0,0,0.12);
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.18);
    }
    .kpi-card .inner,
    .kpi-card .inner * {
        color: #ffffff !important;
    }
    .kpi-card .inner h3,
    .kpi-card h3 {
        font-size: 36px !important;
        font-weight: 900 !important;
        margin: 0 0 4px 0 !important;
        white-space: nowrap !important;
        padding: 0 !important;
        color: #ffffff !important;
        text-shadow: 0 2px 4px rgba(0,0,0,0.35) !important;
        line-height: 1.1 !important;
        letter-spacing: -0.5px !important;
    }
    .kpi-card .inner p,
    .kpi-card p {
        font-size: 12px !important;
        margin: 0 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.8px !important;
        font-weight: 800 !important;
        color: #ffffff !important;
        opacity: 0.98 !important;
        text-shadow: 0 1px 3px rgba(0,0,0,0.35) !important;
    }
    .kpi-card .icon {
        position: absolute;
        top: 14px;
        right: 18px;
        font-size: 54px;
        color: rgba(255, 255, 255, 0.3) !important;
        pointer-events: none;
    }

    /* Badges */
    .badge-asset-tag {
        background-color: #eff6ff;
        color: #1d4ed8 !important;
        border: 1px solid #bfdbfe;
        font-family: monospace;
        font-weight: 800;
        font-size: 11.5px;
        padding: 3px 8px;
        border-radius: 5px;
        white-space: nowrap;
        text-decoration: none !important;
        display: inline-block;
        transition: all 0.15s ease;
    }
    .badge-asset-tag:hover {
        background-color: #dbeafe;
        color: #1e40af !important;
        border-color: #93c5fd;
    }
    .badge-status-pending {
        background-color: #fef3c7;
        color: #92400e !important;
        border: 1px solid #fcd34d;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 800;
        display: inline-block;
        letter-spacing: 0.3px;
    }
    .badge-status-completed {
        background-color: #dcfce7;
        color: #166534 !important;
        border: 1px solid #86efac;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 800;
        display: inline-block;
        letter-spacing: 0.3px;
    }
    .thumb-compare {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border-radius: 6px;
        border: 1.5px solid #e2e8f0;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .thumb-compare:hover {
        transform: scale(1.18);
        border-color: #10b981;
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    .checklist-tag {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 600;
        margin: 1px;
    }
    .checklist-tag.ok {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }
    .checklist-tag.no {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .filter-bar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 14px 18px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }

    /* ========================================================
       MODAL POLISHING & REFINED CHECKLIST CARDS
       ======================================================== */
    .modal-dialog-refined {
        max-width: 820px;
        margin: 30px auto;
    }
    .modal-content-refined {
        border-radius: 12px;
        overflow: hidden;
        border: none;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }
    .modal-header-refined {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        color: #ffffff;
        padding: 16px 24px;
        border-bottom: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .modal-header-refined .modal-title {
        font-size: 17px;
        font-weight: 800;
        letter-spacing: -0.2px;
        color: #ffffff;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .modal-header-refined .close {
        color: #ffffff;
        opacity: 0.85;
        font-size: 26px;
        font-weight: 300;
        line-height: 1;
        margin: 0;
        padding: 0;
        transition: opacity 0.15s ease;
    }
    .modal-header-refined .close:hover {
        opacity: 1;
    }

    /* Asset Info Hero Box */
    .asset-hero-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #10b981;
        border-radius: 8px;
        padding: 14px 18px;
        margin-bottom: 20px;
    }
    .badge-tag-pill {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        font-family: monospace;
        font-weight: 700;
        font-size: 12px;
        padding: 3px 8px;
        border-radius: 4px;
    }
    .badge-period-pill {
        background: #f1f5f9;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 4px;
        border: 1px solid #cbd5e1;
    }

    /* Refined Input Form Styling */
    .form-group-refined label {
        font-size: 12.5px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
        display: block;
    }
    .form-control-refined {
        height: 38px;
        border-radius: 6px;
        border: 1.5px solid #cbd5e1;
        font-size: 13px;
        padding: 6px 12px;
        box-shadow: none;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .form-control-refined:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
        outline: none;
    }

    /* Checklist Tiles (Anti-Overlap Interactive Grid) */
    .checklist-section-title {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin: 18px 0 10px 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .checklist-section-title span {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
    }
    .checklist-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-bottom: 18px;
    }
    @media (max-width: 768px) {
        .checklist-grid {
            grid-template-columns: 1fr;
        }
    }
    .check-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
        cursor: pointer;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        transition: all 0.2s ease;
        user-select: none;
    }
    .check-card:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }
    .check-card.checked {
        background: #f0fdf4;
        border-color: #86efac;
    }
    .check-indicator {
        width: 20px;
        height: 20px;
        min-width: 20px;
        border-radius: 5px;
        border: 2px solid #cbd5e1;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 1px;
        color: transparent;
        font-size: 12px;
        transition: all 0.2s ease;
    }
    .check-card.checked .check-indicator {
        background: #10b981;
        border-color: #10b981;
        color: #ffffff;
    }
    .check-content {
        flex: 1;
    }
    .check-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 2px;
        line-height: 1.25;
    }
    .check-desc {
        font-size: 11px;
        color: #64748b;
        line-height: 1.3;
    }

    /* Refined Upload Cards */
    .upload-card-refined {
        border: 2px dashed #cbd5e1;
        border-radius: 8px;
        padding: 14px;
        text-align: center;
        background: #f8fafc;
        position: relative;
        cursor: pointer;
        transition: all 0.2s ease;
        min-height: 125px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    .upload-card-refined:hover {
        background: #f0fdf4;
        border-color: #10b981;
    }
    .upload-card-refined.before-card:hover {
        background: #fffdf5;
        border-color: #f59e0b;
    }
    .upload-card-refined input[type="file"] {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 5;
    }
    .upload-badge-icon {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        margin-bottom: 6px;
    }
    .upload-badge-icon.before {
        background: #fef3c7;
        color: #d97706;
    }
    .upload-badge-icon.after {
        background: #dcfce7;
        color: #16a34a;
    }
    .upload-card-title {
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
    }
    .upload-card-subtitle {
        font-size: 10.5px;
        color: #64748b;
        margin-top: 2px;
    }
    .preview-box {
        margin-top: 8px;
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        padding: 6px 10px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
    }
    .preview-box img {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid #cbd5e1;
    }
    .preview-info {
        flex: 1;
        text-align: left;
        font-size: 11px;
    }
    .preview-info .filename {
        font-weight: 700;
        color: #1e293b;
        word-break: break-all;
    }
    .preview-info .filesize {
        color: #64748b;
        font-size: 10px;
    }
    /* Dark Mode Support (Snipe-IT html[data-theme="dark"]) */
    html[data-theme="dark"] .filter-bar,
    html[data-theme="dark"] .box {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    html[data-theme="dark"] .filter-bar .form-control,
    html[data-theme="dark"] .form-control-refined,
    html[data-theme="dark"] #modal-realisasi .form-control {
        background-color: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #475569 !important;
    }
    html[data-theme="dark"] .filter-bar .btn-default,
    html[data-theme="dark"] .box .btn-default,
    html[data-theme="dark"] #modal-realisasi .btn-default {
        background-color: #1e293b !important;
        color: #e2e8f0 !important;
        border-color: #475569 !important;
    }
    html[data-theme="dark"] .box-header {
        border-bottom-color: #334155 !important;
        color: #f1f5f9 !important;
    }
    html[data-theme="dark"] .table thead th {
        background-color: #0f172a !important;
        color: #cbd5e1 !important;
        border-color: #334155 !important;
    }
    html[data-theme="dark"] .table tbody td {
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    html[data-theme="dark"] .table tbody tr:hover { background-color: #263349 !important; }
    html[data-theme="dark"] .badge-asset-tag,
    html[data-theme="dark"] .badge-tag-pill {
        background-color: #172554 !important;
        color: #93c5fd !important;
        border-color: #1d4ed8 !important;
    }
    html[data-theme="dark"] .badge-period-pill {
        background-color: #334155 !important;
        color: #e2e8f0 !important;
        border-color: #475569 !important;
    }
    html[data-theme="dark"] .asset-hero-box,
    html[data-theme="dark"] .check-card,
    html[data-theme="dark"] .upload-card-refined,
    html[data-theme="dark"] .preview-box,
    html[data-theme="dark"] #modal-realisasi .modal-body,
    html[data-theme="dark"] #modal-realisasi .modal-footer {
        background: #0f172a !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    html[data-theme="dark"] .check-card.checked {
        background: #064e3b !important;
        border-color: #10b981 !important;
    }
    html[data-theme="dark"] .check-title,
    html[data-theme="dark"] .checklist-section-title,
    html[data-theme="dark"] .form-group-refined label,
    html[data-theme="dark"] .upload-card-title,
    html[data-theme="dark"] .preview-info .filename {
        color: #f8fafc !important;
    }
    html[data-theme="dark"] .check-desc,
    html[data-theme="dark"] .upload-card-subtitle,
    html[data-theme="dark"] .preview-info .filesize {
        color: #94a3b8 !important;
    }
    html[data-theme="dark"] [style*="color: #0f172a"],
    html[data-theme="dark"] [style*="color: #1e293b"],
    html[data-theme="dark"] [style*="color: #334155"] {
        color: #f1f5f9 !important;
    }
    html[data-theme="dark"] [style*="color: #64748b"],
    html[data-theme="dark"] [style*="color: #475569"] {
        color: #94a3b8 !important;
    }
</style>

{{-- Flash Messages --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible" style="border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <h4><i class="icon fa fa-check"></i> Berhasil!</h4>
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible" style="border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <h4><i class="icon fa fa-ban"></i> Terjadi Kesalahan!</h4>
    {{ session('error') }}
</div>
@endif

{{-- Bento KPI Metrik Cards --}}
<div class="row">
    <div class="col-lg-3 col-xs-6">
        <div class="kpi-card" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
            <div class="inner">
                <h3>{{ $totalItems }}</h3>
                <p>Total Panel & Rack</p>
            </div>
            <div class="icon"><i class="fa fa-server"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-xs-6">
        <div class="kpi-card" style="background: linear-gradient(135deg, #065f46 0%, #10b981 100%);">
            <div class="inner">
                <h3>{{ $totalCompleted }}</h3>
                <p>Sudah Dicleaning</p>
            </div>
            <div class="icon"><i class="fa fa-check-circle"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-xs-6">
        <div class="kpi-card" style="background: linear-gradient(135deg, #c2410c 0%, #f97316 100%);">
            <div class="inner">
                <h3>{{ $totalPending }}</h3>
                <p>Belum Dikerjakan</p>
            </div>
            <div class="icon"><i class="fa fa-clock-o"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-xs-6">
        <div class="kpi-card" style="background: linear-gradient(135deg, #4338ca 0%, #7c3aed 100%);">
            <div class="inner">
                <h3>{{ $percentage }}%</h3>
                <p>Progres Pemenuhan</p>
            </div>
            <div class="icon"><i class="fa fa-pie-chart"></i></div>
        </div>
    </div>
</div>

{{-- Filter Bar --}}
<div class="filter-bar">
    <form method="GET" action="{{ route('custom.cleaning.index') }}" class="form-inline" id="filterForm">
        <div class="form-group" style="margin-right: 14px;">
            <label style="margin-right: 6px; font-weight: 700; color: #334155;"><i class="fa fa-calendar"></i> Periode:</label>
            <input type="month" name="periode" class="form-control input-sm" style="border-radius: 4px;" value="{{ $periode }}" onchange="document.getElementById('filterForm').submit();">
        </div>

        <div class="form-group" style="margin-right: 14px;">
            <label style="margin-right: 6px; font-weight: 700; color: #334155;">Status:</label>
            <select name="status" class="form-control input-sm" style="border-radius: 4px;" onchange="document.getElementById('filterForm').submit();">
                <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>Belum Dikerjakan (Pending)</option>
                <option value="completed" {{ $statusFilter === 'completed' ? 'selected' : '' }}>Selesai (Completed)</option>
            </select>
        </div>

        <div class="form-group" style="margin-right: 14px;">
            <label style="margin-right: 6px; font-weight: 700; color: #334155;">Lokasi:</label>
            <select name="location_id" class="form-control input-sm" style="border-radius: 4px; max-width: 220px;" onchange="document.getElementById('filterForm').submit();">
                <option value="all">Semua Lokasi Pabrik</option>
                @foreach($locations as $loc)
                    <option value="{{ $loc->id }}" {{ $locationFilter == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group" style="margin-right: 10px;">
            <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" style="border-radius: 4px 0 0 4px;" placeholder="Cari nama / tag / catatan..." value="{{ $search }}">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-default" style="border-radius: 0 4px 4px 0;"><i class="fa fa-search"></i></button>
                </span>
            </div>
        </div>

        @if($statusFilter !== 'all' || $locationFilter !== 'all' || !empty($search))
            <a href="{{ route('custom.cleaning.index', ['periode' => $periode]) }}" class="btn btn-default btn-sm" style="border-radius: 4px;" title="Reset Filter">
                <i class="fa fa-times text-danger"></i> Reset
            </a>
        @endif
    </form>
</div>

{{-- Tabel Data Pemeliharaan Cleaning --}}
<div class="box box-primary" style="border-radius: 8px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
    <div class="box-header with-border" style="padding: 14px 18px;">
        <h3 class="box-title" style="font-weight: 800; font-size: 15px;"><i class="fa fa-tasks text-blue"></i> Daftar Jadwal & Realisasi Cleaning Periode <strong>{{ $periode }}</strong></h3>
        <div class="box-tools pull-right">
            <span class="badge" style="background: #e2e8f0; color: #1e293b; font-weight: 800; padding: 5px 12px; border-radius: 12px; border: 1px solid #cbd5e1; font-size: 11px;">{{ $cleanings->count() }} Unit Terdaftar</span>
        </div>
    </div>
    <div class="box-body table-responsive no-padding">
        <table class="table table-hover table-striped">
            <thead>
                <tr style="background:#f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <th style="width: 40px; text-align: center;">No</th>
                    <th style="width: 140px;">Tag Aset</th>
                    <th>Nama Box Panel / Rack</th>
                    <th>Lokasi Fisik</th>
                    <th style="width: 120px; text-align: center;">Status</th>
                    <th style="width: 150px;">Pelaksanaan</th>
                    <th style="width: 130px; text-align: center;">Foto Before / After</th>
                    <th>Poin Checklist</th>
                    <th>Kondisi & Catatan</th>
                    <th style="width: 130px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cleanings as $index => $row)
                <tr>
                    <td style="text-align: center; vertical-align: middle; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                    <td style="vertical-align: middle;">
                        <a href="{{ url('hardware/' . $row->asset_id) }}" target="_blank" class="badge-asset-tag">
                            {{ $row->asset_tag }}
                        </a>
                    </td>
                    <td style="vertical-align: middle;">
                        <strong style="color: #0f172a;">{{ $row->asset_name }}</strong>
                        <div style="font-size: 11px; color: #64748b;">{{ $row->model_name }}</div>
                    </td>
                    <td style="vertical-align: middle;">
                        <i class="fa fa-map-marker text-danger"></i> <span style="font-weight: 500;">{{ $row->location_name }}</span>
                    </td>
                    <td style="text-align: center; vertical-align: middle;">
                        @if($row->status === 'completed')
                            <span class="badge-status-completed"><i class="fa fa-check"></i> Selesai</span>
                            @if($row->maintenance_id)
                                <div style="margin-top: 4px;">
                                    <a href="{{ url('maintenances') }}" target="_blank" style="font-size: 10px; font-weight: 600; color: #059669;" title="Lihat di Maintenance Bawaan Snipe-IT">
                                        <i class="fa fa-external-link"></i> Maint #{{ $row->maintenance_id }}
                                    </a>
                                </div>
                            @endif
                        @else
                            <span class="badge-status-pending"><i class="fa fa-clock-o"></i> Pending</span>
                        @endif
                    </td>
                    <td style="vertical-align: middle;">
                        @if($row->status === 'completed')
                            <div style="font-weight: 700; color: #1e293b;"><i class="fa fa-calendar-check-o text-success"></i> {{ date('d/m/Y', strtotime($row->tanggal_pelaksanaan)) }}</div>
                            <div style="font-size: 11px; color: #475569; margin-top: 1px;"><i class="fa fa-user"></i> {{ $row->staf_nama ?: '-' }}</div>
                            <div style="font-size: 10px; color: #64748b;">Tahu: {{ $row->atasan_nama ?: '-' }}</div>
                        @else
                            <span style="color: #64748b; font-size: 11px; font-weight: 600;"><i class="fa fa-clock-o text-warning"></i> Belum Dikerjakan</span>
                        @endif
                    </td>
                    <td style="text-align: center; vertical-align: middle;">
                        @if($row->status === 'completed')
                            <div style="display: flex; justify-content: center; gap: 6px;">
                                @if($row->foto_before)
                                    <a href="{{ asset('uploads/cleaning/' . $row->foto_before) }}" target="_blank" title="Foto Sebelum (Before)">
                                        <img src="{{ asset('uploads/cleaning/' . $row->foto_before) }}" class="thumb-compare" alt="Before">
                                    </a>
                                @else
                                    <div style="width: 44px; height: 44px; background: #f1f5f9; border: 1px dashed #cbd5e1; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 9px; color: #94a3b8;">No Before</div>
                                @endif

                                @if($row->foto_after)
                                    <a href="{{ asset('uploads/cleaning/' . $row->foto_after) }}" target="_blank" title="Foto Sesudah (After)">
                                        <img src="{{ asset('uploads/cleaning/' . $row->foto_after) }}" class="thumb-compare" alt="After" style="border-color: #10b981;">
                                    </a>
                                @else
                                    <div style="width: 44px; height: 44px; background: #f1f5f9; border: 1px dashed #cbd5e1; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 9px; color: #94a3b8;">No After</div>
                                @endif
                            </div>
                        @else
                            <span style="color: #cbd5e1; font-size: 12px;">-</span>
                        @endif
                    </td>
                    <td style="vertical-align: middle;">
                        @if($row->status === 'completed')
                            <div>
                                <span class="checklist-tag {{ $row->checklist_debu ? 'ok' : 'no' }}">Debu: {{ $row->checklist_debu ? 'OK' : 'X' }}</span>
                                <span class="checklist-tag {{ $row->checklist_kabel ? 'ok' : 'no' }}">Kabel: {{ $row->checklist_kabel ? 'OK' : 'X' }}</span>
                                <span class="checklist-tag {{ $row->checklist_fan ? 'ok' : 'no' }}">Fan: {{ $row->checklist_fan ? 'OK' : 'X' }}</span>
                                <span class="checklist-tag {{ $row->checklist_perangkat ? 'ok' : 'no' }}">Alat: {{ $row->checklist_perangkat ? 'OK' : 'X' }}</span>
                                <span class="checklist-tag {{ $row->checklist_led ? 'ok' : 'no' }}">LED: {{ $row->checklist_led ? 'OK' : 'X' }}</span>
                            </div>
                        @else
                            <span style="color: #cbd5e1; font-size: 12px;">-</span>
                        @endif
                    </td>
                    <td style="vertical-align: middle;">
                        @if($row->status === 'completed')
                            <div style="font-weight: 700; color: #0284c7;">{{ $row->kondisi ?: 'Baik & Bersih' }}</div>
                            @if($row->catatan)
                                <div style="font-size: 11px; color: #475569; margin-top: 2px;">{{ $row->catatan }}</div>
                            @endif
                        @else
                            <div style="font-weight: 600; color: #94a3b8; font-style: italic;">Belum Pengecekan</div>
                            <div style="color: #64748b; font-size: 10.5px; margin-top: 2px;"><i class="fa fa-calendar-o text-muted"></i> Rencana: {{ $row->tanggal_rencana ? date('d/m/Y', strtotime($row->tanggal_rencana)) : '-' }}</div>
                        @endif
                    </td>
                    <td style="text-align: center; vertical-align: middle;">
                        <button type="button" class="btn btn-sm {{ $row->status === 'completed' ? 'btn-default' : 'btn-success' }}" 
                                style="border-radius: 6px; font-weight: 700; padding: 5px 12px; {{ $row->status === 'completed' ? '' : 'background-color: #10b981; border-color: #059669; color: #ffffff !important;' }}"
                                onclick="openRealisasiModal({{ json_encode($row) }});" 
                                title="{{ $row->status === 'completed' ? 'Edit Realisasi' : 'Input Realisasi Cleaning' }}">
                            <i class="fa {{ $row->status === 'completed' ? 'fa-pencil text-primary' : 'fa-check' }}"></i> 
                            {{ $row->status === 'completed' ? 'Edit' : 'Realisasi' }}
                        </button>
                        
                        @if($row->status === 'completed')
                            <form action="{{ route('custom.cleaning.reset', ['id' => $row->id]) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Reset status cleaning aset ini kembali ke Pending?');">
                                {{ csrf_field() }}
                                <button type="submit" class="btn btn-xs btn-link text-danger" title="Reset ke Pending"><i class="fa fa-undo"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" style="text-align: center; padding: 35px; color: #64748b;">
                        <i class="fa fa-info-circle fa-2x text-muted" style="margin-bottom: 8px;"></i><br>
                        Tidak ada data box panel atau rack jaringan pada periode ini.<br>
                        Klik tombol <strong>Sinkron Jadwal Aset</strong> di kanan atas untuk membuat jadwal otomatis.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ========================================================
     MODAL INPUT / EDIT REALISASI CLEANING (REFINED & POLISHED)
     ======================================================== --}}
<div class="modal fade" id="modalRealisasi" tabindex="-1" role="dialog" aria-labelledby="modalRealisasiLabel">
    <div class="modal-dialog modal-dialog-refined" role="document">
        <div class="modal-content modal-content-refined">
            <form id="formRealisasi" method="POST" enctype="multipart/form-data">
                {{ csrf_field() }}
                
                {{-- Header Modal --}}
                <div class="modal-header-refined">
                    <h4 class="modal-title" id="modalRealisasiLabel">
                        <i class="fa fa-check-square-o"></i> Input Realisasi Pemeliharaan Cleaning
                    </h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body" style="padding: 22px 26px; background: #ffffff;">
                    
                    {{-- Asset Info Hero Box --}}
                    <div class="asset-hero-box">
                        <div class="row" style="display: flex; align-items: center; flex-wrap: wrap;">
                            <div class="col-sm-7">
                                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                                    <span class="badge-tag-pill" id="modalAssetTag">-</span>
                                    <span class="badge-period-pill"><i class="fa fa-calendar"></i> Periode: <strong id="modalPeriode">{{ $periode }}</strong></span>
                                </div>
                                <div style="font-size: 15px; font-weight: 800; color: #0f172a; margin-top: 4px;" id="modalAssetName">-</div>
                            </div>
                            <div class="col-sm-5 text-right">
                                <div style="font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase;">
                                    <i class="fa fa-map-marker text-danger"></i> Lokasi Fisik:
                                </div>
                                <div style="font-size: 12.5px; font-weight: 700; color: #1e293b; margin-top: 2px;" id="modalAssetLocation">-</div>
                            </div>
                        </div>
                    </div>

                    {{-- Form Meta: Tanggal, Staf, Atasan --}}
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group form-group-refined">
                                <label><i class="fa fa-calendar-check-o text-primary"></i> Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_pelaksanaan" id="modalTanggalPelaksanaan" class="form-control form-control-refined" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group form-group-refined">
                                <label><i class="fa fa-user text-success"></i> Staf Pelaksana IT <span class="text-danger">*</span></label>
                                <select name="staf_id" id="modalStafId" class="form-control form-control-refined" required>
                                    @foreach($itStaffList as $staf)
                                        <option value="{{ $staf->id }}" {{ $staf->id == 1991 ? 'selected' : '' }}>
                                            {{ $staf->first_name }} {{ $staf->last_name }} ({{ $staf->jobtitle ?: $staf->username }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group form-group-refined">
                                <label><i class="fa fa-user-secret text-danger"></i> Mengetahui (Atasan IT) <span class="text-danger">*</span></label>
                                <select name="atasan_id" id="modalAtasanId" class="form-control form-control-refined" required>
                                    @foreach($itStaffList as $atasan)
                                        <option value="{{ $atasan->id }}" {{ $atasan->id == 2 ? 'selected' : '' }}>
                                            {{ $atasan->first_name }} {{ $atasan->last_name }} ({{ $atasan->jobtitle ?: $atasan->username }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Checklist Poin Kebersihan & Fisik (Refined Tiles - Anti Overlap) --}}
                    <div class="checklist-section-title">
                        <span><i class="fa fa-check-circle-o text-success"></i> POIN CHECKLIST PEMERIKSAAN & KEBERSIHAN</span>
                        <span>Klik kartu untuk menandai item</span>
                    </div>

                    <div class="checklist-grid">
                        {{-- Item 1: Debu --}}
                        <div class="check-card checked" id="cardDebu" onclick="toggleCheck('chkDebu', 'cardDebu')">
                            <input type="checkbox" name="checklist_debu" id="chkDebu" value="1" checked style="display:none;">
                            <div class="check-indicator"><i class="fa fa-check"></i></div>
                            <div class="check-content">
                                <div class="check-title">1. Pembersihan Debu</div>
                                <div class="check-desc">Fisik luar & dalam panel/rack dibersihkan dari debu.</div>
                            </div>
                        </div>

                        {{-- Item 2: Kabel --}}
                        <div class="check-card checked" id="cardKabel" onclick="toggleCheck('chkKabel', 'cardKabel')">
                            <input type="checkbox" name="checklist_kabel" id="chkKabel" value="1" checked style="display:none;">
                            <div class="check-indicator"><i class="fa fa-check"></i></div>
                            <div class="check-content">
                                <div class="check-title">2. Kerapian Jalur Kabel</div>
                                <div class="check-desc">Susunan kabel patch cord rapi & tertata terikat.</div>
                            </div>
                        </div>

                        {{-- Item 3: Fan --}}
                        <div class="check-card checked" id="cardFan" onclick="toggleCheck('chkFan', 'cardFan')">
                            <input type="checkbox" name="checklist_fan" id="chkFan" value="1" checked style="display:none;">
                            <div class="check-indicator"><i class="fa fa-check"></i></div>
                            <div class="check-content">
                                <div class="check-title">3. Kipas Exhaust Fan</div>
                                <div class="check-desc">Kipas berputar lancar & ventilasi udara normal.</div>
                            </div>
                        </div>

                        {{-- Item 4: Switch/OTB --}}
                        <div class="check-card checked" id="cardPerangkat" onclick="toggleCheck('chkPerangkat', 'cardPerangkat')">
                            <input type="checkbox" name="checklist_perangkat" id="chkPerangkat" value="1" checked style="display:none;">
                            <div class="check-indicator"><i class="fa fa-check"></i></div>
                            <div class="check-content">
                                <div class="check-title">4. Kondisi Switch / OTB</div>
                                <div class="check-desc">Konektor port aman & suhu perangkat tidak overheat.</div>
                            </div>
                        </div>

                        {{-- Item 5: LED --}}
                        <div class="check-card checked" id="cardLed" onclick="toggleCheck('chkLed', 'cardLed')" style="grid-column: span 2;">
                            <input type="checkbox" name="checklist_led" id="chkLed" value="1" checked style="display:none;">
                            <div class="check-indicator"><i class="fa fa-check"></i></div>
                            <div class="check-content">
                                <div class="check-title">5. Indikator LED Perangkat</div>
                                <div class="check-desc">Lampu indikator port switch & router menyala aktif normal.</div>
                            </div>
                        </div>
                    </div>

                    {{-- Upload Foto Before & After (Modernized Dropzones) --}}
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group form-group-refined">
                                <label><i class="fa fa-camera text-warning"></i> Foto Sebelum Cleaning (Before)</label>
                                <div class="upload-card-refined before-card" onclick="document.getElementById('modalFotoBefore').click();">
                                    <input type="file" name="foto_before" id="modalFotoBefore" accept="image/*" onchange="previewFile(this, 'previewBeforeBox', 'previewBeforeImg', 'previewBeforeName', 'previewBeforeSize');">
                                    <div class="upload-badge-icon before"><i class="fa fa-cloud-upload"></i></div>
                                    <div class="upload-card-title">Pilih / Ambil Foto Before</div>
                                    <div class="upload-card-subtitle">Format JPG / PNG, maks 10MB</div>
                                </div>
                                <div id="previewBeforeBox" class="preview-box" style="display: none;">
                                    <img id="previewBeforeImg" src="" alt="Before Preview">
                                    <div class="preview-info">
                                        <div class="filename" id="previewBeforeName">-</div>
                                        <div class="filesize" id="previewBeforeSize">-</div>
                                    </div>
                                    <button type="button" class="btn btn-xs btn-link text-danger" onclick="clearPhoto('modalFotoBefore', 'previewBeforeBox');" title="Hapus"><i class="fa fa-times"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="form-group form-group-refined">
                                <label><i class="fa fa-camera text-success"></i> Foto Sesudah Cleaning (After) <span class="text-danger">*</span></label>
                                <div class="upload-card-refined" onclick="document.getElementById('modalFotoAfter').click();">
                                    <input type="file" name="foto_after" id="modalFotoAfter" accept="image/*" onchange="previewFile(this, 'previewAfterBox', 'previewAfterImg', 'previewAfterName', 'previewAfterSize');">
                                    <div class="upload-badge-icon after"><i class="fa fa-camera"></i></div>
                                    <div class="upload-card-title">Pilih / Ambil Foto After</div>
                                    <div class="upload-card-subtitle">Hasil bersih rapi (disinkronkan ke Snipe-IT)</div>
                                </div>
                                <div id="previewAfterBox" class="preview-box" style="display: none;">
                                    <img id="previewAfterImg" src="" alt="After Preview" style="border-color: #10b981;">
                                    <div class="preview-info">
                                        <div class="filename" id="previewAfterName">-</div>
                                        <div class="filesize" id="previewAfterSize">-</div>
                                    </div>
                                    <button type="button" class="btn btn-xs btn-link text-danger" onclick="clearPhoto('modalFotoAfter', 'previewAfterBox');" title="Hapus"><i class="fa fa-times"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Kondisi Hasil Akhir & Catatan Temuan --}}
                    <div class="row" style="margin-top: 6px;">
                        <div class="col-sm-5">
                            <div class="form-group form-group-refined">
                                <label><i class="fa fa-shield text-info"></i> Kondisi Hasil Akhir <span class="text-danger">*</span></label>
                                <select name="kondisi" id="modalKondisi" class="form-control form-control-refined" required>
                                    <option value="Baik & Bersih">Baik & Bersih (Normal)</option>
                                    <option value="Bersih - Perlu Perapihan Ulang">Bersih - Perlu Perapihan Ulang</option>
                                    <option value="Kipas Exhaust Mati/Bising">Kipas Exhaust Mati / Bising</option>
                                    <option value="Kabel Padat Perlu Cable Tray">Kabel Padat Perlu Penambahan Tray</option>
                                    <option value="Ada Port Switch Bermasalah">Ada Port Switch Bermasalah</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-7">
                            <div class="form-group form-group-refined">
                                <label><i class="fa fa-pencil-square-o text-muted"></i> Catatan Temuan / Keterangan Tambahan</label>
                                <input type="text" name="catatan" id="modalCatatan" class="form-control form-control-refined" placeholder="Contoh: debu filter dibersihkan, kabel patch cord dirapikan">
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Footer Modal --}}
                <div class="modal-footer" style="background:#f8fafc; border-top: 1px solid #e2e8f0; padding: 14px 24px;">
                    <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius: 6px; font-weight: 600; padding: 7px 16px;">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-success" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); border: none; border-radius: 6px; font-weight: 700; padding: 7px 20px; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.3);">
                        <i class="fa fa-save"></i> Simpan Realisasi & Sinkron ke Snipe-IT
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Toggle Custom Checklist Cards
function toggleCheck(checkboxId, cardId) {
    var chk = document.getElementById(checkboxId);
    var card = document.getElementById(cardId);
    chk.checked = !chk.checked;
    if (chk.checked) {
        card.classList.add('checked');
    } else {
        card.classList.remove('checked');
    }
}

function setCheckState(checkboxId, cardId, isChecked) {
    var chk = document.getElementById(checkboxId);
    var card = document.getElementById(cardId);
    chk.checked = isChecked;
    if (isChecked) {
        card.classList.add('checked');
    } else {
        card.classList.remove('checked');
    }
}

// Live Photo Preview
function previewFile(input, boxId, imgId, nameId, sizeId) {
    var box = document.getElementById(boxId);
    var img = document.getElementById(imgId);
    var name = document.getElementById(nameId);
    var size = document.getElementById(sizeId);

    if (input.files && input.files[0]) {
        var file = input.files[0];
        name.innerText = file.name;
        size.innerText = (file.size / 1024).toFixed(1) + ' KB';

        var reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            box.style.display = 'flex';
        };
        reader.readAsDataURL(file);
    }
}

function clearPhoto(inputId, boxId) {
    var input = document.getElementById(inputId);
    input.value = '';
    document.getElementById(boxId).style.display = 'none';
}

function openRealisasiModal(data) {
    var formAction = "{{ url('cleaning/realisasi') }}/" + data.id;
    document.getElementById('formRealisasi').action = formAction;

    document.getElementById('modalAssetTag').innerText = data.asset_tag;
    document.getElementById('modalAssetName').innerText = data.asset_name;
    document.getElementById('modalAssetLocation').innerText = data.location_name;

    if (data.tanggal_pelaksanaan) {
        document.getElementById('modalTanggalPelaksanaan').value = data.tanggal_pelaksanaan;
    } else {
        document.getElementById('modalTanggalPelaksanaan').value = new Date().toISOString().slice(0, 10);
    }

    if (data.staf_id) {
        document.getElementById('modalStafId').value = data.staf_id;
    }
    if (data.atasan_id) {
        document.getElementById('modalAtasanId').value = data.atasan_id;
    }
    if (data.status === 'completed' && data.kondisi && data.kondisi !== 'Belum Pengecekan') {
        document.getElementById('modalKondisi').value = data.kondisi;
    } else {
        document.getElementById('modalKondisi').value = 'Baik & Bersih';
    }
    if (data.catatan) {
        document.getElementById('modalCatatan').value = data.catatan;
    } else {
        document.getElementById('modalCatatan').value = '';
    }

    // Set Checkbox States
    setCheckState('chkDebu', 'cardDebu', data.status === 'completed' ? (data.checklist_debu == 1) : true);
    setCheckState('chkKabel', 'cardKabel', data.status === 'completed' ? (data.checklist_kabel == 1) : true);
    setCheckState('chkFan', 'cardFan', data.status === 'completed' ? (data.checklist_fan == 1) : true);
    setCheckState('chkPerangkat', 'cardPerangkat', data.status === 'completed' ? (data.checklist_perangkat == 1) : true);
    setCheckState('chkLed', 'cardLed', data.status === 'completed' ? (data.checklist_led == 1) : true);

    // Existing Photos Preview
    var beforeBox = document.getElementById('previewBeforeBox');
    var beforeImg = document.getElementById('previewBeforeImg');
    var beforeName = document.getElementById('previewBeforeName');
    var beforeSize = document.getElementById('previewBeforeSize');
    if (data.foto_before) {
        beforeImg.src = "{{ asset('uploads/cleaning') }}/" + data.foto_before;
        beforeName.innerText = data.foto_before;
        beforeSize.innerText = 'Tersimpan di server';
        beforeBox.style.display = 'flex';
    } else {
        beforeBox.style.display = 'none';
    }

    var afterBox = document.getElementById('previewAfterBox');
    var afterImg = document.getElementById('previewAfterImg');
    var afterName = document.getElementById('previewAfterName');
    var afterSize = document.getElementById('previewAfterSize');
    if (data.foto_after) {
        afterImg.src = "{{ asset('uploads/cleaning') }}/" + data.foto_after;
        afterName.innerText = data.foto_after;
        afterSize.innerText = 'Tersimpan di server';
        afterBox.style.display = 'flex';
    } else {
        afterBox.style.display = 'none';
    }

    // Clear file inputs
    document.getElementById('modalFotoBefore').value = '';
    document.getElementById('modalFotoAfter').value = '';

    $('#modalRealisasi').modal('show');
}
</script>
@stop
