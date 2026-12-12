# SIMORIN (Sistem Informasi Manajemen Orinamia)

<p align="center">
  <img src="https://img.shields.io/badge/Entitas-PT%20Cahaya%20Binar%20Berlian-6E387A?style=for-the-badge" alt="PT Cahaya Binar Berlian">
  <img src="https://img.shields.io/badge/Brand-ORINAMIA%20Daily%20Wear-8E4B9E?style=for-the-badge" alt="Orinamia Daily Wear">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/Database-MySQL%20%2F%20MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL / MariaDB">
  <img src="https://img.shields.io/badge/PHPUnit-22%20Passed%20(288%20Assertions)-1E7E4E?style=for-the-badge" alt="PHPUnit Passed">
</p>

SIMORIN adalah aplikasi web manajemen operasional konveksi berbasis **Make-to-Order (MTO)** milik **PT Cahaya Binar Berlian** (**ORINAMIA Daily Wear & Konveksi**). Aplikasi ini menangani profil perusahaan publik, pencatatan pesanan seragam custom, penagihan dua termin (Uang Muka / DP dan Pelunasan), pengadaan bahan baku dengan snapshot harga riil, serta laporan penjualan, pembelian, dan piutang siap cetak.

Dokumen spesifikasi kebutuhan lengkap tersedia di [`docs/Dokumen_Spesifikasi_Kebutuhan_Sistem_SIMORIN.docx`](docs/Dokumen_Spesifikasi_Kebutuhan_Sistem_SIMORIN.docx).

### Batasan Sistem
Sistem SIMORIN mencakup pengelolaan data master (pelanggan, supplier, bahan baku, dan akun pengguna), pencatatan pesanan penjualan, penerbitan faktur DP dan pelunasan, pencatatan pembayaran dua termin, pencatatan pengiriman dan tanggal kirim, pengadaan bahan baku, serta laporan penjualan, pembelian, dan piutang. Proses penawaran dan negosiasi, pembuatan PO dan MOU, pembuatan pola dan sampel, pengiriman bahan ke mitra konveksi dengan surat jalan, proses produksi (potong, jahit, pemberian label), serta quality control berada di luar cakupan sistem dan tetap dijalankan secara manual sesuai alur kerja Orinamia.

---

## Daftar Isi

