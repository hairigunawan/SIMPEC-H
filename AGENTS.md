# AGENTS.md: SIMPEC-H

Sistem Informasi Manajemen Penyewaan Alat Combine Harvester (Tugas Akhir).
Studi kasus: Desa Tungkaran, Kec. Pelaihari, Tanah Laut. Wilayah layanan: Tungkaran, Panggung, Kramat, Penjaratan. Alat hanya 1 unit.

Stack terpasang: Laravel 13.35, PHP 8.4, Blade + Tailwind CSS v4 (Vite), MySQL; PHPUnit 12.
Test berjalan di SQLite `:memory:` (`phpunit.xml`), bukan MySQL. Baseline saat audit: 108 test / 512 assertion lulus.

## Dokumen acuan

- `admin-activity-diagram.puml` dan `docs/activity-diagram/*.puml`: sumber kebenaran alur (30 diagram).
- `PROJECT_PROGRESS.md`: catatan status/pekerjaan terakhir; cek sebelum mengubah fitur.
- `DESIGN.md`: rujukan tampilan. Belum ada di repo; jangan mengarang. Bila ditambahkan, baca sebelum mengubah UI.
- Urutan kebenaran: instruksi pengguna -> file ini -> `DESIGN.md`. Bila kode bertentangan dengan aturan bisnis, laporkan dulu; jangan ubah diam-diam.

## Aktor dan hak akses

| Aktor | Tugas |
|---|---|
| Petani | Mengajukan sewa, melihat tagihan, membayar, melihat riwayat |
| Pengawas | Penanggung jawab utama: menyetujui/menolak, jadwal, cek alat, catat karung, mobilisasi, bagi hasil, "Selesaikan Penyewaan" |
| Operator | Melihat jadwal, mengunggah bukti foto |
| Pembantu Operator | Melihat jadwal dan upah |
| Admin Sistem | Membuat akun Pengawas/Operator/Pembantu Operator. Bukan verifikator transaksi |

- Peran = konstanta `User::ROLE_*` (`admin`, `pengawas`, `operator`, `pembantu_operator`, `petani`). Jangan hardcode string peran.
- Otorisasi memakai Gate `access-admin` / `access-supervisor` di `AppServiceProvider` (tidak ada Policy). Cek peran lain memakai `abort_unless` di controller (contoh: `FarmerPaymentController`).
- Istilah "Admin Sistem", bukan "Super Admin". Kepala Desa bukan aktor, hanya penerima laporan.

## Aturan bisnis (jangan dilanggar)

1. Biaya = `bag_count x price_per_bag` (default Rp35.000), bukan dari luas lahan. 1 karung = 60 kg.
2. Bagi hasil per karung: Pengawas Rp2.000, Operator Rp5.000, Pembantu Rp4.000, Kas Desa Rp24.000. Disimpan per baris tarif di `village_tariffs` (`supervisor_share`, `operator_share`, `helper_share`); kas desa = sisa `price_per_bag`, tidak ada kolomnya.
3. Petani membayar setelah panen: QRIS/VA (Midtrans Snap) atau tunai.
4. Biaya mobilisasi (solar 20-30 L per lahan) diinput manual Pengawas sebagai `machine_expenses` tipe `mobilization`; sudah termasuk bagian Desa.
5. Jarak pool ke lahan hanya informasi; jangan dipakai menghitung biaya. Kode peta saat ini memakai Leaflet/OSM, bukan Google Maps/Distance Matrix.
6. Notifikasi hanya WhatsApp via Fonnte. Tidak ada email.
7. Pembagian dana ke pegawai tiap 3 hari, bukan per transaksi.
8. Data petani: nama, NIK, alamat/desa, no HP; tanpa foto KTP. NIK `hidden` di `User`; jangan tampilkan penuh atau tulis ke log.

## Arsitektur dan konvensi

- Dua jalur membuat `Rental`, keduanya harus konsisten:
  - `AdminRentalController@store` (pencatatan manual).
  - `SupervisorHarvestController@complete` (alur panen, di dalam `DB::transaction` + `lockForUpdate`).
  Keduanya mengambil tarif terbaru: `village_tariffs` dengan `village` sama dan `effective_from <= harvest_date`, urut `effective_from` desc. Simpan snapshot `price_per_bag`; jangan hitung ulang dari tarif saat menampilkan.
- Alur panen: `HarvestRequest` `pending -> scheduled` (approve/schedule) `-> completed` (complete membuat `Rental`). Hanya pengawas pemilik jadwal (`supervisor_id`) yang boleh menyelesaikan.
- Uang = integer rupiah (`unsignedBigInteger`). Cast `(int)` sebelum aritmetika; jangan float.
- Perhitungan biaya/bagi hasil targetnya satu Service. Saat ini masih inline: biaya di controller, bagi hasil di `SupervisorFinanceController@index`. Jangan menggandakan rumus baru; pusatkan bila menyentuh logika ini.
- Validasi target: Form Request. Saat ini mayoritas inline `$request->validate(...)`; hanya `StoreFarmerRegistrationRequest` yang Form Request. Untuk validasi baru gunakan Form Request; jangan ubah pola file lain di luar lingkup.
- Controller tipis; hak akses di Gate/middleware; logika bisnis di Service.
- Pesan UI/error/notifikasi berbahasa Indonesia, ditulis literal di Blade/controller (`app.locale` masih `en`, tidak ada folder `lang/`).
- Tailwind v4 (CSS-first, `@tailwindcss/vite`), tanpa `tailwind.config.js`. Entry JS baru harus didaftarkan di `input` `vite.config.js` (saat ini `app.js`, `admin-dashboard.js` Chart.js, `admin-map.js` Leaflet).
- Perubahan skema lewat migration baru; jangan edit migration yang sudah dijalankan.
- Jangan menambah dependensi tanpa izin.

