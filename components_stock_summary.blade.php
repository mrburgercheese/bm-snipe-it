@extends('layouts/default')

{{-- Page title --}}
@section('title')
Akumulasi Stok Komponen
@parent
@stop

{{-- Page header & breadcrumbs --}}
@section('header_right')
    <a href="{{ route('components.stock_summary') }}?export=excel" class="btn btn-success btn-xs" style="margin-right: 4px; padding: 4px 10px;">
        <i class="fa fa-file-excel-o fa-fw"></i> Export Excel
    </a>
    <a href="{{ route('components.index') }}" class="btn btn-default btn-xs" style="margin-right: 4px; padding: 4px 8px;">
        <i class="fa fa-list fa-fw"></i> Semua Komponen
    </a>
    @can('create', \App\Models\Component::class)
        <a href="{{ route('components.create') }}" class="btn btn-primary btn-xs" style="padding: 4px 8px;">
            <i class="fa fa-plus fa-fw"></i> {{ trans('general.create') }}
        </a>
    @endcan
@stop

{{-- Page content --}}
@section('content')

<style>
/* Styling Akumulasi Stok Komponen */
.stock-summary-card {
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    border: 1px solid #e2e8f0;
    margin-bottom: 20px;
    background: #ffffff;
}
.kpi-info-box {
    min-height: 85px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    margin-bottom: 15px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}
.kpi-info-box:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.09);
}
.kpi-info-box .info-box-icon {
    height: 85px;
    width: 85px;
    line-height: 85px;
    font-size: 36px;
    border-top-left-radius: 8px;
    border-bottom-left-radius: 8px;
    float: left;
    text-align: center;
}
.kpi-info-box .info-box-content {
    padding: 10px 15px;
    margin-left: 85px;
}
.kpi-info-box .info-box-text {
    font-size: 12.5px;
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 0.5px;
    color: #64748b;
    margin-bottom: 2px;
}
.kpi-info-box .info-box-number {
    font-size: 26px;
    font-weight: 700;
    line-height: 1.1;
    margin-bottom: 4px;
}
.kpi-info-box .progress-description {
    font-size: 11.5px;
    color: #94a3b8;
    margin: 0;
}
/* Baris Tabel Tetap Compact Sesuai Permintaan */
.category-row-clickable {
    cursor: pointer;
    transition: background-color 0.1s ease-in-out;
}
.category-row-clickable:hover {
    background-color: #f1f5f9 !important;
}
.category-row td {
    padding: 6px 10px !important;
    vertical-align: middle !important;
}
.nested-component-container {
    background-color: #f8fafc;
    border-top: 1px solid #e2e8f0;
    border-bottom: 2px solid #cbd5e1;
    padding: 6px 12px !important;
}
.nested-table {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 4px;
    margin-bottom: 2px;
}
.nested-table th {
    background-color: #f1f5f9;
    color: #475569;
    font-size: 11px;
    padding: 4px 8px !important;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    border-bottom: 1px solid #cbd5e1;
}
.nested-table td {
    padding: 4px 8px !important;
    font-size: 12px;
    vertical-align: middle !important;
}
.search-control-bar {
    padding: 8px 12px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
}
</style>

