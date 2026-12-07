@extends('layouts/default')

{{-- Page title --}}
@section('title')
Analisa Hardware — Pemetaan Processor PC
@parent
@stop

{{-- Page header & breadcrumbs --}}
@section('header_right')
    <a href="{{ route('hardware.analisa.index', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn btn-success btn-xs" style="margin-right: 4px; padding: 4px 10px; font-weight: 600;">
        <i class="fa fa-file-excel-o fa-fw"></i> Export Excel
    </a>
    <a href="{{ route('components.stock_summary') }}" class="btn btn-info btn-xs" style="margin-right: 4px; padding: 4px 8px;">
        <i class="fa fa-cubes fa-fw"></i> Akumulasi Stok
    </a>
    <a href="{{ route('components.mutation_log') }}" class="btn btn-warning btn-xs" style="margin-right: 4px; padding: 4px 8px;">
        <i class="fa fa-history fa-fw"></i> Log Mutasi
    </a>
    <a href="{{ route('hardware.index') }}" class="btn btn-default btn-xs" style="padding: 4px 8px;">
        <i class="fa fa-desktop fa-fw"></i> Semua Aset PC
    </a>
@stop

{{-- Page content --}}
@section('content')

<style>
/* Bento KPI Metrics Box */
.kpi-metric-box {
    min-height: 85px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    margin-bottom: 15px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
    display: flex;
    overflow: hidden;
    text-decoration: none !important;
}
.kpi-metric-box:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.kpi-metric-box .box-icon {
    width: 85px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    color: #ffffff;
    flex-shrink: 0;
}
.kpi-metric-box .box-content {
    padding: 10px 15px;
    flex-grow: 1;
}
.kpi-metric-box .box-label {
    font-size: 11.5px;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.5px;
    color: #64748b;
    margin-bottom: 2px;
}
.kpi-metric-box .box-value {
    font-size: 26px;
    font-weight: 800;
    line-height: 1.1;
    margin-bottom: 4px;
}
.kpi-metric-box .box-desc {
    font-size: 11px;
    color: #94a3b8;
    margin: 0;
}

