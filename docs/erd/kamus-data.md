# Kamus Data SIMPEC-H

- Dibuat: 2026-12-23 03:41:46 UTC
- Sumber: `information_schema` database `simpec_h` (MySQL 8.4.3), hanya membaca skema.
- Migration terakhir: `2026_12_21_180000_tambah_bagian_kas_desa_dan_snapshot_transaksi` (id 29, batch 7)
- Jumlah tabel: 19 (domain 11, teknis 8)
- Jumlah kolom: 223 (domain 181, teknis 42)
- Jumlah FK: 30; relasi logis: 6

Ringkasan menurut kelompok:

| Kelompok | Jumlah tabel | Jumlah kolom |
|---|---:|---:|
| AKUN & LAHAN | 2 | 29 |
| PERMINTAAN & PENUGASAN | 2 | 35 |
| TRANSAKSI & PEMBAYARAN | 2 | 58 |
| DISTRIBUSI DANA | 2 | 28 |
| BIAYA OPERASIONAL & ALAT | 1 | 12 |
| KEAMANAN & AUDIT | 2 | 19 |
| Tabel teknis Laravel | 8 | 42 |

Kolom teknis generated (`lahan_aktif_key`, `aktif_key`) dan seluruh kolom lain tetap dicatat di sini. Kolom turunan bisnis `tarif_desa.bagian_kas_desa` digambarkan sebagai elips putus-putus; kolom turunan teknis tidak digambar.

### tabel `pengguna` — 18 kolom

- Nama tabel: `pengguna`
- Kelompok: AKUN & LAHAN
- Fungsi: Akun pengguna dengan peran admin, pengawas, operator, pembantu_operator, atau petani; data login dan kontak pendukung.
- Kunci utama: `id`
- Unique index: users_email_unique (email); users_nik_unique (nik); users_no_hp_unique (no_hp)
- Foreign key: -
- Check constraint: -
- Indeks: unique PRIMARY (id); unique users_email_unique (email); unique users_nik_unique (nik); unique users_no_hp_unique (no_hp)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `pengguna` | `id` | bigint unsigned | 20 | tidak | - | ya | - | - | normal | - | Identifier internal akun (PK auto-increment). |
| 2 | `pengguna` | `nama_lengkap` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Nama lengkap pengguna. |
| 3 | `pengguna` | `nik` | char(16) | 16 | ya | - | - | - | users_nik_unique | normal | - | NIK 16 digit; unik dan boleh kosong. Aturan bisnis menyebut NIK hidden dan tidak boleh ditampilkan penuh atau ditulis ke log. |
| 4 | `pengguna` | `email` | varchar(255) | 255 | ya | - | - | - | users_email_unique | normal | - | Email login; unik dan boleh kosong. |
| 5 | `pengguna` | `email_verified_at` | timestamp | - | ya | - | - | - | - | normal | - | Waktu verifikasi email; kosong sebelum diverifikasi. |
| 6 | `pengguna` | `password` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Hash password Laravel; bukan teks plain. |
| 7 | `pengguna` | `remember_token` | varchar(100) | 100 | ya | - | - | - | - | normal | - | Token ingatan sesi Laravel; boleh kosong. |
| 8 | `pengguna` | `created_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp created otomatis Laravel. |
| 9 | `pengguna` | `updated_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp updated otomatis Laravel. |
| 10 | `pengguna` | `no_hp` | varchar(15) | 15 | ya | - | - | - | users_no_hp_unique | normal | - | Nomor HP; unik dan boleh kosong. Aturan bisnis menyebut no HP boleh kosong, tetapi validasi registrasi saat ini mewajibkan no_hp; ini ketidaksesuaian yang sudah dikenal. |
| 11 | `pengguna` | `desa` | varchar(255) | 255 | ya | - | - | - | - | normal | - | Desa tempat pengguna berdomisili atau beroperasi. |
| 12 | `pengguna` | `alamat` | varchar(255) | 255 | ya | - | - | - | - | normal | - | Alamat lengkap pengguna. |
| 13 | `pengguna` | `lintang` | decimal(11,8) | 11,8 | ya | - | - | - | - | normal | - | Lintang koordinat pengguna (decimal 11,8). |
| 14 | `pengguna` | `bujur` | decimal(11,8) | 11,8 | ya | - | - | - | - | normal | - | Bujur koordinat pengguna (decimal 11,8). |
| 15 | `pengguna` | `peran` | varchar(255) | 255 | tidak | `petani` | - | - | - | normal | - | Peran pengguna: admin, pengawas, operator, pembantu_operator, atau petani. |
| 16 | `pengguna` | `aktif` | tinyint(1) | 1 | tidak | `1` | - | - | - | normal | - | Status akun: 1 aktif, 0 nonaktif. |
| 17 | `pengguna` | `no_hp_terverifikasi_pada` | timestamp | - | ya | - | - | - | - | normal | - | Waktu nomor HP terverifikasi; kosong jika belum. |
| 18 | `pengguna` | `persetujuan_otp_wa_pada` | timestamp | - | ya | - | - | - | - | normal | - | Waktu persetujuan pengiriman OTP WhatsApp; kosong jika belum. |

### tabel `lahan` — 11 kolom

- Nama tabel: `lahan`
- Kelompok: AKUN & LAHAN
- Fungsi: Data lahan milik/diajukan petani, termasuk luas, koordinat, dan status arsip.
- Kunci utama: `id`
- Unique index: -
- Foreign key: lahan.petani_id -> pengguna.id (lahan_petani_id_foreign; ON DELETE RESTRICT)
- Check constraint: -
- Indeks: index lahan_petani_id_foreign (petani_id); unique PRIMARY (id)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `lahan` | `id` | bigint unsigned | 20 | tidak | - | ya | - | - | normal | - | Identifier lahan (PK auto-increment). |
| 2 | `lahan` | `petani_id` | bigint unsigned | 20 | tidak | - | - | `pengguna.id` | - | normal | - | FK ke pengguna.id; pemilik/pengaju lahan. ON DELETE RESTRICT. |
| 3 | `lahan` | `nama_lahan` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Nama atau label lahan. |
| 4 | `lahan` | `alamat_patokan` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Alamat patokan lokasi lahan. |
| 5 | `lahan` | `desa` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Desa lahan. |
| 6 | `lahan` | `lintang` | decimal(10,7) | 10,7 | tidak | - | - | - | - | normal | - | Lintang koordinat lahan (decimal 10,7). |
| 7 | `lahan` | `bujur` | decimal(10,7) | 10,7 | tidak | - | - | - | - | normal | - | Bujur koordinat lahan (decimal 10,7). |
| 8 | `lahan` | `luas_hektar` | decimal(10,2) | 10,2 | ya | - | - | - | - | normal | - | Luas lahan dalam hektar; boleh kosong. Aturan bisnis menyebut biaya tidak dihitung dari luas lahan. |
| 9 | `lahan` | `diarsipkan_pada` | timestamp | - | ya | - | - | - | - | normal | - | Waktu lahan diarsipkan; kosong jika masih aktif. |
| 10 | `lahan` | `created_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp created otomatis Laravel. |
| 11 | `lahan` | `updated_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp updated otomatis Laravel. |

### tabel `alat_combine_harvester` — 14 kolom

