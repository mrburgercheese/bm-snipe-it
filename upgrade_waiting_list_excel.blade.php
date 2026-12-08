<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Waiting List Upgrade Hardware</title>
<style>
  body { font-family: Calibri, 'Segoe UI', Arial, sans-serif; font-size: 11pt; color: #1e293b; }
  table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
  .title-main { font-size: 14pt; font-weight: bold; color: #0f172a; padding: 8px 0; }
  .meta-info { font-size: 9.5pt; color: #64748b; padding-bottom: 10px; }
  .table-header th { background-color: #0f172a; color: #ffffff; font-weight: bold; padding: 7px 10px; border: 1px solid #334155; text-align: center; font-size: 10pt; }
  .data-table td { padding: 6px 10px; border: 1px solid #cbd5e1; vertical-align: middle; font-size: 10pt; }
  .text-fmt { mso-number-format: "\@"; }
</style>
</head>
<body>

<table>
    <tr>
        <td colspan="10" class="title-main">
            PT BESTARI MULIA &mdash;
            @if ($tab === 'waiting')
                WAITING LIST UPGRADE HARDWARE (AKTIF)
            @elseif ($tab === 'completed')
                RIWAYAT UPGRADE HARDWARE (SELESAI)
            @else
                SNAPSHOT BULANAN UPGRADE HARDWARE (RENCANA VS REALISASI)
            @endif
        </td>
    </tr>
    <tr>
        <td colspan="10" class="meta-info">
            Waktu Export: {{ date('d F Y, H:i:s') }} WIB &nbsp;|&nbsp;
            Waiting List Aktif: {{ $totalWaiting }} &nbsp;|&nbsp;
            High Priority: {{ $highPriority }} &nbsp;|&nbsp;
            Selesai Bulan Ini: {{ $completedThisMonth }} &nbsp;|&nbsp;
            Total Selesai: {{ $totalCompleted }}
        </td>
    </tr>
</table>

@if ($tab === 'snapshots')
<table class="data-table">
    <thead>
        <tr class="table-header">
            <th>No</th>
            <th>Bulan</th>
            <th>Label Sesi</th>
            <th>Total Rencana</th>
            <th>Carry-Over</th>
            <th>Baru</th>
            <th>Berhasil Upgrade</th>
            <th>Sisa Waiting</th>
            <th>Prioritas High</th>
            <th>Capaian (%)</th>
            <th>Waktu Snapshot</th>
            <th>Oleh</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($snapshots as $idx => $snap)
            <tr>
                <td style="text-align: center;">{{ $idx + 1 }}</td>
                <td class="text-fmt">{{ $snap->snapshot_month }}</td>
                <td>{{ $snap->snapshot_label ?? 'Update Progres' }}</td>
                <td style="text-align: center;">{{ $snap->planned_count }}</td>
                <td style="text-align: center;">{{ $snap->carryover_count ?? 0 }}</td>
                <td style="text-align: center;">{{ $snap->new_added_count ?? 0 }}</td>
                <td style="text-align: center;">{{ $snap->completed_count }}</td>
                <td style="text-align: center;">{{ $snap->waiting_count }}</td>
                <td style="text-align: center;">{{ $snap->high_priority_count }}</td>
                <td style="text-align: center;">{{ number_format((float) $snap->completion_rate, 1) }}%</td>
                <td>{{ $snap->captured_at ?: '-' }}</td>
                <td>{{ trim($snap->captured_by_name) ?: 'System' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@else
<table class="data-table">
    <thead>
        <tr class="table-header">
            <th>No</th>
            <th>Tag Aset</th>
            <th>Nama Perangkat</th>
            <th>User</th>
            <th>Perusahaan</th>
            <th>Lokasi</th>
            <th>Jenis Upgrade</th>
            @if ($tab === 'waiting')
                <th>Kondisi Awal</th>
                <th>Prioritas</th>
                <th>Target Upgrade</th>
                <th>Catatan</th>
            @else
                <th>Kondisi Awal</th>
                <th>Kondisi Sesudah</th>
                <th>Tanggal Selesai</th>
                <th>Maintenance ID</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach ($items as $idx => $item)
            @php
                $tKey = $item->upgrade_type ?? 'processor';
                $tLabel = ($upgradeTypes[$tKey]['short'] ?? ucfirst($tKey));
                $bText = trim((string) ($item->display_before ?? $item->spec_before ?? $item->cpu_before ?? '')) ?: '-';
                $aText = trim((string) ($item->display_after ?? $item->spec_after ?? $item->cpu_after ?? '')) ?: ($tKey === 'processor' ? ($item->current_cpu ?: '-') : '-');
            @endphp
            <tr>
                <td style="text-align: center;">{{ $idx + 1 }}</td>
                <td class="text-fmt">{{ $item->asset_tag }}</td>
                <td>{{ $item->asset_name }}</td>
                <td>{{ trim($item->assigned_user) ?: '-' }}</td>
                <td>{{ $item->company_name ?: '-' }}</td>
                <td>{{ $item->location_name ?: '-' }}</td>
                <td>{{ $tLabel }}</td>
                @if ($tab === 'waiting')
                    <td>{{ $bText }}</td>
                    <td style="text-align: center;">{{ strtoupper($item->priority) }}</td>
                    <td>{{ $item->target_upgrade ?: '-' }}</td>
                    <td>{{ $item->notes ?: '-' }}</td>
                @else
                    <td>{{ $bText }}</td>
                    <td>{{ $aText }}</td>
                    <td>{{ $item->completed_at ?: '-' }}</td>
                    <td style="text-align: center;">{{ $item->maintenance_id ? '#' . $item->maintenance_id : '-' }}</td>
                @endif
            </tr>
        @endforeach
    </tbody>
</table>
@endif

</body>
</html>
