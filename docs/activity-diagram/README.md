# Activity Diagram SIMPEC-H

Dokumentasi ini berisi **satu Activity Diagram PlantUML untuk setiap halaman/fitur utama** pada aplikasi SIMPEC-H. Diagram disusun berdasarkan implementasi nyata di source code, bukan rancangan ideal.

Sumber utama yang digunakan:

- `routes/web.php`
- `app/Http/Controllers/*`
- `app/Models/*`
- `app/Services/*`
- `app/Observers/ActivityLogObserver.php`
- `app/Providers/AppServiceProvider.php`
- `bootstrap/app.php`
- `database/migrations/*`
- `resources/views/*`

## Validasi

Seluruh 30 file telah divalidasi pada 9 Desember 2026 menggunakan PlantUML server publik. Hasilnya **30 dari 30 file berhasil dirender tanpa syntax error**.

## Cara Merender

Gunakan salah satu cara berikut:

1. Ekstensi **PlantUML** di VS Code, lalu buka file `.puml` dan pilih preview.
2. PlantUML CLI:
   ```bash
   plantuml docs/activity-diagram/*.puml
   ```
3. Java + PlantUML jar:
   ```bash
   java -jar plantuml.jar docs/activity-diagram/*.puml
   ```

Setiap file bersifat mandiri dan dapat dirender terpisah.

## Aktor dan Hak Akses

| Aktor | Hak akses utama |
|---|---|
| Pengunjung | Beranda, registrasi petani, login petani |
| Petani | Dashboard, melihat penyewaan, membayar melalui Midtrans, logout |
| Admin | Dashboard, akun, alat, wilayah, tarif, penyewaan, pembayaran, laporan, log aktivitas |
| Pengawas | Login, melihat pembayaran belum lunas, menandai lunas, logout |
| Fonnte | Mengirim webhook WhatsApp |
| Midtrans | Mengirim notifikasi pembayaran |

Gate yang digunakan:

- `access-admin`: pengguna harus berperan `admin` dan aktif.
- `access-supervisor`: pengguna harus berperan `pengawas` dan aktif.
- Petani diperiksa langsung di controller: peran `petani` dan akun aktif.

## Daftar Diagram

| No | File | Halaman/Fitur | Aktor | Route/Controller |
|---|---|---|---|---|
| 01 | `01-landing.puml` | Beranda | Pengunjung | `GET /` — `LandingController@index` |
| 02 | `02-registrasi-petani.puml` | Registrasi petani | Calon Petani | `POST /daftar` — `FarmerRegistrationController@store` |
| 03 | `03-verifikasi-otp.puml` | Verifikasi OTP pendaftaran | Calon Petani | `POST /daftar/verifikasi`, `POST /daftar/kirim-ulang` |
| 04 | `04-login-petani.puml` | Login petani | Petani | `POST /login` — `FarmerAuthController@store` |
| 05 | `05-lupa-password.puml` | Lupa password | Petani | `POST /lupa-password` — `FarmerPasswordResetController@send` |
| 06 | `06-ubah-password.puml` | Ubah password | Petani | `POST /ubah-password/{token}` — `FarmerPasswordResetController@update` |
| 07 | `07-dashboard-petani.puml` | Dashboard petani | Petani | `GET /dashboard` — `FarmerDashboardController@index` |
| 08 | `08-pembayaran-petani-midtrans.puml` | Pembayaran petani | Petani, Midtrans | `POST /dashboard/pembayaran/{rental}` — `FarmerPaymentController@store` |
| 09 | `09-logout-petani.puml` | Logout petani | Petani | `POST /logout` — `FarmerAuthController@destroy` |
| 10 | `10-login-admin.puml` | Login admin | Admin | `POST /admin/login` — `AdminAuthController@store` |
| 11 | `11-dashboard-admin.puml` | Dashboard admin | Admin | `GET /admin/dashboard` — `AdminDashboardController` |
| 12 | `12-daftar-akun.puml` | Daftar akun | Admin | `GET /admin/accounts` — `AdminAccountController@index` |
| 13 | `13-tambah-akun.puml` | Tambah akun | Admin | `POST /admin/accounts` — `AdminAccountController@store` |
| 14 | `14-edit-akun.puml` | Edit akun | Admin | `PUT /admin/accounts/{account}` — `AdminAccountController@update` |
| 15 | `15-ubah-status-akun.puml` | Blokir/aktifkan akun | Admin | `PATCH /admin/accounts/{account}/status` |
| 16 | `16-data-alat.puml` | Data alat | Admin | `GET/POST/PUT /admin/machines` — `AdminMachineController` |
| 17 | `17-wilayah-layanan.puml` | Wilayah layanan | Admin | `GET /admin/regions` — `AdminRegionController@index` |
| 18 | `18-tarif-desa.puml` | Tarif desa | Admin | `GET/POST/PUT /admin/tariffs` — `AdminTariffController` |
| 19 | `19-catat-penyewaan.puml` | Catat penyewaan | Admin | `POST /admin/rentals` — `AdminRentalController@store` |
| 20 | `20-daftar-penyewaan-lunas.puml` | Daftar penyewaan lunas | Admin | `GET /admin/rentals` — `AdminRentalController@index` |
| 21 | `21-pembayaran-admin.puml` | Pembayaran (admin) | Admin | `GET /admin/payments` — `AdminPaymentController@index` |
| 22 | `22-laporan-panen.puml` | Laporan panen | Admin | `GET /admin/reports` — `AdminReportController@index` |
| 23 | `23-ekspor-laporan-csv.puml` | Ekspor laporan CSV | Admin | `GET /admin/reports/export` — `AdminReportController@export` |
| 24 | `24-log-aktivitas.puml` | Log aktivitas | Admin | `GET /admin/activity-logs` — `AdminActivityLogController@index` |
| 25 | `25-logout-admin.puml` | Logout admin | Admin | `POST /admin/logout` — `AdminAuthController@destroy` |
| 26 | `26-login-pengawas.puml` | Login pengawas | Pengawas | `POST /pengawas/login` — `SupervisorAuthController@store` |
| 27 | `27-verifikasi-pembayaran-pengawas.puml` | Verifikasi pembayaran | Pengawas | `GET /pengawas/pembayaran`, `PATCH /pengawas/pembayaran/{rental}/lunas` |
| 28 | `28-logout-pengawas.puml` | Logout pengawas | Pengawas | `POST /pengawas/logout` — `SupervisorAuthController@destroy` |
| 29 | `29-webhook-fonnte.puml` | Webhook Fonnte | Fonnte | `POST /webhooks/whatsapp/fonnte/{secret}` |
| 30 | `30-webhook-midtrans.puml` | Webhook Midtrans | Midtrans | `POST /webhooks/midtrans` |