- Nama tabel: `alat_combine_harvester`
- Kelompok: PERMINTAAN & PENUGASAN
- Fungsi: Master alat combine harvester, termasuk kode unit, identitas mesin, status, dan koordinat pangkalan.
- Kunci utama: `id`
- Unique index: machines_asset_code_unique (kode_unit)
- Foreign key: -
- Check constraint: -
- Indeks: unique machines_asset_code_unique (kode_unit); index machines_status_index (status); unique PRIMARY (id)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `alat_combine_harvester` | `id` | bigint unsigned | 20 | tidak | - | ya | - | - | normal | - | Identifier alat (PK auto-increment). |
| 2 | `alat_combine_harvester` | `kode_unit` | varchar(255) | 255 | tidak | - | - | - | machines_asset_code_unique | normal | - | Kode unit alat; unik. |
| 3 | `alat_combine_harvester` | `nama` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Nama alat. |
| 4 | `alat_combine_harvester` | `model` | varchar(255) | 255 | ya | - | - | - | - | normal | - | Model alat. |
| 5 | `alat_combine_harvester` | `nomor_seri_mesin` | varchar(255) | 255 | ya | - | - | - | - | normal | - | Nomor seri mesin. |
| 6 | `alat_combine_harvester` | `nomor_seri_rangka` | varchar(255) | 255 | ya | - | - | - | - | normal | - | Nomor seri rangka. |
| 7 | `alat_combine_harvester` | `tahun_perolehan` | smallint unsigned | 5 | ya | - | - | - | - | normal | - | Tahun perolehan alat. |
| 8 | `alat_combine_harvester` | `sumber_perolehan` | varchar(255) | 255 | ya | - | - | - | - | normal | - | Sumber perolehan alat. |
| 9 | `alat_combine_harvester` | `status` | varchar(255) | 255 | tidak | `available` | - | - | - | normal | - | Status alat; default available. |
| 10 | `alat_combine_harvester` | `catatan` | text | 65535 | ya | - | - | - | - | normal | - | Catatan alat. |
| 11 | `alat_combine_harvester` | `lintang_pangkalan` | decimal(11,8) | 11,8 | ya | - | - | - | - | normal | - | Lintang koordinat pangkalan/alat (decimal 11,8). |
| 12 | `alat_combine_harvester` | `bujur_pangkalan` | decimal(11,8) | 11,8 | ya | - | - | - | - | normal | - | Bujur koordinat pangkalan/alat (decimal 11,8). |
| 13 | `alat_combine_harvester` | `created_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp created otomatis Laravel. |
| 14 | `alat_combine_harvester` | `updated_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp updated otomatis Laravel. |

### tabel `pengajuan_penyewaan` — 21 kolom

- Nama tabel: `pengajuan_penyewaan`
- Kelompok: PERMINTAAN & PENUGASAN
- Fungsi: Permintaan penyewaan panen dari petani, berstatus pending/approved/scheduled/completed, beserta penugasan pengawas, operator, pembantu, dan alat.
- Kunci utama: `id`
- Unique index: pengajuan_penyewaan_lahan_aktif_unique (lahan_aktif_key)
- Foreign key: pengajuan_penyewaan.petani_id -> pengguna.id (harvest_requests_farmer_id_foreign; ON DELETE RESTRICT); pengajuan_penyewaan.pembantu_id -> pengguna.id (harvest_requests_helper_id_foreign; ON DELETE RESTRICT); pengajuan_penyewaan.alat_id -> alat_combine_harvester.id (harvest_requests_machine_id_foreign; ON DELETE RESTRICT); pengajuan_penyewaan.operator_id -> pengguna.id (harvest_requests_operator_id_foreign; ON DELETE RESTRICT); pengajuan_penyewaan.pengawas_id -> pengguna.id (harvest_requests_supervisor_id_foreign; ON DELETE RESTRICT); pengajuan_penyewaan.lahan_id -> lahan.id (pengajuan_penyewaan_lahan_id_foreign; ON DELETE RESTRICT)
- Check constraint: -
- Indeks: index harvest_requests_farmer_id_foreign (petani_id); index harvest_requests_helper_id_foreign (pembantu_id); index harvest_requests_machine_id_foreign (alat_id); index harvest_requests_operator_id_foreign (operator_id); index harvest_requests_status_preferred_date_index (status, tanggal_diinginkan); index harvest_requests_supervisor_id_foreign (pengawas_id); unique pengajuan_penyewaan_lahan_aktif_unique (lahan_aktif_key); index pengajuan_penyewaan_lahan_id_foreign (lahan_id); unique PRIMARY (id)
- Kolom turunan/generated (rumus): `lahan_aktif_key` (VIRTUAL GENERATED): CASE WHEN status IN ('pending','approved','scheduled') THEN lahan_id END
- Kolom teknis disembunyikan dari diagram: `lahan_aktif_key`
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `pengajuan_penyewaan` | `id` | bigint unsigned | 20 | tidak | - | ya | - | - | normal | - | Identifier pengajuan (PK auto-increment). |
| 2 | `pengajuan_penyewaan` | `petani_id` | bigint unsigned | 20 | tidak | - | - | `pengguna.id` | - | normal | - | FK ke pengguna.id; petani pengajuan. ON DELETE RESTRICT. |
| 3 | `pengajuan_penyewaan` | `lahan_id` | bigint unsigned | 20 | ya | - | - | `lahan.id` | - | normal | - | FK nullable ke lahan.id; lahan yang diajukan. ON DELETE RESTRICT. |
| 4 | `pengajuan_penyewaan` | `desa` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Desa permintaan. |
| 5 | `pengajuan_penyewaan` | `jarak_km` | decimal(8,2) | 8,2 | ya | - | - | - | - | normal | - | Jarak informasi dari pool ke lahan; tidak dipakai menghitung biaya. |
| 6 | `pengajuan_penyewaan` | `durasi_menit` | int unsigned | 10 | ya | - | - | - | - | normal | - | Durasi kerja dalam menit; fungsi singkatnya perlu konfirmasi. |
| 7 | `pengajuan_penyewaan` | `tanggal_diinginkan` | date | - | tidak | - | - | - | - | normal | - | Tanggal yang diinginkan petani. |
| 8 | `pengajuan_penyewaan` | `perkiraan_kg` | decimal(12,2) | 12,2 | ya | - | - | - | - | normal | - | Perkiraan bobot panen dalam kg. |
| 9 | `pengajuan_penyewaan` | `perkiraan_jumlah_karung` | int unsigned | 10 | ya | - | - | - | - | normal | - | Perkiraan jumlah karung. |
| 10 | `pengajuan_penyewaan` | `catatan` | text | 65535 | ya | - | - | - | - | normal | - | Catatan permintaan. |
| 11 | `pengajuan_penyewaan` | `status` | varchar(255) | 255 | tidak | `pending` | - | - | - | normal | - | Status pengajuan; alur acuan pending, approved, scheduled, dan completed. Tidak ada CHECK constraint di skema; daftar nilai perlu konfirmasi. |
| 12 | `pengajuan_penyewaan` | `pengawas_id` | bigint unsigned | 20 | ya | - | - | `pengguna.id` | - | normal | - | FK nullable ke pengguna.id; pengawas penanggung jawab. ON DELETE RESTRICT. |
| 13 | `pengajuan_penyewaan` | `operator_id` | bigint unsigned | 20 | ya | - | - | `pengguna.id` | - | normal | - | FK nullable ke pengguna.id; operator yang ditugaskan. ON DELETE RESTRICT. |
| 14 | `pengajuan_penyewaan` | `pembantu_id` | bigint unsigned | 20 | ya | - | - | `pengguna.id` | - | normal | - | FK nullable ke pengguna.id; pembantu operator yang ditugaskan. ON DELETE RESTRICT. |
| 15 | `pengajuan_penyewaan` | `alat_id` | bigint unsigned | 20 | ya | - | - | `alat_combine_harvester.id` | - | normal | - | FK nullable ke alat_combine_harvester.id; alat yang dipakai. ON DELETE RESTRICT. |
| 16 | `pengajuan_penyewaan` | `dijadwalkan_pada` | datetime | - | ya | - | - | - | - | normal | - | Waktu jadwal pekerjaan; kosong sebelum dijadwalkan. |
| 17 | `pengajuan_penyewaan` | `disepakati_pada` | datetime | - | ya | - | - | - | - | normal | - | Waktu kesepakatan; kosong sebelum disepakati. |
| 18 | `pengajuan_penyewaan` | `catatan_keputusan` | text | 65535 | ya | - | - | - | - | normal | - | Catatan keputusan pengawas. |
| 19 | `pengajuan_penyewaan` | `created_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp created otomatis Laravel. |
| 20 | `pengajuan_penyewaan` | `updated_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp updated otomatis Laravel. |
| 21 | `pengajuan_penyewaan` | `lahan_aktif_key` | bigint unsigned | 20 | ya | - | - | - | pengajuan_penyewaan_lahan_aktif_unique | teknis (disembunyikan dari diagram); generated VIRTUAL | CASE WHEN status IN ('pending','approved','scheduled') THEN lahan_id END — Unique index pengajuan_penyewaan_lahan_aktif_unique. Nilai NULL tidak dihitung unik di MySQL. | Kolom turunan VIRTUAL; kunci unik untuk mencegah lebih dari satu pengajuan aktif per lahan. |