## Integrasi dan keamanan

- Semua key di `.env`; tambahkan nama variabel (tanpa nilai) ke `.env.example`. Jangan commit `.env`.
  Variabel: `FONNTE_TOKEN`, `FONNTE_WEBHOOK_SECRET`, `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_IS_PRODUCTION`, `SIMPEC_ADMIN_*`.
- Midtrans:
  - Petani membuat transaksi di `FarmerPaymentController`; server key hanya di backend.
  - Webhook `POST /webhooks/midtrans`: verifikasi `signature_key` (SHA512), cocokkan `gross_amount` dengan `total_amount`, `lockForUpdate`, idempoten, jangan turunkan status `paid`.
  - Status lunas non-tunai hanya dari webhook, bukan redirect browser.
- Fonnte: webhook `POST /webhooks/whatsapp/fonnte/{secret}` (CSRF dikecualikan di `bootstrap/app.php`); token hanya di backend.
  Aturan: pengiriman WA lewat queue dan gagal kirim tidak boleh membatalkan transaksi. Realitas kode: panggilan Fonnte masih sinkron (`FonnteWhatsAppApi`), belum ada `app/Jobs`.
- Saat test, palsukan HTTP (`Http::fake()`); jangan mengirim WhatsApp atau transaksi sungguhan.
- `ActivityLogObserver` mencatat CRUD `User`, `Machine`, `VillageTariff`, `Rental`, `HarvestRequest`, `MachineExpense` hanya saat ada user login; redaksi hanya password/token/OTP. NIK tidak boleh masuk log.

## Perintah

```bash
composer install && npm install
php artisan migrate
composer run dev      # server :8001 + queue:listen + vite (concurrently)
php artisan test --compact
vendor/bin/pint --dirty --format agent
npm run build
```

- Satu test: `php artisan test --compact --filter=NamaTest`, atau beri path file.
- Feature test memakai `LazilyRefreshDatabase` (konvensi repo), bukan `RefreshDatabase`.
- Factory tersedia untuk semua model. Role diatur lewat state, mis. `User::factory()->state(['role' => User::ROLE_OPERATOR])`; tidak ada state khusus.
- `AdminSeeder` butuh `SIMPEC_ADMIN_NAME/EMAIL/PASSWORD` valid (password >= 12 karakter); `DatabaseSeeder` juga membuat `test@example.com`.
- Jangan jalankan `migrate:fresh`, `migrate:reset`, atau `db:wipe` tanpa persetujuan.
- Jika perubahan Blade tidak tampil: compiled view ikut ter-track di `storage/framework/views`; jalankan `php artisan view:clear`, dan jangan commit file compiled/untracked di sana.
- Jika muncul "Unable to locate file in Vite manifest": jalankan `npm run build` (atau `npm run dev`).

## Cara kerja dan definisi selesai

1. Baca kode terkait, lalu jelaskan rencana singkat.
2. Kerjakan satu fitur per tahap; jangan mengubah di luar lingkup.
3. Tambah test untuk perhitungan biaya, bagi hasil, hak akses, dan webhook.
4. Sebelum bilang selesai: jalankan `php artisan test --compact`, `vendor/bin/pint`, dan `npm run build`; laporkan hasil apa adanya.
5. Tanyakan bila alur/status tidak jelas; jangan menebak.
6. Jangan commit atau push kecuali diminta.

Definisi selesai: test dan build lolos, aturan bisnis terpenuhi, hak akses tiap peran teruji, dan tampilan sesuai `DESIGN.md` (bila ada).

## Alat bantu

- MCP `laravel-boost` aktif (`opencode.json`): gunakan `database-schema`/`database-query` (read-only) dan `search-docs` untuk API versi terpasang. Tidak ada `.ai/rules` di repo ini.
- Skill tersedia di `.agents/skills`: `laravel-best-practices`, `testing-best-practices`, `tailwindcss-development` (aktifkan saat relevan).

## Ketidaksesuaian yang sudah diketahui

Laporkan, jangan perbaiki diam-diam tanpa persetujuan:

- Registrasi petani saat ini mewajibkan `no_hp` (`StoreFarmerRegistrationRequest`), sedangkan aturan menyebut no HP boleh kosong (kolom DB nullable).
- Operator dan Pembantu Operator belum punya login/dashboard sendiri; hanya muncul sebagai data penugasan di jadwal. Unggah bukti foto juga belum diimplementasikan.
- Admin dapat mengelola akun petani lewat mode khusus di `AdminAccountController`, di luar daftar tugas "staf" pada tabel aktor.
- Peta memakai Leaflet/OSM; integrasi Google Maps/Distance Matrix belum ada.
- Notifikasi WhatsApp baru untuk OTP registrasi dan reset password; notifikasi persetujuan/invoice/bukti bayar/bagi hasil serta queue belum ada.
- Rumus biaya dan bagi hasil belum terpusat di satu Service.
- `DESIGN.md` belum ada.
