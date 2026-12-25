# SIMPEC-H · Audit animasi autentikasi

[Rekaman Edge](after/tour.webm) · [Pemeriksaan awal](before/checks.json) · [Pemeriksaan akhir](after/checks.json) · [Interaksi hasil build](after/build-checks.json)

## Pemetaan Laravel

Seluruh route GET didaftarkan di `routes/web.php`. Berkas tampilan berada di `resources/views/auth/`. Semuanya menggunakan `layouts.auth`, yang memuat `resources/css/app.css`, `resources/css/auth-motion.css`, `resources/js/app.js` dan `resources/js/animations/auth/index.js`. Vite sudah mendaftarkan keempat entri. Tidak ada halaman verifikasi email.

| Halaman | GET | Controller | Blade |
|---|---|---|---|
| Login Petani | `/login` | `FarmerAuthController@create` | [farmer-login.blade.php](../../resources/views/auth/farmer-login.blade.php) |
| Daftar | `/daftar` | `FarmerRegistrationController@create` | [farmer-register.blade.php](../../resources/views/auth/farmer-register.blade.php) |
| Login Admin | `/admin/login` | `AdminAuthController@create` | [admin-login.blade.php](../../resources/views/auth/admin-login.blade.php) |
| Login Pengawas | `/pengawas/login` | `SupervisorAuthController@create` | [supervisor-login.blade.php](../../resources/views/auth/supervisor-login.blade.php) |
| Lupa password | `/lupa-password` | `FarmerPasswordResetController@create` | [farmer-password-request.blade.php](../../resources/views/auth/farmer-password-request.blade.php) |
| Reset password | `/ubah-password/{token}` | `FarmerPasswordResetController@show` | [farmer-password-reset.blade.php](../../resources/views/auth/farmer-password-reset.blade.php) |
| OTP WhatsApp | `/daftar/verifikasi` | `FarmerRegistrationController@showOtp` | [farmer-otp.blade.php](../../resources/views/auth/farmer-otp.blade.php) |

## Perbandingan

| Halaman | 1366 × 768 | 1920 × 1080 | 390 × 844 | 360 × 800 |
|---|---|---|---|---|
| Login Petani | [Awal](before/farmer-login-1366.jpg) / [Akhir](after/farmer-login-1366.jpg) | [Awal](before/farmer-login-1920.jpg) / [Akhir](after/farmer-login-1920.jpg) | [Awal](before/farmer-login-390.jpg) / [Akhir](after/farmer-login-390.jpg) | [Awal](before/farmer-login-360.jpg) / [Akhir](after/farmer-login-360.jpg) |
| Daftar | [Awal](before/farmer-register-1366.jpg) / [Akhir](after/farmer-register-1366.jpg) | [Awal](before/farmer-register-1920.jpg) / [Akhir](after/farmer-register-1920.jpg) | [Awal](before/farmer-register-390.jpg) / [Akhir](after/farmer-register-390.jpg) | [Awal](before/farmer-register-360.jpg) / [Akhir](after/farmer-register-360.jpg) |
| Login Admin | [Awal](before/admin-login-1366.jpg) / [Akhir](after/admin-login-1366.jpg) | [Awal](before/admin-login-1920.jpg) / [Akhir](after/admin-login-1920.jpg) | [Awal](before/admin-login-390.jpg) / [Akhir](after/admin-login-390.jpg) | [Awal](before/admin-login-360.jpg) / [Akhir](after/admin-login-360.jpg) |
| Login Pengawas | [Awal](before/supervisor-login-1366.jpg) / [Akhir](after/supervisor-login-1366.jpg) | [Awal](before/supervisor-login-1920.jpg) / [Akhir](after/supervisor-login-1920.jpg) | [Awal](before/supervisor-login-390.jpg) / [Akhir](after/supervisor-login-390.jpg) | [Awal](before/supervisor-login-360.jpg) / [Akhir](after/supervisor-login-360.jpg) |
| Lupa password | [Awal](before/farmer-password-request-1366.jpg) / [Akhir](after/farmer-password-request-1366.jpg) | [Awal](before/farmer-password-request-1920.jpg) / [Akhir](after/farmer-password-request-1920.jpg) | [Awal](before/farmer-password-request-390.jpg) / [Akhir](after/farmer-password-request-390.jpg) | [Awal](before/farmer-password-request-360.jpg) / [Akhir](after/farmer-password-request-360.jpg) |
| Reset password | [Awal](before/farmer-password-reset-1366.jpg) / [Akhir](after/farmer-password-reset-1366.jpg) | [Awal](before/farmer-password-reset-1920.jpg) / [Akhir](after/farmer-password-reset-1920.jpg) | [Awal](before/farmer-password-reset-390.jpg) / [Akhir](after/farmer-password-reset-390.jpg) | [Awal](before/farmer-password-reset-360.jpg) / [Akhir](after/farmer-password-reset-360.jpg) |
| OTP WhatsApp | [Awal](before/farmer-otp-1366.jpg) / [Akhir](after/farmer-otp-1366.jpg) | [Awal](before/farmer-otp-1920.jpg) / [Akhir](after/farmer-otp-1920.jpg) | [Awal](before/farmer-otp-390.jpg) / [Akhir](after/farmer-otp-390.jpg) | [Awal](before/farmer-otp-360.jpg) / [Akhir](after/farmer-otp-360.jpg) |

