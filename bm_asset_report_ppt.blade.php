<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>BM Aset Report - PowerPoint 16:9 ({{ $periodLabel }})</title>
    <style>
        html, body { margin:0; padding:0; font-family: Arial, sans-serif; background:#525659; color:#111827; }
        .toolbar { height:48px; background:#111827; color:#fff; display:flex; align-items:center; justify-content:space-between; padding:0 18px; box-sizing:border-box; position:sticky; top:0; z-index:10; }
        .toolbar-title { font-size:14px; font-weight:bold; }
        .toolbar-actions { display:flex; gap:8px; }
        .btn { background:#2271b1; color:#fff; border:0; border-radius:4px; padding:7px 12px; font-size:12px; font-weight:700; cursor:pointer; text-decoration:none; }
        .btn-secondary { background:#646970; }
        .stage { min-height:calc(100vh - 48px); display:flex; flex-direction:column; gap:18px; align-items:center; justify-content:flex-start; padding:22px; box-sizing:border-box; }
        .ppt-page { width:min(1600px, calc(100vw - 44px)); aspect-ratio:16/9; background:#fff; box-shadow:0 20px 45px rgba(0,0,0,0.35); padding:24px 28px; box-sizing:border-box; overflow:hidden; display:flex; flex-direction:column; }
        .header { border-bottom:3px solid #111827; padding-bottom:10px; margin-bottom:12px; display:flex; align-items:center; gap:16px; }
        .logo { width:180px; min-width:180px; }
        .heading { flex:1; text-align:center; }
        .heading h1 { margin:0; font-size:26px; line-height:1.1; text-transform:uppercase; }
        .heading p { margin:5px 0 0; font-size:13.5px; font-weight:bold; color:#374151; }
        .spacer { width:180px; min-width:180px; text-align:right; font-size:11px; color:#475569; }
        .card-grid { display:grid; grid-template-columns:repeat(5, minmax(0,1fr)); gap:12px; margin-bottom:12px; }
        .card { border-radius:10px; padding:12px 14px; border:1px solid #cbd5e1; min-height:82px; box-sizing:border-box; }
        .card span { display:block; font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:.03em; margin-bottom:6px; }
        .card strong { display:block; font-size:26px; line-height:1; color:#0f172a; }
        .card small { display:block; margin-top:5px; color:#475569; font-size:10px; }
        .blue { background:#eff6ff; border-color:#bfdbfe; }
        .red { background:#fff1f0; border-color:#fecaca; }
        .amber { background:#fffbeb; border-color:#fcd34d; }
        .green { background:#ecfdf3; border-color:#86efac; }
        .panel { border:1px solid #cbd5e1; border-radius:10px; padding:12px; background:#fff; box-sizing:border-box; flex:1; min-height:0; display:flex; flex-direction:column; }
        .panel h2 { margin:0 0 8px; font-size:15px; color:#0f172a; }
        .note { margin:0 0 10px; padding:8px 12px; border-left:5px solid #2271b1; background:#eff6ff; color:#1e3a8a; font-size:12px; line-height:1.4; font-weight:700; }
        .ppt-table { width:100%; border-collapse:collapse; font-size:9.5px; table-layout:fixed; }
        .ppt-table th, .ppt-table td { border:1px solid #cbd5e1; padding:4px 3px; text-align:center; vertical-align:middle; word-wrap:break-word; }
        .ppt-table th { background:#f1f5f9; font-size:9px; font-weight:700; }
        .ppt-table td.text-left { text-align:left; font-weight:600; }
        .list-table { width:100%; border-collapse:collapse; font-size:9px; table-layout:fixed; }
        .list-table th, .list-table td { border:1px solid #cbd5e1; padding:4px; text-align:left; vertical-align:top; word-wrap:break-word; line-height:1.25; }
        .list-table th { background:#f8fafc; text-transform:uppercase; }
        .badge-create { display:inline-block; padding:2px 7px; border-radius:999px; background:#eff6ff; color:#1d4ed8; font-weight:700; font-size:8.5px; }
        .badge-delete { display:inline-block; padding:2px 7px; border-radius:999px; background:#fff1f0; color:#b42318; font-weight:700; font-size:8.5px; }
        .detail-summary { display:grid; grid-template-columns:repeat(2, minmax(0,1fr)); gap:10px; margin:0 0 10px; }
        .detail-summary .card { min-height:54px; padding:8px 11px; }
        .detail-summary .card strong { font-size:19px; }
        .detail-summary .meta { grid-column:1 / -1; font-size:12px; font-weight:700; color:#334155; }
        .detail-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; flex:1; min-height:0; }
        .detail-column { border:1px solid #dbe3ea; border-radius:8px; padding:10px; min-height:0; overflow:hidden; }
        .detail-column-head { display:flex; align-items:center; justify-content:space-between; gap:10px; margin:0 0 8px; }
        .detail-column-head strong { font-size:12.5px; color:#0f172a; }
        .detail-column-head span { font-size:11px; color:#64748b; font-weight:700; }
        .footer { margin-top:auto; border-top:1px solid #cbd5e1; padding-top:8px; display:flex; justify-content:space-between; font-size:10px; color:#64748b; font-style:italic; }
        @media print {
            @page { size:landscape; margin:0; }
            body { background:#fff !important; }
            .toolbar { display:none !important; }
            .stage { padding:0 !important; gap:0 !important; }
            .ppt-page { width:100% !important; aspect-ratio:16/9 !important; box-shadow:none !important; page-break-after:always; }
            .ppt-page:last-child { page-break-after:auto; }
            .card, .panel, .ppt-table th, .ppt-table td, .list-table th, .list-table td { -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important; }
        }
    </style>
</head>
<body>
<div class="toolbar no-print">
    <div class="toolbar-title">BM Aset Report &mdash; PowerPoint 16:9</div>
    <div class="toolbar-actions">
        <button class="btn" onclick="window.print()">Download / Print PDF</button>
        <button class="btn btn-secondary" onclick="window.close()">Tutup</button>
    </div>
</div>

<div class="stage">
    @php $pageNo = 1; @endphp

    {{-- Slide 1: Summary Cards + Pivot Company x Kategori --}}
    <section class="ppt-page">
        <div class="header">
            <div class="logo"><strong style="font-size:15px;">PT BESTARI MULIA</strong><br><small style="color:#64748b;">IT Asset Management</small></div>
            <div class="heading">
                <h1>Rekap Asset Snipe-IT</h1>
                <p>Periode: {{ $periodLabel }}</p>
            </div>
            <div class="spacer">BMSnipeIT Native Report</div>
        </div>

        <div class="card-grid">
            <div class="card blue">
                <span>Total Aset</span>
                <strong>{{ number_format($grandTotal) }}</strong>
                <small>Seluruh aset aktif terkap pivot</small>
            </div>
            <div class="card blue">
                <span>Aset Baru Ditambahkan</span>
                <strong>{{ number_format($createdCount) }}</strong>
                <small>Create New pada range tanggal</small>
            </div>
            <div class="card red">
                <span>Aset Dihapus</span>
                <strong>{{ number_format($deletedCount) }}</strong>
                <small>Delete pada range tanggal</small>
            </div>
            <div class="card amber">
                <span>Aset Dalam Perbaikan</span>
                <strong>{{ number_format($repairTotal) }}</strong>
                <small>Status: Asset Dalam Perbaikan</small>
            </div>
            <div class="card green">
                <span>Aset Dipinjam</span>
                <strong>{{ number_format($loanTotal) }}</strong>
                <small>Status: Asset Dipinjamkan</small>
            </div>
        </div>

        <div class="note">
            Data diambil real-time dari database BMSnipe-IT, dipivot per <code>Company</code> dan <code>Kategori</code>. Jika daftar company melebihi 1 slide, pivot dilanjutkan ke halaman berikutnya.
        </div>

        <div class="panel">
            <h2>Company x Kategori</h2>
            <table class="ppt-table">
                <thead>
                    <tr>
                        <th style="width:185px;">Company</th>
                        @foreach ($categoryNames as $catName)
                            <th>{{ $catName }}</th>
                        @endforeach
                        <th style="width:55px;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($companyChunks[0] as $row)
                        <tr>
                            <td class="text-left">{{ $row['company_name'] }}</td>
                            @foreach ($categoryNames as $catName)
                                <td>{{ (int) ($row['categories'][$catName] ?? 0) }}</td>
                            @endforeach
                            <td><strong>{{ (int) $row['total'] }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ 2 + count($categoryNames) }}">Tidak ada data company.</td></tr>
                    @endforelse
                    @if (!empty($companyChunks[0]) && $pivotPageCount === 1)
                        <tr>
                            <td class="text-left"><strong>Grand Total</strong></td>
                            @foreach ($categoryNames as $catName)
                                <td><strong>{{ (int) ($categoryTotals[$catName] ?? 0) }}</strong></td>
                            @endforeach
                            <td><strong>{{ (int) $grandTotal }}</strong></td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="footer">
            <div>Sistem: BMSnipeIT &mdash; PT Bestari Mulia (v1.9.48)</div>
            <div>Waktu Cetak: {{ $printTime }} WIB | Halaman {{ $pageNo++ }}/{{ $slideCount }}</div>
        </div>
    </section>

    {{-- Slide Lanjutan Pivot (Jika Company > 12) --}}
    @for ($pivotIdx = 1; $pivotIdx < $pivotPageCount; $pivotIdx++)
        <section class="ppt-page">
            <div class="header">
                <div class="logo"><strong style="font-size:15px;">PT BESTARI MULIA</strong></div>
                <div class="heading">
                    <h1>Rekap Asset - Lanjutan</h1>
                    <p>Periode: {{ $periodLabel }}</p>
                </div>
                <div class="spacer">Bagian {{ $pivotIdx + 1 }}</div>
            </div>
            <div class="panel">
                <h2>Company x Kategori (Lanjutan)</h2>
                <table class="ppt-table">
                    <thead>
                        <tr>
                            <th style="width:185px;">Company</th>
                            @foreach ($categoryNames as $catName)
                                <th>{{ $catName }}</th>
                            @endforeach
                            <th style="width:55px;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($companyChunks[$pivotIdx] as $row)
                            <tr>
                                <td class="text-left">{{ $row['company_name'] }}</td>
                                @foreach ($categoryNames as $catName)
                                    <td>{{ (int) ($row['categories'][$catName] ?? 0) }}</td>
                                @endforeach
                                <td><strong>{{ (int) $row['total'] }}</strong></td>
                            </tr>
                        @endforeach
                        @if ($pivotIdx === $pivotPageCount - 1)
                            <tr>
                                <td class="text-left"><strong>Grand Total</strong></td>
                                @foreach ($categoryNames as $catName)
                                    <td><strong>{{ (int) ($categoryTotals[$catName] ?? 0) }}</strong></td>
                                @endforeach
                                <td><strong>{{ (int) $grandTotal }}</strong></td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="footer">
                <div>Sistem: BMSnipeIT &mdash; PT Bestari Mulia (v1.9.48)</div>
                <div>Waktu Cetak: {{ $printTime }} WIB | Halaman {{ $pageNo++ }}/{{ $slideCount }}</div>
            </div>
        </section>
    @endfor

    {{-- Slide Detail Create (2 Kolom) --}}
    @foreach ($createdChunks as $idx => $chunkRows)
        @php
            $half = max(1, (int) ceil(count($chunkRows) / 2));
            $col1 = array_slice($chunkRows, 0, $half);
            $col2 = array_slice($chunkRows, $half);
        @endphp
        <section class="ppt-page">
            <div class="header">
                <div class="logo"><strong style="font-size:15px;">PT BESTARI MULIA</strong></div>
                <div class="heading">
                    <h1>Rekap Asset - Detail Create</h1>
                    <p>Periode: {{ $periodLabel }}</p>
                </div>
                <div class="spacer">Create Page {{ $idx + 1 }}</div>
            </div>
            <div class="panel">
                <h2>Asset Baru Dibuat</h2>
                <div class="detail-summary">
                    <div class="card blue"><span>Total Create</span><strong>{{ number_format($createdCount) }}</strong></div>
                    <div class="card green"><span>Page Create</span><strong>{{ $idx + 1 }}</strong></div>
                    <div class="meta">Range: {{ $periodLabel }}</div>
                </div>
                <div class="detail-grid">
                    @foreach ([['Kolom 1', $col1], ['Kolom 2', $col2]] as [$colTitle, $colRows])
                        <div class="detail-column">
                            <div class="detail-column-head">
                                <strong>{{ $colTitle }}</strong>
                                <span>{{ count($colRows) }} item</span>
                            </div>
                            <table class="list-table">
                                <thead>
                                    <tr>
                                        <th style="width:62px;">Tanggal</th>
                                        <th>Asset</th>
                                        <th style="width:68px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($colRows as $r)
                                        @php $it = $r->item; @endphp
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($r->created_at)->format('d/m/y') }}</td>
                                            <td>
                                                <strong>{{ $it ? ($it->name ?: 'Asset #' . $r->item_id) : ('Asset #' . $r->item_id) }}</strong>
                                                @if ($it && !empty($it->asset_tag))
                                                    <br><small>Tag: {{ $it->asset_tag }}</small>
                                                @endif
                                                <br><small>Company: {{ ($it && $it->company) ? $it->company->name : '-' }} | Kat: {{ ($it && $it->model && $it->model->category) ? $it->model->category->name : '-' }}</small>
                                            </td>
                                            <td><span class="badge-create">Create</span></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3">Tidak ada asset baru pada periode ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="footer">
                <div>Sistem: BMSnipeIT &mdash; PT Bestari Mulia (v1.9.48)</div>
                <div>Waktu Cetak: {{ $printTime }} WIB | Halaman {{ $pageNo++ }}/{{ $slideCount }}</div>
            </div>
        </section>
    @endforeach

    {{-- Slide Detail Delete (2 Kolom) --}}
    @foreach ($deletedChunks as $idx => $chunkRows)
        @php
            $half = max(1, (int) ceil(count($chunkRows) / 2));
            $col1 = array_slice($chunkRows, 0, $half);
            $col2 = array_slice($chunkRows, $half);
        @endphp
        <section class="ppt-page">
            <div class="header">
                <div class="logo"><strong style="font-size:15px;">PT BESTARI MULIA</strong></div>
                <div class="heading">
                    <h1>Rekap Asset - Detail Delete</h1>
                    <p>Periode: {{ $periodLabel }}</p>
                </div>
                <div class="spacer">Delete Page {{ $idx + 1 }}</div>
            </div>
            <div class="panel">
                <h2>Asset Dihapus</h2>
                <div class="detail-summary">
                    <div class="card red"><span>Total Delete</span><strong>{{ number_format($deletedCount) }}</strong></div>
                    <div class="card amber"><span>Page Delete</span><strong>{{ $idx + 1 }}</strong></div>
                    <div class="meta">Range: {{ $periodLabel }}</div>
                </div>
                <div class="detail-grid">
                    @foreach ([['Kolom 1', $col1], ['Kolom 2', $col2]] as [$colTitle, $colRows])
                        <div class="detail-column">
                            <div class="detail-column-head">
                                <strong>{{ $colTitle }}</strong>
                                <span>{{ count($colRows) }} item</span>
                            </div>
                            <table class="list-table">
                                <thead>
                                    <tr>
                                        <th style="width:62px;">Tanggal</th>
                                        <th>Asset</th>
                                        <th style="width:68px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($colRows as $r)
                                        @php $it = $r->item; @endphp
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($r->created_at)->format('d/m/y') }}</td>
                                            <td>
                                                <strong>{{ $it ? ($it->name ?: 'Asset #' . $r->item_id) : ('Asset #' . $r->item_id) }}</strong>
                                                @if ($it && !empty($it->asset_tag))
                                                    <br><small>Tag: {{ $it->asset_tag }}</small>
                                                @endif
                                                <br><small>Company: {{ ($it && $it->company) ? $it->company->name : '-' }} | Kat: {{ ($it && $it->model && $it->model->category) ? $it->model->category->name : '-' }}</small>
                                            </td>
                                            <td><span class="badge-delete">Delete</span></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3">Tidak ada asset yang dihapus pada periode ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="footer">
                <div>Sistem: BMSnipeIT &mdash; PT Bestari Mulia (v1.9.48)</div>
                <div>Waktu Cetak: {{ $printTime }} WIB | Halaman {{ $pageNo++ }}/{{ $slideCount }}</div>
            </div>
        </section>
    @endforeach
</div>
</body>
</html>
