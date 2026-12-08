# Activity Specification — SIMPEC-H Admin

Spesifikasi proses hasil rekonstruksi `admin-activity-diagram.puml`.
Setiap aktivitas memiliki ID, label persis (baris baru diganti ` ·`), aktor, transisi, input→output, dan aturan/kondisi.

**Konvensi ID:** `D{n}-{kode}`. `D` = nomor blok diagram, kode = inisial aktivitas. Decision diberi `D{n}-DEC{n}`. `start`/`stop` dicatat sebagai initial/final node.

---

## D1 — Aktivitas Login Admin (baris 1–35)

- **Initial node:** `start` (baris 5, Admin)
- **Final node:** `stop` (baris 34)
- **Swimlane:** Admin, Sistem
- **Struktur:** `repeat … repeat while` mengelilingi form login s.d. pengecekan kredensial.

| ID | Aktivitas (persis) | Aktor | Prev | Next | Input → Output | Aturan / Kondisi |
|---|---|---|---|---|---|---|
| D1-A1 | Membuka `/admin/login` | Admin | start | D1-A2 | URL → request | Titik masuk |
| D1-A2 | Menampilkan form login | Sistem | D1-A1 / D1-LOOP | D1-A3 | request → HTML form | Awal blok `repeat` (baris 8) |
| D1-A3 | Mengisi email dan password | Admin | D1-A2 | D1-A4 | kredensial → POST | — |
| D1-A4 | POST `/admin/login` (batas 5 per menit per email/IP dan 20 per IP) | Sistem | D1-A3 | D1-DEC1 | kredensial + IP → evaluasi rate limit | Throttle dua lapis |
| D1-A5 | Menampilkan respons 429 · Admin menunggu sebelum mencoba lagi | Sistem | D1-DEC1 (Ya) | D1-LOOP | — → HTTP 429 | Guard: batas terlampaui |
| D1-A6 | Mencari akun dengan role admin serta status aktif | Sistem | D1-DEC2 (Ya) | D1-DEC3 | email → akun/null | Hanya role `admin` & `is_active` |
| D1-A7 | Mengesahkan login admin | Sistem | D1-DEC3 (Ya) | D1-LOOP | akun → session login | Kredensial cocok |
| D1-A8 | Menampilkan error email atau password | Sistem | D1-DEC3 (Tidak) | D1-LOOP | — → pesan error | Akun tidak ada / password salah |
| D1-A9 | Menampilkan error validasi | Sistem | D1-DEC2 (Tidak) | D1-LOOP | — → pesan validasi | Input tidak valid |
| D1-A10 | Meregenerasi session | Sistem | D1-LOOP (Tidak) | D1-A11 | — → session id baru | Setelah login sukses |
| D1-A11 | Menggunakan opsi Ingat saya jika dicentang | Sistem | D1-A10 | D1-A12 | checkbox → remember token | Opsional |
| D1-A12 | Redirect ke halaman tujuan (default `/admin/dashboard`) | Sistem | D1-A11 | D1-A13 | intended URL → redirect | Default dashboard |
| D1-A13 | Melanjutkan ke dashboard | Admin | D1-A12 | stop | redirect → dashboard | — |

### Decision & Merge D1

| ID | Kondisi | Guard | Tujuan |
|---|---|---|---|
| D1-DEC1 | Batas login terlampaui? | Ya | D1-A5 (429) |
| | | Tidak | D1-DEC2 |
| D1-DEC2 | Input valid? | Ya | D1-A6 |
| | | Tidak | D1-A9 |
| D1-DEC3 | Akun ditemukan dan password cocok? | Ya | D1-A7 |
| | | Tidak | D1-A8 |
| D1-LOOP | repeat while (Login gagal?) | is (Ya) | kembali ke D1-A2 |
| | | not (Tidak) | lanjut D1-A10 |

