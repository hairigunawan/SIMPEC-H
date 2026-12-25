# Audit gerak halaman SIMPEC-H

[Video tur Edge](after/tour.webm) · [Hero penuh](after/hero-full.jpg) · [Profil awal](before/profile.json) · [Profil akhir](after/profile.json) · [Siklus resize](after/lifecycle.json)

## Perubahan

- GSAP 3.15.1 dan ScrollTrigger dimuat oleh entri Vite khusus landing. Sebelumnya halaman memakai CSS dan IntersectionObserver. Tidak ada GSAP lama maupun ScrollTrigger lama yang terduplikasi.
- Navbar memakai animasi masuk, penyusutan dengan scale, bayangan, indikator aktif, menu bertahap dan Escape. Pengukuran ukuran tautan dilakukan melalui ResizeObserver. Animasi tinggi navbar dan penulisan variabel CSS pada setiap scroll hero dilepas.
- Timeline hero mengatur dua baris judul bermasker, deskripsi, dua CTA, dan intensitas foto. Seluruh foto asli alat-bg.png tetap satu bidang. Hanya teks yang bergeser saat scroll. Pada desktop bagian bawah foto berada di bawah lipatan pertama seperti desain awal.
- Tentang memakai reveal bertahap. Foto asli berada di Alur sehingga reveal gambar diterapkan di sana. Layanan memakai batch dan hover ringan. Strip masalah lama berhenti di luar viewport dan salinan visual dibuat inert.
- Enam kelompok alur menggunakan langkah dari LandingController. Garis tiap segmen tumbuh lewat scaleY dengan scrub 0,8. Gambar sticky pada desktop. Tidak ada pin atau pengganti native scrolling.
- Bagi hasil menampilkan satu karung 60 kg dengan empat bagian dari tarif acuan FAQ. Tidak ada kalkulator atau transaksi langsung pada halaman. Nominal dan tarif tidak diambil dari tagihan pengguna. Estimasi 180 dan angka 11 tahap lama tetap statis. Enam kelompok ringkasan tidak dimaksudkan sebagai perubahan jumlah tahap bisnis.
- FAQ menampilkan jawaban bila skrip gagal. Saat aktif, tinggi hanya dianimasikan saat buka/tutup. Tween lama dihentikan pada klik cepat. Perubahan dimensi memicu refresh tertunda. Tombol CTA mengikuti mouse maksimal empat piksel per sumbu pada desktop berpointer halus. Footer muncul per kelompok.
- Teks informasi yang sebelumnya menyebut Google Distance Matrix, unggah foto dan notifikasi transaksi otomatis disesuaikan dengan fitur yang sudah tersedia. Tidak ada perubahan rute, basis data, proses autentikasi, logika transaksi, atau tampilan dashboard.

## Pengukuran

Playwright dari cache lokal menjalankan Edge headless dengan HTML Blade yang dirender Laravel sebagai tamu. Playwright memenuhi permintaan dari hasil build lokal, tanpa jaringan eksternal. Setiap pengukuran memakai viewport 1440 × 900 dan tiga navigasi. Setelah animasi awal, skrip menelusuri seluruh tinggi halaman dalam 4,5 detik, turun selama 78% waktu lalu kembali dengan cepat. Lintasan setelah perubahan melewati konten tambahan. Nilai berikut adalah median tiga percobaan.

| Metrik | Awal | Akhir |
|---|---:|---:|
| Frekuensi callback requestAnimationFrame | 60,0 fps | 60,0 fps |
| Persentil ke-95 jarak frame | 16,9 ms | 16,8 ms |
| Jeda di atas 50 ms | 0 | 0 |
| Jumlah layout CDP | 20 | 71 |
| Waktu layout | 2,9 ms | 20,5 ms |
| Waktu skrip | 75,5 ms | 165,9 ms |
| Perhitungan ulang style | 282 | 567 |

Angka frame stabil pada perangkat uji. Pekerjaan main thread bertambah. Versi GSAP pertama yang menulis angka ke DOM tiap frame mencatat median 136 layout dan 60,1 ms untuk layout. Mengganti penulisan tersebut dengan deret angka terformat bergerak melalui transform dan menyesuaikan tween menurunkannya menjadi 71 dan 20,5 ms. Trace DevTools antara iterasi menunjukkan invalidasi terkait penggantian node teks, elemen statistik dan transform. Tidak ada data pembanding paint awal untuk menyimpulkan penurunan repaint.

