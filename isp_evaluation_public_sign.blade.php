@php
    $snipeSettings = \App\Models\Setting::getSettings();
    $logoFile = !empty($snipeSettings->acceptance_pdf_logo) ? $snipeSettings->acceptance_pdf_logo : ($snipeSettings->logo ?? '');
    $roleLabels = [
        'unit_head' => 'Unit Head IT (Dibuat Oleh)',
        'dept_head' => 'Dept. Head IT (Disetujui Oleh)',
        'gm' => 'GM PT BM (Disetujui Oleh)',
    ];
    $signedMap = [
        'unit_head' => !empty($sig->unit_head_sig),
        'dept_head' => !empty($sig->dept_head_sig),
        'gm' => !empty($sig->gm_sig),
    ];
    $allSigned = $signedMap['unit_head'] && $signedMap['dept_head'] && $signedMap['gm'];
    $lockedRoleSigned = $lockedRole ? ($signedMap[$lockedRole] ?? false) : false;

    $defaultRole = 'dept_head';
    foreach (['unit_head', 'dept_head', 'gm'] as $cand) {
        if (! $signedMap[$cand]) {
            $defaultRole = $cand;
            break;
        }
    }
    $activeRole = $lockedRole ?: old('role', $defaultRole);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tanda Tangan Digital Evaluasi ISP ({{ $sig->period_label }}) - F-MSP-98/0</title>
