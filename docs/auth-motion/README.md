# Pengujian autentikasi SIMPEC-H

[Video Edge](after/tour.webm) · [Loading](after/loading.jpg) · [Validasi](after/error.jpg) · [Status server](after/success.jpg) · [Interaksi](after/interactions.json)

Playwright menjalankan Edge headless dengan HTML Blade yang dirender Laravel dan aset hasil build lokal. Browser menggunakan data dummy dan respons lokal. Pengujian PHP terpisah memeriksa alur server. Tidak ada pesan yang dikirim ke pengguna.

## Penyempurnaan gerak

Pengukuran di Edge mengambil posisi vertikal input pertama setiap requestAnimationFrame selama 950 ms setelah pemuatan halaman. Angka berikut menunjukkan rentang maksimum posisi input pada tujuh halaman saat dibuka langsung. Pengukuran ini tidak mencakup transisi antarhalaman atau simulasi pesan error.

| Ukuran | Sebelum penyesuaian | Sesudah |
|---|---|---|
| 1440 x 900 | 40,1 px | 0 px |
| 390 x 844 | 13,6 px | 0 px |

Opasitas minimum input yang terukur naik dari 0 menjadi 0,72. Kolom aktif langsung tampil penuh. Foto bergerak terpisah dari urutan formulir agar fokus dan pengetikan tidak menghentikan zoom. Video merekam versi terbaru. Pasangan gambar statis di bawah mendokumentasikan perubahan tampilan pada implementasi awal.

## Perbandingan visual

Setiap sel memuat tautan sebelum dan sesudah. Ukuran layar dalam piksel.

