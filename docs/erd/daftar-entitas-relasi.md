# Daftar Entitas dan Relasi — SIMPEC-H

- Dibuat: 2026-12-23 03:41:46 UTC
- Sumber: `information_schema` database `simpec_h` (MySQL 8.4.3), hanya membaca skema.
- Migration terakhir: `2026_12_21_180000_tambah_bagian_kas_desa_dan_snapshot_transaksi` (id 29, batch 7)
- Waktu file migration terakhir: 2026-12-21 07:11:04 UTC
- Jumlah tabel: 19 (domain 11, teknis 8)
- Jumlah kolom: 223 (domain 181, teknis 42)
- Jumlah FK: 30; relasi logis: 6 (tidak dihitung sebagai FK).

ERD lama tidak dijadikan sumber skema. Nama entitas ERD lama hanya dipakai di bagian 4 untuk memetakan perbedaan. Diagram utama berada dalam satu halaman Draw.io (`erd.drawio`) dengan notasi Chen; setiap entitas tampil satu kali dan FK digambar sebagai belah ketupat relasi yang dikelompokkan per pasangan tabel/makna, kecuali FK audit yang ditandai `relasi audit`.

## 1. Daftar Entitas

| No | Entitas (tabel) | Kelompok | Fungsi singkat |
|---:|---|---|---|
| 1 | `pengguna` | AKUN & LAHAN | Akun pengguna dengan peran admin, pengawas, operator, pembantu_operator, atau petani; data login dan kontak pendukung. |
| 2 | `lahan` | AKUN & LAHAN | Data lahan milik/diajukan petani, termasuk luas, koordinat, dan status arsip. |
| 3 | `alat_combine_harvester` | PERMINTAAN & PENUGASAN | Master alat combine harvester, termasuk kode unit, identitas mesin, status, dan koordinat pangkalan. |
| 4 | `pengajuan_penyewaan` | PERMINTAAN & PENUGASAN | Permintaan penyewaan panen dari petani, berstatus pending/approved/scheduled/completed, beserta penugasan pengawas, operator, pembantu, dan alat. |
| 5 | `transaksi_penyewaan` | TRANSAKSI & PEMBAYARAN | Transaksi penyewaan/panen yang membuat snapshot tarif, bagian hasil, status verifikasi, dan data pembayaran Midtrans. |
| 6 | `pembayaran` | TRANSAKSI & PEMBAYARAN | Record pembayaran per transaksi, termasuk metode, status, biaya Midtrans, snap, payload webhook, dan kunci aktif. |
| 7 | `distribusi_dana` | DISTRIBUSI DANA | Satu baris distribusi bagi hasil per transaksi, berisi porsi Pengawas, Operator, Pembantu, dan Kas Desa serta status penerimaan. |
| 8 | `tarif_desa` | DISTRIBUSI DANA | Tarif per desa dan tanggal berlaku, termasuk harga per karung dan porsi bagi hasil; bagian kas desa adalah kolom turunan. |
| 9 | `tutup_hari_kerja` | BIAYA OPERASIONAL & ALAT | Rekap tutup hari kerja alat: pemakaian BBM, biaya, koordinat, dan jumlah karung; satu catatan per alat dan tanggal. |
| 10 | `log_aktivitas` | KEAMANAN & AUDIT | Audit aktivitas CRUD dan aksi sistem dengan subjek polimorfik, perubahan JSON, dan IP. |
| 11 | `tantangan_reset_password` | KEAMANAN & AUDIT | Tantangan/antrian reset password dan OTP per pengguna, dengan hash token/OTP dan batas percobaan. |

Tabel teknis Laravel (8 tabel) tidak masuk diagram domain dan didaftarkan di bagian 5.

## 2. Daftar dan Penjelasan Relasi

### 2.1 Relasi berbasis foreign key (fisik)

Seluruh FK database tercantum di bawah ini. FK yang digambar dirangkum menjadi satu belah ketupat relasi per kelompok pasangan tabel dan makna; FK audit tidak digambar di halaman utama dan ditandai **relasi audit**.

