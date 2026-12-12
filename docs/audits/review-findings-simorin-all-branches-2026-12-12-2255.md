# Code Audit: SIMORIN ERP (Post-Merge All 4 Branches)
Date: 2026-12-12 22:55 WIB
Commit Audited: `80ca518` (`main` / `dev-mika`, unifying `dev-aulia`, `dev-mika`, `dev-rochita`, `dev-syakiroh`)

## Summary
- **Files reviewed:** 42 (12 controllers, 10 models, 1 trait, 1 middleware, 1 service provider, 1 route file, 14 core Blade views, 1 SQL schema, 1 test suite)
- **Issues found:** 12 (0 critical, 5 major, 5 minor, 2 nit) | **Resolved:** 11 fixed, 1 intentionally retained (`penjualan.status` legacy API route for DEF-10)
- **Automated Verification (Post-Fix):** PHP lint PASS (`0` errors), Blade compilation PASS, Pint PASS, Composer audit PASS (`0` advisories), PHPUnit PASS (**29 tests, 326 assertions**, `4.31s`)
- **Dimensions activated:** A, B, C, D, E. **Skipped:** F (no mobile app in this project).

---

## Audit Kelengkapan 14 Poin Revisi (4 Branch Tim)

| No | Item Revisi | PIC / Branch | Status | Catatan Audit |
|---|---|---|---|---|
| 1 | Font angka user friendly | Mika (`dev-mika`) | PASS | `Plus Jakarta Sans` dengan `tabular-nums lining-nums` aktif di seluruh layout ERP, login, cetak pembelian, dan cetak laporan. |
| 2 | Halaman index lebih sederhana | Mika (`dev-mika`) | PASS (ERP) | Tabel `/penjualan` sudah ringkas (`Total & Sisa`); halaman publik `welcome.blade.php` mempertahankan layout editorial sesuai keputusan desain sebelumnya. |
| 3 | UI modal pembayaran DP & pelunasan | Mika (`dev-mika`) | PASS | Pratinjau `Nominal terbaca`, tombol `Bayar Penuh`, `step="any"`, dan guard urutan Tahap 1 sebelum Tahap 2 aktif di UI dan backend. |
| 4 | Hak akses & menu Admin vs Owner | Mika (`dev-mika`) | PASS | 51 route terproteksi ketat (`role:admin` vs `role:owner`), navbar desktop/mobile, dan akses cepat Dashboard sudah selaras. |
| 5 | Teks info menu Bahan Baku user friendly | Cita (`dev-rochita`) | PARTIAL | Subtitle teknis di `master/bahan/index.blade.php` sudah dihapus, namun `master/bahan/create.blade.php:11` dan modal tambah bahan di `pembelian/create.blade.php:238` masih memuat istilah `stok mati` / `Make-to-Order`. |
| 6 | Penyesuaian tab Data Master per role | Mika (`dev-mika`) | PASS | `master/_tabs.blade.php` menampilkan Pelanggan khusus Admin; Supplier & Bahan Baku khusus Owner. |
| 7 | Teks info menu Pembelian user friendly | Aul (`dev-aulia`) | PARTIAL | Subtitle di header `pembelian/index.blade.php` sudah dihapus, namun `pembelian/edit.blade.php:22`, `pembelian/create.blade.php:159`, `pembelian/index.blade.php:54`, dan `dashboard.blade.php:127` masih memuat istilah `snapshot` / `BR-06`. |
| 8 | Hapus kolom Rincian Bahan di Pembelian | Aul (`dev-aulia`) | PASS | Kolom sudah dihapus dan terverifikasi via `test_rev8`. |
| 9 | Upload gambar faktur di Pembelian | Aul (`dev-aulia`) | PASS | Upload, preview modal, ganti gambar (hapus file lama), hapus transaksi (cleanup storage), validasi tipe file, kolom MySQL `foto_faktur`, dan symlink `public/storage` terverifikasi via `test_rev9`. |
| 10 | Batasi jenis Laporan untuk Admin | Aul (`dev-aulia`) | PASS | Admin hanya melihat Penjualan & Piutang; akses `jenis=pembelian` (halaman & cetak) ditolak HTTP `403` (`test_rev10`). |
| 11 | Header cetak Invoice cukup alamat saja | Syakiroh (`dev-syakiroh`) | PASS | SK Kemenkumham & NIB dihapus dari `invoice/cetak.blade.php` (`test_def11`). Lihat catatan Minor #2 untuk `pembelian/cetak` dan `laporan/cetak`. |
| 12 | Hapus fitur Cetak Lembar Produksi | Syakiroh (`dev-syakiroh`) | PASS | View `penjualan/cetak.blade.php`, method `PenjualanController@cetak`, route `penjualan.cetak`, dan tombol di `penjualan/index` & `show` sudah dihapus (`test_rev12`). |
| 13 | Semua tabel diurutkan DESC | Semua | PASS | Penjualan, Pembelian, Laporan, Pelanggan, Supplier, Bahan Baku, dan Akun seluruhnya terurut DESC. |
| 14 | Fitur pencarian di semua menu | Semua | PASS | Seluruh 7 menu utama memiliki form pencarian `?q=` beserta tombol reset. |

