# PROJECT PROGRESS — SIMPEC-H

> Dokumen ini adalah catatan progres agar pekerjaan dapat dilanjutkan pada sesi berikutnya.
> Sumber kebenaran alur: `admin-activity-diagram.puml` (10 sub-activity diagram modul Admin).

## Ringkasan Status

- **Framework:** Laravel 13.45, PHP 8.4, MySQL (config), PHPUnit 12.
- **Test baseline:** 84 test, 406 assertion — **PASS** (`php artisan test --compact`).
- **Kesimpulan audit:** Seluruh aktivitas pada diagram admin **sudah terimplementasi**. Tidak ada fitur diagram yang hilang.
- **Midtrans:** Integrasi pembayaran online (sandbox, Snap, petani membayar mandiri) **sudah diimplementasikan** dan diuji dengan HTTP fake. Verifikasi manual pengawas tetap dipertahankan. Aktivasi live butuh kredensial sandbox dari pengguna.
- **DB live:** MySQL `127.0.0.1:3306` tidak aktif saat audit; skema dianalisis dari migration, test memakai SQLite in-memory.

## Peta Aktivitas Diagram -> Implementasi

| # | Sub-diagram | Komponen kode | Status |
|---|---|---|---|
| 1 | Login Admin | `AdminAuthController`, throttle `admin-login`, `auth/admin-login.blade.php` | Selesai |
| 2 | Dashboard & Navigasi | `AdminDashboardController`, `dashboard/admin.blade.php`, gate `access-admin` | Selesai |
| 3 | Akun Staf & Petani | `AdminAccountController`, `admin/accounts/*` | Selesai |
| 4 | Data Alat | `AdminMachineController`, `admin/machines/*` | Selesai |
| 5 | Wilayah Layanan | `AdminRegionController`, `admin/regions/*` (read-only) | Selesai |
| 6 | Tarif Desa | `AdminTariffController`, `admin/tariffs/*` | Selesai |
| 7 | Pencatatan Penyewaan | `AdminRentalController` (snapshot tarif, status unpaid) | Selesai |
| 8 | Pembayaran | `AdminPaymentController` (monitor) + `SupervisorPaymentController` (verifikasi) | Selesai |
| 9 | Laporan & Ekspor CSV | `AdminReportController@index/@export` | Selesai |
| 10 | Logout Admin | `AdminAuthController@destroy` | Selesai |

## Database

Semua tabel dibutuhkan sudah ada (tidak ada tabel baru untuk diagram admin):

- `users`, `sessions`, `password_reset_challenges`
- `village_tariffs`, `machines`, `rentals`
- `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`

Migration untracked (pekerjaan berjalan, dipertahankan): `2026_12_07_055427_change_user_coordinate_precision.php` (presisi koordinat 7 -> 8 desimal, disertai update model/test).

## Fitur yang Dikerjakan: "Verifikasi + Tutup Gap"

- **Tujuan:** Memastikan implementasi sesuai diagram dan memperbaiki kerusakan yang ditemukan.
- **File diubah:** `resources/views/components/admin/sidebar.blade.php`
  - Perbaikan korupsi path SVG ikon menu "Tarif" yang berisi teks China `极客时间` sehingga ikon tidak valid. Dikembalikan ke path Heroicons yang benar.
- **File dibuat:** `PROJECT_PROGRESS.md` (dokumen ini).
- **Database:** tidak ada perubahan.
- **Endpoint:** tidak ada perubahan.
- **Cara menguji:** buka `/admin/dashboard` (login admin) dan pastikan ikon "Tarif" pada sidebar tampil benar; jalankan `php artisan test --compact`.
- **Status pengujian:** PASS (57/57). `vendor/bin/pint --test --format agent` PASS.
- **Catatan:** Kegagalan tunggal pada `FarmerRegistrationTest` saat satu kali run bersifat flaky (bergantung waktu/rate-limit) dan lulus saat diulang.

## Item Di Luar Diagram (Sengaja Belum Ada)

- Saldo kas dashboard ditandai "Belum tersedia" — sesuai diagram, butuh fitur buku kas tersendiri (belum diputuskan).
- Menu Sistem (Log WhatsApp, Pengaturan Integrasi, Log Aktivitas) berstatus "Segera"/nonaktif — sesuai diagram.
- Tidak ada aksi hapus pada master data (hanya tambah/ubah/toggle status) — sesuai diagram.

## Fitur: Integrasi Pembayaran Online (Midtrans)

Keputusan: **sandbox**, **petani membayar mandiri via Snap**, **verifikasi manual pengawas dipertahankan**, pemetaan status standar. Status: **selesai + teruji**.

### File dibuat
- `app/Services/MidtransSnap.php` — buat transaksi Snap (HTTP + Basic Auth server key), verifikasi signature `SHA512(order_id+status_code+gross_amount+server_key)`, pemetaan status, generator/parser `order_id`.
- `app/Http/Controllers/FarmerPaymentController.php` — petani membuat transaksi untuk penyewaannya sendiri.
- `app/Http/Controllers/MidtransWebhookController.php` — terima notifikasi, verifikasi signature, idempotensi + row lock, update status.
- `tests/Feature/MidtransPaymentTest.php` — 12 test.
- Migration `2026_12_08_055239_add_midtrans_columns_to_rentals_table.php`.