1. [Profil Perusahaan & Legalitas](#profil-perusahaan--legalitas)
2. [Tumpukan Teknologi](#tumpukan-teknologi)
3. [Modul & Fitur Utama](#modul--fitur-utama)
4. [Aturan Bisnis (Business Rules)](#aturan-bisnis-business-rules)
5. [Arsitektur Direktori & Skema Database](#arsitektur-direktori--skema-database)
6. [Hak Akses Pengguna (RBAC)](#hak-akses-pengguna-rbac)
7. [Panduan Instalasi Lokal](#panduan-instalasi-lokal)
8. [Akses Aplikasi via Jaringan Lokal (LAN / Wi-Fi)](#akses-aplikasi-via-jaringan-lokal-lan--wi-fi)
9. [Pengujian & Standar Kode](#pengujian--standar-kode)
10. [Tim Pengembang & Alur Branch Git](#tim-pengembang--alur-branch-git)

---

## Profil Perusahaan & Legalitas

| Informasi | Detail Resmi |
|---|---|
| **Entitas Hukum** | PT Cahaya Binar Berlian |
| **Merk Dagang** | ORINAMIA Daily Wear & Konveksi |
| **SK Kemenkumham RI** | `AHU-0202685.AH.01.30. Tahun 2024` |
| **NIB** | `2104240036065` |
| **Tahun Berdiri** | Agustus 2015 |
| **Rekening Resmi** | Bank Syariah Indonesia (BSI) `7273909413` a/n PT Cahaya Binar Berlian |
| **Workshop Produksi** | Jl. Cibodas Raya No. 10 D Perum 1, Karawaci, Tangerang, Banten |
| **Atelier Administrasi** | Jl. Tongkol Raya No. 20C Perum 1, Karawaci, Tangerang |
| **Hotline / WhatsApp** | `0857 1610 7394` |

**Klien & Mitra Instansi:** Novotel Hotels, Omar Hotel, Grand Mirah Hotel, RS Sari Asih, RS An-Nisa Tangerang, RSIA Bunda Sejati, HIPKABI Banten, NAKES PRO Volunteer, BAZNAS, Dompet Dhuafa, Rumah Zakat, dan PT DNP Indonesia.

---

## Tumpukan Teknologi

| Lapisan | Teknologi |
|---|---|
| **Backend** | PHP `^8.3` (teruji di PHP 8.4), Laravel `^13.17` |
| **Database** | MySQL / MariaDB (`InnoDB`, `utf8mb4_general_ci`) |
| **Frontend & UI** | Blade Templates, CSS Design Tokens (Light & Dark Mode WCAG AA), Alpine.js 3 |
| **Tipografi** | `Newsreader` (Display Serif), `Plus Jakarta Sans` (UI Sans & angka tabular ramah baca) |
| **Ikon & Animasi** | Phosphor Icons (`@phosphor-icons/web`), GSAP 3 + ScrollTrigger, Anime.js |
| **Pengujian & Linter** | PHPUnit 12 (`DatabaseTransactions`), Laravel Pint (`^1.27`) |

---

## Modul & Fitur Utama

### 1. Halaman Publik & Profil Perusahaan (`/`)
- Menampilkan identitas resmi PT Cahaya Binar Berlian, standar jahitan ISO 4915 (perbandingan komparasi jahitan interaktif), dan katalog karya atelier.
- Studio warna interaktif untuk **13 palet seragam medis OKA** (Katun Toyobo Fodu 210 GSM).
- **Kalkulator Estimasi Biaya (`/#kalkulator`)** dengan pilihan jenis kain (*Toyobo Fodu*, *American Drill*, *Ripstop*) serta tombol preset komitmen DP (**30%**, **50%**, **100%**) yang menghitung otomatis Termin I (DP) dan Termin II (Pelunasan).
- Mode Terang dan Mode Gelap yang tersimpan di `localStorage` (`orinamia-theme`) dan sinkron dengan portal internal.

### 2. Autentikasi & Manajemen Akun (`/login`, `/akun`)
- Login berbasis `username` dan `password` dengan tombol *show/hide password* (`ph-eye` / `ph-eye-slash`) yang mendukung navigasi keyboard.
- Manajemen akun pengguna khusus **Owner / Pimpinan** (berkedudukan di atas Admin Operasional) lengkap dengan kolom **Tanggal Pendaftaran**, proteksi akun sendiri/Owner terakhir, dan guard *foreign key* agar penghapusan akun yang terikat transaksi tidak pernah memicu error `SQLSTATE[23000]`.

### 3. Dashboard Eksekutif (`/dashboard`)
- Menampilkan ringkasan omzet penjualan, total piutang berjalan, total pengeluaran bahan baku, jumlah pesanan aktif, dan progres pelunasan kas.
- Daftar pesanan terbaru dan pengingat invoice jatuh tempo.

### 4. Meja Kerja Penjualan & Pembayaran 2 Termin (`/penjualan`)
- **Tata letak 60/40 Split View** pada layar desktop: tabel pesanan dengan pencarian (`no_jual` / nama pelanggan), filter status, dan paginasi di sisi kiri; panel pratinjau cepat rincian item dan status 2 invoice di sisi kanan.
- Form pembuatan pesanan baru (`/penjualan/create`) dilengkapi **modal tambah pelanggan cepat (AJAX)** dan penghitungan otomatis dua invoice:
  - **Tagihan Tahap 1 (DP):** diterbitkan saat PO / MOU disepakati.
  - **Tagihan Tahap 2 (Pelunasan):** otomatis terkunci hingga Tahap 1 lunas penuh.
- Pencatatan pembayaran dengan validasi anti-overpayment (`min:1`, `max:{sisa}`), penguncian baris transaksi (`lockForUpdate`), dan notifikasi konfirmasi pelunasan.
- **Cetak Invoice (`/invoice/{id}/cetak`):** memuat kop alamat resmi PT Cahaya Binar Berlian dan stempel status dinamis (**LUNAS** / **BELUM LUNAS**).
- **Hapus Transaksi Penjualan (Admin):** dilindungi konfirmasi modal dan guard integritas (menolak penghapusan pesanan yang sudah memiliki pembayaran tercatat atau berstatus `TERKIRIM`).

### 5. Pengadaan Bahan Baku (`/pembelian`, khusus Owner)
- Pencatatan pembelian kain dan aksesoris dari supplier beserta **upload gambar bukti faktur/nota supplier** (JPG/PNG/WEBP hingga 4 MB, dengan pratinjau langsung dan lightbox perbesar).
- Mendukung modal tambah cepat **Supplier** dan **Bahan Baku** langsung dari form `/pembelian/create`, fitur pencarian, urutan data terbaru (`DESC`), cetak bukti pembelian, dan hapus transaksi khusus Owner.

### 6. Data Master Terpadu (`/master/*`)
- **Master Pelanggan (`/master/pelanggan`):** kelola data instansi, rumah sakit, perusahaan, dan pelanggan individu.
- **Master Supplier (`/master/supplier`):** kelola data pemasok kain dan aksesoris.
- **Master Bahan Baku (`/master/bahan`):** katalog kode, nama bahan, satuan, dan harga referensi tanpa kolom stok mati sesuai model MTO.

### 7. Laporan Keuangan & Piutang (`/laporan`, `/laporan/cetak`)
- Filter periode tanggal dan jenis laporan: Penjualan, Piutang Pelanggan, dan Pembelian Bahan Baku.
- Menampilkan nominal **Terbayar Aktual** (`paid`) dan sisa piutang secara akurat.
- Halaman cetak laporan resmi dengan kota pengesahan **Tangerang** dan tanda tangan pimpinan.

---

## Aturan Bisnis (Business Rules)

| Kode | Aturan | Implementasi Sistem |
|---|---|---|
| **BR-01** | Model bisnis *Make-to-Order* | Master bahan baku tidak menyimpan stok gudang; pengadaan dicatat per kebutuhan produksi. |
| **BR-02** | Penomoran dokumen otomatis | Format otomatis `PJ-YYYYMM-NNN`, `PB-YYYYMM-NNN`, `INV-DP-...`, `INV-LN-...`, `PL-NNN`, `SP-NNN`, `BB-NNN`. |
| **BR-03** | Penagihan 2 termin berurutan & status terpisah | Setiap pesanan menerbitkan Invoice DP dan Invoice Pelunasan. **Tahap 2 terkunci** hingga Tahap 1 lunas. Status bayar (`BELUM_BAYAR`, `DP_LUNAS`, `LUNAS`) dipisahkan dari status kirim (`BELUM_KIRIM`, `TERKIRIM`) agar pesanan yang sudah terkirim namun belum lunas tetap tercatat pada piutang. |
| **BR-04** | Syarat pengiriman & jatuh tempo 14 hari kerja | Pesanan dapat ditandai `TERKIRIM` setelah **Tagihan Tahap 1 (DP) lunas**. Tanggal kirim (`tgl_kirim`) disimpan, dan jatuh tempo Invoice Pelunasan otomatis diatur **14 hari kerja** setelah tanggal kirim (tetap dapat disesuaikan per klien). |
| **BR-05** | Validasi anti-overpayment | Nominal pembayaran wajib `>= Rp 1` dan `<= sisa tagihan` dengan proteksi konkurensi `DB::transaction` + `lockForUpdate()`. |
| **BR-06** | Snapshot harga pembelian | Perubahan harga referensi di Master Bahan Baku tidak mengubah riwayat harga transaksi pembelian lama. |

---

## Arsitektur Direktori & Skema Database

### Struktur Direktori Utama
```text
orinamia-system/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Auth, Dashboard, Penjualan, Pembayaran, Invoice, Pembelian, Laporan, Master, Akun
│   │   └── Middleware/       # RoleMiddleware (admin / owner)
│   ├── Models/               # 10 model Eloquent + trait HasAutoNumber
│   ├── Providers/            # AppServiceProvider (Gate::define('admin'))
│   └── Support/              # Fmt.php (format Rupiah & tanggal Indonesia)
├── database/
│   └── sql/orinamia.sql      # Skema tabel lengkap + data awal (seed)
├── docs/
│   └── Dokumen_Spesifikasi_Kebutuhan_Sistem_SIMORIN.docx
├── public/
│   ├── images/               # Logo resmi Orinamia
│   ├── favicon.svg           # Favicon vektor browser
│   ├── favicon.ico           # Favicon multi-resolusi Chrome/Windows
│   └── apple-touch-icon.png  # Ikon perangkat Apple
├── resources/views/
│   ├── welcome.blade.php     # Halaman publik PT Cahaya Binar Berlian
│   ├── layouts/simorin.blade.php
│   ├── auth/                 # Halaman login
│   ├── dashboard.blade.php
│   ├── penjualan/            # Index (60/40 Split View), Create, Show, Cetak Produksi
│   ├── invoice/              # Cetak Invoice Legal PT
│   ├── pembelian/            # Index, Create, Show, Cetak
│   ├── laporan/              # Index & Cetak Laporan (Tangerang)
│   └── master/               # Tabs, Pelanggan, Supplier, Bahan Baku, Akun
├── routes/web.php            # Definisi seluruh route aplikasi
└── tests/Feature/            # SimorinOperationalTest (20 feature tests)
```

### Tabel Database (`orinamia`)
Skema relasional di [`database/sql/orinamia.sql`](database/sql/orinamia.sql) terdiri dari 10 tabel:
`users`, `pelanggan`, `supplier`, `bahan_baku`, `penjualan`, `detail_penjualan`, `invoice`, `pembayaran`, `pembelian`, dan `detail_beli`.

---

## Hak Akses Pengguna (RBAC)

| Modul / Aksi | Admin (`admin`) | Owner (`owner`) |
|---|---|---|
| Dashboard & Monitoring Piutang | Baca (Penjualan & Piutang) | Baca Penuh (termasuk Pembelian) |
| Penjualan (Buat Pesanan, Catat DP/Pelunasan, Kirim, Hapus) | Penuh (CRUD) | Baca Saja (Read Only) + Cetak Invoice |
| Pembelian Bahan Baku (Catat, Upload Foto Faktur, Cetak, Hapus) | Tidak | Penuh (CRUD) |
| Data Master Pelanggan (`/master/pelanggan`) | Penuh (CRUD) | Tidak |
| Data Master Supplier & Bahan Baku (`/master/supplier`, `/master/bahan`) | Tidak | Penuh (CRUD) |
| Laporan Penjualan & Monitoring Piutang | Lihat, Cari, & Cetak | Lihat, Cari, & Cetak |
| Laporan Pembelian Bahan Baku | Tidak | Lihat, Cari, & Cetak |
| Kelola Akun Pengguna (`/akun`) | Tidak | Penuh (CRUD Admin & Owner) |

### Kredensial Akun Default (Data Awal SQL)

| Role | Username | Password |
|---|---|---|
| **Admin** | `admin` | `password` |
| **Owner** | `owner` | `password` |

---

## Panduan Instalasi Lokal

### 1. Prasyarat
- PHP `>= 8.3` dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`
- Composer `2.x`
- MySQL / MariaDB (disarankan menggunakan XAMPP)
- Git

### 2. Clone Repository & Instal Dependensi
```bash
git clone https://github.com/auliaoktaviaramdani/project-mpsi-orinamia.git
cd project-mpsi-orinamia
composer install
```

### 3. Konfigurasi File `.env`
```bash
cp .env.example .env
php artisan key:generate
```
Pastikan koneksi database pada `.env` sesuai dengan MySQL lokal Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=orinamia
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

### 4. Buat Database & Impor SQL
1. Jalankan modul **Apache** dan **MySQL** pada XAMPP Control Panel.
2. Buat database baru bernama `orinamia` melalui phpMyAdmin atau CLI MySQL.
3. Impor file [`database/sql/orinamia.sql`](database/sql/orinamia.sql):
```bash
mysql -u root -p orinamia < database/sql/orinamia.sql
```
*(Jika database `orinamia` sudah pernah diimpor dari versi sebelumnya, jalankan script migrasi [`database/sql/migration_split_status_kirim.sql`](database/sql/migration_split_status_kirim.sql) melalui phpMyAdmin atau MySQL CLI.)*

### 5. Jalankan Aplikasi
```bash
php artisan serve
```
Buka browser dan kunjungi **`http://127.0.0.1:8000`**.

---

## Akses Aplikasi via Jaringan Lokal (LAN / Wi-Fi)

Untuk membuka SIMORIN dari HP atau laptop lain pada jaringan Wi-Fi yang sama:

1. Cek alamat IPv4 komputer server (Windows PowerShell / CMD):
   ```powershell
   ipconfig
   ```
   Catat nilai **IPv4 Address** pada adapter Wi-Fi (contoh: `192.168.1.15`).
2. Jalankan Laravel pada seluruh antarmuka jaringan:
   ```powershell
   php artisan serve --host=0.0.0.0 --port=8000
   ```
3. Izinkan port `8000` pada Windows Defender Firewall (jika belum dibuka), lalu akses dari perangkat lain di browser:
   ```text
   http://192.168.1.15:8000
   ```

---

## Pengujian & Standar Kode

Jalankan rangkaian uji otomatis dan pemeriksaan gaya kode sebelum melakukan commit atau Pull Request:

```bash
# Jalankan seluruh automated test suite (PHPUnit)
php vendor/phpunit/phpunit/phpunit --testdox

# Periksa standar format kode PHP (Laravel Pint)
php vendor/laravel/pint/builds/pint --test

# Bersihkan cache view Blade
php artisan view:clear
```

Status verifikasi terkini: **22 tests, 288 assertions lulus** dan **Laravel Pint passed**.

---

## Tim Pengembang & Alur Branch Git

Pengembangan SIMORIN dilakukan menggunakan strategi *branch per kontributor* sebelum digabungkan melalui Pull Request ke `main`:

| Anggota | Branch Kerja | Fokus Tanggung Jawab |
|---|---|---|
| **Mika** | `dev-mika` | Arsitektur inti, halaman publik, layout & motion ERP, urutan pembayaran & guard, dokumentasi, dan pengujian |
| **Cita** | `dev-rochita` | Modul Data Master (Pelanggan, Supplier, Bahan Baku) dan navigasi tab master |
| **Aul** | `dev-aulia` | Modul Pembelian Bahan Baku, Laporan Keuangan & Piutang, serta cetak dokumen laporan |
| **Syakiroh** | `dev-syakiroh` | Modul Autentikasi, Manajemen Akun Pengguna, Dashboard, serta cetak Invoice & Lembar Produksi |

Aturan kolaborasi:
1. Lakukan perubahan pada branch masing-masing (`dev-*`), bukan langsung ke `main`.
2. Gunakan format pesan commit konvensional (`feat(...)`, `fix(...)`, `docs(...)`, `chore(...)`).
3. Jalankan PHPUnit dan Pint sebelum membuka Pull Request ke `main`.

---

## Lisensi & Kepemilikan

Hak cipta &copy; 2015-2026 **PT Cahaya Binar Berlian** (**ORINAMIA Daily Wear & Konveksi**). Seluruh hak dilindungi.