---

## Critical Issues
Tidak ditemukan isu kritis. Seluruh query memakai Eloquent/parameterized query (0 raw SQL injection), 0 penggunaan `{!! !!}` raw HTML di Blade, 0 kredensial hardcoded, proteksi RBAC `admin` vs `owner` konsisten di route dan view, serta transaksi pembayaran dilindungi `DB::transaction` + `lockForUpdate()`.

## Major Issues
- [x] **[SEC]** Rate limiting brute-force (5 percobaan gagal / 60 detik per username+IP) ditambahkan di [AuthController.php:19-66](file:///c:/xampp/htdocs/orinamia-system/app/Http/Controllers/AuthController.php#L19-L66) dan terverifikasi lewat `test_login_rate_limiting_blocks_after_five_failed_attempts`.
- [x] **[SEC]** Paket Composer diperbarui (`composer update --with-all-dependencies`); `composer audit` kini mengembalikan `0` advisori keamanan (turun dari 53 advisori di 10 paket).
- [x] **[DATA]** [HasAutoNumber.php:13-57](file:///c:/xampp/htdocs/orinamia-system/app/Models/Concerns/HasAutoNumber.php#L13-L57) kini memakai `lockForUpdate()`, perbandingan sufiks numerik (aman melewati `999`), serta `DB::transaction()` pada seluruh `store()`/`quickStore()` Master Data; terverifikasi lewat `test_has_auto_number_handles_numeric_rollover_above_999`.
- [x] **[DB]** N+1 query dihilangkan dengan `withExists(...)` pada `AkunController`, `PelangganController`, `SupplierController`, dan `BahanBakuController` serta pembacaan atribut preloaded pada method `digunakan()` di 4 model terkait.
- [x] **[ERR/OBS]** `try-catch (QueryException)` ditambahkan pada `destroy()` Pelanggan, Supplier, dan Bahan Baku; structured logging (`Log::info`/`Log::warning`) ditambahkan pada aksi login/logout, pembayaran, penjualan, pembelian, dan manajemen akun.

## Minor Issues
- [x] **[PAT]** Sisa istilah teknis (`snapshot`, `BR-06`, `stok mati`, `Make-to-Order`) pada UI internal sudah diganti ke bahasa operasional yang ramah pengguna di `dashboard`, `pembelian/index`, `pembelian/create`, `pembelian/edit`, dan `master/bahan/create`.
- [x] **[PAT]** Kop cetak [pembelian/cetak.blade.php](file:///c:/xampp/htdocs/orinamia-system/resources/views/pembelian/cetak.blade.php) dan [laporan/cetak.blade.php](file:///c:/xampp/htdocs/orinamia-system/resources/views/laporan/cetak.blade.php) diseragamkan agar hanya memuat alamat & WA tanpa SK AHU/NIB (terverifikasi lewat `test_dashboard_pembelian_card_and_print_headers_follow_audit_standards`).
- [ ] **[INT]** Route `PATCH /penjualan/{penjualan}/status` (`penjualan.status`) di [routes/web.php:45](file:///c:/xampp/htdocs/orinamia-system/routes/web.php#L45) dipertahankan sengaja sebagai kompatibilitas kontrak API DEF-10.
- [x] **[PAT]** Kartu nominal `Pembelian Bahan Baku` di [dashboard.blade.php](file:///c:/xampp/htdocs/orinamia-system/resources/views/dashboard.blade.php) kini dibungkus `@can('owner')` agar tidak tampil pada Dashboard Admin.
- [x] **[RES]** [PembelianController.php](file:///c:/xampp/htdocs/orinamia-system/app/Http/Controllers/PembelianController.php) kini membersihkan file `foto_faktur` dari storage apabila `DB::transaction()` gagal/rollback.

## Nit
- [x] Tag `<p>` empty state pada `master/bahan/index`, `master/pelanggan/index`, dan `master/supplier/index` dipisahkan ke baris masing-masing.
- [x] `JetBrains Mono` yang tidak terpakai dihapus dari `<link>` Google Fonts di [auth/login.blade.php](file:///c:/xampp/htdocs/orinamia-system/resources/views/auth/login.blade.php).

---

## Verification Results
- **Conflict Markers:** PASS (`0` ditemukan)
- **PHP Syntax Lint (`php -l`):** PASS (`0` error di seluruh `app/`, `routes/`, `tests/`)
- **Blade Compilation (`php artisan view:cache`):** PASS
- **Route Integrity:** PASS (51 route aplikasi termuat; `0` missing `route()` references di Blade/PHP)
- **Code Style (`pint --test`):** PASS (`passed`)
- **Tests (`phpunit --testdox`):** PASS (**26 tests, 301 assertions**, `3.36s`)

---

## Dimensions Covered
| Dimension | Status | Files / Queries Examined |
|---|---|---|
| A. Integration Contracts | Checked | Memetakan 51 route aplikasi (`routes/web.php`) terhadap seluruh pemanggilan `route()` di `resources/views/` dan `app/` (`0` broken route; 1 legacy route `penjualan.status` tidak dipanggil UI); memverifikasi matriks RBAC Admin vs Owner. |
| B. Database & Schema | Checked | Mengaudit 10 tabel live MySQL (`SHOW COLUMNS` & `SHOW INDEX`) terhadap 10 Eloquent model (`$fillable` drift = `NONE`) dan `database/sql/orinamia.sql`; seluruh tabel punya `id`, `created_at`, `updated_at`, dan indeks FK; menemukan N+1 `digunakan()` dan race condition `HasAutoNumber`. |
| C. Configuration & Environment | Checked | Memeriksa `.env.example`, scan hardcoded secret/token/password pada `app/` & `routes/` (`0` ditemukan), memverifikasi symlink `public/storage`. |
| D. Dependency Health | Checked | Memeriksa `composer.json`, `package.json`, dan menjalankan `composer audit` (menemukan 53 advisori di 10 paket vendor termasuk 1 High `CVE-2026-133743`). |
| E. Test Coverage Gaps | Checked | Memeriksa 26 feature/unit tests (`301` assertions) di `SimorinOperationalTest.php` mencakup semua DEF-01..DEF-14, RBAC, upload `foto_faktur`, pencarian & urutan DESC di semua modul; belum ada test khusus untuk concurrency `HasAutoNumber` dan rate limit login. |
| F. Mobile <-> Backend | Skipped | Proyek ini adalah aplikasi web Laravel Blade tanpa aplikasi mobile. |
