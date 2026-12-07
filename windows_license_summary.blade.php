@extends('layouts/default')

{{-- Page title --}}
@section('title')
Rangkuman Lisensi OS — Analisa Distribusi & Kepatuhan Windows
@parent
@stop

{{-- Page header & actions --}}
@section('header_right')
    <a href="{{ route('custom.windows_license_summary.export', request()->all()) }}" class="btn btn-success btn-sm" style="margin-right: 5px; font-weight: 600; border-radius: 6px;">
        <i class="fa fa-file-excel-o fa-fw"></i> Export Excel
    </a>
    <button type="button" class="btn btn-default btn-sm" onclick="window.print()" style="margin-right: 5px; font-weight: 600; border-radius: 6px;">
        <i class="fa fa-print fa-fw"></i> Cetak Laporan
    </button>
    <a href="{{ route('custom.windows_license_summary') }}" class="btn btn-primary btn-sm" style="font-weight: 600; border-radius: 6px;">
        <i class="fa fa-refresh fa-fw"></i> Reset Filter
    </a>
@stop

{{-- Page content --}}
@section('content')

<style>
/* Bento KPI Metric Cards */
.kpi-row {
    margin-left: -8px;
    margin-right: -8px;
}
.kpi-col {
    padding-left: 8px;
    padding-right: 8px;
    margin-bottom: 16px;
}
.kpi-card {
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    background: #ffffff;
    border: 1px solid #e2e8f0;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    overflow: hidden;
    position: relative;
    user-select: none;
    min-height: 92px;
}
.kpi-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}
.kpi-card .card-icon-wrap {
    width: 82px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    color: #ffffff;
    flex-shrink: 0;
}
.kpi-card .card-body-wrap {
    padding: 12px 16px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.kpi-card .card-label {
    font-size: 11px;
    text-transform: uppercase;
    font-weight: 800;
    letter-spacing: 0.6px;
    color: #64748b;
    margin-bottom: 2px;
}
.kpi-card .card-val {
    font-size: 24px;
    font-weight: 800;
    line-height: 1.1;
    color: #0f172a;
}
.kpi-card .card-subtext {
    font-size: 12px;
    font-weight: 600;
    margin-top: 4px;
}

/* Distribution Bars */
.lic-bar-wrap {
    background: #ffffff;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    padding: 20px;
    margin-bottom: 20px;
}
.lic-item {
    margin-bottom: 14px;
}
.lic-item:last-child {
    margin-bottom: 0;
}
.lic-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 6px;
}
.lic-title {
    font-size: 13px;
    font-weight: 700;
    color: #334155;
}
.lic-badge-pct {
    font-size: 12px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 12px;
}
.lic-progress {
    height: 12px;
    border-radius: 6px;
    background: #f1f5f9;
    overflow: hidden;
    margin-bottom: 0;
}

/* Filter Box */
.filter-box {
    background: #ffffff;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    padding: 16px;
    margin-bottom: 20px;
}

/* Table Style */
.table-license {
    border-collapse: separate;
    border-spacing: 0;
    width: 100% !important;
}
.table-license th {
    background: #f8fafc;
    color: #475569;
    font-weight: 700;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 12px 10px !important;
    border-bottom: 2px solid #e2e8f0 !important;
}
.table-license td {
    padding: 10px !important;
    vertical-align: middle !important;
    font-size: 13px;
    border-bottom: 1px solid #f1f5f9;
}
.key-badge {
    font-family: Consolas, monospace;
    font-size: 12px;
    font-weight: 700;
    padding: 3px 6px;
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    color: #0f172a;
}
</style>