**Catatan interpretasi:** jalur 429 (D1-A5) dan kedua jalur error tidak punya panah eksplisit ke loop, tetapi berada di dalam blok `repeat`, sehingga setelahnya dievaluasi `repeat while (Login gagal?)` dan kembali ke form. Ini adalah satu-satunya pembacaan yang konsisten.

---

## D2 — Aktivitas Dashboard dan Navigasi Admin (baris 37–71)

- **Initial node:** `start` (baris 41, Admin)
- **Final node:** `stop` (baris 70)
- **Swimlane:** Admin, Sistem

| ID | Aktivitas (persis) | Aktor | Prev | Next | Input → Output | Aturan / Kondisi |
|---|---|---|---|---|---|---|
| D2-B1 | Membuka `/admin/dashboard` | Admin | start | D2-DEC1 | URL → request | — |
| D2-B2 | Memeriksa autentikasi dan izin · Role harus admin dan akun aktif | Sistem | D2-DEC1 (Ya) | D2-B3 | session → hasil otorisasi | Gate `access-admin` |
| D2-B3 | Menampilkan KPI, perbandingan periode, grafik dan penyewaan terbaru | Sistem | D2-B2 | D2-B4 | data rentals → dashboard | — |
| D2-B4 | Saldo kas ditandai belum tersedia | Sistem | D2-B3 | D2-DEC2 | — → label "belum tersedia" | Constraint data kas |
| D2-B5 | Memilih tahun atau mengisi pencarian | Admin | D2-DEC2 (Ya) | D2-B6 | filter → parameter | — |
| D2-B6 | Memuat dashboard sesuai filter | Sistem | D2-B5 | D2-B8 | parameter → dashboard terfilter | Merge ke D2-B8 |
| D2-B7 | Melihat dashboard periode default | Admin | D2-DEC2 (Tidak) | D2-B8 | — → dashboard default | Merge ke D2-B8 |
| D2-B8 | Memilih menu akun, alat, wilayah, tarif, penyewaan, pembayaran atau laporan | Admin | D2-B6 / D2-B7 | D2-B9 | pilihan menu → navigasi | — |
| D2-B9 | Membuka alur pada diagram modul terkait | Sistem | D2-B8 | D2-B10 | menu → modul | — |
| D2-B10 | Mengembalikan admin ke dashboard setelah modul selesai | Sistem | D2-B9 | D2-B11 | — → kembali dashboard | Lihat catatan validasi |
| D2-B11 | Menu Sistem masih nonaktif (Log WhatsApp, Integrasi, Log Aktivitas) | Sistem | D2-B10 | stop | — → menu nonaktif | Anotasi constraint |
| D2-B12 | Redirect ke `/admin/login` | Sistem | D2-DEC3 (Ya) | stop | — → redirect | Sesi tidak terautentikasi |
| D2-B13 | Menolak akses dengan 403 · Role harus admin dan akun harus aktif | Sistem | D2-DEC3 (Tidak) | stop | — → HTTP 403 | Role salah / nonaktif |

### Decision & Merge D2

| ID | Kondisi | Guard | Tujuan |
|---|---|---|---|
| D2-DEC1 | Sesi valid dan gate `access-admin` lolos? | Ya | D2-B2 |
| | | Tidak | D2-DEC3 |
| D2-DEC2 | Admin mengubah filter? | Ya | D2-B5 |
| | | Tidak | D2-B7 |
| D2-DEC3 | Sesi tidak terautentikasi? | Ya | D2-B12 |
| | | Tidak | D2-B13 |
| D2-MERGE | Gabungan setelah filter | — | D2-B8 |

---

## D3 — Aktivitas Pengelolaan Akun Staf dan Petani (baris 73–132)

- **Initial node:** `start` (baris 77, Admin)
- **Final node:** `stop` (baris 131)
- **Swimlane:** Admin, Sistem
- **Struktur:** `switch (Aksi akun)` dengan 4 case.

