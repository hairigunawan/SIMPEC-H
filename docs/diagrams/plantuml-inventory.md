# PlantUML Inventory — SIMPEC-H

Dokumen ini mencatat seluruh sumber PlantUML di proyek, tipe diagram, aktor, dan fitur sintaks yang dipakai.

- **Sumber kebenaran utama:** `admin-activity-diagram.puml`
- **Gambar hasil render:** tidak tersedia di repositori. Karena itu verifikasi visual tidak dapat dilakukan; analisis murni dari sumber `.puml`.
- **File `.puml` diubah?** Tidak. File sumber tidak disentuh.

## 1. Daftar File PlantUML

| File | Total baris | Jumlah blok `@startuml` | Tipe diagram |
|---|---|---|---|
| `admin-activity-diagram.puml` | 355 | 10 | Activity diagram (swimlane) |

Catatan penting: satu file berisi **10 diagram terpisah**. Setiap blok `@startuml`/`@enduml` adalah diagram mandiri, bukan satu diagram besar.

## 2. Inventaris Blok Diagram

| Blok | Judul (baris) | Rentang baris | Swimlane/Aktor | Jumlah aktivitas | Decision `if` | `switch` | `repeat` | Note |
|---|---|---|---|---|---|---|---|---|
| D1 | 1. Aktivitas Login Admin (3) | 1–35 | Admin, Sistem | 13 | 3 | 0 | 1 | 0 |
| D2 | 2. Aktivitas Dashboard dan Navigasi Admin (39) | 37–71 | Admin, Sistem | 13 | 3 | 0 | 0 | 0 |
| D3 | 3. Aktivitas Pengelolaan Akun Staf dan Petani (75) | 73–132 | Admin, Sistem | 28 | 2 | 1 (4 case) | 0 | 0 |
| D4 | 4. Aktivitas Pengelolaan Data Alat (137) | 134–173 | Admin, Sistem | 16 | 2 | 1 (2 case) | 0 | 0 |
| D5 | 5. Aktivitas Melihat Wilayah Layanan (178) | 175–190 | Admin, Sistem | 7 | 0 | 0 | 0 | 0 |
| D6 | 6. Aktivitas Pengelolaan Tarif Desa (195) | 192–231 | Admin, Sistem | 16 | 1 | 1 (3 case) | 0 | 0 |
| D7 | 7. Aktivitas Pencatatan Penyewaan (236) | 233–274 | Admin, Sistem | 18 | 2 | 1 (2 case) | 0 | 0 |
| D8 | 8. Aktivitas Pembayaran (279) | 276–311 | Admin, Sistem, **Pengawas** | 12 | 2 | 0 | 0 | 1 |
| D9 | 9. Aktivitas Laporan dan Ekspor CSV (316) | 313–338 | Admin, Sistem | 10 | 1 | 0 | 0 | 0 |
| D10 | 10. Aktivitas Logout Admin (343) | 340–355 | Admin, Sistem | 7 | 0 | 0 | 0 | 0 |

**Total:** 140 aktivitas, 16 decision `if`, 4 `switch`, 1 `repeat … repeat while`, 1 `note`.

## 3. Peta Fitur Sintaks PlantUML

| Sintaks | Dipakai? | Lokasi | Catatan |
|---|---|---|---|
| `@startuml` / `@enduml` | Ya | Setiap blok | 10 pasang |
| `start` / `stop` | Ya | Setiap blok | Initial & final node per diagram |
| `title` | Ya | Setiap blok | Judul tiap diagram |
| `partition` / `|swimlane|` | Ya (swimlane `|...|`) | Semua blok | Aktivitas dibagi per aktor |
| Deklarasi aktivitas `:...;` | Ya | Semua blok | Label dapat mengandung `\n` |
| `if … then … else … endif` | Ya | D1–D4, D6–D9 | 16 total |
| `switch … case … endswitch` | Ya | D3, D4, D6, D7 | 4 total |
| `repeat … repeat while` | Ya | D1 (baris 8, 28) | Loop login |
| `while … endwhile` | Tidak | — | — |
| `fork … fork again … end fork` | Tidak | — | Tidak ada proses paralel |
| `note right … end note` | Ya | D8 (304–307) | Catatan peran verifikasi |
| Transition maju | Ya | Semua | Alur sekuensial |
| Transition mundur | Tidak eksplisit | — | Loop hanya via `repeat while` |
| `detach` / `kill` | Tidak | — | — |

## 4. Aktor / Swimlane Teridentifikasi

| Aktor | Muncul di | Peran |
|---|---|---|
| **Admin** | D1–D10 | Inisiator aktivitas dan keputusan navigasi |
| **Sistem** | D1–D10 | Validasi, otorisasi, query, render, ekspor, session |
| **Pengawas** | D8 (baris 295) | Verifikasi pembayaran (satu-satunya aksi lintas-aktor) |

## 5. Integritas Sumber

- File `admin-activity-diagram.puml` **tidak diubah** selama analisis.
- Tidak ada file `.puml` lain di proyek.
- Tidak ada gambar render; perbandingan sumber-vs-gambar tidak dapat dilakukan dan dicatat sebagai keterbatasan.

## 6. Catatan Anotasi Penting dari Sumber

1. D2 (baris 62): "Menu Sistem masih nonaktif (Log WhatsApp, Integrasi, Log Aktivitas)."
2. D8 (baris 304–307): "Admin hanya melihat pembayaran. Verifikasi lunas dilakukan oleh pengawas."
3. D5 (baris 186): "Wilayah hanya menyediakan tampilan data."
4. D6 (baris 221): "Biaya penyewaan lama tetap memakai snapshot tarif."
