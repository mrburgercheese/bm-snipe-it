<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Laporan Agenda Cleaning Hardware Tahunan</title>
<style>
  body { font-family: Calibri, 'Segoe UI', Arial, sans-serif; font-size: 10.5pt; color: #1e293b; }
  table { border-collapse: collapse; width: 100%; margin-bottom: 16px; }
  .title-main { font-size: 14pt; font-weight: bold; color: #0f172a; padding: 6px 0; }
  .meta-info { font-size: 9.5pt; color: #475569; padding-bottom: 8px; }
  .table-header th { background-color: #0f766e; color: #ffffff; font-weight: bold; padding: 7px 9px; border: 1px solid #0d9488; text-align: center; font-size: 10pt; }
  .data-table td { padding: 6px 9px; border: 1px solid #cbd5e1; vertical-align: middle; font-size: 10pt; }
  .text-fmt { mso-number-format: "\@"; }
</style>
</head>
<body>

<table>
    <tr>
        <td colspan="12" class="title-main">
            PT. BESTARI MULIA &mdash; LAPORAN AGENDA CLEANING HARDWARE TAHUNAN &amp; OKR KUARTAL ({{ $tahun }})
        </td>
    </tr>
    <tr>
        <td colspan="12" class="meta-info">
            Mode Filter: {{ $filterMode === 'range' ? "Range Tanggal ({$dateFrom} s/d {$dateTo})" : "Kuartal Target ({$kuartal})" }}
            &nbsp;|&nbsp; Target OKR: {{ number_format($targetOkrPct, 0) }}%
            &nbsp;|&nbsp; Capaian Tahun {{ $tahun }}: {{ $scorecard['annual']['completed'] }}/{{ $scorecard['annual']['total'] }} ({{ number_format($scorecard['annual']['pct'], 1) }}%)
            &nbsp;|&nbsp; Waktu Export: {{ date('d/m/Y H:i') }} WIB
        </td>
    </tr>
</table>

<table class="data-table">
    <thead>
        <tr class="table-header">
            <th>Periode OKR</th>
            <th>Total Target</th>
            <th>Selesai</th>
            <th>On-Time Kuartal</th>
            <th>Lewat Kuartal</th>
            <th>Pending</th>
            <th>Capaian (%)</th>
            <th>Status Target</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($scorecard['quarters'] as $qData)
            <tr>
                <td>{{ $qData['label'] }}</td>
                <td style="text-align:center;">{{ $qData['total'] }}</td>
                <td style="text-align:center;">{{ $qData['completed'] }}</td>
                <td style="text-align:center;">{{ $qData['on_time'] }}</td>
                <td style="text-align:center;">{{ $qData['carry_over'] }}</td>
                <td style="text-align:center;">{{ $qData['pending'] }}</td>
                <td style="text-align:center;">{{ number_format($qData['pct'], 1) }}%</td>
                <td style="text-align:center;">{{ $qData['total'] === 0 ? 'Belum Ada Target' : ($qData['passed'] ? 'Lulus' : 'Berjalan') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<table class="data-table">
    <thead>
        <tr class="table-header">
            <th>No</th>
            <th>Tahun</th>
            <th>Kuartal Target</th>
            <th>Tag Aset</th>
            <th>Nama Perangkat</th>
            <th>Kelompok</th>
            <th>Lokasi</th>
            <th>Perusahaan</th>
            <th>No. Tiket HESK</th>
            <th>Status Tiket HESK</th>
            <th>Tgl Pelaksanaan</th>
            <th>Pelaksana</th>
            <th>Kondisi Akhir</th>
            <th>ID Maintenance Snipe-IT</th>
            <th>Status Cleaning</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($rows as $idx => $r)
            <tr>
                <td style="text-align:center;">{{ $idx + 1 }}</td>
                <td style="text-align:center;">{{ $r->tahun }}</td>
                <td style="text-align:center;">{{ $r->kuartal_target }}</td>
                <td class="text-fmt">{{ $r->asset_tag }}</td>
                <td>{{ $r->asset_name ?: $r->model_name }}</td>
                <td>{{ $groupLabels[$r->device_group] ?? strtoupper($r->device_group) }}</td>
                <td>{{ $r->location_name }}</td>
                <td>{{ $r->company_name ?: '-' }}</td>
                <td class="text-fmt">{{ $r->hesk_trackid ?: '-' }}</td>
                <td>{{ $r->hesk_ticket_status !== null ? ($heskStatusMap[(int) $r->hesk_ticket_status] ?? 'Open') : '-' }}</td>
                <td class="text-fmt">{{ $r->tanggal_pelaksanaan ?: '-' }}</td>
                <td>{{ $r->staf_nama ?: '-' }}</td>
                <td>{{ $r->kondisi }}</td>
                <td style="text-align:center;">{{ $r->maintenance_id ?: '-' }}</td>
                <td style="text-align:center;">{{ $r->status === 'completed' ? 'Selesai' : 'Pending' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