| ID | Aktivitas (persis) | Aktor | Prev | Next | Input → Output | Aturan / Kondisi |
|---|---|---|---|---|---|---|
| D3-C1 | Memilih menu Akun | Admin | start | D3-C2 | menu → navigasi | — |
| D3-C2 | GET `/admin/accounts` | Sistem | D3-C1 | D3-C3 | request → query | — |
| D3-C3 | Menampilkan daftar akun | Sistem | D3-C2 | D3-C4 | data akun → tabel | — |
| D3-C4 | Memilih filter semua, staf atau petani | Admin | D3-C3 | D3-SW1 | filter → parameter | "Semua" = tanpa filter |
| D3-C5 | Membuka `/admin/accounts/create` | Admin | D3-SW1 (Tambah) | D3-C6 | — → form | — |
| D3-C6 | Mengisi data akun | Admin | D3-C5 | D3-C7 | data → POST | — |
| D3-C7 | POST `/admin/accounts` | Sistem | D3-C6 | D3-C8 | data → penyimpanan | — |
| D3-C8 | Memvalidasi identitas, peran, kontak, keunikan email/HP/NIK dan data petani | Sistem | D3-C7 | D3-DEC1 | data → hasil validasi | Validasi lintas field |
| D3-C9 | Membuat akun staf atau petani | Sistem | D3-DEC1 (Ya) | D3-C10 | data valid → akun | — |
| D3-C10 | Menyimpan koordinat jika diberikan | Sistem | D3-C9 | D3-C11 | lat/long opsional → kolom | — |
| D3-C11 | Redirect ke daftar akun dengan status berhasil | Sistem | D3-C10 | endswitch | — → redirect + status | — |
| D3-C12 | Mengembalikan form dengan error serta input sebelumnya | Sistem | D3-DEC1 (Tidak) | endswitch | error → form + old input | — |
| D3-C13 | Membuka form edit akun | Admin | D3-SW1 (Ubah) | D3-C14 | — → form edit | — |
| D3-C14 | Mengubah data akun | Admin | D3-C13 | D3-C15 | data baru → PUT | — |
| D3-C15 | PUT `/admin/accounts/{account}` | Sistem | D3-C14 | D3-C16 | data → update | — |
| D3-C16 | Memastikan akun termasuk akun terkelola | Sistem | D3-C15 | D3-C17 | akun → guard | Bukan admin |
| D3-C17 | Memvalidasi data dan keunikan | Sistem | D3-C16 | D3-DEC2 | data → validasi | — |
| D3-C18 | Menyimpan perubahan akun | Sistem | D3-DEC2 (Ya) | D3-C19 | data valid → update | — |
| D3-C19 | Mengubah password hanya jika kolom diisi | Sistem | D3-C18 | D3-C20 | password opsional | — |
| D3-C20 | Menghapus data petani jika peran bukan petani | Sistem | D3-C19 | D3-C21 | role → null-kan data petani | Aturan turunan peran |
| D3-C21 | Redirect ke daftar akun dengan status berhasil | Sistem | D3-C20 | endswitch | — → redirect | — |
| D3-C22 | Mengembalikan form edit dengan error | Sistem | D3-DEC2 (Tidak) | endswitch | error → form edit | — |
| D3-C23 | Memilih tombol status akun | Admin | D3-SW1 (Status) | D3-C24 | aksi → PATCH | — |
| D3-C24 | PATCH `/admin/accounts/{account}/status` | Sistem | D3-C23 | D3-C25 | akun → toggle | — |
| D3-C25 | Toggle status aktif akun terkelola | Sistem | D3-C24 | D3-C26 | status → kebalikan | Hanya akun terkelola |
| D3-C26 | Redirect ke daftar akun | Sistem | D3-C25 | endswitch | — → redirect | — |
| D3-C27 | Melihat daftar sesuai filter | Admin | D3-SW1 (Lihat) | endswitch | filter → daftar | — |
| D3-C28 | Kembali ke dashboard admin | Admin | endswitch | stop | — → dashboard | — |

### Decision, Switch & Merge D3

