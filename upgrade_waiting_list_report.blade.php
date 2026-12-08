<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Waiting List &amp; Realisasi Upgrade Hardware - {{ $periodeLabel }}</title>
    <link rel="stylesheet" href="{{ asset('css/dist/all.css') }}">
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm 12mm 12mm 12mm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 9pt;
            color: #1e293b;
            line-height: 1.38;
            background-color: #f1f5f9;
            margin: 0;
            padding: 0;
        }
        .page-container {
            max-width: 1120px;
            margin: 22px auto;
            padding: 26px 32px;
            background-color: #ffffff;
            border-radius: 8px;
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
            font-size: 15.5pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f172a;
        }
        .doc-title {
            font-size: 12pt;
            font-weight: 700;
            color: #0284c7;
            margin-top: 3px;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 14px;
            font-size: 8.5pt;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            padding: 6px 10px;
        }
        .meta-table td {
            padding: 3px 6px;
        }
        .summary-box-container {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }
        .summary-box {
            flex: 1;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 8px 10px;
            text-align: center;
            background-color: #ffffff;
        }
        .summary-box .num {
            font-size: 17pt;
            font-weight: 800;
            line-height: 1.1;
        }
        .summary-box .lbl {
            font-size: 7.5pt;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 3px;
        }
        .type-breakdown {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
            padding: 8px 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 8.5pt;
            align-items: center;
        }
        .type-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 4px;
            font-weight: 700;
            border: 1px solid #cbd5e1;
        }
        .section-heading {
            font-size: 10.5pt;
            font-weight: 800;
            color: #0f172a;
            margin: 16px 0 8px 0;
            padding-left: 8px;
            border-left: 4px solid #0284c7;
            text-transform: uppercase;
        }
        table.report-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
            font-size: 8.5pt;
        }
        table.report-data th {
            background-color: #0f172a !important;
            color: #ffffff !important;
            border: 1px solid #334155;
            padding: 6px 8px;
            text-align: left;
            font-size: 8pt;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        table.report-data.tbl-completed th {
            background-color: #0f766e !important;
            border-color: #0d9488;
        }
        table.report-data td {
            border: 1px solid #cbd5e1;
            padding: 5px 7px;
            vertical-align: top;
        }
        table.report-data tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge-pill {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7.5pt;
            font-weight: 700;
            white-space: nowrap;
        }
        .prio-high { background: #fee2e2; color: #b91c1c; }
        .prio-medium { background: #fef3c7; color: #b45309; }
        .prio-low { background: #e2e8f0; color: #475569; }
        .signature-table {
            width: 100%;
            margin-top: 28px;
            page-break-inside: avoid;
        }
        .signature-table td {
            width: 33.33%;
            text-align: center;
            vertical-align: top;
            font-size: 9pt;
        }
        .sign-space { height: 58px; }
        .sign-name { font-weight: 700; text-decoration: underline; }
        .sign-title { font-size: 8pt; color: #64748b; margin-top: 2px; }

        .floating-action-bar {
            position: fixed;
            bottom: 22px;
            right: 22px;
            display: flex;
            gap: 10px;
            z-index: 9999;
            background: rgba(15, 23, 42, 0.92);
            backdrop-filter: blur(8px);
            padding: 10px 16px;
            border-radius: 50px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }
        .btn-action-print { background-color: #0284c7; color: #fff; }
        .btn-action-excel { background-color: #10b981; color: #fff; }
        .btn-action-back { background-color: #475569; color: #fff; }

        @media print {
            body { background-color: #ffffff; color: #000; }
            .page-container {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                box-shadow: none !important;
            }
            .no-print, .floating-action-bar { display: none !important; }
            table.report-data th,
            .summary-box,
            .badge-pill,
            .type-pill {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

<div class="floating-action-bar no-print">
    <button onclick="window.print()" class="btn-action btn-action-print">
        <i class="fas fa-print"></i> Cetak / Simpan PDF
    </button>
    <a href="{{ route('hardware.upgrade_waiting_list', ['tab' => $scope === 'completed' ? 'completed' : 'waiting', 'upgrade_type' => $upgradeType, 'company_id' => $companyId, 'location_id' => $locationId, 'priority' => $priority, 'search' => $search, 'export' => 'excel']) }}" class="btn-action btn-action-excel">
        <i class="fas fa-file-excel"></i> Unduh Excel
    </a>
    <a href="{{ route('hardware.upgrade_waiting_list', ['tab' => $scope === 'completed' ? 'completed' : 'waiting']) }}" class="btn-action btn-action-back">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="page-container">
    <table class="header-table">
        <tr>
            <td style="width: 65%; vertical-align: top;">
                <div class="company-title">PT BESTARI MULIA</div>
                <div class="doc-title">LAPORAN MANAJEMEN WAITING LIST &amp; REALISASI UPGRADE HARDWARE</div>
                <div style="font-size: 8.5pt; color: #64748b; margin-top: 2px;">
                    Departemen IT Hardware &amp; Infrastruktur &bull; BMSnipe-IT Asset Management &bull; Format A4 Landscape
                </div>
            </td>
            <td style="width: 35%; text-align: right; font-size: 8.5pt; color: #475569; line-height: 1.5; vertical-align: top;">
                <strong>No. Dokumen:</strong> RPT-IT-UPG-{{ date('Ym') }}<br>
                <strong>Tanggal Cetak:</strong> {{ date('d F Y, H:i') }} WIB<br>
                <strong>Dicetak Oleh:</strong> {{ auth()->user() ? (auth()->user()->display_name ?: trim(auth()->user()->first_name . ' ' . auth()->user()->last_name)) : 'Bakhtiyar Sierad (IT Dept)' }}
            </td>
        </tr>
    </table>

    <table class="meta-table">
        <tr>
            <td style="width: 15%;"><strong>Periode Data:</strong></td>
            <td style="width: 35%; font-weight: 700; color: #0284c7;">{{ $periodeLabel }}</td>
            <td style="width: 15%;"><strong>Cakupan Status:</strong></td>
            <td style="width: 35%;">
                @if ($scope === 'both')
                    Gabungan (Waiting Aktif &amp; Realisasi Selesai)
                @elseif ($scope === 'waiting')
                    Hanya Waiting List Aktif
                @else
                    Hanya Realisasi Selesai
                @endif
            </td>
        </tr>
        <tr>
            <td><strong>Perusahaan / Lokasi:</strong></td>
            <td>{{ $selectedCompany }} &bull; {{ $selectedLocation }}</td>
            <td><strong>Jenis Upgrade:</strong></td>
            <td>{{ $upgradeType === 'all' ? 'Semua Jenis Hardware' : ($upgradeTypes[$upgradeType]['label'] ?? $upgradeType) }}</td>
        </tr>
    </table>

    <div class="summary-box-container">
        <div class="summary-box" style="border-top: 3px solid #0284c7;">
            <div class="num" style="color: #0284c7;">{{ number_format($totalAll) }}</div>
            <div class="lbl">Total Unit dalam Laporan</div>
        </div>
        <div class="summary-box" style="border-top: 3px solid #d97706;">
            <div class="num" style="color: #d97706;">{{ number_format($totalWaiting) }}</div>
            <div class="lbl">Waiting List Aktif ({{ $highPriorityCount }} High)</div>
        </div>
        <div class="summary-box" style="border-top: 3px solid #16a34a;">
            <div class="num" style="color: #16a34a;">{{ number_format($totalCompleted) }}</div>
            <div class="lbl">Realisasi Selesai</div>
        </div>
        <div class="summary-box" style="border-top: 3px solid #4f46e5;">
            <div class="num" style="color: #4f46e5;">{{ number_format($completionRate, 1) }}%</div>
            <div class="lbl">Tingkat Penyelesaian</div>
        </div>
    </div>

    <div class="type-breakdown">
        <strong style="color: #334155;">Distribusi per Jenis:</strong>
        @foreach ($upgradeTypes as $k => $meta)
            <span class="type-pill" style="background: {{ $meta['bg'] }}; color: {{ $meta['color'] }}; border-color: {{ $meta['color'] }}44;">
                {{ $meta['short'] }}: {{ $typeCounts[$k] ?? 0 }}
            </span>
        @endforeach
    </div>

    @if (in_array($scope, ['both', 'completed'], true))
        <div class="section-heading" style="border-left-color: #16a34a;">
            Realisasi Upgrade Hardware Selesai ({{ number_format($totalCompleted) }} Unit)
        </div>
        <table class="report-data tbl-completed">
            <thead>
                <tr>
                    <th style="width: 28px; text-align: center;">No</th>
                    <th style="width: 105px;">Tag Aset</th>
                    <th style="width: 155px;">Perangkat &amp; User</th>
                    <th style="width: 130px;">Perusahaan &amp; Lokasi</th>
                    <th style="width: 90px;">Jenis Upgrade</th>
                    <th style="width: 145px;">Kondisi Awal</th>
                    <th style="width: 145px;">Kondisi Sesudah</th>
                    <th style="width: 95px;">Tgl Selesai</th>
                    <th>Catatan / Maintenance</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($completedItems as $idx => $item)
                    @php
                        $tKey = $item->upgrade_type ?? 'processor';
                        $tMeta = $upgradeTypes[$tKey] ?? $upgradeTypes['other'];
                        $bVal = trim((string) ($item->display_before ?? $item->spec_before ?? $item->cpu_before ?? '')) ?: '-';
                        $aVal = trim((string) ($item->display_after ?? $item->spec_after ?? $item->cpu_after ?? '')) ?: ($tKey === 'processor' ? ($item->current_cpu ?: '-') : '-');
                    @endphp
                    <tr>
                        <td style="text-align: center; color: #64748b;">{{ $idx + 1 }}</td>
                        <td style="font-family: monospace; font-weight: 700;">{{ $item->asset_tag }}</td>
                        <td>
                            <strong>{{ $item->asset_name ?: '-' }}</strong>
                            <div style="font-size: 7.5pt; color: #64748b;">{{ trim($item->assigned_user) ?: 'Belum Digunakan' }}</div>
                        </td>
                        <td>
                            <div>{{ $item->company_name ?: '-' }}</div>
                            <div style="font-size: 7.5pt; color: #64748b;">{{ $item->location_name ?: '-' }}</div>
                        </td>
                        <td>
                            <span class="badge-pill" style="background: {{ $tMeta['bg'] }}; color: {{ $tMeta['color'] }};">{{ $tMeta['short'] }}</span>
                        </td>
                        <td>{{ $bVal }}</td>
                        <td style="font-weight: 700; color: #15803d;">{{ $aVal }}</td>
                        <td>
                            <div>{{ $item->completed_at ? \Carbon\Carbon::parse($item->completed_at)->format('d/m/Y') : '-' }}</div>
                            <div style="font-size: 7.5pt; color: #64748b;">{{ trim($item->completed_by_name) ?: 'System' }}</div>
                        </td>
                        <td style="font-size: 8pt;">
                            @if (!empty($item->maintenance_id))
                                <div><strong>Maint #{{ $item->maintenance_id }}</strong></div>
                            @endif
                            <div>{{ $item->notes ?: '-' }}</div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 16px; color: #64748b;">Tidak ada data realisasi upgrade selesai sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    @if (in_array($scope, ['both', 'waiting'], true))
        <div class="section-heading" style="border-left-color: #d97706;">
            Antrean Waiting List Upgrade Aktif ({{ number_format($totalWaiting) }} Unit)
        </div>
        <table class="report-data">
            <thead>
                <tr>
                    <th style="width: 28px; text-align: center;">No</th>
                    <th style="width: 105px;">Tag Aset</th>
                    <th style="width: 155px;">Perangkat &amp; User</th>
                    <th style="width: 130px;">Perusahaan &amp; Lokasi</th>
                    <th style="width: 90px;">Jenis Upgrade</th>
                    <th style="width: 145px;">Kondisi Awal</th>
                    <th style="width: 65px; text-align: center;">Prioritas</th>
                    <th style="width: 140px;">Target Upgrade</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($waitingItems as $idx => $item)
                    @php
                        $tKey = $item->upgrade_type ?? 'processor';
                        $tMeta = $upgradeTypes[$tKey] ?? $upgradeTypes['other'];
                        $bVal = trim((string) ($item->display_before ?? $item->spec_before ?? $item->cpu_before ?? '')) ?: '-';
                        $pClass = $item->priority === 'high' ? 'prio-high' : ($item->priority === 'low' ? 'prio-low' : 'prio-medium');
                    @endphp
                    <tr>
                        <td style="text-align: center; color: #64748b;">{{ $idx + 1 }}</td>
                        <td style="font-family: monospace; font-weight: 700;">{{ $item->asset_tag }}</td>
                        <td>
                            <strong>{{ $item->asset_name ?: '-' }}</strong>
                            <div style="font-size: 7.5pt; color: #64748b;">{{ trim($item->assigned_user) ?: 'Belum Digunakan' }}</div>
                        </td>
                        <td>
                            <div>{{ $item->company_name ?: '-' }}</div>
                            <div style="font-size: 7.5pt; color: #64748b;">{{ $item->location_name ?: '-' }}</div>
                        </td>
                        <td>
                            <span class="badge-pill" style="background: {{ $tMeta['bg'] }}; color: {{ $tMeta['color'] }};">{{ $tMeta['short'] }}</span>
                        </td>
                        <td>{{ $bVal }}</td>
                        <td style="text-align: center;">
                            <span class="badge-pill {{ $pClass }}">{{ strtoupper($item->priority) }}</span>
                        </td>
                        <td>{{ $item->target_upgrade ?: '-' }}</td>
                        <td style="font-size: 8pt;">{{ $item->notes ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 16px; color: #64748b;">Tidak ada antrean Waiting List aktif sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    <table class="signature-table">
        <tr>
            <td>
                <div>Dibuat Oleh:</div>
                <div class="sign-space"></div>
                <div class="sign-name">{{ auth()->user() ? (auth()->user()->display_name ?: trim(auth()->user()->first_name . ' ' . auth()->user()->last_name)) : 'Moh. Zulham Fahmi' }}</div>
                <div class="sign-title">Staff IT Hardware &amp; Support</div>
            </td>
            <td>
                <div>Diperiksa Oleh:</div>
                <div class="sign-space"></div>
                <div class="sign-name">Bakhtiyar Sierad</div>
                <div class="sign-title">Unit Head IT Hardware &amp; Infrastruktur</div>
            </td>
            <td>
                <div>Mengetahui:</div>
                <div class="sign-space"></div>
                <div class="sign-name">&nbsp;</div>
                <div class="sign-title">Dept. Head IT / Manajemen</div>
            </td>
        </tr>
    </table>

    <div style="margin-top: 20px; border-top: 1px dashed #cbd5e1; padding-top: 7px; font-size: 8pt; color: #94a3b8; display: flex; justify-content: space-between;">
        <span>Dokumen Resmi Departemen IT PT Bestari Mulia &bull; BMSnipe-IT</span>
        <span>Dicetak pada {{ date('d/m/Y H:i:s') }} WIB</span>
    </div>
</div>

</body>
</html>