{{-- 1. Bento KPI Stats Header (Proportional & Besar Seperti Sebelumnya) --}}
<div class="row">
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box kpi-info-box" style="border-left: 4px solid #00c0ef;">
            <span class="info-box-icon bg-aqua"><i class="fa fa-folder-open"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Kategori Ready</span>
                <span class="info-box-number" style="color: #008ba3;">{{ number_format($totalCategoriesCount) }}</span>
                <span class="progress-description">Kategori stok tersedia</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box kpi-info-box" style="border-left: 4px solid #605ca8;">
            <span class="info-box-icon bg-purple"><i class="fa fa-cubes"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Fisik</span>
                <span class="info-box-number" style="color: #605ca8;">{{ number_format($totalQtyAll) }}</span>
                <span class="progress-description">Unit kuantitas terdaftar</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box kpi-info-box" style="border-left: 4px solid #f39c12;">
            <span class="info-box-icon bg-yellow"><i class="fa fa-desktop"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Terpasang (Aset)</span>
                <span class="info-box-number" style="color: #d97706;">{{ number_format($totalUsedAll) }}</span>
                <span class="progress-description">Alokasi PC / Server aktif</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="info-box kpi-info-box" style="border-left: 4px solid #00a65a;">
            <span class="info-box-icon bg-green"><i class="fa fa-check-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Sisa Ready</span>
                <span class="info-box-number" style="color: #16a34a;">{{ number_format($totalRemainingAll) }}</span>
                <span class="progress-description">Siap deploy / checkout</span>
            </div>
        </div>
    </div>
</div>

