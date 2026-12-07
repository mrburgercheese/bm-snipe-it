<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Rekapitulasi Stok Komponen</title>
<style>
  body { font-family: Calibri, 'Segoe UI', Arial, sans-serif; font-size: 11pt; color: #1e293b; }
  table { border-collapse: collapse; width: 100%; margin-bottom: 25px; }
  .title-main { font-size: 15pt; font-weight: bold; color: #0f172a; text-align: left; padding: 10px 0; }
  .meta-info { font-size: 9.5pt; color: #64748b; padding-bottom: 12px; }
  .kpi-table th { background-color: #0284c7; color: #ffffff; font-weight: bold; padding: 8px 12px; border: 1px solid #0284c7; text-align: center; font-size: 10pt; }
  .kpi-table td { background-color: #f8fafc; font-weight: bold; padding: 10px 12px; border: 1px solid #cbd5e1; text-align: center; font-size: 13pt; }
  .table-header th { background-color: #0f766e; color: #ffffff; font-weight: bold; padding: 8px 10px; border: 1px solid #0d9488; text-align: center; font-size: 10.5pt; }
  .table-header-alt th { background-color: #1e293b; color: #ffffff; font-weight: bold; padding: 8px 10px; border: 1px solid #334155; text-align: center; font-size: 10.5pt; }
  .data-table td { padding: 6px 10px; border: 1px solid #cbd5e1; vertical-align: middle; font-size: 10.5pt; }
  .num { mso-number-format: "\#\,\#\#0"; text-align: center; }
  .text-center { text-align: center; }
  .badge-ready { background-color: #dcfce7; color: #166534; font-weight: bold; text-align: center; }
  .total-row td { background-color: #f1f5f9; font-weight: bold; border-top: 2px solid #64748b; border-bottom: 2px solid #64748b; }
  .section-banner { font-size: 11.5pt; font-weight: bold; color: #0f172a; background-color: #e2e8f0; padding: 8px 10px; border: 1px solid #cbd5e1; }
</style>
</head>
<body>

{{-- Header Banner --}}
<table>
    <tr>
        <td colspan="6" class="title-main">PT BESTARI MULIA &mdash; REKAPITULASI AKUMULASI STOK KOMPONEN (READY)</td>
    </tr>
    <tr>
        <td colspan="6" class="meta-info">
            Waktu Export: {{ date('d F Y, H:i:s') }} WIB &nbsp;|&nbsp; 
            Sistem: IT Asset Management Snipe-IT (BMSnipeIT) &nbsp;|&nbsp;
            Status: Hanya Menampilkan Stok Tersedia (Ready to Deploy)
        </td>
    </tr>
    <tr><td colspan="6"></td></tr>
</table>

{{-- KPI Summary Boxes --}}
<table class="kpi-table" style="width: 70%;">
    <tr>
        <th>KATEGORI READY</th>
        <th>TOTAL FISIK TERDAFTAR</th>
        <th>TERPAKAI DI ASET</th>
        <th>SISA STOK READY</th>
    </tr>
    <tr>
        <td style="color: #0284c7;">{{ number_format($totalCategoriesCount) }} Kategori</td>
        <td style="color: #605ca8;">{{ number_format($totalQtyAll) }} Unit</td>
        <td style="color: #d97706;">{{ number_format($totalUsedAll) }} Unit</td>
        <td style="color: #16a34a;">{{ number_format($totalRemainingAll) }} Unit</td>
    </tr>
</table>

<br>

{{-- SEKSI 1: TABEL RINGKASAN STOK PER KATEGORI --}}
<table class="data-table">
    <tr>
        <td colspan="6" class="section-banner">BAGIAN 1: REKAPITULASI STOK PER KATEGORI KOMPONEN</td>
    </tr>
    <tr class="table-header">
        <th style="width: 5%;">No</th>
        <th style="width: 35%;">Kategori Komponen</th>
        <th style="width: 15%;">Total Fisik (Unit)</th>
        <th style="width: 15%;">Terpakai (Aset)</th>
        <th style="width: 15%;">Sisa Stok (Ready)</th>
        <th style="width: 15%;">Status</th>
    </tr>
    @php
        $noCat = 1;
    @endphp
    @foreach ($dashboardCategories as $cat)
        @php
            $catTotalQty = $cat->components->sum('qty');
            $catTotalRemaining = $cat->components->sum(function($c) { return $c->numRemaining(); });
            $catTotalUsed = max(0, $catTotalQty - $catTotalRemaining);
        @endphp
        <tr>
            <td class="text-center">{{ $noCat++ }}</td>
            <td><strong>{{ $cat->name }}</strong></td>
            <td class="num">{{ $catTotalQty }}</td>
            <td class="num" style="color: #d97706;">{{ $catTotalUsed }}</td>
            <td class="num" style="color: #16a34a; font-weight: bold;">{{ $catTotalRemaining }}</td>
            <td class="badge-ready">Ready</td>
        </tr>
    @endforeach
    <tr class="total-row">
        <td colspan="2" style="text-align: right; padding-right: 15px;">TOTAL KESELURUHAN:</td>
        <td class="num">{{ $totalQtyAll }}</td>
        <td class="num" style="color: #d97706;">{{ $totalUsedAll }}</td>
        <td class="num" style="color: #16a34a;">{{ $totalRemainingAll }}</td>
        <td class="badge-ready">Ready</td>
    </tr>
</table>

<br><br>

{{-- SEKSI 2: TABEL RINCIAN LENGKAP ITEM KOMPONEN READY --}}
<table class="data-table">
    <tr>
        <td colspan="9" class="section-banner" style="background-color: #e0f2fe; color: #0369a1;">
            BAGIAN 2: RINCIAN LENGKAP SELURUH ITEM KOMPONEN TERSEDIA (SIAP DIPAKAI / DEPLOY)
        </td>
    </tr>
    <tr class="table-header-alt">
        <th style="width: 4%;">No</th>
        <th style="width: 18%;">Kategori</th>
        <th style="width: 26%;">Nama Komponen</th>
        <th style="width: 14%;">Model Number</th>
        <th style="width: 14%;">Nomor Seri (S/N)</th>
        <th style="width: 12%;">Lokasi / Gudang</th>
        <th style="width: 6%;">Total</th>
        <th style="width: 6%;">Sisa Ready</th>
        <th style="width: 8%;">Status</th>
    </tr>
    @php
        $noItem = 1;
    @endphp
    @foreach ($dashboardCategories as $cat)
        @php
            $readyComponents = $cat->components->filter(function($c) { return $c->numRemaining() > 0; })->sortBy('name');
        @endphp
        @foreach ($readyComponents as $component)
            @php
                $cRemaining = $component->numRemaining();
            @endphp
            <tr>
                <td class="text-center">{{ $noItem++ }}</td>
                <td>{{ $cat->name }}</td>
                <td><strong>{{ $component->name }}</strong></td>
                <td>{{ $component->model_number ?: '-' }}</td>
                <td style="mso-number-format: '\@';">{{ $component->serial ?: '-' }}</td>
                <td>{{ $component->location ? $component->location->name : '-' }}</td>
                <td class="num">{{ $component->qty }}</td>
                <td class="num" style="color: #16a34a; font-weight: bold;">{{ $cRemaining }}</td>
                <td class="badge-ready">Ready</td>
            </tr>
        @endforeach
    @endforeach
</table>

</body>
</html>
