@extends('layouts/default')

{{-- Page title --}}
@section('title')
Log Mutasi Komponen
@parent
@stop

{{-- Page header & breadcrumbs --}}
@section('header_right')
    <button type="button" class="btn btn-warning btn-xs" data-toggle="modal" data-target="#modal-generate-report" style="margin-right: 4px; padding: 4px 10px; font-weight: 600;">
        <i class="fa fa-print fa-fw"></i> Generate Report
    </button>
    <a href="{{ route('components.mutation_log', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn btn-success btn-xs" style="margin-right: 4px; padding: 4px 10px;">
        <i class="fa fa-file-excel-o fa-fw"></i> Export Excel
    </a>
    <a href="{{ route('components.stock_summary') }}" class="btn btn-info btn-xs" style="margin-right: 4px; padding: 4px 8px;">
        <i class="fa fa-cubes fa-fw"></i> Akumulasi Stok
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
/* Styling Bento KPI Box & Modern Table */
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
    font-size: 34px;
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
    font-size: 12px;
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
.card-kpi-cyan {
    border-top: 3px solid #00c0ef;
}
.card-kpi-yellow {
    border-top: 3px solid #f39c12;
}
.card-kpi-green {
    border-top: 3px solid #00a65a;
}
.card-kpi-purple {
    border-top: 3px solid #605ca8;
}

/* Filter Box & Table Card */
.mutation-card {
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    border: 1px solid #e2e8f0;
    margin-bottom: 20px;
    background: #ffffff;
}
.filter-box-container {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 14px 16px;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
}
.table-mutation {
    margin-bottom: 0;
}
.table-mutation thead th {
    background-color: #f1f5f9;
    color: #334155;
    font-weight: 600;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 9px 12px !important;
    border-bottom: 2px solid #cbd5e1 !important;
    vertical-align: middle !important;
}
.table-mutation tbody td {
    padding: 8px 12px !important;
    vertical-align: middle !important;
    font-size: 12.5px;
    border-top: 1px solid #e2e8f0;
}
.table-mutation tbody tr:hover {
    background-color: #f8fafc;
}
.badge-action {
    font-size: 11px;
    padding: 4px 8px;
    font-weight: 600;
    border-radius: 4px;
    display: inline-block;
}
.badge-category {
    background-color: #e2e8f0;
    color: #334155;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 7px;
    border-radius: 3px;
}
.badge-qty-out {
    background-color: #fef3c7;
    color: #92400e;
    font-weight: 700;
    border: 1px solid #fde68a;
    padding: 3px 7px;
    border-radius: 4px;
}
.badge-qty-in {
    background-color: #dcfce7;
    color: #166534;
    font-weight: 700;
    border: 1px solid #bbf7d0;
    padding: 3px 7px;
    border-radius: 4px;
}
.badge-qty-new {
    background-color: #dbeafe;
    color: #1e40af;
    font-weight: 700;
    border: 1px solid #bfdbfe;
    padding: 3px 7px;
    border-radius: 4px;
}
.tag-pill {
    background-color: #e2e8f0;
    color: #0f172a;
    font-family: monospace;
    font-size: 11px;
    padding: 2px 6px;
    border-radius: 3px;
    font-weight: 600;
}
.pagination-container {
    padding: 12px 16px;
    border-top: 1px solid #e2e8f0;
    background: #ffffff;
    border-bottom-left-radius: 8px;
    border-bottom-right-radius: 8px;
}
.pagination-container .pagination {
    margin: 0;
}
</style>

