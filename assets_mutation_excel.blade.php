<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Rekapitulasi Log Mutasi Aset</title>
<style>
  body { font-family: Calibri, 'Segoe UI', Arial, sans-serif; font-size: 11pt; color: #1e293b; }
  table { border-collapse: collapse; width: 100%; margin-bottom: 25px; }
  .title-main { font-size: 15pt; font-weight: bold; color: #0f172a; text-align: left; padding: 10px 0; }
  .meta-info { font-size: 9.5pt; color: #64748b; padding-bottom: 12px; }
  .kpi-table th { background-color: #0284c7; color: #ffffff; font-weight: bold; padding: 8px 12px; border: 1px solid #0284c7; text-align: center; font-size: 10pt; }
  .kpi-table td { background-color: #f8fafc; font-weight: bold; padding: 10px 12px; border: 1px solid #cbd5e1; text-align: center; font-size: 13pt; }
  .table-header th { background-color: #0f766e; color: #ffffff; font-weight: bold; padding: 8px 10px; border: 1px solid #0d9488; text-align: center; font-size: 10.5pt; }
  .data-table td { padding: 6px 10px; border: 1px solid #cbd5e1; vertical-align: middle; font-size: 10pt; }
  .text-fmt { mso-number-format: "\@"; }
  .text-center { text-align: center; }
  .section-banner { font-size: 11.5pt; font-weight: bold; color: #0f172a; background-color: #e2e8f0; padding: 8px 10px; border: 1px solid #cbd5e1; }
</style>
</head>
<body>

{{-- Header Banner --}}
<table>
    <tr>
        <td colspan="11" class="title-main">PT BESTARI MULIA &mdash; REKAPITULASI LOG MUTASI ASET IT</td>
    </tr>
    <tr>
        <td colspan="11" class="meta-info">
            Waktu Export: {{ date('d F Y, H:i:s') }} WIB &nbsp;|&nbsp;
            Sistem: IT Asset Management Snipe-IT (BMSnipeIT) &nbsp;|&nbsp;
            Filter Aksi: {{ $actionType === 'all' ? 'Semua Aksi' : strtoupper($actionType) }} &nbsp;|&nbsp;
            Filter Kategori: {{ $categoryId === 'all' ? 'Semua Kategori' : 'ID ' . $categoryId }}
            @if(!empty($search)) &nbsp;|&nbsp; Kata Kunci: "{{ $search }}" @endif
            @if(!empty($dateFrom) || !empty($dateTo)) &nbsp;|&nbsp; Periode: {{ $dateFrom ?: 'Awal' }} s/d {{ $dateTo ?: 'Sekarang' }} @endif
        </td>
    </tr>
    <tr><td colspan="11"></td></tr>
</table>

{{-- KPI Summary Boxes --}}
<table class="kpi-table" style="width: 85%;">
    <tr>
        <th>TOTAL TRANSAKSI MUTASI</th>
        <th>KELUAR / SERAH (OUT)</th>
        <th>MASUK / KEMBALI (IN)</th>
        <th>ASET BARU (CREATE)</th>
        <th>HAPUS ASET (DELETE)</th>
    </tr>
    <tr>
        <td style="color: #00c0ef;">{{ number_format($totalLogsCount) }} Transaksi</td>
        <td style="color: #f39c12;">{{ number_format($totalCheckoutCount) }} Unit</td>
        <td style="color: #00a65a;">{{ number_format($totalCheckinCount) }} Unit</td>
        <td style="color: #605ca8;">{{ number_format($totalCreateCount) }} Unit</td>
        <td style="color: #dc2626;">{{ number_format($totalDeleteCount) }} Unit</td>
    </tr>
</table>

<br>

{{-- TABEL RINCIAN LOG MUTASI --}}
<table class="data-table">
    <tr>
        <td colspan="11" class="section-banner">RINCIAN JEJAK AUDIT &amp; MUTASI ASET HARDWARE IT (TOTAL DIEKSPOR: {{ $logs->count() }} BARIS)</td>
    </tr>
    <tr class="table-header">
        <th style="width: 4%;">No</th>
        <th style="width: 13%;">Tanggal &amp; Waktu</th>
        <th style="width: 11%;">Jenis Mutasi</th>
        <th style="width: 11%;">Kategori</th>
        <th style="width: 12%;">Model</th>
        <th style="width: 16%;">Nama Aset</th>
        <th style="width: 10%;">Asset Tag</th>
        <th style="width: 10%;">Serial (S/N)</th>
        <th style="width: 15%;">Target (Penerima / Asal)</th>
        <th style="width: 11%;">Eksekutor / Admin</th>
        <th style="width: 16%;">Catatan / Keperluan</th>
    </tr>
    @php $no = 1; @endphp
    @foreach ($logs as $log)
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

            $actionLabel = $action;
            $actionColor = '#334155';
            if ($action === 'checkout') {
                $actionLabel = 'Keluar / Serah (Out)';
                $actionColor = '#b45309';
            } elseif ($action === 'checkin from') {
                $actionLabel = 'Masuk / Kembali (In)';
                $actionColor = '#15803d';
            } elseif ($action === 'create') {
                $actionLabel = 'Aset Baru (Create)';
                $actionColor = '#1d4ed8';
            } elseif ($action === 'delete') {
                $actionLabel = 'Hapus (Delete)';
                $actionColor = '#b91c1c';
            } elseif ($action === 'restore') {
                $actionLabel = 'Pulihkan (Restore)';
                $actionColor = '#0284c7';
            } elseif ($action === 'update') {
                $actionLabel = 'Penyesuaian (Update)';
                $actionColor = '#0e7490';
            }

            $targetText = '-';
            if ($target instanceof \App\Models\User) {
                $targetText = $target->display_name ?: trim($target->first_name . ' ' . $target->last_name) ?: ($target->username ?: 'User #' . $target->id);
            } elseif ($target instanceof \App\Models\Location) {
                $targetText = '[Lokasi] ' . $target->name;
            } elseif ($target instanceof \App\Models\Asset) {
                $targetText = $target->name . ($target->asset_tag ? ' (#' . $target->asset_tag . ')' : '');
            } elseif ($action === 'checkin from') {
                $targetText = 'Stok IT / Gudang Ready';
            }
        @endphp
        <tr>
            <td class="text-center">{{ $no++ }}</td>
            <td class="text-center">{{ $waktu->format('Y-m-d H:i:s') }}</td>
            <td style="font-weight: bold; color: {{ $actionColor }};">{{ $actionLabel }}</td>
            <td>{{ ($item && $item->model && $item->model->category) ? $item->model->category->name : '-' }}</td>
            <td>{{ ($item && $item->model) ? $item->model->name : '-' }}</td>
            <td><strong>{{ $item ? ($item->name ?: ('Asset #' . $item->id)) : ('Asset #' . $log->item_id) }}</strong></td>
            <td class="text-fmt text-center">{{ ($item && !empty($item->asset_tag)) ? $item->asset_tag : '-' }}</td>
            <td class="text-fmt text-center">{{ ($item && !empty($item->serial)) ? $item->serial : '-' }}</td>
            <td>{{ $targetText }}</td>
            <td>{{ $adminName }}</td>
            <td>{{ !empty($log->note) ? $log->note : '-' }}</td>
        </tr>
    @endforeach
</table>

</body>
</html>
