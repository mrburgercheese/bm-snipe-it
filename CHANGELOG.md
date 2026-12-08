# Changelog

## [1.9.81] - 2026-12-08 09:42
### Penyelarasan Ketebalan Font, Shadow & Kontras CSS (`Layout Ringkas + Visual Solid`)
- **View ([annual_cleaning_index.blade.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/annual_cleaning_index.blade.php))**:
  - Memulihkan ketebalan tipografi (`700/800` pada angka OKR, judul kartu, header tabel, tag aset, kuartal, dan status pill), shadow lembut kartu OKR & tabel, serta kontras warna badge/border sambil mempertahankan tata letak ringkas, tab kelompok terintegrasi, dropdown putih+hover biru, kartu OKR lulus hijau lembut, dan pagination.

## [1.9.80] - 2026-12-08 09:41
### Override CSS `<li>` Dropdown `Laporan & Alat` (Putih Bersih + Hover Biru)
- **View ([annual_cleaning_index.blade.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/annual_cleaning_index.blade.php))**:
  - Menetapkan `background-color: #ffffff !important` secara eksplisit pada elemen `<li>` maupun `<a>` di dalam `ul.dropdown-menu.ac-tools-dropdown` (menghilangkan sisa background coklat bawaan skin Snipe-IT pada item kedua ke bawah) serta efek hover biru lembut (`#eff6ff` / teks `#1d4ed8` di Light Mode dan `#1e3a8a` / `#93c5fd` di Dark Mode).

## [1.9.79] - 2026-12-08 09:40
### Penambahan Warna Hijau Lembut (`.is-passed`) pada Kartu OKR Lulus
- **View ([annual_cleaning_index.blade.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/annual_cleaning_index.blade.php))**:
  - Menambahkan gaya `.ac-okr-card.is-passed` berwarna hijau lembut (`#f0fdf4` / border `#bbf7d0` / progress bar `#16a34a` di Light Mode dan tint hijau transparan di Dark Mode) pada setiap kartu kuartal maupun ringkasan yang sudah mencapai target OKR.

## [1.9.78] - 2026-12-08 09:38
### Perbaikan CSS Dropdown `Laporan & Alat` (Override Skin Bawaan Snipe-IT)
- **View ([annual_cleaning_index.blade.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/annual_cleaning_index.blade.php))**:
  - Menambahkan class `.ac-tools-dropdown` dengan override eksplisit `#ffffff` (Light Mode) dan `#1e293b` (Dark Mode) beserta warna teks & ikon agar tidak tertimpa background coklat bawaan `.content-header .dropdown-menu` Snipe-IT.

## [1.9.77] - 2026-12-08 09:36
### Perampingan UI Dashboard Minimalis, Tab Kelompok Terintegrasi & Pagination (`25/50/100`)
- **Controller ([AnnualCleaningController.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/AnnualCleaningController.php))**:
  - Memisahkan query builder `query` dari `buildFilteredQuery()` agar `index()` mendukung pagination (`25 / 50 / 100` baris, default `25`) sementara scorecard OKR, `printReport()`, dan `exportExcel()` tetap memproses seluruh baris hasil filter secara penuh.
- **View ([annual_cleaning_index.blade.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/annual_cleaning_index.blade.php))**:
  - Menyederhanakan header menjadi 1 tombol utama (**`+ Generate Jadwal`**) + dropdown **`Laporan & Alat`** (*Cetak Laporan A4*, *Export Excel*, *Sync Status HESK*, *View Log*, *Pengaturan OKR*).
  - Merampingkan kartu OKR (flat border tipis, font semibold, tanpa shadow berat), menggabungkan 4 kotak kelompok menjadi tab teks bersih di atas tabel (`.ac-group-tabs`), meringkas Filter Bar jadi 1 baris + tombol toggle **`Lanjutan`**, melembutkan warna/tipografi tabel, serta menambahkan footer pagination.

## [1.9.76] - 2026-12-08 09:32
### Penanda Tangan & Footer Dinamis Laporan Cetak A4 + Normalisasi Data Pelaksana Bot/API
- **Data Cleaning (`st76_bm_annual_cleanings`)**:
  - Menormalisasi `10` baris `Lexa-ZF (Moh Zulham Fahmi)` menjadi `Moh Zulham Fahmi` (`staf_id = 1991`) dan `1` baris `Lexa AI Assistant` (`PBM-SBY-GDT-L01-NVR-155.001`) menjadi `Bakhtiyar Sierad` (`staf_id = 2`) sehingga `remaining_lexa = 0`.
- **Controller & Views ([AnnualCleaningController.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/AnnualCleaningController.php), [annual_cleaning_report.blade.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/annual_cleaning_report.blade.php), [annual_cleaning_index.blade.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/annual_cleaning_index.blade.php))**:
  - Menambahkan filter anti-akun bot (`isBotStaffName`) & pemilihan pelaksana dominan di `printReport()`, dukungan konfigurasi **Default Penanda Tangan Laporan (3 Kolom)** di modal **Pengaturan OKR**, serta panel interaktif **Atur Penanda Tangan & Footer** di toolbar pratinjau cetak A4 (live edit Nama & Jabatan sebelum Print/PDF, tersembunyi saat dicetak) dan footer resmi pencetak.

## [1.9.75] - 2026-12-08 09:29
### Sinkronisasi Dinamis Kartu Atas & Strip Kelompok Hardware Sesuai Filter Aktif
- **Controller & View ([AnnualCleaningController.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/AnnualCleaningController.php), [annual_cleaning_index.blade.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/annual_cleaning_index.blade.php))**:
  - Memperbarui `computeOkrScorecard()` agar kartu `Q1`–`Q4` ikut menyesuaikan filter konteks (Kelompok, PT, Lokasi), kartu ke-5 otomatis menampilkan **Hasil Filter Aktif** (plus catatan pembanding total 1 tahun) saat filter aktif, dan 4 pill kelompok (`CCTV`, `Komputer`, `Printer & Scanner`, `Server & NVR`) dihitung langsung dari baris hasil filter serta dapat diklik sebagai quick-filter.

## [1.9.74] - 2026-12-08 09:26
### Migrasi 168 Data Cleaning 2026 dari BMKB & Dukungan Riwayat Aset Terarsip
- **Controller & View ([AnnualCleaningController.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/AnnualCleaningController.php), [annual_cleaning_index.blade.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/annual_cleaning_index.blade.php))**:
  - Memperbarui `buildFilteredQuery()` dan `computeOkrScorecard()` agar riwayat cleaning aset yang sudah di-soft-delete (`deleted_at != NULL`) tetap tampil utuh dengan badge `Arsip/Deleted`, sementara `pickerAssets()` tetap hanya menawarkan aset aktif.
  - Memperluas query `actionLogs()` (`GET cleaning-tahunan/logs`) agar turut membaca seluruh log `Maintenance` historis tahun `2026` yang tertaut via `maintenance_id` di `st76_bm_annual_cleanings`.
- **Migrasi Data (`bmkb_wp_2tqty.bmui_bm_maintenance_agenda` &rarr; `st76_bm_annual_cleanings`)**:
  - Menyalin dan memetakan seluruh **168 baris** data agenda cleaning 2026 (`164` selesai, `4` pending) dengan `0` data tidak cocok, menautkan **163** record `Maintenance` Snipe-IT eksisting dan **90** tiket HESK (`86` Resolved, `4` In Progress).

## [1.9.73] - 2026-12-08 09:21
### Integrasi Penuh Native `action_logs` Snipe-IT & Tombol `View Log` (Zero Double-Log)
- **Controller & Routes ([AnnualCleaningController.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/AnnualCleaningController.php), [web.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/web.php))**:
  - Menambahkan `recordSnipeitActionLog()` yang mencatat aktivitas penjadwalan, pembuatan tiket HESK, perubahan kuartal, reset, dan hapus jadwal langsung ke tabel native `st76_action_logs` Snipe-IT (`action_source = 'annual_cleaning'`), melengkapi log `Maintenance` yang sudah otomatis dicatat `MaintenanceObserver`.
  - Menambahkan endpoint `GET cleaning-tahunan/logs` (`actionLogs`) yang membaca tunggal dari `st76_action_logs` tanpa membuat tabel log terpisah.
- **View ([annual_cleaning_index.blade.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/annual_cleaning_index.blade.php))**:
  - Menambahkan tombol **`View Log`** di header dan modal `#cleaningLogsModal` lengkap dengan filter tahun serta pencarian aset/catatan/pelaku.

## [1.9.72] - 2026-12-08 09:19
### Dukungan Tahun Agenda Dinamis (`date('Y') - 1` s/d `date('Y') + 5` & Bebas hingga `2099+`)
- **Controller & View ([AnnualCleaningController.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/AnnualCleaningController.php), [annual_cleaning_index.blade.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/annual_cleaning_index.blade.php))**:
  - Menghapus batas statis `2024–2035` menjadi rentang dinamis `2020` s/d `max(2099, date('Y') + 20)`.
  - Dropdown filter **Tahun Agenda** otomatis menampilkan `date('Y') - 1` hingga `date('Y') + 5` (saat ini `2025`–`2031`, otomatis bergeser mengikuti tahun kalender) ditambah seluruh tahun historis/mendatang yang tercatat di database.

