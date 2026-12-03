<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Mutasi Aset IT - {{ $periodeLabel }}</title>
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/font-awesome.min.css') }}">
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm 12mm 12mm 12mm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 9.5pt;
            color: #1e293b;
            line-height: 1.4;
            background-color: #f1f5f9;
            margin: 0;
            padding: 0;
        }
        .page-container {
            max-width: 1100px;
            margin: 25px auto;
            padding: 30px 35px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border: 1px solid #cbd5e1;
        }
        .header-table {
            width: 100%;
            border-bottom: 3px double #0f172a;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .company-title {
            font-size: 16pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f172a;
        }
        .doc-title {
            font-size: 13pt;
            font-weight: bold;
            color: #0284c7;
            margin-top: 4px;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 18px;
            font-size: 9pt;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            padding: 8px 12px;
        }
        .meta-table td {
            padding: 4px 6px;
        }
        .summary-box-container {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }
        .summary-box {
            flex: 1;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 8px 12px;
            text-align: center;
            background-color: #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        }
        .summary-box .num {
            font-size: 18pt;
            font-weight: 800;
            color: #0284c7;
            line-height: 1.1;
        }
        .summary-box .lbl {
            font-size: 8pt;
            color: #64748b;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 3px;
        }
        table.report-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            font-size: 9pt;
        }
        table.report-data th {
            background-color: #0f766e !important;
            color: #ffffff !important;
            border: 1px solid #0d9488;
            padding: 7px 8px;
            text-align: left;
            font-size: 8.5pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        table.report-data td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            vertical-align: middle;
        }
        table.report-data tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge-act {
            font-weight: bold;
            font-size: 8.5pt;
            padding: 2px 6px;
            border-radius: 3px;
            display: inline-block;
        }
        .act-out { color: #b45309; background-color: #fef3c7; }
        .act-in { color: #15803d; background-color: #dcfce7; }
        .act-new { color: #1d4ed8; background-color: #dbeafe; }
        .act-upd { color: #0e7490; background-color: #cffafe; }
        .act-del { color: #b91c1c; background-color: #fee2e2; }
        .act-rst { color: #0369a1; background-color: #e0f2fe; }

        .signature-table {
            width: 100%;
            margin-top: 35px;
            page-break-inside: avoid;
        }
        .signature-table td {
            width: 33.33%;
            text-align: center;
            vertical-align: top;
            font-size: 9.5pt;
        }
        .sign-space {
            height: 65px;
        }
        .sign-name {
            font-weight: bold;
            text-decoration: underline;
        }
        .sign-title {
            font-size: 8.5pt;
            color: #64748b;
            margin-top: 2px;
        }

        .floating-action-bar {
            position: fixed;
            bottom: 25px;
            right: 25px;
            display: flex;
            gap: 10px;
            z-index: 9999;
            background: rgba(15, 23, 42, 0.9);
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
            transition: all 0.15s ease;
        }
        .btn-action-print { background-color: #0284c7; color: #ffffff; }
        .btn-action-print:hover { background-color: #0369a1; color: #ffffff; }
        .btn-action-excel { background-color: #10b981; color: #ffffff; }
        .btn-action-excel:hover { background-color: #059669; color: #ffffff; }
        .btn-action-back { background-color: #475569; color: #ffffff; }
        .btn-action-back:hover { background-color: #334155; color: #ffffff; }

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
            table.report-data th {
                background-color: #0f766e !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .summary-box {
                border: 1px solid #94a3b8 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .badge-act {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

<div class="floating-action-bar no-print">
    <button onclick="window.print()" class="btn-action btn-action-print" title="Cetak ke Printer atau Simpan PDF">
        <i class="fa fa-print"></i> Cetak / Simpan PDF
    </button>
    <a href="{{ route('custom.assets_mutation', array_merge(request()->all(), ['export' => 'excel'])) }}" class="btn-action btn-action-excel" title="Download Excel">
        <i class="fa fa-file-excel-o"></i> Unduh Excel
    </a>
    <a href="{{ route('custom.assets_mutation', request()->all()) }}" class="btn-action btn-action-back" title="Kembali ke Halaman Log Mutasi Aset">
        <i class="fa fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="page-container">

    {{-- Header Kop Formal --}}
    <table class="header-table">
        <tr>
            <td style="width: 65%; vertical-align: top;">
                <div class="company-title">PT BESTARI MULIA</div>
                <div class="doc-title">LAPORAN MUTASI &amp; DISTRIBUSI ASET HARDWARE IT</div>
                <div style="font-size: 8.5pt; color: #64748b; margin-top: 3px;">
                    Sistem Manajemen Inventaris IT Snipe-IT (BMSnipeIT) &bull; Format Laporan A4 Landscape
                </div>
            </td>
            <td style="width: 35%; text-align: right; font-size: 8.5pt; color: #475569; line-height: 1.5; vertical-align: top;">
                <strong>No. Dokumen:</strong> RPT-IT-AST-{{ date('Ym') }}<br>
                <strong>Tanggal Cetak:</strong> {{ date('d F Y, H:i') }} WIB<br>
                <strong>Dicetak Oleh:</strong> {{ auth()->user() ? (auth()->user()->display_name ?: trim(auth()->user()->first_name . ' ' . auth()->user()->last_name)) : 'Bakhtiyar Sierad (IT Dept)' }}
            </td>
        </tr>
    </table>

    {{-- Meta Informasi Laporan --}}
    <table class="meta-table">
        <tr>
            <td style="width: 14%;"><strong>Periode Transaksi:</strong></td>
            <td style="width: 36%; font-weight: bold; color: #0284c7;">{{ $periodeLabel }}</td>
            <td style="width: 14%;"><strong>Filter Aksi:</strong></td>
            <td style="width: 36%;">
                @if ($actionType === 'all')
                    Semua Jenis Mutasi
                @elseif ($actionType === 'checkout')
                    Keluar / Serah (Out)
                @elseif ($actionType === 'checkin from')
                    Masuk / Kembali (In)
                @elseif ($actionType === 'create')
                    Aset Baru (Create)
                @elseif ($actionType === 'delete')
                    Hapus Aset (Delete)
                @elseif ($actionType === 'restore')
                    Pulihkan Aset (Restore)
                @else
                    {{ strtoupper($actionType) }}
                @endif
            </td>
        </tr>
        <tr>
            <td><strong>Kategori Aset:</strong></td>
            <td>{{ $selectedCategory ? $selectedCategory->name : 'Semua Kategori Aset' }}{{ $selectedCompany ? ' (' . $selectedCompany->name . ')' : '' }}</td>
            <td><strong>Total Transaksi:</strong></td>
            <td style="font-weight: bold; color: #16a34a;">{{ number_format($totalLogsCount) }} Transaksi Mutasi</td>
        </tr>
    </table>

    {{-- Bento KPI Summary Boxes --}}
    <div class="summary-box-container">
        <div class="summary-box" style="border-top: 3px solid #00c0ef;">
            <div class="num" style="color: #00c0ef;">{{ number_format($totalLogsCount) }}</div>
            <div class="lbl">Total Transaksi</div>
        </div>
        <div class="summary-box" style="border-top: 3px solid #f39c12;">
            <div class="num" style="color: #f39c12;">{{ number_format($totalCheckoutCount) }}</div>
            <div class="lbl">Keluar / Serah (Out)</div>
        </div>
        <div class="summary-box" style="border-top: 3px solid #00a65a;">
            <div class="num" style="color: #00a65a;">{{ number_format($totalCheckinCount) }}</div>
            <div class="lbl">Masuk / Kembali (In)</div>
        </div>
        <div class="summary-box" style="border-top: 3px solid #605ca8;">
            <div class="num" style="color: #605ca8;">{{ number_format($totalCreateCount) }}</div>
            <div class="lbl">Aset Baru (Create)</div>
        </div>
        <div class="summary-box" style="border-top: 3px solid #dc2626;">
            <div class="num" style="color: #dc2626;">{{ number_format($totalDeleteCount) }}</div>
            <div class="lbl">Dihapus (Delete)</div>
        </div>
    </div>

    {{-- Data Table --}}
    <table class="report-data">
        <thead>
            <tr>
                <th style="width: 30px; text-align: center;">No</th>
                <th style="width: 95px;">Tanggal &amp; Waktu</th>
                <th style="width: 95px; text-align: center;">Jenis Aksi</th>
                <th style="width: 105px;">Kategori &amp; Model</th>
                <th>Nama Aset &amp; Tag</th>
                <th style="width: 90px; text-align: center;">S/N</th>
                <th>Target (Penerima / Asal)</th>
                <th style="width: 105px;">Eksekutor</th>
                <th style="width: 135px;">Catatan / Keperluan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($logs as $idx => $log)
                @php
                    $waktu = \Carbon\Carbon::parse($log->action_date ?: $log->created_at);
                    $item = $log->item;
                    $target = $log->target;
                    $admin = $log->adminuser;
                    $action = $log->action_type;
                    $adminName = $admin ? ($admin->display_name ?: trim($admin->first_name . ' ' . $admin->last_name)) : 'System';
                    if ($admin && empty($adminName)) {
                        $adminName = $admin->username ?: 'System';
                    }
                @endphp
                <tr>
                    <td style="text-align: center; color: #64748b;">{{ $idx + 1 }}</td>
                    <td>
                        <span style="font-weight: 600;">{{ $waktu->format('d/m/Y') }}</span>
                        <div style="font-size: 8pt; color: #64748b;">{{ $waktu->format('H:i') }} WIB</div>
                    </td>
                    <td style="text-align: center;">
                        @if ($action === 'checkout')
                            <span class="badge-act act-out">Keluar (Out)</span>
                        @elseif ($action === 'checkin from')
                            <span class="badge-act act-in">Masuk (In)</span>
                        @elseif ($action === 'create')
                            <span class="badge-act act-new">Create</span>
                        @elseif ($action === 'delete')
                            <span class="badge-act act-del">Delete</span>
                        @elseif ($action === 'restore')
                            <span class="badge-act act-rst">Restore</span>
                        @elseif ($action === 'update')
                            <span class="badge-act act-upd">Update</span>
                        @else
                            <span class="badge-act">{{ $action }}</span>
                        @endif
                    </td>
                    <td>
                        <div>{{ ($item && $item->model && $item->model->category) ? $item->model->category->name : '-' }}</div>
                        @if ($item && $item->model)
                            <div style="font-size: 8pt; color: #64748b;">{{ $item->model->name }}</div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $item ? ($item->name ?: ('Asset #' . $item->id)) : ('Asset #' . $log->item_id) }}</strong>
                        @if ($item && !empty($item->asset_tag))
                            <div style="font-family: monospace; font-size: 8pt; color: #475569;">[{{ $item->asset_tag }}]</div>
                        @endif
                    </td>
                    <td style="text-align: center; font-family: monospace; font-size: 8.5pt;">
                        {{ ($item && !empty($item->serial)) ? $item->serial : '-' }}
                    </td>
                    <td>
                        @if ($target instanceof \App\Models\User)
                            <div><strong>{{ $target->display_name ?: trim($target->first_name . ' ' . $target->last_name) ?: ($target->username ?: 'User #' . $target->id) }}</strong></div>
                        @elseif ($target instanceof \App\Models\Location)
                            <div><strong>{{ $target->name }}</strong></div>
                            <div style="font-size: 8pt; color: #64748b;">(Lokasi)</div>
                        @elseif ($target instanceof \App\Models\Asset)
                            <div><strong>{{ $target->name }}</strong></div>
                            @if (!empty($target->asset_tag))
                                <div style="font-family: monospace; font-size: 8pt; color: #475569;">[{{ $target->asset_tag }}]</div>
                            @endif
                        @elseif ($action === 'checkin from')
                            <span style="color: #64748b; font-style: italic;">Stok IT / Gudang</span>
                        @else
                            <span style="color: #64748b;">-</span>
                        @endif
                    </td>
                    <td>{{ $adminName }}</td>
                    <td style="font-size: 8.5pt;">{{ !empty($log->note) ? $log->note : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 25px; color: #64748b;">
                        Tidak ada catatan log mutasi aset pada rentang tanggal dan kriteria yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Tanda Tangan Formal --}}
    <table class="signature-table">
        <tr>
            <td>
                <div>Dibuat Oleh:</div>
                <div class="sign-space"></div>
                <div class="sign-name">{{ auth()->user() ? (auth()->user()->display_name ?: trim(auth()->user()->first_name . ' ' . auth()->user()->last_name)) : 'Moh. Zulham Fahmi' }}</div>
                <div class="sign-title">Teknisi / Staff IT Support</div>
            </td>
            <td>
                <div>Diperiksa Oleh:</div>
                <div class="sign-space"></div>
                <div class="sign-name">Bakhtiyar Sierad</div>
                <div class="sign-title">IT Unit Head</div>
            </td>
            <td>
                <div>Mengetahui:</div>
                <div class="sign-space"></div>
                <div class="sign-name">&nbsp;</div>
                <div class="sign-title">Dept Head / Manajer Operasional</div>
            </td>
        </tr>
    </table>

    <div style="margin-top: 25px; border-top: 1px dashed #cbd5e1; padding-top: 8px; font-size: 8pt; color: #94a3b8; display: flex; justify-content: space-between;">
        <span>Dokumen Resmi Departemen IT PT Bestari Mulia &bull; BMSnipeIT</span>
        <span>Dicetak secara otomatis pada {{ date('d/m/Y H:i:s') }} WIB</span>
    </div>

</div>

</body>
</html>