{{-- 2. Main Box Container --}}
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary stock-summary-card">
            
            {{-- Control Toolbar & Live Search --}}
            <div class="search-control-bar" style="padding: 8px 14px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    {{-- Compact Search Box (Proporsional Kaca Pembesar) --}}
                    <div style="position: relative; width: 260px; max-width: 100%;">
                        <i class="fa fa-search text-muted" style="position: absolute; left: 10px; top: 7px; font-size: 12px; pointer-events: none; color: #94a3b8;"></i>
                        <input type="text" 
                               id="component-stock-search" 
                               oninput="filterComponentStock(this.value)" 
                               class="form-control input-sm" 
                               placeholder="Cari kategori atau part..." 
                               style="border-radius: 20px; padding-left: 28px; padding-right: 12px; height: 28px; font-size: 12px; border: 1px solid #cbd5e1; box-shadow: inset 0 1px 2px rgba(0,0,0,0.04); width: 100%;">
                    </div>
                    
                    <span class="badge" style="background-color: #dcfce7; color: #166534; font-size: 11px; padding: 5px 10px; font-weight: 600; border-radius: 12px;">
                        <i class="fa fa-check-circle"></i> Hanya Menampilkan Stok Tersedia (Ready)
                    </span>
                    <span id="search-filter-badge" class="badge bg-aqua" style="display: none; font-size: 11px; padding: 5px 10px; border-radius: 12px;"></span>
                </div>

                <div style="display: flex; align-items: center; gap: 4px;">
                    <a href="{{ route('components.stock_summary') }}?export=excel" class="btn btn-xs btn-success" style="border-radius: 4px; padding: 4px 10px; font-size: 11px; margin-right: 2px;">
                        <i class="fa fa-file-excel-o"></i> Export Excel
                    </a>
                    <button type="button" class="btn btn-xs btn-default" onclick="expandAllCategories()" style="border-radius: 4px; padding: 4px 8px; font-size: 11px;">
                        <i class="fa fa-expand text-muted"></i> Buka Semua
                    </button>
                    <button type="button" class="btn btn-xs btn-default" onclick="collapseAllCategories()" style="border-radius: 4px; padding: 4px 8px; font-size: 11px;">
                        <i class="fa fa-compress text-muted"></i> Tutup Semua
                    </button>
                </div>
            </div>

            {{-- Hierarchical Table (Compact) --}}
            <div class="box-body no-padding table-responsive">
                <table class="table table-hover table-condensed" id="table-stock-summary" style="margin-bottom: 0;">
                    <thead>
                        <tr style="background-color: #f1f5f9; color: #334155;">
                            <th style="padding: 7px 10px; width: 35%; font-size: 11.5px;">Kategori Komponen</th>
                            <th class="text-center" style="padding: 7px 10px; width: 12%; font-size: 11.5px;">Total Fisik</th>
                            <th class="text-center" style="padding: 7px 10px; width: 12%; font-size: 11.5px;">Terpakai (Aset)</th>
                            <th class="text-center" style="padding: 7px 10px; width: 12%; font-size: 11.5px;">Sisa Stok</th>
                            <th class="text-center" style="padding: 7px 10px; width: 15%; font-size: 11.5px;">Ketersediaan</th>
                            <th class="text-center" style="padding: 7px 10px; width: 14%; font-size: 11.5px;">Status</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-stock-summary">
                        @forelse ($dashboardCategories as $cat)
                            @php
                                $totalQty = $cat->components->sum('qty');
                                $totalRemaining = $cat->components->sum(function($c) { return $c->numRemaining(); });
                                $totalUsed = max(0, $totalQty - $totalRemaining);
                                
                                // Hanya komponen yang ready
                                $readyComponents = $cat->components->filter(function($c) { return $c->numRemaining() > 0; })->sortBy('name');
                                $readyCount = $readyComponents->count();
                                
                                $availabilityPercent = $totalQty > 0 ? round(($totalRemaining / $totalQty) * 100, 1) : 0;
                                $progressBarClass = $availabilityPercent < 25 ? 'progress-bar-warning' : 'progress-bar-success';
                            @endphp
                            <tr class="category-row-clickable category-row" data-cat-id="{{ $cat->id }}" onclick="toggleCategoryComponents('components-cat-{{ $cat->id }}')">
                                <td style="padding: 6px 10px;">
                                    <i class="fa fa-caret-right text-muted" id="caret-cat-{{ $cat->id }}" style="width: 12px; font-size: 12px; margin-right: 4px;"></i>
                                    <strong class="cat-name-text" style="font-size: 12.5px; color: #1e293b;">{{ $cat->name }}</strong>
                                    <span class="badge" style="background-color: #dcfce7; color: #166534; font-size: 10px; padding: 1px 6px; margin-left: 4px; font-weight: 600;">
                                        {{ $readyCount }} item ready
                                    </span>
                                </td>
                                <td class="text-center" style="padding: 6px 10px; font-size: 12px;">{{ number_format($totalQty) }}</td>
                                <td class="text-center" style="padding: 6px 10px; font-size: 12px; color: #d97706;">{{ number_format($totalUsed) }}</td>
                                <td class="text-center" style="padding: 6px 10px; font-size: 12.5px;">
                                    <strong style="color: #16a34a;">
                                        {{ number_format($totalRemaining) }}
                                    </strong>
                                </td>
                                <td class="text-center" style="padding: 5px 14px; vertical-align: middle;">
                                    <div class="progress progress-xs" style="margin-bottom: 2px; height: 5px; background-color: #e2e8f0; border-radius: 3px;">
                                        <div class="progress-bar {{ $progressBarClass }}" style="width: {{ $availabilityPercent }}%; border-radius: 3px;"></div>
                                    </div>
                                    <small class="text-muted" style="font-size: 10.5px;">{{ $availabilityPercent }}% tersedia</small>
                                </td>
                                <td class="text-center" style="padding: 6px 10px;">
                                    <span class="label label-success" style="font-size: 10.5px; padding: 2px 7px;"><i class="fa fa-check-circle"></i> Ready</span>
                                </td>
                            </tr>
                            <tr id="components-cat-{{ $cat->id }}" class="nested-row" data-cat-id="{{ $cat->id }}" style="display: none;">
                                <td colspan="6" class="nested-component-container">
                                    <table class="table table-condensed nested-table" style="margin-bottom: 0;">
                                        <thead>
                                            <tr>
                                                <th style="width: 32%; padding: 4px 8px;">Nama Komponen & Spesifikasi</th>
                                                <th style="width: 20%; padding: 4px 8px;">Lokasi / Gudang</th>
                                                <th class="text-center" style="width: 10%; padding: 4px 8px;">Total</th>
                                                <th class="text-center" style="width: 10%; padding: 4px 8px;">Terpakai</th>
                                                <th class="text-center" style="width: 10%; padding: 4px 8px;">Sisa</th>
                                                <th class="text-center" style="width: 9%; padding: 4px 8px;">Status</th>
                                                <th class="text-center" style="width: 9%; padding: 4px 8px;">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($readyComponents as $component)
                                                @php
                                                    $cRemaining = $component->numRemaining();
                                                    $cUsed = max(0, $component->qty - $cRemaining);
                                                    $searchTokens = strtolower($component->name . ' ' . $component->model_number . ' ' . $component->serial . ' ' . ($component->location ? $component->location->name : ''));
                                                @endphp
                                                <tr class="component-item-row" data-search="{{ $searchTokens }}">
                                                    <td style="padding: 4px 8px;">
                                                        @can('view', $component)
                                                            <a href="{{ route('components.show', $component->id) }}" style="font-weight: 600; color: #0284c7; font-size: 12px;">
                                                                {{ $component->name }}
                                                            </a>
                                                        @else
                                                            <span style="font-weight: 600; font-size: 12px;">{{ $component->name }}</span>
                                                        @endcan
                                                        @if($component->model_number || $component->serial)
                                                            <br>
                                                            <small class="text-muted" style="font-size: 11px;">
                                                                @if($component->model_number) <span style="margin-right: 5px;">Model: {{ $component->model_number }}</span> @endif
                                                                @if($component->serial) <span>(S/N: {{ $component->serial }})</span> @endif
                                                            </small>
                                                        @endif
                                                    </td>
                                                    <td style="padding: 4px 8px; color: #64748b; font-size: 11.5px;">
                                                        @if($component->location)
                                                            <i class="fa fa-map-marker text-muted" style="margin-right: 3px;"></i> {{ $component->location->name }}
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center" style="padding: 4px 8px; font-size: 11.5px;">{{ number_format($component->qty) }}</td>
                                                    <td class="text-center" style="padding: 4px 8px; font-size: 11.5px; color: #d97706;">{{ number_format($cUsed) }}</td>
                                                    <td class="text-center" style="padding: 4px 8px; font-size: 12px;">
                                                        <strong style="color: #16a34a;">
                                                            {{ number_format($cRemaining) }}
                                                        </strong>
                                                    </td>
                                                    <td class="text-center" style="padding: 4px 8px;">
                                                        <span class="label label-success" style="font-size: 10px; padding: 2px 6px;">Ready</span>
                                                    </td>
                                                    <td class="text-center" style="padding: 3px 6px;">
                                                        @can('checkout', $component)
                                                            <a href="{{ route('components.checkout.show', $component->id) }}" class="btn btn-xs btn-primary" title="Checkout ke Aset" style="padding: 1px 5px; font-size: 10px;">
                                                                <i class="fa fa-share"></i>
                                                            </a>
                                                        @endcan
                                                        <a href="{{ route('components.show', $component->id) }}" class="btn btn-xs btn-default" title="Detail Komponen" style="padding: 1px 5px; font-size: 10px;">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted" style="padding: 20px;">
                                    <i class="fa fa-info-circle fa-2x"></i><br>
                                    Belum ada kategori komponen dengan stok ready.
                                </td>
                            </tr>
                        @endforelse
                        <tr id="no-search-results" style="display: none;">
                            <td colspan="6" class="text-center text-muted" style="padding: 25px;">
                                <i class="fa fa-search fa-2x text-muted" style="margin-bottom: 5px;"></i><br>
                                <strong>Tidak ditemukan kategori atau komponen yang cocok dengan pencarian Anda.</strong>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="box-footer text-muted" style="background: #f8fafc; border-bottom-left-radius: 6px; border-bottom-right-radius: 6px; font-size: 11.5px; padding: 6px 12px;">
                <i class="fa fa-info-circle text-blue"></i> Klik pada baris kategori mana saja untuk membuka / menutup rincian komponen secara instan.
            </div>

        </div>
    </div>