<div class="row">
    {{-- KPI Box 1: Total Mutasi --}}
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-info-box card-kpi-cyan">
            <span class="info-box-icon bg-aqua"><i class="fa fa-exchange"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">TOTAL TRANSAKSI</span>
                <span class="info-box-number" style="color: #00c0ef;">{{ number_format($totalLogsCount) }}</span>
                <p class="progress-description">Semua riwayat mutasi part</p>
            </div>
        </div>
    </div>

    {{-- KPI Box 2: Dipasang ke Aset (Checkout) --}}
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-info-box card-kpi-yellow">
            <span class="info-box-icon bg-yellow"><i class="fa fa-arrow-circle-right"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">DIPASANG (OUT)</span>
                <span class="info-box-number" style="color: #f39c12;">{{ number_format($totalCheckoutCount) }}</span>
                <p class="progress-description">Checkout ke PC / Server</p>
            </div>
        </div>
    </div>

    {{-- KPI Box 3: Dicopot / Masuk Gudang (Checkin) --}}
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-info-box card-kpi-green">
            <span class="info-box-icon bg-green"><i class="fa fa-arrow-circle-left"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">DICOPOT / GUDANG (IN)</span>
                <span class="info-box-number" style="color: #00a65a;">{{ number_format($totalCheckinCount) }}</span>
                <p class="progress-description">Kembali ke rak stok IT</p>
            </div>
        </div>
    </div>

    {{-- KPI Box 4: Registrasi Baru --}}
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-info-box card-kpi-purple">
            <span class="info-box-icon bg-purple"><i class="fa fa-plus-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">STOK BARU (CREATE)</span>
                <span class="info-box-number" style="color: #605ca8;">{{ number_format($totalCreateCount) }}</span>
                <p class="progress-description">Part baru didaftarkan</p>
            </div>
        </div>
    </div>
</div>