| ID | Tipe | Kondisi | Guard | Tujuan |
|---|---|---|---|---|
| D3-SW1 | switch (Aksi akun) | — | Tambah akun | D3-C5 |
| | | | Ubah akun | D3-C13 |
| | | | Aktifkan atau blokir akun | D3-C23 |
| | | | Lihat daftar | D3-C27 |
| D3-DEC1 | if (Data valid?) | validasi tambah | Ya | D3-C9 |
| | | | Tidak | D3-C12 |
| D3-DEC2 | if (Data valid?) | validasi ubah | Ya | D3-C18 |
| | | | Tidak | D3-C22 |
| D3-MERGE | endswitch | — | — | D3-C28 |

---

## D4 — Aktivitas Pengelolaan Data Alat (baris 134–173)

- **Initial node:** `start` (baris 138, Admin)
- **Final node:** `stop` (baris 172)
- **Swimlane:** Admin, Sistem
- **Struktur:** `switch (Aksi alat)` 2 case.

| ID | Aktivitas (persis) | Aktor | Prev | Next | Input → Output | Aturan / Kondisi |
|---|---|---|---|---|---|---|
| D4-M1 | Memilih menu Data Alat | Admin | start | D4-M2 | menu → navigasi | — |
| D4-M2 | GET `/admin/machines` | Sistem | D4-M1 | D4-M3 | request → query | — |
| D4-M3 | Menampilkan inventaris dan form tambah | Sistem | D4-M2 | D4-SW1 | data → daftar+form | — |
| D4-M4 | Mengisi kode aset, nama, model, status dan catatan | Admin | D4-SW1 (Tambah) | D4-M5 | data → POST | — |
| D4-M5 | POST `/admin/machines` | Sistem | D4-M4 | D4-M6 | data → simpan | — |
| D4-M6 | Memvalidasi kode aset unik, nama, status dan panjang catatan | Sistem | D4-M5 | D4-DEC1 | data → validasi | — |
| D4-M7 | Menyimpan alat baru | Sistem | D4-DEC1 (Ya) | D4-M8 | data valid → record | — |
| D4-M8 | Redirect ke inventaris dengan status berhasil | Sistem | D4-M7 | endswitch | — → redirect | — |
| D4-M9 | Mengembalikan form dengan error serta input sebelumnya | Sistem | D4-DEC1 (Tidak) | endswitch | error → form + old | — |
| D4-M10 | Mengubah data alat pada inventaris | Admin | D4-SW1 (Ubah) | D4-M11 | data baru → PUT | — |
| D4-M11 | PUT `/admin/machines/{machine}` | Sistem | D4-M10 | D4-M12 | data → update | — |
| D4-M12 | Memvalidasi kode aset, nama, status dan catatan | Sistem | D4-M11 | D4-DEC2 | data → validasi | — |
| D4-M13 | Menyimpan perubahan alat | Sistem | D4-DEC2 (Ya) | D4-M14 | data valid → update | — |
| D4-M14 | Redirect ke inventaris dengan status berhasil | Sistem | D4-M13 | endswitch | — → redirect | — |
| D4-M15 | Mengembalikan form dengan error validasi | Sistem | D4-DEC2 (Tidak) | endswitch | error → form | — |
| D4-M16 | Kembali ke dashboard admin | Admin | endswitch | stop | — → dashboard | — |

### Decision, Switch & Merge D4

| ID | Tipe | Kondisi | Guard | Tujuan |
|---|---|---|---|---|
| D4-SW1 | switch (Aksi alat) | — | Tambah alat | D4-M4 |
| | | | Ubah alat | D4-M10 |
| D4-DEC1 | if (Data valid?) | tambah | Ya | D4-M7 |
| | | | Tidak | D4-M9 |
| D4-DEC2 | if (Data valid?) | ubah | Ya | D4-M13 |
| | | | Tidak | D4-M15 |
| D4-MERGE | endswitch | — | — | D4-M16 |

---