<div class="row">
    <div class="col-md-12">

        {{-- 1. KPI Metric Row --}}
        <div class="row kpi-row">
            {{-- Total Komputer --}}
            <div class="col-xs-12 col-sm-6 col-md-3 kpi-col">
                <div class="kpi-card" onclick="window.location='{{ route('custom.windows_license_summary', ['license_type' => 'all']) }}'">
                    <div class="card-icon-wrap" style="background: linear-gradient(135deg, #1e293b, #334155);">
                        <i class="fa fa-desktop"></i>
                    </div>
                    <div class="card-body-wrap">
                        <div class="card-label">Total PC / Laptop</div>
                        <div class="card-val">{{ $totalComputers }} <span style="font-size: 14px; font-weight: normal; color: #64748b;">Unit</span></div>
                        <div class="card-subtext text-muted">Audited & Terdata di Snipe-IT</div>
                    </div>
                </div>
            </div>

            {{-- Lisensi Sah Permanen --}}
            <div class="col-xs-12 col-sm-6 col-md-3 kpi-col">
                <div class="kpi-card">
                    <div class="card-icon-wrap" style="background: linear-gradient(135deg, #059669, #10b981);">
                        <i class="fa fa-shield"></i>
                    </div>
                    <div class="card-body-wrap">
                        <div class="card-label">Permanen Sah (Compliant)</div>
                        <div class="card-val" style="color: #059669;">
                            {{ $compliantCount }} 
                            <span style="font-size: 14px; font-weight: normal; color: #64748b;">({{ $totalComputers > 0 ? round(($compliantCount / $totalComputers) * 100, 1) : 0 }}%)</span>
                        </div>
                        <div class="card-subtext text-success"><i class="fa fa-check-circle"></i> Digital License / OEM / MAK</div>
                    </div>
                </div>
            </div>

            {{-- Volume KMS --}}
            <div class="col-xs-12 col-sm-6 col-md-3 kpi-col">
                <div class="kpi-card">
                    <div class="card-icon-wrap" style="background: linear-gradient(135deg, #0284c7, #38bdf8);">
                        <i class="fa fa-server"></i>
                    </div>
                    <div class="card-body-wrap">
                        <div class="card-label">Volume: KMS Server</div>
                        <div class="card-val" style="color: #0284c7;">
                            {{ $kmsCount }} 
                            <span style="font-size: 14px; font-weight: normal; color: #64748b;">({{ $totalComputers > 0 ? round(($kmsCount / $totalComputers) * 100, 1) : 0 }}%)</span>
                        </div>
                        <div class="card-subtext text-primary"><i class="fa fa-refresh"></i> Siklus 180 Hari Server Lokal</div>
                    </div>
                </div>
            </div>

            {{-- Trial / Belum Teraktivasi --}}
            <div class="col-xs-12 col-sm-6 col-md-3 kpi-col">
                <div class="kpi-card">
                    <div class="card-icon-wrap" style="background: linear-gradient(135deg, #dc2626, #ef4444);">
                        <i class="fa fa-exclamation-triangle"></i>
                    </div>
                    <div class="card-body-wrap">
                        <div class="card-label">Trial / Perlu Aktivasi</div>
                        <div class="card-val" style="color: #dc2626;">
                            {{ $trialCount }} 
                            <span style="font-size: 14px; font-weight: normal; color: #64748b;">({{ $totalComputers > 0 ? round(($trialCount / $totalComputers) * 100, 1) : 0 }}%)</span>
                        </div>
                        <div class="card-subtext text-danger"><i class="fa fa-bell"></i> Prioritas Lisensi Baru</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Visual Persentase & Breakdown --}}
        <div class="row">
            {{-- Sebaran Jenis Lisensi --}}
            <div class="col-md-6">
                <div class="lic-bar-wrap" style="min-height: 280px;">
                    <h4 style="font-weight: 800; color: #0f172a; margin-top: 0; margin-bottom: 16px;">
                        <i class="fa fa-key text-primary"></i> Sebaran Jenis Lisensi OS
                    </h4>
                    @foreach($breakdown as $item)
                    <div class="lic-item">
                        <div class="lic-header">
                            <span class="lic-title">
                                <a href="{{ route('custom.windows_license_summary', ['license_type' => $item['type']]) }}" style="color: inherit; text-decoration: none;">
                                    <i class="fa fa-tag text-muted"></i> {{ $item['type'] }}
                                </a>
                            </span>
                            <span class="lic-badge-pct {{ $item['badge'] }}">
                                {{ $item['count'] }} Unit ({{ $item['percentage'] }}%)
                            </span>
                        </div>
                        <div class="progress lic-progress">
                            <div class="progress-bar progress-bar-{{ $item['color'] }}" role="progressbar" style="width: {{ $item['percentage'] }}%;"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Rangkuman Edisi Windows --}}
            <div class="col-md-6">
                <div class="lic-bar-wrap" style="min-height: 280px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <h4 style="font-weight: 800; color: #0f172a; margin: 0;">
                            <i class="fa fa-windows text-aqua"></i> Rangkuman Edisi Windows Terpasang
                        </h4>
                        @if(count($osBreakdown) > 6)
                        <span class="badge" style="background: #f1f5f9; color: #475569; font-weight: 700; font-size: 11px; border: 1px solid #e2e8f0;">
                            Top 6 dari {{ count($osBreakdown) }} Edisi
                        </span>
                        @endif
                    </div>

                    @foreach($osBreakdown as $idx => $ob)
                    @php
                        $barColor = 'info';
                        if (strpos($ob['name'], '11') !== false) {
                            $barColor = 'success';
                        } elseif (strpos($ob['name'], '10') !== false) {
                            $barColor = 'primary';
                        } elseif (strpos($ob['name'], '7') !== false) {
                            $barColor = 'warning';
                        } elseif (strpos($ob['name'], 'Server') !== false) {
                            $barColor = 'danger';
                        }
                    @endphp

                    @if($idx === 6)
                    <div id="os-breakdown-more" style="display: none; margin-top: 14px;">
                    @endif

                    <div class="lic-item">
                        <div class="lic-header">
                            <span class="lic-title">
                                <a href="{{ route('custom.windows_license_summary', ['os_edition' => $ob['name']]) }}" style="color: inherit; text-decoration: none;">
                                    <i class="fa fa-desktop text-muted"></i> {{ $ob['name'] }}
                                </a>
                            </span>
                            <span class="label bg-gray" style="font-size: 11px; font-weight: 700;">
                                {{ $ob['count'] }} Unit ({{ $ob['percentage'] }}%)
                            </span>
                        </div>
                        <div class="progress lic-progress">
                            <div class="progress-bar progress-bar-{{ $barColor }}" role="progressbar" style="width: {{ $ob['percentage'] }}%;"></div>
                        </div>
                    </div>

                    @if($loop->last && count($osBreakdown) > 6)
                    </div>
                    @endif
                    @endforeach

                    @if(count($osBreakdown) > 6)
                    <div style="text-align: center; margin-top: 15px; border-top: 1px dashed #e2e8f0; padding-top: 12px;">
                        <button type="button" id="btn-toggle-os-more" onclick="toggleOsMore()" class="btn btn-default btn-xs" style="border-radius: 20px; padding: 6px 20px; font-weight: 700; color: #0284c7; border: 1px solid #cbd5e1; background: #f8fafc; transition: all 0.2s ease;">
                            <i class="fa fa-chevron-down fa-fw" id="icon-toggle-os-more"></i> 
                            <span id="text-toggle-os-more">Lihat {{ count($osBreakdown) - 6 }} Edisi Lainnya (Show More)</span>
                        </button>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- 3. Filter Box --}}
        <div class="filter-box">
            <form method="GET" action="{{ route('custom.windows_license_summary') }}" class="form-inline" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center;">
                <div class="form-group">
                    <label style="font-size: 12px; color: #64748b; margin-right: 6px;">Jenis Lisensi:</label>
                    <select name="license_type" class="form-control input-sm" style="border-radius: 6px;">
                        <option value="all">-- Semua Jenis Lisensi --</option>
                        @foreach($licenseTypes as $lt)
                            <option value="{{ $lt }}" {{ $selectedType === $lt ? 'selected' : '' }}>{{ $lt }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label style="font-size: 12px; color: #64748b; margin-right: 6px;">Edisi Windows:</label>
                    <select name="os_edition" class="form-control input-sm" style="border-radius: 6px;">
                        <option value="all">-- Semua Edisi Windows --</option>
                        @foreach($osBreakdown as $ob)
                            <option value="{{ $ob['name'] }}" {{ $selectedOs === $ob['name'] ? 'selected' : '' }}>{{ $ob['name'] }} ({{ $ob['count'] }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label style="font-size: 12px; color: #64748b; margin-right: 6px;">Entitas PT:</label>
                    <select name="company_id" class="form-control input-sm" style="border-radius: 6px;">
                        <option value="all">-- Semua Entitas --</option>
                        @foreach($companies as $c)
                            <option value="{{ $c->id }}" {{ (string)$companyId === (string)$c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label style="font-size: 12px; color: #64748b; margin-right: 6px;">Lokasi:</label>
                    <select name="location_id" class="form-control input-sm" style="border-radius: 6px;">
                        <option value="all">-- Semua Lokasi --</option>
                        @foreach($locations as $l)
                            <option value="{{ $l->id }}" {{ (string)$locationId === (string)$l->id ? 'selected' : '' }}>{{ $l->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <input type="text" name="search" value="{{ $search }}" class="form-control input-sm" placeholder="Cari tag, PC, user, IP..." style="border-radius: 6px; width: 200px;">
                </div>

                <button type="submit" class="btn btn-primary btn-sm" style="border-radius: 6px; font-weight: 600;">
                    <i class="fa fa-filter"></i> Terapkan Filter
                </button>
            </form>
        </div>

        {{-- 4. Detail Table Box --}}
        <div class="box box-primary" style="border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.06); border-top: 3px solid #0284c7;">
            <div class="box-header with-border" style="padding: 16px 20px;">
                <h3 class="box-title" style="font-weight: 800; font-size: 16px; color: #0f172a;">
                    <i class="fa fa-table text-primary"></i> Rincian Aset Komputer & Pengguna Terpasang
                    <span class="badge bg-navy" style="margin-left: 8px;">{{ count($assets) }} Aset Ditampilkan</span>
                </h3>
            </div>
            <div class="box-body table-responsive" style="padding: 10px 20px 20px 20px;">
                <table id="table-license-details" class="table table-hover table-license">
                    <thead>
                        <tr>
                            <th style="width: 40px; text-align: center;">#</th>
                            <th>Tag Aset</th>
                            <th>Nama Komputer</th>
                            <th>Pengguna / Staf</th>
                            <th>Lokasi / PT</th>
                            <th>IP Address</th>
                            <th>Edisi Windows</th>
                            <th>Jenis Lisensi OS</th>
                            <th style="text-align: center;">Partial Key</th>
                            <th style="text-align: center;">Status Kepatuhan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assets as $idx => $a)
                        @php
                            $lic = $a->license_type ?: 'Belum Terdata';
                            $statusBadge = 'bg-yellow';
                            $statusText = 'Belum Audit';
                            if (in_array($lic, ['Retail: Digital License (HWID)', 'OEM:DM (UEFI BIOS Pabrikan)', 'Volume: MAK / GGWA', 'Retail: FPP / ESD (Key Manual)'])) {
                                $statusBadge = 'bg-green';
                                $statusText = 'Sah (Permanen)';
                            } elseif (strpos($lic, 'KMS') !== false) {
                                $statusBadge = 'bg-blue';
                                $statusText = 'KMS (180 Hari)';
                            } elseif (strpos($lic, 'Trial') !== false || strpos($lic, 'Belum Teraktivasi') !== false) {
                                $statusBadge = 'bg-red';
                                $statusText = 'Perlu Aktivasi';
                            }
                        @endphp
                        <tr>
                            <td style="text-align: center; color: #64748b;">{{ $idx + 1 }}</td>
                            <td>
                                <a href="{{ url('hardware/' . $a->id) }}" style="font-weight: 700; color: #0284c7;">
                                    {{ $a->asset_tag }}
                                </a>
                            </td>
                            <td style="font-weight: 600; color: #1e293b;">
                                {{ $a->asset_name ?: '-' }}
                            </td>
                            <td>
                                @if($a->first_name || $a->last_name)
                                    <i class="fa fa-user text-muted fa-fw"></i> <strong>{{ $a->first_name }} {{ $a->last_name }}</strong>
                                    @if($a->username)
                                        <br><small class="text-muted" style="margin-left: 18px;">({{ $a->username }})</small>
                                    @endif
                                @else
                                    <span class="text-muted"><i class="fa fa-user-times fa-fw"></i> <em>Unassigned</em></span>
                                @endif
                            </td>
                            <td>
                                <div><i class="fa fa-map-marker text-muted fa-fw"></i> {{ $a->location_name ?: '-' }}</div>
                                <small class="text-muted" style="margin-left: 18px;">{{ $a->company_name ?: '-' }}</small>
                            </td>
                            <td>
                                <span style="font-family: monospace; font-size: 12px; font-weight: 600;">{{ $a->ip_address ?: '-' }}</span>
                            </td>
                            <td>
                                <small style="font-weight: 600; color: #475569;">{{ $a->os_caption ?: '-' }}</small>
                            </td>
                            <td>
                                @if(strpos($lic, 'Digital') !== false)
                                    <span class="label bg-green" style="font-size: 11px;"><i class="fa fa-check-circle"></i> {{ $lic }}</span>
                                @elseif(strpos($lic, 'KMS') !== false)
                                    <span class="label bg-blue" style="font-size: 11px;"><i class="fa fa-server"></i> {{ $lic }}</span>
                                @elseif(strpos($lic, 'OEM') !== false)
                                    <span class="label bg-purple" style="font-size: 11px;"><i class="fa fa-laptop"></i> {{ $lic }}</span>
                                @elseif(strpos($lic, 'MAK') !== false)
                                    <span class="label bg-aqua" style="font-size: 11px;"><i class="fa fa-key"></i> {{ $lic }}</span>
                                @elseif(strpos($lic, 'Trial') !== false)
                                    <span class="label bg-red" style="font-size: 11px;"><i class="fa fa-exclamation-triangle"></i> {{ $lic }}</span>
                                @else
                                    <span class="label bg-gray" style="font-size: 11px;">{{ $lic }}</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                @if($a->partial_key && $a->partial_key !== '-')
                                    <span class="key-badge" title="5-Digit Partial Key">{{ $a->partial_key }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                <span class="badge {{ $statusBadge }}">{{ $statusText }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted" style="padding: 30px !important;">
                                <i class="fa fa-folder-open-o fa-2x" style="color: #cbd5e1; margin-bottom: 8px;"></i><br>
                                Tidak ada data aset komputer yang sesuai dengan filter.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script>
function toggleOsMore() {
    var more = document.getElementById('os-breakdown-more');
    var icon = document.getElementById('icon-toggle-os-more');
    var text = document.getElementById('text-toggle-os-more');
    var btn = document.getElementById('btn-toggle-os-more');
    if (!more) return;

    if (more.style.display === 'none' || more.style.display === '') {
        more.style.display = 'block';
        if (icon) { icon.className = 'fa fa-chevron-up fa-fw'; }
        if (text) { text.innerText = 'Ciutkan (Show Less)'; }
        if (btn) {
            btn.style.background = '#e0f2fe';
            btn.style.color = '#0369a1';
            btn.style.borderColor = '#7dd3fc';
        }
    } else {
        more.style.display = 'none';
        if (icon) { icon.className = 'fa fa-chevron-down fa-fw'; }
        if (text) { text.innerText = 'Lihat {{ count($osBreakdown) > 6 ? count($osBreakdown) - 6 : 0 }} Edisi Lainnya (Show More)'; }
        if (btn) {
            btn.style.background = '#f8fafc';
            btn.style.color = '#0284c7';
            btn.style.borderColor = '#cbd5e1';
        }
    }
}

$(document).ready(function() {
    if (typeof $.fn.DataTable !== 'undefined') {
        if ($.fn.DataTable.isDataTable('#table-license-details')) {
            $('#table-license-details').DataTable().destroy();
        }
        $('#table-license-details').DataTable({
            "pageLength": 25,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
            "order": [[1, "asc"]],
            "language": {
                "search": "Cari Cepat di Tabel:",
                "lengthMenu": "Tampilkan _MENU_ baris",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ aset",
                "paginate": {
                    "first": "Awal",
                    "last": "Akhir",
                    "next": "Berikutnya",
                    "previous": "Sebelumnya"
                }
            }
        });
    }
});
</script>

@stop