### tabel `transaksi_penyewaan` — 39 kolom

- Nama tabel: `transaksi_penyewaan`
- Kelompok: TRANSAKSI & PEMBAYARAN
- Fungsi: Transaksi penyewaan/panen yang membuat snapshot tarif, bagian hasil, status verifikasi, dan data pembayaran Midtrans.
- Kunci utama: `id`
- Unique index: rentals_harvest_request_id_unique (pengajuan_penyewaan_id); rentals_midtrans_order_id_unique (midtrans_order_id)
- Foreign key: transaksi_penyewaan.dibuat_oleh -> pengguna.id (rentals_created_by_foreign; ON DELETE RESTRICT); transaksi_penyewaan.petani_id -> pengguna.id (rentals_farmer_id_foreign; ON DELETE RESTRICT); transaksi_penyewaan.pengajuan_penyewaan_id -> pengajuan_penyewaan.id (rentals_harvest_request_id_foreign; ON DELETE SET NULL); transaksi_penyewaan.pembantu_id -> pengguna.id (rentals_helper_id_foreign; ON DELETE RESTRICT); transaksi_penyewaan.alat_id -> alat_combine_harvester.id (rentals_machine_id_foreign; ON DELETE RESTRICT); transaksi_penyewaan.operator_id -> pengguna.id (rentals_operator_id_foreign; ON DELETE RESTRICT); transaksi_penyewaan.dibayar_oleh -> pengguna.id (rentals_paid_by_foreign; ON DELETE RESTRICT); transaksi_penyewaan.pengawas_id -> pengguna.id (rentals_supervisor_id_foreign; ON DELETE RESTRICT); transaksi_penyewaan.tarif_desa_id -> tarif_desa.id (rentals_village_tariff_id_foreign; ON DELETE RESTRICT); transaksi_penyewaan.diverifikasi_oleh -> pengguna.id (transaksi_penyewaan_diverifikasi_oleh_foreign; ON DELETE RESTRICT); transaksi_penyewaan.lahan_id -> lahan.id (transaksi_penyewaan_lahan_id_foreign; ON DELETE RESTRICT)
- Check constraint: -
- Indeks: unique PRIMARY (id); index rentals_created_by_foreign (dibuat_oleh); index rentals_farmer_id_foreign (petani_id); unique rentals_harvest_request_id_unique (pengajuan_penyewaan_id); index rentals_helper_id_foreign (pembantu_id); index rentals_machine_id_foreign (alat_id); unique rentals_midtrans_order_id_unique (midtrans_order_id); index rentals_midtrans_status_index (midtrans_status); index rentals_operator_id_foreign (operator_id); index rentals_paid_by_foreign (dibayar_oleh); index rentals_payment_status_harvest_date_index (status_pembayaran, tanggal_panen); index rentals_supervisor_id_foreign (pengawas_id); index rentals_village_harvest_date_index (desa, tanggal_panen); index rentals_village_tariff_id_foreign (tarif_desa_id); index transaksi_penyewaan_diverifikasi_oleh_foreign (diverifikasi_oleh); index transaksi_penyewaan_lahan_id_foreign (lahan_id)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: `status_pembayaran` — Duplikat dengan pembayaran.status; sumber pembayaran non-tunai adalah tabel pembayaran dan webhook. Kolom tidak dihapus.; `midtrans_order_id` — Duplikat dengan pembayaran.midtrans_order_id; unique. Kolom tidak dihapus.; `midtrans_transaction_id` — Duplikat dengan pembayaran.midtrans_transaction_id. Kolom tidak dihapus.; `midtrans_payment_type` — Duplikat dengan pembayaran.midtrans_payment_type. Kolom tidak dihapus.; `midtrans_status` — Duplikat dengan pembayaran.midtrans_status. Kolom tidak dihapus.; `snap_token` — Duplikat dengan pembayaran.snap_token. Kolom tidak dihapus.; `snap_redirect_url` — Duplikat dengan pembayaran.snap_redirect_url. Kolom tidak dihapus.; `kedaluwarsa_pembayaran_pada` — Duplikat dengan pembayaran.kedaluwarsa_pada. Kolom tidak dihapus.

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `transaksi_penyewaan` | `id` | bigint unsigned | 20 | tidak | - | ya | - | - | normal | - | Identifier transaksi (PK auto-increment). |
| 2 | `transaksi_penyewaan` | `petani_id` | bigint unsigned | 20 | tidak | - | - | `pengguna.id` | - | normal | - | FK ke pengguna.id; petani transaksi. ON DELETE RESTRICT. |
| 3 | `transaksi_penyewaan` | `pengajuan_penyewaan_id` | bigint unsigned | 20 | ya | - | - | `pengajuan_penyewaan.id` | rentals_harvest_request_id_unique | normal | - | FK nullable ke pengajuan_penyewaan.id; permintaan yang menjadi transaksi. Unique: satu transaksi per pengajuan. ON DELETE SET NULL. |
| 4 | `transaksi_penyewaan` | `lahan_id` | bigint unsigned | 20 | ya | - | - | `lahan.id` | - | normal | - | FK nullable ke lahan.id; lahan transaksi. ON DELETE RESTRICT. |
| 5 | `transaksi_penyewaan` | `tarif_desa_id` | bigint unsigned | 20 | tidak | - | - | `tarif_desa.id` | - | normal | - | FK ke tarif_desa.id; tarif yang dipakai. ON DELETE RESTRICT. |
| 6 | `transaksi_penyewaan` | `pengawas_id` | bigint unsigned | 20 | tidak | - | - | `pengguna.id` | - | normal | - | FK ke pengguna.id; pengawas transaksi. ON DELETE RESTRICT. |
| 7 | `transaksi_penyewaan` | `operator_id` | bigint unsigned | 20 | tidak | - | - | `pengguna.id` | - | normal | - | FK ke pengguna.id; operator transaksi. ON DELETE RESTRICT. |
| 8 | `transaksi_penyewaan` | `pembantu_id` | bigint unsigned | 20 | tidak | - | - | `pengguna.id` | - | normal | - | FK ke pengguna.id; pembantu transaksi. ON DELETE RESTRICT. |
| 9 | `transaksi_penyewaan` | `alat_id` | bigint unsigned | 20 | tidak | - | - | `alat_combine_harvester.id` | - | normal | - | FK ke alat_combine_harvester.id; alat transaksi. ON DELETE RESTRICT. |
| 10 | `transaksi_penyewaan` | `dibuat_oleh` | bigint unsigned | 20 | tidak | - | - | `pengguna.id` | - | normal | - | FK ke pengguna.id; pencatat transaksi. ON DELETE RESTRICT. |
| 11 | `transaksi_penyewaan` | `desa` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Desa transaksi (salinan dari permintaan/tarif). |
| 12 | `transaksi_penyewaan` | `tanggal_panen` | date | - | tidak | - | - | - | - | normal | - | Tanggal panen/transaksi. |
| 13 | `transaksi_penyewaan` | `jumlah_karung` | int unsigned | 10 | tidak | - | - | - | - | normal | - | Jumlah karung panen. |
| 14 | `transaksi_penyewaan` | `bagian_pengawas` | bigint unsigned | 20 | ya | - | - | - | - | normal | - | Snapshot bagian Rp Pengawas dari tarif pada saat transaksi. |
| 15 | `transaksi_penyewaan` | `bagian_operator` | bigint unsigned | 20 | ya | - | - | - | - | normal | - | Snapshot bagian Rp Operator dari tarif pada saat transaksi. |
| 16 | `transaksi_penyewaan` | `bagian_pembantu` | bigint unsigned | 20 | ya | - | - | - | - | normal | - | Snapshot bagian Rp Pembantu dari tarif pada saat transaksi. |
| 17 | `transaksi_penyewaan` | `bagian_kas_desa` | bigint unsigned | 20 | ya | - | - | - | - | normal | - | Snapshot porsi kas desa dari tarif pada saat transaksi. |
| 18 | `transaksi_penyewaan` | `harga_per_karung` | bigint unsigned | 20 | tidak | - | - | - | - | normal | - | Snapshot harga per karung dari tarif pada saat transaksi. |
| 19 | `transaksi_penyewaan` | `total_biaya` | bigint unsigned | 20 | tidak | - | - | - | - | normal | - | Snapshot total biaya transaksi. |
| 20 | `transaksi_penyewaan` | `status_pembayaran` | varchar(255) | 255 | tidak | `unpaid` | - | - | - | deprecated/duplikat | Duplikat dengan pembayaran.status; sumber pembayaran non-tunai adalah tabel pembayaran dan webhook. Kolom tidak dihapus. | Status pembayaran pada transaksi; masih dipakai sebagai kolom legacy. |
| 21 | `transaksi_penyewaan` | `status_verifikasi` | varchar(32) | 32 | tidak | `menunggu` | - | - | - | normal | - | Status verifikasi karung/transaksi; default menunggu. |
| 22 | `transaksi_penyewaan` | `diverifikasi_pada` | timestamp | - | ya | - | - | - | - | normal | - | Waktu verifikasi; kosong jika belum. |
| 23 | `transaksi_penyewaan` | `status` | varchar(255) | 255 | tidak | `active` | - | - | - | normal | - | Status transaksi; default active. |
| 24 | `transaksi_penyewaan` | `dibayar_oleh` | bigint unsigned | 20 | ya | - | - | `pengguna.id` | - | normal | - | FK nullable ke pengguna.id; pembayar tunai/terima bayar. ON DELETE RESTRICT. |
| 25 | `transaksi_penyewaan` | `dibayar_pada` | timestamp | - | ya | - | - | - | - | normal | - | Waktu pembayaran; kosong jika belum. |
| 26 | `transaksi_penyewaan` | `selesai_pada` | timestamp | - | ya | - | - | - | - | normal | - | Waktu penyewaan selesai; kosong jika belum. |
| 27 | `transaksi_penyewaan` | `bukti_foto` | varchar(255) | 255 | ya | - | - | - | - | normal | - | Path bukti foto transaksi. |
| 28 | `transaksi_penyewaan` | `catatan` | text | 65535 | ya | - | - | - | - | normal | - | Catatan transaksi. |
| 29 | `transaksi_penyewaan` | `created_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp created otomatis Laravel. |
| 30 | `transaksi_penyewaan` | `updated_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp updated otomatis Laravel. |
| 31 | `transaksi_penyewaan` | `midtrans_order_id` | varchar(64) | 64 | ya | - | - | - | rentals_midtrans_order_id_unique | deprecated/duplikat | Duplikat dengan pembayaran.midtrans_order_id; unique. Kolom tidak dihapus. | ID order Midtrans lama; legacy. |
| 32 | `transaksi_penyewaan` | `midtrans_transaction_id` | varchar(64) | 64 | ya | - | - | - | - | deprecated/duplikat | Duplikat dengan pembayaran.midtrans_transaction_id. Kolom tidak dihapus. | ID transaksi Midtrans lama; legacy. |
| 33 | `transaksi_penyewaan` | `midtrans_payment_type` | varchar(32) | 32 | ya | - | - | - | - | deprecated/duplikat | Duplikat dengan pembayaran.midtrans_payment_type. Kolom tidak dihapus. | Jenis pembayaran Midtrans lama; legacy. |
| 34 | `transaksi_penyewaan` | `midtrans_status` | varchar(32) | 32 | ya | - | - | - | - | deprecated/duplikat | Duplikat dengan pembayaran.midtrans_status. Kolom tidak dihapus. | Status Midtrans lama; legacy. |
| 35 | `transaksi_penyewaan` | `snap_token` | varchar(255) | 255 | ya | - | - | - | - | deprecated/duplikat | Duplikat dengan pembayaran.snap_token. Kolom tidak dihapus. | Snap token Midtrans lama; legacy. |
| 36 | `transaksi_penyewaan` | `snap_redirect_url` | varchar(2048) | 2048 | ya | - | - | - | - | deprecated/duplikat | Duplikat dengan pembayaran.snap_redirect_url. Kolom tidak dihapus. | URL redirect Snap lama; legacy. |
| 37 | `transaksi_penyewaan` | `kedaluwarsa_pembayaran_pada` | timestamp | - | ya | - | - | - | - | deprecated/duplikat | Duplikat dengan pembayaran.kedaluwarsa_pada. Kolom tidak dihapus. | Kedaluwarsa pembayaran lama; legacy. |
| 38 | `transaksi_penyewaan` | `diverifikasi_oleh` | bigint unsigned | 20 | ya | - | - | `pengguna.id` | - | normal | - | FK nullable ke pengguna.id; pengguna yang memverifikasi. ON DELETE RESTRICT. |
| 39 | `transaksi_penyewaan` | `catatan_sengketa` | text | 65535 | ya | - | - | - | - | normal | - | Catatan sengketa verifikasi. |

