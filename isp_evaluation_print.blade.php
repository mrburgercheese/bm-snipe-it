@php
    $snipeSettings = \App\Models\Setting::getSettings();
    $logoFile = !empty($snipeSettings->acceptance_pdf_logo) ? $snipeSettings->acceptance_pdf_logo : ($snipeSettings->logo ?? '');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Form Evaluasi Penyedia Eksternal Jasa (Internet) - {{ $periodLabel }} - F-MSP-98/0</title>
<style>
    @page {
        size: A4 portrait;
        margin: 8mm 10mm;
    }
    * { box-sizing: border-box; }
    body {
        font-family: Calibri, Arial, Helvetica, sans-serif;
        font-size: 8.5pt;
        line-height: 1.25;
        color: #111827;
        background: #f1f5f9;
        margin: 0;
        padding: 14px 0;
    }
    .toolbar-no-print {
        max-width: 190mm;
        margin: 0 auto 12px auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        background: #0f172a;
        color: #fff;
        padding: 9px 14px;
        border-radius: 7px;
        font-size: 12px;
    }
    .btn-tool {
        background: #334155;
        color: #fff;
        border: 1px solid #475569;
        padding: 6px 12px;
        border-radius: 5px;
        font-weight: 700;
        cursor: pointer;
        font-size: 11.5px;
    }
    .btn-tool.btn-primary-print {
        background: #2563eb;
        border-color: #2563eb;
    }
    .a4-canvas {
        width: 190mm;
        margin: 0 auto;
    }
    .half-a4-form {
        width: 100%;
        background: #fff;
        border: 1px dotted #111827;
        padding: 7px 12px 6px 12px;
        margin-bottom: 8mm;
        page-break-inside: avoid;
        break-inside: avoid;
    }
    .half-a4-form.page-break-2:nth-child(2n) {
        page-break-after: always;
        break-after: page;
        margin-bottom: 0;
    }
    body.mode-single-per-page .half-a4-form {
        page-break-after: always;
        break-after: page;
    }
    body.mode-single-per-page .half-a4-form:last-child {
        page-break-after: auto;
        break-after: auto;
    }
    .header-wrap {
        display: table;
        width: 100%;
        margin-bottom: 6px;
    }
    .header-logo {
        display: table-cell;
        width: 44px;
        vertical-align: middle;
    }
    .header-logo img {
        max-height: 26px;
        width: auto;
        display: block;
    }
    .header-title {
        display: table-cell;
        text-align: center;
        vertical-align: middle;
        font-size: 10.5pt;
        font-weight: 700;
        letter-spacing: 0.3px;
        padding-right: 44px;
    }
    .meta-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 6px;
        font-size: 8.5pt;
    }
    .meta-table td {
        padding: 1.5px 2px;
        vertical-align: top;
    }
    .eval-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 3px;
        font-size: 8pt;
    }
    .eval-table th, .eval-table td {
        border: 1px solid #111827;
        padding: 2.5px 6px;
    }
    .eval-table th {
        background: #f8fafc;
        font-weight: 700;
        text-align: center;
    }
    .eval-table .sum-row td {
        font-weight: 700;
    }
    .note-min {
        font-size: 7.5pt;
        margin-bottom: 5px;
        color: #111827;
    }
    .conclusion-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 7px;
        font-size: 8pt;
    }
    .conclusion-table td {
        border: 1px solid #111827;
        text-align: center;
    }
    .conclusion-header {
        padding: 2.5px 6px;
        font-weight: 600;
    }
    .conclusion-body {
        padding: 8px 10px;
        font-weight: 700;
        font-style: italic;
        min-height: 36px;
        line-height: 1.3;
    }
    .footer-grid {
        width: 100%;
        border-collapse: collapse;
        font-size: 7.5pt;
    }
    .footer-grid td {
        vertical-align: top;
        padding: 0;
    }
    .std-table {
        border-collapse: collapse;
        font-size: 7.2pt;
        line-height: 1.2;
    }
    .std-table td {
        padding: 0.5px 2px;
        vertical-align: top;
    }
    .sig-table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
        font-size: 7.8pt;
    }
    .sig-table td {
        padding: 1px 4px;
        width: 33.33%;
    }
    .sig-space {
        height: 28px;
    }
    .sig-stamp {
        font-size: 5.8pt;
        color: #475569;
        font-family: Consolas, 'Courier New', monospace;
        margin-top: 1px;
        line-height: 1.15;
        white-space: nowrap;
    }
    .form-code {
        text-align: right;
        font-size: 7.5pt;
        font-weight: 700;
        padding-top: 2px;
    }
    @media print {
        body { background: #fff; padding: 0; }
        .toolbar-no-print { display: none !important; }
        .a4-canvas { width: 100%; margin: 0; }
        .half-a4-form { margin-bottom: 6mm; }
    }
</style>
</head>
<body>

<div class="toolbar-no-print">
    <div>
        <strong>Cetak F-MSP-98/0 (Ukuran Separo A4)</strong> &mdash; {{ $periodLabel }} ({{ $evaluations->count() }} Form)
    </div>
    <div style="display: flex; gap: 6px;">
        <button type="button" id="btnToggleLayout" class="btn-tool" onclick="togglePrintMode()">
            Mode: 2 Form / Lembar A4
        </button>
        <button type="button" class="btn-tool btn-primary-print" onclick="window.print()">
            Cetak / Save PDF
        </button>
    </div>
</div>

<div class="a4-canvas">
@foreach ($evaluations as $ev)
<div class="half-a4-form page-break-2">
    <div class="header-wrap">
        <div class="header-logo">
            @if (!empty($logoFile))
                <img src="{{ config('app.url') }}/uploads/{{ $logoFile }}" alt="Logo" onerror="this.style.display='none'">
            @endif
        </div>
        <div class="header-title">
            FORM EVALUASI PENYEDIA EKSTERNAL JASA (INTERNET)
        </div>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 145px;">Periode</td>
            <td style="width: 10px;">:</td>
            <td>{{ $ev->period_label }}</td>
            <td style="width: 120px; text-align: center;">Tanggal Evaluasi</td>
        </tr>
        <tr>
            <td>Tipe Penyedia Eksternal</td>
            <td>:</td>
            <td>ISP</td>
            <td style="text-align: center;">{{ \Carbon\Carbon::parse($ev->eval_date)->format('d-M-y') }}</td>
        </tr>
        <tr>
            <td>Nama Penyedia Eksternal</td>
            <td>:</td>
            <td colspan="2">
                <strong>{{ $ev->provider_name }}</strong>
                @if (!empty($ev->supplier_name))
                    ({{ $ev->supplier_name }})
                @endif
            </td>
        </tr>
    </table>

    <table class="eval-table">
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 155px; text-align: left;">Parameter Penilaian</th>
                <th style="text-align: left;">Kriteria Penilaian</th>
                <th style="width: 58px;">Nilai</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: center;">1</td>
                <td>Up Time Minimal 95 %</td>
                <td>
                    Laporan Uptime dari tools monitoring &gt;95%
                    @if (!is_null($ev->uptime_pct))
                        ({{ number_format((float) $ev->uptime_pct, 2) }}%)
                    @endif
                </td>
                <td style="text-align: center;">{{ $ev->score_uptime }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">2</td>
                <td>Band Width</td>
                <td>Sesuai dengan kontrak</td>
                <td style="text-align: center;">{{ $ev->score_bandwidth }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">3</td>
                <td>Trouble Shooting</td>
                <td>Mampu menyelesaikan keluhan dengan tepat</td>
                <td style="text-align: center;">{{ $ev->score_troubleshooting }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">4</td>
                <td>Response</td>
                <td>Mampu memberikan tanggapan dengan cepat</td>
                <td style="text-align: center;">{{ $ev->score_response }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">5</td>
                <td>Harga</td>
                <td>Bersaing</td>
                <td style="text-align: center;">{{ $ev->score_price }}</td>
            </tr>
            <tr class="sum-row">
                <td colspan="3" style="text-align: right;">TOTAL PENILAIAN</td>
                <td style="text-align: center;">{{ $ev->total_score }}</td>
            </tr>
            <tr class="sum-row">
                <td colspan="3" style="text-align: right;">NILAI RATA-RATA PENILAIAN</td>
                <td style="text-align: center;">{{ rtrim(rtrim(number_format((float) $ev->avg_score, 2, '.', ''), '0'), '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="note-min">
        *Catatan : Nilai Rata-rata minimum = 3
    </div>

    <table class="conclusion-table">
        <tr>
            <td class="conclusion-header">Kesimpulan dari hasil penilaian :</td>
        </tr>
        <tr>
            <td class="conclusion-body">{!! nl2br(e($ev->conclusion)) !!}</td>
        </tr>
    </table>

    <table class="footer-grid">
        <tr>
            <td style="width: 36%; padding-right: 6px;">
                <div style="margin-bottom: 2px;">Standard penilaian</div>
                <table class="std-table">
                    <tr><td style="width: 14px;">1 :</td><td>Sangat kurang atau tidak dilaksanakan (sama sekali tidak memenuhi kriteria)</td></tr>
                    <tr><td>2 :</td><td>Kurang</td></tr>
                    <tr><td>3 :</td><td>Cukup</td></tr>
                    <tr><td>4 :</td><td>Baik</td></tr>
                    <tr><td>5 :</td><td>Sangat Baik</td></tr>
                </table>
            </td>
            <td style="width: 64%;">
                @php
                    $pSig = isset($periodSignatures) ? $periodSignatures->get($ev->period_code) : null;
                    $uhName = $ev->unit_head_name ?: ($pSig->unit_head_name ?? '');
                    $dhName = $ev->dept_head_name ?: ($pSig->dept_head_name ?? '');
                    $gmName = $ev->gm_name ?: ($pSig->gm_name ?? '');
                    $uhSig = $pSig->unit_head_sig ?? null;
                    $dhSig = $pSig->dept_head_sig ?? null;
                    $gmSig = $pSig->gm_sig ?? null;
                    $uhAt = $pSig->unit_head_signed_at ?? null;
                    $dhAt = $pSig->dept_head_signed_at ?? null;
                    $gmAt = $pSig->gm_signed_at ?? null;
                    $uhIp = $pSig->unit_head_ip ?? null;
                    $dhIp = $pSig->dept_head_ip ?? null;
                    $gmIp = $pSig->gm_ip ?? null;
                @endphp
                <table class="sig-table">
                    <tr>
                        <td>Dibuat Oleh,</td>
                        <td colspan="2">Disetujui oleh,</td>
                    </tr>
                    <tr>
                        <td class="sig-space">
                            @if (!empty($uhSig))
                                <img src="{{ config('app.url') }}/{{ $uhSig }}" alt="TTD Unit Head IT" style="max-height: 26px; width: auto; display: block; margin: 0 auto;">
                            @endif
                        </td>
                        <td class="sig-space">
                            @if (!empty($dhSig))
                                <img src="{{ config('app.url') }}/{{ $dhSig }}" alt="TTD Dept. Head IT" style="max-height: 26px; width: auto; display: block; margin: 0 auto;">
                            @endif
                        </td>
                        <td class="sig-space">
                            @if (!empty($gmSig))
                                <img src="{{ config('app.url') }}/{{ $gmSig }}" alt="TTD GM PT BM" style="max-height: 26px; width: auto; display: block; margin: 0 auto;">
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>({{ $uhName ?: '_______________' }})</td>
                        <td>({{ $dhName ?: '_______________' }})</td>
                        <td>({{ $gmName ?: '_______________' }})</td>
                    </tr>
                    <tr>
                        <td>
                            <div>Unit Head IT</div>
                            @if (!empty($uhAt))
                                <div class="sig-stamp">{{ \Carbon\Carbon::parse($uhAt)->format('d/m/y H:i') }} WIB @if(!empty($uhIp)) &bull; {{ $uhIp }} @endif</div>
                            @endif
                        </td>
                        <td>
                            <div>Dept. Head IT</div>
                            @if (!empty($dhAt))
                                <div class="sig-stamp">{{ \Carbon\Carbon::parse($dhAt)->format('d/m/y H:i') }} WIB @if(!empty($dhIp)) &bull; {{ $dhIp }} @endif</div>
                            @endif
                        </td>
                        <td>
                            <div>GM PT BM</div>
                            @if (!empty($gmAt))
                                <div class="sig-stamp">{{ \Carbon\Carbon::parse($gmAt)->format('d/m/y H:i') }} WIB @if(!empty($gmIp)) &bull; {{ $gmIp }} @endif</div>
                            @endif
                        </td>
                    </tr>
                </table>
                <div class="form-code">F-MSP-98/0</div>
            </td>
        </tr>
    </table>
</div>
@endforeach
</div>

<script>
function togglePrintMode() {
    var body = document.body;
    var btn = document.getElementById('btnToggleLayout');
    if (body.classList.contains('mode-single-per-page')) {
        body.classList.remove('mode-single-per-page');
        btn.textContent = 'Mode: 2 Form / Lembar A4';
    } else {
        body.classList.add('mode-single-per-page');
        btn.textContent = 'Mode: 1 Form / Halaman (Separo A4)';
    }
}
</script>
</body>
</html>
