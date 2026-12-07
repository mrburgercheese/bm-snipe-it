<div class="table-responsive">
    <table class="table table-striped table-hover table-bordered table-category-report" style="margin-bottom: 0;">
        <thead>
            <tr style="background: #f8fafc; color: #334155;">
                <th style="width: 45px; text-align: center; vertical-align: middle;">#</th>
                <th style="width: 140px; vertical-align: middle;">Asset Tag</th>
                <th style="vertical-align: middle;">Nama Aset</th>
                <th style="width: 140px; vertical-align: middle;">Kategori</th>
                <th style="width: 140px; vertical-align: middle;">Model</th>
                <th style="width: 130px; text-align: center; vertical-align: middle;">Status</th>
                <th style="vertical-align: middle;">Pengguna / Di-Checkout Ke</th>
                <th style="vertical-align: middle;">Lokasi Terkini</th>
                <th style="width: 120px; vertical-align: middle;">IP Address</th>
                <th style="width: 130px; vertical-align: middle;">Perusahaan</th>
                <th style="width: 80px; text-align: center; vertical-align: middle;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assets as $index => $asset)
                <tr>
                    <td style="text-align: center; vertical-align: middle; color: #64748b; font-size: 11.5px;">
                        {{ $assets->firstItem() + $index }}
                    </td>
                    <td style="vertical-align: middle;">
                        <a href="{{ route('hardware.show', $asset->id) }}" class="badge-tag" target="_blank" title="Buka Detail Aset Snipe-IT">
                            <i class="fa fa-barcode fa-fw"></i> {{ $asset->asset_tag }}
                        </a>
                        @if($asset->serial)
                            <div style="font-size: 10.5px; color: #64748b; font-family: monospace; margin-top: 2px;">
                                SN: {{ $asset->serial }}
                            </div>
                        @endif
                    </td>
                    <td style="vertical-align: middle;">
                        <div style="font-weight: 700; color: #1e293b; font-size: 13px;">
                            <a href="{{ route('hardware.show', $asset->id) }}" style="color: #0f172a;" target="_blank">
                                {{ $asset->asset_name ?: '(Tanpa Nama)' }}
                            </a>
                        </div>
                        @if($asset->purchase_cost && $asset->purchase_cost > 0)
                            <div style="font-size: 11px; color: #059669; font-weight: 600; margin-top: 1px;">
                                <i class="fa fa-tag fa-fw"></i> Rp {{ number_format($asset->purchase_cost, 0, ',', '.') }}
                            </div>
                        @endif
                    </td>
                    <td style="vertical-align: middle;">
                        <span class="badge-cat">
                            {{ $asset->category_name }}
                        </span>
                    </td>
                    <td style="vertical-align: middle; color: #334155; font-size: 12px;">
                        {{ $asset->model_name }}
                    </td>
                    <td style="text-align: center; vertical-align: middle;">
                        @if($asset->status_id == 4)
                            <span class="label label-status label-terpasang">
                                <i class="fa fa-check-circle fa-fw"></i> Terpasang
                            </span>
                        @elseif($asset->status_id == 2)
                            <span class="label label-status label-stock">
                                <i class="fa fa-archive fa-fw"></i> Ready Stock
                            </span>
                        @elseif($asset->status_id == 7)
                            <span class="label label-status label-perbaikan">
                                <i class="fa fa-wrench fa-fw"></i> Perbaikan
                            </span>
                        @elseif(in_array($asset->status_id, [3, 8, 16]))
                            <span class="label label-status label-rusak">
                                <i class="fa fa-times-circle fa-fw"></i> {{ $asset->status_name ?: 'Rusak' }}
                            </span>
                        @elseif($asset->status_id == 15)
                            <span class="label label-status label-tool">
                                <i class="fa fa-wrench fa-fw"></i> Tool IT
                            </span>
                        @elseif($asset->status_id == 14)
                            <span class="label label-status label-pinjam">
                                <i class="fa fa-share fa-fw"></i> Dipinjamkan
                            </span>
                        @else
                            <span class="label label-status label-default">
                                {{ $asset->status_name ?: 'Lainnya' }}
                            </span>
                        @endif
                    </td>
                    <td style="vertical-align: middle;">
                        @if($asset->assigned_to_name)
                            <div style="font-weight: 600; color: #1e293b; font-size: 12px; display: inline-flex; align-items: center; gap: 4px;">
                                @if($asset->assigned_type == 'App\\Models\\User')
                                    <i class="fa fa-user fa-fw" style="color: #0284c7;"></i>
                                @else
                                    <i class="fa fa-map-marker fa-fw" style="color: #e11d48;"></i>
                                @endif
                                <span>{{ $asset->assigned_to_name }}</span>
                            </div>
                        @else
                            <span style="color: #94a3b8; font-style: italic; font-size: 11.5px;">(Belum Di-checkout)</span>
                        @endif
                    </td>
                    <td style="vertical-align: middle; color: #475569; font-size: 12px;">
                        @if($asset->location_name)
                            <i class="fa fa-building-o fa-fw" style="color: #64748b;"></i> {{ $asset->location_name }}
                        @else
                            <span style="color: #cbd5e1;">-</span>
                        @endif
                    </td>
                    <td style="vertical-align: middle;">
                        @if($asset->ip_address)
                            <span class="badge-ip">
                                <i class="fa fa-globe fa-fw"></i> {{ $asset->ip_address }}
                            </span>
                        @else
                            <span style="color: #cbd5e1;">-</span>
                        @endif
                    </td>
                    <td style="vertical-align: middle; color: #475569; font-size: 11.5px;">
                        <span class="badge-company">
                            {{ $asset->company_name ?: '-' }}
                        </span>
                    </td>
                    <td style="text-align: center; vertical-align: middle;">
                        <a href="{{ route('hardware.show', $asset->id) }}" class="btn btn-default btn-xs" target="_blank" title="Buka Detail" style="padding: 3px 8px; border-radius: 4px;">
                            <i class="fa fa-external-link"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align: center; padding: 40px 20px;">
                        <div style="font-size: 40px; color: #cbd5e1; margin-bottom: 10px;">
                            <i class="fa fa-folder-open-o"></i>
                        </div>
                        <h4 style="color: #475569; font-weight: 700; margin-bottom: 5px;">Tidak Ada Aset yang Sesuai</h4>
                        <p style="color: #94a3b8; font-size: 13px; max-width: 450px; margin: 0 auto;">
                            Tidak ditemukan aset untuk filter kategori atau parameter yang dipilih. Coba atur ulang filter pencarian Anda.
                        </p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Bar Informasi & Pagination --}}
<div class="row" style="margin-top: 15px; padding: 0 15px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;">
    <div style="font-size: 12.5px; color: #64748b; font-weight: 600; margin-bottom: 10px;">
        @if($assets->total() > 0)
            Menampilkan <span style="color: #0f172a; font-weight: 700;">{{ $assets->firstItem() }}</span> sampai <span style="color: #0f172a; font-weight: 700;">{{ $assets->lastItem() }}</span> dari <span style="color: #0284c7; font-weight: 800;">{{ number_format($assets->total(), 0, ',', '.') }}</span> aset aktif
        @else
            Total: 0 aset ditemukan
        @endif
    </div>
    <div class="pagination-container" style="margin-bottom: 10px;">
        {!! $assets->links() !!}
    </div>
</div>