### tabel `pembayaran` — 19 kolom

- Nama tabel: `pembayaran`
- Kelompok: TRANSAKSI & PEMBAYARAN
- Fungsi: Record pembayaran per transaksi, termasuk metode, status, biaya Midtrans, snap, payload webhook, dan kunci aktif.
- Kunci utama: `id`
- Unique index: pembayaran_aktif_unique (aktif_key); pembayaran_midtrans_order_id_unique (midtrans_order_id)
- Foreign key: pembayaran.dikonfirmasi_oleh -> pengguna.id (pembayaran_dikonfirmasi_oleh_foreign; ON DELETE RESTRICT); pembayaran.transaksi_penyewaan_id -> transaksi_penyewaan.id (pembayaran_transaksi_penyewaan_id_foreign; ON DELETE RESTRICT)
- Check constraint: -
- Indeks: unique pembayaran_aktif_unique (aktif_key); index pembayaran_dikonfirmasi_oleh_foreign (dikonfirmasi_oleh); unique pembayaran_midtrans_order_id_unique (midtrans_order_id); index pembayaran_midtrans_status_index (midtrans_status); index pembayaran_status_index (status); index pembayaran_transaksi_penyewaan_id_index (transaksi_penyewaan_id); unique PRIMARY (id)
- Kolom turunan/generated (rumus): `aktif_key` (VIRTUAL GENERATED): CASE WHEN status IN ('pending','paid') THEN transaksi_penyewaan_id END
- Kolom teknis disembunyikan dari diagram: `aktif_key`
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `pembayaran` | `id` | bigint unsigned | 20 | tidak | - | ya | - | - | normal | - | Identifier pembayaran (PK auto-increment). |
| 2 | `pembayaran` | `transaksi_penyewaan_id` | bigint unsigned | 20 | tidak | - | - | `transaksi_penyewaan.id` | - | normal | - | FK ke transaksi_penyewaan.id; transaksi yang dibayar. Unique: satu pembayaran per transaksi. ON DELETE RESTRICT. |
| 3 | `pembayaran` | `metode` | varchar(16) | 16 | tidak | - | - | - | - | normal | - | Metode pembayaran (misalnya qris, va, tunai); daftar nilai tidak dibatasi CHECK di skema, perlu konfirmasi. |
| 4 | `pembayaran` | `status` | varchar(32) | 32 | tidak | `pending` | - | - | - | normal | - | Status pembayaran; default pending. |
| 5 | `pembayaran` | `jumlah` | bigint unsigned | 20 | tidak | - | - | - | - | normal | - | Jumlah pembayaran dalam rupiah. |
| 6 | `pembayaran` | `biaya_midtrans` | bigint unsigned | 20 | ya | - | - | - | - | normal | - | Biaya/fee Midtrans, bila ada. |
| 7 | `pembayaran` | `midtrans_order_id` | varchar(64) | 64 | ya | - | - | - | pembayaran_midtrans_order_id_unique | normal | - | ID order Midtrans; unik dan boleh kosong. |
| 8 | `pembayaran` | `midtrans_transaction_id` | varchar(64) | 64 | ya | - | - | - | - | normal | - | ID transaksi Midtrans. |
| 9 | `pembayaran` | `midtrans_payment_type` | varchar(32) | 32 | ya | - | - | - | - | normal | - | Jenis pembayaran Midtrans. |
| 10 | `pembayaran` | `midtrans_status` | varchar(32) | 32 | ya | - | - | - | - | normal | - | Status Midtrans dari webhook/API. |
| 11 | `pembayaran` | `snap_token` | varchar(255) | 255 | ya | - | - | - | - | normal | - | Snap token Midtrans. |
| 12 | `pembayaran` | `snap_redirect_url` | varchar(2048) | 2048 | ya | - | - | - | - | normal | - | URL redirect Snap Midtrans. |
| 13 | `pembayaran` | `kedaluwarsa_pada` | timestamp | - | ya | - | - | - | - | normal | - | Kedaluwarsa pembayaran. |
| 14 | `pembayaran` | `dibayar_pada` | timestamp | - | ya | - | - | - | - | normal | - | Waktu pembayaran lunas; kosong jika belum. |
| 15 | `pembayaran` | `dikonfirmasi_oleh` | bigint unsigned | 20 | ya | - | - | `pengguna.id` | - | normal | - | FK nullable ke pengguna.id; pengguna yang mengonfirmasi pembayaran. ON DELETE RESTRICT. |
| 16 | `pembayaran` | `payload_webhook` | json | - | ya | - | - | - | - | normal | - | Payload webhook mentah dalam JSON. |
| 17 | `pembayaran` | `created_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp created otomatis Laravel. |
| 18 | `pembayaran` | `updated_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp updated otomatis Laravel. |
| 19 | `pembayaran` | `aktif_key` | bigint unsigned | 20 | ya | - | - | - | pembayaran_aktif_unique | teknis (disembunyikan dari diagram); generated VIRTUAL | CASE WHEN status IN ('pending','paid') THEN transaksi_penyewaan_id END — Unique index pembayaran_aktif_unique. Nilai NULL tidak dihitung unik di MySQL. | Kolom turunan VIRTUAL; kunci unik untuk mencegah lebih dari satu pembayaran aktif per transaksi. |

