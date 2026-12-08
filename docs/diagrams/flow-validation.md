# Flow Validation — SIMPEC-H Admin

Validasi rekonstruksi alur terhadap `admin-activity-diagram.puml`, serta perbandingan terhadap implementasi yang ada.

## 1. Metode

1. Membaca seluruh 355 baris sumber PlantUML (10 blok `@startuml`/`@enduml`).
2. Merekam 140 aktivitas, 16 decision `if`, 4 `switch`, 1 `repeat while`, dan 1 note.
3. Menelusuri setiap transisi, guard, merge, initial, dan final node.
4. Membandingkan dengan implementasi Laravel (routes/controller/view/test) yang ada.
5. **Gambar render tidak tersedia**, sehingga verifikasi visual (sumber vs gambar) tidak dapat dilakukan.

## 2. Matriks Validasi per Diagram

| Diagram | Aktivitas lengkap | Urutan benar | Kondisi/guard lengkap | Aktor benar | Cabang alternatif lengkap | Final state benar |
|---|---|---|---|---|---|---|
| D1 Login | Ya (13) | Ya | Ya (3 if + repeat) | Ya | Ya (429/validasi/kredensial) | Ya |
| D2 Dashboard | Ya (13) | Ya | Ya (3 if) | Ya | Ya (gate/filter/sesi) | Ya |
| D3 Akun | Ya (28) | Ya | Ya (switch + 2 if) | Ya | Ya (4 aksi + error) | Ya |
| D4 Alat | Ya (16) | Ya | Ya (switch + 2 if) | Ya | Ya (2 aksi + error) | Ya |
| D5 Wilayah | Ya (7) | Ya | N/A | Ya | N/A | Ya |
| D6 Tarif | Ya (16) | Ya | Ya (switch + 1 if) | Ya | Ya (3 aksi + error) | Ya |
| D7 Penyewaan | Ya (18) | Ya | Ya (switch + 2 if) | Ya | Ya (lihat/catat + error) | Ya |
| D8 Pembayaran | Ya (12) | Ya | Ya (2 if + note) | Ya (termasuk Pengawas) | Ya (ekspor/verifikasi) | Ya |
| D9 Laporan | Ya (10) | Ya | Ya (1 if) | Ya | Ya (ekspor/tidak) | Ya |
| D10 Logout | Ya (7) | Ya | N/A | Ya | N/A | Ya |

**Kesimpulan struktur:** tidak ada aktivitas, kondisi, cabang, atau final state yang hilang. Rekonstruksi konsisten dengan sumber.

## 3. Perbandingan Sumber vs Implementasi

| ID sumber | Aktivitas | Implementasi | Hasil |
|---|---|---|---|
| D1-A1…A13 | Login + rate limit + repeat | `AdminAuthController`, limiter `admin-login`, `AdminAuthTest` | Sesuai |
| D2-B1…B4 | Dashboard KPI/filter/saldo "belum tersedia" | `AdminDashboardController`, `dashboard/admin` | Sesuai |
| D2-B8…B11 | Menu, buka modul, kembali, menu Sistem nonaktif | Sidebar `components/admin/sidebar.blade.php` | Sesuai (lihat catatan 4.1) |
| D2-B12…B13 | Redirect login / 403 | Middleware `auth` + `can:access-admin` | Sesuai |
| D3-C1…C28 | CRUD akun + filter + toggle | `AdminAccountController`, `AdminAccountControllerTest` | Sesuai |
| D3-C20 | Hapus data petani bila peran berubah | `accountData()` mengosongkan nik/desa/koordinat | Sesuai (lihat catatan 4.3) |
| D4-M1…M16 | CRUD alat | `AdminMachineController`, `AdminMachineControllerTest` | Sesuai |
| D5-R1…R7 | Wilayah read-only + peta | `AdminRegionController` | Sesuai |
| D6-T1…T16 | CRUD tarif + snapshot | `AdminTariffController`; `AdminTariffControllerTest`; snapshot diuji di `AdminRentalControllerTest` | Sesuai (cek duplikat diperbaiki agar `whereDate` konsisten MySQL/SQLite) |
| D7-P1…P18 | Catat penyewaan + snapshot + status | `AdminRentalController`, `AdminRentalControllerTest` | Sesuai |
| D8-Y1…Y12 | Monitor pembayaran + verifikasi pengawas | `AdminPaymentController`, `SupervisorPaymentController`, test terkait | Sesuai |
| D9-Z1…Z10 | Laporan + ekspor CSV | `AdminReportController`, `AdminReportControllerTest` | Sesuai |
| D10-O1…O7 | Logout + invalidasi + CSRF | `AdminAuthController@destroy` | Sesuai (lihat catatan 4.2) |