.kpi-amber { border-top: 3px solid #d97706; }
.kpi-amber .box-icon { background: linear-gradient(135deg, #f59e0b, #d97706); }
.kpi-amber .box-value { color: #d97706; }

.kpi-orange { border-top: 3px solid #ea580c; }
.kpi-orange .box-icon { background: linear-gradient(135deg, #fb923c, #ea580c); }
.kpi-orange .box-value { color: #ea580c; }

.kpi-emerald { border-top: 3px solid #10b981; }
.kpi-emerald .box-icon { background: linear-gradient(135deg, #34d399, #10b981); }
.kpi-emerald .box-value { color: #059669; }

.kpi-indigo { border-top: 3px solid #6366f1; }
.kpi-indigo .box-icon { background: linear-gradient(135deg, #818cf8, #6366f1); }
.kpi-indigo .box-value { color: #4f46e5; }

/* Main Card Container */
.hardware-card {
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    border: 1px solid #e2e8f0;
    margin-bottom: 25px;
    background: #ffffff;
}

/* Tabs Header */
.cpu-nav-tabs {
    border-bottom: 2px solid #e2e8f0;
    background: #f8fafc;
    padding: 10px 15px 0 15px;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}
.cpu-nav-tabs .nav-tab-item {
    padding: 9px 16px;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    text-decoration: none;
    border-radius: 6px 6px 0 0;
    border: 1px solid transparent;
    border-bottom: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.15s ease;
    margin-bottom: -2px;
}
.cpu-nav-tabs .nav-tab-item:hover {
    color: #0284c7;
    background-color: #f1f5f9;
}
.cpu-nav-tabs .nav-tab-item.active {
    color: #0284c7;
    background-color: #ffffff;
    border-color: #cbd5e1 #cbd5e1 #ffffff;
    border-top: 3px solid #0284c7;
    font-weight: 700;
}
.cpu-nav-tabs .badge-pill {
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 700;
}

/* Filter Box */
.filter-box-bar {
    padding: 16px 20px;
    background-color: #ffffff;
    border-bottom: 1px solid #f1f5f9;
}
.filter-box-bar .form-control {
    font-size: 12.5px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    height: 34px;
}
.filter-box-bar .form-control:focus {
    border-color: #0284c7;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
}

/* Table Styling */
.table-hardware {
    margin-bottom: 0;
    font-size: 12.5px;
}
.table-hardware thead th {
    background-color: #f8fafc;
    color: #334155;
    font-weight: 700;
    font-size: 11.5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #e2e8f0 !important;
    padding: 12px 14px;
    vertical-align: middle;
}
.table-hardware tbody td {
    padding: 11px 14px;
    vertical-align: middle;
    border-top: 1px solid #f1f5f9;
    color: #1e293b;
}
.table-hardware tbody tr:hover {
    background-color: #f8fafc;
}

/* Badges */
.badge-tag {
    font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, Courier, monospace;
    font-weight: 700;
    font-size: 11.5px;
    padding: 4px 8px;
    border-radius: 4px;
    background-color: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    display: inline-block;
    white-space: nowrap;
    text-decoration: none !important;
}
.badge-tag:hover {
    background-color: #dbeafe;
    color: #1e40af;
}

.badge-cpu-pentium {
    background-color: #fef3c7;
    color: #b45309;
    border: 1px solid #fde68a;
    font-weight: 700;
    padding: 4px 9px;
    border-radius: 5px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
}
.badge-cpu-noncore {
    background-color: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fecaca;
    font-weight: 700;
    padding: 4px 9px;
    border-radius: 5px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
}
.badge-cpu-core {
    background-color: #dcfce7;
    color: #15803d;
    border: 1px solid #bbf7d0;
    font-weight: 700;
    padding: 4px 9px;
    border-radius: 5px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
}
.badge-cpu-default {
    background-color: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
    font-weight: 600;
    padding: 4px 9px;
    border-radius: 5px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
}

.badge-spec {
    font-size: 11px;
    font-weight: 600;
    padding: 2px 6px;
    border-radius: 4px;
    background-color: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
    display: inline-block;
}

.live-alert-banner {
    background: linear-gradient(135deg, #eff6ff 0%, #f0fdf4 100%);
    border: 1px solid #bfdbfe;
    border-left: 4px solid #0284c7;
    border-radius: 6px;
    padding: 10px 15px;
    margin-bottom: 18px;
    font-size: 12px;
    color: #1e3a8a;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}

.pagination-footer {
    padding: 14px 20px;
    border-top: 1px solid #f1f5f9;
    background-color: #ffffff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    border-bottom-left-radius: 8px;
    border-bottom-right-radius: 8px;
}
.pagination-footer .pagination {
    margin: 0;
}
/* Dark Mode Support (Snipe-IT html[data-theme="dark"]) */
html[data-theme="dark"] .kpi-metric-box,
html[data-theme="dark"] .hardware-card {
    background: #1e293b !important;
    border-color: #334155 !important;
    color: #f1f5f9 !important;
}
html[data-theme="dark"] .kpi-metric-box .box-label { color: #cbd5e1 !important; }
html[data-theme="dark"] .kpi-metric-box .box-desc { color: #94a3b8 !important; }
html[data-theme="dark"] .cpu-nav-tabs,
html[data-theme="dark"] .filter-box-bar,
html[data-theme="dark"] .pagination-footer {
    background-color: #0f172a !important;
    border-color: #334155 !important;
}
html[data-theme="dark"] .cpu-nav-tabs .nav-tab-item {
    color: #cbd5e1 !important;
}
html[data-theme="dark"] .cpu-nav-tabs .nav-tab-item:hover {
    background-color: #1e293b !important;
    color: #38bdf8 !important;
}
html[data-theme="dark"] .cpu-nav-tabs .nav-tab-item.active {
    background-color: #1e293b !important;
    color: #38bdf8 !important;
    border-color: #334155 #334155 #1e293b !important;
}
html[data-theme="dark"] .filter-box-bar .form-control {
    background-color: #1e293b !important;
    color: #f1f5f9 !important;
    border-color: #475569 !important;
}
html[data-theme="dark"] .filter-box-bar .btn-default,
html[data-theme="dark"] .hardware-card .btn-default {
    background-color: #1e293b !important;
    color: #e2e8f0 !important;
    border-color: #475569 !important;
}
html[data-theme="dark"] .live-alert-banner {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
    border-color: #334155 !important;
    color: #bae6fd !important;
}
html[data-theme="dark"] .table-hardware { background-color: #1e293b !important; }
html[data-theme="dark"] .table-hardware thead th {
    background-color: #0f172a !important;
    color: #cbd5e1 !important;
    border-bottom-color: #334155 !important;
}
html[data-theme="dark"] .table-hardware tbody td {
    border-top-color: #334155 !important;
    color: #e2e8f0 !important;
}
html[data-theme="dark"] .table-hardware tbody tr:hover { background-color: #263349 !important; }
html[data-theme="dark"] .badge-tag {
    background-color: #172554 !important;
    color: #93c5fd !important;
    border-color: #1d4ed8 !important;
}
html[data-theme="dark"] .badge-spec,
html[data-theme="dark"] .badge-cpu-default {
    background-color: #334155 !important;
    color: #e2e8f0 !important;
    border-color: #475569 !important;
}
html[data-theme="dark"] .hardware-card [style*="background: #fffbeb"] {
    background: #1e293b !important;
    border-bottom-color: #78350f !important;
}
html[data-theme="dark"] .hardware-card [style*="color: #92400e"] { color: #fcd34d !important; }
html[data-theme="dark"] .hardware-card [style*="color: #0f172a"],
html[data-theme="dark"] .hardware-card [style*="color: #1e293b"],
html[data-theme="dark"] .hardware-card [style*="color: #334155"] {
    color: #f1f5f9 !important;
}
html[data-theme="dark"] .hardware-card [style*="color: #64748b"],
html[data-theme="dark"] .hardware-card [style*="color: #475569"] {
    color: #94a3b8 !important;
}
html[data-theme="dark"] .hardware-card [style*="background-color: #f1f5f9"] {
    background-color: #334155 !important;
    border-color: #475569 !important;
    color: #cbd5e1 !important;
}
</style>

{{-- Live Info Banner --}}
<div class="live-alert-banner">
    <div>
        <i class="fa fa-refresh text-blue" style="margin-right: 6px;"></i>
        <strong>Sistem Analisa Real-Time:</strong> Data di bawah dihasilkan langsung dari database aset secara live. Ketika spesifikasi processor PC di-update melalui tombol <strong>Edit Spek</strong>, perubahan akan langsung tercermin secara otomatis di daftar ini.
    </div>
    <div>
        <span class="badge" style="background:#0284c7; padding: 4px 8px; font-weight: 600;">
            <i class="fa fa-database"></i> Live Query Engine
        </span>
    </div>
</div>

{{-- Bento KPI Metrics Row --}}
<div class="row">
    {{-- KPI 1: Pentium Series --}}
    <div class="col-md-3 col-sm-6 col-xs-12">
        <a href="{{ route('hardware.analisa.index', ['cpu_type' => 'pentium']) }}" class="kpi-metric-box kpi-amber">
            <div class="box-icon"><i class="fa fa-microchip"></i></div>
            <div class="box-content">
                <div class="box-label">INTEL PENTIUM</div>
                <div class="box-value">{{ number_format($countPentium) }} <span style="font-size: 14px; font-weight: normal; color: #94a3b8;">unit</span></div>
                <p class="box-desc">Target utama peremajaan PC</p>
            </div>
        </a>
    </div>

    {{-- KPI 2: Semua Non-Core --}}
    <div class="col-md-3 col-sm-6 col-xs-12">
        <a href="{{ route('hardware.analisa.index', ['cpu_type' => 'noncore']) }}" class="kpi-metric-box kpi-orange">
            <div class="box-icon"><i class="fa fa-hourglass-half"></i></div>
            <div class="box-content">
                <div class="box-label">TOTAL NON-CORE</div>
                <div class="box-value">{{ number_format($countNonCore) }} <span style="font-size: 14px; font-weight: normal; color: #94a3b8;">unit</span></div>
                <p class="box-desc">Pentium ({{ $countPentium }}) + Celeron/Atom ({{ $countCeleronAtom }})</p>
            </div>
        </a>
    </div>

    {{-- KPI 3: Core Series --}}
    <div class="col-md-3 col-sm-6 col-xs-12">
        <a href="{{ route('hardware.analisa.index', ['cpu_type' => 'core']) }}" class="kpi-metric-box kpi-emerald">
            <div class="box-icon"><i class="fa fa-check-circle"></i></div>
            <div class="box-content">
                <div class="box-label">CORE SERIES</div>
                <div class="box-value">{{ number_format($countCore) }} <span style="font-size: 14px; font-weight: normal; color: #94a3b8;">unit</span></div>
                <p class="box-desc">Intel Core i3, i5, i7 (Standar)</p>
            </div>
        </a>
    </div>

    {{-- KPI 4: Total Terdata --}}
    <div class="col-md-3 col-sm-6 col-xs-12">
        <a href="{{ route('hardware.analisa.index', ['cpu_type' => 'all']) }}" class="kpi-metric-box kpi-indigo">
            <div class="box-icon"><i class="fa fa-desktop"></i></div>
            <div class="box-content">
                <div class="box-label">TOTAL PC TERDATA</div>
                <div class="box-value">{{ number_format($countAllWithCpu) }} <span style="font-size: 14px; font-weight: normal; color: #94a3b8;">unit</span></div>
                <p class="box-desc">Seluruh unit PC dengan info CPU</p>
            </div>
        </a>
    </div>
</div>

{{-- Main Analysis Card --}}
<div class="hardware-card">
    
    {{-- Quick Tabs --}}
    <div class="cpu-nav-tabs">
        <a href="{{ route('hardware.analisa.index', array_merge(request()->except(['page', 'cpu_type']), ['cpu_type' => 'pentium'])) }}" 
           class="nav-tab-item {{ $cpuType === 'pentium' ? 'active' : '' }}">
            <i class="fa fa-microchip {{ $cpuType === 'pentium' ? 'text-yellow' : 'text-muted' }}"></i>
            Pentium Series
            <span class="badge badge-pill {{ $cpuType === 'pentium' ? 'bg-yellow' : 'bg-gray' }}">{{ $countPentium }}</span>
        </a>

        <a href="{{ route('hardware.analisa.index', array_merge(request()->except(['page', 'cpu_type']), ['cpu_type' => 'noncore'])) }}" 
           class="nav-tab-item {{ $cpuType === 'noncore' ? 'active' : '' }}">
            <i class="fa fa-hourglass-half {{ $cpuType === 'noncore' ? 'text-red' : 'text-muted' }}"></i>
            Semua Non-Core (Pentium + Celeron + Atom)
            <span class="badge badge-pill {{ $cpuType === 'noncore' ? 'bg-red' : 'bg-gray' }}">{{ $countNonCore }}</span>
        </a>

        <a href="{{ route('hardware.analisa.index', array_merge(request()->except(['page', 'cpu_type']), ['cpu_type' => 'celeron_atom'])) }}" 
           class="nav-tab-item {{ $cpuType === 'celeron_atom' ? 'active' : '' }}">
            <i class="fa fa-exclamation-triangle {{ $cpuType === 'celeron_atom' ? 'text-orange' : 'text-muted' }}"></i>
            Celeron & Atom
            <span class="badge badge-pill {{ $cpuType === 'celeron_atom' ? 'bg-orange' : 'bg-gray' }}">{{ $countCeleronAtom }}</span>
        </a>

        <a href="{{ route('hardware.analisa.index', array_merge(request()->except(['page', 'cpu_type']), ['cpu_type' => 'core'])) }}" 
           class="nav-tab-item {{ $cpuType === 'core' ? 'active' : '' }}">
            <i class="fa fa-check-circle {{ $cpuType === 'core' ? 'text-green' : 'text-muted' }}"></i>
            Core Series (i3/i5/i7)
            <span class="badge badge-pill {{ $cpuType === 'core' ? 'bg-green' : 'bg-gray' }}">{{ $countCore }}</span>
        </a>

        <a href="{{ route('hardware.analisa.index', array_merge(request()->except(['page', 'cpu_type']), ['cpu_type' => 'all'])) }}" 
           class="nav-tab-item {{ $cpuType === 'all' ? 'active' : '' }}">
            <i class="fa fa-list-ul {{ $cpuType === 'all' ? 'text-blue' : 'text-muted' }}"></i>
            Semua CPU Terdata
            <span class="badge badge-pill {{ $cpuType === 'all' ? 'bg-blue' : 'bg-gray' }}">{{ $countAllWithCpu }}</span>
        </a>
    </div>

    {{-- Filter Bar --}}
    <div class="filter-box-bar">
        <form method="GET" action="{{ route('hardware.analisa.index') }}" id="hardwareFilterForm">
            <input type="hidden" name="cpu_type" value="{{ $cpuType }}">

            <div class="row">
                {{-- Specific Processor Variant Dropdown --}}
                <div class="col-md-3 col-sm-6" style="margin-bottom: 10px;">
                    <label style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; margin-bottom: 4px; display: block;">
                        <i class="fa fa-microchip"></i> Varian Processor
                    </label>
                    <select name="specific_cpu" class="form-control select2" onchange="this.form.submit()">
                        <option value="all">Semua Varian Processor</option>
                        @foreach ($allProcessorVariants as $variant)
                            @if (!empty($variant->cpu))
                                <option value="{{ $variant->cpu }}" {{ $specificCpu === $variant->cpu ? 'selected' : '' }}>
                                    {{ $variant->cpu }} ({{ $variant->count }} unit)
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                {{-- Filter Perusahaan --}}
                <div class="col-md-2 col-sm-6" style="margin-bottom: 10px;">
                    <label style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; margin-bottom: 4px; display: block;">
                        <i class="fa fa-building"></i> Perusahaan
                    </label>
                    <select name="company_id" class="form-control" onchange="this.form.submit()">
                        <option value="all">Semua Perusahaan</option>
                        @foreach ($companies as $comp)
                            <option value="{{ $comp->id }}" {{ (string)$companyId === (string)$comp->id ? 'selected' : '' }}>
                                {{ $comp->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Lokasi --}}
                <div class="col-md-2 col-sm-6" style="margin-bottom: 10px;">
                    <label style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; margin-bottom: 4px; display: block;">
                        <i class="fa fa-map-marker"></i> Lokasi
                    </label>
                    <select name="location_id" class="form-control" onchange="this.form.submit()">
                        <option value="all">Semua Lokasi</option>
                        @foreach ($locations as $loc)
                            <option value="{{ $loc->id }}" {{ (string)$locationId === (string)$loc->id ? 'selected' : '' }}>
                                {{ $loc->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Status --}}
                <div class="col-md-2 col-sm-6" style="margin-bottom: 10px;">
                    <label style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; margin-bottom: 4px; display: block;">
                        <i class="fa fa-tag"></i> Status Aset
                    </label>
                    <select name="status_id" class="form-control" onchange="this.form.submit()">
                        <option value="all">Semua Status</option>
                        @foreach ($statuses as $stat)
                            <option value="{{ $stat->id }}" {{ (string)$statusId === (string)$stat->id ? 'selected' : '' }}>
                                {{ $stat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Per Page --}}
                <div class="col-md-1 col-sm-4" style="margin-bottom: 10px;">
                    <label style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; margin-bottom: 4px; display: block;">
                        Baris
                    </label>
                    <select name="per_page" class="form-control" onchange="this.form.submit()">
                        <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                        <option value="250" {{ $perPage == 250 ? 'selected' : '' }}>250</option>
                    </select>
                </div>

                {{-- Search & Reset --}}
                <div class="col-md-2 col-sm-8" style="margin-bottom: 10px;">
                    <label style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; margin-bottom: 4px; display: block;">
                        <i class="fa fa-search"></i> Cari Data
                    </label>
                    <div class="input-group" style="width: 100%;">
                        <input type="text" name="search" class="form-control" placeholder="Tag, Nama, User, CPU..." value="{{ $search }}">
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-primary btn-sm" style="height: 34px;">
                                <i class="fa fa-search"></i>
                            </button>
                            @if (!empty($search) || $specificCpu !== 'all' || $companyId !== 'all' || $locationId !== 'all' || $statusId !== 'all')
                                <a href="{{ route('hardware.analisa.index', ['cpu_type' => $cpuType]) }}" class="btn btn-default btn-sm" style="height: 34px;" title="Reset Filter">
                                    <i class="fa fa-refresh text-danger"></i>
                                </a>
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Waiting List Bulk Action Bar --}}
    <div style="padding: 10px 20px; background: #fffbeb; border-bottom: 1px solid #fde68a; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <button type="button" id="btnAddToWaitingList" class="btn btn-warning btn-sm" style="font-weight: 700;" disabled>
                <i class="fa fa-plus-circle"></i> Masukkan ke Waiting List (<span id="wlSelectedCount">0</span>)
            </button>
            <span style="font-size: 12px; color: #92400e;">
                Centang aset yang akan dijadwalkan upgrade, lalu klik tombol di samping.
            </span>
        </div>
        <a href="{{ route('hardware.upgrade_waiting_list') }}" class="btn btn-default btn-sm" style="font-weight: 600;">
            <i class="fa fa-list-alt text-yellow"></i> Buka Waiting List Upgrade ({{ count($waitingAssetIds ?? []) }})
        </a>
    </div>

    {{-- Data Table --}}
    <div class="table-responsive">
        <table class="table table-hardware">
            <thead>
                <tr>
                    <th style="width: 36px; text-align: center;">
                        <input type="checkbox" id="wlCheckAll" title="Pilih semua yang belum masuk Waiting List">
                    </th>
                    <th style="width: 45px; text-align: center;">No.</th>
                    <th style="width: 130px;">Tag Aset</th>
                    <th style="min-width: 160px;">Nama Perangkat & Model</th>
                    <th style="min-width: 140px;">Pengguna (User)</th>
                    <th style="min-width: 150px;">Perusahaan & Lokasi</th>
                    <th style="min-width: 180px;">Processor (CPU)</th>
                    <th style="min-width: 150px;">RAM & Storage</th>
                    <th style="width: 120px;">Status</th>
                    <th style="width: 130px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($assets as $asset)
                    @php
                        $cpu = $asset->processor ?: '-';
                        $isPentium = stripos($cpu, 'Pentium') !== false;
                        $isCeleron = stripos($cpu, 'Celeron') !== false || stripos($cpu, 'Atom') !== false;
                        $isCore = stripos($cpu, 'Core') !== false || stripos($cpu, 'i3') !== false || stripos($cpu, 'i5') !== false || stripos($cpu, 'i7') !== false;
                        $inWaitingList = in_array($asset->id, $waitingAssetIds ?? []);
                    @endphp
                    <tr>
                        {{-- Checkbox Waiting List --}}
                        <td style="text-align: center;">
                            @if ($inWaitingList)
                                <span class="label label-warning" title="Sudah ada di Waiting List Upgrade"><i class="fa fa-clock-o"></i></span>
                            @else
                                <input type="checkbox" class="wl-asset-cb" value="{{ $asset->id }}">
                            @endif
                        </td>

                        {{-- No --}}
                        <td style="text-align: center; color: #64748b; font-weight: 600;">
                            {{ ($assets->currentPage() - 1) * $assets->perPage() + $loop->iteration }}
                        </td>

                        {{-- Tag Aset --}}
                        <td>
                            <a href="{{ route('hardware.show', $asset->id) }}" class="badge-tag" target="_blank" title="Buka Detail Aset">
                                {{ $asset->asset_tag }}
                            </a>
                        </td>

                        {{-- Nama & Model --}}
                        <td>
                            <div style="font-weight: 700; color: #0f172a;">
                                <a href="{{ route('hardware.show', $asset->id) }}" target="_blank" style="color: #0f172a;">
                                    {{ $asset->asset_name ?: 'Unnamed Device' }}
                                </a>
                            </div>
                            <div style="font-size: 11.5px; color: #64748b; margin-top: 2px;">
                                <i class="fa fa-cube text-muted" style="margin-right: 2px;"></i>
                                {{ $asset->model_name ?: '-' }}
                                @if (!empty($asset->category_name))
                                    &bull; <span class="text-muted">{{ $asset->category_name }}</span>
                                @endif
                            </div>
                        </td>

                        {{-- Pengguna --}}
                        <td>
                            @if (!empty(trim($asset->assigned_user)))
                                <div style="font-weight: 600; color: #1e293b;">
                                    <i class="fa fa-user-circle text-muted" style="margin-right: 4px;"></i>
                                    {{ trim($asset->assigned_user) }}
                                </div>
                            @else
                                <span class="badge" style="background-color: #f1f5f9; color: #64748b; font-size: 11px; font-weight: 600; border: 1px solid #e2e8f0;">
                                    <i class="fa fa-inbox"></i> Belum Digunakan
                                </span>
                            @endif
                        </td>

                        {{-- Perusahaan & Lokasi --}}
                        <td>
                            @if (!empty($asset->company_name))
                                <div style="font-weight: 600; color: #334155;">
                                    <i class="fa fa-building text-muted" style="margin-right: 4px;"></i>
                                    {{ $asset->company_name }}
                                </div>
                            @endif
                            <div style="font-size: 11.5px; color: #64748b; margin-top: 2px;">
                                <i class="fa fa-map-marker text-muted" style="margin-right: 4px;"></i>
                                {{ $asset->location_name ?: 'Lokasi Belum Ditentukan' }}
                            </div>
                        </td>

                        {{-- Processor Badge --}}
                        <td>
                            @if ($isPentium)
                                <span class="badge-cpu-pentium">
                                    <i class="fa fa-microchip"></i> {{ $cpu }}
                                </span>
                            @elseif ($isCeleron)
                                <span class="badge-cpu-noncore">
                                    <i class="fa fa-microchip"></i> {{ $cpu }}
                                </span>
                            @elseif ($isCore)
                                <span class="badge-cpu-core">
                                    <i class="fa fa-microchip"></i> {{ $cpu }}
                                </span>
                            @else
                                <span class="badge-cpu-default">
                                    <i class="fa fa-microchip"></i> {{ $cpu }}
                                </span>
                            @endif
                        </td>

                        {{-- RAM & Storage --}}
                        <td>
                            <div style="margin-bottom: 3px;">
                                <span class="badge-spec" title="RAM">
                                    <i class="fa fa-server" style="color: #64748b;"></i> 
                                    {{ $asset->ram_type ?: 'RAM' }} {{ $asset->ram_size ? ' ' . $asset->ram_size : '-' }}
                                </span>
                            </div>
                            <div>
                                <span class="badge-spec" title="Storage / Harddisk">
                                    <i class="fa fa-hdd-o" style="color: #64748b;"></i> 
                                    {{ $asset->disk_type ?: 'DISK' }} {{ $asset->disk_size ? ' ' . $asset->disk_size : '-' }}
                                </span>
                            </div>
                        </td>

                        {{-- Status --}}
                        <td>
                            <span class="label" style="background-color: #3b82f6; font-size: 11px; padding: 3px 7px;">
                                {{ $asset->status_name ?: 'Active' }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td style="text-align: center;">
                            <div class="btn-group">
                                <a href="{{ url('hardware/' . $asset->id . '/edit') }}" target="_blank" class="btn btn-warning btn-xs" style="padding: 3px 8px; font-weight: 600;" title="Edit Spesifikasi Processor saat Upgrade Selesai">
                                    <i class="fa fa-pencil"></i> Edit Spek
                                </a>
                                <a href="{{ route('hardware.show', $asset->id) }}" target="_blank" class="btn btn-default btn-xs" style="padding: 3px 8px;" title="Lihat Detail Aset">
                                    <i class="fa fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align: center; padding: 45px 20px !important;">
                            <div style="color: #94a3b8; margin-bottom: 12px;">
                                <i class="fa fa-desktop fa-3x"></i>
                            </div>
                            <h4 style="color: #475569; font-weight: 700; margin-bottom: 6px;">Tidak Ditemukan Perangkat PC</h4>
                            <p style="color: #94a3b8; font-size: 12.5px; margin-bottom: 15px;">
                                Tidak ada perangkat yang cocok dengan kriteria filter processor atau pencarian yang dipilih.
                            </p>
                            <a href="{{ route('hardware.analisa.index') }}" class="btn btn-default btn-sm">
                                <i class="fa fa-refresh"></i> Reset Semua Filter
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Footer Pagination --}}
    @if ($assets->hasPages())
        <div class="pagination-footer">
            <div style="font-size: 12px; color: #64748b;">
                Menampilkan <strong>{{ $assets->firstItem() }}</strong> &ndash; <strong>{{ $assets->lastItem() }}</strong> dari <strong>{{ number_format($assets->total()) }}</strong> unit PC
            </div>
            <div>
                {!! $assets->links() !!}
            </div>
        </div>
    @else
        <div class="pagination-footer">
            <div style="font-size: 12px; color: #64748b;">
                Menampilkan <strong>{{ number_format($assets->total()) }}</strong> total unit PC
            </div>
        </div>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var checkAll = document.getElementById('wlCheckAll');
    var btnAdd = document.getElementById('btnAddToWaitingList');
    var countEl = document.getElementById('wlSelectedCount');

    function getCheckedBoxes() {
        return Array.prototype.slice.call(document.querySelectorAll('.wl-asset-cb:checked'));
    }

    function updateCounter() {
        var checked = getCheckedBoxes();
        if (countEl) countEl.textContent = checked.length;
        if (btnAdd) btnAdd.disabled = checked.length === 0;
    }

    if (checkAll) {
        checkAll.addEventListener('change', function () {
            var boxes = document.querySelectorAll('.wl-asset-cb');
            for (var i = 0; i < boxes.length; i++) {
                boxes[i].checked = checkAll.checked;
            }
            updateCounter();
        });
    }

    document.addEventListener('change', function (e) {
        if (e.target && e.target.classList && e.target.classList.contains('wl-asset-cb')) {
            updateCounter();
        }
    });

    if (btnAdd) {
        btnAdd.addEventListener('click', function () {
            var ids = getCheckedBoxes().map(function (cb) { return cb.value; });
            if (!ids.length) return;
            btnAdd.disabled = true;
            btnAdd.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';

            fetch('{{ route('hardware.upgrade_waiting_list.add') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ asset_ids: ids })
            })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res && res.success) {
                    alert(res.message);
                    window.location.reload();
                } else {
                    alert((res && res.message) ? res.message : 'Gagal menambahkan ke Waiting List.');
                    btnAdd.disabled = false;
                    btnAdd.innerHTML = '<i class="fa fa-plus-circle"></i> Masukkan ke Waiting List (<span id="wlSelectedCount">' + ids.length + '</span>)';
                }
            })
            .catch(function () {
                alert('Terjadi kesalahan jaringan.');
                btnAdd.disabled = false;
            });
        });
    }
});
</script>

@stop