### tabel `distribusi_dana` — 17 kolom

- Nama tabel: `distribusi_dana`
- Kelompok: DISTRIBUSI DANA
- Fungsi: Satu baris distribusi bagi hasil per transaksi, berisi porsi Pengawas, Operator, Pembantu, dan Kas Desa serta status penerimaan.
- Kunci utama: `id`
- Unique index: distribusi_dana_transaksi_penyewaan_id_unique (transaksi_penyewaan_id)
- Foreign key: distribusi_dana.kas_desa_dikonfirmasi_oleh -> pengguna.id (distribusi_dana_kas_desa_dikonfirmasi_oleh_foreign; ON DELETE RESTRICT); distribusi_dana.operator_id -> pengguna.id (distribusi_dana_operator_id_foreign; ON DELETE RESTRICT); distribusi_dana.pembantu_id -> pengguna.id (distribusi_dana_pembantu_id_foreign; ON DELETE RESTRICT); distribusi_dana.pengawas_id -> pengguna.id (distribusi_dana_pengawas_id_foreign; ON DELETE RESTRICT); distribusi_dana.transaksi_penyewaan_id -> transaksi_penyewaan.id (distribusi_dana_transaksi_penyewaan_id_foreign; ON DELETE RESTRICT)
- Check constraint: -
- Indeks: index distribusi_dana_kas_desa_dikonfirmasi_oleh_foreign (kas_desa_dikonfirmasi_oleh); index distribusi_dana_operator_id_index (operator_id); index distribusi_dana_pembantu_id_index (pembantu_id); index distribusi_dana_pengawas_id_index (pengawas_id); unique distribusi_dana_transaksi_penyewaan_id_unique (transaksi_penyewaan_id); unique PRIMARY (id)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `distribusi_dana` | `id` | bigint unsigned | 20 | tidak | - | ya | - | - | normal | - | Identifier distribusi (PK auto-increment). |
| 2 | `distribusi_dana` | `transaksi_penyewaan_id` | bigint unsigned | 20 | tidak | - | - | `transaksi_penyewaan.id` | distribusi_dana_transaksi_penyewaan_id_unique | normal | - | FK ke transaksi_penyewaan.id; transaksi sumber distribusi. Unique: satu distribusi per transaksi. ON DELETE RESTRICT. |
| 3 | `distribusi_dana` | `jumlah_karung` | bigint unsigned | 20 | tidak | - | - | - | - | normal | - | Jumlah karung yang dibagi. |
| 4 | `distribusi_dana` | `bagian_pengawas` | bigint unsigned | 20 | tidak | - | - | - | - | normal | - | Porsi rupiah untuk Pengawas. |
| 5 | `distribusi_dana` | `bagian_operator` | bigint unsigned | 20 | tidak | - | - | - | - | normal | - | Porsi rupiah untuk Operator. |
| 6 | `distribusi_dana` | `bagian_pembantu` | bigint unsigned | 20 | tidak | - | - | - | - | normal | - | Porsi rupiah untuk Pembantu Operator. |
| 7 | `distribusi_dana` | `bagian_kas_desa` | bigint unsigned | 20 | tidak | - | - | - | - | normal | - | Porsi rupiah kas desa; snapshot dari tarif. |
| 8 | `distribusi_dana` | `pengawas_id` | bigint unsigned | 20 | ya | - | - | `pengguna.id` | - | normal | - | FK nullable ke pengguna.id; penerima/pengawas. ON DELETE RESTRICT. |
| 9 | `distribusi_dana` | `operator_id` | bigint unsigned | 20 | ya | - | - | `pengguna.id` | - | normal | - | FK nullable ke pengguna.id; penerima/operator. ON DELETE RESTRICT. |
| 10 | `distribusi_dana` | `pembantu_id` | bigint unsigned | 20 | ya | - | - | `pengguna.id` | - | normal | - | FK nullable ke pengguna.id; penerima/pembantu. ON DELETE RESTRICT. |
| 11 | `distribusi_dana` | `pengawas_diterima_pada` | timestamp | - | ya | - | - | - | - | normal | - | Waktu porsi Pengawas diterima; kosong jika belum. |
| 12 | `distribusi_dana` | `operator_diterima_pada` | timestamp | - | ya | - | - | - | - | normal | - | Waktu porsi Operator diterima; kosong jika belum. |
| 13 | `distribusi_dana` | `pembantu_diterima_pada` | timestamp | - | ya | - | - | - | - | normal | - | Waktu porsi Pembantu diterima; kosong jika belum. |
| 14 | `distribusi_dana` | `kas_desa_diterima_pada` | timestamp | - | ya | - | - | - | - | normal | - | Waktu porsi kas desa diterima; kosong jika belum. |
| 15 | `distribusi_dana` | `kas_desa_dikonfirmasi_oleh` | bigint unsigned | 20 | ya | - | - | `pengguna.id` | - | normal | - | FK nullable ke pengguna.id; pengguna yang mengonfirmasi penerimaan kas desa. ON DELETE RESTRICT. |
| 16 | `distribusi_dana` | `created_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp created otomatis Laravel. |
| 17 | `distribusi_dana` | `updated_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp updated otomatis Laravel. |