## D5 — Aktivitas Melihat Wilayah Layanan (baris 175–190)

- **Initial node:** `start` (baris 179, Admin)
- **Final node:** `stop` (baris 189)
- **Swimlane:** Admin, Sistem
- **Struktur:** sekuensial, tanpa decision.

| ID | Aktivitas (persis) | Aktor | Prev | Next | Input → Output | Aturan / Kondisi |
|---|---|---|---|---|---|---|
| D5-R1 | Memilih menu Wilayah Layanan | Admin | start | D5-R2 | menu → navigasi | — |
| D5-R2 | GET `/admin/regions` | Sistem | D5-R1 | D5-R3 | request → query | — |
| D5-R3 | Mengambil ringkasan petani per desa | Sistem | D5-R2 | D5-R4 | data petani → agregat | — |
| D5-R4 | Mengambil petani yang mempunyai koordinat | Sistem | D5-R3 | D5-R5 | koordinat → titik | Filter lat/long tidak null |
| D5-R5 | Menampilkan ringkasan dan titik petani pada peta | Sistem | D5-R4 | D5-R6 | agregat+titik → peta | — |
| D5-R6 | Wilayah hanya menyediakan tampilan data | Sistem | D5-R5 | D5-R7 | — → constraint | Read-only |
| D5-R7 | Kembali ke dashboard admin | Admin | D5-R6 | stop | — → dashboard | — |

---

## D6 — Aktivitas Pengelolaan Tarif Desa (baris 192–231)

- **Initial node:** `start` (baris 196, Admin)
- **Final node:** `stop` (baris 230)
- **Swimlane:** Admin, Sistem
- **Struktur:** `switch (Aksi tarif)` 3 case.

| ID | Aktivitas (persis) | Aktor | Prev | Next | Input → Output | Aturan / Kondisi |
|---|---|---|---|---|---|---|
| D6-T1 | Memilih menu Tarif | Admin | start | D6-T2 | menu → navigasi | — |
| D6-T2 | GET `/admin/tariffs` | Sistem | D6-T1 | D6-T3 | request → query | — |
| D6-T3 | Menampilkan daftar tarif per desa | Sistem | D6-T2 | D6-SW1 | data tarif → daftar | — |
| D6-T4 | Mengisi desa, tarif per karung, dan tanggal mulai berlaku | Admin | D6-SW1 (Tambah) | D6-T5 | data → POST | — |
| D6-T5 | POST `/admin/tariffs` | Sistem | D6-T4 | D6-T6 | data → simpan | — |
| D6-T6 | Memvalidasi desa, nominal, dan keunikan tanggal per desa | Sistem | D6-T5 | D6-DEC1 | data → validasi | Unik per (desa, tanggal) |
| D6-T7 | Menyimpan tarif baru beserta pembuat | Sistem | D6-DEC1 (Ya) | D6-T8 | data valid → record + created_by | — |
| D6-T8 | Redirect ke daftar tarif dengan status berhasil | Sistem | D6-T7 | endswitch | — → redirect | — |
| D6-T9 | Mengembalikan form dengan error validasi | Sistem | D6-DEC1 (Tidak) | endswitch | error → form | — |
| D6-T10 | Mengubah data tarif | Admin | D6-SW1 (Ubah) | D6-T11 | data baru → PUT | — |
| D6-T11 | PUT `/admin/tariffs/{tariff}` | Sistem | D6-T10 | D6-T12 | data → update | — |
| D6-T12 | Memvalidasi dan menyimpan perubahan | Sistem | D6-T11 | D6-T13 | data → validasi+update | — |
| D6-T13 | Biaya penyewaan lama tetap memakai snapshot tarif | Sistem | D6-T12 | D6-T14 | — → constraint snapshot | Rental lama tidak berubah |
| D6-T14 | Redirect ke daftar tarif dengan status berhasil | Sistem | D6-T13 | endswitch | — → redirect | — |
| D6-T15 | Melihat tarif yang tersedia | Admin | D6-SW1 (Lihat) | endswitch | — → daftar | — |
| D6-T16 | Kembali ke dashboard admin | Admin | endswitch | stop | — → dashboard | — |