## Aturan Implementasi Penting

### Registrasi dan OTP

- Nomor WhatsApp dinormalisasi ke format `62...`.
- OTP berupa 6 digit dan dikirim melalui Fonnte.
- Data pendaftaran pending disimpan terenkripsi di session.
- OTP berlaku 5 menit, kirim ulang tersedia setelah 60 detik.
- Verifikasi OTP dibatasi 10 permintaan per menit per sesi dan 30 per menit per IP.
- Kirim ulang dibatasi 5 permintaan per menit per sesi dan 20 per menit per IP.
- Registrasi dibatasi 5 permintaan per menit per IP.
- Setelah OTP valid, akun petani dibuat dan pengguna langsung login.

### Reset Password

- OTP dan tautan reset dikirim melalui WhatsApp.
- Challenge disimpan di tabel `password_reset_challenges`.
- OTP berlaku 10 menit dan maksimal 3 percobaan.
- Respons selalu netral untuk mencegah enumerasi akun.
- Tautan reset menggunakan signed URL.

### Pembayaran

- Petani hanya dapat membayar penyewaan miliknya yang belum lunas.
- Transaksi dibuat melalui Midtrans Snap dengan masa berlaku 24 jam.
- `order_id` berformat `SIMPEC-R{id}-{waktu}-{acak}`.
- Status pembayaran petani: `unpaid`, `paid`, `failed`, `expired`.
- Admin hanya melihat data pembayaran; verifikasi lunas dilakukan pengawas.
- Pengawas memverifikasi secara atomik dari `unpaid` menjadi `paid`; jika data sudah berubah, respons `409`.

### Log Aktivitas

- `ActivityLogObserver` terpasang pada model `User`, `Machine`, `VillageTariff`, dan `Rental`.
- Log hanya dibuat jika ada pengguna terautentikasi.
- Atribut sensitif seperti password dan hash OTP tidak dicatat.
- Pembaruan massal melalui query builder tidak memicu event model. Karena itu, aksi pengawas menandai lunas tidak tercatat oleh observer.

### Temuan yang Perlu Dikonfirmasi

- Route `POST /webhooks/midtrans` berada di middleware `web`, sedangkan pengecualian CSRF di `bootstrap/app.php` hanya mencakup `webhooks/whatsapp/fonnte/*`. Notifikasi Midtrans berpotensi ditolak dengan `419` sampai endpoint tersebut dikecualikan.
- Saldo kas pada dashboard admin masih ditampilkan sebagai `Belum tersedia` karena pencatatan kas dan pengeluaran belum tersedia.

## Fitur yang Tidak Ditemukan di Source Code

Beberapa menu pada referensi tampilan tidak memiliki implementasi halaman/handler di source code:

- Pengiriman WhatsApp manual (WhatsApp hanya dipakai untuk OTP dan tautan reset password).
- Log WhatsApp.
- Pengaturan Integrasi.
- Impor data dari Excel.
- Hapus data (akun, alat, tarif, penyewaan).
- Manajemen pelanggan terpisah (data pelanggan direpresentasikan sebagai akun petani).

Menu yang tidak tersedia tidak dibuatkan diagram aktivitas agar dokumentasi tetap sesuai implementasi.

## Konvensi Diagram

- Satu file `.puml` mewakili satu halaman/fitur.
- Aktivitas menggunakan bahasa Indonesia dan diawali kata kerja.
- Keputusan menggunakan label `[Ya]` dan `[Tidak]`.
- Setiap diagram memiliki `start` dan `stop`.
- Alur gagal diarahkan kembali ke pengisian, halaman sebelumnya, atau pesan error.
- Diagram menggunakan swimlane sesuai aktor atau komponen yang terlibat.
- Warna dan gaya dibuat konsisten agar mudah dibaca pada laporan.