{{-- Main Container Card --}}
<div class="mutation-card">
    {{-- Filter Bar --}}
    <div class="filter-box-container">
        <form method="GET" action="{{ route('components.mutation_log') }}" class="form-inline" id="mutationFilterForm">
            <div class="row">
                <div class="col-md-12" style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                    
                    {{-- Filter Aksi --}}
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="action_type" style="font-size: 11.5px; color: #475569; margin-right: 4px;">Aksi:</label>
                        <select name="action_type" id="action_type" class="form-control input-sm" style="font-size: 12px; height: 30px;" onchange="this.form.submit()">
                            <option value="all" {{ $actionType === 'all' ? 'selected' : '' }}>-- Semua Aksi Mutasi --</option>
                            <option value="checkout" {{ $actionType === 'checkout' ? 'selected' : '' }}>Dipasang ke Aset (Checkout)</option>
                            <option value="checkin from" {{ $actionType === 'checkin from' ? 'selected' : '' }}>Dicopot / Masuk Gudang (Checkin)</option>
                            <option value="create" {{ $actionType === 'create' ? 'selected' : '' }}>Stok Baru (Create)</option>
                            <option value="update" {{ $actionType === 'update' ? 'selected' : '' }}>Penyesuaian (Update)</option>
                            <option value="delete" {{ $actionType === 'delete' ? 'selected' : '' }}>Hapus Data (Delete)</option>
                        </select>
                    </div>

                    {{-- Filter Kategori --}}
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="category_id" style="font-size: 11.5px; color: #475569; margin-right: 4px;">Kategori:</label>
                        <select name="category_id" id="category_id" class="form-control input-sm" style="font-size: 12px; height: 30px; max-width: 190px;" onchange="this.form.submit()">
                            <option value="all" {{ $categoryId === 'all' ? 'selected' : '' }}>-- Semua Kategori --</option>
                            @foreach ($componentCategories as $cat)
                                <option value="{{ $cat->id }}" {{ (string)$categoryId === (string)$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Rentang Tanggal --}}
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="date_from" style="font-size: 11.5px; color: #475569; margin-right: 4px;">Dari:</label>
                        <input type="date" name="date_from" id="date_from" value="{{ $dateFrom }}" class="form-control input-sm" style="font-size: 12px; height: 30px; width: 130px;">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="date_to" style="font-size: 11.5px; color: #475569; margin-right: 4px;">Sampai:</label>
                        <input type="date" name="date_to" id="date_to" value="{{ $dateTo }}" class="form-control input-sm" style="font-size: 12px; height: 30px; width: 130px;">
                    </div>

                    {{-- Pencarian Cepat --}}
                    <div class="form-group" style="margin-bottom: 0; flex-grow: 1; min-width: 200px;">
                        <div class="input-group input-group-sm" style="width: 100%;">
                            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama part, no aset, admin, note..." class="form-control" style="height: 30px; font-size: 12px;">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-primary btn-sm" style="height: 30px; padding: 4px 10px;">
                                    <i class="fa fa-search fa-fw"></i> Cari
                                </button>
                            </span>
                        </div>
                    </div>

                    {{-- Tombol Filter, Generate Report & Reset --}}
                    <div class="form-group" style="margin-bottom: 0; display: flex; gap: 5px;">
                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-generate-report" style="height: 30px; padding: 4px 12px; font-weight: 600;" title="Buka Dialog Generate Report Mutasi">
                            <i class="fa fa-print fa-fw"></i> Generate Report
                        </button>
                        @if($actionType !== 'all' || $categoryId !== 'all' || !empty($search) || !empty($dateFrom) || !empty($dateTo))
                            <a href="{{ route('components.mutation_log') }}" class="btn btn-default btn-sm" style="height: 30px; padding: 4px 10px;" title="Reset Semua Filter">
                                <i class="fa fa-refresh fa-fw"></i> Reset
                            </a>
                        @endif
                    </div>

                    {{-- Per Page Dropdown --}}
                    <div class="form-group" style="margin-bottom: 0; margin-left: auto;">
                        <select name="per_page" class="form-control input-sm" style="font-size: 12px; height: 30px;" onchange="this.form.submit()">
                            <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25 baris</option>
                            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50 baris</option>
                            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100 baris</option>
                        </select>
                    </div>

                </div>
            </div>
        </form>
    </div>

    {{-- Data Table --}}
    <div class="table-responsive">
        <table class="table table-mutation table-striped table-hover">
            <thead>
                <tr>
                    <th style="width: 40px; text-align: center;">No</th>
                    <th style="width: 140px;">Waktu Mutasi</th>
                    <th style="width: 145px; text-align: center;">Jenis Mutasi</th>
                    <th style="width: 140px;">Kategori</th>
                    <th style="min-width: 220px;">Komponen / Suku Cadang</th>
                    <th style="width: 70px; text-align: center;">Qty</th>
                    <th style="min-width: 220px;">Aset Tujuan / Asal (Target)</th>
                    <th style="width: 150px;">Eksekutor / Admin</th>
                    <th style="min-width: 180px;">Catatan / Keperluan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $index => $log)
                    @php
                        $waktuMutasi = \Carbon\Carbon::parse($log->action_date ?: $log->created_at);
                        $item = $log->item;
                        $target = $log->target;
                        $admin = $log->adminuser;
                        $action = $log->action_type;
                    @endphp
                    <tr>
                        {{-- No --}}
                        <td style="text-align: center; color: #64748b; font-weight: 600;">
                            {{ $logs->firstItem() + $index }}
                        </td>

                        {{-- Waktu Mutasi --}}
                        <td>
                            <div style="font-weight: 600; color: #1e293b;">
                                {{ $waktuMutasi->format('d/m/Y') }}
                            </div>
                            <div style="font-size: 11px; color: #64748b;">
                                <i class="fa fa-clock-o"></i> {{ $waktuMutasi->format('H:i') }} WIB
                            </div>
                        </td>

                        {{-- Jenis Mutasi Badge --}}
                        <td style="text-align: center;">
                            @if ($action === 'checkout')
                                <span class="badge-action" style="background-color: #d97706; color: #ffffff;">
                                    <i class="fa fa-arrow-circle-right"></i> Dipasang (Out)
                                </span>
                            @elseif ($action === 'checkin from')
                                <span class="badge-action" style="background-color: #16a34a; color: #ffffff;">
                                    <i class="fa fa-arrow-circle-left"></i> Dicopot (In)
                                </span>
                            @elseif ($action === 'create')
                                <span class="badge-action" style="background-color: #2563eb; color: #ffffff;">
                                    <i class="fa fa-plus-circle"></i> Stok Baru
                                </span>
                            @elseif ($action === 'update')
                                <span class="badge-action" style="background-color: #0891b2; color: #ffffff;">
                                    <i class="fa fa-pencil"></i> Penyesuaian
                                </span>
                            @elseif ($action === 'delete')
                                <span class="badge-action" style="background-color: #dc2626; color: #ffffff;">
                                    <i class="fa fa-trash"></i> Hapus
                                </span>
                            @else
                                <span class="badge-action" style="background-color: #64748b; color: #ffffff;">
                                    {{ $action }}
                                </span>
                            @endif
                        </td>

                        {{-- Kategori --}}
                        <td>
                            @if ($item && $item->category)
                                <span class="badge-category">{{ $item->category->name }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- Komponen / Part --}}
                        <td>
                            @if ($item)
                                <div>
                                    <a href="{{ route('components.show', $item->id) }}" style="font-weight: 600; color: #0284c7;">
                                        {{ $item->name }}
                                    </a>
                                    @if ($item->trashed())
                                        <span class="label label-danger" style="font-size: 10px; margin-left: 4px;">Deleted</span>
                                    @endif
                                </div>
                                <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                                    @if (!empty($item->model_number))
                                        <span style="margin-right: 8px;"><i class="fa fa-barcode"></i> Model: {{ $item->model_number }}</span>
                                    @endif
                                    @if (!empty($item->serial))
                                        <span><i class="fa fa-tag"></i> S/N: {{ $item->serial }}</span>
                                    @endif
                                </div>
                            @else
                                <span class="text-muted"><i class="fa fa-question-circle"></i> Item ID #{{ $log->item_id }} (Terhapus)</span>
                            @endif
                        </td>

                        {{-- Qty --}}
                        <td style="text-align: center;">
                            @if ($action === 'checkout')
                                <span class="badge-qty-out">-{{ $log->quantity ?: 1 }}</span>
                            @elseif ($action === 'checkin from')
                                <span class="badge-qty-in">+{{ $log->quantity ?: 1 }}</span>
                            @elseif ($action === 'create')
                                <span class="badge-qty-new">{{ $log->quantity ?: 1 }}</span>
                            @else
                                <span style="font-weight: 600; color: #475569;">{{ $log->quantity ?: 1 }}</span>
                            @endif
                        </td>

                        {{-- Aset Tujuan / Asal --}}
                        <td>
                            @if ($target instanceof \App\Models\Asset)
                                <div>
                                    <i class="fa fa-desktop text-muted" style="margin-right: 3px;"></i>
                                    <a href="{{ route('hardware.show', $target->id) }}" style="font-weight: 600; color: #1e293b;">
                                        {{ $target->name }}
                                    </a>
                                </div>
                                <div style="margin-top: 2px;">
                                    <span class="tag-pill">{{ $target->asset_tag }}</span>
                                </div>
                            @elseif ($target instanceof \App\Models\User)
                                <div>
                                    <i class="fa fa-user text-muted" style="margin-right: 3px;"></i>
                                    <a href="{{ route('users.show', $target->id) }}" style="font-weight: 600; color: #1e293b;">
                                        {{ $target->display_name ?: trim($target->first_name . ' ' . $target->last_name) }}
                                    </a>
                                </div>
                            @else
                                <span class="text-muted" style="font-size: 11.5px;">
                                    <i class="fa fa-archive"></i> Gudang IT / Stok Ready
                                </span>
                            @endif
                        </td>

                        {{-- Admin / Eksekutor --}}
                        <td>
                            <div style="font-weight: 500; color: #334155;">
                                <i class="fa fa-user-circle text-muted" style="margin-right: 3px;"></i>
                                {{ $admin ? $admin->display_name : ($admin ? $admin->first_name . ' ' . $admin->last_name : 'System') }}
                            </div>
                        </td>

                        {{-- Catatan / Keperluan --}}
                        <td>
                            @if (!empty($log->note))
                                <div style="color: #334155; font-size: 12px; line-height: 1.3;">
                                    {{ $log->note }}
                                </div>
                            @else
                                <span class="text-muted" style="font-style: italic; font-size: 11.5px;">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 40px 20px !important;">
                            <div style="color: #94a3b8; margin-bottom: 10px;">
                                <i class="fa fa-history fa-3x"></i>
                            </div>
                            <h4 style="color: #64748b; font-weight: 600; margin-bottom: 5px;">Tidak Ditemukan Riwayat Mutasi</h4>
                            <p style="color: #94a3b8; font-size: 12px; margin-bottom: 15px;">
                                Tidak ada log mutasi komponen yang cocok dengan kriteria pencarian atau filter yang dipilih.
                            </p>
                            <a href="{{ route('components.mutation_log') }}" class="btn btn-default btn-sm">
                                <i class="fa fa-refresh"></i> Reset Filter
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Footer Pagination --}}
    @if ($logs->hasPages())
        <div class="pagination-container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
            <div style="font-size: 12px; color: #64748b;">
                Menampilkan <strong>{{ $logs->firstItem() }}</strong> &ndash; <strong>{{ $logs->lastItem() }}</strong> dari <strong>{{ number_format($logs->total()) }}</strong> total entri
            </div>
            <div>
                {!! $logs->links() !!}
            </div>
        </div>
    @else
        <div class="pagination-container">
            <div style="font-size: 12px; color: #64748b;">
                Menampilkan <strong>{{ number_format($logs->total()) }}</strong> total entri mutasi
            </div>
        </div>
    @endif
