# Activity → Feature Mapping — SIMPEC-H

Pemetaan seluruh aktivitas pada `admin-activity-diagram.puml` ke fitur/modul aplikasi. Semua 140 aktivitas tercakup oleh rentang ID di bawah.

## 1. Tabel Feature Breakdown

| Fitur | Nama fitur | Diagram | Rentang Aktivitas | Aktor | Endpoint utama | Controller / Service | View | Tabel | Test |
|---|---|---|---|---|---|---|---|---|---|
| **F1** | Autentikasi Admin (rate-limited) | D1 | D1-A1 … D1-A13 | Admin, Sistem | `GET/POST /admin/login` | `AdminAuthController`, throttle `admin-login` | `auth/admin-login` | `users`, `sessions` | `AdminAuthTest` |
| **F2** | Dashboard & Navigasi | D2 | D2-B1 … D2-B13 | Admin, Sistem | `GET /admin/dashboard` | `AdminDashboardController` | `dashboard/admin`, `components/admin/*` | `rentals`, `users` | `AdminDashboardControllerTest` |
| **F3** | Pengelolaan Akun Staf & Petani | D3 | D3-C1 … D3-C28 | Admin, Sistem | `/admin/accounts*` | `AdminAccountController` | `admin/accounts/{index,form}` | `users` | `AdminAccountControllerTest` |
| **F4** | Pengelolaan Data Alat | D4 | D4-M1 … D4-M16 | Admin, Sistem | `/admin/machines*` | `AdminMachineController` | `admin/machines/index` | `machines` | `AdminMachineControllerTest` |
| **F5** | Wilayah Layanan (read-only) | D5 | D5-R1 … D5-R7 | Admin, Sistem | `GET /admin/regions` | `AdminRegionController` | `admin/regions/index` | `users` | `AdminRegionControllerTest` |
| **F6** | Pengelolaan Tarif Desa | D6 | D6-T1 … D6-T16 | Admin, Sistem | `/admin/tariffs*` | `AdminTariffController` | `admin/tariffs/index` | `village_tariffs`, `rentals` | *(tidak khusus; snapshot diuji di `AdminRentalControllerTest`)* |
| **F7** | Pencatatan Penyewaan | D7 | D7-P1 … D7-P18 | Admin, Sistem | `/admin/rentals*` | `AdminRentalController` | `admin/rentals/{index,create}` | `rentals`, `village_tariffs`, `machines`, `users` | `AdminRentalControllerTest` |
| **F8** | Pembayaran (monitor + verifikasi) | D8 | D8-Y1 … D8-Y12 | Admin, Sistem, Pengawas | `GET /admin/payments`, `/pengawas/pembayaran*` | `AdminPaymentController`, `SupervisorPaymentController` | `admin/payments/index`, `supervisor/payments/index` | `rentals` | `AdminPaymentControllerTest`, `SupervisorPaymentControllerTest` |
| **F9** | Laporan & Ekspor CSV | D9 | D9-Z1 … D9-Z10 | Admin, Sistem | `GET /admin/reports`, `GET /admin/reports/export` | `AdminReportController` | `admin/reports/index` | `rentals` | `AdminReportControllerTest` |
| **F10** | Logout Admin | D10 | D10-O1 … D10-O7 | Admin, Sistem | `POST /admin/logout` | `AdminAuthController@destroy` | *(redirect ke login)* | `sessions` | `AdminAuthTest` |

## 2. Rincian Aktivitas per Fitur

- **F1** mencakup: buka login, tampil form, isi kredensial, POST dengan rate limit, 429, validasi, cari akun admin aktif, sahkan login, error kredensial, error validasi, regenerate session, remember-me, redirect intended, lanjut dashboard.
- **F2** mencakup: buka dashboard, cek sesi+gate, tampil KPI/grafik/penyewaan, saldo kas "belum tersedia", filter tahun/pencarian, muat ulang, lihat default, pilih menu, buka modul, kembali dashboard, menu Sistem nonaktif, redirect login, 403.
- **F3** mencakup: daftar+filter, tambah (validasi lengkap, simpan koordinat), ubah (guard akun terkelola, ubah password kondisional, hapus data petani bila peran berubah), toggle status, lihat daftar, kembali.
- **F4** mencakup: inventaris+form, tambah/ubah alat dengan validasi kode aset unik, simpan, redirect, error.
- **F5** mencakup: ringkasan petani per desa, titik petani berkoordinat, peta read-only.
- **F6** mencakup: daftar tarif, tambah tarif (unik per desa+tanggal, simpan pembuat), ubah tarif (snapshot biaya lama tetap), lihat, kembali.
- **F7** mencakup: daftar lunas (filter tahun+desa), catat penyewaan (petugas aktif, alat tersedia, hitung tarif×karung, snapshot, status menunggu verifikasi), error validasi, error desa/tarif, kembali.
- **F8** mencakup: daftar+filter status/tahun, ringkasan per status, ekspor lunas, pengawas verifikasi → status terupdate, reload, kembali. Note: admin hanya melihat.
- **F9** mencakup: filter tahun+desa, ringkasan+daftar lunas, ekspor CSV (validasi filter, ambil data lunas, unduh), lanjut lihat, kembali.
- **F10** mencakup: tombol keluar, POST logout, logout guard, invalidasi session, regenerate CSRF, redirect login, lihat login.

## 3. Cross-Cutting Concerns

| Concern | Menyentuh aktivitas | Implementasi |
|---|---|---|
| Rate limiting login admin (5/menit/email+IP, 20/menit/IP) | D1-A4, D1-A5 | `AppServiceProvider` limiter `admin-login`, route `throttle:admin-login` |
| Otorisasi gate admin (role admin & aktif) | D2-B2, D2-B13 | `Gate::define('access-admin')`, route `can:access-admin` |
| Larangan admin menandai lunas | D8-Y8, note D8 | `SupervisorPaymentController`, route `can:access-supervisor` |
| Snapshot tarif pada penyewaan | D6-T13, D7-P13 | `rentals.price_per_bag`/`village_tariff_id` disimpan saat create |
| Null-kan data petani saat peran berubah | D3-C20 | `AdminAccountController::accountData()` |
| Menu Sistem nonaktif | D2-B11 | `components/admin/sidebar.blade.php` (status "Segera") |

## 4. Urutan Dependensi Fitur

`F1` → `F2` → (`F3`, `F4`, `F5`, `F6`) → `F7` → `F8` → `F9` → `F10`.

- F3 (akun), F4 (alat), F6 (tarif) adalah prasyarat data untuk F7 (penyewaan).
- F8 (pembayaran) bergantung pada F7.
- F9 (laporan) bergantung pada F7/F8 (hanya data lunas).
- F2 (dashboard) mengonsumsi agregat dari F7.
- F10 independen.

## 5. Di Luar Cakupan Diagram Ini

Fitur berikut ada di aplikasi tetapi **tidak** berasal dari `admin-activity-diagram.puml`, sehingga tidak dipetakan di sini:

- Registrasi petani + OTP WhatsApp, login petani, lupa/ubah password petani.
- Autentikasi pengawas (diagram hanya memakai Pengawas sebagai aktor verifikasi).
- Integrasi pembayaran **Midtrans** (snap/webhook) — dokumentasi terpisah di `PROJECT_PROGRESS.md`.

Pemetaan ini hanya untuk modul Admin yang didefinisikan sumber PlantUML.