### Decision, Switch & Merge D6

| ID | Tipe | Kondisi | Guard | Tujuan |
|---|---|---|---|---|
| D6-SW1 | switch (Aksi tarif) | — | Tambah tarif | D6-T4 |
| | | | Ubah tarif | D6-T10 |
| | | | Lihat daftar | D6-T15 |
| D6-DEC1 | if (Data valid?) | tambah | Ya | D6-T7 |
| | | | Tidak | D6-T9 |
| D6-MERGE | endswitch | — | — | D6-T16 |

---

## D7 — Aktivitas Pencatatan Penyewaan (baris 233–274)

- **Initial node:** `start` (baris 237, Admin)
- **Final node:** `stop` (baris 273)
- **Swimlane:** Admin, Sistem
- **Struktur:** `switch (Aksi penyewaan)` 2 case, dengan nested `if`.

| ID | Aktivitas (persis) | Aktor | Prev | Next | Input → Output | Aturan / Kondisi |
|---|---|---|---|---|---|---|
| D7-P1 | Memilih menu Data Penyewaan | Admin | start | D7-SW1 | menu → navigasi | — |
| D7-P2 | GET `/admin/rentals` | Sistem | D7-SW1 (Lihat) | D7-P3 | filter → query | — |
| D7-P3 | Memfilter tahun dan desa | Sistem | D7-P2 | D7-P4 | parameter → filter | — |
| D7-P4 | Menampilkan penyewaan berstatus lunas | Sistem | D7-P3 | endswitch | data → daftar (paid) | Hanya `paid` |
| D7-P5 | Membuka `/admin/rentals/create` | Admin | D7-SW1 (Catat) | D7-P6 | — → form | — |
| D7-P6 | Menampilkan petani, pengawas, operator, pembantu dan alat tersedia | Sistem | D7-P5 | D7-P7 | data master → opsi form | Alat `available` |
| D7-P7 | Memilih petugas dan alat | Admin | D7-P6 | D7-P8 | pilihan → data | — |
| D7-P8 | Mengisi tanggal panen, berat, jumlah karung dan catatan opsional | Admin | D7-P7 | D7-P9 | data panen → POST | — |
| D7-P9 | POST `/admin/rentals` | Sistem | D7-P8 | D7-P10 | data → simpan | — |
| D7-P10 | Memvalidasi petugas aktif, alat tersedia, tanggal dan hasil panen | Sistem | D7-P9 | D7-DEC1 | data → validasi | Petugas aktif, alat available |
| D7-P11 | Mencari desa petani dan tarif berlaku pada tanggal panen | Sistem | D7-DEC1 (Ya) | D7-DEC2 | petani+tanggal → desa+tarif | Tarif terbaru ≤ tanggal |
| D7-P12 | Menghitung biaya dari tarif per karung kali jumlah karung | Sistem | D7-DEC2 (Ya) | D7-P13 | tarif, bag_count → total | total = tarif × karung |
| D7-P13 | Menyimpan snapshot tarif dan penyewaan | Sistem | D7-P12 | D7-P14 | data → rental + snapshot | Simpan price_per_bag |
| D7-P14 | Mengatur status menunggu verifikasi | Sistem | D7-P13 | D7-P15 | — → status unpaid | Menunggu pengawas |
| D7-P15 | Redirect ke daftar penyewaan | Sistem | D7-P14 | endswitch | — → redirect | — |
| D7-P16 | Mengembalikan form dengan error desa petani atau tarif | Sistem | D7-DEC2 (Tidak) | endswitch | error → form | Desa/tarif tidak tersedia |
| D7-P17 | Mengembalikan form dengan error validasi | Sistem | D7-DEC1 (Tidak) | endswitch | error → form | Input tidak valid |
| D7-P18 | Kembali ke dashboard admin | Admin | endswitch | stop | — → dashboard | — |