### tabel `tarif_desa` — 11 kolom

- Nama tabel: `tarif_desa`
- Kelompok: DISTRIBUSI DANA
- Fungsi: Tarif per desa dan tanggal berlaku, termasuk harga per karung dan porsi bagi hasil; bagian kas desa adalah kolom turunan.
- Kunci utama: `id`
- Unique index: village_tariffs_village_effective_from_unique (desa, berlaku_mulai)
- Foreign key: tarif_desa.dibuat_oleh -> pengguna.id (village_tariffs_created_by_foreign; ON DELETE SET NULL)
- Check constraint: tarif_desa_bagian_tidak_melebihi_harga ((((`bagian_pengawas` + `bagian_operator`) + `bagian_pembantu`) <= `harga_per_karung`))
- Indeks: unique PRIMARY (id); index village_tariffs_created_by_foreign (dibuat_oleh); unique village_tariffs_village_effective_from_unique (desa, berlaku_mulai)
- Kolom turunan/generated (rumus): `bagian_kas_desa` (STORED GENERATED): harga_per_karung - bagian_pengawas - bagian_operator - bagian_pembantu
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `tarif_desa` | `id` | bigint unsigned | 20 | tidak | - | ya | - | - | normal | - | Identifier tarif (PK auto-increment). |
| 2 | `tarif_desa` | `desa` | varchar(255) | 255 | tidak | - | - | - | village_tariffs_village_effective_from_unique (gabungan: desa, berlaku_mulai) | normal | - | Desa tarif. |
| 3 | `tarif_desa` | `harga_per_karung` | bigint unsigned | 20 | tidak | - | - | - | - | normal | - | Harga per karung dalam rupiah. |
| 4 | `tarif_desa` | `bagian_pengawas` | bigint unsigned | 20 | tidak | `0` | - | - | - | normal | - | Porsi rupiah Pengawas per karung. |
| 5 | `tarif_desa` | `bagian_operator` | bigint unsigned | 20 | tidak | `0` | - | - | - | normal | - | Porsi rupiah Operator per karung. |
| 6 | `tarif_desa` | `bagian_pembantu` | bigint unsigned | 20 | tidak | `0` | - | - | - | normal | - | Porsi rupiah Pembantu Operator per karung. |
| 7 | `tarif_desa` | `bagian_kas_desa` | bigint unsigned | 20 | ya | - | - | - | - | turunan bisnis (elips putus-putus); generated STORED | harga_per_karung - bagian_pengawas - bagian_operator - bagian_pembantu — Constraint CHECK tarif_desa_bagian_tidak_melebihi_harga memastikan jumlah porsi pegawai tidak melebihi harga. | Kolom turunan STORED; sisa harga setelah porsi pegawai. |
| 8 | `tarif_desa` | `berlaku_mulai` | date | - | tidak | - | - | - | village_tariffs_village_effective_from_unique (gabungan: desa, berlaku_mulai) | normal | - | Tanggal berlaku tarif. |
| 9 | `tarif_desa` | `dibuat_oleh` | bigint unsigned | 20 | ya | - | - | `pengguna.id` | - | normal | - | FK nullable ke pengguna.id; pencipta tarif. ON DELETE SET NULL. |
| 10 | `tarif_desa` | `created_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp created otomatis Laravel. |
| 11 | `tarif_desa` | `updated_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp updated otomatis Laravel. |

### tabel `tutup_hari_kerja` — 12 kolom

- Nama tabel: `tutup_hari_kerja`
- Kelompok: BIAYA OPERASIONAL & ALAT
- Fungsi: Rekap tutup hari kerja alat: pemakaian BBM, biaya, koordinat, dan jumlah karung; satu catatan per alat dan tanggal.
- Kunci utama: `id`
- Unique index: tutup_hari_kerja_alat_id_tanggal_unique (alat_id, tanggal)
- Foreign key: tutup_hari_kerja.alat_id -> alat_combine_harvester.id (tutup_hari_kerja_alat_id_foreign; ON DELETE RESTRICT); tutup_hari_kerja.dicatat_oleh -> pengguna.id (tutup_hari_kerja_dicatat_oleh_foreign; ON DELETE RESTRICT)
- Check constraint: -
- Indeks: unique PRIMARY (id); unique tutup_hari_kerja_alat_id_tanggal_unique (alat_id, tanggal); index tutup_hari_kerja_dicatat_oleh_foreign (dicatat_oleh)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `tutup_hari_kerja` | `id` | bigint unsigned | 20 | tidak | - | ya | - | - | normal | - | Identifier rekap tutup hari (PK auto-increment). |
| 2 | `tutup_hari_kerja` | `alat_id` | bigint unsigned | 20 | tidak | - | - | `alat_combine_harvester.id` | tutup_hari_kerja_alat_id_tanggal_unique (gabungan: alat_id, tanggal) | normal | - | FK ke alat_combine_harvester.id; alat yang tutup hari. Unique gabungan dengan tanggal. ON DELETE RESTRICT. |
| 3 | `tutup_hari_kerja` | `tanggal` | date | - | tidak | - | - | - | tutup_hari_kerja_alat_id_tanggal_unique (gabungan: alat_id, tanggal) | normal | - | Tanggal tutup hari. |
| 4 | `tutup_hari_kerja` | `dicatat_oleh` | bigint unsigned | 20 | tidak | - | - | `pengguna.id` | - | normal | - | FK ke pengguna.id; pencatat. ON DELETE RESTRICT. |
| 5 | `tutup_hari_kerja` | `liter_bbm` | decimal(6,2) | 6,2 | tidak | - | - | - | - | normal | - | Konsumsi BBM dalam liter. |
| 6 | `tutup_hari_kerja` | `harga_per_liter` | bigint unsigned | 20 | tidak | - | - | - | - | normal | - | Harga BBM per liter. |
| 7 | `tutup_hari_kerja` | `total_biaya` | bigint unsigned | 20 | tidak | - | - | - | - | normal | - | Total biaya; skema menyimpan nilai, tidak berupa kolom generated. Rumus perhitungan perlu konfirmasi. |
| 8 | `tutup_hari_kerja` | `lintang` | decimal(10,7) | 10,7 | tidak | - | - | - | - | normal | - | Lintang koordinat; titik yang diinginkan perlu konfirmasi (lokasi alat/operasi). |
| 9 | `tutup_hari_kerja` | `bujur` | decimal(10,7) | 10,7 | tidak | - | - | - | - | normal | - | Bujur koordinat; titik yang diinginkan perlu konfirmasi. |
| 10 | `tutup_hari_kerja` | `jumlah_karung` | int unsigned | 10 | tidak | - | - | - | - | normal | - | Jumlah karung pada hari tutup. |
| 11 | `tutup_hari_kerja` | `created_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp created otomatis Laravel. |
| 12 | `tutup_hari_kerja` | `updated_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp updated otomatis Laravel. |