Edge headless membuka URL lokal melalui Playwright. Server pengujian meneruskan GET ke kernel Laravel dalam PHPUnit dengan SQLite dalam memori. Akun dummy dibuat dengan factory dan WhatsApp disimulasikan memakai Http::fake. Laravel menerbitkan tautan reset bertanda tangan. Token dan kode tidak disimpan dalam laporan.

Pada putaran awal, sesi pengujian meneruskan pesan reset ke beberapa kunjungan berikutnya. Kolom `status` pada hasil awal menunjukkan halaman yang menerima pesan. Perbandingan halaman tanpa pesan menggunakan ukuran 1366 × 768. Pada putaran akhir pesan dipisahkan sesuai tujuan.

## Apa yang diukur

Pemeriksaan perubahan gaya inline selama 1,15 detik mendeteksi gerakan panel, judul dan kolom. Login Petani mempertahankan panel tetap diam dengan foto bergerak. Pengujian juga memeriksa fokus, jangkauan tombol, lebar dokumen, jumlah entri JS dan label loading. Interaksi produksi menggunakan peristiwa submit sintetis untuk mengecek status sibuk, pencegahan submit ganda dan pemulihan tombol. Tes Laravel terpisah menguji alur backend.

Penyebab utama ada di urutan animasi. Panel tidak mendapat tween. Kolom hanya memudar dari opasitas 0,72. Pesan sukses sebelumnya memilih cabang yang melewatkan animasi formulir. Kini pesan dapat berjalan bersamaan dengan formulir. Halaman dengan error tetap mengutamakan fokus dan validasi.

## Perubahan sumber

- Tujuh berkas Blade pada tabel, `resources/views/layouts/auth.blade.php`, `resources/views/components/auth/panel.blade.php`, dan `resources/views/components/auth/submit-button.blade.php`.
- `resources/js/animations/auth/entrance.js`, `resources/js/animations/auth/index.js`, dan `resources/css/auth-motion.css`.
- `tests/Feature/AuthMotionTest.php` menguji keberadaan penanda animasi pada lima route publik tanpa prasyarat.

## Hasil akhir

- Seluruh 28 kombinasi memuat satu entri autentikasi, mendeteksi animasi, menerima fokus dan memiliki tombol utama yang dapat dijangkau. Tidak terdeteksi overflow horizontal atau peringatan dan error konsol.
- Pengujian produksi mencakup delapan perpindahan antarhalaman dan mode reduced motion. Video menggunakan Vite development. Screenshot akhir menggunakan hasil build.
- Pengujian responsif memakai viewport desktop dan ponsel di Edge. Keyboard virtual perangkat fisik belum diuji.