## 4. Perbedaan Ringan (Benign) yang Perlu Diketahui

### 4.1 "Mengembalikan admin ke dashboard setelah modul selesai" (D2-B10, baris 61)
Implementasi tidak memaksa redirect ke dashboard; setelah operasi CRUD, controller redirect ke **daftar modul** (mis. `admin.accounts.index`). Kembali ke dashboard dilakukan lewat sidebar. Secara bisnis tidak konflik, tetapi berbeda dari frasa "mengembalikan ke dashboard".

### 4.2 "Logout guard admin" (D10-O3, baris 348)
Aplikasi memakai default guard bersama (`Auth::guard()->logout()`), bukan guard terpisah khusus admin. Efek tetap: sesi admin berakhir.

### 4.3 "Menghapus data petani jika peran bukan petani" (D3-C20, baris 111)
Implementasi **mengosongkan** kolom petani (`nik`, `desa`, `latitude`, `longitude`) saat peran berubah, bukan menghapus record/turunan petani. Perlu konfirmasi apakah ini maksud yang diinginkan.

## 5. Bagian yang Belum Jelas — Diasumsikan (disetujui untuk dilanjutkan)

Pengguna menginstruksikan untuk melanjutkan dengan asumsi di bawah. Bila salah, alur terkait perlu disesuaikan.

| # | Lokasi sumber | Pertanyaan | Asumsi sementara |
|---|---|---|---|
| 1 | D1 baris 8–28 (`repeat`/`repeat while`) | Apakah jalur 429 dan jalur error memang kembali ke form (loop), bukan berhenti? | Ya, karena berada di dalam `repeat` |
| 2 | D2 baris 61 | Setelah modul selesai, apakah aplikasi **wajib** redirect ke dashboard, atau navigasi sidebar cukup? | Navigasi sidebar (implementasi saat ini) |
| 3 | D3 baris 111 | "Menghapus data petani": kosongkan field petani atau hapus record terkait? | Kosongkan field (implementasi saat ini) |
| 4 | D4 baris 162 | Saat ubah alat, validasi "kode aset unik" apakah mengecualikan record itu sendiri? | Ya, unik kecuali dirinya |
| 5 | D8 baris 287–290 | Ekspor pembayaran lunas memakai filter **tahun saja** (tanpa desa). Benar? | Ya, hanya tahun |
| 6 | D7 baris 244 | Daftar penyewaan hanya menampilkan status **lunas**; penyewaan baru (menunggu verifikasi) tidak tampil sampai diverifikasi. Benar? | Ya, sesuai label "berstatus lunas" |
| 7 | D2 baris 62 | Menu Sistem (Log WhatsApp, Integrasi, Log Aktivitas) tetap nonaktif? | Ya, nonaktif ("Segera") |
| 8 | — | Apakah ada gambar render diagram untuk verifikasi visual? | Tidak ada di repositori |

> Tidak ada pertanyaan pada level sintaks PlantUML; seluruh pernyataan dapat diparse. Pertanyaan di atas bersifat interpretasi bisnis, bukan ambiguitas sintaks.

## 6. Batasan

- Hanya `.puml` yang dianalisis; tidak ada gambar render untuk dibandingkan.
- Implementasi diverifikasi lewat pembacaan kode dan test yang ada (69 test lulus), bukan uji end-to-end dengan data produksi.
- Diagram ini **hanya** mencakup modul Admin. Fitur petani/pengawas/Midtrans tidak divalidasi di sini.

## 7. Status

- Rekonstruksi alur: **lengkap** (140/140 aktivitas).
- Validasi sumber: **konsisten**; tidak ada aktivitas hilang atau final state salah.
- Implementasi: **sesuai** dengan diagram, dengan 3 perbedaan ringan (4.1–4.3) yang mengikuti asumsi pada bagian 5.
- Verifikasi test: `AdminTariffControllerTest` (6) dan rate-limit login D1 di `AdminAuthTest` (1) ditambahkan; total **76 test / 375 assertion PASS**.
- File `.puml`: **tidak diubah**.