### tabel `log_aktivitas` — 11 kolom

- Nama tabel: `log_aktivitas`
- Kelompok: KEAMANAN & AUDIT
- Fungsi: Audit aktivitas CRUD dan aksi sistem dengan subjek polimorfik, perubahan JSON, dan IP.
- Kunci utama: `id`
- Unique index: -
- Foreign key: log_aktivitas.pengguna_id -> pengguna.id (activity_logs_user_id_foreign; ON DELETE SET NULL)
- Check constraint: -
- Indeks: index activity_logs_action_index (aksi); index activity_logs_subject_type_subject_id_index (tipe_subjek, id_subjek); index activity_logs_user_id_foreign (pengguna_id); unique PRIMARY (id)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `log_aktivitas` | `id` | bigint unsigned | 20 | tidak | - | ya | - | - | normal | - | Identifier log (PK auto-increment). |
| 2 | `log_aktivitas` | `pengguna_id` | bigint unsigned | 20 | ya | - | - | `pengguna.id` | - | normal | - | FK nullable ke pengguna.id; pengguna yang melakukan aksi. ON DELETE SET NULL. |
| 3 | `log_aktivitas` | `aksi` | varchar(32) | 32 | tidak | - | - | - | - | normal | - | Nama aksi/verb audit. |
| 4 | `log_aktivitas` | `tipe_subjek` | varchar(255) | 255 | ya | - | - | - | - | normal | - | Polimorfik: jenis subjek (misalnya nama tabel model); daftar nilai tidak ada CHECK, perlu konfirmasi. |
| 5 | `log_aktivitas` | `id_subjek` | bigint unsigned | 20 | ya | - | - | - | - | normal | - | Polimorfik: ID subjek; tanpa FK. |
| 6 | `log_aktivitas` | `label_subjek` | varchar(255) | 255 | ya | - | - | - | - | normal | - | Label denormalisasi subjek untuk tampilan. |
| 7 | `log_aktivitas` | `deskripsi` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Deskripsi singkat aktivitas. |
| 8 | `log_aktivitas` | `perubahan` | json | - | ya | - | - | - | - | normal | - | Perubahan nilai dalam JSON. |
| 9 | `log_aktivitas` | `alamat_ip` | varchar(45) | 45 | ya | - | - | - | - | normal | - | Alamat IP pembuat aktivitas (maksimal 45 karakter). |
| 10 | `log_aktivitas` | `created_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp created otomatis Laravel. |
| 11 | `log_aktivitas` | `updated_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp updated otomatis Laravel. |

### tabel `tantangan_reset_password` — 8 kolom

- Nama tabel: `tantangan_reset_password`
- Kelompok: KEAMANAN & AUDIT
- Fungsi: Tantangan/antrian reset password dan OTP per pengguna, dengan hash token/OTP dan batas percobaan.
- Kunci utama: `id`
- Unique index: password_reset_challenges_token_hash_unique (hash_token); password_reset_challenges_user_id_unique (pengguna_id)
- Foreign key: tantangan_reset_password.pengguna_id -> pengguna.id (password_reset_challenges_user_id_foreign; ON DELETE CASCADE)
- Check constraint: -
- Indeks: index password_reset_challenges_expires_at_index (kedaluwarsa_pada); unique password_reset_challenges_token_hash_unique (hash_token); unique password_reset_challenges_user_id_unique (pengguna_id); unique PRIMARY (id)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `tantangan_reset_password` | `id` | bigint unsigned | 20 | tidak | - | ya | - | - | normal | - | Identifier tantangan (PK auto-increment). |
| 2 | `tantangan_reset_password` | `pengguna_id` | bigint unsigned | 20 | tidak | - | - | `pengguna.id` | password_reset_challenges_user_id_unique | normal | - | FK ke pengguna.id; pengguna terkait. Unique: satu tantangan per pengguna. ON DELETE CASCADE. |
| 3 | `tantangan_reset_password` | `hash_token` | varchar(64) | 64 | tidak | - | - | - | password_reset_challenges_token_hash_unique | normal | - | Hash token reset; unik. |
| 4 | `tantangan_reset_password` | `hash_otp` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Hash OTP. |
| 5 | `tantangan_reset_password` | `percobaan` | tinyint unsigned | 3 | tidak | `0` | - | - | - | normal | - | Jumlah percobaan OTP/token. |
| 6 | `tantangan_reset_password` | `kedaluwarsa_pada` | timestamp | - | tidak | - | - | - | - | normal | - | Waktu kedaluwarsa tantangan. |
| 7 | `tantangan_reset_password` | `created_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp created otomatis Laravel. |
| 8 | `tantangan_reset_password` | `updated_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp updated otomatis Laravel. |

### tabel `cache` — 3 kolom

- Nama tabel: `cache`
- Kelompok: Tabel teknis Laravel
- Fungsi: Tabel cache Laravel untuk menyimpan nilai cache beserta kedaluwarsanya.
- Kunci utama: `key`
- Unique index: -
- Foreign key: -
- Check constraint: -
- Indeks: index cache_expiration_index (expiration); unique PRIMARY (key)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `cache` | `key` | varchar(255) | 255 | tidak | - | ya | - | - | normal | - | Kunci cache (PK). |
| 2 | `cache` | `value` | mediumtext | 16777215 | tidak | - | - | - | - | normal | - | Nilai cache. |
| 3 | `cache` | `expiration` | bigint | 19 | tidak | - | - | - | - | normal | - | Timestamp kedaluwarsa cache. |

### tabel `cache_locks` — 3 kolom

- Nama tabel: `cache_locks`
- Kelompok: Tabel teknis Laravel
- Fungsi: Tabel lock cache Laravel untuk mencegah hilangnya lock.
- Kunci utama: `key`
- Unique index: -
- Foreign key: -
- Check constraint: -
- Indeks: index cache_locks_expiration_index (expiration); unique PRIMARY (key)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `cache_locks` | `key` | varchar(255) | 255 | tidak | - | ya | - | - | normal | - | Kunci lock (PK). |
| 2 | `cache_locks` | `owner` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Pemilik lock. |
| 3 | `cache_locks` | `expiration` | bigint | 19 | tidak | - | - | - | - | normal | - | Timestamp kedaluwarsa lock. |

### tabel `failed_jobs` — 7 kolom