| No | Relasi | Entitas | Kardinalitas | Penjelasan |
|---:|---|---|---|---|
| 1 | Mengonfirmasi Kas Desa | `distribusi_dana.kas_desa_dikonfirmasi_oleh` -> `pengguna.id` | N : 1 (sisi sumber opsional) | Kolom FK `distribusi_dana.kas_desa_dikonfirmasi_oleh` pada `distribusi_dana` (opsional (kolom nullable)) merujuk `pengguna.id`. Status: relasi audit — tidak digambar di halaman utama; Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Mengonfirmasi Kas Desa**. Constraint `distribusi_dana_kas_desa_dikonfirmasi_oleh_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 2 | Menerima Bagi Hasil | `distribusi_dana.operator_id` -> `pengguna.id` | N : 1 (sisi sumber opsional) | Kolom FK `distribusi_dana.operator_id` pada `distribusi_dana` (opsional (kolom nullable)) merujuk `pengguna.id`. Digambar bersama 3 FK dalam satu belah ketupat relasi `Menerima Bagi Hasil`; Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Menerima Bagi Hasil**. Constraint `distribusi_dana_operator_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 3 | Menerima Bagi Hasil | `distribusi_dana.pembantu_id` -> `pengguna.id` | N : 1 (sisi sumber opsional) | Kolom FK `distribusi_dana.pembantu_id` pada `distribusi_dana` (opsional (kolom nullable)) merujuk `pengguna.id`. Digambar bersama 3 FK dalam satu belah ketupat relasi `Menerima Bagi Hasil`; Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Menerima Bagi Hasil**. Constraint `distribusi_dana_pembantu_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 4 | Menerima Bagi Hasil | `distribusi_dana.pengawas_id` -> `pengguna.id` | N : 1 (sisi sumber opsional) | Kolom FK `distribusi_dana.pengawas_id` pada `distribusi_dana` (opsional (kolom nullable)) merujuk `pengguna.id`. Digambar bersama 3 FK dalam satu belah ketupat relasi `Menerima Bagi Hasil`; Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Menerima Bagi Hasil**. Constraint `distribusi_dana_pengawas_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 5 | Dibagi | `distribusi_dana.transaksi_penyewaan_id` -> `transaksi_penyewaan.id` | 1 : 1 | Kolom FK `distribusi_dana.transaksi_penyewaan_id` pada `distribusi_dana` (wajib (kolom NOT NULL)) merujuk `transaksi_penyewaan.id`. Kardinalitas 1 (sumber) : 1 (tujuan). Nama relasi pada diagram: **Dibagi**. Constraint `distribusi_dana_transaksi_penyewaan_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: ya. |
| 6 | Memiliki | `lahan.petani_id` -> `pengguna.id` | N : 1 | Kolom FK `lahan.petani_id` pada `lahan` (wajib (kolom NOT NULL)) merujuk `pengguna.id`. Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Memiliki**. Constraint `lahan_petani_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 7 | Mencatat Log | `log_aktivitas.pengguna_id` -> `pengguna.id` | N : 1 (sisi sumber opsional) | Kolom FK `log_aktivitas.pengguna_id` pada `log_aktivitas` (opsional (kolom nullable)) merujuk `pengguna.id`. Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Mencatat Log**. Constraint `activity_logs_user_id_foreign`; ON DELETE SET NULL; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 8 | Mengonfirmasi Pembayaran | `pembayaran.dikonfirmasi_oleh` -> `pengguna.id` | N : 1 (sisi sumber opsional) | Kolom FK `pembayaran.dikonfirmasi_oleh` pada `pembayaran` (opsional (kolom nullable)) merujuk `pengguna.id`. Status: relasi audit — tidak digambar di halaman utama; Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Mengonfirmasi Pembayaran**. Constraint `pembayaran_dikonfirmasi_oleh_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 9 | Dibayar | `pembayaran.transaksi_penyewaan_id` -> `transaksi_penyewaan.id` | N : 1 | Kolom FK `pembayaran.transaksi_penyewaan_id` pada `pembayaran` (wajib (kolom NOT NULL)) merujuk `transaksi_penyewaan.id`. Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Dibayar**. Constraint `pembayaran_transaksi_penyewaan_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 10 | Mengajukan | `pengajuan_penyewaan.petani_id` -> `pengguna.id` | N : 1 | Kolom FK `pengajuan_penyewaan.petani_id` pada `pengajuan_penyewaan` (wajib (kolom NOT NULL)) merujuk `pengguna.id`. Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Mengajukan**. Constraint `harvest_requests_farmer_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 11 | Bertugas Pada | `pengajuan_penyewaan.pembantu_id` -> `pengguna.id` | N : 1 (sisi sumber opsional) | Kolom FK `pengajuan_penyewaan.pembantu_id` pada `pengajuan_penyewaan` (opsional (kolom nullable)) merujuk `pengguna.id`. Digambar bersama 3 FK dalam satu belah ketupat relasi `Bertugas Pada`; Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Bertugas Pada**. Constraint `harvest_requests_helper_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 12 | Digunakan Pada | `pengajuan_penyewaan.alat_id` -> `alat_combine_harvester.id` | N : 1 (sisi sumber opsional) | Kolom FK `pengajuan_penyewaan.alat_id` pada `pengajuan_penyewaan` (opsional (kolom nullable)) merujuk `alat_combine_harvester.id`. Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Digunakan Pada**. Constraint `harvest_requests_machine_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 13 | Bertugas Pada | `pengajuan_penyewaan.operator_id` -> `pengguna.id` | N : 1 (sisi sumber opsional) | Kolom FK `pengajuan_penyewaan.operator_id` pada `pengajuan_penyewaan` (opsional (kolom nullable)) merujuk `pengguna.id`. Digambar bersama 3 FK dalam satu belah ketupat relasi `Bertugas Pada`; Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Bertugas Pada**. Constraint `harvest_requests_operator_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 14 | Bertugas Pada | `pengajuan_penyewaan.pengawas_id` -> `pengguna.id` | N : 1 (sisi sumber opsional) | Kolom FK `pengajuan_penyewaan.pengawas_id` pada `pengajuan_penyewaan` (opsional (kolom nullable)) merujuk `pengguna.id`. Digambar bersama 3 FK dalam satu belah ketupat relasi `Bertugas Pada`; Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Bertugas Pada**. Constraint `harvest_requests_supervisor_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 15 | Menjadi Target | `pengajuan_penyewaan.lahan_id` -> `lahan.id` | N : 1 (sisi sumber opsional) | Kolom FK `pengajuan_penyewaan.lahan_id` pada `pengajuan_penyewaan` (opsional (kolom nullable)) merujuk `lahan.id`. Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Menjadi Target**. Constraint `pengajuan_penyewaan_lahan_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 16 | Memiliki Tantangan | `tantangan_reset_password.pengguna_id` -> `pengguna.id` | 1 : 1 | Kolom FK `tantangan_reset_password.pengguna_id` pada `tantangan_reset_password` (wajib (kolom NOT NULL)) merujuk `pengguna.id`. Kardinalitas 1 (sumber) : 1 (tujuan). Nama relasi pada diagram: **Memiliki Tantangan**. Constraint `password_reset_challenges_user_id_foreign`; ON DELETE CASCADE; ON UPDATE NO ACTION; FK komposit: tidak; unique single: ya. |
| 17 | Membuat Tarif | `tarif_desa.dibuat_oleh` -> `pengguna.id` | N : 1 (sisi sumber opsional) | Kolom FK `tarif_desa.dibuat_oleh` pada `tarif_desa` (opsional (kolom nullable)) merujuk `pengguna.id`. Status: relasi audit — tidak digambar di halaman utama; Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Membuat Tarif**. Constraint `village_tariffs_created_by_foreign`; ON DELETE SET NULL; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 18 | Dibuat Oleh | `transaksi_penyewaan.dibuat_oleh` -> `pengguna.id` | N : 1 | Kolom FK `transaksi_penyewaan.dibuat_oleh` pada `transaksi_penyewaan` (wajib (kolom NOT NULL)) merujuk `pengguna.id`. Status: relasi audit — tidak digambar di halaman utama; Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Dibuat Oleh**. Constraint `rentals_created_by_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 19 | Memiliki Tagihan | `transaksi_penyewaan.petani_id` -> `pengguna.id` | N : 1 | Kolom FK `transaksi_penyewaan.petani_id` pada `transaksi_penyewaan` (wajib (kolom NOT NULL)) merujuk `pengguna.id`. Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Memiliki Tagihan**. Constraint `rentals_farmer_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 20 | Menghasilkan | `transaksi_penyewaan.pengajuan_penyewaan_id` -> `pengajuan_penyewaan.id` | 1 : 1 (sisi sumber opsional) | Kolom FK `transaksi_penyewaan.pengajuan_penyewaan_id` pada `transaksi_penyewaan` (opsional (kolom nullable)) merujuk `pengajuan_penyewaan.id`. Kardinalitas 1 (sumber) : 1 (tujuan). Nama relasi pada diagram: **Menghasilkan**. Constraint `rentals_harvest_request_id_foreign`; ON DELETE SET NULL; ON UPDATE NO ACTION; FK komposit: tidak; unique single: ya. |
| 21 | Menangani | `transaksi_penyewaan.pembantu_id` -> `pengguna.id` | N : 1 | Kolom FK `transaksi_penyewaan.pembantu_id` pada `transaksi_penyewaan` (wajib (kolom NOT NULL)) merujuk `pengguna.id`. Digambar bersama 3 FK dalam satu belah ketupat relasi `Menangani`; Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Menangani**. Constraint `rentals_helper_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 22 | Digunakan Pada | `transaksi_penyewaan.alat_id` -> `alat_combine_harvester.id` | N : 1 | Kolom FK `transaksi_penyewaan.alat_id` pada `transaksi_penyewaan` (wajib (kolom NOT NULL)) merujuk `alat_combine_harvester.id`. Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Digunakan Pada**. Constraint `rentals_machine_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 23 | Menangani | `transaksi_penyewaan.operator_id` -> `pengguna.id` | N : 1 | Kolom FK `transaksi_penyewaan.operator_id` pada `transaksi_penyewaan` (wajib (kolom NOT NULL)) merujuk `pengguna.id`. Digambar bersama 3 FK dalam satu belah ketupat relasi `Menangani`; Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Menangani**. Constraint `rentals_operator_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 24 | Dibayar Oleh | `transaksi_penyewaan.dibayar_oleh` -> `pengguna.id` | N : 1 (sisi sumber opsional) | Kolom FK `transaksi_penyewaan.dibayar_oleh` pada `transaksi_penyewaan` (opsional (kolom nullable)) merujuk `pengguna.id`. Status: relasi audit — tidak digambar di halaman utama; Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Dibayar Oleh**. Constraint `rentals_paid_by_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 25 | Menangani | `transaksi_penyewaan.pengawas_id` -> `pengguna.id` | N : 1 | Kolom FK `transaksi_penyewaan.pengawas_id` pada `transaksi_penyewaan` (wajib (kolom NOT NULL)) merujuk `pengguna.id`. Digambar bersama 3 FK dalam satu belah ketupat relasi `Menangani`; Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Menangani**. Constraint `rentals_supervisor_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 26 | Menggunakan Tarif | `transaksi_penyewaan.tarif_desa_id` -> `tarif_desa.id` | N : 1 | Kolom FK `transaksi_penyewaan.tarif_desa_id` pada `transaksi_penyewaan` (wajib (kolom NOT NULL)) merujuk `tarif_desa.id`. Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Menggunakan Tarif**. Constraint `rentals_village_tariff_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 27 | Diverifikasi Oleh | `transaksi_penyewaan.diverifikasi_oleh` -> `pengguna.id` | N : 1 (sisi sumber opsional) | Kolom FK `transaksi_penyewaan.diverifikasi_oleh` pada `transaksi_penyewaan` (opsional (kolom nullable)) merujuk `pengguna.id`. Status: relasi audit — tidak digambar di halaman utama; Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Diverifikasi Oleh**. Constraint `transaksi_penyewaan_diverifikasi_oleh_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 28 | Berlokasi Di | `transaksi_penyewaan.lahan_id` -> `lahan.id` | N : 1 (sisi sumber opsional) | Kolom FK `transaksi_penyewaan.lahan_id` pada `transaksi_penyewaan` (opsional (kolom nullable)) merujuk `lahan.id`. Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Berlokasi Di**. Constraint `transaksi_penyewaan_lahan_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 29 | Mencatat BBM | `tutup_hari_kerja.alat_id` -> `alat_combine_harvester.id` | N : 1 | Kolom FK `tutup_hari_kerja.alat_id` pada `tutup_hari_kerja` (wajib (kolom NOT NULL)) merujuk `alat_combine_harvester.id`. Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Mencatat BBM**. Constraint `tutup_hari_kerja_alat_id_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |
| 30 | Mencatat BBM | `tutup_hari_kerja.dicatat_oleh` -> `pengguna.id` | N : 1 | Kolom FK `tutup_hari_kerja.dicatat_oleh` pada `tutup_hari_kerja` (wajib (kolom NOT NULL)) merujuk `pengguna.id`. Kardinalitas N (sumber) : 1 (tujuan). Nama relasi pada diagram: **Mencatat BBM**. Constraint `tutup_hari_kerja_dicatat_oleh_foreign`; ON DELETE RESTRICT; ON UPDATE NO ACTION; FK komposit: tidak; unique single: tidak. |

### 2.2 Relasi logis (tanpa FK fisik)

| No | Relasi | Entitas | Kardinalitas | Penjelasan |
|---:|---|---|---|---|
| 1 | logis: subjek polimorfik | `log_aktivitas.tipe_subjek + log_aktivitas.id_subjek` -> `pengguna` | logis (polimorfik) | Log dapat merujuk pengguna; tanpa FK. Kolom `log_aktivitas.tipe_subjek` + `log_aktivitas.id_subjek` bersifat polimorfik; diagram menampilkan satu belah ketupat relasi logis dan satu kotak catatan dengan garis putus-putus berlabel `logis`; relasi ini bukan FK database. |
| 2 | logis: subjek polimorfik | `log_aktivitas.tipe_subjek + log_aktivitas.id_subjek` -> `alat_combine_harvester` | logis (polimorfik) | Log dapat merujuk alat; tanpa FK. Kolom `log_aktivitas.tipe_subjek` + `log_aktivitas.id_subjek` bersifat polimorfik; diagram menampilkan satu belah ketupat relasi logis dan satu kotak catatan dengan garis putus-putus berlabel `logis`; relasi ini bukan FK database. |
| 3 | logis: subjek polimorfik | `log_aktivitas.tipe_subjek + log_aktivitas.id_subjek` -> `tarif_desa` | logis (polimorfik) | Log dapat merujuk tarif; tanpa FK. Kolom `log_aktivitas.tipe_subjek` + `log_aktivitas.id_subjek` bersifat polimorfik; diagram menampilkan satu belah ketupat relasi logis dan satu kotak catatan dengan garis putus-putus berlabel `logis`; relasi ini bukan FK database. |
| 4 | logis: subjek polimorfik | `log_aktivitas.tipe_subjek + log_aktivitas.id_subjek` -> `pengajuan_penyewaan` | logis (polimorfik) | Log dapat merujuk pengajuan; tanpa FK. Kolom `log_aktivitas.tipe_subjek` + `log_aktivitas.id_subjek` bersifat polimorfik; diagram menampilkan satu belah ketupat relasi logis dan satu kotak catatan dengan garis putus-putus berlabel `logis`; relasi ini bukan FK database. |
| 5 | logis: subjek polimorfik | `log_aktivitas.tipe_subjek + log_aktivitas.id_subjek` -> `transaksi_penyewaan` | logis (polimorfik) | Log dapat merujuk transaksi; tanpa FK. Kolom `log_aktivitas.tipe_subjek` + `log_aktivitas.id_subjek` bersifat polimorfik; diagram menampilkan satu belah ketupat relasi logis dan satu kotak catatan dengan garis putus-putus berlabel `logis`; relasi ini bukan FK database. |
| 6 | logis: subjek polimorfik | `log_aktivitas.tipe_subjek + log_aktivitas.id_subjek` -> `tutup_hari_kerja` | logis (polimorfik) | Log dapat merujuk tutup hari kerja; tanpa FK. Kolom `log_aktivitas.tipe_subjek` + `log_aktivitas.id_subjek` bersifat polimorfik; diagram menampilkan satu belah ketupat relasi logis dan satu kotak catatan dengan garis putus-putus berlabel `logis`; relasi ini bukan FK database. |

## 3. Catatan Desain

### 3.1 Fakta dari skema

- Jumlah tabel: 19 (domain 11, teknis 8)
- Jumlah kolom: 223 (domain 181, teknis 42)
- Jumlah FK: 30; relasi logis: 6
- Belah ketupat relasi di diagram: 18 kelompok (mewakili 24 FK); FK audit tidak digambar: 6 (`distribusi_dana.kas_desa_dikonfirmasi_oleh`, `pembayaran.dikonfirmasi_oleh`, `tarif_desa.dibuat_oleh`, `transaksi_penyewaan.dibuat_oleh`, `transaksi_penyewaan.dibayar_oleh`, `transaksi_penyewaan.diverifikasi_oleh`).
- Jumlah constraint CHECK: 1

#### Kolom turunan/generated

| Tabel | Kolom | Extra | Rumus | Digambar di diagram? |
|---|---|---|---|---|
| `pembayaran` | `aktif_key` | VIRTUAL GENERATED | CASE WHEN status IN ('pending','paid') THEN transaksi_penyewaan_id END | tidak (teknis) |
| `pengajuan_penyewaan` | `lahan_aktif_key` | VIRTUAL GENERATED | CASE WHEN status IN ('pending','approved','scheduled') THEN lahan_id END | tidak (teknis) |
| `tarif_desa` | `bagian_kas_desa` | STORED GENERATED | harga_per_karung - bagian_pengawas - bagian_operator - bagian_pembantu | ya (elips putus-putus) |

#### Unique index (termasuk gabungan)

| Tabel | Nama indeks | Kolom | Jenis |
|---|---|---|---|
| `alat_combine_harvester` | `machines_asset_code_unique` | `kode_unit` | tunggal |
| `distribusi_dana` | `distribusi_dana_transaksi_penyewaan_id_unique` | `transaksi_penyewaan_id` | tunggal |
| `failed_jobs` | `failed_jobs_uuid_unique` | `uuid` | tunggal |
| `pembayaran` | `pembayaran_aktif_unique` | `aktif_key` | tunggal |
| `pembayaran` | `pembayaran_midtrans_order_id_unique` | `midtrans_order_id` | tunggal |
| `pengajuan_penyewaan` | `pengajuan_penyewaan_lahan_aktif_unique` | `lahan_aktif_key` | tunggal |
| `pengguna` | `users_email_unique` | `email` | tunggal |
| `pengguna` | `users_nik_unique` | `nik` | tunggal |
| `pengguna` | `users_no_hp_unique` | `no_hp` | tunggal |
| `tantangan_reset_password` | `password_reset_challenges_token_hash_unique` | `hash_token` | tunggal |
| `tantangan_reset_password` | `password_reset_challenges_user_id_unique` | `pengguna_id` | tunggal |
| `tarif_desa` | `village_tariffs_village_effective_from_unique` | `desa`, `berlaku_mulai` | gabungan |
| `transaksi_penyewaan` | `rentals_harvest_request_id_unique` | `pengajuan_penyewaan_id` | tunggal |
| `transaksi_penyewaan` | `rentals_midtrans_order_id_unique` | `midtrans_order_id` | tunggal |
| `tutup_hari_kerja` | `tutup_hari_kerja_alat_id_tanggal_unique` | `alat_id`, `tanggal` | gabungan |

#### Constraint CHECK

| Tabel | Nama | Klausa |
|---|---|---|
| `tarif_desa` | `tarif_desa_bagian_tidak_melebihi_harga` | (((`bagian_pengawas` + `bagian_operator`) + `bagian_pembantu`) <= `harga_per_karung`) |

#### Aturan ON DELETE/UPDATE pada FK

| Aturan | Jumlah | Keterangan |
|---|---:|---|
| RESTRICT / NO ACTION | 26 | 26 FK |
| SET NULL / NO ACTION | 3 | 3 FK: log_aktivitas.pengguna_id, tarif_desa.dibuat_oleh, transaksi_penyewaan.pengajuan_penyewaan_id |
| CASCADE / NO ACTION | 1 | 1 FK: tantangan_reset_password.pengguna_id |

#### Kolom deprecated/duplikat

| Tabel | Kolom | Catatan |
|---|---|---|
| `transaksi_penyewaan` | `status_pembayaran` | Duplikat dengan pembayaran.status; sumber pembayaran non-tunai adalah tabel pembayaran dan webhook. Kolom tidak dihapus. |
| `transaksi_penyewaan` | `midtrans_order_id` | Duplikat dengan pembayaran.midtrans_order_id; unique. Kolom tidak dihapus. |
| `transaksi_penyewaan` | `midtrans_transaction_id` | Duplikat dengan pembayaran.midtrans_transaction_id. Kolom tidak dihapus. |
| `transaksi_penyewaan` | `midtrans_payment_type` | Duplikat dengan pembayaran.midtrans_payment_type. Kolom tidak dihapus. |
| `transaksi_penyewaan` | `midtrans_status` | Duplikat dengan pembayaran.midtrans_status. Kolom tidak dihapus. |
| `transaksi_penyewaan` | `snap_token` | Duplikat dengan pembayaran.snap_token. Kolom tidak dihapus. |
| `transaksi_penyewaan` | `snap_redirect_url` | Duplikat dengan pembayaran.snap_redirect_url. Kolom tidak dihapus. |
| `transaksi_penyewaan` | `kedaluwarsa_pembayaran_pada` | Duplikat dengan pembayaran.kedaluwarsa_pada. Kolom tidak dihapus. |

#### Kolom teknis yang disembunyikan dari diagram

- `pembayaran.aktif_key`, `pengajuan_penyewaan.lahan_aktif_key`

### 3.2 Catatan tangan

- Nilai snapshot: transaksi_penyewaan menyimpan harga_per_karung, total_biaya, dan bagian_pengawas/operator/pembantu/kas_desa pada saat transaksi; tarif_desa menyimpan tarif master. ERD tidak menghitung ulang dari tarif saat menampilkan.
- Unique index penjaga aturan bisnis: pengajuan_penyewaan_lahan_aktif_unique (lahan_aktif_key) mencegah lebih dari satu pengajuan aktif per lahan; pembayaran_aktif_unique (aktif_key) mencegah lebih dari satu pembayaran aktif per transaksi; rentals_harvest_request_id_unique memastikan satu transaksi per pengajuan; distribusi_dana_transaksi_penyewaan_id_unique memastikan satu distribusi per transaksi; village_tariffs_village_effective_from_unique memastikan satu tarif per desa/tanggal berlaku; tutup_hari_kerja_alat_id_tanggal_unique memastikan satu rekap per alat/tanggal.
- Constraint CHECK tarif_desa_bagian_tidak_melebihi_harga: bagian_pengawas + bagian_operator + bagian_pembantu <= harga_per_karung. Bagian kas desa adalah sisa dan berupa kolom generated STORED.
- ON DELETE: sebagian besar FK domain RESTRICT; log_aktivitas.pengguna_id dan tarif_desa.dibuat_oleh SET NULL; transaksi_penyewaan.pengajuan_penyewaan_id SET NULL; tantangan_reset_password.pengguna_id CASCADE. Ini mencegah penghapusan referensi domain tanpa pertimbangan.
- Kolom turunan: pengajuan_penyewaan.lahan_aktif_key (VIRTUAL) dan pembayaran.aktif_key (VIRTUAL) adalah kolom teknis yang disembunyikan dari diagram dan dicatat di kamus dengan rumus. tarif_desa.bagian_kas_desa (STORED) adalah atribut turunan bisnis yang digambar sebagai elips putus-putus dan juga dicatat di kamus.
- Deprecated/duplikat: transaksi_penyewaan.status_pembayaran dan kolom midtrans_*/snap_token/kedaluwarsa_pembayaran_pada masih ada di database, sedangkan pembayaran adalah tabel pembayaran baru. Kamus menandai kolom tersebut; perintah tidak menghapusnya.
- Unique index gabungan bukan relasi: tutup_hari_kerja (alat_id, tanggal), tarif_desa (desa, berlaku_mulai), dan log_aktivitas (tipe_subjek, id_subjek) untuk pencarian. Indeks non-unik lain dicatat di kamus, bukan digambarkan sebagai relasi.
- Kolom generated VIRTUAL tidak disimpan di disk; STORED disimpan. Keduanya dihitung oleh database.
- Tabel teknis Laravel tidak masuk diagram; fungsi satu kalimatnya ada di lampiran daftar-entitas-relasi.md.
- Tabel notifikasi_whatsapp dan biaya_perbaikan_alat belum ada di database saat ini; nama pada dokumen kebijakan bukan tabel.
- Indeks unique pada kolom generated dengan nilai NULL: MySQL mengizinkan banyak NULL, sehingga baris non-aktif dapat lebih dari satu per kunci; ini fakta skema, bukan keputusan bisnis yang terbukti.
- Diagram Chen disusun satu halaman A3 landscape dengan 11 entitas unik tanpa salinan visual. Setiap FK digambar tepat satu kali: FK yang digambar dirangkum menjadi 18 belah ketupat relasi per kelompok pasangan tabel/makna, sedangkan 6 FK audit (dibuat_oleh, dibayar_oleh, diverifikasi_oleh, dikonfirmasi_oleh, kas_desa_dikonfirmasi_oleh) tidak digambar dan ditandai relasi audit pada daftar.
- Relasi logis log_aktivitas.tipe_subjek + id_subjek merupakan relasi polimorfik yang terbukti dari ActivityLogObserver (User, Machine, VillageTariff, Rental, HarvestRequest, TutupHariKerja). Diagram menampilkan satu belah ketupat relasi logis dan satu kotak catatan dengan garis putus-putus berlabel logis; relasi ini bukan FK database.

## 4. Perbedaan dengan ERD Lama

ERD lama tidak dijadikan sumber skema. Tabel berikut memetakan nama lama ke nama sekarang; status didukung migration dan skema berjalan.

| Nama lama | Nama sekarang | Status |
|---|---|---|
| USERS | pengguna | rename |
| PASSWORD_RESET_CHALLENGES | tantangan_reset_password | rename |
| ACTIVITY_LOGS | log_aktivitas | rename |
| HARVEST_REQUESTS | pengajuan_penyewaan | rename |
| RENTALS | transaksi_penyewaan | rename |
| VILLAGE_TARIFFS | tarif_desa | rename |
| MACHINES | alat_combine_harvester | rename |
| MACHINE_EXPENSES | tutup_hari_kerja | diganti |
| permintaan_sewa / permintaan_panen | pengajuan_penyewaan | rename |
| transaksi_panen / penyewaan | transaksi_penyewaan | rename |
| penugasan_operator | kolom operator_id dan pembantu_id di pengajuan_penyewaan | menyatu |
| pengeluaran_alat / biaya_mobilisasi_harian | tutup_hari_kerja | diganti |
| (tidak ada) | lahan | tabel baru |
| (tidak ada) | pembayaran | tabel baru |
| (tidak ada) | distribusi_dana | tabel baru |
| (tidak ada) | tutup_hari_kerja | tabel baru/ganti |

### Entitas ERD lama dan keberadaan di database

| ERD lama | Peta ke | Ada di database? |
|---|---|---|
| USERS | pengguna | ya |
| PASSWORD_RESET_CHALLENGES | tantangan_reset_password | ya |
| ACTIVITY_LOGS | log_aktivitas | ya |
| HARVEST_REQUESTS | pengajuan_penyewaan | ya |
| RENTALS | transaksi_penyewaan | ya |
| VILLAGE_TARIFFS | tarif_desa | ya |
| MACHINES | alat_combine_harvester | ya |
| MACHINE_EXPENSES | tutup_hari_kerja | ya |
| penugasan_operator | kolom operator_id dan pembantu_id di pengajuan_penyewaan/transaksi_penyewaan | tidak |
| pengeluaran_alat / biaya_mobilisasi_harian | tutup_hari_kerja | tidak |
| permintaan_sewa / permintaan_panen | pengajuan_penyewaan | tidak |
| transaksi_panen / penyewaan | transaksi_penyewaan | tidak |

Tabel ERD lama yang tidak ditemukan di database: penugasan_operator, pengeluaran_alat / biaya_mobilisasi_harian, permintaan_sewa / permintaan_panen, transaksi_panen / penyewaan.

Tabel baru yang tidak ada di ERD lama: `lahan`, `pembayaran`, `distribusi_dana`, `tutup_hari_kerja` (menggantikan `pengeluaran_alat` / `biaya_mobilisasi_harian`); `penugasan_operator` menyatu menjadi kolom `operator_id`/`pembantu_id` di `pengajuan_penyewaan` dan `transaksi_penyewaan`.

Catatan: `biaya_perbaikan_alat` dan tabel `notifikasi` yang disebut panduan tidak ditemukan di database aktif; keduanya tidak digambar.

## 5. Lampiran Tabel Teknis Laravel

Tabel teknis berikut tidak masuk diagram domain. Kolom lengkap ada di `kamus-data.md`.

| No | Tabel | Fungsi | Jumlah kolom |
|---:|---|---|---:|
| 1 | `cache` | Tabel cache Laravel untuk nilai dan kedaluwarsa cache. | 3 |
| 2 | `cache_locks` | Tabel lock cache Laravel untuk mencegah hilangnya lock. | 3 |
| 3 | `failed_jobs` | Tabel job gagal Laravel untuk rekonsiliasi queue. | 7 |
| 4 | `job_batches` | Tabel batch job Laravel untuk memantau kelompok job. | 10 |
| 5 | `jobs` | Tabel queue job Laravel untuk pekerjaan yang dijadwalkan. | 7 |
| 6 | `migrations` | Tabel pelacakan migration Laravel. | 3 |
| 7 | `password_reset_tokens` | Tabel token reset password bawaan Laravel; aplikasi juga memakai tantangan_reset_password. | 3 |
| 8 | `sessions` | Tabel sesi auth Laravel. | 6 |


## 6. Verifikasi

| Pemeriksaan | Hasil | Detail |
|---|---|---|
| Jumlah tabel dan kolom | lolos | 19 tabel (domain 11, teknis 8), 223 kolom (domain 181, teknis 42) |
| Keterangan lengkap dan valid | lolos | semua tabel/kolom/FK/relasi logis memiliki keterangan |
| XML Draw.io valid, satu halaman A3 landscape | lolos | 1 diagram, 1 mxGraphModel, kertas 1654x1169 |
| Referensi vertex/edge/label XML utuh | lolos | 98 vertex, 103 edge, 37 edgeLabel XML |
| Setiap FK terdaftar sekali: relasi diagram atau audit | lolos | 30 FK = 24 FK pada 18 belah ketupat + 6 FK audit; relasi pengguna 9 |
| Satu belah ketupat per kelompok relasi | lolos | 18 belah ketupat sesuai 18 kelompok relasi |
| Kardinalitas 1/N memakai edgeLabel pada garis relasi | lolos | 36 garis relasi, 36 label kardinalitas, 0 label mengambang |
| Atribut PK + maks 5, elips >= 12 px, PK bergaris bawah | lolos | 65 atribut pada 11 entitas |
| FK tidak digambar sebagai atribut | lolos | tidak ada kolom FK yang tampil sebagai atribut |
| Kolom teknis disembunyikan, turunan bisnis putus-putus | lolos | teknis: pembayaran.aktif_key, pengajuan_penyewaan.lahan_aktif_key; turunan bisnis: tarif_desa.bagian_kas_desa |
| Relasi logis polimorfik digambar terpisah | lolos | 1 diamond logis, 2 garis putus-putus, 1 kotak catatan, 1 edgeLabel logis |
| Setiap entitas tampil satu kali dalam satu diagram | lolos | 11 entitas unik dari 11 tabel domain; 0 panel terpisah |
| Semua objek berada di dalam halaman | lolos | 1654x1169 |
| Tidak ada tumpang tindih bentuk | lolos | tidak ada overlap pada bentuk entitas/atribut/relasi/catatan |
| Tidak ada garis menembus kotak entitas lain | lolos | 0 garis menembus kotak entitas lain |
| Jumlah garis berpotongan | lolos | 13 persilangan antargaris dari 103 segmen garis |
| Daftar relasi memuat semua FK dan menandai audit | lolos | 30 FK diperiksa; 0 hilang; 9 penanda relasi audit |
| Posisi entitas tetap tersimpan di layout.json | lolos | 11 posisi entitas tersimpan; perlu ditata: tidak ada |
| Berkas output tersedia | lolos | erd.drawio, kamus-data.md, daftar-entitas-relasi.md, layout.json, erd.svg, erd.png |
| PNG resolusi tinggi (lebar >= 3500 px, latar putih) | lolos | 3639x2572 piksel, 0.8 MB, skala 2.2 |
| SVG dapat dibentuk | lolos | berkas SVG ada dan memiliki elemen svg |

Ringkasan: seluruh pemeriksaan lolos; 21 butir diperiksa.

### 6.1 Pasangan tabel — relasi di diagram — FK yang diwakili

| No | Pasangan tabel | Relasi di diagram | Kardinalitas | FK yang diwakili |
|---:|---|---|---|---|
| 1 | `distribusi_dana` — `pengguna` | Menerima Bagi Hasil | N : 1 | `distribusi_dana.operator_id`, `distribusi_dana.pembantu_id`, `distribusi_dana.pengawas_id` |
| 2 | `distribusi_dana` — `transaksi_penyewaan` | Dibagi | 1 : 1 | `distribusi_dana.transaksi_penyewaan_id` |
| 3 | `lahan` — `pengguna` | Memiliki | N : 1 | `lahan.petani_id` |
| 4 | `log_aktivitas` — `pengguna` | Mencatat Log | N : 1 | `log_aktivitas.pengguna_id` |
| 5 | `pembayaran` — `transaksi_penyewaan` | Dibayar | N : 1 | `pembayaran.transaksi_penyewaan_id` |
| 6 | `pengajuan_penyewaan` — `pengguna` | Mengajukan | N : 1 | `pengajuan_penyewaan.petani_id` |
| 7 | `pengajuan_penyewaan` — `pengguna` | Bertugas Pada | N : 1 | `pengajuan_penyewaan.pembantu_id`, `pengajuan_penyewaan.operator_id`, `pengajuan_penyewaan.pengawas_id` |
| 8 | `alat_combine_harvester` — `pengajuan_penyewaan` | Digunakan Pada | N : 1 | `pengajuan_penyewaan.alat_id` |
| 9 | `lahan` — `pengajuan_penyewaan` | Menjadi Target | N : 1 | `pengajuan_penyewaan.lahan_id` |
| 10 | `pengguna` — `tantangan_reset_password` | Memiliki Tantangan | 1 : 1 | `tantangan_reset_password.pengguna_id` |
| 11 | `pengguna` — `transaksi_penyewaan` | Memiliki Tagihan | N : 1 | `transaksi_penyewaan.petani_id` |
| 12 | `pengajuan_penyewaan` — `transaksi_penyewaan` | Menghasilkan | 1 : 1 | `transaksi_penyewaan.pengajuan_penyewaan_id` |
| 13 | `pengguna` — `transaksi_penyewaan` | Menangani | N : 1 | `transaksi_penyewaan.pembantu_id`, `transaksi_penyewaan.operator_id`, `transaksi_penyewaan.pengawas_id` |
| 14 | `alat_combine_harvester` — `transaksi_penyewaan` | Digunakan Pada | N : 1 | `transaksi_penyewaan.alat_id` |
| 15 | `tarif_desa` — `transaksi_penyewaan` | Menggunakan Tarif | N : 1 | `transaksi_penyewaan.tarif_desa_id` |
| 16 | `lahan` — `transaksi_penyewaan` | Berlokasi Di | N : 1 | `transaksi_penyewaan.lahan_id` |
| 17 | `alat_combine_harvester` — `tutup_hari_kerja` | Mencatat BBM | N : 1 | `tutup_hari_kerja.alat_id` |
| 18 | `pengguna` — `tutup_hari_kerja` | Mencatat BBM | N : 1 | `tutup_hari_kerja.dicatat_oleh` |

### 6.2 Daftar FK audit yang tidak digambar

| No | FK audit | Target | Keterangan |
|---:|---|---|---|
| 1 | `distribusi_dana.kas_desa_dikonfirmasi_oleh` | `pengguna.id` | relasi audit — tidak digambar di halaman utama; tercatat di daftar relasi |
| 2 | `pembayaran.dikonfirmasi_oleh` | `pengguna.id` | relasi audit — tidak digambar di halaman utama; tercatat di daftar relasi |
| 3 | `tarif_desa.dibuat_oleh` | `pengguna.id` | relasi audit — tidak digambar di halaman utama; tercatat di daftar relasi |
| 4 | `transaksi_penyewaan.dibuat_oleh` | `pengguna.id` | relasi audit — tidak digambar di halaman utama; tercatat di daftar relasi |
| 5 | `transaksi_penyewaan.dibayar_oleh` | `pengguna.id` | relasi audit — tidak digambar di halaman utama; tercatat di daftar relasi |
| 6 | `transaksi_penyewaan.diverifikasi_oleh` | `pengguna.id` | relasi audit — tidak digambar di halaman utama; tercatat di daftar relasi |

## 7. Berkas yang Dihasilkan

- `erd.drawio` — satu halaman A3 landscape Draw.io, notasi Chen, seluruh objek dapat digeser manual.
- `erd.svg` — hasil render vektor dari XML Draw.io yang sama.
- `erd.png` — 3639x2572 piksel, latar putih, skala 2.2 dari halaman 1654x1169.
- `layout.json` — posisi tetap setiap entitas agar `erd:generate` berikutnya tidak mengacak tata letak.
- `kamus-data.md` — kamus seluruh tabel dan kolom.
- `daftar-entitas-relasi.md` — dokumen ini.
- `keterangan.json` — konfigurasi tangan yang menjadi dasar dokumentasi.

Catatan verifikasi: jumlah tabel/kolom/FK dihitung dari `information_schema`; diagram diverifikasi dari XML Draw.io dan scene yang sama dengan yang dirender.