</div>

<script nonce="{{ csrf_token() }}">
function toggleCategoryComponents(targetId) {
    var targetRow = document.getElementById(targetId);
    var catId = targetId.replace('components-cat-', '');
    var caret = document.getElementById('caret-cat-' + catId);
    
    if (targetRow) {
        if (targetRow.style.display === 'none') {
            targetRow.style.display = '';
            if (caret) caret.className = 'fa fa-caret-down text-muted';
        } else {
            targetRow.style.display = 'none';
            if (caret) caret.className = 'fa fa-caret-right text-muted';
        }
    }
}

function expandAllCategories() {
    var nestedRows = document.querySelectorAll('tr.nested-row');
    for (var i = 0; i < nestedRows.length; i++) {
        var subRow = nestedRows[i];
        var catId = subRow.getAttribute('data-cat-id');
        var catRow = document.querySelector('tr.category-row[data-cat-id="' + catId + '"]');
        if (catRow && catRow.style.display !== 'none') {
            subRow.style.display = '';
            var caret = document.getElementById('caret-cat-' + catId);
            if (caret) caret.className = 'fa fa-caret-down text-muted';
        }
    }
}

function collapseAllCategories() {
    var nestedRows = document.querySelectorAll('tr.nested-row');
    for (var i = 0; i < nestedRows.length; i++) {
        nestedRows[i].style.display = 'none';
        var catId = nestedRows[i].getAttribute('data-cat-id');
        var caret = document.getElementById('caret-cat-' + catId);
        if (caret) caret.className = 'fa fa-caret-right text-muted';
    }
}

