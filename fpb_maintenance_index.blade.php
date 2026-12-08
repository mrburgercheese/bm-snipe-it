@extends('layouts/default')

@section('title')
Konfirmasi FPB Maintenance (Lotus &rarr; Snipe-IT)
@parent
@stop

@section('header_right')
    <a href="{{ route('maintenances.index') }}" class="btn btn-default btn-xs" style="padding: 4px 10px;">
        <i class="fa fa-wrench fa-fw"></i> Semua Maintenance Snipe-IT
    </a>
@stop

@section('content')
<style>
    .fpb-card {
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        border: 1px solid #e2e8f0;
        margin-bottom: 20px;
        overflow: hidden;
    }
    .fpb-kpi-box {
        background: #ffffff;
        border-radius: 10px;
        padding: 15px 18px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        display: flex;
        align-items: center;
        margin-bottom: 16px;
    }
    .fpb-kpi-icon {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-right: 14px;
        flex-shrink: 0;
    }
    .fpb-kpi-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.4px;
    }
    .fpb-kpi-value {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .fpb-toolbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 14px 18px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    .fpb-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }
    .fpb-tab {
        padding: 7px 14px;
        border-radius: 7px;
        font-size: 12.5px;
        font-weight: 600;
        color: #475569;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .fpb-tab.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .fpb-filter-bar {
        padding: 12px 18px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }
    .table-fpb {
        width: 100%;
        margin-bottom: 0;
    }
    .table-fpb th {
        background: #f1f5f9;
        color: #334155;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 10px 12px !important;
        border-bottom: 2px solid #cbd5e1 !important;
        white-space: nowrap;
    }
    .table-fpb td {
        padding: 11px 12px !important;
        vertical-align: top !important;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12.5px;
    }
    .fpb-badge-cat {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 10.5px;
        font-weight: 700;
        background: #e0f2fe;
        color: #0369a1;
    }
    .fpb-kw-hint {
        font-size: 11px;
        color: #64748b;
        margin-top: 4px;
    }
    .candidate-list {
        max-height: 230px;
        overflow-y: auto;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #f8fafc;
        padding: 6px;
    }
    .candidate-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 8px 10px;
        border-radius: 6px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        margin-bottom: 6px;
        cursor: pointer;
        transition: border-color 0.15s ease, background 0.15s ease;
    }
    .candidate-item:last-child {
        margin-bottom: 0;
    }
    .candidate-item:hover {
        border-color: #3b82f6;
        background: #eff6ff;
    }
    .candidate-item.selected {
        border-color: #2563eb;
        background: #dbeafe;
    }

    /* Dark Mode Support (Snipe-IT html[data-theme="dark"]) */
    html[data-theme="dark"] .fpb-card,
    html[data-theme="dark"] .fpb-kpi-box,
    html[data-theme="dark"] .fpb-filter-bar {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }
    html[data-theme="dark"] .fpb-kpi-label,
    html[data-theme="dark"] .fpb-kw-hint {
        color: #94a3b8 !important;
    }
    html[data-theme="dark"] .fpb-kpi-value {
        color: #f8fafc !important;
    }
    html[data-theme="dark"] .fpb-toolbar {
        background: #0f172a !important;
        border-bottom-color: #334155 !important;
    }
    html[data-theme="dark"] .fpb-tab {
        background: #1e293b !important;
        color: #cbd5e1 !important;
        border-color: #334155 !important;
    }
    html[data-theme="dark"] .fpb-tab.active {
        background: #2563eb !important;
        color: #ffffff !important;
        border-color: #3b82f6 !important;
    }
    html[data-theme="dark"] .table-fpb {
        background: #1e293b !important;
    }
    html[data-theme="dark"] .table-fpb th {
        background: #0f172a !important;
        color: #cbd5e1 !important;
        border-bottom-color: #334155 !important;
    }
    html[data-theme="dark"] .table-fpb td {
        border-bottom-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    html[data-theme="dark"] .table-fpb tbody tr:hover {
        background: #263349 !important;
    }
    html[data-theme="dark"] .fpb-badge-cat {
        background: #1e3a5f !important;
        color: #7dd3fc !important;
    }
    html[data-theme="dark"] .candidate-list {
        background: #0f172a !important;
        border-color: #334155 !important;
    }
    html[data-theme="dark"] .candidate-item {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    html[data-theme="dark"] .candidate-item:hover {
        background: #263349 !important;
        border-color: #60a5fa !important;
    }
    html[data-theme="dark"] .candidate-item.selected {
        background: #1d4ed8 !important;
        border-color: #93c5fd !important;
        color: #ffffff !important;
    }
    html[data-theme="dark"] .fpb-card .form-control,
    html[data-theme="dark"] .modal-content .form-control {
        background: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }
    html[data-theme="dark"] .modal-content {
        background: #1e293b !important;
        color: #f1f5f9 !important;
        border-color: #334155 !important;
    }
    html[data-theme="dark"] .modal-header,
    html[data-theme="dark"] .modal-footer {
        border-color: #334155 !important;
    }
</style>

@if(session('success'))
    <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fa fa-check-circle fa-fw"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fa fa-exclamation-triangle fa-fw"></i> {{ session('error') }}
    </div>
@endif
@if(isset($errors) && $errors->any())
    <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <ul style="margin:0; padding-left:18px;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- KPI Cards --}}
<div class="row">
    <div class="col-md-3 col-sm-6">
        <div class="fpb-kpi-box">
            <div class="fpb-kpi-icon" style="background:#fef3c7; color:#d97706;">
                <i class="far fa-clock"></i>
            </div>
            <div>
                <div class="fpb-kpi-label">Pending Konfirmasi</div>
                <div class="fpb-kpi-value">{{ number_format($counts['pending']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="fpb-kpi-box">
            <div class="fpb-kpi-icon" style="background:#fee2e2; color:#dc2626;">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div>
                <div class="fpb-kpi-label">Biaya Pending</div>
                <div class="fpb-kpi-value" style="font-size:18px;">Rp {{ number_format($counts['pending_cost'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="fpb-kpi-box">
            <div class="fpb-kpi-icon" style="background:#ffedd5; color:#ea580c;">
                <i class="fa fa-exclamation-circle"></i>
            </div>
            <div>
                <div class="fpb-kpi-label">Aset Belum Terdaftar</div>
                <div class="fpb-kpi-value">{{ number_format($counts['asset_missing']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="fpb-kpi-box">
            <div class="fpb-kpi-icon" style="background:#dcfce7; color:#16a34a;">
                <i class="fas fa-check-square"></i>
            </div>
            <div>
                <div class="fpb-kpi-label">Tercatat Maintenance</div>
                <div class="fpb-kpi-value">{{ number_format($counts['recorded']) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="fpb-card">
    {{-- Tabs & Sync Action --}}
    <div class="fpb-toolbar">
        <div class="fpb-tabs">
            <a href="{{ route('analisa.fpb_maintenance.index', ['status' => 'pending', 'cabang' => $cabang, 'q' => $search]) }}"
               class="fpb-tab {{ $status === 'pending' ? 'active' : '' }}">
                <i class="fa fa-inbox"></i> Pending
                <span class="badge" style="background:#f59e0b; color:#fff;">{{ $counts['pending'] }}</span>
            </a>
            <a href="{{ route('analisa.fpb_maintenance.index', ['status' => 'asset_missing', 'cabang' => $cabang, 'q' => $search]) }}"
               class="fpb-tab {{ $status === 'asset_missing' ? 'active' : '' }}">
                <i class="fa fa-exclamation-triangle"></i> Aset Belum Terdaftar
                <span class="badge" style="background:#ea580c; color:#fff;">{{ $counts['asset_missing'] }}</span>
            </a>
            <a href="{{ route('analisa.fpb_maintenance.index', ['status' => 'recorded', 'cabang' => $cabang, 'q' => $search]) }}"
               class="fpb-tab {{ $status === 'recorded' ? 'active' : '' }}">
                <i class="fa fa-check"></i> Tercatat ({{ $counts['recorded'] }})
            </a>
            <a href="{{ route('analisa.fpb_maintenance.index', ['status' => 'ignored', 'cabang' => $cabang, 'q' => $search]) }}"
               class="fpb-tab {{ $status === 'ignored' ? 'active' : '' }}">
                <i class="fa fa-ban"></i> Diabaikan ({{ $counts['ignored'] }})
            </a>
            <a href="{{ route('analisa.fpb_maintenance.index', ['status' => 'all', 'cabang' => $cabang, 'q' => $search]) }}"
               class="fpb-tab {{ $status === 'all' ? 'active' : '' }}">
                Semua ({{ $counts['all'] }})
            </a>
        </div>

        <form action="{{ route('analisa.fpb_maintenance.sync') }}" method="POST" class="form-inline" style="display:flex; gap:6px; align-items:center;">
            @csrf
            <select name="days" class="form-control input-sm" title="Rentang hari pemeriksaan email FPB">
                <option value="30">30 Hari Terakhir</option>
                <option value="45" selected>45 Hari Terakhir</option>
                <option value="90">90 Hari Terakhir</option>
                <option value="180">180 Hari Terakhir</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm" onclick="this.disabled=true; this.innerHTML='<i class=\'fa fa-spinner fa-spin\'></i> Syncing Lotus...'; this.form.submit();">
                <i class="fa fa-refresh fa-fw"></i> Tarik FPB Lotus Sekarang
            </button>
        </form>
    </div>

    {{-- Filter Bar --}}
    <div class="fpb-filter-bar">
        <form method="GET" action="{{ route('analisa.fpb_maintenance.index') }}" class="form-inline" style="display:flex; flex-wrap:wrap; gap:8px; align-items:center;">
            <input type="hidden" name="status" value="{{ $status }}">
            <select name="cabang" class="form-control input-sm" onchange="this.form.submit()">
                <option value="">-- Semua Cabang --</option>
                @foreach($cabangs as $c)
                    <option value="{{ $c }}" {{ $cabang === $c ? 'selected' : '' }}>{{ $c }}</option>
                @endforeach
            </select>
            <input type="text" name="q" value="{{ $search }}" class="form-control input-sm" style="min-width:240px;" placeholder="Cari No. FPB / Uraian / Tujuan / PIC...">
            <button type="submit" class="btn btn-default btn-sm"><i class="fa fa-search"></i> Filter</button>
            @if($cabang !== '' || $search !== '')
                <a href="{{ route('analisa.fpb_maintenance.index', ['status' => $status]) }}" class="btn btn-link btn-sm">Reset</a>
            @endif
        </form>
        <div style="font-size:11.5px; color:#64748b;">
            <i class="far fa-clock"></i> Jadwal Auto-Sync: <strong>Tiap 1 jam (08:00–17:00 WIB)</strong>
            @if($lastSyncAt)
                &bull; Terakhir sync: <strong>{{ $lastSyncAt }} WIB</strong>
            @endif
        </div>
    </div>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table table-fpb table-hover">
            <thead>
                <tr>
                    <th style="width:155px;">No. FPB &amp; Tanggal</th>
                    <th style="width:140px;">Cabang &amp; PIC</th>
                    <th>Uraian Perbaikan &amp; Tujuan</th>
                    <th style="width:120px;" class="text-right">Biaya Item</th>
                    <th style="width:185px;">Status / Tautan</th>
                    <th style="width:230px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $row)
                    <tr>
                        <td>
                            <div style="font-weight:700;">{{ $row->fpb_no }}</div>
                            <div style="font-size:11.5px; color:#64748b;">
                                {{ $row->tanggal }} &bull; Item #{{ $row->item_no }}
                            </div>
                            <div style="margin-top:4px; display:flex; gap:4px; flex-wrap:wrap;">
                                <span class="label label-{{ strtolower($row->status_workflow) === 'closed' ? 'success' : 'warning' }}">
                                    {{ $row->status_workflow }}
                                </span>
                                @if($row->domino_url)
                                    <a href="{{ $row->domino_url }}" target="_blank" rel="noopener" class="label label-default" title="Buka Dokumen Asli Lotus Domino">
                                        <i class="fa fa-external-link"></i> Domino
                                    </a>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div style="font-weight:600;">{{ $row->cabang }}</div>
                            <div style="font-size:11.5px; color:#64748b;">
                                PIC: {{ $row->pic ?: '-' }}
                            </div>
                            <div style="font-size:11px; color:#94a3b8;">
                                Oleh: {{ $row->posted_by ?: '-' }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight:700;">{{ $row->uraian_barang }}</div>
                            @if($row->tujuan)
                                <div style="font-size:12px; margin-top:3px;">
                                    <strong>Tujuan:</strong> {{ $row->tujuan }}
                                </div>
                            @endif
                            <div class="fpb-kw-hint">
                                <span class="fpb-badge-cat">{{ $row->matched_category ?: 'HARDWARE' }}</span>
                                <span style="margin-left:4px;">Qty: {{ rtrim(rtrim(number_format((float)$row->qty, 2, '.', ''), '0'), '.') }} {{ $row->satuan }}</span>
                                @if($row->matched_keywords)
                                    &bull; <em>Match: {{ $row->matched_keywords }}</em>
                                @endif
                            </div>
                            @if($row->catatan_admin)
                                <div style="margin-top:5px; font-size:11.5px; color:#b45309;">
                                    <i class="fas fa-sticky-note"></i> {{ $row->catatan_admin }}
                                </div>
                            @endif
                        </td>
                        <td class="text-right" style="white-space:nowrap; font-weight:700;">
                            Rp {{ number_format((float)$row->biaya_item, 0, ',', '.') }}
                        </td>
                        <td>
                            @if($row->status === 'recorded')
                                <span class="label label-success"><i class="fa fa-check"></i> Tercatat</span>
                                @if($row->asset_id)
                                    <div style="margin-top:4px; font-size:11.5px;">
                                        Aset: <a href="{{ url('hardware/' . $row->asset_id) }}" target="_blank"><strong>{{ $row->linked_asset_tag ?: '#'.$row->asset_id }}</strong></a>
                                    </div>
                                @endif
                                @if($row->maintenance_id)
                                    <div style="font-size:11.5px;">
                                        Maint: <a href="{{ url('maintenances/' . $row->maintenance_id . '/edit') }}" target="_blank">#{{ $row->maintenance_id }}</a>
                                    </div>
                                @endif
                            @elseif($row->status === 'asset_missing')
                                <span class="label label-warning"><i class="fa fa-exclamation-triangle"></i> Aset Belum Terdaftar</span>
                                <div style="font-size:11px; color:#64748b; margin-top:3px;">Menunggu audit/registrasi tag aset (Rule 29).</div>
                            @elseif($row->status === 'ignored')
                                <span class="label label-default"><i class="fa fa-ban"></i> Diabaikan</span>
                            @else
                                <span class="label label-info"><i class="fa fa-hourglass-half"></i> Pending Konfirmasi</span>
                            @endif
                        </td>
                        <td class="text-center" style="white-space:nowrap;">
                            @if($row->status !== 'recorded')
                                <button type="button"
                                        class="btn btn-success btn-xs btn-open-confirm"
                                        data-id="{{ $row->id }}"
                                        title="Cocokkan aset & buat Maintenance Report">
                                    <i class="fa fa-wrench fa-fw"></i> Cocokkan &amp; Buat
                                </button>
                            @endif

                            @if($row->status === 'pending')
                                <form action="{{ route('analisa.fpb_maintenance.status', $row->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="status" value="asset_missing">
                                    <input type="hidden" name="return_tab" value="{{ $status }}">
                                    <button type="submit" class="btn btn-warning btn-xs" title="Tandai aset belum terdaftar di Snipe-IT (tidak auto-create tag)">
                                        <i class="fa fa-question-circle"></i>
                                    </button>
                                </form>
                                <form action="{{ route('analisa.fpb_maintenance.status', $row->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="status" value="ignored">
                                    <input type="hidden" name="return_tab" value="{{ $status }}">
                                    <button type="submit" class="btn btn-default btn-xs" title="Abaikan (bukan maintenance aset)" onclick="return confirm('Abaikan item FPB ini dari antrean?')">
                                        <i class="fa fa-ban"></i>
                                    </button>
                                </form>
                            @elseif($row->status !== 'recorded')
                                <form action="{{ route('analisa.fpb_maintenance.status', $row->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="status" value="pending">
                                    <input type="hidden" name="return_tab" value="{{ $status }}">
                                    <button type="submit" class="btn btn-default btn-xs" title="Kembalikan ke Pending">
                                        <i class="fa fa-undo"></i> Pending
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 35px !important; color:#64748b;">
                            <i class="fa fa-check-circle fa-2x" style="margin-bottom:8px; display:block; color:#94a3b8;"></i>
                            Tidak ada item FPB pada tab <strong>{{ $status }}</strong>. Klik <strong>Tarik FPB Lotus Sekarang</strong> untuk memeriksa email FPB terbaru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($items->hasPages())
        <div style="padding: 12px 18px; border-top: 1px solid #e2e8f0;">
            {{ $items->links() }}
        </div>
    @endif
</div>

{{-- Modal Konfirmasi & Smart Candidate Picker --}}
<div class="modal fade" id="fpbConfirmModal" tabindex="-1" role="dialog" aria-labelledby="fpbConfirmModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="fpbConfirmForm" method="POST" action="">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" id="fpbConfirmModalLabel">
                        <i class="fa fa-wrench text-green fa-fw"></i> Konfirmasi FPB &rarr; Snipe-IT Maintenance
                    </h4>
                </div>
                <div class="modal-body">
                    <div id="fpbModalSummary" class="well well-sm" style="margin-bottom:14px;"></div>

                    {{-- Step 1: Smart Candidate Picker --}}
                    <div class="form-group">
                        <label>1. Pilih Aset Snipe-IT (Smart Candidate Picker) <span class="text-danger">*</span></label>
                        <div style="display:flex; gap:6px; margin-bottom:8px;">
                            <input type="text" id="assetCandidateSearch" class="form-control input-sm" placeholder="Ketik Asset Tag / Nama / Serial / Pemakai untuk cari semua aset...">
                            <button type="button" id="btnSearchAllAssets" class="btn btn-default btn-sm">
                                <i class="fa fa-search"></i> Cari Semua
                            </button>
                            <button type="button" id="btnResetSmartCandidates" class="btn btn-info btn-sm">
                                <i class="fa fa-magic"></i> Saran Cabang
                            </button>
                        </div>
                        <input type="hidden" name="asset_id" id="selectedAssetId" required>
                        <div id="candidateListBox" class="candidate-list">
                            <div class="text-center" style="padding:18px; color:#64748b;">Memuat kandidat aset...</div>
                        </div>
                        <small class="text-muted">Jika aset cabang belum terdaftar di Snipe-IT, tutup modal ini lalu klik tombol <strong>? (Aset Belum Terdaftar)</strong> (Rule 29).</small>
                    </div>

                    <hr style="margin:14px 0;">

                    {{-- Step 2: Editable Maintenance Fields --}}
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>2. Judul Maintenance (maks. 100 karakter) <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="maintNameInput" class="form-control" maxlength="100" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Jenis Maintenance <span class="text-danger">*</span></label>
                                <select name="asset_maintenance_type" id="maintTypeInput" class="form-control" required>
                                    @foreach($maintenanceTypes as $mt)
                                        <option value="{{ $mt }}">{{ $mt }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Supplier / Vendor</label>
                                <select name="supplier_id" id="maintSupplierInput" class="form-control">
                                    <option value="">-- Pilih Supplier --</option>
                                    @foreach($suppliers as $sup)
                                        <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" id="maintStartInput" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tanggal Selesai</label>
                                <input type="date" name="completion_date" id="maintEndInput" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Biaya (Rp)</label>
                                <input type="number" step="0.01" min="0" name="cost" id="maintCostInput" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi / Notes Maintenance (bisa diedit sebelum simpan)</label>
                        <textarea name="notes" id="maintNotesInput" rows="6" class="form-control"></textarea>
                    </div>

                    <div class="checkbox" style="margin-bottom:0;">
                        <label>
                            <input type="checkbox" name="is_warranty" value="1"> Perbaikan masih dalam masa garansi (Warranty)
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSubmitMaint" class="btn btn-success">
                        <i class="fa fa-save fa-fw"></i> Konfirmasi &amp; Simpan ke Maintenance
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('moar_scripts')
<script>
(function() {
    var currentQueueId = null;
    var candidatesBaseUrl = "{{ url('analisa/fpb-maintenance') }}";

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderCandidates(list) {
        var box = document.getElementById('candidateListBox');
        var hiddenInput = document.getElementById('selectedAssetId');
        hiddenInput.value = '';

        if (!list || list.length === 0) {
            box.innerHTML = '<div class="text-center" style="padding:18px; color:#dc2626;">Tidak ada kandidat aset ditemukan. Coba ketik di kotak pencarian di atas atau tandai sebagai <strong>Aset Belum Terdaftar</strong>.</div>';
            return;
        }

        var html = '';
        list.forEach(function(a, idx) {
            var isFirst = (idx === 0 && a.match_score > 10);
            if (isFirst) {
                hiddenInput.value = a.id;
            }
            var hints = (a.match_hints && a.match_hints.length)
                ? '<span class="label label-info" style="margin-left:6px;">Cocok: ' + escapeHtml(a.match_hints.join(', ')) + '</span>'
                : '';
            html += '<div class="candidate-item ' + (isFirst ? 'selected' : '') + '" data-asset-id="' + a.id + '">' +
                '<input type="radio" name="candidate_radio" value="' + a.id + '" ' + (isFirst ? 'checked' : '') + ' style="margin-top:3px;">' +
                '<div style="flex:1;">' +
                    '<div><strong>' + escapeHtml(a.asset_tag || ('#' + a.id)) + '</strong> &mdash; ' + escapeHtml(a.asset_name || a.model_name || '-') + hints + '</div>' +
                    '<div style="font-size:11.5px; opacity:0.85;">' +
                        'Model: ' + escapeHtml(a.model_name || '-') +
                        ' &bull; Kategori: ' + escapeHtml(a.category_name || '-') +
                        ' &bull; Lokasi: ' + escapeHtml(a.location_name || '-') +
                        (a.assigned_user ? ' &bull; Pemakai: ' + escapeHtml(a.assigned_user) : '') +
                    '</div>' +
                '</div>' +
            '</div>';
        });
        box.innerHTML = html;

        box.querySelectorAll('.candidate-item').forEach(function(el) {
            el.addEventListener('click', function() {
                box.querySelectorAll('.candidate-item').forEach(function(x) { x.classList.remove('selected'); });
                el.classList.add('selected');
                el.querySelector('input[type="radio"]').checked = true;
                hiddenInput.value = el.getAttribute('data-asset-id');
            });
        });
    }

    function loadCandidates(id, query, allAssets) {
        var box = document.getElementById('candidateListBox');
        box.innerHTML = '<div class="text-center" style="padding:18px; color:#64748b;"><i class="fa fa-spinner fa-spin"></i> Mencari kandidat aset...</div>';

        var url = candidatesBaseUrl + '/' + id + '/candidates';
        var params = [];
        if (query) params.push('q=' + encodeURIComponent(query));
        if (allAssets) params.push('all_assets=1');
        if (params.length) url += '?' + params.join('&');

        fetch(url, { credentials: 'same-origin' })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (!query && !allAssets && data.item && data.prefill) {
                    document.getElementById('fpbModalSummary').innerHTML =
                        '<strong>' + escapeHtml(data.item.fpb_no) + '</strong> (' + escapeHtml(data.item.cabang) + ' &bull; ' + escapeHtml(data.item.tanggal) + ')<br>' +
                        '<span>' + escapeHtml(data.item.uraian_barang) + '</span>' +
                        (data.item.tujuan ? '<br><small>Tujuan: ' + escapeHtml(data.item.tujuan) + '</small>' : '');

                    document.getElementById('maintNameInput').value = data.prefill.name || '';
                    document.getElementById('maintTypeInput').value = data.prefill.asset_maintenance_type || 'Repair';
                    document.getElementById('maintSupplierInput').value = data.prefill.supplier_id || '';
                    document.getElementById('maintStartInput').value = data.prefill.start_date || '';
                    document.getElementById('maintEndInput').value = data.prefill.completion_date || '';
                    document.getElementById('maintCostInput').value = data.prefill.cost != null ? data.prefill.cost : 0;
                    document.getElementById('maintNotesInput').value = data.prefill.notes || '';
                }
                renderCandidates(data.candidates || []);
            })
            .catch(function() {
                box.innerHTML = '<div class="text-center text-danger" style="padding:18px;">Gagal memuat kandidat aset.</div>';
            });
    }

    document.querySelectorAll('.btn-open-confirm').forEach(function(btn) {
        btn.addEventListener('click', function() {
            currentQueueId = btn.getAttribute('data-id');
            document.getElementById('fpbConfirmForm').action = candidatesBaseUrl + '/' + currentQueueId + '/confirm';
            document.getElementById('assetCandidateSearch').value = '';
            $('#fpbConfirmModal').modal('show');
            loadCandidates(currentQueueId, '', false);
        });
    });

    document.getElementById('btnSearchAllAssets').addEventListener('click', function() {
        if (!currentQueueId) return;
        loadCandidates(currentQueueId, document.getElementById('assetCandidateSearch').value.trim(), true);
    });

    document.getElementById('assetCandidateSearch').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            if (!currentQueueId) return;
            loadCandidates(currentQueueId, this.value.trim(), true);
        }
    });

    document.getElementById('btnResetSmartCandidates').addEventListener('click', function() {
        if (!currentQueueId) return;
        document.getElementById('assetCandidateSearch').value = '';
        loadCandidates(currentQueueId, '', false);
    });

    document.getElementById('fpbConfirmForm').addEventListener('submit', function(e) {
        if (!document.getElementById('selectedAssetId').value) {
            e.preventDefault();
            alert('Silakan pilih salah satu aset Snipe-IT terlebih dahulu.');
        }
    });
})();
</script>
@stop
