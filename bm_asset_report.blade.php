@extends('layouts/default')

@section('title')
BM Aset Report
@parent
@stop

@section('header_right')
    <a href="{{ route('custom.bm_asset_report.print', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}" target="_blank" class="btn btn-warning btn-xs" style="margin-right: 4px; padding: 4px 10px; font-weight: 600;">
        <i class="fa fa-television fa-fw"></i> Generate Laporan (16:9 PDF)
    </a>
    <a href="{{ route('custom.bm_asset_report', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn btn-success btn-xs" style="margin-right: 4px; padding: 4px 10px;">
        <i class="fa fa-file-excel-o fa-fw"></i> Export Excel
    </a>
    <a href="{{ route('custom.assets_mutation') }}" class="btn btn-default btn-xs" style="padding: 4px 8px;">
        <i class="fa fa-history fa-fw"></i> Log Mutasi Aset
    </a>
@stop

@section('content')
<style>
.bm-report-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 18px 20px;
    margin-bottom: 18px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.bm-report-header {
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 12px;
    margin-bottom: 16px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}
.bm-report-header h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
}
.bm-report-header p {
    margin: 3px 0 0;
    font-size: 12px;
    color: #64748b;
}
.bm-filter-bar {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px 14px;
    margin-bottom: 18px;
}
.bm-stat-card {
    border-radius: 10px;
    padding: 14px 16px;
    border: 1px solid #e2e8f0;
    margin-bottom: 16px;
}
.bm-stat-card .stat-lbl {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}
.bm-stat-card .stat-val {
    font-size: 26px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.15;
}
.stat-blue { background: #eff6ff; border-color: #bfdbfe; }
.stat-blue .stat-lbl { color: #1d4ed8; }
.stat-rose { background: #fff1f2; border-color: #fecdd3; }
.stat-rose .stat-lbl { color: #be123c; }
.stat-amber { background: #fffbeb; border-color: #fde68a; }
.stat-amber .stat-lbl { color: #b45309; }
.stat-emerald { background: #ecfdf5; border-color: #a7f3d0; }
.stat-emerald .stat-lbl { color: #047857; }

.bm-table-wrap {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 18px;
    background: #ffffff;
}
.bm-table {
    width: 100%;
    margin-bottom: 0 !important;
    background: #ffffff !important;
    color: #1e293b !important;
}
.bm-table thead th {
    background-color: #f1f5f9 !important;
    color: #334155 !important;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    border-bottom: 2px solid #cbd5e1 !important;
    padding: 9px 10px !important;
    white-space: nowrap;
}
.bm-table tbody tr {
    background-color: #ffffff !important;
    color: #1e293b !important;
}
.bm-table tbody tr:nth-of-type(even) {
    background-color: #f8fafc !important;
}
.bm-table tbody tr:hover {
    background-color: #f1f5f9 !important;
}
.bm-table tbody td {
    padding: 8px 10px !important;
    font-size: 12px;
    border-color: #e2e8f0 !important;
    vertical-align: middle !important;
    color: #1e293b !important;
}
.bm-table tfoot td {
    background-color: #f1f5f9 !important;
    color: #0f172a !important;
    font-weight: 700;
    border-top: 2px solid #cbd5e1 !important;
    padding: 9px 10px !important;
    font-size: 12.5px;
}
.bm-subpanel {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 14px;
    margin-bottom: 16px;
}
.bm-subpanel-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}
.bm-subpanel-head h4 {
    margin: 0;
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
}
.badge-create-pill {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 700;
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
}
.badge-delete-pill {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 700;
    background: #fff1f2;
    color: #be123c;
    border: 1px solid #fecdd3;
}

/* Dark Mode Support (Snipe-IT html[data-theme="dark"]) */
html[data-theme="dark"] .bm-report-card {
    background: #1e293b !important;
    border-color: #334155 !important;
}
html[data-theme="dark"] .bm-report-header {
    border-bottom-color: #334155 !important;
}
html[data-theme="dark"] .bm-report-header h3 {
    color: #f1f5f9 !important;
}
html[data-theme="dark"] .bm-report-header p {
    color: #94a3b8 !important;
}
html[data-theme="dark"] .bm-filter-bar {
    background: #0f172a !important;
    border-color: #334155 !important;
}
html[data-theme="dark"] .bm-filter-bar label,
html[data-theme="dark"] .bm-filter-bar span {
    color: #cbd5e1 !important;
}
html[data-theme="dark"] .bm-filter-bar .form-control {
    background-color: #1e293b !important;
    color: #f1f5f9 !important;
    border-color: #475569 !important;
}
html[data-theme="dark"] .bm-filter-bar .btn-default {
    background-color: #1e293b !important;
    color: #e2e8f0 !important;
    border-color: #475569 !important;
}
html[data-theme="dark"] .bm-filter-bar .btn-default:hover {
    background-color: #334155 !important;
    color: #ffffff !important;
}
html[data-theme="dark"] .bm-stat-card {
    background: #0f172a !important;
    border-color: #334155 !important;
}
html[data-theme="dark"] .bm-stat-card .stat-val {
    color: #f8fafc !important;
}
html[data-theme="dark"] .stat-blue .stat-lbl { color: #60a5fa !important; }
html[data-theme="dark"] .stat-rose .stat-lbl { color: #fb7185 !important; }
html[data-theme="dark"] .stat-amber .stat-lbl { color: #fbbf24 !important; }
html[data-theme="dark"] .stat-emerald .stat-lbl { color: #34d399 !important; }
html[data-theme="dark"] .bm-table-wrap,
html[data-theme="dark"] .bm-subpanel {
    background: #0f172a !important;
    border-color: #334155 !important;
}
html[data-theme="dark"] .bm-subpanel-head h4 {
    color: #f1f5f9 !important;
}
html[data-theme="dark"] .bm-subpanel-head span {
    color: #94a3b8 !important;
}
html[data-theme="dark"] .bm-table {
    background: #1e293b !important;
    color: #e2e8f0 !important;
}
html[data-theme="dark"] .bm-table thead th {
    background-color: #0f172a !important;
    color: #e2e8f0 !important;
    border-bottom-color: #334155 !important;
}
html[data-theme="dark"] .bm-table tbody tr {
    background-color: #1e293b !important;
    color: #e2e8f0 !important;
}
html[data-theme="dark"] .bm-table tbody tr:nth-of-type(even) {
    background-color: #243044 !important;
}
html[data-theme="dark"] .bm-table tbody tr:hover {
    background-color: #334155 !important;
}
html[data-theme="dark"] .bm-table tbody td {
    color: #e2e8f0 !important;
    border-color: #334155 !important;
}
html[data-theme="dark"] .bm-table tbody td strong {
    color: #f8fafc !important;
}
html[data-theme="dark"] .bm-table tbody td .text-muted {
    color: #94a3b8 !important;
}
html[data-theme="dark"] .bm-table tfoot td {
    background-color: #0f172a !important;
    color: #f8fafc !important;
    border-top-color: #475569 !important;
}
</style>

<div class="bm-report-card">
    <div class="bm-report-header">
        <div>
            <h3><i class="fa fa-pie-chart text-aqua fa-fw"></i> Rekap Asset Berdasarkan Company &amp; Kategori</h3>
            <p>Ringkasan kuantitas aset aktif per entitas perusahaan dan kategori hardware, serta audit aset baru &amp; dihapus ({{ $periodLabel }}).</p>
        </div>
        <div style="display: flex; gap: 6px; flex-wrap: wrap; align-items: center;">
            <form method="POST" action="{{ route('custom.bm_asset_report.snapshot') }}" style="margin: 0;" onsubmit="return confirm('Simpan snapshot komposisi aset bulan {{ date('Y-m') }} sekarang untuk arsip audit ISO 9001:2015?');">
                @csrf
                <input type="hidden" name="month" value="{{ date('Y-m') }}">
                <button type="submit" class="btn btn-info btn-sm" style="font-weight: 600;">
                    <i class="fa fa-camera fa-fw"></i> Simpan Snapshot ({{ date('Y-m') }})
                </button>
            </form>
            <a href="{{ route('custom.bm_asset_report.print', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}" target="_blank" class="btn btn-warning btn-sm" style="font-weight: 600;">
                <i class="fa fa-television fa-fw"></i> Generate Laporan (16:9)
            </a>
            <a href="{{ route('custom.bm_asset_report', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn btn-success btn-sm">
                <i class="fa fa-file-excel-o fa-fw"></i> Export Excel
            </a>
        </div>
    </div>

    @if (!empty($activeSnapshotMeta))
        <div class="alert alert-info" style="margin-bottom: 14px; border-radius: 8px;">
            <i class="fa fa-archive fa-fw"></i>
            <strong>Mode Snapshot Historis ({{ $activeSnapshotMeta['month'] }})</strong> &mdash;
            Menampilkan komposisi aset per akhir periode snapshot (diambil pada <strong>{{ $activeSnapshotMeta['captured_at'] }}</strong> oleh <strong>{{ $activeSnapshotMeta['captured_by'] }}</strong>).
            <a href="{{ route('custom.bm_asset_report') }}" class="btn btn-xs btn-default pull-right">Kembali ke Live Data</a>
        </div>
    @endif

    {{-- Filter Bar --}}
    <div class="bm-filter-bar">
        <form method="GET" action="{{ route('custom.bm_asset_report') }}" id="bmAssetReportFilterForm" class="form-inline">
            <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="snapshot" style="display: block; font-size: 11.5px; font-weight: 600; margin-bottom: 3px;">Mode / Snapshot ISO</label>
                    <select id="snapshot" name="snapshot" class="form-control input-sm" onchange="this.form.submit()" style="min-width: 170px;">
                        <option value="live" {{ ($selectedSnapshot ?? 'live') === 'live' ? 'selected' : '' }}>Live Real-Time (Saat Ini)</option>
                        @foreach (($availableSnapshots ?? []) as $snapMonth => $snapInfo)
                            <option value="{{ $snapMonth }}" {{ ($selectedSnapshot ?? 'live') === $snapMonth ? 'selected' : '' }}>
                                Snapshot {{ $snapMonth }} ({{ number_format($snapInfo['grand_total']) }} unit)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="date_from" style="display: block; font-size: 11.5px; font-weight: 600; margin-bottom: 3px;">Tanggal Awal</label>
                    <input type="date" id="date_from" name="date_from" value="{{ $dateFrom }}" class="form-control input-sm" style="width: 145px;">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="date_to" style="display: block; font-size: 11.5px; font-weight: 600; margin-bottom: 3px;">Tanggal Akhir</label>
                    <input type="date" id="date_to" name="date_to" value="{{ $dateTo }}" class="form-control input-sm" style="width: 145px;">
                </div>
                <div style="display: flex; gap: 6px;">
                    <button type="submit" class="btn btn-primary btn-sm" style="font-weight: 600;">
                        <i class="fa fa-filter fa-fw"></i> Filter
                    </button>
                    <a href="{{ route('custom.bm_asset_report') }}" class="btn btn-default btn-sm">
                        <i class="fa fa-refresh fa-fw"></i> Reset
                    </a>
                </div>
                <div style="margin-left: auto; display: flex; flex-wrap: wrap; gap: 4px; align-items: center;">
                    <span style="font-size: 11px; font-weight: 600; margin-right: 4px;">Quick Range:</span>
                    <button type="button" class="btn btn-default btn-xs" onclick="bmReportPreset('today')">Hari Ini</button>
                    <button type="button" class="btn btn-default btn-xs" onclick="bmReportPreset('last7')">7 Hari</button>
                    <button type="button" class="btn btn-default btn-xs" onclick="bmReportPreset('last30')">30 Hari</button>
                    <button type="button" class="btn btn-default btn-xs" onclick="bmReportPreset('this_month')">Bulan Ini</button>
                    <button type="button" class="btn btn-default btn-xs" onclick="bmReportPreset('last_month')">Bulan Lalu</button>
                    <button type="button" class="btn btn-default btn-xs" onclick="bmReportPreset('this_year')">Tahun Ini</button>
                    <button type="button" class="btn btn-default btn-xs" onclick="bmReportPreset('all')">Semua</button>
                </div>
            </div>
        </form>
    </div>

    {{-- 4 Stat Summary Cards --}}
    <div class="row">
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="bm-stat-card stat-blue">
                <div class="stat-lbl">Aset Baru Ditambahkan</div>
                <div class="stat-val">{{ number_format($createdCount) }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="bm-stat-card stat-rose">
                <div class="stat-lbl">Aset Dihapus</div>
                <div class="stat-val">{{ number_format($deletedCount) }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="bm-stat-card stat-amber">
                <div class="stat-lbl">Aset Dalam Perbaikan</div>
                <div class="stat-val">{{ number_format($repairTotal) }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="bm-stat-card stat-emerald">
                <div class="stat-lbl">Aset Dipinjam</div>
                <div class="stat-val">{{ number_format($loanTotal) }}</div>
            </div>
        </div>
    </div>

    {{-- Matrix Pivot Table: Company x Kategori --}}
    <div class="bm-table-wrap">
        <div class="table-responsive">
            <table class="table bm-table table-bordered table-hover">
                <thead>
                    <tr>
                        <th style="min-width: 190px;">Company</th>
                        @foreach ($categoryNames as $categoryName)
                            <th style="text-align: center;">{{ $categoryName }}</th>
                        @endforeach
                        <th style="text-align: center; width: 90px;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($companyMap as $companyName => $categories)
                        @php $companyTotal = 0; @endphp
                        <tr>
                            <td style="font-weight: 700; white-space: nowrap;">{{ $companyName }}</td>
                            @foreach ($categoryNames as $categoryName)
                                @php
                                    $qty = (int) ($categories[$categoryName] ?? 0);
                                    $companyTotal += $qty;
                                @endphp
                                <td style="text-align: center;">{{ $qty }}</td>
                            @endforeach
                            <td style="text-align: center; font-weight: 700; color: #0284c7;">{{ number_format($companyTotal) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 2 + count($categoryNames) }}" style="text-align: center; padding: 24px;" class="text-muted">
                                Belum ada data aset aktif untuk direkap.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if (!empty($companyMap))
                    <tfoot>
                        <tr>
                            <td>Grand Total</td>
                            @foreach ($categoryNames as $categoryName)
                                <td style="text-align: center;">{{ number_format($categoryTotals[$categoryName] ?? 0) }}</td>
                            @endforeach
                            <td style="text-align: center; color: #0284c7;">
                                {{ number_format($grandTotal) }}
                                @if (!empty($previousSnapshotDelta))
                                    @php $d = $previousSnapshotDelta['diff']; @endphp
                                    <div style="font-size: 10px; font-weight: 600; color: {{ $d >= 0 ? '#16a34a' : '#dc2626' }};">
                                        ({{ $d >= 0 ? '+' : '' }}{{ number_format($d) }} vs {{ $previousSnapshotDelta['month'] }})
                                    </div>
                                @endif
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    {{-- Sub-Table 1: Aset Baru Dibuat --}}
    <div class="bm-subpanel">
        <div class="bm-subpanel-head">
            <h4><i class="fa fa-plus-circle text-primary fa-fw"></i> Aset Baru Dibuat ({{ number_format($createdCount) }})</h4>
            <span style="font-size: 11px; font-weight: 600;">Activity: Create New</span>
        </div>
        <div class="bm-table-wrap" style="margin-bottom: 0;">
            <div class="table-responsive">
                <table class="table bm-table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 145px;">Tanggal</th>
                            <th>Asset</th>
                            <th style="width: 150px;">Model</th>
                            <th style="width: 140px;">Serial</th>
                            <th style="width: 160px;">Company</th>
                            <th style="width: 150px;">Kategori</th>
                            <th style="width: 105px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($createdRows as $row)
                            @php
                                $item = $row->item;
                                $waktu = \Carbon\Carbon::parse($row->created_at);
                            @endphp
                            <tr>
                                <td style="font-family: monospace; font-size: 11.5px;">{{ $waktu->format('d/m/Y H:i') }} WIB</td>
                                <td>
                                    <strong>{{ $item ? ($item->name ?: ($item->model ? $item->model->name : 'Asset #' . $row->item_id)) : ('Asset #' . $row->item_id) }}</strong>
                                    @if ($item && !empty($item->asset_tag))
                                        <div style="font-size: 10.5px; font-family: monospace;" class="text-muted">Tag: {{ $item->asset_tag }}</div>
                                    @endif
                                </td>
                                <td>{{ ($item && $item->model) ? $item->model->name : '-' }}</td>
                                <td style="font-family: monospace;">{{ ($item && !empty($item->serial)) ? $item->serial : '-' }}</td>
                                <td>{{ ($item && $item->company) ? $item->company->name : '-' }}</td>
                                <td>{{ ($item && $item->model && $item->model->category) ? $item->model->category->name : '-' }}</td>
                                <td style="text-align: center;"><span class="badge-create-pill">Create New</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 20px;" class="text-muted">
                                    Belum ada aset baru pada range tanggal ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Sub-Table 2: Aset Dihapus --}}
    <div class="bm-subpanel" style="margin-bottom: 0;">
        <div class="bm-subpanel-head">
            <h4><i class="fa fa-trash text-danger fa-fw"></i> Aset Dihapus ({{ number_format($deletedCount) }})</h4>
            <span style="font-size: 11px; font-weight: 600;">Activity: Delete</span>
        </div>
        <div class="bm-table-wrap" style="margin-bottom: 0;">
            <div class="table-responsive">
                <table class="table bm-table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 145px;">Tanggal</th>
                            <th>Asset</th>
                            <th style="width: 150px;">Model</th>
                            <th style="width: 140px;">Serial</th>
                            <th style="width: 160px;">Company</th>
                            <th style="width: 150px;">Kategori</th>
                            <th style="width: 105px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($deletedRows as $row)
                            @php
                                $item = $row->item;
                                $waktu = \Carbon\Carbon::parse($row->created_at);
                            @endphp
                            <tr>
                                <td style="font-family: monospace; font-size: 11.5px;">{{ $waktu->format('d/m/Y H:i') }} WIB</td>
                                <td>
                                    <strong>{{ $item ? ($item->name ?: ($item->model ? $item->model->name : 'Asset #' . $row->item_id)) : ('Asset #' . $row->item_id) }}</strong>
                                    @if ($item && !empty($item->asset_tag))
                                        <div style="font-size: 10.5px; font-family: monospace;" class="text-muted">Tag: {{ $item->asset_tag }}</div>
                                    @endif
                                </td>
                                <td>{{ ($item && $item->model) ? $item->model->name : '-' }}</td>
                                <td style="font-family: monospace;">{{ ($item && !empty($item->serial)) ? $item->serial : '-' }}</td>
                                <td>{{ ($item && $item->company) ? $item->company->name : '-' }}</td>
                                <td>{{ ($item && $item->model && $item->model->category) ? $item->model->category->name : '-' }}</td>
                                <td style="text-align: center;"><span class="badge-delete-pill">Delete</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 20px;" class="text-muted">
                                    Belum ada aset yang dihapus pada range tanggal ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function bmFmtISO(d) {
    var m = '' + (d.getMonth() + 1);
    var day = '' + d.getDate();
    if (m.length < 2) m = '0' + m;
    if (day.length < 2) day = '0' + day;
    return [d.getFullYear(), m, day].join('-');
}

function bmReportPreset(preset) {
    var today = new Date();
    var from = '', to = bmFmtISO(today);

    if (preset === 'today') {
        from = bmFmtISO(today);
    } else if (preset === 'last7') {
        var d7 = new Date(); d7.setDate(d7.getDate() - 7); from = bmFmtISO(d7);
    } else if (preset === 'last30') {
        var d30 = new Date(); d30.setDate(d30.getDate() - 30); from = bmFmtISO(d30);
    } else if (preset === 'this_month') {
        from = bmFmtISO(new Date(today.getFullYear(), today.getMonth(), 1));
    } else if (preset === 'last_month') {
        from = bmFmtISO(new Date(today.getFullYear(), today.getMonth() - 1, 1));
        to = bmFmtISO(new Date(today.getFullYear(), today.getMonth(), 0));
    } else if (preset === 'this_year') {
        from = bmFmtISO(new Date(today.getFullYear(), 0, 1));
    } else if (preset === 'all') {
        from = ''; to = '';
    }

    document.getElementById('date_from').value = from;
    document.getElementById('date_to').value = to;
    document.getElementById('bmAssetReportFilterForm').submit();
}
</script>
@stop