- Nama tabel: `failed_jobs`
- Kelompok: Tabel teknis Laravel
- Fungsi: Tabel job gagal Laravel untuk rekonsiliasi queue.
- Kunci utama: `id`
- Unique index: failed_jobs_uuid_unique (uuid)
- Foreign key: -
- Check constraint: -
- Indeks: index failed_jobs_connection_queue_failed_at_index (connection, queue, failed_at); unique failed_jobs_uuid_unique (uuid); unique PRIMARY (id)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `failed_jobs` | `id` | bigint unsigned | 20 | tidak | - | ya | - | - | normal | - | Identifier job gagal (PK auto-increment). |
| 2 | `failed_jobs` | `uuid` | varchar(255) | 255 | tidak | - | - | - | failed_jobs_uuid_unique | normal | - | UUID job; unik. |
| 3 | `failed_jobs` | `connection` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Koneksi queue. |
| 4 | `failed_jobs` | `queue` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Nama queue. |
| 5 | `failed_jobs` | `payload` | longtext | 4294967295 | tidak | - | - | - | - | normal | - | Payload job dalam JSON. |
| 6 | `failed_jobs` | `exception` | longtext | 4294967295 | tidak | - | - | - | - | normal | - | Pesan exception penyebab gagal. |
| 7 | `failed_jobs` | `failed_at` | timestamp | - | tidak | `CURRENT_TIMESTAMP` | - | - | - | normal | - | Waktu job gagal. |

### tabel `job_batches` — 10 kolom

- Nama tabel: `job_batches`
- Kelompok: Tabel teknis Laravel
- Fungsi: Tabel batch job Laravel untuk memantau kelompok job.
- Kunci utama: `id`
- Unique index: -
- Foreign key: -
- Check constraint: -
- Indeks: unique PRIMARY (id)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `job_batches` | `id` | varchar(255) | 255 | tidak | - | ya | - | - | normal | - | ID batch (PK string). |
| 2 | `job_batches` | `name` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Nama batch. |
| 3 | `job_batches` | `total_jobs` | int | 10 | tidak | - | - | - | - | normal | - | Jumlah job dalam batch. |
| 4 | `job_batches` | `pending_jobs` | int | 10 | tidak | - | - | - | - | normal | - | Jumlah job pending. |
| 5 | `job_batches` | `failed_jobs` | int | 10 | tidak | - | - | - | - | normal | - | Jumlah job gagal. |
| 6 | `job_batches` | `failed_job_ids` | longtext | 4294967295 | tidak | - | - | - | - | normal | - | ID job gagal dalam batch. |
| 7 | `job_batches` | `options` | mediumtext | 16777215 | ya | - | - | - | - | normal | - | Opsi batch dalam JSON. |
| 8 | `job_batches` | `cancelled_at` | int | 10 | ya | - | - | - | - | normal | - | Waktu batch dibatalkan. |
| 9 | `job_batches` | `created_at` | int | 10 | tidak | - | - | - | - | normal | - | Timestamp created batch. |
| 10 | `job_batches` | `finished_at` | int | 10 | ya | - | - | - | - | normal | - | Waktu batch selesai. |

### tabel `jobs` — 7 kolom

- Nama tabel: `jobs`
- Kelompok: Tabel teknis Laravel
- Fungsi: Tabel queue job Laravel untuk pekerjaan yang dijadwalkan/dijalan.
- Kunci utama: `id`
- Unique index: -
- Foreign key: -
- Check constraint: -
- Indeks: index jobs_queue_index (queue); unique PRIMARY (id)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `jobs` | `id` | bigint unsigned | 20 | tidak | - | ya | - | - | normal | - | Identifier job (PK auto-increment). |
| 2 | `jobs` | `queue` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Nama queue job. |
| 3 | `jobs` | `payload` | longtext | 4294967295 | tidak | - | - | - | - | normal | - | Payload job dalam JSON. |
| 4 | `jobs` | `attempts` | smallint unsigned | 5 | tidak | - | - | - | - | normal | - | Jumlah percobaan job. |
| 5 | `jobs` | `reserved_at` | int unsigned | 10 | ya | - | - | - | - | normal | - | Waktu job di-reserve; kosong jika tidak di-reserve. |
| 6 | `jobs` | `available_at` | int unsigned | 10 | tidak | - | - | - | - | normal | - | Waktu job tersedia untuk dijalankan. |
| 7 | `jobs` | `created_at` | int unsigned | 10 | tidak | - | - | - | - | normal | - | Timestamp created job. |

### tabel `migrations` — 3 kolom

- Nama tabel: `migrations`
- Kelompok: Tabel teknis Laravel
- Fungsi: Tabel pelacakan migration Laravel.
- Kunci utama: `id`
- Unique index: -
- Foreign key: -
- Check constraint: -
- Indeks: unique PRIMARY (id)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `migrations` | `id` | int unsigned | 10 | tidak | - | ya | - | - | normal | - | Identifier migration (PK). |
| 2 | `migrations` | `migration` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Nama file migration. |
| 3 | `migrations` | `batch` | int | 10 | tidak | - | - | - | - | normal | - | Batch angka migration. |

### tabel `password_reset_tokens` — 3 kolom

- Nama tabel: `password_reset_tokens`
- Kelompok: Tabel teknis Laravel
- Fungsi: Tabel token reset password bawaan Laravel; aplikasi ini juga memakai tantangan_reset_password.
- Kunci utama: `email`
- Unique index: -
- Foreign key: -
- Check constraint: -
- Indeks: unique PRIMARY (email)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `password_reset_tokens` | `email` | varchar(255) | 255 | tidak | - | ya | - | - | normal | - | Email pengguna (PK). |
| 2 | `password_reset_tokens` | `token` | varchar(255) | 255 | tidak | - | - | - | - | normal | - | Token reset password. |
| 3 | `password_reset_tokens` | `created_at` | timestamp | - | ya | - | - | - | - | normal | - | Timestamp pembuatan token. |

### tabel `sessions` — 6 kolom

- Nama tabel: `sessions`
- Kelompok: Tabel teknis Laravel
- Fungsi: Tabel sesi auth Laravel.
- Kunci utama: `id`
- Unique index: -
- Foreign key: -
- Check constraint: -
- Indeks: unique PRIMARY (id); index sessions_last_activity_index (last_activity); index sessions_user_id_index (user_id)
- Kolom turunan/generated (rumus): -
- Kolom teknis disembunyikan dari diagram: -
- Kolom deprecated/duplikat: -

| # | Tabel | Nama kolom | Tipe data | Panjang/Presisi | Null | Default | PK | FK | Unique index | Status / penanda teknis | Rumus generated / catatan | Keterangan |
|---:|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `sessions` | `id` | varchar(255) | 255 | tidak | - | ya | - | - | normal | - | ID sesi (PK). |
| 2 | `sessions` | `user_id` | bigint unsigned | 20 | ya | - | - | - | - | normal | - | FK nullable ke pengguna id (logis, tidak ada FK constraint di skema); ID pengguna. |
| 3 | `sessions` | `ip_address` | varchar(45) | 45 | ya | - | - | - | - | normal | - | Alamat IP sesi. |
| 4 | `sessions` | `user_agent` | text | 65535 | ya | - | - | - | - | normal | - | User agent browser/aplikasi. |
| 5 | `sessions` | `payload` | longtext | 4294967295 | tidak | - | - | - | - | normal | - | Payload sesi. |
| 6 | `sessions` | `last_activity` | int | 10 | tidak | - | - | - | - | normal | - | Timestamp aktivitas terakhir sesi. |

