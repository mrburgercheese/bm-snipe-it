<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Laporan Aset by Category - BMSnipeIT</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11pt; color: #000; }
        .title { font-size: 16pt; font-weight: bold; text-align: center; margin-bottom: 5px; }
        .subtitle { font-size: 12pt; text-align: center; margin-bottom: 15px; color: #333; }
        .meta-table { margin-bottom: 15px; width: 100%; border-collapse: collapse; }
        .meta-table td { padding: 4px 8px; font-size: 10pt; }
        .kpi-table { margin-bottom: 20px; border-collapse: collapse; width: 100%; }
        .kpi-table th { background-color: #0284c7; color: #ffffff; padding: 6px 10px; font-size: 10pt; text-align: center; border: 1px solid #000; }
        .kpi-table td { padding: 6px 10px; font-size: 11pt; font-weight: bold; text-align: center; border: 1px solid #000; background-color: #f8fafc; }
        .data-table { width: 100%; border-collapse: collapse; font-size: 9.5pt; }
        .data-table th { background-color: #1e293b; color: #ffffff; padding: 8px 6px; border: 1px solid #000000; text-align: center; }
        .data-table td { padding: 6px; border: 1px solid #cccccc; vertical-align: middle; }
        .data-table tr:nth-child(even) { background-color: #f8fafc; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .tag { font-family: monospace; font-weight: bold; color: #1d4ed8; }
        .num { mso-number-format:"\#\,\#\#0"; }
        .currency { mso-number-format:"\#\,\#\#0"; }
    </style>
</head>
<body>

    <div class="title">PT BESTARI MULIA — LAPORAN INVENTARIS ASET IT</div>
    <div class="subtitle">Laporan Aset Berdasarkan Kategori (Report by Category)</div>

    <table class="meta-table">
        <tr>
            <td style="width: 140px; font-weight: bold;">Kategori:</td>
            <td>{{ $selectedCategory ? $selectedCategory->name : 'SEMUA KATEGORI (Akumulasi Seluruh Aset)' }}</td>
            <td style="width: 140px; font-weight: bold;">Tanggal Unduh:</td>
            <td>{{ date('d-m-Y H:i:s') }} WIB</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Status Filter:</td>
            <td>{{ strtoupper($statusId ?: 'SEMUA') }}</td>
            <td style="font-weight: bold;">Total Baris Data:</td>
            <td>{{ count($assets) }} Aset</td>
        </tr>
    </table>

    {{-- Ringkasan Metrik KPI --}}
    <table class="kpi-table">
        <tr>
            <th>TOTAL ASET</th>
            <th style="background-color: #059669;">TERPASANG</th>
            <th style="background-color: #0284c7;">READY STOCK</th>
            <th style="background-color: #d97706;">DALAM PERBAIKAN</th>
            <th style="background-color: #e11d48;">RUSAK / KANIBAL</th>
            <th style="background-color: #7c3aed;">TOOL IT & LAINNYA</th>
        </tr>
        <tr>
            <td class="num">{{ $kpiData->total_assets }}</td>
            <td class="num" style="color: #059669;">{{ $kpiData->count_terpasang }}</td>
            <td class="num" style="color: #0284c7;">{{ $kpiData->count_stock }}</td>
            <td class="num" style="color: #d97706;">{{ $kpiData->count_perbaikan }}</td>
            <td class="num" style="color: #e11d48;">{{ $kpiData->count_rusak }}</td>
            <td class="num" style="color: #7c3aed;">{{ $kpiData->count_lainnya }}</td>
        </tr>
    </table>

    {{-- Tabel Data Detail --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th style="width: 130px;">Asset Tag</th>
                <th style="width: 220px;">Nama Aset</th>
                <th style="width: 130px;">Kategori</th>
                <th style="width: 150px;">Model</th>
                <th style="width: 130px;">Serial Number</th>
                <th style="width: 120px;">Status</th>
                <th style="width: 180px;">Pengguna / Checkout Ke</th>
                <th style="width: 180px;">Lokasi Terkini</th>
                <th style="width: 120px;">IP Address</th>
                <th style="width: 140px;">MAC Address</th>
                <th style="width: 160px;">Perusahaan</th>
                <th style="width: 100px;">Tgl Beli</th>
                <th style="width: 120px;">Harga Beli (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assets as $idx => $asset)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="tag">{{ $asset->asset_tag }}</td>
                    <td style="font-weight: bold;">{{ $asset->asset_name ?: '-' }}</td>
                    <td>{{ $asset->category_name }}</td>
                    <td>{{ $asset->model_name }}</td>
                    <td style="font-family: monospace;">{{ $asset->serial ?: '-' }}</td>
                    <td class="text-center">{{ $asset->status_name }}</td>
                    <td>{{ $asset->assigned_to_name ?: '-' }}</td>
                    <td>{{ $asset->location_name ?: '-' }}</td>
                    <td style="font-family: monospace;">{{ $asset->ip_address ?: '-' }}</td>
                    <td style="font-family: monospace;">{{ $asset->mac_address ?: '-' }}</td>
                    <td>{{ $asset->company_name ?: '-' }}</td>
                    <td class="text-center">{{ $asset->purchase_date ? date('d/m/Y', strtotime($asset->purchase_date)) : '-' }}</td>
                    <td class="text-right currency">{{ ($asset->purchase_cost && $asset->purchase_cost > 0) ? $asset->purchase_cost : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
