@extends('layouts/default')

{{-- Page title --}}
@section('title')
Report by Category — Akumulasi & Sebaran Status Aset IT
@parent
@stop

{{-- Page header & actions --}}
@section('header_right')
    <a href="{{ route('reports.by_category.export', request()->all()) }}" id="btn-export-excel" class="btn btn-success btn-sm" style="margin-right: 5px; font-weight: 600; border-radius: 6px;">
        <i class="fa fa-file-excel-o fa-fw"></i> Export Excel
    </a>
    <button type="button" class="btn btn-default btn-sm" onclick="window.print()" style="margin-right: 5px; font-weight: 600; border-radius: 6px;">
        <i class="fa fa-print fa-fw"></i> Cetak Laporan
    </button>
    <a href="{{ route('reports.by_category') }}" class="btn btn-primary btn-sm" style="font-weight: 600; border-radius: 6px;">
        <i class="fa fa-refresh fa-fw"></i> Reset Filter
    </a>
@stop

{{-- Page content --}}
@section('content')

<style>
/* Bento KPI Metric Cards */
.kpi-row {
    margin-left: -8px;
    margin-right: -8px;
}
.kpi-col {
    padding-left: 8px;
    padding-right: 8px;
    margin-bottom: 16px;
}
.kpi-card {
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    background: #ffffff;
    border: 1px solid #e2e8f0;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    overflow: hidden;
    position: relative;
    cursor: pointer;
    user-select: none;
    min-height: 92px;
}
.kpi-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}
.kpi-card.active-filter {
    outline: 3px solid #0284c7;
    box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.25);
}
.kpi-card .card-icon-wrap {
    width: 82px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    color: #ffffff;
    flex-shrink: 0;
}
.kpi-card .card-body-wrap {
    padding: 12px 16px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.kpi-card .card-label {
    font-size: 11px;
    text-transform: uppercase;
    font-weight: 800;
    letter-spacing: 0.6px;
    color: #64748b;
    margin-bottom: 2px;
}
.kpi-card .card-number {
    font-size: 28px;
    font-weight: 800;
    line-height: 1.1;
    margin-bottom: 3px;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}
.kpi-card .card-subtext {
    font-size: 11px;
    color: #94a3b8;
    margin: 0;
    font-weight: 500;
}

/* Color Presets */
.kpi-blue { border-top: 4px solid #2563eb; }
.kpi-blue .card-icon-wrap { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
.kpi-blue .card-number { color: #1e40af; }

.kpi-emerald { border-top: 4px solid #10b981; }
.kpi-emerald .card-icon-wrap { background: linear-gradient(135deg, #34d399, #059669); }
.kpi-emerald .card-number { color: #065f46; }

.kpi-cyan { border-top: 4px solid #0284c7; }
.kpi-cyan .card-icon-wrap { background: linear-gradient(135deg, #38bdf8, #0284c7); }
.kpi-cyan .card-number { color: #0369a1; }

.kpi-amber { border-top: 4px solid #f59e0b; }
.kpi-amber .card-icon-wrap { background: linear-gradient(135deg, #fbbf24, #d97706); }
.kpi-amber .card-number { color: #b45309; }

.kpi-rose { border-top: 4px solid #e11d48; }
.kpi-rose .card-icon-wrap { background: linear-gradient(135deg, #f43f5e, #be123c); }
.kpi-rose .card-number { color: #9f1239; }

.kpi-purple { border-top: 4px solid #8b5cf6; }
.kpi-purple .card-icon-wrap { background: linear-gradient(135deg, #a78bfa, #6d28d9); }
.kpi-purple .card-number { color: #5b21b6; }

/* Filter Container */
.filter-panel {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    padding: 16px 20px;
    margin-bottom: 20px;
}
.filter-panel label {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #475569;
    margin-bottom: 6px;
}
.filter-panel .form-control {
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    font-size: 12.5px;
    box-shadow: none;
    height: 36px;
}
.filter-panel .form-control:focus {
    border-color: #0284c7;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
}

/* Category Quick Pills */
.category-pills-bar {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    padding: 4px 2px 12px 2px;
    margin-bottom: 15px;
    scrollbar-width: thin;
}
.category-pill {
    white-space: nowrap;
    padding: 7px 14px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 20px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #475569;
    cursor: pointer;
    transition: all 0.15s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none !important;
}
.category-pill:hover {
    background: #f1f5f9;
    color: #0284c7;
    border-color: #94a3b8;
}
.category-pill.active {
    background: #0284c7;
    color: #ffffff;
    border-color: #0284c7;
    box-shadow: 0 2px 6px rgba(2, 132, 199, 0.35);
}
.category-pill .pill-count {
    padding: 1px 7px;
    font-size: 10.5px;
    font-weight: 700;
    border-radius: 10px;
    background: rgba(0,0,0,0.08);
}
.category-pill.active .pill-count {
    background: rgba(255,255,255,0.25);
    color: #ffffff;
}

/* Main Box Card */
.main-box-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
    margin-bottom: 25px;
    overflow: hidden;
    position: relative;
}
.main-box-header {
    padding: 16px 20px;
    border-bottom: 1px solid #e2e8f0;
    background: #f8fafc;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}
.main-box-title {
    font-size: 15px;
    font-weight: 800;
    color: #1e293b;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Loading Overlay */
.table-loading-overlay {
    display: none;
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.75);
    z-index: 50;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(2px);
}
.table-loading-overlay.active {
    display: flex;
}
.spinner-pulse {
    width: 48px;
    height: 48px;
    border: 4px solid #e2e8f0;
    border-top-color: #0284c7;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}
@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Table Specific Badges */
.badge-tag {
    font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, Courier, monospace;
    font-weight: 700;
    font-size: 11.5px;
    padding: 4px 8px;
    border-radius: 4px;
    background-color: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    text-decoration: none !important;
    display: inline-block;
}
.badge-tag:hover {
    background-color: #dbeafe;
    color: #1e40af;
}
.badge-cat {
    font-weight: 700;
    font-size: 11px;
    padding: 3px 8px;
    border-radius: 4px;
    background-color: #f1f5f9;
    color: #334155;
    border: 1px solid #e2e8f0;
    display: inline-block;
}
.badge-ip {
    font-family: monospace;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 7px;
    border-radius: 4px;
    background: #ecfeff;
    color: #0891b2;
    border: 1px solid #a5f3fc;
    display: inline-block;
}
.badge-company {
    font-size: 11px;
    font-weight: 600;
    color: #475569;
}

/* Status Labels */
.label-status {
    display: inline-block;
    padding: 4px 10px;
    font-size: 11px;
    font-weight: 700;
    border-radius: 12px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}
.label-terpasang {
    background-color: #dcfce7 !important;
    color: #15803d !important;
    border: 1px solid #86efac;
}
.label-stock {
    background-color: #e0f2fe !important;
    color: #0369a1 !important;
    border: 1px solid #7dd3fc;
}
.label-perbaikan {
    background-color: #fef3c7 !important;
    color: #b45309 !important;
    border: 1px solid #fde68a;
}
.label-rusak {
    background-color: #ffe4e6 !important;
    color: #be123c !important;
    border: 1px solid #fecdd3;
}
.label-tool {
    background-color: #f3e8ff !important;
    color: #7e22ce !important;
    border: 1px solid #d8b4fe;
}
.label-pinjam {
    background-color: #fef9c3 !important;
    color: #a16207 !important;
    border: 1px solid #fef08a;
}
.label-default {
    background-color: #f1f5f9 !important;
    color: #475569 !important;
    border: 1px solid #cbd5e1;
}

/* Table Hover */
.table-category-report tbody tr:hover {
    background-color: #f8fafc !important;
}

/* Collapsible Category Grid */
.cat-breakdown-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px 14px;
    margin-bottom: 12px;
    transition: all 0.15s ease;
    cursor: pointer;
}
.cat-breakdown-card:hover {
    border-color: #0284c7;
    box-shadow: 0 4px 10px rgba(0,0,0,0.07);
    transform: translateY(-2px);
}
</style>

{{-- Bar Notifikasi / Banner Dinamis --}}
<div id="category-focus-banner" style="background: linear-gradient(90deg, #0284c7, #0369a1); color: #ffffff; border-radius: 8px; padding: 12px 20px; margin-bottom: 20px; display: {{ ($categoryId && $categoryId !== 'all') ? 'flex' : 'none' }}; align-items: center; justify-content: space-between; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);">
    <div style="display: flex; align-items: center; gap: 12px;">
        <i class="fa fa-filter" style="font-size: 22px;"></i>
        <div>
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; opacity: 0.9;">
                Kategori Terpilih
            </div>
            <div id="banner-cat-title" style="font-size: 16px; font-weight: 800;">
                {{ $selectedCategory ? $selectedCategory->name : 'Semua Kategori' }}
            </div>
        </div>
    </div>
    <div>
        <button type="button" class="btn btn-xs btn-default" id="btn-reset-cat" style="font-weight: 700; color: #0369a1; border-radius: 4px; padding: 5px 12px;">
            <i class="fa fa-times fa-fw"></i> Tampilkan Semua Kategori
        </button>
    </div>
</div>

{{-- 1. Bento KPI Metric Cards (Dinamis Live Menyesuaikan Kategori) --}}
<div class="row kpi-row">
    {{-- Card 1: Total Aset --}}
    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-2 kpi-col">
        <div class="kpi-card kpi-blue {{ ($statusId == 'all' || empty($statusId)) ? 'active-filter' : '' }}" data-status="all" title="Klik untuk menampilkan seluruh aset">
            <div class="card-icon-wrap">
                <i class="fa fa-cubes"></i>
            </div>
            <div class="card-body-wrap">
                <div class="card-label">Total Aset</div>
                <div class="card-number" id="kpi-total-val">{{ number_format($kpiData->total_assets, 0, ',', '.') }}</div>
                <div class="card-subtext">Akumulasi aktif</div>
            </div>
        </div>
    </div>

    {{-- Card 2: Asset Terpasang --}}
    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-2 kpi-col">
        <div class="kpi-card kpi-emerald {{ ($statusId == 'terpasang' || $statusId == '4') ? 'active-filter' : '' }}" data-status="terpasang" title="Klik untuk filter Asset Terpasang">
            <div class="card-icon-wrap">
                <i class="fa fa-check-circle"></i>
            </div>
            <div class="card-body-wrap">
                <div class="card-label">Terpasang</div>
                <div class="card-number" id="kpi-terpasang-val">{{ number_format($kpiData->count_terpasang, 0, ',', '.') }}</div>
                <div class="card-subtext">Digunakan staf/lokasi</div>
            </div>
        </div>
    </div>

    {{-- Card 3: Asset Stock --}}
    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-2 kpi-col">
        <div class="kpi-card kpi-cyan {{ ($statusId == 'stock' || $statusId == '2') ? 'active-filter' : '' }}" data-status="stock" title="Klik untuk filter Asset Stock">
            <div class="card-icon-wrap">
                <i class="fa fa-archive"></i>
            </div>
            <div class="card-body-wrap">
                <div class="card-label">Ready Stock</div>
                <div class="card-number" id="kpi-stock-val">{{ number_format($kpiData->count_stock, 0, ',', '.') }}</div>
                <div class="card-subtext">Standby siap deploy</div>
            </div>
        </div>
    </div>

    {{-- Card 4: Dalam Perbaikan --}}
    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-2 kpi-col">
        <div class="kpi-card kpi-amber {{ ($statusId == 'perbaikan' || $statusId == '7') ? 'active-filter' : '' }}" data-status="perbaikan" title="Klik untuk filter Dalam Perbaikan">
            <div class="card-icon-wrap">
                <i class="fa fa-wrench"></i>
            </div>
            <div class="card-body-wrap">
                <div class="card-label">Perbaikan</div>
                <div class="card-number" id="kpi-perbaikan-val">{{ number_format($kpiData->count_perbaikan, 0, ',', '.') }}</div>
                <div class="card-subtext">Servis & perawatan IT</div>
            </div>
        </div>
    </div>

    {{-- Card 5: Rusak & Kanibal --}}
    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-2 kpi-col">
        <div class="kpi-card kpi-rose {{ ($statusId == 'rusak') ? 'active-filter' : '' }}" data-status="rusak" title="Klik untuk filter Rusak & Kanibal">
            <div class="card-icon-wrap">
                <i class="fa fa-times-circle"></i>
            </div>
            <div class="card-body-wrap">
                <div class="card-label">Rusak & BS</div>
                <div class="card-number" id="kpi-rusak-val">{{ number_format($kpiData->count_rusak, 0, ',', '.') }}</div>
                <div class="card-subtext">Unit BS & kanibal</div>
            </div>
        </div>
    </div>

    {{-- Card 6: Tool IT & Lainnya --}}
    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-2 kpi-col">
        <div class="kpi-card kpi-purple {{ ($statusId == 'lainnya') ? 'active-filter' : '' }}" data-status="lainnya" title="Klik untuk filter Tool IT & status lainnya">
            <div class="card-icon-wrap">
                <i class="fa fa-th-large"></i>
            </div>
            <div class="card-body-wrap">
                <div class="card-label">Tool & Lainnya</div>
                <div class="card-number" id="kpi-lainnya-val">{{ number_format($kpiData->count_lainnya, 0, ',', '.') }}</div>
                <div class="card-subtext">Tool IT / pinjam</div>
            </div>
        </div>
    </div>
</div>

{{-- 2. Quick Category Horizontal Scroll Bar (Top Categories) --}}
<div class="category-pills-bar" id="category-pills-container">
    <div class="category-pill {{ ($categoryId == 'all' || empty($categoryId)) ? 'active' : '' }}" data-cat-id="all">
        <i class="fa fa-star fa-fw"></i> Semua Kategori
        <span class="pill-count">{{ number_format($categories->sum('total_assets'), 0, ',', '.') }}</span>
    </div>
    @foreach($categories as $cat)
        <div class="category-pill {{ ($categoryId == $cat->id) ? 'active' : '' }}" data-cat-id="{{ $cat->id }}">
            {{ $cat->name }}
            <span class="pill-count">{{ $cat->total_assets }}</span>
        </div>
    @endforeach
</div>

{{-- 3. Filter Controls Box --}}
<div class="filter-panel">
    <form id="filter-form" method="GET" action="{{ route('reports.by_category') }}">
        <div class="row">
            {{-- Kategori Dropdown --}}
            <div class="col-xs-12 col-sm-6 col-md-3" style="margin-bottom: 12px;">
                <label><i class="fa fa-folder-open-o fa-fw"></i> Filter Kategori Aset</label>
                <select name="category_id" id="filter-category-select" class="form-control select2">
                    <option value="all" {{ ($categoryId == 'all' || empty($categoryId)) ? 'selected' : '' }}>
                        -- Semua Kategori (Akumulasi {{ number_format($categories->sum('total_assets'), 0, ',', '.') }} Unit) --
                    </option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ ($categoryId == $cat->id) ? 'selected' : '' }}>
                            {{ $cat->name }} ({{ $cat->total_assets }} unit)
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Status Dropdown --}}
            <div class="col-xs-12 col-sm-6 col-md-2" style="margin-bottom: 12px;">
                <label><i class="fa fa-tag fa-fw"></i> Status Operasional</label>
                <select name="status_id" id="filter-status-select" class="form-control">
                    <option value="all" {{ ($statusId == 'all' || empty($statusId)) ? 'selected' : '' }}>Semua Status</option>
                    <option value="terpasang" {{ ($statusId == 'terpasang' || $statusId == '4') ? 'selected' : '' }}>Asset Terpasang</option>
                    <option value="stock" {{ ($statusId == 'stock' || $statusId == '2') ? 'selected' : '' }}>Asset Stock</option>
                    <option value="perbaikan" {{ ($statusId == 'perbaikan' || $statusId == '7') ? 'selected' : '' }}>Dalam Perbaikan</option>
                    <option value="rusak" {{ ($statusId == 'rusak') ? 'selected' : '' }}>Asset Rusak / Kanibal</option>
                    <option value="lainnya" {{ ($statusId == 'lainnya') ? 'selected' : '' }}>Tool IT & Lainnya</option>
                </select>
            </div>

            {{-- Perusahaan Dropdown --}}
            <div class="col-xs-12 col-sm-6 col-md-2" style="margin-bottom: 12px;">
                <label><i class="fa fa-building fa-fw"></i> Perusahaan</label>
                <select name="company_id" id="filter-company-select" class="form-control">
                    <option value="all" {{ ($companyId == 'all' || empty($companyId)) ? 'selected' : '' }}>Semua Perusahaan</option>
                    @foreach($companies as $cmp)
                        <option value="{{ $cmp->id }}" {{ ($companyId == $cmp->id) ? 'selected' : '' }}>
                            {{ $cmp->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Lokasi Dropdown --}}
            <div class="col-xs-12 col-sm-6 col-md-2" style="margin-bottom: 12px;">
                <label><i class="fa fa-map-marker fa-fw"></i> Lokasi</label>
                <select name="location_id" id="filter-location-select" class="form-control">
                    <option value="all" {{ ($locationId == 'all' || empty($locationId)) ? 'selected' : '' }}>Semua Lokasi</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ ($locationId == $loc->id) ? 'selected' : '' }}>
                            {{ $loc->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Pencarian Teks Bebas --}}
            <div class="col-xs-12 col-sm-6 col-md-3" style="margin-bottom: 12px;">
                <label><i class="fa fa-search fa-fw"></i> Cari Aset / User / Tag</label>
                <div class="input-group">
                    <input type="text" name="search" id="filter-search-input" class="form-control" placeholder="Tag, Nama, Serial, User, IP..." value="{{ $search }}">
                    <span class="input-group-btn">
                        <button type="submit" class="btn btn-primary" style="height: 36px;">
                            <i class="fa fa-search"></i>
                        </button>
                    </span>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- 4. Rekapitulasi Akumulasi Seluruh Kategori (Tampil Jika Memilih Semua Kategori) --}}
<div id="category-summary-box" class="main-box-card" style="margin-bottom: 20px; display: {{ ($categoryId == 'all' || empty($categoryId)) ? 'block' : 'none' }};">
    <div class="main-box-header" style="cursor: pointer;" data-toggle="collapse" data-target="#cat-summary-collapse">
        <h4 class="main-box-title">
            <i class="fa fa-pie-chart" style="color: #0284c7;"></i>
            <span>Matriks Akumulasi Per Kategori ({{ count($categories) }} Kategori Aset)</span>
        </h4>
        <span style="font-size: 12px; color: #64748b; font-weight: 600;">
            <i class="fa fa-chevron-down"></i> Klik untuk Buka/Tutup Ringkasan
        </span>
    </div>
    <div id="cat-summary-collapse" class="collapse in">
        <div style="padding: 16px 20px;">
            <div class="row">
                @foreach($categories as $cat)
                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3" style="margin-bottom: 10px;">
                        <div class="cat-breakdown-card" data-cat-id="{{ $cat->id }}">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px;">
                                <div style="font-weight: 800; color: #1e293b; font-size: 13px; text-transform: uppercase;">
                                    {{ $cat->name }}
                                </div>
                                <span class="badge" style="background-color: #0284c7; font-size: 11px; font-weight: 700;">
                                    {{ $cat->total_assets }}
                                </span>
                            </div>
                            <div style="display: flex; gap: 8px; font-size: 11px; color: #64748b; margin-top: 4px;">
                                <span style="color: #15803d; font-weight: 600;">
                                    <i class="fa fa-check-circle"></i> {{ $cat->count_terpasang }}
                                </span>
                                <span style="color: #0369a1; font-weight: 600;">
                                    <i class="fa fa-archive"></i> {{ $cat->count_stock }}
                                </span>
                                @if($cat->count_perbaikan > 0)
                                    <span style="color: #b45309; font-weight: 600;">
                                        <i class="fa fa-wrench"></i> {{ $cat->count_perbaikan }}
                                    </span>
                                @endif
                                @if($cat->count_rusak > 0)
                                    <span style="color: #be123c; font-weight: 600;">
                                        <i class="fa fa-times-circle"></i> {{ $cat->count_rusak }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- 5. Tabel Data Aset Live --}}
<div class="main-box-card">
    {{-- Header Tabel --}}
    <div class="main-box-header">
        <h4 class="main-box-title">
            <i class="fa fa-list-ul" style="color: #0284c7;"></i>
            <span id="table-title-text">
                Daftar Aset: {{ $selectedCategory ? $selectedCategory->name : 'Semua Kategori (Akumulasi Seluruh Aset)' }}
            </span>
        </h4>
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 12px; color: #64748b; font-weight: 600;">Tampilkan:</span>
            <select id="per-page-select" class="form-control input-sm" style="width: 80px; display: inline-block;">
                <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                <option value="250" {{ $perPage == 250 ? 'selected' : '' }}>250</option>
            </select>
        </div>
    </div>

    {{-- Loading Overlay --}}
    <div class="table-loading-overlay" id="table-loading-overlay">
        <div style="text-align: center;">
            <div class="spinner-pulse" style="margin: 0 auto 12px auto;"></div>
            <div style="font-size: 13px; font-weight: 700; color: #0284c7;">Memuat Data Aset Live...</div>
        </div>
    </div>

    {{-- Wadah Tabel Konten (Diperbarui via AJAX) --}}
    <div id="table-container">
        @include('custom.reports_by_category_table_partial', ['assets' => $assets])
    </div>
</div>

@stop

@section('moar_scripts')
<script>
$(document).ready(function() {
    var currentCategoryId = '{{ $categoryId ?: "all" }}';
    var currentStatusId = '{{ $statusId ?: "all" }}';
    var searchTimer = null;

    // Fungsi Fetch Data Live via AJAX
    function fetchCategoryData(page) {
        var categoryId = $('#filter-category-select').val();
        var statusId = $('#filter-status-select').val();
        var companyId = $('#filter-company-select').val();
        var locationId = $('#filter-location-select').val();
        var search = $('#filter-search-input').val();
        var perPage = $('#per-page-select').val();

        var params = {
            ajax: 1,
            category_id: categoryId,
            status_id: statusId,
            company_id: companyId,
            location_id: locationId,
            search: search,
            per_page: perPage
        };

        if (page) {
            params.page = page;
        }

        // Tampilkan Loading Overlay
        $('#table-loading-overlay').addClass('active');

        // Update URL Browser State (Sync)
        var cleanParams = $.param(params).replace(/&?ajax=1/, '');
        var newUrl = '{{ route("reports.by_category") }}?' + cleanParams;
        window.history.pushState(null, '', newUrl);

        // Update Link Export Excel
        var exportUrl = '{{ route("reports.by_category.export") }}?' + cleanParams;
        $('#btn-export-excel').attr('href', exportUrl);

        $.ajax({
            url: '{{ route("reports.by_category") }}',
            type: 'GET',
            data: params,
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    // 1. Update Kartu Metrik KPI Live
                    $('#kpi-total-val').text(res.kpi.total_assets);
                    $('#kpi-terpasang-val').text(res.kpi.count_terpasang);
                    $('#kpi-stock-val').text(res.kpi.count_stock);
                    $('#kpi-perbaikan-val').text(res.kpi.count_perbaikan);
                    $('#kpi-rusak-val').text(res.kpi.count_rusak);
                    $('#kpi-lainnya-val').text(res.kpi.count_lainnya);

                    // 2. Update Header Judul Tabel & Banner
                    if (categoryId === 'all') {
                        $('#table-title-text').text('Daftar Aset: Semua Kategori (Akumulasi Seluruh Aset)');
                        $('#category-focus-banner').fadeOut(200);
                        $('#category-summary-box').fadeIn(200);
                    } else {
                        $('#table-title-text').text('Daftar Aset Kategori: ' + res.selected_category);
                        $('#banner-cat-title').text(res.selected_category);
                        $('#category-focus-banner').fadeIn(200);
                        $('#category-summary-box').fadeOut(200);
                    }

                    // 3. Update Status Card Active Highlighting
                    $('.kpi-card').removeClass('active-filter');
                    if (statusId === 'all') {
                        $('.kpi-card[data-status="all"]').addClass('active-filter');
                    } else if (statusId === 'terpasang' || statusId === '4') {
                        $('.kpi-card[data-status="terpasang"]').addClass('active-filter');
                    } else if (statusId === 'stock' || statusId === '2') {
                        $('.kpi-card[data-status="stock"]').addClass('active-filter');
                    } else if (statusId === 'perbaikan' || statusId === '7') {
                        $('.kpi-card[data-status="perbaikan"]').addClass('active-filter');
                    } else if (statusId === 'rusak') {
                        $('.kpi-card[data-status="rusak"]').addClass('active-filter');
                    } else if (statusId === 'lainnya') {
                        $('.kpi-card[data-status="lainnya"]').addClass('active-filter');
                    }

                    // 4. Update Category Pills Active Highlighting
                    $('.category-pill').removeClass('active');
                    $('.category-pill[data-cat-id="' + categoryId + '"]').addClass('active');

                    // 5. Update Konten Tabel
                    $('#table-container').html(res.table_html);
                }
            },
            error: function(xhr, status, err) {
                console.error('AJAX Error:', err);
            },
            complete: function() {
                $('#table-loading-overlay').removeClass('active');
            }
        });
    }

    // Event: Ganti Kategori via Dropdown
    $('#filter-category-select').on('change', function() {
        fetchCategoryData(1);
    });

    // Event: Ganti Filter Status, Company, Location, PerPage
    $('#filter-status-select, #filter-company-select, #filter-location-select, #per-page-select').on('change', function() {
        fetchCategoryData(1);
    });

    // Event: Pencarian Teks Bebas (Live Debounced)
    $('#filter-search-input').on('keyup', function(e) {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            fetchCategoryData(1);
        }, 400);
    });

    // Event: Form Submit Prevent Default
    $('#filter-form').on('submit', function(e) {
        e.preventDefault();
        fetchCategoryData(1);
    });

    // Event: Klik Kartu KPI (Filter Cepat Status)
    $('.kpi-card').on('click', function() {
        var targetStatus = $(this).data('status');
        $('#filter-status-select').val(targetStatus);
        fetchCategoryData(1);
    });

    // Event: Klik Category Pill Cepat
    $(document).on('click', '.category-pill', function() {
        var catId = $(this).data('cat-id');
        $('#filter-category-select').val(catId);
        fetchCategoryData(1);
    });

    // Event: Klik Kotak Ringkasan Kategori
    $(document).on('click', '.cat-breakdown-card', function() {
        var catId = $(this).data('cat-id');
        $('#filter-category-select').val(catId);
        fetchCategoryData(1);
    });

    // Event: Reset Kategori dari Banner
    $('#btn-reset-cat').on('click', function() {
        $('#filter-category-select').val('all');
        $('#filter-status-select').val('all');
        $('#filter-search-input').val('');
        fetchCategoryData(1);
    });

    // Event: Intercept Pagination Clicks (AJAX Pagination)
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        var href = $(this).attr('href');
        if (href) {
            var urlParams = new URLSearchParams(href.split('?')[1]);
            var page = urlParams.get('page') || 1;
            fetchCategoryData(page);

            // Scroll halus ke atas tabel
            $('html, body').animate({
                scrollTop: $("#table-container").offset().top - 120
            }, 300);
        }
    });
});
</script>
@stop