<style>
    html { scroll-behavior: smooth; }
    * { box-sizing: border-box; }
    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
        background: #f1f5f9;
        color: #0f172a;
        margin: 0;
        padding: 16px;
        line-height: 1.45;
    }
    .container {
        max-width: 1180px;
        margin: 0 auto;
    }
    .summary-layout {
        display: grid;
        grid-template-columns: 1fr 290px;
        gap: 16px;
        align-items: start;
    }
    .legend-sidebar {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 14px;
        font-size: 12px;
    }
    .legend-item {
        padding: 6px 0;
        border-bottom: 1px dashed #e2e8f0;
    }
    .legend-item:last-child { border-bottom: none; }
    .legend-key {
        display: inline-block;
        background: #1e293b;
        color: #fff;
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 4px;
        margin-right: 4px;
    }
    .mobile-eval-list {
        display: none;
    }
    .mobile-eval-card {
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 12px;
        margin-bottom: 10px;
        background: #fff;
    }
    .mobile-score-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 4px;
        margin: 8px 0;
    }
    .mobile-score-pill {
        background: #f1f5f9;
        border-radius: 6px;
        padding: 4px 2px;
        text-align: center;
        font-size: 11px;
    }
    @media (max-width: 900px) {
        .summary-layout {
            grid-template-columns: 1fr;
        }
        .legend-sidebar {
            order: -1;
        }
    }
    @media (max-width: 768px) {
        body { padding: 10px; }
        .card { padding: 14px; }
        .table-wrap { display: none; }
        .mobile-eval-list { display: block; }
        #sigCanvas { height: 180px; }
        .btn { min-height: 44px; }
    }
    .card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        padding: 20px;
        margin-bottom: 16px;
    }
    .header-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 14px;
        margin-bottom: 16px;
    }
    .brand-row {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .brand-row img {
        max-height: 40px;
        width: auto;
    }
    .period-pill {
        background: #dbeafe;
        color: #1e40af;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 99px;
        font-size: 13px;
    }
    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 13.5px;
        font-weight: 600;
    }
    .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    .sig-status-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }
    .sig-status-card {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px;
        background: #f8fafc;
        text-align: center;
    }
    .sig-status-card.signed {
        background: #f0fdf4;
        border-color: #86efac;
    }
    .sig-preview-img {
        max-height: 48px;
        width: auto;
        margin: 6px auto;
        display: block;
    }
    .table-wrap {
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
    }
    th, td {
        padding: 9px 10px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
    }
    th {
        background: #f8fafc;
        font-size: 11px;
        text-transform: uppercase;
        color: #475569;
    }
    .badge-score {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 99px;
        font-weight: 700;
        font-size: 11.5px;
        color: #fff;
    }
    .form-group {
        margin-bottom: 14px;
    }
    label {
        display: block;
        font-weight: 700;
        font-size: 13px;
        margin-bottom: 6px;
        color: #334155;
    }
    input[type="text"], select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        background: #fff;
    }
    .canvas-wrap {
        border: 2px dashed #94a3b8;
        border-radius: 10px;
        background: #ffffff;
        position: relative;
        touch-action: none;
    }
    #sigCanvas {
        width: 100%;
        height: 200px;
        display: block;
        cursor: crosshair;
        touch-action: none;
    }
    .btn-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 12px;
    }
    .btn {
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 14px;
        border: none;
        cursor: pointer;
    }
    .btn-clear { background: #e2e8f0; color: #334155; }
    .btn-submit { background: #2563eb; color: #fff; flex: 1; min-width: 220px; }
</style>
</head>
<body>

<div class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        @php
            $evalTotal = $evaluations->count();
            $overallAvg = $evalTotal > 0 ? round($evaluations->avg('avg_score'), 2) : 0;
            $belowMin = $evaluations->filter(fn($e) => (float) $e->avg_score < 3.0)->count();
        @endphp
        <div class="header-box">
            <div class="brand-row">
                @if (!empty($logoFile))
                    <img src="{{ config('app.url') }}/uploads/{{ $logoFile }}" alt="Logo" onerror="this.style.display='none'">
                @endif
                <div>
                    <h2 style="margin: 0; font-size: 18px;">Persetujuan Evaluasi ISP (F-MSP-98/0)</h2>
                    <div style="font-size: 12.5px; color: #64748b;">PT. Bestari Mulia &mdash; Form Evaluasi Penyedia Eksternal Jasa (Internet)</div>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                <div class="period-pill">Periode: {{ $sig->period_label }}</div>
                <a href="#signSection" style="background: #2563eb; color: #fff; text-decoration: none; font-weight: 700; font-size: 12.5px; padding: 7px 14px; border-radius: 99px; display: inline-block;">
                    &darr; Ke Tanda Tangan
                </a>
            </div>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; font-size: 12.5px;">
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 12px;">
                Total ISP: <strong>{{ $evalTotal }} Site</strong>
            </div>
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 8px 12px; color: #166534;">
                Rata-rata Keseluruhan: <strong>{{ number_format($overallAvg, 2) }} / 5.00</strong>
            </div>
            <div style="background: {{ $belowMin > 0 ? '#fef2f2' : '#f8fafc' }}; border: 1px solid {{ $belowMin > 0 ? '#fecaca' : '#e2e8f0' }}; border-radius: 8px; padding: 8px 12px; color: {{ $belowMin > 0 ? '#991b1b' : '#475569' }};">
                Di Bawah Standar (&lt;3.0): <strong>{{ $belowMin }} Site</strong>
            </div>
        </div>

        {{-- Status 3 Tanda Tangan --}}
        <div class="sig-status-grid" style="margin-bottom: 0;">
            @foreach ([
                'unit_head' => ['title' => 'Dibuat Oleh — Unit Head IT', 'name' => $sig->unit_head_name, 'img' => $sig->unit_head_sig, 'at' => $sig->unit_head_signed_at, 'ip' => $sig->unit_head_ip ?? null],
                'dept_head' => ['title' => 'Disetujui — Dept. Head IT', 'name' => $sig->dept_head_name, 'img' => $sig->dept_head_sig, 'at' => $sig->dept_head_signed_at, 'ip' => $sig->dept_head_ip ?? null],
                'gm' => ['title' => 'Disetujui — GM PT BM', 'name' => $sig->gm_name, 'img' => $sig->gm_sig, 'at' => $sig->gm_signed_at, 'ip' => $sig->gm_ip ?? null],
            ] as $rKey => $rInfo)
                <div class="sig-status-card {{ !empty($rInfo['img']) ? 'signed' : '' }}">
                    <div style="font-size: 11.5px; font-weight: 700; color: #475569;">{{ $rInfo['title'] }}</div>
                    @if (!empty($rInfo['img']))
                        <img src="{{ config('app.url') }}/{{ $rInfo['img'] }}" class="sig-preview-img" alt="TTD {{ $rKey }}">
                        <div style="font-weight: 700; font-size: 13px; color: #166534;">{{ $rInfo['name'] }}</div>
                        <div style="font-size: 11px; color: #64748b;">
                            {{ $rInfo['at'] }}
                            @if (!empty($rInfo['ip']))
                                &bull; IP: {{ $rInfo['ip'] }}
                            @endif
                        </div>
                    @else
                        <div style="padding: 12px 0; color: #94a3b8; font-size: 12px;">Belum ditandatangani</div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Ringkasan Daftar Evaluasi ISP Periode Ini + Sidebar Keterangan Kolom --}}
    <div class="card">
        <h3 style="margin-top: 0; font-size: 15px; margin-bottom: 12px;">Ringkasan Hasil Evaluasi ISP &mdash; {{ $sig->period_label }} ({{ $evaluations->count() }} Site)</h3>
        <div class="summary-layout">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 32px;">No</th>
                            <th>Nama Penyedia / Site</th>
                            <th style="text-align: center; cursor: help;" title="Up Time Minimal 95%: Laporan Uptime dari tools monitoring >95%">Uptime</th>
                            <th style="text-align: center; cursor: help;" title="Band Width: Kesesuaian kapasitas bandwidth dengan kontrak">BW</th>
                            <th style="text-align: center; cursor: help;" title="Trouble Shooting: Mampu menyelesaikan keluhan/gangguan dengan tepat">TS</th>
                            <th style="text-align: center; cursor: help;" title="Response: Mampu memberikan tanggapan dengan cepat">Resp</th>
                            <th style="text-align: center; cursor: help;" title="Harga: Biaya layanan bersaing">Harga</th>
                            <th style="text-align: center; cursor: help;" title="Nilai Rata-rata Penilaian (Standar Minimum = 3.0)">Rata-rata</th>
                            <th>Kesimpulan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($evaluations as $ev)
                            @php $isLow = (float) $ev->avg_score < 3.0; @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $ev->provider_name }}</strong>
                                    <div style="font-size: 11px; color: #64748b;">{{ $ev->supplier_name ?: '-' }}</div>
                                </td>
                                <td style="text-align: center;">{{ $ev->score_uptime }}</td>
                                <td style="text-align: center;">{{ $ev->score_bandwidth }}</td>
                                <td style="text-align: center;">{{ $ev->score_troubleshooting }}</td>
                                <td style="text-align: center;">{{ $ev->score_response }}</td>
                                <td style="text-align: center;">{{ $ev->score_price }}</td>
                                <td style="text-align: center;">
                                    <span class="badge-score" style="background: {{ $isLow ? '#dc2626' : '#16a34a' }};">
                                        {{ number_format((float) $ev->avg_score, 2) }}
                                    </span>
                                </td>
                                <td style="font-size: 12px;">{{ $ev->conclusion }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" style="text-align: center; color: #94a3b8; padding: 24px;">Belum ada evaluasi pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card List (Tanpa Scroll Samping di HP) --}}
            <div class="mobile-eval-list">
                @forelse ($evaluations as $ev)
                    @php $isLow = (float) $ev->avg_score < 3.0; @endphp
                    <div class="mobile-eval-card">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px;">
                            <div>
                                <div style="font-weight: 700; font-size: 13.5px; color: #0f172a;">{{ $loop->iteration }}. {{ $ev->provider_name }}</div>
                                <div style="font-size: 11px; color: #64748b;">{{ $ev->supplier_name ?: '-' }}</div>
                            </div>
                            <span class="badge-score" style="background: {{ $isLow ? '#dc2626' : '#16a34a' }}; white-space: nowrap;">
                                Avg: {{ number_format((float) $ev->avg_score, 2) }}
                            </span>
                        </div>
                        <div class="mobile-score-grid">
                            <div class="mobile-score-pill"><div style="font-size: 9.5px; color: #64748b;">UPTIME</div><strong>{{ $ev->score_uptime }}</strong></div>
                            <div class="mobile-score-pill"><div style="font-size: 9.5px; color: #64748b;">BW</div><strong>{{ $ev->score_bandwidth }}</strong></div>
                            <div class="mobile-score-pill"><div style="font-size: 9.5px; color: #64748b;">TS</div><strong>{{ $ev->score_troubleshooting }}</strong></div>
                            <div class="mobile-score-pill"><div style="font-size: 9.5px; color: #64748b;">RESP</div><strong>{{ $ev->score_response }}</strong></div>
                            <div class="mobile-score-pill"><div style="font-size: 9.5px; color: #64748b;">HARGA</div><strong>{{ $ev->score_price }}</strong></div>
                        </div>
                        <div style="font-size: 12px; color: #334155; background: #f8fafc; padding: 6px 8px; border-radius: 6px;">
                            {{ $ev->conclusion }}
                        </div>
                    </div>
                @empty
                    <div style="text-align: center; color: #94a3b8; padding: 20px;">Belum ada evaluasi pada periode ini.</div>
                @endforelse
            </div>

            {{-- Sidebar Keterangan Kolom & Skala Penilaian --}}
            <aside class="legend-sidebar">
                <div style="font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 8px; border-bottom: 2px solid #cbd5e1; padding-bottom: 6px;">
                    Keterangan Kolom Penilaian
                </div>
                <div class="legend-item">
                    <span class="legend-key">UPTIME</span> <strong>Up Time Minimal 95%</strong>
                    <div style="color: #475569; margin-top: 2px;">Laporan Uptime dari tools monitoring &gt;95%.</div>
                </div>
                <div class="legend-item">
                    <span class="legend-key">BW</span> <strong>Band Width</strong>
                    <div style="color: #475569; margin-top: 2px;">Kesesuaian kapasitas bandwidth dengan kontrak.</div>
                </div>
                <div class="legend-item">
                    <span class="legend-key">TS</span> <strong>Trouble Shooting</strong>
                    <div style="color: #475569; margin-top: 2px;">Mampu menyelesaikan keluhan/gangguan dengan tepat.</div>
                </div>
                <div class="legend-item">
                    <span class="legend-key">RESP</span> <strong>Response</strong>
                    <div style="color: #475569; margin-top: 2px;">Mampu memberikan tanggapan dengan cepat.</div>
                </div>
                <div class="legend-item">
                    <span class="legend-key">HARGA</span> <strong>Harga</strong>
                    <div style="color: #475569; margin-top: 2px;">Biaya layanan kompetitif / bersaing.</div>
                </div>

                <div style="font-weight: 800; font-size: 12.5px; color: #0f172a; margin: 12px 0 6px 0; border-bottom: 1px solid #cbd5e1; padding-bottom: 4px;">
                    Standar Nilai (1 &ndash; 5)
                </div>
                <div style="font-size: 11.5px; color: #334155; line-height: 1.5;">
                    <div><strong>1 :</strong> Sangat kurang / tidak dilaksanakan</div>
                    <div><strong>2 :</strong> Kurang</div>
                    <div><strong>3 :</strong> Cukup <em>(Batas Minimum Rata-rata)</em></div>
                    <div><strong>4 :</strong> Baik</div>
                    <div><strong>5 :</strong> Sangat Baik</div>
                </div>
            </aside>
        </div>
    </div>

    {{-- Form Kanvas Tanda Tangan di Bawah (Alur Alami Setelah Membaca Evaluasi) --}}
    <div class="card" id="signSection">
        <h3 style="margin-top: 0; font-size: 16px; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; margin-bottom: 14px;">
            Persetujuan &amp; Tanda Tangan Digital ({{ $sig->period_label }})
        </h3>

        @if ($lockedRoleSigned)
            @php
                $lName = $sig->{"{$lockedRole}_name"} ?? '-';
                $lAt = $sig->{"{$lockedRole}_signed_at"} ?? '-';
                $lIp = $sig->{"{$lockedRole}_ip"} ?? '';
            @endphp
            <div class="alert alert-success" style="margin-bottom: 0;">
                <div>Tanda tangan <strong>{{ $roleLabels[$lockedRole] }}</strong> sudah selesai &amp; terkunci (tidak dapat ditimpa).</div>
                <div style="font-weight: 400; font-size: 12.5px; margin-top: 4px;">
                    Penandatangan: <strong>{{ $lName }}</strong> &bull; Waktu: {{ $lAt }}@if(!empty($lIp)) &bull; IP: {{ $lIp }}@endif
                </div>
            </div>
        @elseif ($allSigned)
            <div class="alert alert-success" style="margin-bottom: 0;">
                Seluruh 3 tanda tangan (<strong>Unit Head IT</strong>, <strong>Dept. Head IT</strong>, dan <strong>GM PT BM</strong>) untuk periode {{ $sig->period_label }} sudah lengkap &amp; terkunci.
            </div>
        @else
        <form method="POST" action="{{ route('isp.evaluation.public_sign.submit', $sig->sign_token) }}" id="publicSignForm">
            @csrf
            <input type="hidden" name="locked_role" value="{{ $lockedRole }}">
            <input type="hidden" name="signature_data" id="signatureDataInput">

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 12px;">
                <div class="form-group">
                    <label>Jabatan Penandatangan</label>
                    @if ($lockedRole)
                        <input type="hidden" name="role" value="{{ $lockedRole }}">
                        <input type="text" value="{{ $roleLabels[$lockedRole] }}" readonly style="background: #f8fafc; font-weight: 700; color: #1e40af;">
                    @else
                        <select name="role" id="roleSelect" required>
                            @foreach ($roleLabels as $rCode => $rText)
                                <option value="{{ $rCode }}" {{ $activeRole === $rCode ? 'selected' : '' }} {{ $signedMap[$rCode] ? 'disabled' : '' }}>
                                    {{ $rText }}{{ $signedMap[$rCode] ? ' (Sudah TTD - Terkunci)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>
                <div class="form-group">
                    <label>Nama Lengkap Penandatangan <span style="color: #dc2626;">*</span></label>
                    <input type="text" name="signer_name" id="signerNameInput" required placeholder="Masukkan nama lengkap Anda..." value="{{ old('signer_name') }}">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label>Tanda Tangan Digital (Gores dengan Jari / Mouse / Stylus di Kotak Berikut) <span style="color: #dc2626;">*</span></label>
                <div class="canvas-wrap">
                    <canvas id="sigCanvas"></canvas>
                </div>
                <div class="btn-row">
                    <button type="button" class="btn btn-clear" id="btnClearCanvas">Hapus / Ulangi</button>
                    <button type="submit" class="btn btn-submit">Simpan &amp; Terapkan Tanda Tangan ({{ $evaluations->count() }} Form)</button>
                </div>
            </div>
        </form>
        @endif
    </div>
</div>

<script>
(function () {
    var canvas = document.getElementById('sigCanvas');
    if (!canvas) return;
    var ctx = canvas.getContext('2d');
    var drawing = false;
    var hasStroke = false;

    var lastWidth = 0;

    function resizeCanvas() {
        var rect = canvas.getBoundingClientRect();
        if (!rect.width || Math.abs(rect.width - lastWidth) < 2) {
            return;
        }
        var prevData = hasStroke ? canvas.toDataURL('image/png') : null;
        lastWidth = rect.width;
        var ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = rect.width * ratio;
        canvas.height = rect.height * ratio;
        ctx.scale(ratio, ratio);
        ctx.lineWidth = 2.4;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.strokeStyle = '#0f172a';
        if (prevData) {
            var img = new Image();
            img.onload = function () { ctx.drawImage(img, 0, 0, rect.width, rect.height); };
            img.src = prevData;
        }
    }

    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);

    function getPos(e) {
        var rect = canvas.getBoundingClientRect();
        var clientX = e.touches ? e.touches[0].clientX : e.clientX;
        var clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return { x: clientX - rect.left, y: clientY - rect.top };
    }

    function startDraw(e) {
        e.preventDefault();
        drawing = true;
        var p = getPos(e);
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
    }

    function moveDraw(e) {
        if (!drawing) return;
        e.preventDefault();
        var p = getPos(e);
        ctx.lineTo(p.x, p.y);
        ctx.stroke();
        hasStroke = true;
    }

    function endDraw(e) {
        if (!drawing) return;
        e.preventDefault();
        drawing = false;
    }

    canvas.addEventListener('mousedown', startDraw);
    canvas.addEventListener('mousemove', moveDraw);
    window.addEventListener('mouseup', endDraw);

    canvas.addEventListener('touchstart', startDraw, { passive: false });
    canvas.addEventListener('touchmove', moveDraw, { passive: false });
    window.addEventListener('touchend', endDraw, { passive: false });

    document.getElementById('btnClearCanvas').addEventListener('click', function () {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        hasStroke = false;
    });

    document.getElementById('publicSignForm').addEventListener('submit', function (e) {
        if (!hasStroke) {
            e.preventDefault();
            alert('Silakan goreskan tanda tangan Anda di kotak kanvas terlebih dahulu.');
            return;
        }
        document.getElementById('signatureDataInput').value = canvas.toDataURL('image/png');
    });
})();
</script>
</body>
</html>