| Halaman | 1920×1080 | 1440×900 | 1366×768 | 768×1024 | 430×932 | 390×844 | 360×800 |
|---|---|---|---|---|---|---|---|
| Login petani | [Awal](before/farmer-login-1920.jpg) / [Akhir](after/farmer-login-1920.jpg) | [Awal](before/farmer-login-1440.jpg) / [Akhir](after/farmer-login-1440.jpg) | [Awal](before/farmer-login-1366.jpg) / [Akhir](after/farmer-login-1366.jpg) | [Awal](before/farmer-login-768.jpg) / [Akhir](after/farmer-login-768.jpg) | [Awal](before/farmer-login-430.jpg) / [Akhir](after/farmer-login-430.jpg) | [Awal](before/farmer-login-390.jpg) / [Akhir](after/farmer-login-390.jpg) | [Awal](before/farmer-login-360.jpg) / [Akhir](after/farmer-login-360.jpg) |
| Login admin | [Awal](before/admin-login-1920.jpg) / [Akhir](after/admin-login-1920.jpg) | [Awal](before/admin-login-1440.jpg) / [Akhir](after/admin-login-1440.jpg) | [Awal](before/admin-login-1366.jpg) / [Akhir](after/admin-login-1366.jpg) | [Awal](before/admin-login-768.jpg) / [Akhir](after/admin-login-768.jpg) | [Awal](before/admin-login-430.jpg) / [Akhir](after/admin-login-430.jpg) | [Awal](before/admin-login-390.jpg) / [Akhir](after/admin-login-390.jpg) | [Awal](before/admin-login-360.jpg) / [Akhir](after/admin-login-360.jpg) |
| Login pengawas | [Awal](before/supervisor-login-1920.jpg) / [Akhir](after/supervisor-login-1920.jpg) | [Awal](before/supervisor-login-1440.jpg) / [Akhir](after/supervisor-login-1440.jpg) | [Awal](before/supervisor-login-1366.jpg) / [Akhir](after/supervisor-login-1366.jpg) | [Awal](before/supervisor-login-768.jpg) / [Akhir](after/supervisor-login-768.jpg) | [Awal](before/supervisor-login-430.jpg) / [Akhir](after/supervisor-login-430.jpg) | [Awal](before/supervisor-login-390.jpg) / [Akhir](after/supervisor-login-390.jpg) | [Awal](before/supervisor-login-360.jpg) / [Akhir](after/supervisor-login-360.jpg) |
| Daftar | [Awal](before/farmer-register-1920.jpg) / [Akhir](after/farmer-register-1920.jpg) | [Awal](before/farmer-register-1440.jpg) / [Akhir](after/farmer-register-1440.jpg) | [Awal](before/farmer-register-1366.jpg) / [Akhir](after/farmer-register-1366.jpg) | [Awal](before/farmer-register-768.jpg) / [Akhir](after/farmer-register-768.jpg) | [Awal](before/farmer-register-430.jpg) / [Akhir](after/farmer-register-430.jpg) | [Awal](before/farmer-register-390.jpg) / [Akhir](after/farmer-register-390.jpg) | [Awal](before/farmer-register-360.jpg) / [Akhir](after/farmer-register-360.jpg) |
| Lupa password | [Awal](before/farmer-password-request-1920.jpg) / [Akhir](after/farmer-password-request-1920.jpg) | [Awal](before/farmer-password-request-1440.jpg) / [Akhir](after/farmer-password-request-1440.jpg) | [Awal](before/farmer-password-request-1366.jpg) / [Akhir](after/farmer-password-request-1366.jpg) | [Awal](before/farmer-password-request-768.jpg) / [Akhir](after/farmer-password-request-768.jpg) | [Awal](before/farmer-password-request-430.jpg) / [Akhir](after/farmer-password-request-430.jpg) | [Awal](before/farmer-password-request-390.jpg) / [Akhir](after/farmer-password-request-390.jpg) | [Awal](before/farmer-password-request-360.jpg) / [Akhir](after/farmer-password-request-360.jpg) |
| Reset password | [Awal](before/farmer-password-reset-1920.jpg) / [Akhir](after/farmer-password-reset-1920.jpg) | [Awal](before/farmer-password-reset-1440.jpg) / [Akhir](after/farmer-password-reset-1440.jpg) | [Awal](before/farmer-password-reset-1366.jpg) / [Akhir](after/farmer-password-reset-1366.jpg) | [Awal](before/farmer-password-reset-768.jpg) / [Akhir](after/farmer-password-reset-768.jpg) | [Awal](before/farmer-password-reset-430.jpg) / [Akhir](after/farmer-password-reset-430.jpg) | [Awal](before/farmer-password-reset-390.jpg) / [Akhir](after/farmer-password-reset-390.jpg) | [Awal](before/farmer-password-reset-360.jpg) / [Akhir](after/farmer-password-reset-360.jpg) |
| OTP WhatsApp | [Awal](before/farmer-otp-1920.jpg) / [Akhir](after/farmer-otp-1920.jpg) | [Awal](before/farmer-otp-1440.jpg) / [Akhir](after/farmer-otp-1440.jpg) | [Awal](before/farmer-otp-1366.jpg) / [Akhir](after/farmer-otp-1366.jpg) | [Awal](before/farmer-otp-768.jpg) / [Akhir](after/farmer-otp-768.jpg) | [Awal](before/farmer-otp-430.jpg) / [Akhir](after/farmer-otp-430.jpg) | [Awal](before/farmer-otp-390.jpg) / [Akhir](after/farmer-otp-390.jpg) | [Awal](before/farmer-otp-360.jpg) / [Akhir](after/farmer-otp-360.jpg) |

[Pengukuran awal](before/checks.json) · [Pengukuran akhir](after/checks.json)

## Hasil

- Seluruh 49 kombinasi akhir lolos pemeriksaan lebar halaman, batas konten dan pemuatan gambar. Tampilan OTP desktop kini dibatasi lebarnya. Panel lupa password memakai latar yang lebih solid.
- Login ke daftar dan pemulihan serta kedua arah kembali terdeteksi memakai View Transitions. Formulir memakai GSAP 3.15.1. Preferensi pengurangan gerak menonaktifkan animasi dekoratif.
- Tujuh kelompok interaksi lulus tanpa peringatan atau error konsol. Pengukuran loading menggunakan frame tujuan lokal agar dokumen tetap bisa diukur saat pengiriman. Tombol tetap 582 × 48 piksel dan dua permintaan submit cepat menghasilkan satu POST. Navigasi POST biasa diperiksa terpisah dengan respons validasi lokal.
- Fokus keyboard, posisi seleksi password, checkbox, koordinat desa, tombol Back, akses tombol pada tinggi 400 piksel dan tampilan login tanpa JavaScript diperiksa. Autofill pengelola password asli, keyboard fisik perangkat seluler, Safari dan Firefox belum diuji.
- Build produksi dan Pint untuk tes baru lulus. Tes autentikasi lulus 42 dari 42 dengan 259 assertion. Suite penuh mencatat 136 lulus, 18 gagal dan 14 error dari 168 tes. Termasuk kegagalan LandingMotionTest yang mengharapkan empat elemen data-share. Landing page berada di luar lingkup.