### Decision, Switch & Merge D7

| ID | Tipe | Kondisi | Guard | Tujuan |
|---|---|---|---|---|
| D7-SW1 | switch (Aksi penyewaan) | — | Lihat daftar | D7-P2 |
| | | | Catat penyewaan | D7-P5 |
| D7-DEC1 | if (Input valid?) | — | Ya | D7-P11 |
| | | | Tidak | D7-P17 |
| D7-DEC2 | if (Desa petani dan tarif tersedia?) | — | Ya | D7-P12 |
| | | | Tidak | D7-P16 |
| D7-MERGE | endswitch | — | — | D7-P18 |

---

## D8 — Aktivitas Pembayaran (baris 276–311)

- **Initial node:** `start` (baris 280, Admin)
- **Final node:** `stop` (baris 310)
- **Swimlane:** Admin, Sistem, **Pengawas**

| ID | Aktivitas (persis) | Aktor | Prev | Next | Input → Output | Aturan / Kondisi |
|---|---|---|---|---|---|---|
| D8-Y1 | Memilih menu Pembayaran | Admin | start | D8-Y2 | menu → navigasi | — |
| D8-Y2 | GET `/admin/payments` | Sistem | D8-Y1 | D8-Y3 | request → query | — |
| D8-Y3 | Memfilter tahun dan status pembayaran | Sistem | D8-Y2 | D8-Y4 | parameter → filter | — |
| D8-Y4 | Menampilkan jumlah per status dan daftar pembayaran | Sistem | D8-Y3 | D8-DEC1 | data → ringkasan+daftar | — |
| D8-Y5 | Membuka `/admin/reports/export` dengan filter tahun | Sistem | D8-DEC1 (Ya) | D8-Y6 | tahun → export | — |
| D8-Y6 | Mengunduh CSV penyewaan lunas | Sistem | D8-Y5 | D8-DEC2 | data paid → CSV | — |
| D8-Y7 | Melihat data pembayaran | Admin | D8-DEC1 (Tidak) | D8-DEC2 | — → daftar | — |
| D8-Y8 | Memverifikasi pembayaran di portal pengawas | **Pengawas** | D8-DEC2 (Ya) | D8-Y9 | pilihan rental → verifikasi | Lintas-aktor |
| D8-Y9 | Memperbarui status pembayaran | Sistem | D8-Y8 | D8-Y10 | rental → status paid | — |
| D8-Y10 | Memuat ulang daftar pembayaran | Admin | D8-Y9 | D8-Y12 | — → daftar terbaru | — |
| D8-Y11 | Tidak ada verifikasi yang perlu dilakukan | Admin | D8-DEC2 (Tidak) | D8-Y12 | — → daftar | — |
| D8-Y12 | Kembali ke dashboard admin | Admin | D8-Y10 / D8-Y11 | stop | — → dashboard | — |

### Decision & Merge D8

| ID | Kondisi | Guard | Tujuan |
|---|---|---|---|
| D8-DEC1 | Admin memilih ekspor pembayaran lunas? | Ya | D8-Y5 |
| | | Tidak | D8-Y7 |
| D8-DEC2 | Ada pembayaran yang perlu diverifikasi? | Ya | D8-Y8 |
| | | Tidak | D8-Y11 |
| D8-MERGE | Setelah ekspor/lihat | — | D8-DEC2 |
| D8-MERGE2 | Setelah verifikasi/tidak ada | — | D8-Y12 |

**Note (baris 304–307):** "Admin hanya melihat pembayaran. Verifikasi lunas dilakukan oleh pengawas."

---

## D9 — Aktivitas Laporan dan Ekspor CSV (baris 313–338)

- **Initial node:** `start` (baris 317, Admin)
- **Final node:** `stop` (baris 337)
- **Swimlane:** Admin, Sistem