</div>

{{-- MODAL INTERAKTIF GENERATE REPORT MUTASI KOMPONEN --}}
<div class="modal fade" id="modal-generate-report" tabindex="-1" role="dialog" aria-labelledby="generateReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content" style="border-radius: 8px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            
            {{-- Modal Header --}}
            <div class="modal-header" style="background-color: #0284c7; color: #ffffff; padding: 12px 18px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.85;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="generateReportModalLabel" style="font-weight: 700; font-size: 16px;">
                    <i class="fa fa-print fa-fw"></i> Generate Laporan Mutasi Komponen IT
                </h4>
            </div>

            {{-- Modal Form --}}
            <form id="generateReportForm" method="GET" action="{{ route('components.mutation_report') }}" target="_blank">
                <div class="modal-body" style="padding: 20px 22px; background-color: #f8fafc;">
                    
                    {{-- Petunjuk Singkat --}}
                    <div style="font-size: 12.5px; color: #475569; margin-bottom: 15px;">
                        Tentukan rentang tanggal laporan mutasi suku cadang secara dinamis. Anda dapat menggunakan tombol pilihan cepat atau mengisi tanggal manual sesuai kebutuhan.
                    </div>

                    {{-- Chip Presets Cepat --}}
                    <div class="form-group">
                        <label style="font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px; display: block;">
                            <i class="fa fa-bolt text-yellow"></i> Pilihan Cepat Rentang Waktu (Quick Presets):
                        </label>
                        <div style="display: flex; flex-wrap: wrap; gap: 5px;">
                            <button type="button" class="btn btn-default btn-xs btn-preset" onclick="setMutationDatePreset('today')" style="padding: 4px 8px; font-size: 11px;">Hari Ini</button>
                            <button type="button" class="btn btn-default btn-xs btn-preset" onclick="setMutationDatePreset('last7')" style="padding: 4px 8px; font-size: 11px;">7 Hari Terakhir</button>
                            <button type="button" class="btn btn-default btn-xs btn-preset" onclick="setMutationDatePreset('last30')" style="padding: 4px 8px; font-size: 11px;">30 Hari Terakhir</button>
                            <button type="button" class="btn btn-default btn-xs btn-preset" onclick="setMutationDatePreset('this_month')" style="padding: 4px 8px; font-size: 11px;">Bulan Ini</button>
                            <button type="button" class="btn btn-default btn-xs btn-preset" onclick="setMutationDatePreset('last_month')" style="padding: 4px 8px; font-size: 11px;">Bulan Lalu</button>
                            <button type="button" class="btn btn-default btn-xs btn-preset" onclick="setMutationDatePreset('this_year')" style="padding: 4px 8px; font-size: 11px;">Tahun Ini</button>
                            <button type="button" class="btn btn-default btn-xs btn-preset" onclick="setMutationDatePreset('all')" style="padding: 4px 8px; font-size: 11px;">Semua Riwayat</button>
                        </div>
                    </div>

                    <div style="border-top: 1px dashed #cbd5e1; margin: 15px 0;"></div>

                    {{-- Input Tanggal Dinamis --}}
                    <div class="row">
                        <div class="col-xs-6">
                            <div class="form-group">
                                <label for="modal_date_from" style="font-size: 12px; font-weight: 600; color: #334155;">
                                    <i class="fa fa-calendar text-muted"></i> Tanggal Mulai (Dari):
                                </label>
                                <input type="date" name="date_from" id="modal_date_from" value="{{ $dateFrom }}" class="form-control input-sm" style="font-size: 12.5px; border-radius: 4px;">
                            </div>
                        </div>
                        <div class="col-xs-6">
                            <div class="form-group">
                                <label for="modal_date_to" style="font-size: 12px; font-weight: 600; color: #334155;">
                                    <i class="fa fa-calendar text-muted"></i> Tanggal Akhir (Sampai):
                                </label>
                                <input type="date" name="date_to" id="modal_date_to" value="{{ $dateTo }}" class="form-control input-sm" style="font-size: 12.5px; border-radius: 4px;">
                            </div>
                        </div>
                    </div>

                    {{-- Filter Tambahan Opsional --}}
                    <div class="row" style="margin-top: 5px;">
                        <div class="col-xs-6">
                            <div class="form-group">
                                <label for="modal_action_type" style="font-size: 12px; font-weight: 600; color: #334155;">
                                    Jenis Mutasi:
                                </label>
                                <select name="action_type" id="modal_action_type" class="form-control input-sm" style="font-size: 12px;">
                                    <option value="all" {{ $actionType === 'all' ? 'selected' : '' }}>Semua Jenis Mutasi</option>
                                    <option value="checkout" {{ $actionType === 'checkout' ? 'selected' : '' }}>Dipasang ke Aset (Checkout)</option>
                                    <option value="checkin from" {{ $actionType === 'checkin from' ? 'selected' : '' }}>Dicopot / Gudang (Checkin)</option>
                                    <option value="create" {{ $actionType === 'create' ? 'selected' : '' }}>Stok Baru (Create)</option>
                                    <option value="update" {{ $actionType === 'update' ? 'selected' : '' }}>Penyesuaian (Update)</option>
                                    <option value="delete" {{ $actionType === 'delete' ? 'selected' : '' }}>Hapus Data (Delete)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xs-6">
                            <div class="form-group">
                                <label for="modal_category_id" style="font-size: 12px; font-weight: 600; color: #334155;">
                                    Kategori Komponen:
                                </label>
                                <select name="category_id" id="modal_category_id" class="form-control input-sm" style="font-size: 12px;">
                                    <option value="all" {{ $categoryId === 'all' ? 'selected' : '' }}>Semua Kategori</option>
                                    @foreach ($componentCategories as $cat)
                                        <option value="{{ $cat->id }}" {{ (string)$categoryId === (string)$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Pencarian Opsional --}}
                    <div class="form-group" style="margin-bottom: 5px;">
                        <label for="modal_search" style="font-size: 12px; font-weight: 600; color: #334155;">
                            Kata Kunci (Opsional):
                        </label>
                        <input type="text" name="search" id="modal_search" value="{{ $search }}" placeholder="Filter aset tertentu, admin, atau part..." class="form-control input-sm" style="font-size: 12px;">
                    </div>

                </div>

                {{-- Modal Footer with Action Buttons --}}
                <div class="modal-footer" style="background-color: #ffffff; border-top: 1px solid #e2e8f0; padding: 12px 18px; display: flex; justify-content: space-between; align-items: center;">
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">
                        Batal
                    </button>
                    <div style="display: flex; gap: 8px;">
                        {{-- Tombol Export Excel dari Modal --}}
                        <button type="button" class="btn btn-success btn-sm" onclick="submitModalReport('excel')">
                            <i class="fa fa-file-excel-o fa-fw"></i> Export Excel
                        </button>
                        {{-- Tombol Cetak Formal A4 --}}
                        <button type="button" class="btn btn-primary btn-sm" onclick="submitModalReport('print')" style="background-color: #0284c7; border-color: #0284c7; font-weight: 600;">
                            <i class="fa fa-print fa-fw"></i> Cetak / Simpan PDF (A4)
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function formatDateISO(date) {
    var d = new Date(date),
        month = '' + (d.getMonth() + 1),
        day = '' + d.getDate(),
        year = d.getFullYear();

    if (month.length < 2) month = '0' + month;
    if (day.length < 2) day = '0' + day;

    return [year, month, day].join('-');
}

