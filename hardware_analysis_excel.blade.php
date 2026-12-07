<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Analisa Hardware - Pemetaan Processor PC</title>
<style>
  body { font-family: Calibri, 'Segoe UI', Arial, sans-serif; font-size: 11pt; color: #1e293b; }
  table { border-collapse: collapse; width: 100%; margin-bottom: 25px; }
  .title-main { font-size: 15pt; font-weight: bold; color: #0f172a; text-align: left; padding: 10px 0; }
  .meta-info { font-size: 9.5pt; color: #64748b; padding-bottom: 12px; }
  .kpi-table th { background-color: #0284c7; color: #ffffff; font-weight: bold; padding: 8px 12px; border: 1px solid #0284c7; text-align: center; font-size: 10pt; }
  .kpi-table td { background-color: #f8fafc; font-weight: bold; padding: 10px 12px; border: 1px solid #cbd5e1; text-align: center; font-size: 13pt; }
  .table-header th { background-color: #0f766e; color: #ffffff; font-weight: bold; padding: 8px 10px; border: 1px solid #0d9488; text-align: center; font-size: 10.5pt; }
  .data-table td { padding: 6px 10px; border: 1px solid #cbd5e1; vertical-align: middle; font-size: 10pt; }
  .num { mso-number-format: "\#\,\#\#0"; text-align: center; }
  .text-fmt { mso-number-format: "\@"; }
  .text-center { text-align: center; }
  .section-banner { font-size: 11.5pt; font-weight: bold; color: #0f172a; background-color: #e2e8f0; padding: 8px 10px; border: 1px solid #cbd5e1; }
  .badge-pentium { background-color: #fef3c7; color: #b45309; font-weight: bold; }
  .badge-noncore { background-color: #fee2e2; color: #b91c1c; font-weight: bold; }
  .badge-core { background-color: #dcfce7; color: #15803d; font-weight: bold; }
</style>
</head>
<body>

{{-- Header Banner --}}
<table>
    <tr>
        <td colspan="10" class="title-main">PT BESTARI MULIA &mdash; PEMETAAN &amp; ANALISA HARDWARE PROCESSOR PC</td>
    </tr>
    <tr>
        <td colspan="10" class="meta-info">
            Waktu Export: {{ date('d F Y, H:i:s') }} WIB &nbsp;|&nbsp; 
            Sistem: IT Asset Management Snipe-IT (BMSnipeIT) &nbsp;|&nbsp;
            Filter Kategori CPU: {{ strtoupper($cpuType) }} &nbsp;|&nbsp;
            Varian Spesifik: {{ $specificCpu === 'all' ? 'Semua Varian' : $specificCpu }}
            @if(!empty($search)) &nbsp;|&nbsp; Kata Kunci: "{{ $search }}" @endif
        </td>
    </tr>
    <tr><td colspan="10"></td></tr>
</table>

{{-- KPI Summary Boxes --}}
<table class="kpi-table" style="width: 80%;">
    <tr>
        <th>INTEL PENTIUM SERIES</th>
        <th>TOTAL NON-CORE (LEGACY)</th>
        <th>INTEL CORE SERIES (MODERN)</th>
        <th>TOTAL PC DENGAN CPU</th>
    </tr>
    <tr>
        <td style="color: #d97706;">{{ number_format($countPentium) }} Unit</td>
        <td style="color: #ea580c;">{{ number_format($countNonCore) }} Unit</td>
        <td style="color: #059669;">{{ number_format($countCore) }} Unit</td>
        <td style="color: #4f46e5;">{{ number_format($countAllWithCpu) }} Unit</td>
    </tr>
</table>

<br>

{{-- Data Table --}}
<table class="data-table">
    <tr>
        <td colspan="10" class="section-banner">DAFTAR PERANGKAT PC (TOTAL BARIS DIEKSPOR: {{ $assets->count() }} UNIT)</td>
    </tr>
    <tr class="table-header">
        <th style="width: 4%;">No</th>
        <th style="width: 12%;">Tag Aset</th>
        <th style="width: 18%;">Nama Perangkat</th>
        <th style="width: 14%;">Model &amp; Kategori</th>
        <th style="width: 16%;">Pengguna (Assigned To)</th>
        <th style="width: 12%;">Perusahaan</th>
        <th style="width: 12%;">Lokasi</th>
        <th style="width: 18%;">Processor (CPU)</th>
        <th style="width: 14%;">RAM &amp; Storage</th>
        <th style="width: 10%;">Status Aset</th>
    </tr>
    @forelse ($assets as $index => $asset)
        @php
            $cpu = $asset->processor ?: '-';
            $isPentium = stripos($cpu, 'Pentium') !== false;
            $isCeleron = stripos($cpu, 'Celeron') !== false || stripos($cpu, 'Atom') !== false;
            $isCore = stripos($cpu, 'Core') !== false || stripos($cpu, 'i3') !== false || stripos($cpu, 'i5') !== false || stripos($cpu, 'i7') !== false;
            $rowStyle = $isPentium ? 'badge-pentium' : ($isCeleron ? 'badge-noncore' : ($isCore ? 'badge-core' : ''));
        @endphp
        <tr>
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-fmt" style="font-weight: bold; color: #1d4ed8;">{{ $asset->asset_tag }}</td>
            <td>{{ $asset->asset_name ?: '-' }}</td>
            <td>{{ $asset->model_name ?: '-' }} {{ $asset->category_name ? '(' . $asset->category_name . ')' : '' }}</td>
            <td>{{ trim($asset->assigned_user) ?: 'Belum Digunakan' }}</td>
            <td>{{ $asset->company_name ?: '-' }}</td>
            <td>{{ $asset->location_name ?: '-' }}</td>
            <td class="{{ $rowStyle }}">{{ $cpu }}</td>
            <td>
                RAM: {{ $asset->ram_type ?: '-' }} {{ $asset->ram_size ? ' ' . $asset->ram_size : '' }} | 
                Disk: {{ $asset->disk_type ?: '-' }} {{ $asset->disk_size ? ' ' . $asset->disk_size : '' }}
            </td>
            <td class="text-center">{{ $asset->status_name ?: 'Active' }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="10" class="text-center" style="padding: 20px;">Tidak ada data perangkat yang sesuai dengan filter.</td>
        </tr>
    @endforelse
</table>

</body>
</html>