| ID | Aktivitas (persis) | Aktor | Prev | Next | Input → Output | Aturan / Kondisi |
|---|---|---|---|---|---|---|
| D9-Z1 | Memilih menu Laporan | Admin | start | D9-Z2 | menu → navigasi | — |
| D9-Z2 | GET `/admin/reports` | Sistem | D9-Z1 | D9-Z3 | request → query | — |
| D9-Z3 | Memilih filter tahun dan desa | Admin | D9-Z2 | D9-Z4 | parameter → filter | — |
| D9-Z4 | Menampilkan ringkasan serta penyewaan yang telah lunas | Sistem | D9-Z3 | D9-DEC1 | data → ringkasan+daftar (paid) | Hanya `paid` |
| D9-Z5 | GET `/admin/reports/export` | Sistem | D9-DEC1 (Ya) | D9-Z6 | filter → export | — |
| D9-Z6 | Memvalidasi filter tahun dan desa | Sistem | D9-Z5 | D9-Z7 | parameter → validasi | — |
| D9-Z7 | Mengambil data penyewaan lunas | Sistem | D9-Z6 | D9-Z8 | filter → query paid | — |
| D9-Z8 | Mengunduh laporan format CSV | Sistem | D9-Z7 | D9-Z10 | data → stream CSV | — |
| D9-Z9 | Melanjutkan melihat laporan | Admin | D9-DEC1 (Tidak) | D9-Z10 | — → daftar | — |
| D9-Z10 | Kembali ke dashboard admin | Admin | D9-Z8 / D9-Z9 | stop | — → dashboard | — |

### Decision & Merge D9

| ID | Kondisi | Guard | Tujuan |
|---|---|---|---|
| D9-DEC1 | Admin memilih Ekspor CSV? | Ya | D9-Z5 |
| | | Tidak | D9-Z9 |
| D9-MERGE | Setelah ekspor/lihat | — | D9-Z10 |

---

## D10 — Aktivitas Logout Admin (baris 340–355)

- **Initial node:** `start` (baris 344, Admin)
- **Final node:** `stop` (baris 354)
- **Swimlane:** Admin, Sistem

| ID | Aktivitas (persis) | Aktor | Prev | Next | Input → Output | Aturan / Kondisi |
|---|---|---|---|---|---|---|
| D10-O1 | Memilih tombol Keluar pada sidebar | Admin | start | D10-O2 | klik → POST | — |
| D10-O2 | POST `/admin/logout` | Sistem | D10-O1 | D10-O3 | request → logout | — |
| D10-O3 | Logout guard admin | Sistem | D10-O2 | D10-O4 | — → guard logout | — |
| D10-O4 | Menginvalidasi session | Sistem | D10-O3 | D10-O5 | — → session invalid | — |
| D10-O5 | Meregenerasi token CSRF | Sistem | D10-O4 | D10-O6 | — → token baru | — |
| D10-O6 | Redirect ke `/admin/login` | Sistem | D10-O5 | D10-O7 | — → redirect | — |
| D10-O7 | Melihat halaman login admin | Admin | D10-O6 | stop | — → halaman login | — |

---

## Ringkasan Node Awal/Akhir & Merged Path

| Diagram | Initial | Final | Merged path (incoming → next) |
|---|---|---|---|
| D1 | start (5) | stop (34) | error/429 → repeat-while → form |
| D2 | start (41) | stop (70) | filter branches → B8 |
| D3 | start (77) | stop (131) | 4 case → endswitch → C28 |
| D4 | start (138) | stop (172) | 2 case → endswitch → M16 |
| D5 | start (179) | stop (189) | — |
| D6 | start (196) | stop (230) | 3 case → endswitch → T16 |
| D7 | start (237) | stop (273) | 2 case → endswitch → P18 |
| D8 | start (280) | stop (310) | ekspor/lihat → DEC2 → Y12 |
| D9 | start (317) | stop (337) | ekspor/lihat → Z10 |
| D10 | start (344) | stop (354) | — |