function setMutationDatePreset(preset) {
    var today = new Date();
    var from = '', to = formatDateISO(today);

    if (preset === 'today') {
        from = formatDateISO(today);
        to = formatDateISO(today);
    } else if (preset === 'last7') {
        var d = new Date();
        d.setDate(d.getDate() - 7);
        from = formatDateISO(d);
    } else if (preset === 'last30') {
        var d = new Date();
        d.setDate(d.getDate() - 30);
        from = formatDateISO(d);
    } else if (preset === 'this_month') {
        var d = new Date(today.getFullYear(), today.getMonth(), 1);
        from = formatDateISO(d);
    } else if (preset === 'last_month') {
        var firstDayLastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
        var lastDayLastMonth = new Date(today.getFullYear(), today.getMonth(), 0);
        from = formatDateISO(firstDayLastMonth);
        to = formatDateISO(lastDayLastMonth);
    } else if (preset === 'this_year') {
        var d = new Date(today.getFullYear(), 0, 1);
        from = formatDateISO(d);
    } else if (preset === 'all') {
        from = '';
        to = '';
    }

    document.getElementById('modal_date_from').value = from;
    document.getElementById('modal_date_to').value = to;

    // Highlight button preset
    var buttons = document.querySelectorAll('.btn-preset');
    buttons.forEach(function(b) {
        b.classList.remove('btn-primary');
        b.classList.add('btn-default');
    });
    if (window.event && window.event.target && window.event.target.classList.contains('btn-preset')) {
        window.event.target.classList.remove('btn-default');
        window.event.target.classList.add('btn-primary');
    }
}

