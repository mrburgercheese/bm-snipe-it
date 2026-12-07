@extends('layouts/default')

@section('title')
Evaluasi Penyedia Eksternal Jasa (ISP) - F-MSP-98/0
@parent
@stop

@section('content')
<style>
    .isp-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        border: 1px solid #e2e8f0;
        margin-bottom: 20px;
        overflow: hidden;
    }
    .isp-kpi-box {
        background: #fff;
        border-radius: 10px;
        padding: 16px 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        display: flex;
        align-items: center;
        margin-bottom: 16px;
    }
    .isp-kpi-icon {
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
    .isp-kpi-label { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b; letter-spacing: 0.4px; }
    .isp-kpi-value { font-size: 24px; font-weight: 800; color: #0f172a; line-height: 1.2; }
    .isp-nav-tabs {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 14px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    .isp-tab-item {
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
    .isp-tab-item.active {
        background: #0f172a;
        color: #fff;
        border-color: #0f172a;
    }
    .table-isp { width: 100%; margin-bottom: 0; }
    .table-isp th {
        background: #f1f5f9;
        color: #334155;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 11px 12px !important;
        border-bottom: 2px solid #cbd5e1 !important;
        white-space: nowrap;
    }
    .table-isp td {
        padding: 11px 12px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12.5px;
    }
    /* Dark Mode Support (Snipe-IT html[data-theme="dark"]) */
    html[data-theme="dark"] .isp-card,
    html[data-theme="dark"] .isp-kpi-box {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }
    html[data-theme="dark"] .isp-kpi-label { color: #94a3b8 !important; }
    html[data-theme="dark"] .isp-kpi-value { color: #f8fafc !important; }
    html[data-theme="dark"] .isp-nav-tabs {
        background: #0f172a !important;
        border-bottom-color: #334155 !important;
    }
    html[data-theme="dark"] .isp-tab-item {
        background: #1e293b !important;
        color: #cbd5e1 !important;
        border-color: #334155 !important;
    }
    html[data-theme="dark"] .isp-tab-item.active {
        background: #2563eb !important;
        color: #ffffff !important;
        border-color: #3b82f6 !important;
    }
    html[data-theme="dark"] .table-isp { background: #1e293b !important; }
    html[data-theme="dark"] .table-isp th {
        background: #0f172a !important;
        color: #cbd5e1 !important;
        border-bottom-color: #334155 !important;
    }
    html[data-theme="dark"] .table-isp td {
        border-bottom-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    html[data-theme="dark"] .table-isp tbody tr:hover { background: #263349 !important; }
    html[data-theme="dark"] .isp-card .form-control,
    html[data-theme="dark"] .isp-card select,
    html[data-theme="dark"] .isp-card input,
    html[data-theme="dark"] #ispEvalModal .form-control {
        background-color: #0f172a !important;
        color: #f1f5f9 !important;
        border-color: #475569 !important;
    }
    html[data-theme="dark"] .isp-card .btn-default,
    html[data-theme="dark"] #ispEvalModal .btn-default {
        background-color: #1e293b !important;
        color: #e2e8f0 !important;
        border-color: #475569 !important;
    }
    html[data-theme="dark"] .isp-card [style*="background: #f8fafc"],
    html[data-theme="dark"] .isp-card [style*="background: #fff"],
    html[data-theme="dark"] #ispEvalModal .modal-body,
    html[data-theme="dark"] #ispEvalModal .modal-footer,
    html[data-theme="dark"] #ispEvalModal [style*="background: #f8fafc"],
    html[data-theme="dark"] #ispEvalModal [style*="background: #f1f5f9"] {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    html[data-theme="dark"] .isp-card [style*="color: #0f172a"],
    html[data-theme="dark"] .isp-card [style*="color: #334155"],
    html[data-theme="dark"] h3[style*="color: #0f172a"],
    html[data-theme="dark"] #ispEvalModal [style*="color: #0f172a"] {
        color: #f8fafc !important;
    }
    html[data-theme="dark"] .isp-card [style*="color: #64748b"],
    html[data-theme="dark"] .isp-card [style*="color: #475569"],
    html[data-theme="dark"] p[style*="color: #64748b"],
    html[data-theme="dark"] #ispEvalModal [style*="color: #64748b"],
    html[data-theme="dark"] #ispEvalModal [style*="color: #475569"] {
        color: #94a3b8 !important;
    }
    html[data-theme="dark"] .isp-card [style*="color: #1d4ed8"] {
        color: #93c5fd !important;
    }
</style>

{{-- Header Banner --}}
<div class="row" style="margin-bottom: 14px;">
    <div class="col-md-8">
        <h3 style="margin-top: 0; font-weight: 800; color: #0f172a;">
            <i class="fa fa-globe text-blue" style="margin-right: 6px;"></i>
            Evaluasi Penyedia Eksternal Jasa (ISP) &mdash; <span style="font-size: 16px; color: #475569;">F-MSP-98/0</span>
        </h3>
        <p style="color: #64748b; font-size: 13px; margin-bottom: 0;">
            Daftar evaluasi otomatis per periode semester dari kontrak <strong>Licenses &rarr; INTERNET</strong>. ISP yang belum dievaluasi tetap tampil di tab <strong>Menunggu Evaluasi</strong>, lalu otomatis berpindah ke <strong>Sudah Dievaluasi</strong> setelah direspon dan siap cetak.
        </p>
    </div>
    <div class="col-md-4 text-right" style="padding-top: 6px;">
        <a href="{{ url('licenses?category_id=51') }}" target="_blank" class="btn btn-default btn-sm" style="font-weight: 600;">
            <i class="fa fa-key text-blue"></i> Kelola Kontrak ISP (Licenses)
        </a>
        @if ($completedCount > 0)
            <a href="{{ route('isp.evaluation.print_all', ['period' => $periodCode]) }}" target="_blank" class="btn btn-primary btn-sm" style="font-weight: 600;">
                <i class="fa fa-print"></i> Print Semua ({{ $completedCount }})
            </a>
        @endif
    </div>
</div>

{{-- KPI Cards --}}
<div class="row">
    <div class="col-md-3 col-sm-6">
        <div class="isp-kpi-box">
            <div class="isp-kpi-icon" style="background: #e0f2fe; color: #0284c7;"><i class="fa fa-sitemap"></i></div>
            <div>
                <div class="isp-kpi-label">KONTRAK ISP AKTIF</div>
                <div class="isp-kpi-value">{{ number_format($totalIspCount) }} <small style="font-size: 13px; color: #94a3b8;">site/link</small></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="isp-kpi-box">
            <div class="isp-kpi-icon" style="background: #fef3c7; color: #d97706;"><i class="fa fa-hourglass-half"></i></div>
            <div>
                <div class="isp-kpi-label">MENUNGGU EVALUASI ({{ $periodLabel }})</div>
                <div class="isp-kpi-value">{{ number_format($pendingCount) }} <small style="font-size: 13px; color: #94a3b8;">belum dinilai</small></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="isp-kpi-box">
            <div class="isp-kpi-icon" style="background: #dcfce7; color: #16a34a;"><i class="fa fa-check-circle"></i></div>
            <div>
                <div class="isp-kpi-label">SUDAH DIEVALUASI</div>
                <div class="isp-kpi-value">{{ number_format($completedCount) }} <small style="font-size: 13px; color: #94a3b8;">selesai</small></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="isp-kpi-box">
            <div class="isp-kpi-icon" style="background: #fee2e2; color: #dc2626;"><i class="fa fa-exclamation-triangle"></i></div>
            <div>
                <div class="isp-kpi-label">RATA-RATA &lt; 3.0</div>
                <div class="isp-kpi-value">{{ number_format($belowMinCount) }} <small style="font-size: 13px; color: #94a3b8;">perlu review</small></div>
            </div>
        </div>
    </div>
</div>

{{-- Main Card --}}
<div class="isp-card">
    {{-- Tabs & Period Selector --}}
    <div class="isp-nav-tabs">
        <div style="display: flex; flex-wrap: wrap; gap: 6px;">
            <a href="{{ route('isp.evaluation.index', ['period' => $periodCode, 'tab' => 'pending', 'search' => $search]) }}" class="isp-tab-item {{ $tab === 'pending' ? 'active' : '' }}">
                <i class="fa fa-hourglass-half"></i> Menunggu Evaluasi (Review)
                <span class="badge" style="background: {{ $tab === 'pending' ? '#f59e0b' : '#cbd5e1' }}; color: {{ $tab === 'pending' ? '#fff' : '#334155' }};">{{ $pendingCount }}</span>
            </a>
            <a href="{{ route('isp.evaluation.index', ['period' => $periodCode, 'tab' => 'completed', 'search' => $search]) }}" class="isp-tab-item {{ $tab === 'completed' ? 'active' : '' }}">
                <i class="fa fa-check-circle"></i> Sudah Dievaluasi (Siap Print)
                <span class="badge" style="background: {{ $tab === 'completed' ? '#10b981' : '#cbd5e1' }}; color: {{ $tab === 'completed' ? '#fff' : '#334155' }};">{{ $completedCount }}</span>
            </a>
        </div>

        <form method="GET" action="{{ route('isp.evaluation.index') }}" style="display: flex; align-items: center; flex-wrap: wrap; gap: 6px; margin: 0;">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <label style="margin: 0; font-size: 12px; color: #475569;">Periode:</label>
            <select name="period" class="form-control input-sm" style="width: 170px; height: 32px; font-weight: 700;" onchange="this.form.submit()">
                <option value="all" {{ $periodCode === 'all' ? 'selected' : '' }}>-- All Periode --</option>
                @foreach ($periodOptions as $pCode => $pLabel)
                    <option value="{{ $pCode }}" {{ $periodCode === $pCode ? 'selected' : '' }}>{{ $pLabel }}</option>
                @endforeach
            </select>
            <div class="input-group input-group-sm" style="width: 220px;">
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari ISP / site / periode...">
                <span class="input-group-btn">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i></button>
                </span>
            </div>
        </form>
    </div>

    {{-- Panel Tanda Tangan Digital & Share Link --}}
    @if (!empty($periodSignature))
        @php
            $baseSignUrl = route('isp.evaluation.public_sign', $periodSignature->sign_token);
            $signRoles = [
                'unit_head' => ['label' => 'Unit Head IT', 'name' => $periodSignature->unit_head_name, 'sig' => $periodSignature->unit_head_sig, 'at' => $periodSignature->unit_head_signed_at, 'ip' => $periodSignature->unit_head_ip ?? null],
                'dept_head' => ['label' => 'Dept. Head IT', 'name' => $periodSignature->dept_head_name, 'sig' => $periodSignature->dept_head_sig, 'at' => $periodSignature->dept_head_signed_at, 'ip' => $periodSignature->dept_head_ip ?? null],
                'gm' => ['label' => 'GM PT BM', 'name' => $periodSignature->gm_name, 'sig' => $periodSignature->gm_sig, 'at' => $periodSignature->gm_signed_at, 'ip' => $periodSignature->gm_ip ?? null],
            ];
        @endphp
        <div style="padding: 12px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 8px;">
                <div style="font-size: 12.5px; font-weight: 700; color: #0f172a;">
                    <i class="fa fa-pencil-square-o text-blue"></i>
                    Tanda Tangan Digital Periode {{ $periodLabel }} (Tanpa Login &mdash; Share Link ke WhatsApp)
                </div>
                <div style="display: flex; gap: 6px; align-items: center;">
                    <button type="button" class="btn btn-default btn-xs" onclick="copySignUrl('{{ $baseSignUrl }}', this)" style="font-weight: 600;">
                        <i class="fa fa-copy"></i> Copy Link Umum
                    </button>
                    <a href="{{ $baseSignUrl }}" target="_blank" class="btn btn-info btn-xs" style="font-weight: 600;">
                        <i class="fa fa-external-link"></i> Buka Halaman TTD
                    </a>
                    <form method="POST" action="{{ route('isp.evaluation.reset_token') }}" style="display: inline; margin: 0;" onsubmit="return confirm('Reset token link? Link lama yang sudah dibagikan tidak akan bisa dibuka lagi.')">
                        @csrf
                        <input type="hidden" name="period_code" value="{{ $periodCode }}">
                        <button type="submit" class="btn btn-default btn-xs" title="Buat ulang link rahasia">
                            <i class="fa fa-refresh"></i> Reset Link
                        </button>
                    </form>
                </div>
            </div>
            <div class="row" style="margin-bottom: 0;">
                @foreach ($signRoles as $rKey => $rData)
                    @php $roleUrl = $baseSignUrl . '?role=' . $rKey; @endphp
                    <div class="col-md-4 col-sm-12" style="margin-bottom: 6px;">
                        <div style="background: #fff; border: 1px solid {{ !empty($rData['sig']) ? '#86efac' : '#cbd5e1' }}; border-radius: 6px; padding: 8px 10px; display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                            <div style="min-width: 0;">
                                <div style="font-size: 11.5px; font-weight: 700; color: #334155;">
                                    {{ $rData['label'] }}
                                    @if (!empty($rData['sig']))
                                        <span class="label label-success" style="font-size: 10px; margin-left: 4px;">Sudah TTD</span>
                                    @else
                                        <span class="label label-default" style="font-size: 10px; margin-left: 4px;">Belum TTD</span>
                                    @endif
                                </div>
                                <div style="font-size: 11px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ !empty($rData['name']) ? $rData['name'] . ' (' . $rData['at'] . (!empty($rData['ip']) ? ' • ' . $rData['ip'] : '') . ')' : 'Siap share link untuk ditandatangani' }}
                                </div>
                            </div>
                            <div style="white-space: nowrap;">
                                <button type="button" class="btn btn-primary btn-xs" onclick="copySignUrl('{{ $roleUrl }}', this)" title="Copy link khusus {{ $rData['label'] }}">
                                    <i class="fa fa-link"></i> Copy Link
                                </button>
                                @if (!empty($rData['sig']))
                                    <form method="POST" action="{{ route('isp.evaluation.clear_signature') }}" style="display: inline; margin: 0;" onsubmit="return confirm('Hapus tanda tangan {{ $rData['label'] }}?')">
                                        @csrf
                                        <input type="hidden" name="period_code" value="{{ $periodCode }}">
                                        <input type="hidden" name="role" value="{{ $rKey }}">
                                        <button type="submit" class="btn btn-danger btn-xs" title="Hapus TTD"><i class="fa fa-times"></i></button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if ($tab === 'pending')
        <div class="table-responsive">
            <table class="table table-isp">
                <thead>
                    <tr>
                        <th style="width: 45px; text-align: center;">No.</th>
                        <th style="min-width: 220px;">Nama Link / Site ISP (License)</th>
                        <th style="width: 130px;">Periode</th>
                        <th style="min-width: 185px;">Supplier (PE)</th>
                        <th style="width: 135px;">Jatuh Tempo Kontrak</th>
                        <th style="min-width: 170px;">Catatan Kontrak</th>
                        <th style="width: 140px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendingLicenses as $lic)
                        <tr>
                            <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $loop->iteration }}</td>
                            <td>
                                <a href="{{ url('licenses/' . $lic->id) }}" target="_blank" style="font-weight: 700; color: #0f172a;">
                                    {{ $lic->name }}
                                </a>
                            </td>
                            <td>
                                <span class="label label-primary" style="font-size: 11px;">{{ $lic->target_period_label }}</span>
                            </td>
                            <td>
                                <span class="label label-info" style="font-size: 11px;">{{ $lic->supplier_name ?: 'Belum diset' }}</span>
                            </td>
                            <td>
                                @if (!empty($lic->expiration_date))
                                    <span style="font-weight: 600; color: #334155;">{{ $lic->expiration_date }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td style="color: #64748b; font-size: 12px;">{{ \Illuminate\Support\Str::limit($lic->notes ?: '-', 70) }}</td>
                            <td style="text-align: center;">
                                <button type="button"
                                    class="btn btn-warning btn-xs btn-open-eval"
                                    style="font-weight: 700; padding: 4px 10px;"
                                    data-license-id="{{ $lic->id }}"
                                    data-period-code="{{ $lic->target_period_code }}"
                                    data-period-label="{{ $lic->target_period_label }}"
                                    data-provider-name="{{ $lic->name }}"
                                    data-supplier-name="{{ $lic->supplier_name ?: '-' }}"
                                    data-mode="create">
                                    <i class="fa fa-edit"></i> Isi Evaluasi
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px 20px !important; color: #16a34a;">
                                <i class="fa fa-check-circle fa-3x" style="margin-bottom: 10px;"></i>
                                <div style="font-weight: 700; font-size: 14px;">Semua kontrak ISP untuk periode {{ $periodLabel }} sudah dievaluasi!</div>
                                <div style="color: #64748b; font-size: 12.5px; margin-top: 4px;">
                                    Buka tab <strong>Sudah Dievaluasi</strong> untuk melihat hasil atau mencetak Form F-MSP-98/0.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-isp">
                <thead>
                    <tr>
                        <th style="width: 45px; text-align: center;">No.</th>
                        <th style="min-width: 210px;">Nama Link / Site ISP</th>
                        <th style="width: 125px;">Periode</th>
                        <th style="width: 105px;">Tgl Evaluasi</th>
                        <th style="width: 85px; text-align: center;">Uptime %</th>
                        <th style="width: 85px; text-align: center;">Total</th>
                        <th style="width: 85px; text-align: center;">Rata-rata</th>
                        <th style="min-width: 230px;">Kesimpulan</th>
                        <th style="width: 175px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($completedEvaluations as $ev)
                        @php $isLow = (float) $ev->avg_score < 3.0; @endphp
                        <tr>
                            <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $loop->iteration }}</td>
                            <td>
                                <div style="font-weight: 700; color: #0f172a;">{{ $ev->provider_name }}</div>
                                <div style="font-size: 11px; color: #64748b;">
                                    {{ $ev->supplier_name ?: '-' }} &bull; Oleh: {{ trim($ev->evaluated_by_name) ?: 'System' }}
                                </div>
                                <div style="font-size: 11px; color: #1d4ed8; font-weight: 600; margin-top: 2px;">
                                    Periode: {{ $ev->period_label }}
                                </div>
                            </td>
                            <td>
                                <span class="label label-primary" style="font-size: 11px;">{{ $ev->period_label }}</span>
                            </td>
                            <td style="font-weight: 600;">{{ $ev->eval_date }}</td>
                            <td style="text-align: center;">
                                {{ !is_null($ev->uptime_pct) ? number_format((float) $ev->uptime_pct, 2) . '%' : '-' }}
                            </td>
                            <td style="text-align: center;">
                                <span class="badge" style="background: #1e293b;">{{ $ev->total_score }} / 25</span>
                            </td>
                            <td style="text-align: center;">
                                <span class="badge" style="background: {{ $isLow ? '#dc2626' : '#16a34a' }}; font-size: 12px; padding: 4px 9px;">
                                    {{ number_format((float) $ev->avg_score, 2) }}
                                </span>
                            </td>
                            <td style="font-size: 12px; color: #334155;">{{ $ev->conclusion }}</td>
                            <td style="text-align: center; white-space: nowrap;">
                                <a href="{{ route('isp.evaluation.print', $ev->id) }}" target="_blank" class="btn btn-primary btn-xs" style="font-weight: 600;" title="Print Form F-MSP-98/0">
                                    <i class="fa fa-print"></i> Print
                                </a>
                                <button type="button"
                                    class="btn btn-warning btn-xs btn-open-eval"
                                    title="Edit Evaluasi"
                                    data-mode="edit"
                                    data-license-id="{{ $ev->license_id }}"
                                    data-period-code="{{ $ev->period_code }}"
                                    data-period-label="{{ $ev->period_label }}"
                                    data-provider-name="{{ $ev->provider_name }}"
                                    data-supplier-name="{{ $ev->supplier_name ?: '-' }}"
                                    data-eval-date="{{ $ev->eval_date }}"
                                    data-uptime-pct="{{ $ev->uptime_pct }}"
                                    data-s1="{{ $ev->score_uptime }}"
                                    data-s2="{{ $ev->score_bandwidth }}"
                                    data-s3="{{ $ev->score_troubleshooting }}"
                                    data-s4="{{ $ev->score_response }}"
                                    data-s5="{{ $ev->score_price }}"
                                    data-conclusion="{{ $ev->conclusion }}"
                                    data-unit-head="{{ $ev->unit_head_name }}"
                                    data-dept-head="{{ $ev->dept_head_name }}"
                                    data-gm="{{ $ev->gm_name }}">
                                    <i class="fa fa-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('isp.evaluation.delete', $ev->id) }}" style="display: inline;" onsubmit="return confirm('Hapus evaluasi {{ $ev->provider_name }} ({{ $ev->period_label }})? Data akan kembali ke tab Menunggu Evaluasi.')">
                                    @csrf
                                    <input type="hidden" name="return_period" value="{{ $periodCode }}">
                                    <button type="submit" class="btn btn-danger btn-xs" title="Hapus & Kembalikan ke Review">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 40px 20px !important; color: #94a3b8;">
                                <i class="fa fa-inbox fa-3x" style="margin-bottom: 10px;"></i>
                                <div>Belum ada ISP yang dievaluasi pada periode {{ $periodLabel }}.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Modal Form Evaluasi ISP (F-MSP-98/0) --}}
