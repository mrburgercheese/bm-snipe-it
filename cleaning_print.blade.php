<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Checklist Cleaning Panel & Rack - {{ $periodeLabel }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm 12mm 12mm 12mm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 9pt;
            color: #1e293b;
            line-height: 1.35;
            background-color: #f1f5f9;
            margin: 0;
            padding: 0;
        }
        .page-container {
            max-width: 1100px;
            margin: 20px auto;
            padding: 25px 30px;
            background-color: #ffffff;
            border-radius: 6px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border: 1px solid #cbd5e1;
        }
        .header-table {
            width: 100%;
            border-bottom: 3px double #0f172a;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .company-title {
            font-size: 15pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f172a;
        }
        .doc-title {
            font-size: 12pt;
            font-weight: bold;
            color: #0284c7;
            margin-top: 3px;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 15px;
            font-size: 8.5pt;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 6px 10px;
        }
        .meta-table td {
            padding: 3px 6px;
        }
        .summary-box-container {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 15px;
        }
        .summary-box {
            flex: 1;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            padding: 6px 10px;
            text-align: center;
            background-color: #ffffff;
        }
        .summary-box .num {
            font-size: 16pt;
            font-weight: 800;
            color: #0284c7;
            line-height: 1.1;
        }
        .summary-box .lbl {
            font-size: 7.5pt;
            color: #64748b;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 2px;
        }
        table.report-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 8.5pt;
        }
        table.report-data th {
            background-color: #0f766e !important;
            color: #ffffff !important;
            border: 1px solid #0d9488;
            padding: 6px 8px;
            text-align: left;
        }
        table.report-data td {
            border: 1px solid #cbd5e1;
            padding: 5px 8px;
            vertical-align: middle;
        }
        table.report-data tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge-status {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7.5pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-completed {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #86efac;
        }
        .badge-pending {
            background-color: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 25px;
            page-break-before: auto;
        }
        .photo-card {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 10px;
            background: #ffffff;
            break-inside: avoid;
        }
        .photo-card-title {
            font-weight: bold;
            font-size: 8.5pt;
            color: #0f172a;
            margin-bottom: 6px;
            border-bottom: 1px dashed #e2e8f0;
            padding-bottom: 4px;
        }
        .photo-comparison {
            display: flex;
            gap: 10px;
        }
        .photo-box {
            flex: 1;
            text-align: center;
        }
        .photo-box img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
        }
        .photo-lbl {
            font-size: 7.5pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 3px;
        }
        .signature-table {
            width: 80%;
            margin: 25px auto 0 auto;
            page-break-inside: avoid;
        }
        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 0 40px;
        }
        .sign-space {
            height: 60px;
        }
        .sign-name {
            font-weight: bold;
            text-decoration: underline;
            font-size: 9pt;
        }
        .sign-title {
            font-size: 8pt;
            color: #64748b;
        }
        .print-actions {
            max-width: 1100px;
            margin: 15px auto 0 auto;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .btn-print {
            background-color: #0284c7;
            color: #ffffff;
            padding: 8px 16px;
            font-weight: bold;
            font-size: 9pt;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-print:hover {
            background-color: #0369a1;
        }
        @media print {
            body {
                background-color: #ffffff;
            }
            .page-container {
                max-width: 100%;
                margin: 0;
                padding: 0;
                box-shadow: none;
                border: none;
            }
            .print-actions {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="print-actions">
    <button class="btn-print" onclick="window.print();">🖨️ Cetak Dokumen / Simpan PDF</button>
</div>

<div class="page-container">

    {{-- Header Kop Surat --}}
    <table class="header-table">
        <tr>
            <td style="width: 70px; vertical-align: middle;">
                <img src="{{ config('app.url') }}/img/snipe-logo-bug.png" alt="Logo" style="max-height: 48px;" onerror="this.style.display='none'">
            </td>
            <td style="vertical-align: middle;">
                <div class="company-title">PT BESTARI MULIA</div>
                <div class="doc-title">FORM CHECKLIST & LAPORAN PREVENTIF KEBERSIHAN RACK & BOX PANEL JARINGAN</div>
                <div style="font-size: 8pt; color: #64748b; margin-top: 2px;">
                    Departemen Teknologi Informasi (IT) &bull; Gedung Timur Lt. 1 Krian, Sidoarjo
                </div>
            </td>
            <td style="text-align: right; vertical-align: top; font-size: 8pt; color: #64748b;">
                <div>No. Dokumen: <strong>IT-F-MNT-{{ str_replace('-', '', $periode) }}</strong></div>
                <div>Periode: <strong>{{ $periodeLabel }}</strong></div>
                <div>Status Form: <strong>FORM RESMI</strong></div>
            </td>
        </tr>
    </table>

    {{-- Metadata Bar --}}
    <table class="meta-table">
        <tr>
            <td width="15%"><strong>Siklus Pemeliharaan:</strong></td>
            <td width="35%">Bulanan (Monthly Routine Preventive)</td>
            <td width="15%"><strong>Unit Kerja / Dept:</strong></td>
            <td width="35%">Information Technology (IT)</td>
        </tr>
        <tr>
            <td><strong>Lingkup Pekerjaan:</strong></td>
            <td>Pembersihan Box Panel, Kerapian Jalur Kabel, Exhaust Fan, Switch & OTB</td>
            <td><strong>Tanggal Cetak:</strong></td>
            <td>{{ date('d F Y H:i') }} WIB</td>
        </tr>
    </table>

    {{-- Ringkasan Metrik KPI --}}
    <div class="summary-box-container">
        <div class="summary-box">
            <div class="num">{{ $total }}</div>
            <div class="lbl">Total Panel / Rack</div>
        </div>
        <div class="summary-box">
            <div class="num" style="color: #16a34a;">{{ $completed }}</div>
            <div class="lbl">Sudah Dicleaning</div>
        </div>
        <div class="summary-box">
            <div class="num" style="color: #d97706;">{{ $pending }}</div>
            <div class="lbl">Belum Dikerjakan</div>
        </div>
        <div class="summary-box">
            <div class="num" style="color: #7c3aed;">{{ $percentage }}%</div>
            <div class="lbl">Pencapaian Realisasi</div>
        </div>
    </div>

    {{-- Tabel Rekapitulasi Checklist --}}
    <table class="report-data">
        <thead>
            <tr>
                <th style="width: 25px; text-align: center;">No</th>
                <th style="width: 110px;">Tag Aset</th>
                <th>Nama Perangkat / Panel</th>
                <th>Lokasi Fisik</th>
                <th style="width: 80px; text-align: center;">Realisasi</th>
                <th style="width: 50px; text-align: center;">Debu</th>
                <th style="width: 50px; text-align: center;">Kabel</th>
                <th style="width: 50px; text-align: center;">Fan</th>
                <th style="width: 50px; text-align: center;">Alat</th>
                <th style="width: 50px; text-align: center;">LED</th>
                <th style="width: 90px; text-align: center;">Status</th>
                <th>Kondisi & Catatan Temuan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cleanings as $idx => $item)
            <tr>
                <td style="text-align: center;">{{ $idx + 1 }}</td>
                <td style="font-family: monospace; font-weight: bold;">{{ $item->asset_tag }}</td>
                <td>
                    <strong>{{ $item->asset_name }}</strong>
                    <div style="font-size: 7.5pt; color: #64748b;">{{ $item->model_name }}</div>
                </td>
                <td>{{ $item->location_name }}</td>
                <td style="text-align: center; font-size: 8pt;">
                    @if($item->status === 'completed' && $item->tanggal_pelaksanaan)
                        {{ date('d/m/Y', strtotime($item->tanggal_pelaksanaan)) }}
                    @else
                        <span style="color: #94a3b8;">-</span>
                    @endif
                </td>
                <td style="text-align: center; font-weight: bold; color: {{ $item->checklist_debu ? '#16a34a' : '#dc2626' }};">
                    {{ $item->checklist_debu ? 'OK' : '-' }}
                </td>
                <td style="text-align: center; font-weight: bold; color: {{ $item->checklist_kabel ? '#16a34a' : '#dc2626' }};">
                    {{ $item->checklist_kabel ? 'OK' : '-' }}
                </td>
                <td style="text-align: center; font-weight: bold; color: {{ $item->checklist_fan ? '#16a34a' : '#dc2626' }};">
                    {{ $item->checklist_fan ? 'OK' : '-' }}
                </td>
                <td style="text-align: center; font-weight: bold; color: {{ $item->checklist_perangkat ? '#16a34a' : '#dc2626' }};">
                    {{ $item->checklist_perangkat ? 'OK' : '-' }}
                </td>
                <td style="text-align: center; font-weight: bold; color: {{ $item->checklist_led ? '#16a34a' : '#dc2626' }};">
                    {{ $item->checklist_led ? 'OK' : '-' }}
                </td>
                <td style="text-align: center;">
                    @if($item->status === 'completed')
                        <span class="badge-status badge-completed">&#10003; SELESAI</span>
                    @else
                        <span class="badge-status badge-pending">PENDING</span>
                    @endif
                </td>
                <td style="font-size: 8pt;">
                    @if($item->status === 'completed')
                        <strong style="color: #0f172a;">{{ $item->kondisi ?: 'Baik & Bersih' }}</strong>
                        @if($item->catatan)
                            <div style="color: #475569; margin-top: 2px;">{{ $item->catatan }}</div>
                        @endif
                    @else
                        <span style="color: #94a3b8; font-style: italic;">Belum Pengecekan</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="12" style="text-align: center; padding: 15px; color: #64748b;">
                    Tidak ada jadwal cleaning untuk periode ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Lampiran Dokumentasi Foto Before & After --}}
    @php
        $photosList = $cleanings->where('status', 'completed')->filter(function($c) {
            return !empty($c->foto_before) || !empty($c->foto_after);
        });
    @endphp

    @if($photosList->count() > 0)
        <div style="page-break-before: always; margin-top: 20px;"></div>
        <div style="font-weight: 800; font-size: 11pt; color: #0f172a; margin-bottom: 12px; border-bottom: 2px solid #0f766e; padding-bottom: 5px;">
            LAMPIRAN DOKUMENTASI VISUAL (BEFORE & AFTER CLEANING) &bull; PERIODE {{ $periodeLabel }}
        </div>

        <div class="photo-grid">
            @foreach($photosList as $itemPhoto)
            <div class="photo-card">
                <div class="photo-card-title">
                    <span style="font-family: monospace; color: #0284c7;">[{{ $itemPhoto->asset_tag }}]</span> {{ $itemPhoto->asset_name }}
                    <span style="float: right; font-weight: normal; color: #64748b;">{{ $itemPhoto->location_name }}</span>
                </div>
                <div class="photo-comparison">
                    <div class="photo-box">
                        @if($itemPhoto->foto_before)
                            <img src="{{ config('app.url') }}/uploads/cleaning/{{ $itemPhoto->foto_before }}" alt="Before">
                        @else
                            <div style="height: 120px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; font-size: 8pt; color: #94a3b8; border: 1px dashed #cbd5e1; border-radius: 4px;">Foto Before Tidak Ada</div>
                        @endif
                        <div class="photo-lbl" style="color: #d97706;">Kondisi Sebelum (Before)</div>
                    </div>
                    <div class="photo-box">
                        @if($itemPhoto->foto_after)
                            <img src="{{ config('app.url') }}/uploads/cleaning/{{ $itemPhoto->foto_after }}" alt="After">
                        @else
                            <div style="height: 120px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; font-size: 8pt; color: #94a3b8; border: 1px dashed #cbd5e1; border-radius: 4px;">Foto After Tidak Ada</div>
                        @endif
                        <div class="photo-lbl" style="color: #16a34a;">Hasil Sesudah (After)</div>
                    </div>
                </div>
                <div style="font-size: 7.5pt; color: #64748b; margin-top: 4px; display: flex; justify-content: space-between;">
                    <span>Pelaksana: <strong>{{ $itemPhoto->staf_nama ?: '-' }}</strong></span>
                    <span>Tgl: {{ $itemPhoto->tanggal_pelaksanaan ? date('d/m/Y', strtotime($itemPhoto->tanggal_pelaksanaan)) : '-' }}</span>
                </div>
            </div>
            @endforeach
        </div>
    @endif

    {{-- Tanda Tangan Formal (Signature Block - 2 Kolom) --}}
    <table class="signature-table">
        <tr>
            <td>
                <div style="font-weight: bold; color: #334155;">Pelaksana Pemeliharaan:</div>
                <div class="sign-space"></div>
                <div class="sign-name">{{ $defaultStaf ?: 'Moh. Zulham Fahmi' }}</div>
                <div class="sign-title">Teknisi / Staff IT Support</div>
            </td>
            <td>
                <div style="font-weight: bold; color: #334155;">Diperiksa & Disetujui Oleh:</div>
                <div class="sign-space"></div>
                <div class="sign-name">{{ $defaultAtasan ?: 'Bakhtiyar Sierad' }}</div>
                <div class="sign-title">IT Unit Head</div>
            </td>
        </tr>
    </table>

    <div style="margin-top: 25px; border-top: 1px dashed #cbd5e1; padding-top: 8px; font-size: 7.5pt; color: #94a3b8; display: flex; justify-content: space-between;">
        <span>Dokumen Standar Operasional Departemen IT PT Bestari Mulia &bull; BMSnipeIT</span>
        <span>Dicetak otomatis pada {{ date('d/m/Y H:i:s') }} WIB</span>
    </div>

</div>

</body>
</html>
