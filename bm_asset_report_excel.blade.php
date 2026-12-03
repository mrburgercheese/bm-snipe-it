<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>BM Aset Report - Rekapitulasi Company &amp; Kategori</title>
<style>
  body { font-family: Calibri, 'Segoe UI', Arial, sans-serif; font-size: 11pt; color: #1e293b; }
  table { border-collapse: collapse; width: 100%; margin-bottom: 22px; }
  .title-main { font-size: 15pt; font-weight: bold; color: #0f172a; padding: 8px 0; }
  .meta-info { font-size: 9.5pt; color: #64748b; padding-bottom: 10px; }
  .kpi-table th { background-color: #0284c7; color: #ffffff; padding: 8px 10px; border: 1px solid #0284c7; text-align: center; }
  .kpi-table td { background-color: #f8fafc; font-weight: bold; padding: 10px; border: 1px solid #cbd5e1; text-align: center; font-size: 12pt; }
  .table-header th { background-color: #0f766e; color: #ffffff; padding: 7px 9px; border: 1px solid #0d9488; text-align: center; }
  .data-table td { padding: 6px 9px; border: 1px solid #cbd5e1; vertical-align: middle; font-size: 10pt; }
  .total-row td { background-color: #f1f5f9; font-weight: bold; border-top: 2px solid #64748b; }
  .section-banner { font-size: 11pt; font-weight: bold; background-color: #e2e8f0; padding: 7px 9px; border: 1px solid #cbd5e1; }
  .text-fmt { mso-number-format: "\@"; }
</style>
</head>
<body>

<table>
    <tr><td class="title-main">PT BESTARI MULIA &mdash; BM ASET REPORT (REKAP COMPANY &amp; KATEGORI)</td></tr>
    <tr><td class="meta-info">Waktu Export: {{ date('d F Y, H:i:s') }} WIB | Periode Audit Create/Delete: {{ $periodLabel }}</td></tr>
</table>

<table class="kpi-table" style="width: 80%;">
    <tr>
        <th>TOTAL ASET AKTIF</th>
        <th>ASET BARU (CREATE)</th>
        <th>ASET DIHAPUS (DELETE)</th>
        <th>DALAM PERBAIKAN</th>
        <th>DIPINJAM</th>
    </tr>
    <tr>
        <td>{{ number_format($grandTotal) }}</td>
        <td>{{ number_format($createdCount) }}</td>
        <td>{{ number_format($deletedCount) }}</td>
        <td>{{ number_format($repairTotal) }}</td>
        <td>{{ number_format($loanTotal) }}</td>
    </tr>
</table>

<table class="data-table">
    <tr><td colspan="{{ 2 + count($categoryNames) }}" class="section-banner">MATRIX PIVOT: COMPANY x KATEGORI</td></tr>
    <tr class="table-header">
        <th>Company</th>
        @foreach ($categoryNames as $catName)
            <th>{{ $catName }}</th>
        @endforeach
        <th>Total</th>
    </tr>
    @foreach ($companyMap as $companyName => $categories)
        @php $cTotal = 0; @endphp
        <tr>
            <td><strong>{{ $companyName }}</strong></td>
            @foreach ($categoryNames as $catName)
                @php $q = (int) ($categories[$catName] ?? 0); $cTotal += $q; @endphp
                <td style="text-align: center;">{{ $q }}</td>
            @endforeach
            <td style="text-align: center;"><strong>{{ $cTotal }}</strong></td>
        </tr>
    @endforeach
    <tr class="total-row">
        <td>Grand Total</td>
        @foreach ($categoryNames as $catName)
            <td style="text-align: center;">{{ (int) ($categoryTotals[$catName] ?? 0) }}</td>
        @endforeach
        <td style="text-align: center;">{{ $grandTotal }}</td>
    </tr>
</table>

<table class="data-table">
    <tr><td colspan="7" class="section-banner">ASET BARU DIBUAT ({{ number_format($createdCount) }})</td></tr>
    <tr class="table-header">
        <th>Tanggal</th><th>Asset</th><th>Tag</th><th>Model</th><th>Serial</th><th>Company</th><th>Kategori</th>
    </tr>
    @foreach ($createdRows as $r)
        @php $it = $r->item; @endphp
        <tr>
            <td>{{ \Carbon\Carbon::parse($r->created_at)->format('Y-m-d H:i:s') }}</td>
            <td>{{ $it ? $it->name : ('Asset #' . $r->item_id) }}</td>
            <td class="text-fmt">{{ ($it && $it->asset_tag) ? $it->asset_tag : '-' }}</td>
            <td>{{ ($it && $it->model) ? $it->model->name : '-' }}</td>
            <td class="text-fmt">{{ ($it && $it->serial) ? $it->serial : '-' }}</td>
            <td>{{ ($it && $it->company) ? $it->company->name : '-' }}</td>
            <td>{{ ($it && $it->model && $it->model->category) ? $it->model->category->name : '-' }}</td>
        </tr>
    @endforeach
</table>

<table class="data-table">
    <tr><td colspan="7" class="section-banner">ASET DIHAPUS ({{ number_format($deletedCount) }})</td></tr>
    <tr class="table-header">
        <th>Tanggal</th><th>Asset</th><th>Tag</th><th>Model</th><th>Serial</th><th>Company</th><th>Kategori</th>
    </tr>
    @foreach ($deletedRows as $r)
        @php $it = $r->item; @endphp
        <tr>
            <td>{{ \Carbon\Carbon::parse($r->created_at)->format('Y-m-d H:i:s') }}</td>
            <td>{{ $it ? $it->name : ('Asset #' . $r->item_id) }}</td>
            <td class="text-fmt">{{ ($it && $it->asset_tag) ? $it->asset_tag : '-' }}</td>
            <td>{{ ($it && $it->model) ? $it->model->name : '-' }}</td>
            <td class="text-fmt">{{ ($it && $it->serial) ? $it->serial : '-' }}</td>
            <td>{{ ($it && $it->company) ? $it->company->name : '-' }}</td>
            <td>{{ ($it && $it->model && $it->model->category) ? $it->model->category->name : '-' }}</td>
        </tr>
    @endforeach
</table>

</body>
</html>