<div class="modal fade" id="ispEvalModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <form method="POST" action="{{ route('isp.evaluation.store') }}" class="modal-content">
            @csrf
            <input type="hidden" name="license_id" id="evLicenseId">
            <input type="hidden" name="period_code" id="evPeriodCode" value="{{ $periodCode === 'all' ? \App\Http\Controllers\IspEvaluationController::currentSemesterCode() : $periodCode }}">
            <input type="hidden" name="return_period" value="{{ $periodCode }}">

            <div class="modal-header" style="background: #0f172a; color: #fff;">
                <button type="button" class="close" data-dismiss="modal" style="color: #fff; opacity: 0.8;"><span>&times;</span></button>
                <h4 class="modal-title" style="font-weight: 700;">
                    <i class="fa fa-file-text-o"></i> Form Evaluasi Penyedia Eksternal Jasa (INTERNET) &mdash; F-MSP-98/0
                </h4>
            </div>

            <div class="modal-body">
                <div class="row" style="margin-bottom: 12px; background: #f8fafc; padding: 10px; border-radius: 6px; border: 1px solid #e2e8f0;">
                    <div class="col-md-5">
                        <div style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 700;">Nama Penyedia / Link Site</div>
                        <div id="evProviderDisplay" style="font-size: 14px; font-weight: 800; color: #0f172a;">-</div>
                        <div id="evSupplierDisplay" style="font-size: 11.5px; color: #475569;">-</div>
                    </div>
                    <div class="col-md-2">
                        <div style="font-size: 11px; color: #64748b; text-transform: uppercase; font-weight: 700;">Periode</div>
                        <div id="evPeriodDisplay" style="font-size: 13px; font-weight: 700; color: #1d4ed8;">{{ $periodLabel }}</div>
                    </div>
                    <div class="col-md-3">
                        <label style="font-size: 11px; color: #64748b; text-transform: uppercase;">Tanggal Evaluasi</label>
                        <input type="date" name="eval_date" id="evEvalDate" class="form-control input-sm" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label style="font-size: 11px; color: #64748b; text-transform: uppercase;">Uptime % (Opsional)</label>
                        <input type="number" step="0.01" min="0" max="100" name="uptime_pct" id="evUptimePct" class="form-control input-sm" placeholder="99.80">
                    </div>
                </div>

                <table class="table table-bordered table-condensed" style="margin-bottom: 10px;">
                    <thead>
                        <tr style="background: #f1f5f9;">
                            <th style="width: 35px; text-align: center;">No</th>
                            <th>Parameter Penilaian</th>
                            <th>Kriteria Penilaian</th>
                            <th style="width: 155px;">Nilai (1 - 5)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $params = [
                                ['name' => 'score_uptime', 'id' => 'evS1', 'title' => 'Up Time Minimal 95 %', 'desc' => 'Laporan Uptime dari tools monitoring >95%'],
                                ['name' => 'score_bandwidth', 'id' => 'evS2', 'title' => 'Band Width', 'desc' => 'Sesuai dengan kontrak'],
                                ['name' => 'score_troubleshooting', 'id' => 'evS3', 'title' => 'Trouble Shooting', 'desc' => 'Mampu menyelesaikan keluhan dengan tepat'],
                                ['name' => 'score_response', 'id' => 'evS4', 'title' => 'Response', 'desc' => 'Mampu memberikan tanggapan dengan cepat'],
                                ['name' => 'score_price', 'id' => 'evS5', 'title' => 'Harga', 'desc' => 'Bersaing'],
                            ];
                        @endphp
                        @foreach ($params as $idx => $p)
                            <tr>
                                <td style="text-align: center; font-weight: 700;">{{ $idx + 1 }}</td>
                                <td style="font-weight: 600;">{{ $p['title'] }}</td>
                                <td style="color: #475569;">{{ $p['desc'] }}</td>
                                <td>
                                    <select name="{{ $p['name'] }}" id="{{ $p['id'] }}" class="form-control input-sm ev-score-select" required>
                                        <option value="5">5 - Sangat Baik</option>
                                        <option value="4" selected>4 - Baik</option>
                                        <option value="3">3 - Cukup</option>
                                        <option value="2">2 - Kurang</option>
                                        <option value="1">1 - Sangat Kurang</option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                        <tr style="background: #f8fafc; font-weight: 800;">
                            <td colspan="3" class="text-right">TOTAL PENILAIAN (Maks 25) / RATA-RATA (Min 3.0)</td>
                            <td>
                                <span id="evTotalBadge" class="badge" style="background: #1e293b;">20</span>
                                /
                                <span id="evAvgBadge" class="badge" style="background: #16a34a;">4.00</span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div id="evMinWarning" class="alert alert-danger" style="display: none; padding: 8px 12px; margin-bottom: 10px;">
                    <i class="fa fa-exclamation-triangle"></i> <strong>Perhatian:</strong> Nilai rata-rata di bawah standar minimum (<strong>&lt; 3.0</strong>). Wajib cantumkan catatan tindak lanjut / monitoring evaluasi pada kesimpulan.
                </div>

                <div class="form-group">
                    <label style="font-weight: 700;">Kesimpulan dari hasil penilaian <span class="text-danger">*</span></label>
                    <textarea name="conclusion" id="evConclusion" rows="3" class="form-control" required placeholder="Contoh: Performa PE masih bagus dan akan dilanjut sebagai provider internet..."></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <label style="font-size: 11.5px; color: #64748b;">Dibuat Oleh (Unit Head IT - Opsional)</label>
                        <input type="text" name="unit_head_name" id="evUnitHead" class="form-control input-sm" placeholder="Kosong = garis tanda tangan">
                    </div>
                    <div class="col-md-4">
                        <label style="font-size: 11.5px; color: #64748b;">Disetujui Oleh (Dept. Head IT - Opsional)</label>
                        <input type="text" name="dept_head_name" id="evDeptHead" class="form-control input-sm" placeholder="Kosong = garis tanda tangan">
                    </div>
                    <div class="col-md-4">
                        <label style="font-size: 11.5px; color: #64748b;">Disetujui Oleh (GM PT BM - Opsional)</label>
                        <input type="text" name="gm_name" id="evGm" class="form-control input-sm" placeholder="Kosong = garis tanda tangan">
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" style="font-weight: 700;">
                    <i class="fa fa-save"></i> Simpan Evaluasi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function copySignUrl(url, btn) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(function () {
            var orig = btn.innerHTML;
            btn.innerHTML = '<i class="fa fa-check"></i> Tersalin!';
            setTimeout(function () { btn.innerHTML = orig; }, 1400);
        });
    } else {
        window.prompt('Salin link tanda tangan berikut:', url);
    }
}