Dalam lima siklus 390 → 768 → 1440 px jumlah ScrollTrigger tetap 27, dengan satu timeline dan 55 listener JS. Node tercatat stabil pada 1.162 sejak siklus pertama. Heap JS sesudah pengumpulan sampah berubah dari 1,94 MB menjadi 2,29 MB dan turun ke 1,95 MB pada reduced motion. Lima pemantau navigasi tetap aktif saat gerak dikurangi. Pengukuran singkat ini belum membuktikan bebas kebocoran memori jangka panjang.

## Bukti visual

| Viewport | Sebelum | Sesudah |
|---|---|---|
| 1920 × 1080 | [Hero](before/hero-1920.jpg) | [Hero](after/hero-1920.jpg) |
| 1440 × 900 | [Hero](before/hero-1440.jpg) | [Hero](after/hero-1440.jpg) |
| 1366 × 768 | [Hero](before/hero-1366.jpg) | [Hero](after/hero-1366.jpg) |
| 1024 × 768 | [Hero](before/hero-1024.jpg) | [Hero](after/hero-1024.jpg) |
| 768 × 1024 | [Hero](before/hero-768.jpg) | [Hero](after/hero-768.jpg) |
| 430 × 932 | [Hero](before/hero-430.jpg) | [Hero](after/hero-430.jpg) |
| 390 × 844 | [Hero](before/hero-390.jpg) | [Hero](after/hero-390.jpg) |
| 360 × 800 | [Hero](before/hero-360.jpg) | [Hero](after/hero-360.jpg) |

| Bagian | Desktop awal / akhir | Mobile awal / akhir |
|---|---|---|
| tentang | [Awal](before/tentang-1440.jpg) / [Akhir](after/tentang-1440.jpg) | [Awal](before/tentang-390.jpg) / [Akhir](after/tentang-390.jpg) |
| layanan | [Awal](before/layanan-1440.jpg) / [Akhir](after/layanan-1440.jpg) | [Awal](before/layanan-390.jpg) / [Akhir](after/layanan-390.jpg) |
| alur | [Awal](before/alur-1440.jpg) / [Akhir](after/alur-1440.jpg) | [Awal](before/alur-390.jpg) / [Akhir](after/alur-390.jpg) |
| faq | [Awal](before/faq-1440.jpg) / [Akhir](after/faq-1440.jpg) | [Awal](before/faq-390.jpg) / [Akhir](after/faq-390.jpg) |
| mulai | [Awal](before/mulai-1440.jpg) / [Akhir](after/mulai-1440.jpg) | [Awal](before/mulai-390.jpg) / [Akhir](after/mulai-390.jpg) |
| Bagi hasil | [Desktop](after/hasil-1440.jpg) | [Mobile](after/hasil-390.jpg) |
| Menu | | [Mobile](after/menu-390.jpg) |

Lebar dokumen sama dengan viewport pada semua ukuran. Browser memuat gambar asli selebar 1.781 px dan mempertahankan rasionya. Uji interaksi meliputi reload, tautan langsung #alur, semua tujuan navbar, dropdown, Escape, menu mobile, pergantian kategori FAQ, tujuh klik beruntun per kategori, Enter, scroll naik/turun, resize, reduced motion dan FAQ tanpa JavaScript. Tidak ada error atau peringatan console yang terekam dalam pengujian akhir. Video 960 × 600 diambil secara terpisah melalui CDP dan MediaRecorder. Frekuensi rekaman video tidak digunakan untuk menilai FPS.

Pengujian lokal tidak mencakup ponsel fisik, Safari, Firefox, jaringan lambat, pengukuran LCP lapangan atau GPU kelas rendah. Tidak ada jaminan 60 FPS di semua perangkat.

## Berkas implementasi

Baru

- resources/js/animations/index.js, motion.js, sections.js, faq.js
- resources/css/landing-motion.css
- resources/views/landing/harvest.blade.php
- tests/Feature/LandingMotionTest.php

Diubah

- package.json, package-lock.json, vite.config.js
- app/Http/Controllers/LandingController.php (teks langkah)
- resources/js/app.js dan resources/js/landing-navbar.js
- resources/css/app.css dan resources/css/landing-navbar.css
- resources/views/layouts/landing.blade.php, resources/views/landing.blade.php, resources/views/components/landing/navbar.blade.php
- resources/views/landing/{hero,about,stats,services,showcase,faq,cta,footer}.blade.php

Build dan Pint berkas PHP terkait lulus. Pengujian tersaring Landing lulus 3 tes dengan 15 assertion. Seluruh suite menghasilkan 135 lulus, 17 gagal dan 14 error. Kelompok kegagalan meliputi mesin, pengajuan, panen, karung, pembayaran dan pembagian dana. Jumlah yang belum lulus sama dengan sebelum pekerjaan ini.