function filterComponentStock(query) {
    query = (query || '').toLowerCase().trim();
    var catRows = document.querySelectorAll('tr.category-row');
    var visibleCats = 0;
    var totalMatches = 0;

    for (var i = 0; i < catRows.length; i++) {
        var catRow = catRows[i];
        var catId = catRow.getAttribute('data-cat-id');
        var catNameEl = catRow.querySelector('.cat-name-text');
        var catName = catNameEl ? catNameEl.textContent.toLowerCase() : '';
        var subRow = document.getElementById('components-cat-' + catId);
        var caret = document.getElementById('caret-cat-' + catId);

        if (query === '') {
            catRow.style.display = '';
            if (subRow) subRow.style.display = 'none';
            if (caret) caret.className = 'fa fa-caret-right text-muted';
            if (subRow) {
                var compRows = subRow.querySelectorAll('tr.component-item-row');
                for (var j = 0; j < compRows.length; j++) {
                    compRows[j].style.display = '';
                }
            }
            visibleCats++;
            continue;
        }

        var catMatches = catName.indexOf(query) > -1;
        var matchingComps = 0;

        if (subRow) {
            var compRows = subRow.querySelectorAll('tr.component-item-row');
            for (var j = 0; j < compRows.length; j++) {
                var compRow = compRows[j];
                var compSearch = compRow.getAttribute('data-search') || compRow.textContent.toLowerCase();
                if (catMatches || compSearch.indexOf(query) > -1) {
                    compRow.style.display = '';
                    matchingComps++;
                    totalMatches++;
                } else {
                    compRow.style.display = 'none';
                }
            }
        }

        if (catMatches || matchingComps > 0) {
            catRow.style.display = '';
            if (subRow) {
                subRow.style.display = '';
                if (caret) caret.className = 'fa fa-caret-down text-muted';
            }
            visibleCats++;
        } else {
            catRow.style.display = 'none';
            if (subRow) {
                subRow.style.display = 'none';
                if (caret) caret.className = 'fa fa-caret-right text-muted';
            }
        }
    }

    var noResultEl = document.getElementById('no-search-results');
    if (noResultEl) {
        noResultEl.style.display = (visibleCats === 0 && query !== '') ? '' : 'none';
    }

    var badgeEl = document.getElementById('search-filter-badge');
    if (badgeEl) {
        if (query !== '') {
            badgeEl.style.display = 'inline-block';
            badgeEl.innerHTML = '<i class="fa fa-filter"></i> ' + visibleCats + ' kategori cocok';
        } else {
            badgeEl.style.display = 'none';
        }
    }
}
</script>

@stop