document.addEventListener('DOMContentLoaded', function () {
    function recalcScores() {
        var total = 0;
        document.querySelectorAll('.ev-score-select').forEach(function (sel) {
            total += parseInt(sel.value || '0', 10);
        });
        var avg = total / 5.0;
        var totalBadge = document.getElementById('evTotalBadge');
        var avgBadge = document.getElementById('evAvgBadge');
        var warnBox = document.getElementById('evMinWarning');
        if (totalBadge) totalBadge.textContent = total;
        if (avgBadge) {
            avgBadge.textContent = avg.toFixed(2);
            avgBadge.style.background = avg < 3.0 ? '#dc2626' : '#16a34a';
        }
        if (warnBox) warnBox.style.display = avg < 3.0 ? 'block' : 'none';
    }

    document.querySelectorAll('.ev-score-select').forEach(function (sel) {
        sel.addEventListener('change', recalcScores);
    });

    document.querySelectorAll('.btn-open-eval').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var mode = btn.getAttribute('data-mode');
            var provider = btn.getAttribute('data-provider-name') || '-';
            var supplier = btn.getAttribute('data-supplier-name') || '-';
            var pCode = btn.getAttribute('data-period-code');
            var pLabel = btn.getAttribute('data-period-label');

            document.getElementById('evLicenseId').value = btn.getAttribute('data-license-id');
            if (pCode) document.getElementById('evPeriodCode').value = pCode;
            if (pLabel) document.getElementById('evPeriodDisplay').textContent = pLabel;
            document.getElementById('evProviderDisplay').textContent = provider;
            document.getElementById('evSupplierDisplay').textContent = supplier;

            if (mode === 'edit') {
                document.getElementById('evEvalDate').value = btn.getAttribute('data-eval-date') || '{{ date('Y-m-d') }}';
                document.getElementById('evUptimePct').value = btn.getAttribute('data-uptime-pct') || '';
                document.getElementById('evS1').value = btn.getAttribute('data-s1') || '4';
                document.getElementById('evS2').value = btn.getAttribute('data-s2') || '4';
                document.getElementById('evS3').value = btn.getAttribute('data-s3') || '4';
                document.getElementById('evS4').value = btn.getAttribute('data-s4') || '4';
                document.getElementById('evS5').value = btn.getAttribute('data-s5') || '4';
                document.getElementById('evConclusion').value = btn.getAttribute('data-conclusion') || '';
                document.getElementById('evUnitHead').value = btn.getAttribute('data-unit-head') || '';
                document.getElementById('evDeptHead').value = btn.getAttribute('data-dept-head') || '';
                document.getElementById('evGm').value = btn.getAttribute('data-gm') || '';
            } else {
                document.getElementById('evEvalDate').value = '{{ date('Y-m-d') }}';
                document.getElementById('evUptimePct').value = '';
                document.getElementById('evS1').value = '4';
                document.getElementById('evS2').value = '4';
                document.getElementById('evS3').value = '4';
                document.getElementById('evS4').value = '4';
                document.getElementById('evS5').value = '4';
                document.getElementById('evConclusion').value = 'Performa PE masih bagus dan akan dilanjut sebagai provider internet untuk ' + provider;
                document.getElementById('evUnitHead').value = '';
                document.getElementById('evDeptHead').value = '';
                document.getElementById('evGm').value = '';
            }
            recalcScores();
            $('#ispEvalModal').modal('show');
        });
    });
});
</script>
@stop
