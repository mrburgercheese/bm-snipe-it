@extends('layouts/default')

@section('title')
Agenda Tahunan Cleaning Hardware &amp; OKR Kuartal
@parent
@stop

@section('header_right')
<div class="pull-right" style="display:flex; gap:8px; align-items:center;">
    <button type="button" class="btn btn-success btn-sm" id="btnOpenGenerateModal" style="border-radius: 6px; font-weight: 600;">
        <i class="fas fa-plus"></i> Generate Jadwal
    </button>
    <div class="btn-group">
        <button type="button" class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 6px; font-weight: 500;">
            <i class="fas fa-sliders-h"></i> Laporan &amp; Alat <span class="caret"></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-right ac-tools-dropdown" style="min-width: 220px;">
            <li>
                <a href="{{ route('custom.annual_cleaning.report', request()->query()) }}" target="_blank">
                    <i class="fas fa-print fa-fw" style="color:#2563eb;"></i> Cetak Laporan A4
                </a>
            </li>
            <li>
                <a href="{{ route('custom.annual_cleaning.export', request()->query()) }}">
                    <i class="fas fa-file-excel fa-fw" style="color:#16a34a;"></i> Export Excel (.xls)
                </a>
            </li>
            <li role="separator" class="divider"></li>
            <li>
                <a href="#" onclick="event.preventDefault(); document.getElementById('syncHeskHiddenForm').submit();">
                    <i class="fas fa-sync-alt fa-fw" style="color:#0284c7;"></i> Sync Status HESK (Read-Only)
                </a>
            </li>
            <li>
                <a href="#" id="btnOpenLogsModal">
                    <i class="fas fa-history fa-fw" style="color:#64748b;"></i> View Log Cleaning
                </a>
            </li>
            <li role="separator" class="divider"></li>
            <li>
                <a href="#" data-toggle="modal" data-target="#okrSettingsModal">
                    <i class="fas fa-cog fa-fw" style="color:#64748b;"></i> Pengaturan OKR &amp; Laporan
                </a>
            </li>
        </ul>
    </div>
    <form action="{{ route('custom.annual_cleaning.sync_hesk') }}" method="POST" id="syncHeskHiddenForm" style="display:none;">
        {{ csrf_field() }}
        <input type="hidden" name="tahun" value="{{ $tahun }}">
    </form>
</div>
@stop