## [1.9.71] - 2026-12-08 09:18
### Hardening Cache Permission & Verifikasi Menyeluruh Fitur `Cleaning Tahunan`
- **Controller ([AnnualCleaningController.php](file:///j:/AI-BM-Workspace/Ai-Project/WP_bmsnipeit/AnnualCleaningController.php))**:
  - Membungkus `Cache::remember('bm_annual_clean_hesk_meta_v1', ...)` dengan blok `try/catch` fallback sehingga jika terjadi kendala izin file cache di `storage/framework/cache`, filter tahun maupun halaman utama tidak memicu HTTP 500.
- **Deployment Script ([deploy_bmsnipeit.py](file:///j:/AI-BM-Workspace/scripts/deployment/deploy_bmsnipeit.py))**:
  - Menjalankan `php artisan optimize:clear` sebagai user `bmsnipeit` (`su -s /bin/bash bmsnipeit`) dan memastikan `chown -R bmsnipeit:bmsnipeit storage bootstrap/cache` agar file cache tidak pernah dimiliki `root`.

## [1.9.70] - 2026-12-08 09:15
### Modul Agenda Tahunan Cleaning Hardware (`CCTV`, `Komputer`, `Printer`, `Server`) + OKR Kuartal & Integrasi HESK ITSM
- **Service Integrasi ITSM (`BmHeskTicketingService.php`)**:
  - Menambahkan koneksi langsung ke database HESK (`helpdesk` via `.env` `HESK_DB_*`), pembacaan dinamis `hesk_categories`, `hesk_custom_fields` (`use = '1'`), dan `hesk_users`.
  - Memetakan otomatis seluruh field aktif ITSM (`custom1` Departemen, `custom2` PT, `custom3` `HARDWARE`, `custom4` Ext/Phone, `custom5` Cabang, `custom6` IP Perangkat, `custom7` Subkategori Hardware) saat pembuatan tiket (`trackid` Base32 `XXX-XXX-XXXX`, `due_date`, `message_html`, `history`).
  - Menyediakan fungsi `replyAndResolveTicket()` (insert `hesk_replies`, update `hesk_tickets.status = 3`, `closedat`, `closedby`, `firstreply`, counter replies, dan log `history` native sesuai Rule 40) serta `fetchTicketStatuses()` (read-only anti infinite loop).
- **Database & Controller (`AnnualCleaningController.php`, `web.php`, `default.blade.php`)**:
  - Membuat tabel mandiri `st76_bm_annual_cleanings` (`UNIQUE KEY (tahun, asset_id)`) dan `st76_bm_annual_cleaning_settings` (target % OKR & mapping kategori).
  - Menambahkan 13 rute `/cleaning-tahunan*` beserta submenu **Cleaning Tahunan (OKR)** di sidebar **Audit & Pemeliharaan**.
  - Membangun Device Picker berfilter (CCTV, Komputer, Printer/Scanner, Server/NVR + PT/Lokasi/Status), Preview Konfirmasi Batch sebelum insert tiket HESK, locking `Cache::lock()` + guard idempotency (`hesk_trackid`, `hesk_reply_id`, `maintenance_id`), sinkronisasi otomatis ke native `Maintenance` Snipe-IT (`supplier_id = 2`, Rule 23 & Rule 40), serta pengaturan target OKR & pemetaan kategori.
- **Views & Laporan (`annual_cleaning_index.blade.php`, `annual_cleaning_report.blade.php`, `annual_cleaning_excel.blade.php`)**:
  - Scorecard interaktif OKR `Q1`–`Q4` & Akumulasi 1 Tahun, filter dual-mode (`Target Kuartal (OKR)` & `Range Tanggal`), form realisasi checklist spesifik kategori + draft balasan tiket HESK yang bisa diedit, cetak laporan formal A4 Landscape (dengan blok TTD 3 pihak, bebas kata terlarang Rule 44), dan ekspor Excel `.xls`.

## [1.9.69] - 2026-12-08 08:55
### Penambahan Fitur `Generate Report` A4 Landscape pada `Waiting List Upgrade Hardware`
- **Route & Controller (`web.php`, `HardwareAnalisaController.php`)**:
  - Menambahkan rute `GET analisa/upgrade-waiting-list/report` (`upgradeWaitingListReport`) dengan filter cakupan (`both`, `waiting`, `completed`), jenis upgrade, perusahaan, lokasi, serta preset periode (`all`, `this_month`, `last_month`, `this_year`, `custom`).
- **View & Modal (`upgrade_waiting_list.blade.php`, `upgrade_waiting_list_report.blade.php`)**:
  - Menambahkan tombol **`Generate Report`** dan modal `#wlReportModal` untuk konfigurasi pratinjau laporan.
  - Membangun template cetak formal A4 Landscape (`upgrade_waiting_list_report.blade.php`) lengkap dengan Kop PT Bestari Mulia, KPI summary, distribusi per jenis upgrade, tabel terpisah Realisasi Selesai & Antrean Waiting List Aktif, floating print/PDF/Excel toolbar, serta blok tanda tangan 3 pihak (`Staff IT`, `Unit Head IT`, `Dept. Head IT / Manajemen`).

## [1.9.68] - 2026-12-08 08:46
### Mode Informasi & Toggle Edit Pensil (`View-First`) pada `Waiting List Upgrade Hardware`
- **View (`upgrade_waiting_list.blade.php`)**:
  - Mengubah kolom **Kondisi Awal**, **Prioritas**, **Target Upgrade**, dan **Catatan** di tab *Waiting List Aktif* agar tampil sebagai teks/badge informasi bersih secara default (tanpa kotak input dan tanpa tombol *Save* permanen).
  - Menambahkan tombol pensil (`.wl-btn-edit`) untuk mengaktifkan mode edit per baris (`is-editing`), menampilkan input inline + tombol **Save** & **Batal**, lalu kembali ke mode informasi setelah disimpan tanpa *reload* halaman.
- **Controller (`HardwareAnalisaController.php`)**:
  - Memperbarui `updateWaitingListItem()` agar turut mendukung pembaruan `spec_before` / `cpu_before` selain `priority`, `target_upgrade`, dan `notes`.

## [1.9.67] - 2026-12-08 08:41
### Penetapan Default Tampilan `Light Mode` (Tetap Mendukung Toggle `Dark Mode` Manual)
- **Layout (`default.blade.php`)**:
  - Menghapus fallback otomatis `prefers-color-scheme: dark` pada `calculateSettingAsThemeString()` sehingga default BMSnipe-IT selalu **Light Mode** meskipun OS/browser pengguna memakai tema gelap.
  - Menambahkan reset satu kali `bm_light_default_v1` pada `localStorage` agar browser yang sebelumnya menyimpan `theme = "dark"` kembali ke **Light Mode** secara otomatis, sementara tombol toggle manual (`[data-theme-toggle]`) tetap berfungsi bila pengguna ingin beralih ke **Dark Mode**.

## [1.9.66] - 2026-12-08 08:36
### Ekspansi `Waiting List Upgrade Hardware` (Dukungan Multi-Perangkat & Disk NVR via Modal)
- **Database (`st76_bm_upgrade_waiting_list`)**:
  - Menambahkan kolom `upgrade_type` (`processor`, `disk`, `ram`, `network`, `other`, default `'processor'`), `spec_before`, `spec_after`, dan index `idx_wl_asset_type_status` (`asset_id`, `upgrade_type`, `status`) agar satu aset dapat mengantre lebih dari satu jenis upgrade tanpa duplikasi pada jenis yang sama.
- **Backend (`HardwareAnalisaController.php`, `AssetObserver.php`, `web.php`)**:
  - Menambahkan endpoint pencarian aset aktif lintas seluruh kategori (`GET analisa/upgrade-waiting-list/search-assets`) beserta auto-ekstraksi spesifikasi custom field Snipe-IT (`resolveAssetSpecForUpgradeType`).
  - Memperbarui `addToWaitingList()` untuk mendukung input manual per jenis upgrade dan pencegahan duplikasi berbasis `(asset_id, upgrade_type)`.
  - Menambahkan `completeWaitingListItem()` (`POST analisa/upgrade-waiting-list/{id}/complete`) untuk menyelesaikan item secara manual dengan input `spec_after`, catatan penyelesaian, dan opsi pencatatan otomatis ke Maintenance Snipe-IT (`supplier_id = 2`, tipe `Upgrade`).
  - Membatasi `AssetObserver::handleUpgradeWaitingList()` khusus pada `upgrade_type = 'processor'` serta memperbarui `hardwareAnalysis()`, `storeMonthlyUpgradeSnapshot()`, dan filter `upgrade_type`.
- **Views (`upgrade_waiting_list.blade.php`, `upgrade_waiting_list_excel.blade.php`)**:
  - Menambahkan tombol & popup modal **`+ Tambah Perangkat`** (live search NVR/Server/Switch/PC/dll.), filter **Jenis Upgrade**, badge kategori upgrade, tombol & modal **`Selesai`**, dukungan penuh Dark Mode modal, serta pembaruan kolom rincian Snapshot Bulanan dan Export Excel.

## [1.9.65] - 2026-12-07 17:02
### Perbaikan Icon FontAwesome 6 pada Menu & Halaman `Konfirmasi FPB Maintenance`
- **Views (`default.blade.php`, `fpb_maintenance_index.blade.php`)**:
  - Mengganti class icon legacy FA4 (`fa-file-text-o`, `fa-clock-o`, `fa-check-square-o`, `fa-sticky-note-o`, `fa-money`) yang tidak ter-render di FontAwesome 6 Snipe-IT menjadi class FA6 resmi (`fas fa-clipboard-check`, `far fa-clock`, `fas fa-check-square`, `fas fa-sticky-note`, `fas fa-money-bill-wave`).

## [1.9.64] - 2026-12-07 16:48
### Modul Konfirmasi FPB Maintenance (Lotus IMAP & Domino &rarr; Snipe-IT, Independen dari WP/BMKB)
- **Service & Scheduler (`BmFpbSyncService.php`, `SyncFpbMaintenanceCommand.php`, `ConsoleKernel.php`)**:
  - Menambahkan `BmFpbSyncService` untuk menarik data pengajuan biaya langsung dari IMAP Lotus (`172.16.2.24:993`) dan dokumen Domino (`wf.royalcorp.co.id`), memfilter item perbaikan perangkat keras IT, dan menyimpannya ke tabel mandiri Snipe-IT `st76_bm_fpb_maintenance_queue` (terpisah dari prefix WP/BMKB).
  - Menambahkan Artisan command `php artisan bm:sync-fpb` dan menjadwalkannya di `app/Console/Kernel.php` setiap **1 jam sekali pada jam kerja** (`08:00–17:00 WIB`, Senin–Sabtu).
- **Controller & Smart Candidate Picker (`FpbMaintenanceController.php`)**:
  - Menambahkan antrean konfirmasi FPB dengan tab status (`pending`, `asset_missing`, `recorded`, `ignored`, `all`), tombol *sync on-demand*, dan **Smart Candidate Picker** yang memeringkat aset Snipe-IT berdasarkan cabang, kategori perangkat, serta kecocokan uraian/tujuan FPB.
  - Menyimpan record baru ke `st76_maintenances` via model `App\Models\Maintenance` (lengkap dengan form *pre-filled* yang dapat diedit sesuai Rule 18) serta opsi penandaan `asset_missing` tanpa auto-create tag (Rule 29).
- **Views, Routes & Sidebar (`fpb_maintenance_index.blade.php`, `web.php`, `default.blade.php`)**:
  - Menambahkan submenu **Konfirmasi FPB Maintenance** (lengkap dengan badge jumlah `pending`) di bawah **Audit & Pemeliharaan** serta dukungan penuh Dark & Light Mode (`html[data-theme="dark"]`).

## [1.9.63] - 2026-12-07 16:21
### Dukungan Penuh Dark & Light Mode pada Seluruh Menu `Audit & Pemeliharaan`
- **Views (`hardware_analysis.blade.php`, `upgrade_waiting_list.blade.php`, `isp_evaluation_index.blade.php`, `cleaning_index.blade.php`)**:
  - Menambahkan aturan CSS `html[data-theme="dark"]` lengkap untuk kartu KPI, tab navigasi, filter bar, header & isi tabel, badge, input/textarea inline, serta modal dialog pada keempat menu di bawah **Audit & Pemeliharaan** agar kontras dan terbaca optimal di mode gelap maupun terang.

## [1.9.62] - 2026-12-07 15:53
### Penguncian Permanen (*Anti-Overwrite Lock*) Tanda Tangan Digital `F-MSP-98/0`
- **Backend (`IspEvaluationController.php`)**:
  - Menambahkan validasi pada `publicSignSubmit()` untuk menolak penimpaan tanda tangan jabatan yang sudah terisi melalui link publik (hanya admin terautentikasi yang dapat mereset TTD lewat menu BMSnipe-IT).
- **Frontend (`isp_evaluation_public_sign.blade.php`)**:
  - Menyembunyikan kanvas TTD dan menampilkan banner terkunci jika `?role=...` sudah ditandatangani (atau semua 3 jabatan sudah lengkap), serta menonaktifkan opsi jabatan yang sudah terisi pada link umum.

## [1.9.61] - 2026-12-07 15:50
### Penambahan Stamp Timestamp & IP Address (`Opsi A`) pada Tanda Tangan Digital `F-MSP-98/0`
- **Database (`st76_bm_isp_period_signatures`)**:
  - Menambahkan kolom `unit_head_ip`, `dept_head_ip`, dan `gm_ip` untuk mencatat alamat IP penandatangan.
- **Controller (`IspEvaluationController.php`)**:
  - Menambahkan `resolveClientIp()` untuk membaca IP asli klien (`CF-Connecting-IP`, `X-Forwarded-For`, `X-Real-IP`, fallback `$request->ip()`) saat melewati BMProxy, menyimpannya saat submit tanda tangan, dan menghapusnya saat TTD di-clear.
- **Views (`isp_evaluation_print.blade.php`, `isp_evaluation_index.blade.php`, `isp_evaluation_public_sign.blade.php`)**:
  - Menampilkan stamp mikro **Opsi A** (`dd/mm/yy HH:ii WIB • IP`) di bawah jabatan pada form cetak separo A4 `F-MSP-98/0` serta menyertakan IP pada kartu status tanda tangan di admin & halaman tanda tangan publik.

## [1.9.60] - 2026-12-07 15:40
### Penataan Alur Persetujuan Halaman Tanda Tangan Publik ISP (`isp_evaluation_public_sign.blade.php`)
- **Urutan Alami (*Review &rarr; Sign*)**: Memindahkan form kanvas tanda tangan digital ke bagian paling bawah halaman (`#signSection`), sementara bagian atas menampilkan ringkasan KPI (Total ISP, Rata-rata Keseluruhan, Di Bawah Standar), Status 3 Tanda Tangan, serta tombol lompat cepat **`↓ Ke Tanda Tangan`**.

## [1.9.59] - 2026-12-07 15:38
### Optimasi Mobile HP pada Halaman Tanda Tangan Digital ISP (`isp_evaluation_public_sign.blade.php`)
- **Responsive Card Layout (`<= 768px`)**: Mengganti tabel 9 kolom dengan daftar kartu ringkasan (*mobile cards*) tanpa *horizontal scroll* di layar HP, dan meletakkan panel **Keterangan Kolom** di atas daftar agar langsung terbaca oleh pimpinan.
- **Anti-Reset Kanvas di HP**: Memperbaiki `resizeCanvas()` agar perubahan tinggi layar akibat *address bar* / *keyboard* HP tidak menghapus goresan tanda tangan yang sudah dibuat, sekaligus memperbesar area tombol sentuh (`min-height: 44px`).

## [1.9.58] - 2026-12-07 15:37
### Penambahan Sidebar Keterangan Kolom & Tooltip pada Halaman Tanda Tangan Publik ISP
- **View (`isp_evaluation_public_sign.blade.php`)**:
  - Menambahkan sidebar **Keterangan Kolom Penilaian** (`UPTIME`, `BW`, `TS`, `RESP`, `HARGA`) dan **Standar Nilai (1–5)** di sebelah kanan tabel ringkasan (otomatis turun ke bawah pada layar HP), serta tooltip `title` pada masing-masing header kolom.

## [1.9.57] - 2026-12-07 15:34
### Penambahan Tanda Tangan Digital Shareable Link per Periode pada `Evaluasi ISP (F-MSP-98/0)`
- **Database (`st76_bm_isp_period_signatures`)**:
  - Menambahkan tabel `st76_bm_isp_period_signatures` untuk menyimpan `sign_token` rahasia per periode, gambar PNG tanda tangan, nama penandatangan, dan timestamp untuk 3 jabatan (`Unit Head IT`, `Dept. Head IT`, `GM PT BM`).
- **Controller & Public Routes (`IspEvaluationController.php`, `web.php`)**:
  - Menambahkan halaman tanda tangan publik tanpa login `GET/POST sign/evaluasi-isp/{token}` (mendukung parameter `?role=unit_head|dept_head|gm`), validasi header PNG + penyimpanan ke `public/uploads/isp_signatures/`, serta tombol admin `resetSignToken` dan `clearRoleSignature`.
- **Views (`isp_evaluation_public_sign.blade.php`, `isp_evaluation_index.blade.php`, `isp_evaluation_print.blade.php`)**:
  - Membangun halaman kanvas HTML5 *touch/mouse-friendly* beserta ringkasan seluruh evaluasi ISP periode terkait.
  - Menambahkan panel status TTD + tombol 1-klik **Copy Link** per jabatan di halaman admin dan otomatis menyematkan gambar tanda tangan digital beserta nama penandatangan di form cetak `F-MSP-98/0`.

## [1.9.56] - 2026-12-07 15:22
### Redesign Print `F-MSP-98/0` Ukuran Separo A4 + Filter `All Periode` & Kolom Periode
- **Template Cetak (`isp_evaluation_print.blade.php`)**:
  - Mendesain ulang form cetak mengikuti referensi resmi PT Bestari Mulia (border luar dotted, logo perusahaan di kiri atas, font ringkas `8pt–8.5pt`, format tanggal `d-M-y`, kotak kesimpulan 2-baris rata tengah, serta blok *Standard penilaian* dan tanda tangan `Unit Head IT`, `Dept. Head IT`, `GM PT BM`).
  - Menambahkan mode layout **2 Form / Lembar A4** (separo A4 per form) dan tombol toggle **1 Form / Halaman (Separo A4)** di toolbar cetak.
- **Controller & View (`IspEvaluationController.php`, `isp_evaluation_index.blade.php`)**:
  - Menambahkan opsi **`-- All Periode --`** (`period=all`) pada filter Periode serta **kolom Periode** dan keterangan periode di bawah deskripsi ISP pada tab *Menunggu Evaluasi* dan *Sudah Dievaluasi*.
  - Memperbaiki *null-safety* `uptime_pct` saat field opsional tidak dikirim pada `store()`.

## [1.9.55] - 2026-12-07 15:12
### Penyesuaian Awal Periode Evaluasi ISP Mulai Tahun `2026`
- **Controller (`IspEvaluationController.php`)**:
  - Mengubah `buildPeriodOptions()` agar daftar periode evaluasi ISP dimulai dari tahun **2026** (`Jan - Jun 2026` / `2026-S1` dan `Jul - Des 2026` / `2026-S2`) hingga semester berjalan, tanpa menampilkan periode tahun 2025.

## [1.9.54] - 2026-12-07 15:07
### Penambahan Modul `Evaluasi ISP (F-MSP-98/0)` Terintegrasi Licenses Kategori `INTERNET`
- **Database (`st76_bm_isp_evaluations`)**:
  - Menambahkan tabel `st76_bm_isp_evaluations` dengan indeks unik `(license_id, period_code)` untuk menyimpan hasil evaluasi semesteran per kontrak ISP (`Jan - Jun` / `Jul - Des`).
- **Controller & Routes (`IspEvaluationController.php`, `web.php`)**:
  - Menarik daftar kontrak ISP secara otomatis dari `st76_licenses` (`category_id = 51` / `INTERNET`).
  - Kontrak ISP yang belum dievaluasi pada periode terpilih otomatis tampil di tab **Menunggu Evaluasi (Review)**, lalu langsung berpindah ke tab **Sudah Dievaluasi** setelah direspon.
  - Menambahkan fitur hitung otomatis Total (`/25`) & Rata-rata (peringatan jika `< 3.0`), `% Uptime Aktual` opsional, serta **Print Satuan** & **Print Massal Periode** (`analisa/evaluasi-isp/*`).
- **Views & Sidebar (`isp_evaluation_index.blade.php`, `isp_evaluation_print.blade.php`, `default.blade.php`)**:
  - Menambahkan sub-menu **Evaluasi ISP (F-MSP-98/0)** di bawah **Audit & Pemeliharaan** lengkap dengan badge jumlah link ISP yang belum dinilai pada semester aktif, serta template cetak A4 resmi `F-MSP-98/0` lengkap dengan blok tanda tangan `Unit Head IT`, `Dept. Head IT`, dan `GM PT BM`.

## [1.9.53] - 2026-12-07 15:01
### Upgrade Snapshot Bulanan ke Standar IT Hardware & ISO 9001:2015 (Append-Only, Carry-Over & Auto-Closing)
- **Database (`st76_bm_upgrade_snapshots`)**:
  - Menghapus constraint unik `snapshot_month` (diubah ke index reguler) dan menambahkan kolom `snapshot_label`, `carryover_count`, serta `new_added_count` agar setiap pengambilan snapshot bersifat *append-only* (tidak menimpa riwayat sebelumnya).
- **Controller & Artisan (`HardwareAnalisaController.php`, `BmUpgradeSnapshot.php`)**:
  - Menambahkan pilihan **Label Sesi** (`Rencana Awal`, `Update Progres`, `Closing Akhir Bulan`), pemisahan sumber antrean **Carry-Over vs Baru**, serta kalkulasi **Delta Progres** dibanding snapshot tepat sebelumnya.
  - Menambahkan parameter `--label` pada `php artisan bm:upgrade-snapshot` dan memasang cron otomatis akhir bulan (`50 23 28-31 * *`, eksekusi khusus tanggal terakhir tiap bulan pukul `23:50 WIB`) pada user `bmsnipeit`.
- **View & Export (`upgrade_waiting_list.blade.php`, `upgrade_waiting_list_excel.blade.php`)**:
  - Menampilkan badge **Label Sesi**, breakdown `CO` vs `Baru`, badge **Delta** (`+` / `-`), serta kolom sumber (`Carry-Over` / `Baru`) di rincian aset & Excel export.

## [1.9.52] - 2026-12-07 14:54
### Penambahan `Snapshot Bulanan` Waiting List Upgrade Processor
- **Database (`st76_bm_upgrade_snapshots`)**:
  - Menambahkan tabel `st76_bm_upgrade_snapshots` untuk merekam rekap bulanan (`snapshot_month`, `planned_count`, `waiting_count`, `completed_count`, `high_priority_count`, `completion_rate`, `details_json`, `captured_by`, `captured_at`).
- **Controller, Routes & Artisan (`HardwareAnalisaController.php`, `web.php`, `BmUpgradeSnapshot.php`)**:
  - Menambahkan `captureUpgradeSnapshot`, `storeMonthlyUpgradeSnapshot`, dan `deleteUpgradeSnapshot` pada rute `analisa/upgrade-waiting-list/snapshot` serta Artisan command `php artisan bm:upgrade-snapshot {--month=YYYY-MM}`.
- **View & Export (`upgrade_waiting_list.blade.php`, `upgrade_waiting_list_excel.blade.php`)**:
  - Menambahkan tab **Snapshot Bulanan**, pemilih bulan + tombol **Ambil Snapshot**, progress bar capaian (`%`), rincian per unit (*collapsible*), dan **Export Excel** khusus snapshot bulanan.

## [1.9.51] - 2026-12-07 14:51
### Perbaikan UI `Waiting List Upgrade` (`upgrade_waiting_list.blade.php`)
- **Auto-Expanding Textarea (`wl-inline-textarea`)**: Mengubah input satu baris pada kolom **Target Upgrade** dan **Catatan** menjadi `<textarea>` dinamis yang otomatis menyesuaikan tinggi sesuai panjang teks saat halaman dimuat maupun saat diketik, sehingga catatan panjang terbaca utuh.
- **Ikon KPI Card**: Memperbaiki ikon FontAwesome pada 3 kartu KPI (*Waiting List Aktif*, *Selesai Bulan Ini*, *Total Riwayat Selesai*) menggunakan kelas ikon yang kompatibel (`fa-hourglass-half`, `fa-calendar`, `fa-check-circle`).

## [1.9.50] - 2026-12-07 14:32
### Penambahan Fitur `Waiting List Upgrade Processor` & Auto-Maintenance Report
- **Database (`st76_bm_upgrade_waiting_list`)**:
  - Menambahkan tabel `st76_bm_upgrade_waiting_list` untuk melacak antrean aset upgrade CPU (`cpu_before`, `cpu_after`, `ram_before`, `ram_after`, `priority`, `target_upgrade`, `notes`, `status`, `maintenance_id`).
- **Controller & Routes (`HardwareAnalisaController.php`, `web.php`)**:
  - Menambahkan `upgradeWaitingList`, `addToWaitingList`, `updateWaitingListItem`, dan `removeFromWaitingList` pada rute `/analisa/upgrade-waiting-list`.
  - Menambahkan dukungan *bulk checklist* dari halaman **Analisa Hardware** (`hardware_analysis.blade.php`) dan **Export Excel** (`upgrade_waiting_list_excel.blade.php`).
- **Observer (`AssetObserver.php`, `MaintenanceObserver.php`)**:
  - Otomatis mengeluarkan aset dari Waiting List (`status = completed`) dan menerbitkan **Maintenance Report** (`supplier_id = 2`, tipe `Upgrade`, `UPGRADE HARDWARE - UPGRADE PROCESSOR`) saat `_snipeit_jenis_processor_12` diubah ke CPU non-Pentium/Celeron/Atom (tanpa memicu notifikasi Telegram otomatis).
- **UI & Sidebar (`default.blade.php`, `upgrade_waiting_list.blade.php`)**:
  - Menambahkan sub-menu **Waiting List Upgrade** di bawah **Audit & Pemeliharaan** lengkap dengan badge jumlah antrean aktif serta tab *Waiting List Aktif* & *Riwayat Selesai*.

## [1.9.49] - 2026-12-03 16:40
### Penambahan Monthly Snapshot Akhir Bulan (Traceability Audit ISO 9001:2015)
- **Artisan Command (`BmAssetSnapshot.php`)**:
  - Menambahkan command `php artisan bm:asset-snapshot {--month=YYYY-MM}` untuk menyimpan snapshot bulanan komposisi pivot `Company x Kategori` ke `storage/app/bm_asset_snapshots/YYYY-MM.json`.
- **Controller & UI (`BmAssetReportController.php`, `bm_asset_report.blade.php`, `web.php`)**:
  - Menambahkan tombol **Simpan Snapshot (`YYYY-MM`)** (`POST custom/bm-asset-report/snapshot`) dan dropdown pemilih **Mode / Snapshot ISO** (`Live Real-Time` vs arsip bulan historis).
  - Menambahkan indikator selisih **Delta MoM** (`+/-` vs snapshot terakhir) pada baris *Grand Total* saat mode *Live*.

## [1.9.48] - 2026-12-03 15:58
### Penambahan Modul `BM Aset Report` (Rekap Company x Kategori & Laporan 16:9)
- **Controller (`BmAssetReportController.php`)**:
  - Menambahkan `index()` dan `printPresentation()` untuk menyajikan Matrix Pivot `Company x Kategori` aset aktif secara real-time, 4 Stat Summary Cards (*Create*, *Delete*, *Dalam Perbaikan*, *Dipinjam*), serta 2 sub-tabel audit (*Aset Baru Dibuat* & *Aset Dihapus*) dengan `withTrashed()` dan filter `date_from`–`date_to`.
- **View & Ekspor (`bm_asset_report.blade.php`, `bm_asset_report_ppt.blade.php`, `bm_asset_report_excel.blade.php`)**:
  - Halaman interaktif dengan Quick Range View, Export Excel (`.xls`), dan dukungan penuh Light/Dark Mode (`html[data-theme="dark"]`).
  - Layout cetak presentasi **PowerPoint 16:9** multi-slide siap PDF (`window.print()`) dengan paginasi otomatis Pivot & Detail 2-kolom.
- **Routing & Sidebar (`web.php`, `default.blade.php`)**:
  - Mendaftarkan `custom/bm-asset-report` (`custom.bm_asset_report`) dan `custom/bm-asset-report/print` (`custom.bm_asset_report.print`), serta submenu **BM Aset Report** di bawah **Reports**.

## [1.9.47] - 2026-12-03 14:55
### Penambahan Modul Log & Laporan Mutasi Aset (`hardware/mutation-log`)
- **Controller (`HardwareAnalisaController.php`)**:
  - Menambahkan method `assetMutationLog(Request $request)`, `assetMutationReport(Request $request)`, dan helper `buildAssetMutationQuery(Request $request)` untuk melacak mutasi aset (`checkout`/OUT, `checkin from`/IN, `create`, `delete`, `restore`, `update`) dari `action_logs` (`item_type = Asset::class`).
  - Mendukung relasi multi-polymorphic `target` (`User`, `Location`, `Asset`) dan `withTrashed()` pada seluruh relasi (`item`, `target`, `adminuser`), serta sanitasi format tanggal `YYYY-MM-DD` dan otorisasi `view` aset.
- **View & Export (`assets_mutation_log.blade.php`, `assets_mutation_excel.blade.php`, `assets_mutation_report.blade.php`)**:
  - Menambahkan halaman **Log Mutasi Aset** dengan 4 Bento KPI Cards dinamis mengikuti periode filter, filter Aksi/Kategori/PT/Pencarian/Per Page, **Range View Date** (`date_from`–`date_to`), serta **Quick Range View** presets.
  - Menambahkan modal **Generate Report** dengan 7 preset tanggal cepat, fitur **Export Excel (`.xls`)**, dan **Laporan Cetak Formal A4 Landscape / PDF**.
- **Routing & Sidebar (`web.php`, `default.blade.php`)**:
  - Mendaftarkan route `hardware/mutation-log` (`assets.mutation_log`), `hardware/mutation-report` (`assets.mutation_report`), dan alias `custom/assets-mutation*`.
  - Menambahkan submenu **Log Mutasi** di bawah dropdown **Assets** pada sidebar utama.

## [1.9.46] - 2026-11-27 16:48
### Perbaikan Active State & Persistent Display Treeview Sidebar
- **Perbaikan Deteksi URL Pattern Wildcard (`*`)**:
  - Mengubah pencocokan route menjadi format wildcard `*track-cepat*`, `*analisa*`, dan `*cleaning*` untuk menangani base URL portal cPanel (`/public/...`) sehingga logika `request()->is(...)` selalu bernilai `true`.
  - Menambahkan class `menu-open` pada parent `li.treeview` dan inline style `style="display: block;"` pada `ul.treeview-menu` saat aktif. Hal ini menjamin accordion menu tidak kolaps/ke-hide saat halaman dimuat ulang dan panah navigasi tetap terbuka ke bawah.
  - Memastikan highlighting class `active` menyala pada sub-menu *Track Cepat*, *Analisa Hardware*, dan *Cleaning Panel & Rack*.

## [1.9.45] - 2026-11-27 16:43
### Pengelompokan Menu Sidebar Aksi Cepat IT (Treeview)
- **Restrukturisasi Tombol & Menu Operasional Cepat**:
  - Mengelompokkan 5 menu aksi operasional kustom (**Update Lokasi Cepat**, **Pinjam & Kembali**, **Perbaikan Cepat**, **Tarik Aset Rusak**, dan **Track Cepat**) ke dalam satu Parent Menu / Treeview Dropdown baru bernama **Aksi Cepat IT** (`fa-bolt text-yellow`).
  - Navigasi sidebar kini terbagi rapi menjadi 2 kluster kustom utama: **Aksi Cepat IT** (transaksi/modal) dan **Audit & Pemeliharaan** (analisa/preventive).
  - Menjaga active route state `hardware/track-cepat*` agar accordion tetap terbuka saat berada di modul Track Cepat.

## [1.9.44] - 2026-11-27 16:40
### Pengelompokan Menu Sidebar Audit & Pemeliharaan (Treeview)
- **Restrukturisasi Menu Kustom Sidebar**:
  - Mengelompokkan menu **Analisa Hardware** dan **Cleaning Panel & Rack** ke dalam satu Parent Menu / Treeview Dropdown baru bernama **Audit & Pemeliharaan** (`fa-tasks text-aqua`).
  - Menghapus duplikasi menu *Cleaning Panel & Rack* yang sebelumnya berada di dalam dropdown *Assets* sehingga navigasi sidebar menjadi lebih ringkas, rapi, dan terorganisir.
  - Menjaga active route state tetap otomatis terbuka saat teknisi mengakses rute `analisa*` maupun `cleaning*`.

## [1.9.43] - 2026-11-27 15:36
### Penyesuaian Compact View Rangkuman Edisi Windows (Top 6)
- **Keseimbangan Tinggi Visual (Top 6 Rows)**:
  - Mengubah batasan default baris pada panel **Rangkuman Edisi Windows Terpasang** dari 10 menjadi **6 baris teratas (Top 6)** agar tinggi kartu presisi dan simetris dengan panel Sebaran Jenis Lisensi OS di sebelah kiri.
  - Sisa 11 edisi lainnya dirangkum ke dalam tombol toggle `Lihat 11 Edisi Lainnya (Show More)`.

## [1.9.42] - 2026-11-27 15:34
### Perbaikan Interaksi Toggle Show More Edisi Windows
- **Perbaikan Script & Event Handling**:
  - Memperbaiki penempatan blok JavaScript pada `windows_license_summary.blade.php` agar langsung berada di dalam `@section('content')` (sebelumnya berada di `@section('moar_scripts')` yang tidak ter-yield di layout Snipe-IT).
  - Menambahkan fungsi native `toggleOsMore()` dengan handler inline `onclick="toggleOsMore()"` pada tombol untuk menjamin respon toggle instan tanpa ketergantungan urutan muat jQuery.

## [1.9.41] - 2026-11-27 15:31
### Penyesuaian Kolom Tabel Rincian Aset
- **Penghapusan Kolom Lisensi Snipe-IT**:
  - Menghapus kolom **Lisensi Snipe-IT** dari tabel rincian aset di `resources/views/custom/windows_license_summary.blade.php` sesuai arahan user.
  - Mengoptimasi controller `WindowsLicenseReportController.php` dengan menghapus kueri relasi `license_seats` yang tidak lagi diperlukan, sehingga waktu loading halaman menjadi jauh lebih ringan dan cepat.

## [1.9.40] - 2026-11-27 15:30
### Pembersihan Data Master Lisensi Akses CCTV
- **Pembersihan & Checkin Otomatis Lisensi CCTV**:
  - Melakukan check-in otomatis terhadap 194 *license seats* CCTV yang sebelumnya ter-assign ke staf/aset lengkap dengan audit log check-in resmi Snipe-IT.
  - Menghapus 229 record master lisensi CCTV (`Akses CCTV - ...` dan `Hak Akess CCTV hikconnect`) beserta seluruh 2.300 seats terkait.
  - Memastikan 36 master lisensi resmi software & infrastruktur (Windows 10/11, Office, McAfee, RAS AD, ISP Indibiz/CBN/Indosat) tetap utuh, aman, dan bersih di menu `/licenses`.
  - Membersihkan seluruh cache sistem Laravel Snipe-IT (`artisan optimize:clear`).

## [1.9.39] - 2026-11-27 15:25
### Peningkatan UI Rangkuman Edisi Windows (Top 10 + Show More)
- **Compact View & Show More Toggle**:
  - Membatasi tampilan default pada panel **Rangkuman Edisi Windows Terpasang** hanya untuk 10 edisi teratas (Top 10).
  - Menambahkan tombol interaktif `Lihat X Edisi Lainnya (Show More)` dengan animasi smooth `slideToggle()` dan toggle kembali ke `Ciutkan (Show Less)`.
  - Menjaga proporsi dan tinggi visual kartu dashboard agar seimbang dan rapi tanpa scrolling berlebihan ke bawah.

## [1.9.38] - 2026-11-27 15:23
### Fitur Verifikasi Tautan Lisensi di Dashboard
- **Tombol & Tautan Verifikasi Lisensi Aset**:
  - Menambahkan kueri pemetaan `license_seats` (berdasarkan `asset_id` dan `assigned_to` staf) serta pencocokan otomatis 5-digit Partial Key fisik terhadap seluruh serial lisensi resmi yang terdaftar di Snipe-IT pada `WindowsLicenseReportController.php`.
  - Menambahkan kolom baru **Lisensi Snipe-IT** pada tabel rincian aset di `resources/views/custom/windows_license_summary.blade.php`:
    - Menampilkan tombol hijau berlabel nama lisensi (contoh: `Windows 10 Professional`, `Windows GGWA`) yang mengelink langsung ke halaman master lisensi (`/licenses/{id}`).
    - Menampilkan tombol info biru jika kunci fisik hasil audit WinRM cocok dengan serial lisensi volume/GGWA resmi Snipe-IT.
    - Menampilkan tombol pintasan `Tab Lisensi` (`/hardware/{id}#licenses`) untuk memudahkan staf IT melakukan assign/checkout lisensi baru secara instan.

## [1.9.37] - 2026-11-27 15:20
### Peningkatan Dashboard Lisensi & Otomasi Penjadwalan
- **Rangkuman Edisi Windows**:
  - Menambahkan kalkulasi agregasi Edisi Windows (`_snipeit_operating_system_3`) pada `WindowsLicenseReportController.php`.
  - Menambahkan visualisasi sebaran Edisi Windows (progress bar & badge unit/persentase) berdampingan dengan Jenis Lisensi pada `resources/views/custom/windows_license_summary.blade.php`.
  - Menambahkan opsi filter dropdown `Edisi Windows` pada form pencarian/filter di dashboard.
- **Scheduler Audit WinRM Harian**:
  - Mendaftarkan Windows Scheduled Task `BM-Daily-WinRM-Windows-License-Audit` yang berjalan setiap hari pukul 10:00 WIB untuk mengeksekusi `scripts/ops/audit_windows_licenses_winrm.py`.

## [1.9.36] - 2026-11-27 15:15
### Fitur Baru, Custom Submenu & Pembersihan UI
- **Pembersihan Menu CCTV**: Menghapus item menu `Bulk Checkout CCTV` dan `Bulk Checkin CCTV` dari sidebar dropdown `Licenses` di `resources/views/layouts/default.blade.php` agar navigasi lisensi kembali bersih dan terfokus.
- **Modul Analisa Lisensi OS Windows**:
  - Menambahkan Custom Field baru pada Fieldset ID 2 (`PERANGKAT PC/LAPTOP`):
    - `JENIS LISENSI OS` (ID 22 — `_snipeit_jenis_lisensi_os_22`) tipe Listbox (Dropdown) dengan opsi: `OEM:DM (UEFI BIOS Pabrikan)`, `Volume: MAK / GGWA`, `Retail: Digital License (HWID)`, `Retail: FPP / ESD (Key Manual)`, `Volume: KMS (Server Lokal)`, `Trial / Belum Teraktivasi`, `Non-Windows (Linux / Proxmox)`.
    - `PARTIAL KEY OS` (ID 23 — `_snipeit_partial_key_os_23`) tipe Text untuk 5-digit product key.
  - Membangun Controller `WindowsLicenseReportController.php` untuk kalkulasi KPI eksekutif, akumulasi persentase lisensi, dan ekspor CSV/Excel berstandar UTF-8 BOM.
  - Membangun View Blade `resources/views/custom/windows_license_summary.blade.php` dengan Bento KPI Cards, visual distribution progress bar, form filter dinamis, dan interactive DataTables (sort & search).
  - Mendaftarkan route `custom/windows-license-summary` dan `custom/windows-license-summary/export` di `routes/web.php`.
  - Mendaftarkan sub-menu sidebar `Rangkuman Lisensi OS` pada menu treeview `Licenses` di `resources/views/layouts/default.blade.php`.
  - Mengembangkan skrip audit `scripts/ops/audit_windows_licenses_winrm.py` yang berhasil memindai 227 PC klien dan menyinkronkan 68 unit PC aktif langsung ke database Snipe-IT.

## [1.9.35] - 2026-11-19 10:39
### Data konfigurasi Snipe-IT (tanpa perubahan kode)
- Mendaftarkan supplier/vendor baru **`PE - ILHAM SERVICE (Service Printer Panggilan)`** (ID 37) via REST API `POST /api/v1/suppliers` menggunakan `Lexa-API-Token`:
  - `phone`: `+62 812-1784-8758` | `contact`: Ilham | `city`: SURABAYA | `state`: JAWA TIMUR | `country`: ID
  - `notes`: `Jasa service printer panggilan (on-site), area Surabaya.`
  - Field `address`, `email`, `url`, `zip` dikosongkan sesuai data yang tersedia.
- Verifikasi read-back `GET /api/v1/suppliers/37` mengembalikan `HTTP 200` dengan seluruh atribut sesuai draft; belum ada aset/lisensi/komponen terhubung (`assets_count: 0`).

## [1.9.34] - 2026-11-19 09:50
### Data konfigurasi Snipe-IT (tanpa perubahan kode)
- Menambahkan manufacturer `GENESIS` (ID 81) dan menyempurnakan spesifikasi 6 unit komponen fan cooler LGA 1150 di Ruang Server Krian (ID 9), pembelian langsung non-PO bertanggal 2026-11-19 dengan foto stiker fisik terverifikasi:
  - `COM-261119001` (ID 241): `FAN COOLER GENESIS - LGA 1150` (Merek: GENESIS ID 81)
  - `COM-261119002` (ID 242): `FAN COOLER NIDEC - LGA 1150` (Merek: NIDEC ID 80, F90T12NS1B7-64A01C1)
  - `COM-261119003` (ID 243): `FAN COOLER GENESIS - LGA 1150` (Merek: GENESIS ID 81)
  - `COM-261119004` (ID 244): `FAN COOLER GENESIS - LGA 1150` (Merek: GENESIS ID 81)
  - `COM-261119005` (ID 245): `FAN COOLER NIDEC - LGA 1150` (Merek: NIDEC ID 80, F90T12NS1B7-64A01C1)
  - `COM-261119006` (ID 246): `FAN COOLER NIDEC - LGA 1150` (Merek: NIDEC ID 80, DC 12V 0.28A)
- Seluruh 6 unit terhubung dengan foto fisik masing-masing (HTTP 200) via REST API `Lexa-API-Token`.

## [1.9.33] - 2026-11-19 09:49
### Data konfigurasi Snipe-IT (tanpa perubahan kode)
- Menambahkan merek NIDEC (ID 80) dan mendaftarkan delapan komponen fan cooler LGA 1150, `COM-261119001`–`COM-261119008` (ID 241–248), masing-masing 1 unit dengan foto terpisah di Ruang Server Krian, pembelian langsung non-PO. Unit 005/006 memakai merek NIDEC; merek enam lainnya belum terverifikasi. Tanggal pembelian dikosongkan karena belum dikonfirmasi; kode 007 berdasarkan konfirmasi pengguna, stiker fotonya perlu pemeriksaan visual ulang. Seluruh record dan stok belum checkout diverifikasi.

## [1.9.33] - 2026-11-19 09:26
### Data konfigurasi Snipe-IT (tanpa perubahan kode)
- Menambahkan kategori komponen `COOLER FAN - LGA 1700` (ID 70) dan mendaftarkan komponen `COM-261119009` (ID 240), 1 unit DeepCool LGA Gen 12 di Ruang Server Krian, pembelian langsung non-PO. Foto dan record diverifikasi melalui API.

## [1.9.33] - 2026-11-11 12:08
### Added
- **Sub Menu & Fitur Live "Report by Category" pada Menu Reports Snipe-IT (`/reports/by-category`)**:
  - **Integrasi Submenu Sidebar**: Menambahkan item submenu `Report by Category` pada navigasi sidebar utama di bawah dropdown `Reports` (`resources/views/layouts/default.blade.php`), tepat di bawah *Custom Asset Report*.
  - **Akumulasi Seluruh Aset Secara Default**: Saat dibuka pertama kali (tanpa filter/Semua Kategori), sistem menampilkan data live akumulasi seluruh 1.467 aset aktif PT Bestari Mulia, dilengkapi panel matriks rekapitulasi 31 kategori aset dengan rincian total unit, terpasang, stock, perbaikan, dan rusak.
  - **6 Kartu Bento KPI Status Dinamis**:
    1. *Total Aset*: Total unit dalam kategori terpilih (atau akumulasi semua).
    2. *Asset Terpasang*: Jumlah unit yang aktif terpakai oleh user atau lokasi fisik.
    3. *Ready Stock*: Jumlah unit standby siap deploy di gudang / ruang server.
    4. *Dalam Perbaikan*: Jumlah unit yang sedang dalam masa perawatan / perbaikan IT.
    5. *Rusak & Kanibal*: Jumlah unit berstatus rusak, part kanibal, atau scrap.
    6. *Tool IT & Lainnya*: Unit tool operasional IT, aset dipinjamkan, dan produksi.
    - Setiap kartu KPI dapat diklik untuk langsung memfilter tabel data secara instan (*clickable quick filter*).
  - **Filter Interaktif Live via AJAX**:
    - Dropdown filter kategori dinamis dilengkapi jumlah unit di samping nama kategori.
    - Baris horizontal pill/chips kategori populer (Semua, PC Desktop, CCTV, Monitor, Laptop, Switch, Printer, Access Point, dll.) untuk perpindahan kategori sekali klik.
    - Filter tambahan: Status operasional, Perusahaan (*Company*), Lokasi, dan Pencarian teks bebas (Tag, Nama, Serial, User, IP).
    - Mekanisme AJAX memperbarui angka kartu KPI, banner kategori, dan tabel data tanpa full reload halaman, serta menyinkronkan query URL browser via `history.pushState`.
  - **Ekspor Excel (.xls)**: Tombol *Export Excel* menghasilkan lembar kerja terformat lengkap dengan kop PT Bestari Mulia, parameter filter aktif, ringkasan KPI, dan seluruh detail kolom aset.
  - **Berkas Terkait**:
    - `app/Http/Controllers/CategoryReportController.php`
    - `resources/views/custom/reports_by_category.blade.php`
    - `resources/views/custom/reports_by_category_table_partial.blade.php`
    - `resources/views/custom/reports_by_category_excel.blade.php`
    - `resources/views/layouts/default.blade.php`
    - `routes/web.php`
    - `scripts/deployment/deploy_bmsnipeit.py`
  - Telah dideploy dan diverifikasi live di server produksi `172.16.152.45`.

## [1.9.32] - 2026-11-10 13:07
### Changed
- **Penyesuaian Nilai Default Kondisi & Catatan Temuan untuk Status Pending**:
  - Mengubah kondisi default saat generate jadwal bulanan dari sebelumnya `'Baik & Bersih'` menjadi `'Belum Pengecekan'` (`catatan = null`).
  - Memperbarui view cetak (`cleaning_print.blade.php`) dan tabel dashboard (`cleaning_index.blade.php`) agar baris dengan status *Pending* menampilkan teks abu-abu miring `"Belum Pengecekan"` (bukan teks 'Baik & Bersih' sebelum unit benar-benar diperiksa).
  - Memperbarui fungsi `resetRealisasi()` di `RackCleaningController.php` agar saat jadwal di-reset ke pending, kondisi kembali ke `'Belum Pengecekan'` dan catatan temuan dibersihkan.
  - Memperbarui data eksisting baris berstatus *Pending* di database `st76_bm_rack_cleanings`.
  - Dideploy ke server produksi `172.16.152.45` dan cache views dibersihkan.

## [1.9.31] - 2026-11-10 13:04
### Changed
- **Penyederhanaan Blok Tanda Tangan Cetak Checklist Cleaning (`cleaning_print.blade.php`)**:
  - Menghapus kolom tanda tangan ke-3 (*Mengetahui: Dept Head / Manajer Pabrik*) sesuai permintaan user.
  - Menyesuaikan tata letak blok pengesahan menjadi 2 kolom simetris seimbang (50% - 50% rata tengah, lebar 80% halaman):
    1. **Pelaksana Pemeliharaan**: Moh. Zulham Fahmi (Teknisi / Staff IT Support)
    2. **Diperiksa & Disetujui Oleh**: Bakhtiyar Sierad (IT Unit Head)
  - Perubahan dideploy ke server produksi `172.16.152.45` dan cache views dibersihkan.

## [1.9.30] - 2026-11-10 13:02
### Fixed
- **Perbaikan Kontras Warna & Keterbacaan Teks Kartu KPI (`cleaning_index.blade.php`)**:
  - **Penyebab**: CSS bawaan Snipe-IT meng-override tag `<h3>` dan `<p>` dengan warna teks abu-abu gelap `#373636` sehingga angka metrik dan label pada kartu KPI bergradien gelap menjadi tenggelam/tidak terlihat.
  - **Solusi**:
    1. Memaksa warna putih terang mutlak (`color: #ffffff !important;`) pada seluruh angka (`.inner h3`) dan label (`.inner p`) kartu KPI dengan tambahan efek *text-shadow* halus (`0 2px 4px rgba(0,0,0,0.35)`).
    2. Menyesuaikan palet gradien 4 kartu Bento KPI agar lebih kaya dan berdaya kontras tinggi (Biru Royal, Hijau Emerald, Oranye Amber, dan Ungu Indigo).
    3. Memperbaiki tampilan Tag Aset menjadi badge monospaced berlatar biru muda (`.badge-asset-tag`) dan badge status *Pending*/*Completed* yang tegas dan jelas terbaca.
    4. Perubahan dideploy ke server produksi `172.16.152.45` dan cache views dibersihkan.

## [1.9.29] - 2026-11-10 12:58
### Changed
- **Penyempurnaan & Perapihan UI Modal Input Realisasi Cleaning (`cleaning_index.blade.php`)**:
  - **Eliminasi Teks Menumpuk (Anti-Overlap)**: Mengubah seluruh baris checkbox native yang tumpang tindih dengan teks menjadi **kartu checklist interaktif (*interactive check tiles*)** bergrid 2 kolom lengkap dengan indikator centang dinamis, judul tebal, deskripsi jelas, dan efek hover.
  - **Hero Header Aset**: Mendesain ulang blok informasi aset dengan badge Tag Aset monospaced berlatar biru, pill periode, tipografi tebal, dan ikon lokasi fisik.
  - **Modern Upload Dropzone**: Mengganti input file bawaan browser yang kaku dengan dropzone card beraksen warna (Before: Amber, After: Emerald), ikon representatif, live image preview, nama file, dan tombol clear/reset.
  - **Styling Input & Tombol**: Menyelaraskan border input form, dropdown kondisi, dan tombol submit bergradien emerald hijau dengan efek bayangan elegan.

## [1.9.28] - 2026-11-10 11:58
### Added
- **Modul Pemeliharaan Rutin Cleaning Box Panel & Rack Jaringan (`/cleaning`)**:
  - **Arsitektur Hybrid Native Bridge**: Menggunakan tabel data mandiri `st76_bm_rack_cleanings` untuk menampung siklus bulanan, 5 poin checklist kebersihan (debu fisik luar dalam, kerapian kabel patch cord, exhaust fan berputar normal, kondisi switch/OTB, indikator LED normal), foto before & after, serta otentikasi staf pelaksana dan atasan mengetahui.
  - **Auto-Sync ke Maintenance Bawaan Snipe-IT**: Ketika realisasi disimpan, backend secara otomatis membuat/memperbarui record di tabel `st76_maintenances` bawaan Snipe-IT (dengan `supplier_id = 2` INTERN - PT BESTARI MULIA, jenis 'Pemeliharaan Rutin', catatan lengkap poin checklist, dan lampiran foto hasil kerja) sehingga riwayat cleaning otomatis tampil di profil aset dan menu Maintenance bawaan serta memicu notifikasi Telegram via `MaintenanceObserver`.
  - **Siklus Bulanan Otomatis & Manual**: Auto-generate jadwal bulanan untuk 15 titik Box Panel & Rack Jaringan pabrik Krian, serta tombol `[⚡ Sinkron Jadwal Aset]` untuk generate manual kapan saja.
  - **Reporting & Print Checklist A4 Landscape (`/cleaning/print`)**: Lembar cetak formal siap print/Save PDF dengan Kop Surat PT Bestari Mulia, KPI ringkasan, matriks checklist seluruh titik panel, lampiran galeri foto Before vs After berdampingan, dan 3 kolom pengesahan tanda tangan (Staf IT, Unit Head IT, dan Dept Head).
  - **Akses Menu Sidebar Ganda**: Menu `Cleaning Panel & Rack` ditempatkan langsung di sidebar utama (di bawah *Analisa Hardware*) dan di dalam submenu *Assets* (di bawah *Maintenances*).
  - **Cadangan Keamanan**: Dilakukan full backup database MySQL (`backup_before_cleaning_20261110_114939.sql`) dan backup berkas routes/views sebelum eksekusi.
- **Berkas Terkait**:
  - `app/Http/Controllers/RackCleaningController.php`
  - `resources/views/custom/cleaning_index.blade.php`
  - `resources/views/custom/cleaning_print.blade.php`
  - `routes/web.php`
  - `resources/views/layouts/default.blade.php`
  - `scripts/deployment/deploy_bmsnipeit.py`

## [1.9.27] - 2026-11-10 09:16
### Changed
- **Penyederhanaan Kolom Tag Aset pada Analisa Hardware (`resources/views/custom/hardware_analysis.blade.php`)**:
  - Menghilangkan ikon barcode `<i class="fa fa-barcode"></i>` dari badge tag aset agar tampilan lebih bersih, minimalis, dan langsung menampilkan kode tag aset (`CAM-XXXXX` / `PBM-XXXXX`).
  - Menambahkan properti CSS `white-space: nowrap;` pada class `.badge-tag` untuk memastikan nomor tag aset tetap utuh dalam satu baris horizontal tanpa terpotong/turun ke baris baru.
  - Perubahan dideploy ke server BMSnipeIT (`172.16.152.45`) dan cache views Laravel dibersihkan.

## [1.9.26] - 2026-11-10 09:12
### Fixed
- **Perbaikan Server Error 500 pada Generate Laporan Mutasi Komponen (`/components/mutation-report`)**:
  - **Penyebab**: Terjadi `ViewException: Call to undefined method App\Models\User::fullName()` pada berkas view `components_mutation_report.blade.php`. Pada rilis Snipe-IT v8, method `fullName()` pada `UserPresenter` telah dinonaktifkan/dikomentari oleh core Snipe-IT sehingga pemanggilan `->present()->fullName()` memicu fatal error.
  - **Solusi**: Mengganti seluruh pemanggilan nama user dengan atribut standar native Snipe-IT `$user->display_name ?: trim($user->first_name . ' ' . $user->last_name)` pada:
    1. Header cetak laporan (`components_mutation_report.blade.php`).
    2. Target entitas mutasi tipe User (`components_mutation_report.blade.php`, `components_mutation_log.blade.php`, dan `components_mutation_excel.blade.php`).
    3. Kolom tanda tangan pembuat laporan (`components_mutation_report.blade.php`).
    4. Feedback flash message bulk checkout lisensi (`routes/web.php`) dan tabel lisensi (`bulk_checkin_license.blade.php`).
  - Berhasil dideploy ke server produksi dan diverifikasi pengujian simulasi render laporan dengan parameter tanggal `date_from=2026-11-01&date_to=2026-11-10` menghasilkan status HTTP 200 OK (73.4 KB) tanpa kendala.

## [1.9.25] - 2026-11-10 09:05
### Added
- **Penyusunan Master Registry Kustomisasi & Panduan Migrasi Upgrade Snipe-IT**:
  - Menyusun dokumen master registry komprehensif: [`Docs/Analisa/BMSNIPEIT_CUSTOM_FEATURES_REGISTRY.md`](../../Docs/Analisa/BMSNIPEIT_CUSTOM_FEATURES_REGISTRY.md).
  - Memetakan seluruh 22 berkas kustom (Controllers, Views, Observers, Listeners, Routes, Templates, HTACCESS).
  - Mendokumentasikan nilai kunci database Snipe-IT (Custom Fields `_snipeit_*`, Status Labels, Location IDs, Category IDs) untuk perlindungan integritas data saat upgrade.
  - Memperbarui skrip pemulihan master di server Linux (`restore_telegram_patch.sh`) untuk mendukung otomatisasi pemulihan seluruh 22 berkas kustom dan validasi sintaks PHP pasca upgrade Snipe-IT.
  - Memperbarui dokumentasi repositori lokal [`README.md`](README.md) dan skrip Python deployer [`scripts/deployment/deploy_bmsnipeit.py`](../../scripts/deployment/deploy_bmsnipeit.py).

## [1.9.24] - 2026-11-10 08:58
### Added
- **Modul Analisa Hardware 100% Dinamis & Real-Time Processor Mapping (`/analisa/hardware`)**:
  - **Menu Sidebar `Analisa Hardware`**: Mengaktifkan kembali menu `Analisa Hardware` di sidebar utama (`resources/views/layouts/default.blade.php`) dan memposisikannya tepat di atas menu `Assets` (di bawah menu cepat *Track Cepat*) dengan rute langsung ke `route('hardware.analisa.index')`.
  - **100% Query Dinamis Real-Time**: Tidak menggunakan tabel terpisah, tidak menggunakan snapshot statis, dan tidak memerlukan status label kustom. Query dijalankan langsung terhadap field `_snipeit_jenis_processor_12` di tabel aset Snipe-IT. Saat teknisi mengupdate/mengganti spesifikasi processor pada unit PC (melalui tombol aksi *Edit Spek*), data pada halaman analisa seketika ikut ter-update secara otomatis saat di-reload.
  - **Bento KPI Metrics Real-Time**:
    - **Intel Pentium**: 55 unit (Target utama peremajaan PC).
    - **Total Non-Core (Legacy)**: 65 unit (Pentium 55 unit + Celeron/Atom 10 unit).
    - **Intel Core Series (Modern)**: 158 unit (Core i3, i5, i7 standar operasional).
    - **Total PC Terdata**: 223 unit aset PC aktif dengan data spesifikasi processor.
  - **Quick Filter Tabs**:
    - `[Pentium Series]` (Default aktif).
    - `[Semua Non-Core (Pentium + Celeron + Atom)]`.
    - `[Celeron & Atom]`.
    - `[Core Series (i3/i5/i7)]`.
    - `[Semua CPU Terdata]`.
  - **Filter Interaktif Lengkap**:
    - Dropdown Varian Processor spesifik dinamis (menghitung dan mengelompokkan unit per model CPU dari database).
    - Dropdown Perusahaan (Company).
    - Dropdown Lokasi (Location).
    - Dropdown Status Aset.
    - Live Search bar (mencari berdasarkan Tag Aset, Nama PC, Nama User Pemakai, Processor, RAM, Perusahaan).
    - Pilihan baris per halaman (25, 50, 100, 250 unit).
  - **Tabel Data & Aksi Cepat**:
    - Tag Aset (badge link ke detail hardware).
    - Nama Perangkat & Model.
    - Pengguna (Assigned To User) atau badge status ketersediaan.
    - Perusahaan & Lokasi.
    - Processor dengan badge berwarna kontras sesuai generasi (Amber untuk Pentium, Rose untuk Celeron/Atom, Hijau untuk Core).
    - Spesifikasi RAM dan Storage (Kapasitas & Tipe).
    - Tombol Aksi Cepat: `[✏️ Edit Spek]` langsung membuka form edit aset di tab baru untuk mempercepat input saat upgrade selesai, dan `[👁️ Detail]` untuk melihat riwayat unit.
  - **Fitur Export Spreadsheet Excel (`.xls`)**:
    - Template resmi `hardware_analysis_excel.blade.php` dengan kop surat PT Bestari Mulia, kartu metrik KPI, dan format tabel data rapi.
  - **Backend Controller & Deployment**:
    - Method `hardwareAnalysis(Request $request)` pada `HardwareAnalisaController.php`.
    - Rute `analisa/hardware` dan `custom/analisa-hardware` pada `routes/web.php`.
    - Sinkronisasi deployment produksi via `deploy_bmsnipeit.py`.

## [1.9.23] - 2026-11-10 08:48
### Removed
- **Pencopotan Modul Analisa Hardware & Pembersihan Relasi Database**:
  - **Menu Sidebar `Analisa Hardware`**: Menghapus seluruh blok menu dropdown `Analisa Hardware` beserta sub-menunya (`CPU Intel (Non-Core)` dan `Laporan Progress Upgrade`) dari sidebar utama (`resources/views/layouts/default.blade.php`).
  - **Widget Dashboard Utama**: Menghapus widget box `Agenda Upgrade Hardware PC Non-Core` dari dashboard utama (`resources/views/dashboard.blade.php`).
  - **Rute Sistem**: Menghapus rute-rute `analisa/*` (`analisa/cpu-intel-noncore`, `analisa/toggle-upgrade-status`, `analisa/progress-report`, `analisa/create-snapshot`, `analisa/delete-snapshot`, `analisa/print-report`, `analisa/components-list`, `analisa/complete-upgrade`) dari `routes/web.php`.
  - **Controller Refactoring**: Membersihkan seluruh method lama analisa hardware dari `HardwareAnalisaController.php` sembari mempertahankan method aktif modul komponen (`componentStockSummary`, `componentMutationLog`, dan `componentMutationReport`).
  - **Pembersihan Relasi Database (Database Clean-up)**:
    - Mereset 3 unit aset (`PBM-230413016`, `PBM-230624003`, `CAM-230828024`) yang berstatus `Terjadwal Upgrade` (Status ID: 17) kembali ke status asal yaitu `Asset Terpasang` (Status ID: 4 / Deployed).
    - Menghapus record status label `Terjadwal Upgrade` (ID: 17) dari tabel `status_labels` sehingga database bersih dari relasi status usang.
  - **Pembersihan Berkas & Snapshot**:
    - Menghapus berkas snapshot JSON `/storage/app/upgrade_snapshots.json`.
    - Menghapus direktori views remote `/resources/views/analisa/` dan berkas shell patch pemulihan usang.
    - Menghapus berkas view lokal usang (`cpu_intel_noncore.blade.php`, `progress_report.blade.php`, `print_report.blade.php`, `cleaning_agenda.blade.php`, `print_cleaning_report.blade.php`, `restore_analisa_patch.sh`).

## [1.9.22] - 2026-11-10 08:37
### Added
- **Fitur Generate Report Mutasi Komponen dengan Dinamis Range Date (`/components/mutation-report`)**:
  - **Tombol Interaktif Generate Report**: Menambahkan tombol `[Generate Report]` berwarna kuning/oranye di header kanan atas dan di samping tombol filter pada halaman Log Mutasi Komponen.
  - **Modal Pemilihan Rentang Tanggal Dinamis (`#modal-generate-report`)**:
    - **Pilihan Cepat Preset Rentang Waktu (Quick Presets)**: Tombol instan 1-klik untuk *Hari Ini*, *7 Hari Terakhir*, *30 Hari Terakhir*, *Bulan Ini*, *Bulan Lalu*, *Tahun Ini*, dan *Semua Riwayat*, yang secara otomatis menghitung dan mengisi kolom tanggal `date_from` dan `date_to`.
    - **Input Manual Tanggal Dinamis**: Kolom tanggal awal (*Dari*) dan tanggal akhir (*Sampai*) yang dapat disesuaikan bebas oleh teknisi.
    - **Filter Tambahan Opsional**: Opsi menyaring jenis mutasi tertentu (*Checkout, Checkin, Create, Update, Delete*), kategori komponen, atau kata kunci pencarian.
    - **Dua Opsi Output di Modal**:
      1. `[🖨️ Cetak / Simpan PDF (A4)]`: Membuka tampilan laporan formal A4 Landscape di tab baru siap cetak atau simpan ke PDF.
      2. `[📥 Export ke Excel]`: Mengunduh file spreadsheet `.xls` log mutasi sesuai rentang tanggal yang dipilih.
  - **Dokumen Laporan Formal A4 Landscape (`resources/views/custom/components_mutation_report.blade.php`)**:
    - Mengusung tata letak resmi PT Bestari Mulia: Kop surat resmi, nomor dokumen dinamis `RPT-IT-MUT-YYYYMM`, tanggal & jam cetak (WIB), identitas pencetak, dan teks label periode dinamis.
    - Bento KPI Summary Box: Total Transaksi, Dipasang ke Aset (Out), Dicopot / Gudang (In), Registrasi Baru, dan Akumulasi Unit Fisik.
    - Tabel audit mutasi rapi dan bergaris tajam dengan penyesuaian CSS cetak `@media print` (menyembunyikan floating action bar dan memaksimalkan kontras cetak).
    - Blok 3 Tanda Tangan Formal: Dibuat Oleh (Teknisi IT), Diperiksa Oleh (IT Unit Head), dan Mengetahui (Dept Head).
  - **Backend Controller & Routing**:
    - Menambahkan method `componentMutationReport(Request $request)` pada `HardwareAnalisaController.php`.
    - Mendaftarkan rute `components/mutation-report` pada `routes/web/components.php` dan `routes/web.php`.
    - Sukses dideploy ke server produksi via `deploy_bmsnipeit.py`.

## [1.9.21] - 2026-11-10 08:30
### Added
- **Sub-Menu & Halaman Khusus Log Mutasi Komponen (`/components/mutation-log`)**:
  - **Penambahan Submenu Log Mutasi**: Menambahkan item menu `Log Mutasi` pada dropdown *treeview* Components di sidebar utama (`resources/views/layouts/default.blade.php`), lengkap dengan ikon `fa-history text-yellow`, pengecekan active state yang presisi, dan perbaikan filter active pada menu `List All`.
  - **Modul Jejak Audit & Mutasi Komponen Lengkap (`resources/views/custom/components_mutation_log.blade.php`)**:
    - **4 Bento KPI Metrik Mutasi**: Kartu metrik responsif AdminLTE untuk *Total Transaksi*, *Dipasang ke Aset (Out / Checkout)*, *Dicopot / Masuk Gudang (In / Checkin)*, dan *Registrasi Stok Baru (Create)*.
    - **Filter Mutasi Komprehensif**: Filter dinamis berdasarkan Tipe Aksi (*Checkout, Checkin from, Create, Update, Delete*), Kategori Komponen (dropdown dinamis), Rentang Tanggal (Dari Tanggal & Sampai Tanggal), dan Pencarian Instan (mencakup Nama Part, Serial S/N, Model Number, Tag Aset, Nama Aset PC/Server, Nama Admin/Teknisi, serta Catatan Transaksi).
    - **Tabel Log Mutasi Terstruktur**: Kolom No, Tanggal & Jam Mutasi (WIB), Badge Jenis Mutasi dengan kode warna khusus, Kategori, Komponen Part (dengan link detail dan penanda soft-delete), Kuantitas Mutasi (`-1`, `+1`, unit), Target Aset (Nama PC/Server + Tag Aset dengan link ke hardware), Eksekutor/Teknisi, serta Catatan Keperluan.
    - **Pagination & Pilihan Baris**: Dukungan pagination Laravel (`25`, `50`, `100` baris) dengan preservasi seluruh parameter query filter aktif (`appends($request->all())`).
  - **Fitur Export Rekapitulasi Mutasi ke Microsoft Excel (`.xls`)**:
    - Menyediakan template spreadsheet resmi `resources/views/custom/components_mutation_excel.blade.php` via parameter `?export=excel`.
    - Dilengkapi banner header resmi PT Bestari Mulia, rincian kriteria filter aktif, Bento KPI summary, serta tabel audit mutasi dengan formatting nomor dan teks serial/tag yang aman dari pemangkasan Excel.
  - **Backend Controller & Routing**:
    - Menambahkan method `componentMutationLog(Request $request)` pada `HardwareAnalisaController.php` dengan eager loading relasi polymorphic `item` (Component), `target` (Asset/User), dan `adminuser` (User) dengan klausa `withTrashed()`.
    - Mendaftarkan rute `components/mutation-log` pada `routes/web/components.php` serta alias rute pada `routes/web.php`.
    - Menambahkan mapping deployment pada `scripts/deployment/deploy_bmsnipeit.py` dan sukses dideploy serta diverifikasi langsung pada server produksi BMSnipeIT.

## [1.9.20] - 2026-11-09 14:25
### Added
- **Sub-Menu & Halaman Khusus Akumulasi Stok Komponen per Kategori (`/components/stock-summary`)**:
  - **Sidebar Dropdown Treeview Components**: Mengubah menu *single-link* Components pada `resources/views/layouts/default.blade.php` menjadi submenu *treeview* yang mencakup:
    1. `Semua Komponen` (Tabel standar bawaan Snipe-IT: `route('components.index')`).
    2. `Akumulasi Stok` (Halaman akumulasi hierarkis baru: `route('components.stock_summary')`).
    3. `Tambah Komponen` (Form registrasi komponen baru: `route('components.create')`).
  - **Dedicated View Akumulasi Stok (`custom/components_stock_summary.blade.php`)**:
    - **Fitur Export Rekapitulasi Stok ke Excel (`.xls`)**: Menambahkan tombol dan backend handler export spreadsheet Microsoft Excel lengkap dengan 2 bagian terstruktur: Ringkasan Stok per Kategori serta Rincian Lengkap Seluruh Item Komponen Ready (Kategori, Nama Part, Model, Serial S/N, Lokasi Gudang, Total, Sisa, Status) dengan styling tabel resmi.
    - **Input Search Proporsional & Ringkas**: Memperkecil lebar kotak input pencarian menjadi 260px (tinggi 28px) dengan ikon kaca pembesar yang pas dan presisi sehingga tidak lagi membentang panjang berlebih melintasi layar.
    - **Restorasi Ukuran Proporsional 4 Bento KPI Card**: Mengembalikan 4 kartu ringkasan metrik (Kategori Ready, Total Fisik, Terpasang di Aset, dan Sisa Ready) menjadi besar dan proporsional seperti semula dengan font angka 26px, ikon beraksen warna (aqua, purple, yellow, green), serta deskripsi ringkas, sembari mempertahankan baris tabel di bawahnya tetap rapi dan compact.
    - **Compact Table Layout (Mode Rapat)**: Memperkecil padding baris tabel kategori (`6px 10px`) dan sub-tabel rincian komponen (`4px 8px`), mengecilkan font header, serta merampingkan bento info-box (`52px`) agar muat lebih banyak data tanpa perlu scroll berlebih.
    - **Live Search Realtime Vanilla JS (Bebas Lag & Dependensi)**: Mengimplementasikan handler `oninput="filterComponentStock(this.value)"` berbasis Vanilla JS native yang langsung mengeksekusi filter instan secara realtime: menyembunyikan kategori yang tidak cocok, otomatis membuka (*auto-expand*) kategori dan komponen yang sesuai dengan kata kunci (seperti `ssd`, `ram`, `psu`), serta menampilkan badge jumlah kategori yang cocok.
    - **Filter Eksklusif Stok Tersedia (Ready Only)**: Menghilangkan seluruh baris komponen yang berstatus habis (`sisa == 0`) dari sub-tabel rincian komponen agar teknisi hanya melihat stok fisik yang siap deploy/checkout tanpa terganggu unit yang telah terpasang.
    - **Filter Kategori Aktif**: Kategori yang ditampilkan otomatis disaring hanya pada kategori yang memiliki sisa stok tersedia (`totalRemaining > 0`).
    - **Bento KPI Bar**: Ringkasan Total Kategori Komponen, Total Unit Fisik, Terpasang di Aset, dan Sisa Stok Ready to Deploy.
    - **Hierarchical Collapsible Table**: Tabel kategori komponen interaktif yang dapat di-klik untuk membuka/menutup rincian seluruh item komponen (Nama, Model, Serial, Gudang, Total, Terpakai, Sisa, Status, dan Tombol Checkout/Detail).
    - **Progress Bar Ketersediaan**: Indikator persentase ketersediaan stok fisik per kategori.
    - **Toolbar Interaktif Cerdas**: Live instant search (kategori, nama part, model, serial) dengan auto-expand, filter chip cepat (`Semua`, `Ready Saja`, `Stok Habis`), serta tombol `[Buka Semua]` dan `[Tutup Semua]`.
  - **Backend Controller & Routing**:
    - Menambahkan method `componentStockSummary` pada `HardwareAnalisaController.php` dengan eager loading relasi Category, Component, dan Location.
    - Mendaftarkan rute `components/stock-summary` pada `routes/web/components.php` (diprioritaskan sebelum resource controller) serta alias fallback pada `routes/web.php`.
    - Mengintegrasikan deployment otomatis dan backup remote aman via `deploy_bmsnipeit.py`.


## [1.9.19] - 2026-10-07 16:30
### Added
- **Integrasi Reverse Lookup Tabel Database Plugin Barang Rusak (BS) & Form Analisa Hardware (FAH) ke Track Cepat**:
  - **Reverse Lookup Langsung ke Database Scrap & FAH**: Mengintegrasikan pencarian instan pada tabel WordPress `bmkb_wp_2tqty.9VlGW_bm_hw_scrap` (Barang Rusak) dan `bmkb_wp_2tqty.9VlGW_bm_hw_fah` (FAH). Memungkinkan pencarian menggunakan Kode BS (seperti `BS-0800`, `BS-0650`, `BS-0900`) maupun Nomor FAH (seperti `06//F-AH/IT-BM/07/2026`) untuk secara otomatis mengidentifikasi dan menampilkan detail aset terkait (`CAM-230613006`).
  - **Dukungan Foto Fisik Barang Rusak (Manual BS Attachment)**: Mengakomodasi kolom gambar baru (`gambar_1`, `gambar_2`) dari tabel scrap BMKB sehingga foto kerusakan barang yang diunggah saat input manual BS tampil sebagai thumbnail interaktif pada Seksi 3 (Data BS).
  - **Status Verifikasi Audit & Lokasi Dus**: Menampilkan label status audit terkini (`Sudah verifikasi audit` / `Belum verifikasi audit`) dan nomor penempatan kardus (`dus_no: DUS 8`) pada kartu rekaman BS.
  - **Visualisasi Hasil Analisa Kerusakan FAH**: Seksi 2 (Data FAH) kini menampilkan rincian indikasi kerusakan, tindakan pemeriksaan, hasil analisa, serta foto fisik dari tabel FAH BMKB.

## [1.9.18] - 2026-10-02 12:55
### Added
- **Dukungan Pencarian Komponen Terhapus / Diarsipkan (Soft-Deleted / Trashed Components & Audit Log)**:
  - **Pencarian Fallback ke Arsip Komponen**: Menambahkan pencarian `Component::onlyTrashed()` dan pencarian referensi log pada `action_logs` ketika kode komponen (seperti `COM-260227009`) tidak ditemukan di tabel komponen aktif.
  - **Banner Arsip Komponen Terhapus (Visual Warning)**: Menampilkan banner peringatan arsip bernuansa peringatan oranye/merah yang mencolok jika komponen yang dicari berstatus terhapus, lengkap dengan tanggal penghapusan (`deleted_at`), peringatan status arsip, dan badge status `[ ARSIP / TRASH ]`.
  - **Riwayat Lengkap Rekaman Komponen Terhapus**: Menampilkan seluruh data master (tipe, kategori, model no, PO, pembuat/penghapus) serta riwayat audit mutasi (waktu pembuatan dan penghapusan oleh admin) secara transparan untuk keperluan investigasi audit.
  - **Dukungan Parameter Fleksibel**: Endpoint `/track-cepat/search` kini mendukung pembacaan parameter `query` maupun `q`.

## [1.9.17] - 2026-10-02 12:48
### Added
- **Modul Smart Unified Track Cepat (Dukungan Pelacakan Komponen & Relasi Dua Arah Aset ↔ Komponen)**:
  - **Omni-Search Engine Cerdas**: Input pencarian kini mendukung Tag Aset (`PBM-...`), Kode Komponen (`COM-...`), Serial Number RAM/SSD/Hardisk, No. BS, No. FAH, maupun No. SJ.
  - **Pencarian Master & Status Stok Komponen (`result_type: component`)**:
    - Bento KPI Bar: Total Kuantitas, Sedang Terpasang di Aset, Sisa Stok Tersedia (Ready to Deploy), dan Kategori Komponen.
    - Tabel Master Komponen: Nama, Serial/Kode COM, Model No, PO/Pembelian, Harga, Lokasi Gudang Penyimpanan, dan Catatan.
    - **Tabel Daftar Unit Aset Penampung**: Menampilkan seluruh PC / Laptop yang sedang menggunakan komponen tersebut lengkap dengan Tag Aset (Hyperlink), Nama PC, Status Aset, Lokasi, PIC Pengguna, Qty Dipasang, dan Tanggal Pemasangan.
    - **Tabel Riwayat Mutasi & Audit Log Komponen**: Rekaman log transaksi checkout to asset, checkin, update, dan nama admin eksekutor.
  - **Relasi Dua Arah pada Detail Aset (`result_type: asset`)**:
    - Menambahkan **Seksi 2.5: 🧩 Komponen Tambahan Terpasang**: Menampilkan daftar seluruh komponen RAM, SSD, HDD, dan part pengganti yang di-checkout ke unit PC/Laptop tersebut dari tabel `components_assets`.
  - **Filter Mode Switcher Pills**: Tombol filter cepat di atas kotak pencarian (`[ 🌐 Semua (Auto-Detect) ]`, `[ 💻 Khusus Aset IT ]`, `[ 🧩 Khusus Komponen ]`).
  - **Contoh Pencarian Cepat (*Quick Chips*)**: Tautan instan barcode contoh untuk mempermudah pengujian staf IT.

## [1.9.16] - 2026-09-15 15:15
### Fixed
- **Perbaikan Prioritas Pencarian Track Cepat (Active Assets vs Soft-Deleted/Arsip)**:
  - Memperbaiki algoritma query pencarian pada endpoint `/track-cepat/search` agar selalu memprioritaskan aset aktif (`deleted_at IS NULL`) sebelum mencari ke arsip aset yang terhapus (*trashed*).
  - Mengurutkan hasil pencarian berdasarkan kecocokan eksak (`asset_tag` / `serial`) dan ID terbaru (`id DESC`), sehingga aset aktif seperti `PBM-230411129` (ID: 226, Status: Asset Stock) tidak tertimpa oleh record lama yang telah dihapus pada tahun 2023 (ID: 182).
  - Tetap mempertahankan fitur pencarian fallback ke arsip terhapus jika memang unit tidak memiliki duplikat aset aktif.

## [1.9.15] - 2026-09-15 08:25
### Added
- **Modul Dual-Mode 'Pinjam & Kembali' (Quick Asset Loan & Return) Standar Snipe-IT**:
  - Penambahan menu sidebar baru **`🤝 Pinjam & Kembali`** dengan Tab Switcher interaktif:
    1. **Mode Pinjam Unit**:
       - Scan/ketik Barcode Tag Aset / Serial dengan preview realtime.
       - Pilihan target peminjam fleksibel: **Karyawan / User** (dengan auto-detect PT & lokasi) vs **Lokasi / Ruangan / Event**.
       - Form rencana tanggal pengembalian (*Expected Return Date*) dan catatan keperluan dinas/event.
       - Status akhir unit otomatis diset ke **`🟡 Asset Dipinjamkan` (Status ID: 14)**.
    2. **Mode Pengembalian Unit (Return to Stock)**:
       - Default lokasi pengembalian otomatis diarahkan ke **`KRIAN - GEDUNG TIMUR - RUANG OFFICE IT` (ID: 36)**.
       - Status akhir unit otomatis dikembalikan menjadi **`🔵 Asset Stock` (Status ID: 2 / Ready to Deploy)** (juga tersedia pilihan status jika unit rusak/butuh perbaikan).
       - Backend handler `POST /custom/loan-checkin` yang mengeksekusi *standard checkin*, disassociates target peminjam, menyelaraskan lokasi fisik & RTD, memicu event `CheckoutableCheckedIn`, dan mencatat riwayat resmi di `Actionlog`.
  - Tombol bantuan panduan bercahaya (*vibrant glowing guide*) dengan visual diagram alur peminjaman dan pengembalian unit.

## [1.9.13] - 2026-09-14 14:55
### Fixed
- **Perbaikan Focus Trap & Select2 Dropdown Search di dalam Modal Update Lokasi Cepat**:
  - Menghapus atribut `tabindex="-1"` pada modal container Bootstrap untuk mencegah `enforceFocus` mencuri dan menutup search box Select2 saat diklik.
  - Mematikan event listener `enforceFocus` Bootstrap modal saat modal ditampilkan (`$(document).off('focusin.modal')`).
  - Menambahkan styling `z-index: 99999999 !important` pada `.select2-container--open`, `.select2-dropdown`, dan `.select2-search__field`.
  - Menginisialisasi ulang Select2 secara otomatis setelah container override `#relocate-user-override-box` selesai di-slide down.

## [1.9.12] - 2026-09-14 14:45
### Added
- **Fitur Pemilihan / Override Fleksibel Perusahaan (PT) & Lokasi Kerja serta Auto-Update Profil Karyawan**:
  - Penambahan box kontrol terpadu di bawah dropdown Karyawan yang menyediakan dropdown eksplisit:
    1. `🏢 Perusahaan (PT) Aset` (seluruh opsi Company terdaftar).
    2. `📍 Lokasi Kerja / Penempatan` (seluruh opsi Location terdaftar).
  - Penanganan kasus profil user kosong/belum lengkap (muncul badge peringatan ramah `⚠️ Profil Karyawan belum memiliki data PT / Lokasi lengkap`).
  - Fitur checkbox pintar: `☑️ Sekaligus perbarui & simpan PT dan Lokasi ini ke profil Karyawan` (memperbarui profil user di tabel `users` database secara otomatis saat submit).
  - Sinkronisasi penuh ke aset (`location_id`, `rtd_location_id`, `company_id`).

## [1.9.11] - 2026-09-14 14:40
### Added
- **Desain Tombol Panduan Menyala Redup (Vibrant Pulse Glow Button)**:
  - Mengubah styling tombol panduan menjadi gradient amber/oranye menyala (`#ff9800` ke `#e65100`) dengan efek animasi napas berpendar (*soft pulsing glow* `@keyframes pulse-glow-amber`).
  - Penambahan ikon bohlam bercahaya (`💡`) dengan drop shadow untuk menarik perhatian pengguna tanpa mengganggu kenyamanan visual.

## [1.9.10] - 2026-09-14 14:38
### Added
- **Panduan & Diagram Alur Kerja Interaktif pada Modal Update Lokasi Cepat**:
  - Penambahan tombol interaktif **`[ 💡 Panduan & Diagram Alur ]`** di bagian atas modal penempatan aset.
  - Panel diagram alur kerja visual lipat (*collapsible cards*) 4 tahap lengkap:
    1. Scan/Ketik Tag Aset (Deteksi status & PT asal).
    2. Pemilihan Target (Lokasi Pabrik vs Karyawan/User).
    3. Smart Auto-Sync Cabang & PT Otomatis.
    4. Eksekusi Checkout 2 Tahap (Auto-checkin & Checkout baru dengan pencatatan History).
  - Penjelasan aturan audit trail dan transparansi relokasi aset antar cabang.

## [1.9.9] - 2026-09-14 14:32
### Added
- **Smart Auto-Sync Cabang, Lokasi, dan PT pada Modul Update Lokasi Cepat**:
  - Penambahan badge info live deteksi otomatis cabang karyawan (`🏢 Perusahaan (PT)` & `📍 Lokasi Kerja`) saat memilih user di dropdown modal.
  - Penambahan badge info otomatis perusahaan penanggung jawab lokasi saat memilih relokasi ke lokasi fisik.
  - Auto-sinkronisasi penuh: saat aset di-relokasi/checkout ke Karyawan atau Lokasi baru, sistem secara otomatis menyinkronkan `location_id` (Lokasi Terpasang), `rtd_location_id` (Default/Home Location), dan `company_id` (Perusahaan/PT) pada data aset di database.
  - Penambahan kolom `PT (Company)` pada kartu *Preview Detail Aset Terdeteksi*.

## [1.9.8] - 2026-09-14 14:02
### Added
- **Modul Update Lokasi Cepat / Relokasi Checkout Cepat (`/custom/relocate-checkout`)**:

  - Menambahkan menu aksi cepat **`Update Lokasi Cepat`** pada Sidebar Kiri (posisi di atas menu *Perbaikan Cepat*).
  - Modal terpadu dengan scan/ketik Barcode & Tag Aset, auto-lookup data realtime (Foto, Nama, Lokasi, Assignee, Status).
  - Pilihan fleksibel target relokasi: **Lokasi / Ruangan Pabrik** (`App\Models\Location`) atau **Karyawan / Personil** (`App\Models\User`).
  - Alur otomatis 2 tahap standar Snipe-IT: Auto-checkin dari target sebelumnya ➔ Auto-checkout ke target lokasi/user baru dengan status `Asset Terpasang` (ID: 4).
  - Sinkronisasi otomatis `location_id` dan `rtd_location_id` serta pencatatan resmi ke `Actionlog` (Audit Trail & History).

### Added
- **Penyempurnaan Modul Track Cepat (Seksi 4 Plugins Barang Keluar)**: Integrasi query langsung ke tabel database `bmkb_wp_2tqty.bm_inv_barang_keluar` dengan hak akses MySQL terverifikasi.
- **Pembersihan Fallback Surat Jalan**: Menghilangkan tampilan fallback checkout internal bersimbol `-` pada Seksi 4 dan menggantinya dengan notifikasi informatif *"Tidak ada transaksi Surat Jalan (SJ) keluar untuk aset ini (Plugins Barang Keluar)"*.
- **Reverse Lookup No. SJ**: Mendukung pencarian instan berdasarkan No. Transaksi Sistem / Surat Jalan (contoh: `IT-K-2608-00005`) untuk menampilkan data aset terkait.
- **Snapshot Backup Kustomisasi Stabil**: Pencadangan penuh seluruh modul kustom Snipe-IT (Track Cepat, Analisa Hardware, Observers, dan Listeners).

## [1.9.6] - 2026-08-27 11:04
### Added
- **Auto Code Generator Komponen (`COM-YYMMDDXXX`)**: Menambahkan generator otomatis kode komponen pada antarmuka penambahan Komponen baru (`/components/create`).
- **Format Kode Otomatis**: Menghasilkan kode unik dengan prefix `COM-` + Tanggal `YYMMDD` + Nomor Urut 3 digit (contoh: `COM-260827001`).
- **Auto Pre-Fill & Interactive Buttons**: Mengisi bidang `Serial` dan `Name` secara otomatis saat halaman dibuka serta menyediakan tombol interaktif *Auto Generate Kode COM*.

## [1.9.5] - 2026-08-24 23:53
### Added
- **Integrasi Direct Table Lookup Plugins Barang Keluar (`bmkb_wp_2tqty.bm_inv_barang_keluar`)**: Seksi 4 kini menarik data transaksi barang keluar secara terpadu langsung dari tabel database plugin Barang Keluar (`bm_inv_barang_keluar`).
- **5 Kolom Tepat Seksi 4**: Menyajikan 5 kolom persis permintaan pengguna (`Kode Barang`, `Nama Barang`, `No. SJ`, `Tujuan`, `Dibuat Tanggal`).
- **Reverse Lookup Pencarian No. SJ**: Fitur pencarian kini mendukung input Nomor Surat Jalan / No Transaksi Sistem (contoh: `IT-K-2608-00005`) untuk melacak aset terkait secara otomatis.

## [1.9.4] - 2026-08-24 23:42
### Added
- **Modul Track Cepat Aset IT (`/track-cepat`) - Seksi 4 DATA BARANG KELUAR**:
  - Menambahkan Seksi 4 baru khusus **DATA BARANG KELUAR (INVENTORY BARANG KELUAR)** setelah Seksi 3 (DATA DI BS).
  - Melakukan lookup terpadu ke tabel transaksi pengeluaran/pinjam/distribusi (`asset_transactions` & `action_logs` checkout/checkin).
  - Menyajikan rincian Tipe Transaksi (Badge), Tanggal Keluar, Dikeluarkan Oleh, Target/Penerima/Lokasi Tujuan, dan Catatan Keperluan.

## [1.9.3] - 2026-08-24 16:59
### Added
- **Modul Track Cepat Aset IT (`/track-cepat`)**:
  - Menambahkan fitur pencarian terbalik (*Reverse Lookup*) berdasarkan Kode BS (e.g. `BS-0814`, `BS-0835`, `BS-0819`) dan No. FAH (e.g. `10//F-AH`).
  - Menambahkan tombol interaktif `📖 Panduan & Alur Kerja` dan Modal Pop-Up Panduan Penggunaan langkah 1 s/d 5.
  - Menambahkan Badge Versi `v1.9.3` dan timestamp pembaruan terakhir `2026-08-24 16:59 WIB` pada Card Header dan Modal Panduan.

Semua perubahan penting pada plugin bmsnipeit akan didokumentasikan di sini.

## [1.9.2] - 2026-08-24 15:56
### Added
- Modul Baru **Track Cepat Aset IT** (`/hardware/track-cepat` & tombol sidebar menu `Track Cepat`).
- Penyajian hasil pencarian terpadu dalam **3 Seksi Utama Terstruktur**:
  1. **Data di Snipe-IT**: Detail utama aset, foto visual, status real-time (aktif/perbaikan/rusak/kanibal/deleted), serta hyperlink ke detail aset & peminjam.
  2. **Data di FAH (Form Analisa Hardware)**: Detail spesifikasi processor, RAM, disk 1 & 2, OS, IP & MAC address, status Antivirus McAfee, serta hyperlink ke dashboard FAH.
  3. **Data di BS (Berita Acara Barang Rusak & Histori)**: Deteksi otomatis Kode BS (`BS-0819`, `BS-0814`, `BS-0826`), tabel histori perbaikan/maintenance, serta tabel action logs audit trail.

## [1.9.1] - 2026-08-04 08:58
### Removed
- Mengosongkan widget banner atas *Status Foto Fisik Aset* dan merapikan layout dashboard agar berfokus penuh pada widget rincian per perusahaan di kolom kanan di atas tabel *Locations*.


### Added
- Widget Dashboard **Dokumentasi Foto Fisik Aset (Laporan OKR)**: Menampilkan kelengkapan foto aset (88.3% berfoto, 164 unit belum berfoto).
- Widget Dashboard **Kurang Foto Fisik Aset Per Perusahaan (OKR)** di atas tabel *Locations*: Menampilkan rincian kekurangan foto per perusahaan (PT BM Bali 70 unit, Kediri 28 unit, Bestari Mulia 22 unit, Samarinda 13 unit, Makasar 12 unit, dll.) lengkap dengan mini progress bar dan tombol filter cepat.

### Changed
- Penyelarasan Alur Backend **Perbaikan Cepat** (`checkin_to_repair.process`):
  1. Otomatis Melakukan **Check-in** (melepas assignment dari User / lokasi asal & menyimpan `last_checkin`).
  2. Otomatis Mengubah Lokasi Fisik Perangkat ke **`KRIAN - GEDUNG TIMUR - RUANG OFFICE IT`** (Location ID 36).
  3. Otomatis Set Status Label Aset ke **`Asset Dalam Perbaikan`** (Status ID 7).
  4. Memicu Event `CheckoutableCheckedIn` untuk Pencatatan Activity Log & Kirim Notifikasi Telegram.

## [1.8.0] - 2026-08-03 10:09
### Added
- Form Terpadu **"Proses & Selesai Upgrade"** pada tabel Analisa Hardware & Laporan Progress Upgrade.
- Tombol **`[✅ Selesai Upgrade]`** yang membuka modal dialog 4-in-1:
  1. Auto-update spesifikasi Processor Baru & RAM Baru di Snipe-IT DB.
  2. Integrasi **Component Checkout** otomatis dari stok Komponen Snipe-IT (`components` & `components_assets`).
  3. Pencatatan otomatis **Log Record Maintenance** resmi (*Hardware Upgrade*) per aturan Double-Update Rule 18.
  4. Pengubahan status aset otomatis dari `Terjadwal Upgrade` ➔ `Asset Terpasang` (ID 4) & memperbarui progress bar real-time.


### Added
- Fitur **Filter Lengkap Agenda Cleaning** (Tahun, Perusahaan, Kategori Aset, Lokasi/Cabang, Status Cleaning, dan Status Tiket HESK) persis sejalan dengan plugin `maintenance-monitoring`.
- Fitur **Generate Tiket HESK ITSM Terpilih (Bulk Action)**: Dapat mencentang daftar agenda dan memproduksi tiket HESK massal secara aman.
- Fitur **Sinkronisasi Dua Arah HESK ITSM & Snipe-IT**: Ketika tiket HESK berstatus `Resolved` (status 3), status agenda cleaning otomatis berubah menjadi `Sudah Maintenance` dan memperbarui tanggal realisasinya.
- Jaminan Keamanan Database: Seluruh data relasi tiket HESK tersimpan independen tanpa mengubah skema tabel core Snipe-IT.


### Added
- Modul & sub-menu baru **Analisa Hardware -> Agenda & Laporan Cleaning** (perancangan pemeliharaan rutin 1 tahun kalender).
- Fitur **Generate Agenda Cleaning (1-Click)** untuk menarik seluruh aset hardware aktif (PC, Laptop, CCTV, Printer, AP, Server) ke dalam agenda tahunan.
- Fitur **Auto-Sync dari Log Maintenance Snipe-IT** berbasis kata kunci (`Cleaning`, `Pembersihan`, `Preventive`) untuk memperbarui status realisasi secara otomatis.
- Fitur **Cetak Laporan Formal (A4 Landscape)** dengan ringkasan ketercapaian (%), tabel rincian agenda per lokasi & perusahaan, serta footer resmi *"Generated Report by bmsnipeit"*.


### Added
- Widget baru **Agenda Upgrade Hardware PC Non-Core** pada Dashboard Utama Snipe-IT.
- Bilah kemajuan (*Progress Bar*) persentase upgrade selesai vs sisa PC non-Core secara real-time.
- Tombol akses cepat dari Dashboard ke halaman *Kelola Terjadwal* dan *Laporan Progress*.


### Added
- Sub-menu baru **Analisa Hardware -> Laporan Progress Upgrade** untuk pemantauan persentase kemajuan upgrade hardware.
- Fitur **Ambil Snapshot Progress (`createSnapshot`)** untuk menyimpan milestone kemajuan sisa unit yang perlu di-upgrade.
- Fitur **Cetak Laporan Formal (A4 Landscape)** dengan tata letak resmi PT Bestari Mulia, grafik summary, tabel rincian aset terjadwal upgrade, serta kolom tanda tangan verifikasi IT & Manajemen.


### Added
- Penambahan menu sidebar baru **Analisa Hardware -> CPU Intel (Non-Core)** untuk analisis & pemetaan penjadwalan upgrade perangkat PC/Laptop.
- Pengelompokan data spesifikasi CPU Intel non-Core (Pentium, Celeron, Atom, Dual Core) dengan informasi Pemakai, Perusahaan, RAM, Kategori, serta Status Asset.
- Fitur filter berdasarkan Perusahaan, Status Asset, dan Pencarian teks cepat beserta fitur Export data ke format CSV / Excel.


### Added
- Penambahan penampil aset 3 hari menjelang batas pengembalian (H-3) pada widget Dashboard Snipe-IT (`widget-overdue-loans`).

### Changed
- Mengubah judul widget menjadi "Aset Dipinjam Melewati / Mendekati Batas Kembali" dan memperbarui indikator status visual (Red untuk Terlambat, Yellow untuk Jatuh Tempo Hari Ini, Blue untuk H-1 s.d H-3).

## [1.1.0] - 2026-06-27 12:17
### Added
- Integrasi observer sinkronisasi lisensi CCTV (Kategori 16 ke Kategori 63).
- Widget stok komponen per kategori yang collapsible dan terurut berdasarkan sisa stok.
- Fitur live search pada widget stok komponen per kategori dengan pencarian dinamis (auto-expand & filter kategori/komponen).
- Widget riwayat mutasi masuk/keluar komponen baru (widget-component-mutations) pada kolom kiri dengan fitur live search.

### Changed
- Dashboard widget menjadi drag-and-drop sortable menggunakan jQuery UI.
- Menyusun ulang default urutan dashboard widget: Recent Activity & Stok Komponen di sebelah kiri, grafik status Pie Chart dipindah ke bagian akhir sebelah kanan.
- Mengubah key localStorage layout dashboard ke `_v3` untuk mereset posisi visual widget bagi pengguna lama agar mengikuti tata letak default yang baru.
- Memperbaiki kontras warna teks, link, dan baris tabel detail pada Dark Mode menggunakan CSS RGBA transparan.
- Memperkecil padding pembungkus kolom pencarian (6px) dan mengubah latar belakangnya menjadi transparan agar lebih ringkas dan menyatu dengan widget.
