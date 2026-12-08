<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Agenda Cleaning Hardware Tahunan &amp; OKR Kuartal - {{ $periodeLabel }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm 12mm 12mm 12mm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 8.8pt;
            color: #1e293b;
            line-height: 1.35;
            background-color: #f1f5f9;
            margin: 0;
            padding: 0;
        }
        .toolbar-wrap {
            max-width: 1120px;
            margin: 16px auto 0;
        }
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }
        .signer-editor {
            display: none;
            margin-top: 10px;
            padding: 12px 14px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }
        .signer-editor-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .signer-editor label {
            display: block;
            font-size: 7.5pt;
            font-weight: 700;
            color: #475569;
            margin-bottom: 3px;
            text-transform: uppercase;
        }
        .signer-editor input {
            width: 100%;
            box-sizing: border-box;
            padding: 5px 8px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 8.5pt;
            margin-bottom: 6px;
        }
        .doc-footer-strip {
            margin-top: 16px;
            border-top: 1px dashed #cbd5e1;
            padding-top: 6px;
            font-size: 7.5pt;
            color: #64748b;
            display: flex;
            justify-content: space-between;
        }
        .btn-tool {
            padding: 7px 14px;
            border-radius: 5px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-weight: 700;
            font-size: 9pt;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-tool.primary {
            background: #0f766e;
            color: #ffffff;
            border-color: #0f766e;
        }
        .page-container {
            max-width: 1120px;
            margin: 12px auto 24px;
            padding: 24px 28px;
            background-color: #ffffff;
            border-radius: 6px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border: 1px solid #cbd5e1;
        }
        .header-table {
            width: 100%;
            border-bottom: 3px double #0f172a;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .company-title {
            font-size: 15pt;
            font-weight: 800;
            text-transform: uppercase;
            color: #0f172a;
        }
        .doc-title {
            font-size: 11.5pt;
            font-weight: 700;
            color: #0f766e;
            margin-top: 3px;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 14px;
            font-size: 8.5pt;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 6px 10px;
        }
        .meta-table td { padding: 3px 6px; }
        .kpi-row {
            display: flex;
            gap: 10px;
            margin-bottom: 14px;
        }
        .kpi-box {
            flex: 1;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            padding: 7px 10px;
            text-align: center;
        }
        .kpi-box .num { font-size: 15pt; font-weight: 800; color: #0f172a; }
        .kpi-box .lbl { font-size: 7.5pt; color: #64748b; font-weight: 700; text-transform: uppercase; }

        .section-h {
            font-size: 9.5pt;
            font-weight: 800;
            color: #0f172a;
            margin: 12px 0 6px;
            text-transform: uppercase;
            border-left: 4px solid #0f766e;
            padding-left: 8px;
        }
        table.report-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 8.2pt;
        }
        table.report-data th {
            background-color: #0f766e !important;
            color: #ffffff !important;
            border: 1px solid #0d9488;
            padding: 5px 7px;
            text-align: left;
        }
        table.report-data td {
            border: 1px solid #cbd5e1;
            padding: 5px 7px;
            vertical-align: top;
        }
        table.report-data tr:nth-child(even) td { background-color: #f8fafc; }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7.5pt;
            font-weight: 700;
        }
        .badge-ok { background: #dcfce7; color: #166534; }
        .badge-warn { background: #fef3c7; color: #92400e; }
        .badge-info { background: #eff6ff; color: #1d4ed8; }
        .sign-grid {
            width: 100%;
            margin-top: 22px;
            border-collapse: collapse;
        }
        .sign-grid td {
            width: 33.33%;
            text-align: center;
            vertical-align: top;
            padding: 8px;
            font-size: 8.5pt;
        }
        .sign-space { height: 58px; }

        @media print {
            body { background-color: #ffffff; }
            .toolbar-wrap, .toolbar, .signer-editor { display: none !important; }
            .page-container {
                margin: 0;
                padding: 0;
                border: none;
                box-shadow: none;
                max-width: 100%;
            }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        }
    </style>
</head>
<body>

<div class="toolbar-wrap">
    <div class="toolbar">
        <button type="button" class="btn-tool" onclick="toggleSignerEditor()">Atur Penanda Tangan &amp; Footer</button>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('custom.annual_cleaning.export', request()->query()) }}" class="btn-tool">Export Excel (.xls)</a>
            <button type="button" class="btn-tool primary" onclick="window.print()">Cetak / Simpan PDF (A4 Landscape)</button>
        </div>
    </div>
    <div class="signer-editor" id="signerEditorPanel">
        <div class="signer-editor-grid">
            <div>
                <label>Kolom Kiri &mdash; Jabatan &amp; Nama</label>
                <input type="text" id="inpLeftRole" value="{{ $signers['left_role'] }}" oninput="syncSignerDom()">
                <input type="text" id="inpLeftName" value="{{ $signers['left_name'] }}" placeholder="Nama Staff Pelaksana" oninput="syncSignerDom()">
            </div>
            <div>
                <label>Kolom Tengah &mdash; Jabatan &amp; Nama</label>
                <input type="text" id="inpMidRole" value="{{ $signers['mid_role'] }}" oninput="syncSignerDom()">
                <input type="text" id="inpMidName" value="{{ $signers['mid_name'] }}" placeholder="Nama Pemeriksa" oninput="syncSignerDom()">
            </div>
            <div>
                <label>Kolom Kanan &mdash; Jabatan &amp; Nama</label>
                <input type="text" id="inpRightRole" value="{{ $signers['right_role'] }}" oninput="syncSignerDom()">
                <input type="text" id="inpRightName" value="{{ $signers['right_name'] }}" placeholder="Kosongkan untuk titik-titik" oninput="syncSignerDom()">
            </div>
        </div>
    </div>
</div>

<div class="page-container">
    <table class="header-table">
        <tr>
            <td>
                <div class="company-title">PT. BESTARI MULIA</div>
                <div class="doc-title">LAPORAN REALISASI &amp; AGENDA CLEANING HARDWARE TAHUNAN (OKR KUARTAL)</div>
            </td>
            <td style="text-align:right; vertical-align:bottom; font-size:8pt; color:#64748b;">
                <div><strong>Departemen:</strong> Information Technology (IT)</div>
                <div><strong>Tanggal Cetak:</strong> {{ date('d/m/Y H:i') }} WIB</div>
            </td>
        </tr>
    </table>

    <table class="meta-table">
        <tr>
            <td><strong>Tahun Agenda:</strong> {{ $tahun }}</td>
            <td><strong>Mode Filter:</strong> {{ $filterMode === 'range' ? 'Range Tanggal' : 'Target Kuartal (OKR)' }}</td>
            <td><strong>Cakupan Periode:</strong> {{ $periodeLabel }}</td>
            <td><strong>Kelompok:</strong> {{ $deviceGroup === 'all' ? 'Semua (CCTV, Komputer, Printer, Server)' : ($groupLabels[$deviceGroup] ?? strtoupper($deviceGroup)) }}</td>
            <td><strong>Target OKR:</strong> {{ number_format($targetOkrPct, 0) }}%</td>
        </tr>
    </table>

    <div class="kpi-row">
        <div class="kpi-box">
            <div class="num">{{ $total }}</div>
            <div class="lbl">Total Unit Terfilter</div>
        </div>
        <div class="kpi-box">
            <div class="num" style="color:#15803d;">{{ $completed }}</div>
            <div class="lbl">Selesai Cleaning</div>
        </div>
        <div class="kpi-box">
            <div class="num" style="color:#b45309;">{{ $pending }}</div>
            <div class="lbl">Pending / Antrean</div>
        </div>
        <div class="kpi-box">
            <div class="num" style="color:#0284c7;">{{ number_format($pct, 1) }}%</div>
            <div class="lbl">Capaian Filter Aktif</div>
        </div>
    </div>

    <div class="section-h">Rekap Manajemen Scorecard OKR Kuartal (Tahun {{ $tahun }})</div>
    <table class="report-data">
        <thead>
            <tr>
                <th>Periode OKR</th>
                <th style="text-align:center;">Total Target</th>
                <th style="text-align:center;">Selesai</th>
                <th style="text-align:center;">On-Time Kuartal</th>
                <th style="text-align:center;">Lewat Kuartal</th>
                <th style="text-align:center;">Pending</th>
                <th style="text-align:center;">Capaian (%)</th>
                <th style="text-align:center;">Status Target (&ge; {{ number_format($targetOkrPct, 0) }}%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($scorecard['quarters'] as $qData)
                <tr>
                    <td><strong>{{ $qData['label'] }}</strong></td>
                    <td style="text-align:center;">{{ $qData['total'] }}</td>
                    <td style="text-align:center;">{{ $qData['completed'] }}</td>
                    <td style="text-align:center;">{{ $qData['on_time'] }}</td>
                    <td style="text-align:center;">{{ $qData['carry_over'] }}</td>
                    <td style="text-align:center;">{{ $qData['pending'] }}</td>
                    <td style="text-align:center;"><strong>{{ number_format($qData['pct'], 1) }}%</strong></td>
                    <td style="text-align:center;">
                        @if ($qData['total'] === 0)
                            <span class="badge">Belum Ada Target</span>
                        @elseif ($qData['passed'])
                            <span class="badge badge-ok">Lulus Target</span>
                        @else
                            <span class="badge badge-warn">Berjalan / Belum Tercapai</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            <tr style="font-weight:700; background:#e2e8f0;">
                <td>AKUMULASI 1 TAHUN ({{ $tahun }})</td>
                <td style="text-align:center;">{{ $scorecard['annual']['total'] }}</td>
                <td style="text-align:center;">{{ $scorecard['annual']['completed'] }}</td>
                <td style="text-align:center;" colspan="2">Tiket HESK Resolved: {{ $scorecard['annual']['resolved_hesk'] }} / {{ $scorecard['annual']['ticketed'] }}</td>
                <td style="text-align:center;">{{ $scorecard['annual']['pending'] }}</td>
                <td style="text-align:center;">{{ number_format($scorecard['annual']['pct'], 1) }}%</td>
                <td style="text-align:center;">
                    @if ($scorecard['annual']['passed'])
                        <span class="badge badge-ok">Target Tahunan Tercapai</span>
                    @else
                        <span class="badge badge-warn">Dalam Proses</span>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <div class="section-h">Rincian Perangkat Cleaning Hardware ({{ $total }} Unit)</div>
    <table class="report-data">
        <thead>
            <tr>
                <th style="width:28px; text-align:center;">No</th>
                <th>Kuartal</th>
                <th>Tag Aset</th>
                <th>Nama Perangkat &amp; Model</th>
                <th>Kelompok</th>
                <th>Lokasi &amp; PT</th>
                <th>Tiket ITSM</th>
                <th>Tgl Cleaning</th>
                <th>Pelaksana &amp; Kondisi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $idx => $r)
                @php
                    $isDone = ($r->status === 'completed');
                    $qEnd   = "{$tahun}-" . ($quarterMonths[$r->kuartal_target]['end'] ?? '12-31');
                    $isCarry = $isDone && !empty($r->tanggal_pelaksanaan) && $r->tanggal_pelaksanaan > $qEnd;
                @endphp
                <tr>
                    <td style="text-align:center;">{{ $idx + 1 }}</td>
                    <td><strong>{{ $r->kuartal_target }}</strong></td>
                    <td style="font-family:monospace; font-weight:700;">{{ $r->asset_tag }}</td>
                    <td>
                        <strong>{{ $r->asset_name ?: $r->model_name }}</strong><br>
                        <small style="color:#64748b;">{{ $r->model_name ?: '-' }}</small>
                    </td>
                    <td>{{ $groupLabels[$r->device_group] ?? strtoupper($r->device_group) }}</td>
                    <td>
                        {{ $r->location_name }}<br>
                        <small style="color:#64748b;">{{ $r->company_name ?: '-' }}</small>
                    </td>
                    <td style="font-family:monospace;">
                        {{ $r->hesk_trackid ?: '-' }}
                        @if ($r->hesk_ticket_status !== null)
                            <br><small>{{ $heskStatusMap[(int) $r->hesk_ticket_status] ?? 'Open' }}</small>
                        @endif
                    </td>
                    <td>{{ $r->tanggal_pelaksanaan ?: ('Rencana: ' . ($r->tanggal_rencana ?: '-')) }}</td>
                    <td>
                        @if ($isDone)
                            <strong>{{ $r->staf_nama }}</strong><br>
                            <small>{{ $r->kondisi }}{{ $r->maintenance_id ? ' (Maint #' . $r->maintenance_id . ')' : '' }}</small>
                        @else
                            <span style="color:#64748b;">-</span>
                        @endif
                    </td>
                    <td>
                        @if ($isDone)
                            <span class="badge badge-ok">Selesai</span>
                            @if ($isCarry)
                                <br><span class="badge badge-warn">Carry-Over</span>
                            @endif
                        @else
                            <span class="badge badge-warn">Pending</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align:center; padding:18px; color:#64748b;">Tidak ada data sesuai filter laporan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="sign-grid">
        <tr>
            <td>
                {{ $signers['left_label'] }}<br><strong id="outLeftRole">{{ $signers['left_role'] }}</strong>
                <div class="sign-space"></div>
                <strong id="outLeftName">( {{ $signers['left_name'] !== '' ? $signers['left_name'] : '........................................' }} )</strong>
            </td>
            <td>
                {{ $signers['mid_label'] }}<br><strong id="outMidRole">{{ $signers['mid_role'] }}</strong>
                <div class="sign-space"></div>
                <strong id="outMidName">( {{ $signers['mid_name'] !== '' ? $signers['mid_name'] : '........................................' }} )</strong>
            </td>
            <td>
                {{ $signers['right_label'] }}<br><strong id="outRightRole">{{ $signers['right_role'] }}</strong>
                <div class="sign-space"></div>
                <strong id="outRightName">( {{ $signers['right_name'] !== '' ? $signers['right_name'] : '........................................' }} )</strong>
            </td>
        </tr>
    </table>

    <div class="doc-footer-strip">
        <span>Dokumen Resmi Departemen IT PT. Bestari Mulia &bull; BMSnipe-IT</span>
        <span>Dicetak oleh: {{ $printedByName }} &bull; {{ date('d/m/Y H:i') }} WIB</span>
    </div>
</div>

<script>
function toggleSignerEditor() {
    var el = document.getElementById('signerEditorPanel');
    el.style.display = (el.style.display === 'block') ? 'none' : 'block';
}
function syncSignerDom() {
    var dots = '........................................';
    var lr = document.getElementById('inpLeftRole').value.trim();
    var ln = document.getElementById('inpLeftName').value.trim();
    var mr = document.getElementById('inpMidRole').value.trim();
    var mn = document.getElementById('inpMidName').value.trim();
    var rr = document.getElementById('inpRightRole').value.trim();
    var rn = document.getElementById('inpRightName').value.trim();

    document.getElementById('outLeftRole').textContent = lr || 'Staff IT';
    document.getElementById('outLeftName').textContent = '( ' + (ln || dots) + ' )';
    document.getElementById('outMidRole').textContent = mr || 'Unit Head';
    document.getElementById('outMidName').textContent = '( ' + (mn || dots) + ' )';
    document.getElementById('outRightRole').textContent = rr || 'Dept. Head IT / Manajemen';
    document.getElementById('outRightName').textContent = '( ' + (rn || dots) + ' )';
}
</script>

</body>
</html>