@section('content')
<style>
    /* Header Tools Dropdown Override (Mencegah skin coklat bawaan Snipe-IT) */
    .content-header ul.dropdown-menu.ac-tools-dropdown,
    ul.dropdown-menu.ac-tools-dropdown {
        background-color: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12) !important;
        padding: 6px 0 !important;
        margin-top: 6px !important;
        z-index: 1050 !important;
    }
    ul.dropdown-menu.ac-tools-dropdown > li {
        background-color: #ffffff !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    ul.dropdown-menu.ac-tools-dropdown > li > a {
        color: #1e293b !important;
        padding: 8px 14px !important;
        font-size: 12.5px !important;
        font-weight: 500 !important;
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        background-color: #ffffff !important;
        transition: background-color 0.12s ease, color 0.12s ease;
    }
    ul.dropdown-menu.ac-tools-dropdown > li:hover,
    ul.dropdown-menu.ac-tools-dropdown > li:hover > a,
    ul.dropdown-menu.ac-tools-dropdown > li > a:hover,
    ul.dropdown-menu.ac-tools-dropdown > li > a:focus {
        background-color: #eff6ff !important;
        color: #1d4ed8 !important;
    }
    ul.dropdown-menu.ac-tools-dropdown > li.divider {
        background-color: #e2e8f0 !important;
        height: 1px !important;
        margin: 5px 0 !important;
    }
    html[data-theme="dark"] ul.dropdown-menu.ac-tools-dropdown {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.45) !important;
    }
    html[data-theme="dark"] ul.dropdown-menu.ac-tools-dropdown > li,
    html[data-theme="dark"] ul.dropdown-menu.ac-tools-dropdown > li > a {
        background-color: #1e293b !important;
        color: #e2e8f0 !important;
    }
    html[data-theme="dark"] ul.dropdown-menu.ac-tools-dropdown > li:hover,
    html[data-theme="dark"] ul.dropdown-menu.ac-tools-dropdown > li:hover > a,
    html[data-theme="dark"] ul.dropdown-menu.ac-tools-dropdown > li > a:hover,
    html[data-theme="dark"] ul.dropdown-menu.ac-tools-dropdown > li > a:focus {
        background-color: #1e3a8a !important;
        color: #93c5fd !important;
    }
    html[data-theme="dark"] ul.dropdown-menu.ac-tools-dropdown > li.divider {
        background-color: #334155 !important;
    }

    /* Crisp Corporate OKR Cards (Layout ringkas + kontras CSS solid) */
    .ac-okr-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
        margin-bottom: 16px;
    }
    @media (max-width: 1100px) {
        .ac-okr-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
        .ac-okr-grid { grid-template-columns: 1fr; }
    }
    .ac-okr-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 13px 15px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease, background-color 0.15s ease;
        text-decoration: none !important;
        display: block;
        color: inherit !important;
    }
    .ac-okr-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(15, 23, 42, 0.08);
        border-color: #94a3b8;
    }
    .ac-okr-card.is-passed {
        background: #f0fdf4;
        border-color: #86efac;
    }
    .ac-okr-card.is-passed:hover {
        background: #dcfce7;
        border-color: #4ade80;
    }
    .ac-okr-card.is-passed .ac-progress-fill {
        background: #16a34a;
    }
    .ac-okr-card.is-active {
        border: 2px solid #2563eb;
        background: #eff6ff;
    }
    .ac-okr-card.is-passed.is-active {
        background: #f0fdf4;
        border: 2px solid #2563eb;
    }
    .ac-okr-card.is-annual {
        border-left: 4px solid #0f766e;
    }
    .ac-okr-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 5px;
    }
    .ac-okr-title {
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        color: #475569;
        letter-spacing: 0.35px;
    }
    .ac-okr-badge {
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 99px;
    }
    .ac-okr-badge.pass { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .ac-okr-badge.prog { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .ac-okr-badge.empty { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }
    .ac-okr-val {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.15;
    }
    .ac-okr-sub {
        font-size: 11.5px;
        color: #475569;
        font-weight: 500;
        margin-top: 3px;
    }
    .ac-progress {
        height: 5px;
        border-radius: 99px;
        background: #e2e8f0;
        overflow: hidden;
        margin-top: 8px;
    }
    .ac-progress-fill {
        height: 100%;
        border-radius: 99px;
        background: linear-gradient(90deg, #2563eb, #10b981);
    }

    /* Main Card + Integrated Group Tabs */
    .ac-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    .ac-group-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 0 18px;
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
    }
    .ac-group-tab {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 11px 12px;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        text-decoration: none !important;
        border-bottom: 2px solid transparent;
        margin-bottom: -1px;
        transition: color 0.15s ease, border-color 0.15s ease;
    }
    .ac-group-tab:hover {
        color: #0f172a;
    }
    .ac-group-tab.is-active {
        color: #1d4ed8;
        font-weight: 700;
        border-bottom-color: #2563eb;
    }
    .ac-tab-count {
        font-size: 11px;
        color: #334155;
        background: #f1f5f9;
        padding: 1px 7px;
        border-radius: 99px;
        font-weight: 700;
    }
    .ac-group-tab.is-active .ac-tab-count {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .ac-filter-bar {
        padding: 13px 18px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    .ac-adv-row {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed #cbd5e1;
    }

    /* Solid Crisp Snipe-IT Table */
    .ac-table {
        width: 100%;
        margin-bottom: 0;
    }
    .ac-table th {
        background: #f1f5f9;
        color: #334155;
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 11px 12px !important;
        border-bottom: 2px solid #cbd5e1 !important;
        white-space: nowrap;
    }
    .ac-table td {
        padding: 10px 12px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12.5px;
        color: #1e293b;
    }
    .ac-table tbody tr:hover {
        background: #f8fafc;
    }
    .ac-asset-link {
        font-weight: 700;
        color: #0f172a;
        text-decoration: none;
    }
    .ac-asset-link:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }
    .badge-tag {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 5px;
        font-family: monospace;
        font-size: 11.5px;
        font-weight: 700;
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }
    .ac-muted-meta {
        font-size: 11.5px;
        color: #475569;
        font-weight: 500;
    }
    .badge-q {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 800;
        background: #e2e8f0;
        color: #1e293b;
        border: 1px solid #cbd5e1;
    }
    .badge-ticket {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border-radius: 5px;
        font-family: monospace;
        font-size: 11.5px;
        font-weight: 700;
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #cbd5e1;
        text-decoration: none !important;
    }
    .badge-ticket:hover {
        border-color: #2563eb;
        background: #eff6ff;
        color: #1d4ed8;
    }
    .ac-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }
    .ac-dot.done { background: #16a34a; }
    .ac-dot.open { background: #d97706; }

    .ac-status-pill {
        display: inline-block;
        padding: 2px 9px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 700;
    }
    .ac-status-pill.done { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .ac-status-pill.pending { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }

    .ac-pagination-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 11px 18px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        font-size: 12px;
        color: #475569;
    }
    .ac-pagination-bar .pagination {
        margin: 0;
    }

    .ac-checklist-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
        margin-bottom: 14px;
    }
    @media (max-width: 768px) {
        .ac-checklist-grid { grid-template-columns: 1fr; }
    }
    .ac-check-tile {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #f8fafc;
        cursor: pointer;
        font-size: 12.5px;
        font-weight: 500;
        margin: 0;
    }
    .ac-check-tile input {
        margin: 0;
        cursor: pointer;
    }

    /* Dark Mode Support */
    html[data-theme="dark"] .ac-okr-card,
    html[data-theme="dark"] .ac-card,
    html[data-theme="dark"] .ac-group-tabs,
    html[data-theme="dark"] .ac-pagination-bar {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }
    html[data-theme="dark"] .ac-okr-card.is-passed {
        background: rgba(22, 163, 74, 0.14) !important;
        border-color: #166534 !important;
    }
    html[data-theme="dark"] .ac-okr-card.is-active {
        background: #172554 !important;
        border-color: #3b82f6 !important;
        box-shadow: none !important;
    }
    html[data-theme="dark"] .ac-okr-card.is-passed.is-active {
        background: rgba(22, 163, 74, 0.22) !important;
        border-color: #3b82f6 !important;
    }
    html[data-theme="dark"] .ac-okr-title,
    html[data-theme="dark"] .ac-okr-sub,
    html[data-theme="dark"] .ac-muted-meta,
    html[data-theme="dark"] .ac-group-tab { color: #94a3b8 !important; }
    html[data-theme="dark"] .ac-okr-val,
    html[data-theme="dark"] .ac-asset-link { color: #f8fafc !important; }
    html[data-theme="dark"] .ac-group-tab.is-active { color: #60a5fa !important; border-bottom-color: #60a5fa !important; }
    html[data-theme="dark"] .ac-tab-count { background: #0f172a !important; color: #94a3b8 !important; }
    html[data-theme="dark"] .ac-progress { background: #334155 !important; }
    html[data-theme="dark"] .ac-filter-bar {
        background: #0f172a !important;
        border-color: #334155 !important;
    }
    html[data-theme="dark"] .ac-table { background: #1e293b !important; }
    html[data-theme="dark"] .ac-table th {
        background: #0f172a !important;
        color: #cbd5e1 !important;
        border-bottom-color: #334155 !important;
    }
    html[data-theme="dark"] .ac-table td {
        border-bottom-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    html[data-theme="dark"] .ac-table tbody tr:hover { background: #263349 !important; }
    html[data-theme="dark"] .ac-card .form-control,
    html[data-theme="dark"] .ac-card select,
    html[data-theme="dark"] .ac-card input,
    html[data-theme="dark"] .modal-content .form-control {
        background-color: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #475569 !important;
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
    html[data-theme="dark"] .ac-check-tile {
        background: #0f172a !important;
        border-color: #475569 !important;
        color: #e2e8f0 !important;
    }
    html[data-theme="dark"] .badge-tag,
    html[data-theme="dark"] .badge-ticket,
    html[data-theme="dark"] .badge-q {
        background: #0f172a !important;
        color: #cbd5e1 !important;
        border-color: #334155 !important;
    }
</style>

@if (!$heskMeta['ok'])
    <div class="alert alert-warning" style="border-radius: 6px;">
        <i class="fas fa-exclamation-triangle"></i>
        <strong>Koneksi Database HESK ITSM:</strong> {{ $heskMeta['error'] }}.
        Penjadwalan lokal tetap berjalan, namun pembuatan &amp; sinkronisasi tiket ITSM memerlukan koneksi aktif ke server database HESK.
    </div>
@endif

{{-- OKR Q1 - Q4 + Ringkasan Scorecard --}}
<div class="ac-okr-grid">
    @foreach ($scorecard['quarters'] as $qKey => $qData)
        @php
            $isActiveQ = ($filterMode === 'okr' && $kuartal === $qKey);
            $qUrl = route('custom.annual_cleaning.index', array_merge(request()->query(), [
                'tahun' => $tahun,
                'filter_mode' => 'okr',
                'kuartal' => $qKey,
                'page' => 1,
            ]));
        @endphp
        <a href="{{ $qUrl }}" class="ac-okr-card {{ $qData['passed'] ? 'is-passed' : '' }} {{ $isActiveQ ? 'is-active' : '' }}" title="Filter {{ $qData['label'] }}">
            <div class="ac-okr-head">
                <span class="ac-okr-title">{{ $qData['label'] }}</span>
                @if ($qData['total'] === 0)
                    <span class="ac-okr-badge empty">Kosong</span>
                @elseif ($qData['passed'])
                    <span class="ac-okr-badge pass">Lulus</span>
                @else
                    <span class="ac-okr-badge prog">Berjalan</span>
                @endif
            </div>
            <div class="ac-okr-val">{{ number_format($qData['pct'], 1) }}%</div>
            <div class="ac-okr-sub">
                {{ $qData['completed'] }} / {{ $qData['total'] }} selesai
                @if ($qData['carry_over'] > 0)
                    &bull; <span style="color:#b45309;">{{ $qData['carry_over'] }} carry-over</span>
                @endif
            </div>
            <div class="ac-progress">
                <div class="ac-progress-fill" style="width: {{ min(100, $qData['pct']) }}%;"></div>
            </div>
        </a>
    @endforeach

    @php
        $ann = $scorecard['annual'];
        $fSum = $scorecard['filtered'];
        $showFilteredCard = $fSum['is_filtered'];
        $cardStat = $showFilteredCard ? $fSum : $ann;
        $isActiveAll = ($filterMode === 'okr' && $kuartal === 'ALL' && !$showFilteredCard);
        $allUrl = route('custom.annual_cleaning.index', [
            'tahun' => $tahun,
            'filter_mode' => 'okr',
            'kuartal' => 'all',
        ]);
    @endphp
    <a href="{{ $allUrl }}" class="ac-okr-card is-annual {{ $cardStat['passed'] ? 'is-passed' : '' }} {{ $isActiveAll ? 'is-active' : '' }}" title="Reset ke seluruh agenda tahun {{ $tahun }}">
        <div class="ac-okr-head">
            <span class="ac-okr-title">{{ $showFilteredCard ? 'Hasil Filter Aktif' : "Tahun {$tahun}" }}</span>
            @if ($cardStat['total'] === 0)
                <span class="ac-okr-badge empty">Kosong</span>
            @elseif ($cardStat['passed'])
                <span class="ac-okr-badge pass">Lulus &ge; {{ number_format($targetOkrPct, 0) }}%</span>
            @else
                <span class="ac-okr-badge prog">Target {{ number_format($targetOkrPct, 0) }}%</span>
            @endif
        </div>
        <div class="ac-okr-val">{{ $cardStat['completed'] }} <small style="font-size:13px; font-weight:500; color:#64748b;">/ {{ $cardStat['total'] }}</small></div>
        <div class="ac-okr-sub">
            {{ number_format($cardStat['pct'], 1) }}% &bull; ITSM {{ $cardStat['resolved_hesk'] }}/{{ $cardStat['ticketed'] }}
            @if ($showFilteredCard)
                <span style="margin-left:4px;">(Total {{ $tahun }}: {{ $ann['completed'] }}/{{ $ann['total'] }})</span>
            @endif
        </div>
        <div class="ac-progress">
            <div class="ac-progress-fill" style="width: {{ min(100, $cardStat['pct']) }}%; background: #0f766e;"></div>
        </div>
    </a>
</div>

{{-- Main Table Card with Integrated Group Tabs & Compact 1-Row Filter --}}
<div class="ac-card">
    <div class="ac-group-tabs">
        @php
            $allGrpUrl = route('custom.annual_cleaning.index', array_merge(request()->query(), [
                'tahun' => $tahun,
                'device_group' => 'all',
                'page' => 1,
            ]));
        @endphp
        <a href="{{ $allGrpUrl }}" class="ac-group-tab {{ $deviceGroup === 'all' ? 'is-active' : '' }}">
            <span>Semua</span>
            <span class="ac-tab-count">{{ $scorecard['filtered']['completed'] }}/{{ $scorecard['filtered']['total'] }}</span>
        </a>
        @foreach ($scorecard['by_group'] as $gKey => $gData)
            @php
                $isGrpActive = ($deviceGroup === $gKey);
                $gUrl = route('custom.annual_cleaning.index', array_merge(request()->query(), [
                    'tahun' => $tahun,
                    'device_group' => $isGrpActive ? 'all' : $gKey,
                    'page' => 1,
                ]));
            @endphp
            <a href="{{ $gUrl }}" class="ac-group-tab {{ $isGrpActive ? 'is-active' : '' }}">
                <span>{{ $gData['label'] }}</span>
                <span class="ac-tab-count">{{ $gData['completed'] }}/{{ $gData['total'] }}</span>
            </a>
        @endforeach
    </div>

    @php
        $hasAdvFilter = ($filterMode === 'range') || ($companyId !== 'all') || ($locationId !== 'all') || ($perPage !== 25);
    @endphp
    <form method="GET" action="{{ route('custom.annual_cleaning.index') }}" class="ac-filter-bar" id="filterForm">
        <input type="hidden" name="device_group" value="{{ $deviceGroup }}">
        <div class="row" style="display:flex; flex-wrap:wrap; align-items:center; margin:0 -5px;">
            <div style="padding:0 5px; width:130px; margin-bottom:4px;">
                <select name="tahun" class="form-control input-sm" onchange="this.form.submit()">
                    @foreach ($availableYears as $yr)
                        <option value="{{ $yr }}" {{ (int) $tahun === (int) $yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
                    @endforeach
                </select>
            </div>
            <div style="padding:0 5px; width:150px; margin-bottom:4px; {{ $filterMode === 'range' ? 'display:none;' : '' }}" id="quarterFilterBox">
                <select name="kuartal" class="form-control input-sm" onchange="this.form.submit()">
                    <option value="all" {{ $kuartal === 'ALL' ? 'selected' : '' }}>Semua Kuartal</option>
                    <option value="Q1" {{ $kuartal === 'Q1' ? 'selected' : '' }}>Q1 (Jan–Mar)</option>
                    <option value="Q2" {{ $kuartal === 'Q2' ? 'selected' : '' }}>Q2 (Apr–Jun)</option>
                    <option value="Q3" {{ $kuartal === 'Q3' ? 'selected' : '' }}>Q3 (Jul–Sep)</option>
                    <option value="Q4" {{ $kuartal === 'Q4' ? 'selected' : '' }}>Q4 (Okt–Des)</option>
                </select>
            </div>
            <div style="padding:0 5px; width:145px; margin-bottom:4px;">
                <select name="status" class="form-control input-sm" onchange="this.form.submit()">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div style="padding:0 5px; flex:1; min-width:200px; margin-bottom:4px;">
                <input type="text" name="search" class="form-control input-sm" value="{{ $search }}" placeholder="Cari nama perangkat, tag aset, tiket HESK, pelaksana...">
            </div>
            <div style="padding:0 5px; display:flex; gap:5px; margin-bottom:4px;">
                <button type="submit" class="btn btn-primary btn-sm" style="font-weight:600;">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <button type="button" class="btn btn-default btn-sm" id="btnToggleAdvFilter" title="Filter Lanjutan (Range Tanggal, PT, Lokasi)">
                    <i class="fas fa-sliders-h"></i> Lanjutan
                </button>
                <a href="{{ route('custom.annual_cleaning.index', ['tahun' => $tahun]) }}" class="btn btn-default btn-sm" title="Reset Filter">
                    <i class="fas fa-undo"></i>
                </a>
            </div>
        </div>

        <div class="ac-adv-row" id="advancedFilterRow" style="{{ $hasAdvFilter ? '' : 'display:none;' }}">
            <div class="row">
                <div class="col-md-2 col-sm-4" style="margin-bottom:6px;">
                    <label style="font-size:10.5px; font-weight:600; color:#64748b;">Mode Filter Waktu</label>
                    <select name="filter_mode" id="filterModeSelect" class="form-control input-sm" onchange="toggleFilterModeUI()">
                        <option value="okr" {{ $filterMode === 'okr' ? 'selected' : '' }}>Target Kuartal (OKR)</option>
                        <option value="range" {{ $filterMode === 'range' ? 'selected' : '' }}>Range Tanggal</option>
                    </select>
                </div>
                <div class="col-md-2 col-sm-4 range-date-box" style="margin-bottom:6px; {{ $filterMode === 'okr' ? 'display:none;' : '' }}">
                    <label style="font-size:10.5px; font-weight:600; color:#64748b;">Tanggal Dari</label>
                    <input type="date" name="date_from" class="form-control input-sm" value="{{ $dateFrom }}">
                </div>
                <div class="col-md-2 col-sm-4 range-date-box" style="margin-bottom:6px; {{ $filterMode === 'okr' ? 'display:none;' : '' }}">
                    <label style="font-size:10.5px; font-weight:600; color:#64748b;">Tanggal Sampai</label>
                    <input type="date" name="date_to" class="form-control input-sm" value="{{ $dateTo }}">
                </div>
                <div class="col-md-3 col-sm-4" style="margin-bottom:6px;">
                    <label style="font-size:10.5px; font-weight:600; color:#64748b;">PT / Perusahaan</label>
                    <select name="company_id" class="form-control input-sm">
                        <option value="all">Semua PT / Perusahaan</option>
                        @foreach ($companies as $comp)
                            <option value="{{ $comp->id }}" {{ (string) $companyId === (string) $comp->id ? 'selected' : '' }}>{{ $comp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-sm-4" style="margin-bottom:6px;">
                    <label style="font-size:10.5px; font-weight:600; color:#64748b;">Lokasi</label>
                    <select name="location_id" class="form-control input-sm">
                        <option value="all">Semua Lokasi</option>
                        @foreach ($locations as $loc)
                            <option value="{{ $loc->id }}" {{ (string) $locationId === (string) $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-sm-4" style="margin-bottom:6px;">
                    <label style="font-size:10.5px; font-weight:600; color:#64748b;">Baris / Halaman</label>
                    <select name="per_page" class="form-control input-sm" onchange="this.form.submit()">
                        @foreach ([25, 50, 100] as $pp)
                            <option value="{{ $pp }}" {{ (int) $perPage === $pp ? 'selected' : '' }}>{{ $pp }} baris</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover ac-table">
            <thead>
                <tr>
                    <th style="width:42px; text-align:center;">#</th>
                    <th>Kuartal</th>
                    <th>Perangkat &amp; Tag</th>
                    <th>Kelompok &amp; Lokasi</th>
                    <th>Tiket ITSM</th>
                    <th>Realisasi &amp; Maintenance</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $idx => $row)
                    @php
                        $isDone  = ($row->status === 'completed');
                        $gLabel  = $groupLabels[$row->device_group] ?? strtoupper($row->device_group);
                        $tStat   = $row->hesk_ticket_status !== null ? ($heskStatusMap[(int) $row->hesk_ticket_status] ?? 'Open') : null;
                        $isHeskDone = ((int) ($row->hesk_ticket_status ?? 0) === 3);
                        $rowNum  = ($rows->currentPage() - 1) * $rows->perPage() + $idx + 1;
                    @endphp
                    <tr>
                        <td style="text-align:center;" class="ac-muted-meta">{{ $rowNum }}</td>
                        <td>
                            <span class="badge-q">{{ $row->kuartal_target }}</span>
                            <div class="ac-muted-meta" style="margin-top:3px;">{{ $row->tanggal_rencana ?: '-' }}</div>
                            @if (!$isDone)
                                <button type="button"
                                        class="btn btn-link btn-xs btn-reschedule"
                                        style="padding:0; font-size:11px; color:#2563eb;"
                                        data-id="{{ $row->id }}"
                                        data-asset="{{ $row->asset_name }}"
                                        data-kuartal="{{ $row->kuartal_target }}"
                                        data-rencana="{{ $row->tanggal_rencana }}">
                                    Ubah Kuartal
                                </button>
                            @endif
                        </td>
                        <td>
                            <div>
                                <a href="{{ route('hardware.show', $row->asset_id) }}" target="_blank" class="ac-asset-link">{{ $row->asset_name ?: $row->model_name }}</a>
                                @if (!empty($row->asset_deleted_at))
                                    <span class="badge-tag" style="margin-left:4px;">Arsip</span>
                                @endif
                            </div>
                            <div style="margin-top:3px; display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                                <span class="badge-tag">{{ $row->asset_tag }}</span>
                                <span class="ac-muted-meta">{{ $row->model_name ?: '-' }}</span>
                                @if ($row->asset_ip)
                                    <span class="ac-muted-meta">&bull; {{ $row->asset_ip }}</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div style="font-weight:500;">{{ $gLabel }}</div>
                            <div class="ac-muted-meta" style="margin-top:2px;">{{ $row->location_name }} &bull; {{ $row->company_name ?: '-' }}</div>
                        </td>
                        <td>
                            @if (!empty($row->hesk_trackid))
                                <a href="{{ $heskBaseUrl }}/admin/admin_ticket.php?track={{ urlencode($row->hesk_trackid) }}"
                                   target="_blank"
                                   class="badge-ticket"
                                   title="Buka tiket di HESK ITSM">
                                    <span class="ac-dot {{ $isHeskDone ? 'done' : 'open' }}"></span>
                                    {{ $row->hesk_trackid }}
                                </a>
                                <div class="ac-muted-meta" style="margin-top:3px;">
                                    {{ $tStat ?? 'New' }}{{ $row->hesk_reply_id ? ' • Replied' : '' }}
                                </div>
                            @else
                                <span class="ac-muted-meta" style="display:block; margin-bottom:3px;">-</span>
                                <form action="{{ route('custom.annual_cleaning.create_ticket', $row->id) }}" method="POST" style="display:inline;">
                                    {{ csrf_field() }}
                                    <button type="submit" class="btn btn-default btn-xs">
                                        <i class="fas fa-plus"></i> Buat Tiket
                                    </button>
                                </form>
                            @endif
                        </td>
                        <td>
                            @if ($isDone)
                                <span class="ac-status-pill done">Selesai</span>
                                <span class="ac-muted-meta" style="margin-left:4px;">{{ $row->tanggal_pelaksanaan }}</span>
                                <div class="ac-muted-meta" style="margin-top:3px;">
                                    {{ $row->staf_nama }} &bull; {{ $row->kondisi }}
                                    @if ($row->maintenance_id)
                                        &bull; <a href="{{ url('maintenances/' . $row->maintenance_id . '/edit') }}" target="_blank" style="color:#475569;">Maint #{{ $row->maintenance_id }}</a>
                                    @endif
                                </div>
                            @else
                                <span class="ac-status-pill pending">Pending</span>
                                <div class="ac-muted-meta" style="margin-top:3px;">Menunggu pelaksanaan</div>
                            @endif
                        </td>
                        <td style="text-align:right; white-space:nowrap;">
                            <button type="button"
                                    class="btn {{ $isDone ? 'btn-default' : 'btn-success' }} btn-xs btn-open-realisasi"
                                    style="font-weight:500;"
                                    data-item='@json($row)'>
                                <i class="fas {{ $isDone ? 'fa-edit' : 'fa-reply' }}"></i>
                                {{ $isDone ? 'Edit' : 'Cleaning & Reply' }}
                            </button>
                            @if ($isDone)
                                <form action="{{ route('custom.annual_cleaning.reset', $row->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Reset realisasi lokal ke Pending dan hapus Maintenance terkait? (Riwayat reply HESK tetap aman)');">
                                    {{ csrf_field() }}
                                    <button type="submit" class="btn btn-default btn-xs" title="Reset ke Pending">
                                        <i class="fas fa-undo text-warning"></i>
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('custom.annual_cleaning.destroy', $row->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus perangkat ini dari agenda cleaning tahun {{ $tahun }}?');">
                                    {{ csrf_field() }}
                                    <button type="submit" class="btn btn-default btn-xs" title="Hapus dari Agenda">
                                        <i class="fas fa-trash text-danger"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:36px 20px !important; color:#64748b;">
                            <i class="fas fa-broom fa-2x" style="opacity:0.35; margin-bottom:8px; display:block;"></i>
                            Belum ada perangkat pada agenda cleaning tahun <strong>{{ $tahun }}</strong> sesuai filter aktif.<br>
                            Klik tombol <strong>Generate Jadwal</strong> di kanan atas untuk memilih perangkat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($rows->total() > 0)
        <div class="ac-pagination-bar">
            <div>
                Menampilkan <strong>{{ $rows->firstItem() }}–{{ $rows->lastItem() }}</strong> dari <strong>{{ $rows->total() }}</strong> perangkat
            </div>
            <div>
                {{ $rows->links() }}
            </div>
        </div>
    @endif
</div>

{{-- MODAL 1: Device Picker + Auto-Create Tiket HESK Preview --}}
<div class="modal fade" id="generatePickerModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" style="width:94%; max-width:1080px;">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#0f766e,#059669); color:#fff;">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:0.9;">&times;</button>
                <h4 class="modal-title" style="font-weight:800; color:#fff;">
                    <i class="fas fa-tasks"></i> Generate Jadwal Cleaning Tahunan &amp; Tiket ITSM (HESK)
                </h4>
            </div>
            <form action="{{ route('custom.annual_cleaning.generate') }}" method="POST" id="generateBatchForm">
                {{ csrf_field() }}
                <div class="modal-body">
                    {{-- Step 1: Parameter Agenda & Tiket --}}
                    <div id="pickerStep1">
                        <div class="row">
                            <div class="col-md-2 col-sm-4">
                                <label style="font-size:12px; font-weight:700;">Tahun Agenda</label>
                                <input type="number" name="tahun" id="genTahun" class="form-control input-sm" value="{{ $tahun }}" min="2020" max="2099" required>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <label style="font-size:12px; font-weight:700;">Target Kuartal (OKR)</label>
                                <select name="kuartal_target" id="genKuartal" class="form-control input-sm" required>
                                    <option value="Q1" {{ $currentQuarter === 'Q1' ? 'selected' : '' }}>Q1 (Jan–Mar)</option>
                                    <option value="Q2" {{ $currentQuarter === 'Q2' ? 'selected' : '' }}>Q2 (Apr–Jun)</option>
                                    <option value="Q3" {{ $currentQuarter === 'Q3' ? 'selected' : '' }}>Q3 (Jul–Sep)</option>
                                    <option value="Q4" {{ $currentQuarter === 'Q4' ? 'selected' : '' }}>Q4 (Okt–Des)</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <label style="font-size:12px; font-weight:700;">Tanggal Rencana</label>
                                <input type="date" name="tanggal_rencana" id="genRencana" class="form-control input-sm" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label style="font-size:12px; font-weight:700;">Kategori Tiket HESK</label>
                                <select name="hesk_category_id" id="genHeskCat" class="form-control input-sm">
                                    @forelse ($heskMeta['categories'] as $hc)
                                        <option value="{{ $hc['id'] }}" {{ (int) $hc['id'] === 11 ? 'selected' : '' }}>
                                            {{ $hc['name'] }} (ID {{ $hc['id'] }})
                                        </option>
                                    @empty
                                        <option value="11">Internal Task (ID 11)</option>
                                        <option value="2">Requested (ID 2)</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label style="font-size:12px; font-weight:700;">Owner / PIC HESK</label>
                                <select name="hesk_owner_id" id="genHeskOwner" class="form-control input-sm">
                                    <option value="0">-- Unassigned (0) --</option>
                                    @foreach ($heskMeta['staff'] as $hs)
                                        <option value="{{ $hs['id'] }}">{{ $hs['name'] }} ({{ $hs['user'] }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row" style="margin-top:10px; margin-bottom:12px;">
                            <div class="col-md-3 col-sm-6">
                                <label style="font-size:12px; font-weight:700;">Due Date Tiket (Opsional)</label>
                                <input type="date" name="due_date" id="genDueDate" class="form-control input-sm" placeholder="Default kategori / +3 hari">
                            </div>
                            <div class="col-md-9 col-sm-6" style="padding-top:24px;">
                                <label style="font-weight:700; cursor:pointer;">
                                    <input type="checkbox" name="create_ticket" id="genCreateTicket" value="1" checked>
                                    Otomatis buat tiket ke HESK ITSM (1 perangkat = 1 tiket, mengisi field aktif custom1–custom7)
                                </label>
                            </div>
                        </div>

                        <hr style="margin:10px 0;">

                        {{-- Filter Picker Perangkat --}}
                        <div class="row" style="margin-bottom:10px;">
                            <div class="col-md-2 col-sm-4">
                                <select id="pickGroup" class="form-control input-sm">
                                    <option value="all_target">4 Kelompok Utama</option>
                                    @foreach ($groupLabels as $gKey => $gLabel)
                                        <option value="{{ $gKey }}">{{ $gLabel }}</option>
                                    @endforeach
                                    <option value="all">Semua Kategori Snipe-IT</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <select id="pickCategory" class="form-control input-sm">
                                    <option value="all">Semua Kategori</option>
                                    @foreach ($assetCategories as $ac)
                                        <option value="{{ $ac->id }}">{{ $ac->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <select id="pickCompany" class="form-control input-sm">
                                    <option value="all">Semua PT</option>
                                    @foreach ($companies as $comp)
                                        <option value="{{ $comp->id }}">{{ $comp->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <select id="pickLocation" class="form-control input-sm">
                                    <option value="all">Semua Lokasi</option>
                                    @foreach ($locations as $loc)
                                        <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <input type="text" id="pickSearch" class="form-control input-sm" placeholder="Cari nama, tag, serial, IP...">
                            </div>
                            <div class="col-md-1 col-sm-2">
                                <button type="button" id="btnLoadPickerAssets" class="btn btn-primary btn-sm btn-block">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>

                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; font-size:12px;">
                            <div>
                                <label style="cursor:pointer; margin:0;">
                                    <input type="checkbox" id="pickCheckAll"> Pilih semua yang belum terjadwal
                                </label>
                            </div>
                            <div id="pickerCountInfo" style="color:#64748b; font-weight:600;">Memuat daftar perangkat...</div>
                        </div>

                        <div style="max-height:330px; overflow-y:auto; border:1px solid #cbd5e1; border-radius:6px;">
                            <table class="table table-condensed table-hover" style="margin-bottom:0; font-size:12px;">
                                <thead>
                                    <tr>
                                        <th style="width:34px; text-align:center;">Pilih</th>
                                        <th>Tag Aset</th>
                                        <th>Nama Perangkat</th>
                                        <th>Kelompok / Kategori</th>
                                        <th>PT &amp; Lokasi</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="pickerTableBody">
                                    <tr><td colspan="6" style="text-align:center; padding:24px;">Klik cari atau tunggu daftar perangkat dimuat...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Step 2: Preview Konfirmasi Batch Sebelum Eksekusi --}}
                    <div id="pickerStep2" style="display:none;">
                        <div class="alert alert-info" style="font-size:12.5px; margin-bottom:12px;" id="previewSummaryBanner"></div>
                        <div style="max-height:380px; overflow-y:auto; border:1px solid #cbd5e1; border-radius:6px;">
                            <table class="table table-condensed table-bordered" style="margin-bottom:0; font-size:11.5px;">
                                <thead>
                                    <tr>
                                        <th>Tag</th>
                                        <th>Perangkat</th>
                                        <th>Subject Tiket HESK</th>
                                        <th>Company (custom2)</th>
                                        <th>Branch (custom5)</th>
                                        <th>Subcat (custom7)</th>
                                        <th>Due Date</th>
                                    </tr>
                                </thead>
                                <tbody id="previewTableBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <span id="selectedBadgeCount" class="pull-left label label-primary" style="font-size:12px; padding:6px 10px;">0 perangkat dipilih</span>
                    <button type="button" class="btn btn-default" id="btnBackToStep1" style="display:none;">
                        <i class="fas fa-arrow-left"></i> Kembali Pilih Perangkat
                    </button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="btnPreviewBatch">
                        <i class="fas fa-eye"></i> Preview Tiket &amp; Jadwal
                    </button>
                    <button type="submit" class="btn btn-success" id="btnConfirmGenerate" style="display:none; font-weight:700;">
                        <i class="fas fa-check-circle"></i> Konfirmasi &amp; Generate Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL 2: Form Realisasi & Reply Cleaning --}}
<div class="modal fade" id="realisasiModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" style="max-width:840px;">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#059669,#10b981); color:#fff;">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:0.9;">&times;</button>
                <h4 class="modal-title" style="font-weight:800; color:#fff;">
                    <i class="fas fa-check-double"></i> Realisasi Cleaning Hardware &amp; Reply Tiket ITSM
                </h4>
            </div>
            <form method="POST" action="" id="realisasiForm" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div id="realisasiHero" style="padding:12px 15px; border-radius:8px; border:1px solid #cbd5e1; margin-bottom:14px;"></div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label style="font-size:12px; font-weight:700;">Tanggal Cleaning *</label>
                                <input type="date" name="tanggal_pelaksanaan" id="realTgl" class="form-control input-sm" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label style="font-size:12px; font-weight:700;">Pelaksana (Auto-Map Staff HESK) *</label>
                                <select name="staf_id" id="realStaf" class="form-control input-sm" required>
                                    @foreach ($itStaffList as $st)
                                        @php $stName = trim($st->first_name . ' ' . $st->last_name) ?: $st->username; @endphp
                                        <option value="{{ $st->id }}" {{ (int) auth()->id() === (int) $st->id ? 'selected' : '' }}>{{ $stName }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label style="font-size:12px; font-weight:700;">Mengetahui (Atasan IT) *</label>
                                <select name="atasan_id" id="realAtasan" class="form-control input-sm" required>
                                    @foreach ($itStaffList as $st)
                                        @php $stName = trim($st->first_name . ' ' . $st->last_name) ?: $st->username; @endphp
                                        <option value="{{ $st->id }}" {{ (int) $st->id === 2 ? 'selected' : '' }}>{{ $stName }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label style="font-size:12px; font-weight:700;">Kondisi Akhir *</label>
                                <select name="kondisi" id="realKondisi" class="form-control input-sm" required>
                                    <option value="Baik / Normal">Baik / Normal</option>
                                    <option value="Perlu Perhatian / Monitoring">Perlu Perhatian / Monitoring</option>
                                    <option value="Perlu Perbaikan / Penggantian Part">Perlu Perbaikan / Penggantian Part</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label style="font-size:12px; font-weight:700;">Foto Before (Opsional)</label>
                                <input type="file" name="foto_before" class="form-control input-sm" accept="image/*">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label style="font-size:12px; font-weight:700;">Foto After (Opsional)</label>
                                <input type="file" name="foto_after" class="form-control input-sm" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center; margin:6px 0 8px;">
                        <label style="font-size:12.5px; font-weight:800; margin:0;">Checklist Pengecekan Perangkat</label>
                        <button type="button" class="btn btn-default btn-xs" id="btnCheckAllChecklist">
                            <i class="fas fa-check-square"></i> Centang Semua OK &amp; Perbarui Draft Reply
                        </button>
                    </div>
                    <div class="ac-checklist-grid" id="realChecklistContainer"></div>

                    <div class="form-group">
                        <label style="font-size:12px; font-weight:700;">Catatan Temuan (Opsional)</label>
                        <input type="text" name="catatan" id="realCatatan" class="form-control input-sm" placeholder="Catatan tambahan hasil cleaning...">
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
                            <label style="font-size:12px; font-weight:700; margin:0;">
                                Teks Balasan Tiket HESK ITSM (Otomatis Terkirim &amp; Resolve Tiket)
                            </label>
                            <button type="button" class="btn btn-link btn-xs" id="btnRebuildReplyDraft" style="padding:0;">
                                <i class="fas fa-magic"></i> Generate Ulang Draft
                            </button>
                        </div>
                        <textarea name="reply_message" id="realReplyMessage" rows="7" class="form-control" style="font-size:12px; font-family:monospace;"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" style="font-weight:700;">
                        <i class="fas fa-paper-plane"></i> Simpan Maintenance &amp; Resolve Tiket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL 3: Reschedule Kuartal --}}
<div class="modal fade" id="rescheduleModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="font-weight:700;">Ubah Target Kuartal OKR</h4>
            </div>
            <form method="POST" action="" id="rescheduleForm">
                {{ csrf_field() }}
                <div class="modal-body">
                    <p id="rescheduleAssetName" style="font-weight:700; margin-bottom:12px;"></p>
                    <div class="form-group">
                        <label>Target Kuartal</label>
                        <select name="kuartal_target" id="rescheduleKuartal" class="form-control input-sm" required>
                            <option value="Q1">Q1 (Jan–Mar)</option>
                            <option value="Q2">Q2 (Apr–Jun)</option>
                            <option value="Q3">Q3 (Jul–Sep)</option>
                            <option value="Q4">Q4 (Okt–Des)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Rencana</label>
                        <input type="date" name="tanggal_rencana" id="rescheduleRencana" class="form-control input-sm">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL 4: Pengaturan OKR & Pemetaan Kategori --}}
<div class="modal fade" id="okrSettingsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="font-weight:700;"><i class="fas fa-sliders-h"></i> Pengaturan Target OKR &amp; Kategori</h4>
            </div>
            <form method="POST" action="{{ route('custom.annual_cleaning.settings') }}">
                {{ csrf_field() }}
                <div class="modal-body">
                    <div class="form-group">
                        <label>Target Capaian OKR per Kuartal (%)</label>
                        <input type="number" name="target_okr_pct" class="form-control input-sm" value="{{ $targetOkrPct }}" min="1" max="100" step="0.5" required>
                        <p class="help-block" style="font-size:11.5px;">Contoh: 100 atau 95. Kartu kuartal akan berstatus Lulus jika capaian &ge; target ini.</p>
                    </div>
                    <hr>
                    <label style="font-size:12.5px; font-weight:700;">Pemetaan Kategori Snipe-IT ke 4 Kelompok Cleaning</label>
                    @foreach ($groupLabels as $gKey => $gLabel)
                        <div class="form-group" style="margin-bottom:10px;">
                            <label style="font-size:12px;">{{ $gLabel }}</label>
                            <select name="category_map[{{ $gKey }}][]" class="form-control input-sm" multiple style="height:82px;">
                                @foreach ($assetCategories as $ac)
                                    <option value="{{ $ac->id }}" {{ in_array((int) $ac->id, $categoryMap[$gKey] ?? [], true) ? 'selected' : '' }}>
                                        {{ $ac->name }} (ID {{ $ac->id }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                    <hr>
                    <label style="font-size:12.5px; font-weight:700;">Default Penanda Tangan Laporan Cetak A4 (3 Kolom)</label>
                    <p class="help-block" style="font-size:11px; margin-top:2px;">Kosongkan Nama Kolom Kiri jika ingin otomatis mengambil pelaksana dominan; kosongkan Nama Kolom Kanan jika diisi tanda tangan basah.</p>
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" name="report_signers[left_role]" class="form-control input-sm" value="{{ $reportSigners['left_role'] }}" placeholder="Jabatan Kiri" style="margin-bottom:5px;">
                            <input type="text" name="report_signers[left_name]" class="form-control input-sm" value="{{ $reportSigners['left_name'] }}" placeholder="Otomatis Pelaksana">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="report_signers[mid_role]" class="form-control input-sm" value="{{ $reportSigners['mid_role'] }}" placeholder="Jabatan Tengah" style="margin-bottom:5px;">
                            <input type="text" name="report_signers[mid_name]" class="form-control input-sm" value="{{ $reportSigners['mid_name'] }}" placeholder="Nama Unit Head">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="report_signers[right_role]" class="form-control input-sm" value="{{ $reportSigners['right_role'] }}" placeholder="Jabatan Kanan" style="margin-bottom:5px;">
                            <input type="text" name="report_signers[right_name]" class="form-control input-sm" value="{{ $reportSigners['right_name'] }}" placeholder="Kosong (Titik-titik)">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Pengaturan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL 5: View Log Native Snipe-IT (st76_action_logs) --}}
<div class="modal fade" id="cleaningLogsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" style="width:94%; max-width:1020px;">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#1e293b,#334155); color:#fff;">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:0.9;">&times;</button>
                <h4 class="modal-title" style="font-weight:800; color:#fff;">
                    <i class="fas fa-history"></i> Riwayat Log Cleaning Hardware (Native Action Log Snipe-IT)
                </h4>
            </div>
            <div class="modal-body">
                <div class="row" style="margin-bottom:10px;">
                    <div class="col-md-3 col-sm-4">
                        <select id="logFilterTahun" class="form-control input-sm">
                            <option value="">Semua Tahun</option>
                            @foreach ($availableYears as $yr)
                                <option value="{{ $yr }}" {{ (int) $tahun === (int) $yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7 col-sm-6">
                        <input type="text" id="logFilterSearch" class="form-control input-sm" placeholder="Cari tag aset, nama perangkat, catatan, pelaku...">
                    </div>
                    <div class="col-md-2 col-sm-2">
                        <button type="button" id="btnRefreshLogs" class="btn btn-primary btn-sm btn-block">
                            <i class="fas fa-search"></i> Cari Log
                        </button>
                    </div>
                </div>
                <div style="max-height:420px; overflow-y:auto; border:1px solid #cbd5e1; border-radius:6px;">
                    <table class="table table-condensed table-hover" style="margin-bottom:0; font-size:12px;">
                        <thead>
                            <tr>
                                <th style="width:140px;">Waktu</th>
                                <th style="width:130px;">Pelaku</th>
                                <th style="width:120px;">Aksi</th>
                                <th>Perangkat &amp; Tag</th>
                                <th>Detail Aktivitas (Native action_logs)</th>
                            </tr>
                        </thead>
                        <tbody id="cleaningLogsBody">
                            <tr><td colspan="5" style="text-align:center; padding:24px;">Memuat riwayat log...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <span class="pull-left" style="font-size:11.5px; color:#64748b;">
                    Sumber tunggal: tabel native <code>action_logs</code> Snipe-IT (tanpa duplikasi tabel log).
                </span>
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFilterModeUI() {
    var mode = document.getElementById('filterModeSelect').value;
    var qBox = document.getElementById('quarterFilterBox');
    var rBoxes = document.querySelectorAll('.range-date-box');
    if (mode === 'range') {
        qBox.style.display = 'none';
        rBoxes.forEach(function(el){ el.style.display = 'block'; });
    } else {
        qBox.style.display = 'block';
        rBoxes.forEach(function(el){ el.style.display = 'none'; });
    }
}

document.addEventListener('DOMContentLoaded', function () {
    var checklistsByGroup = @json($checklistsByGroup);
    var groupLabels = @json($groupLabels);
    var pickerSelected = {};
    var currentRealItem = null;

    function updateSelectedBadge() {
        var count = Object.keys(pickerSelected).length;
        document.getElementById('selectedBadgeCount').textContent = count + ' perangkat dipilih';
    }

    function loadPickerAssets() {
        var params = new URLSearchParams({
            tahun: document.getElementById('genTahun').value || '{{ $tahun }}',
            device_group: document.getElementById('pickGroup').value,
            category_id: document.getElementById('pickCategory').value,
            company_id: document.getElementById('pickCompany').value,
            location_id: document.getElementById('pickLocation').value,
            search: document.getElementById('pickSearch').value
        });
        var tbody = document.getElementById('pickerTableBody');
        tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:20px;"><i class="fas fa-spinner fa-spin"></i> Memuat perangkat Snipe-IT...</td></tr>';

        fetch("{{ route('custom.annual_cleaning.picker_assets') }}?" + params.toString())
            .then(function(r){ return r.json(); })
            .then(function(res){
                document.getElementById('pickerCountInfo').textContent = 'Menampilkan ' + res.showing + ' dari ' + res.total_matching + ' perangkat aktif';
                if (!res.items || res.items.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:20px; color:#64748b;">Tidak ada perangkat aktif ditemukan.</td></tr>';
                    return;
                }
                var html = '';
                res.items.forEach(function(it){
                    var disabled = it.already_scheduled ? 'disabled' : '';
                    var checked = (!it.already_scheduled && pickerSelected[it.id]) ? 'checked' : '';
                    var badgeStatus = it.already_scheduled
                        ? '<span class="label label-default">Sudah Terjadwal (' + it.scheduled_quarter + ')</span>'
                        : '<span class="label label-info">' + it.status_name + '</span>';
                    html += '<tr style="' + (it.already_scheduled ? 'opacity:0.55;' : '') + '">' +
                        '<td style="text-align:center;"><input type="checkbox" class="pick-item-cb" data-id="' + it.id + '" ' + disabled + ' ' + checked + '></td>' +
                        '<td><span class="badge-tag">' + (it.asset_tag || '-') + '</span></td>' +
                        '<td><strong>' + (it.name || '-') + '</strong><br><small style="color:#64748b;">' + (it.model_name || '-') + (it.ip_address ? ' &bull; ' + it.ip_address : '') + '</small></td>' +
                        '<td><span class="badge-grp badge-grp-' + it.device_group + '">' + it.device_group_label + '</span><br><small>' + it.category_name + '</small></td>' +
                        '<td>' + it.location_name + '<br><small style="color:#64748b;">' + it.company_name + '</small></td>' +
                        '<td>' + badgeStatus + '</td>' +
                    '</tr>';
                });
                tbody.innerHTML = html;
                tbody.querySelectorAll('.pick-item-cb').forEach(function(cb){
                    cb.addEventListener('change', function(){
                        var id = this.getAttribute('data-id');
                        if (this.checked) pickerSelected[id] = true;
                        else delete pickerSelected[id];
                        updateSelectedBadge();
                    });
                });
            })
            .catch(function(){
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; color:#dc2626;">Gagal memuat daftar perangkat.</td></tr>';
            });
    }

    document.getElementById('btnOpenGenerateModal').addEventListener('click', function(){
        document.getElementById('pickerStep1').style.display = 'block';
        document.getElementById('pickerStep2').style.display = 'none';
        document.getElementById('btnBackToStep1').style.display = 'none';
        document.getElementById('btnPreviewBatch').style.display = 'inline-block';
        document.getElementById('btnConfirmGenerate').style.display = 'none';
        $('#generatePickerModal').modal('show');
        loadPickerAssets();
    });

    document.getElementById('btnLoadPickerAssets').addEventListener('click', loadPickerAssets);
    ['pickGroup', 'pickCategory', 'pickCompany', 'pickLocation', 'genTahun'].forEach(function(id){
        document.getElementById(id).addEventListener('change', function(){
            if (id === 'genTahun') { pickerSelected = {}; updateSelectedBadge(); }
            loadPickerAssets();
        });
    });
    document.getElementById('pickSearch').addEventListener('keypress', function(e){
        if (e.key === 'Enter') { e.preventDefault(); loadPickerAssets(); }
    });

    document.getElementById('pickCheckAll').addEventListener('change', function(){
        var isChecked = this.checked;
        document.querySelectorAll('#pickerTableBody .pick-item-cb:not(:disabled)').forEach(function(cb){
            cb.checked = isChecked;
            var id = cb.getAttribute('data-id');
            if (isChecked) pickerSelected[id] = true;
            else delete pickerSelected[id];
        });
        updateSelectedBadge();
    });

    document.getElementById('btnPreviewBatch').addEventListener('click', function(){
        var ids = Object.keys(pickerSelected).map(function(v){ return parseInt(v, 10); });
        if (ids.length === 0) {
            alert('Pilih minimal 1 perangkat dari daftar terlebih dahulu.');
            return;
        }
        var btn = this;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses Preview...';

        fetch("{{ route('custom.annual_cleaning.preview_generate') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                tahun: document.getElementById('genTahun').value,
                kuartal_target: document.getElementById('genKuartal').value,
                hesk_category_id: document.getElementById('genHeskCat').value,
                hesk_owner_id: document.getElementById('genHeskOwner').value,
                due_date: document.getElementById('genDueDate').value,
                create_ticket: document.getElementById('genCreateTicket').checked ? 1 : 0,
                asset_ids: ids
            })
        })
        .then(function(r){ return r.json(); })
        .then(function(res){
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-eye"></i> Preview Tiket &amp; Jadwal';
            if (!res.ok) {
                alert(res.message || 'Gagal memuat preview.');
                return;
            }
            var banner = 'Akan dijadwalkan <strong>' + res.will_create + ' perangkat</strong> untuk Tahun <strong>' + res.tahun + ' (' + res.kuartal_target + ')</strong>';
            if (res.create_ticket) banner += ' sekaligus membuat <strong>' + res.will_create + ' tiket HESK</strong> (Due Date: ' + res.due_date + ').';
            else banner += ' tanpa membuat tiket HESK otomatis.';
            if (res.skipped > 0) banner += ' (' + res.skipped + ' duplikat dilewati).';
            document.getElementById('previewSummaryBanner').innerHTML = banner;

            var ptb = document.getElementById('previewTableBody');
            var pHtml = '';
            res.rows.forEach(function(r){
                pHtml += '<tr>' +
                    '<td><span class="badge-tag">' + r.asset_tag + '</span></td>' +
                    '<td><strong>' + r.asset_name + '</strong><br><small>' + r.device_group + '</small></td>' +
                    '<td>' + (res.create_ticket ? r.subject : '<em style="color:#64748b;">Tidak buat tiket</em>') + '</td>' +
                    '<td>' + r.custom2 + '</td>' +
                    '<td>' + r.custom5 + '</td>' +
                    '<td>' + r.custom7 + '</td>' +
                    '<td>' + r.due_date + '</td>' +
                '</tr>';
            });
            ptb.innerHTML = pHtml;

            // Inject hidden asset_ids inputs
            var form = document.getElementById('generateBatchForm');
            form.querySelectorAll('input[name="asset_ids[]"]').forEach(function(el){ el.remove(); });
            ids.forEach(function(id){
                var inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = 'asset_ids[]';
                inp.value = id;
                form.appendChild(inp);
            });

            document.getElementById('pickerStep1').style.display = 'none';
            document.getElementById('pickerStep2').style.display = 'block';
            document.getElementById('btnBackToStep1').style.display = 'inline-block';
            document.getElementById('btnPreviewBatch').style.display = 'none';
            document.getElementById('btnConfirmGenerate').style.display = 'inline-block';
        })
        .catch(function(){
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-eye"></i> Preview Tiket &amp; Jadwal';
            alert('Terjadi kesalahan koneksi saat memuat preview.');
        });
    });

    document.getElementById('btnBackToStep1').addEventListener('click', function(){
        document.getElementById('pickerStep2').style.display = 'none';
        document.getElementById('pickerStep1').style.display = 'block';
        this.style.display = 'none';
        document.getElementById('btnPreviewBatch').style.display = 'inline-block';
        document.getElementById('btnConfirmGenerate').style.display = 'none';
    });

    function buildReplyDraftText() {
        if (!currentRealItem) return '';
        var tgl = document.getElementById('realTgl').value || '{{ date("Y-m-d") }}';
        var stafSel = document.getElementById('realStaf');
        var stafNama = stafSel.options[stafSel.selectedIndex] ? stafSel.options[stafSel.selectedIndex].text : 'Staf IT';
        var kondisi = document.getElementById('realKondisi').value;
        var catatan = document.getElementById('realCatatan').value.trim() || '-';
        var gLabel = groupLabels[currentRealItem.device_group] || currentRealItem.device_group;

        var lines = [];
        document.querySelectorAll('#realChecklistContainer .ac-chk-input').forEach(function(cb){
            var lbl = cb.getAttribute('data-label');
            lines.push('- ' + lbl + ': ' + (cb.checked ? 'OK' : 'Tidak / Perlu Perhatian'));
        });

        return "Cleaning Hardware Tahunan " + currentRealItem.tahun + " (" + currentRealItem.kuartal_target + ") telah selesai dilaksanakan.\n\n"
            + "Perangkat: " + (currentRealItem.asset_name || currentRealItem.model_name) + " [" + currentRealItem.asset_tag + "]\n"
            + "Kategori: " + gLabel + "\n"
            + "Lokasi: " + (currentRealItem.location_name || '-') + "\n"
            + "Tanggal Pelaksanaan: " + tgl + "\n"
            + "Kondisi Akhir: " + kondisi + "\n\n"
            + "Hasil Pengecekan:\n" + lines.join("\n") + "\n\n"
            + "Catatan: " + catatan + "\n"
            + "Pelaksana: " + stafNama + "\n\n"
            + "Ticket Close\nBest Regards,\n" + stafNama;
    }

    document.querySelectorAll('.btn-open-realisasi').forEach(function(btn){
        btn.addEventListener('click', function(){
            var item = JSON.parse(this.getAttribute('data-item'));
            currentRealItem = item;

            document.getElementById('realisasiForm').action = "{{ url('cleaning-tahunan/realisasi') }}/" + item.id;
            document.getElementById('realTgl').value = item.tanggal_pelaksanaan || '{{ date("Y-m-d") }}';
            if (item.staf_id) document.getElementById('realStaf').value = item.staf_id;
            if (item.atasan_id) document.getElementById('realAtasan').value = item.atasan_id;
            if (item.kondisi && item.kondisi !== 'Belum Pengecekan') document.getElementById('realKondisi').value = item.kondisi;
            document.getElementById('realCatatan').value = item.catatan || '';

            var ticketBadge = item.hesk_trackid
                ? '<span class="badge-ticket open"><i class="fas fa-ticket-alt"></i> Tiket HESK: ' + item.hesk_trackid + '</span>'
                : '<span class="label label-default">Tanpa Tiket HESK</span>';
            document.getElementById('realisasiHero').innerHTML =
                '<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">' +
                    '<div><strong style="font-size:15px;">' + (item.asset_name || item.model_name) + '</strong> <span class="badge-tag">' + item.asset_tag + '</span>' +
                    '<div style="font-size:12px; color:#64748b; margin-top:3px;">Tahun ' + item.tahun + ' (' + item.kuartal_target + ') &bull; ' + (item.location_name || '-') + '</div></div>' +
                    '<div>' + ticketBadge + '</div>' +
                '</div>';

            var tpl = checklistsByGroup[item.device_group] || checklistsByGroup['komputer'];
            var savedChk = {};
            try { savedChk = item.checklist_json ? JSON.parse(item.checklist_json) : {}; } catch(e) {}
            var chkHtml = '';
            Object.keys(tpl).forEach(function(k){
                var isChecked = item.status === 'completed' ? (parseInt(savedChk[k] || 0, 10) === 1) : true;
                chkHtml += '<label class="ac-check-tile">' +
                    '<input type="checkbox" name="checklist[]" value="' + k + '" class="ac-chk-input" data-label="' + tpl[k] + '" ' + (isChecked ? 'checked' : '') + '>' +
                    '<span>' + tpl[k] + '</span>' +
                '</label>';
            });
            document.getElementById('realChecklistContainer').innerHTML = chkHtml;

            document.getElementById('realReplyMessage').value = item.reply_message || buildReplyDraftText();
            $('#realisasiModal').modal('show');
        });
    });

    document.getElementById('btnCheckAllChecklist').addEventListener('click', function(){
        document.querySelectorAll('#realChecklistContainer .ac-chk-input').forEach(function(cb){ cb.checked = true; });
        document.getElementById('realReplyMessage').value = buildReplyDraftText();
    });
    document.getElementById('btnRebuildReplyDraft').addEventListener('click', function(){
        document.getElementById('realReplyMessage').value = buildReplyDraftText();
    });

    document.querySelectorAll('.btn-reschedule').forEach(function(btn){
        btn.addEventListener('click', function(){
            var id = this.getAttribute('data-id');
            document.getElementById('rescheduleForm').action = "{{ url('cleaning-tahunan/reschedule') }}/" + id;
            document.getElementById('rescheduleAssetName').textContent = this.getAttribute('data-asset');
            document.getElementById('rescheduleKuartal').value = this.getAttribute('data-kuartal');
            document.getElementById('rescheduleRencana').value = this.getAttribute('data-rencana') || '';
            $('#rescheduleModal').modal('show');
        });
    });

    function loadCleaningLogs() {
        var tbody = document.getElementById('cleaningLogsBody');
        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:22px;"><i class="fas fa-spinner fa-spin"></i> Memuat action_logs Snipe-IT...</td></tr>';
        var params = new URLSearchParams({
            tahun: document.getElementById('logFilterTahun').value,
            search: document.getElementById('logFilterSearch').value
        });
        fetch("{{ route('custom.annual_cleaning.logs') }}?" + params.toString())
            .then(function(r){ return r.json(); })
            .then(function(res){
                if (!res.items || res.items.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:24px; color:#64748b;">Belum ada riwayat aktivitas cleaning di action_logs Snipe-IT untuk filter ini.</td></tr>';
                    return;
                }
                var html = '';
                res.items.forEach(function(it){
                    var assetUrl = it.asset_id ? ("{{ url('hardware') }}/" + it.asset_id) : '#';
                    html += '<tr>' +
                        '<td style="white-space:nowrap;">' + (it.waktu || '-') + '</td>' +
                        '<td><strong>' + (it.actor || 'System') + '</strong></td>' +
                        '<td><span class="label label-info">' + (it.action_type || '-') + '</span></td>' +
                        '<td><span class="badge-tag">' + (it.asset_tag || '-') + '</span> ' +
                            '<a href="' + assetUrl + '" target="_blank"><strong>' + (it.asset_name || '-') + '</strong></a></td>' +
                        '<td>' + (it.detail || '-') + '</td>' +
                    '</tr>';
                });
                tbody.innerHTML = html;
            })
            .catch(function(){
                tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; color:#dc2626;">Gagal memuat riwayat log.</td></tr>';
            });
    }

    document.getElementById('btnToggleAdvFilter').addEventListener('click', function(){
        var adv = document.getElementById('advancedFilterRow');
        adv.style.display = (adv.style.display === 'none' || adv.style.display === '') ? 'block' : 'none';
    });

    document.getElementById('btnOpenLogsModal').addEventListener('click', function(e){
        e.preventDefault();
        $('#cleaningLogsModal').modal('show');
        loadCleaningLogs();
    });
    document.getElementById('btnRefreshLogs').addEventListener('click', loadCleaningLogs);
    document.getElementById('logFilterTahun').addEventListener('change', loadCleaningLogs);
    document.getElementById('logFilterSearch').addEventListener('keypress', function(e){
        if (e.key === 'Enter') { e.preventDefault(); loadCleaningLogs(); }
    });
});
</script>
@stop