### File diubah
- `config/services.php` — tambah `midtrans` (server_key, client_key, is_production).
- `.env` / `.env.example` — `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_IS_PRODUCTION=false`.
- `app/Models/Rental.php` — fillable + cast `payment_expires_at`.
- `app/Http/Controllers/FarmerDashboardController.php` — memuat daftar penyewaan petani.
- `resources/views/dashboard/farmer.blade.php` — daftar penyewaan + tombol "Bayar sekarang (Midtrans)" + status.
- `routes/web.php` — 2 route baru.

### Database
- `rentals` + kolom: `midtrans_order_id` (unik), `midtrans_transaction_id`, `midtrans_payment_type`, `midtrans_status`, `snap_token`, `snap_redirect_url`, `payment_expires_at`.
- Tidak ada data/tabel lama yang dihapus.

### Endpoint
- `POST /dashboard/pembayaran/{rental}` (`farmer.payments.pay`, auth) — petani membuat transaksi Snap; redirect ke `redirect_url` Midtrans.
- `POST /webhooks/midtrans` (`midtrans.webhook`) — notifikasi server-to-server Midtrans.

### Pemetaan status
- `settlement`, `capture` (fraud accept) -> `paid`
- `deny`, `cancel`, `failure`, `capture` (fraud deny) -> `failed`
- `expire` -> `expired`
- `pending`, `capture` (fraud challenge) -> tidak mengubah status (menunggu)
- Rental yang sudah `paid` tidak akan diturunkan oleh notifikasi `expire`/`deny` berikutnya.

### Cara menguji
- `php artisan test --compact tests/Feature/MidtransPaymentTest.php` -> 12 PASS.
- `php artisan test --compact` -> 76 PASS, 375 assertion.

## Fase Analisis PlantUML & Penutupan Celah Verifikasi

Dokumen rekonstruksi alur dibuat di `docs/diagrams/`:
- `plantuml-inventory.md`, `activity-specification.md`, `activity-to-feature-mapping.md`, `flow-validation.md`.

Celah verifikasi yang ditutup:
- `tests/Feature/AdminTariffControllerTest.php` — 6 test untuk D6 (buat, duplikat desa+tanggal, tanggal sama desa beda, ubah, non-admin forbidden, guest redirect).
- `tests/Feature/AdminAuthTest.php` — 1 test rate-limit login D1 (429 setelah 5 gagal/menit).
- Perbaikan `AdminTariffController`: cek duplikat memakai `whereDate` via closure rule sehingga konsisten di MySQL (DATE) dan SQLite (datetime), tidak lagi bergantung pada unique index DB.

Hasil: `php artisan test --compact` -> 76 PASS, 375 assertion; `vendor/bin/pint` PASS.
`admin-activity-diagram.puml` tidak diubah.

### Kendala / catatan aktivasi live
- `MIDTRANS_SERVER_KEY` / `MIDTRANS_CLIENT_KEY` harus diisi dari dashboard Midtrans **sandbox**.
- Webhook harus didaftarkan ke URL publik `https://<domain>/webhooks/midtrans` (di lokal perlu tunnel seperti ngrok).
- `fake()`/HTTP fake dipakai hanya di test; kode produksi memanggil API Midtrans sungguhan.

## Menu Sistem: Log Aktivitas

Implementasi pertama dari menu Sistem (di luar diagram admin, bersifat aditif):

- Migration `2026_12_08_075637_create_activity_logs_table.php`, model `ActivityLog`, factory.
- `App\Observers\ActivityLogObserver` mencatat `created` / `updated` / `deleted` untuk `User`, `Machine`, `VillageTariff`, dan `Rental`; hanya saat ada pengguna terautentikasi. Atribut sensitif (`password`, `remember_token`, token OTP) tidak disimpan.
- Halaman read-only `/admin/activity-logs` (`admin.activity-logs.index`) dengan filter aksi + pencarian, dilindungi `auth` + `can:access-admin`.
- Sidebar: item "Log Aktivitas" aktif; "Log WhatsApp" dan "Pengaturan Integrasi" tetap "Segera".
- Test: `tests/Feature/AdminActivityLogTest.php` — 8 test (logging create/update/delete, redaksi password, deskripsi verifikasi pembayaran, tanpa auth tidak dicatat, akses admin/guest/petani, filter & pencarian).
- Catatan: `storage/framework/views` ikut ter-track di repo; cache Blade perlu di-refresh (`php artisan view:clear`) agar perubahan view tampil.

Hasil: `php artisan test --compact` -> 84 PASS, 406 assertion; `vendor/bin/pint` PASS.

## Fitur Berikutnya (kandidat, belum dikerjakan)
- Buku kas / saldo kas dashboard (di luar diagram, perlu keputusan).
- Menu Sistem: Log WhatsApp, Pengaturan Integrasi.