function submitModalReport(type) {
    var form = document.getElementById('generateReportForm');
    if (type === 'excel') {
        form.action = "{{ route('components.mutation_log') }}";
        var expInput = document.getElementById('modal_export_input');
        if (!expInput) {
            expInput = document.createElement('input');
            expInput.type = 'hidden';
            expInput.name = 'export';
            expInput.id = 'modal_export_input';
            form.appendChild(expInput);
        }
        expInput.value = 'excel';
        form.target = '_self';
        form.submit();
        $('#modal-generate-report').modal('hide');
    } else {
        var expInput = document.getElementById('modal_export_input');
        if (expInput) {
            expInput.remove();
        }
        form.action = "{{ route('components.mutation_report') }}";
        form.target = '_blank';
        form.submit();
        $('#modal-generate-report').modal('hide');
    }
}

// Sinkronkan nilai modal saat dibuka jika di filter bar sudah ada tanggal
$(document).ready(function() {
    $('#modal-generate-report').on('show.bs.modal', function () {
        var pageFrom = document.getElementById('date_from') ? document.getElementById('date_from').value : '';
        var pageTo = document.getElementById('date_to') ? document.getElementById('date_to').value : '';
        if (pageFrom) {
            document.getElementById('modal_date_from').value = pageFrom;
        }
        if (pageTo) {
            document.getElementById('modal_date_to').value = pageTo;
        }
    });
});
</script>

@stop
