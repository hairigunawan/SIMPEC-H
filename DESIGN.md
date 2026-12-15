# DESIGN.md: Panduan UI Panel SIMPEC-H (Tema Admin)

SIMPEC-H = Sistem Informasi Manajemen Penyewaan Alat Combine Harvester berbasis web (Desa Tungkaran, Kec. Pelaihari, Tanah Laut).
Stack: Laravel 13, Blade, Tailwind CSS v4 (Vite), Alpine.js, MySQL.

## 0. Aturan kerja untuk AI agent

1. Baca dulu route, model, migration, enum status, dan layout Blade yang sudah ada. Ikuti nama yang ada di kode.
2. Jangan mengarang fitur, kolom, atau status. Kalau data yang dibutuhkan UI belum ada, tanyakan.
3. Tema Pengawas **disamakan dengan tema Admin**: pakai layout, token `admin-*`, dan komponen `x-admin.*` yang sama. Jangan menambah tema terpisah untuk Pengawas.
4. Pakai Blade component (`x-admin.stat-card`, `x-admin.chart-card`, `x-admin.data-table`, `x-admin.status-badge`, `x-admin.sidebar`, `x-admin.topbar` / `x-supervisor.topbar`). Jangan menulis kode hex warna langsung di Blade.
5. Semua teks UI, label, dan pesan error berbahasa Indonesia.

## 1. Arah visual

Panel Admin dan Pengawas memakai satu tema yang sama: latar krem muda (`#f6f6f3`, token `--color-admin-page` di dalam `.admin-layout`), kartu putih bersudut `1rem` dengan garis tipis `--color-admin-line` (`#e7e7e1`) dan bayangan sangat tipis, teks utama `--color-admin-ink` (`#171717`), teks sekunder `--color-admin-muted` (`#8a8a83`). Sidebar putih menyatu dengan garis tepi kanan; topbar lengket dengan latar halaman transparan blur.

## 2. Design token (`resources/css/app.css`)

Token tema panel ada di `@theme` dan timpaan `.admin-layout` pada `resources/css/app.css`. Jangan menulis kode warna hex di Blade.

- **Font**: `Inter` (token `--font-sidebar`), fallback `ui-sans-serif, system-ui, sans-serif`.
- **Ikon**: SVG inline bergaya stroke (seperti `x-admin.sidebar` / `x-admin.topbar`), bukan font ikon.
- **Warna**:
  - Halaman (`--color-admin-page`): `#f6f6f3`
  - Permukaan kartu/sidebar (`--color-admin-surface`): `#ffffff`
  - Kanvas luar (`--color-admin-canvas`): `#e9e8e4`
  - Garis (`--color-admin-line`): `#e7e7e1`
  - Teks utama (`--color-admin-ink`): `#171717`
  - Teks sekunder (`--color-admin-muted`): `#8a8a83`
  - Aksen grafik (`--color-admin-cyan`): `#a3a39b` di dalam `.admin-layout`
  - Sukses/gagal: kelas utilitas emerald/red bawaan Tailwind pada badge dan alert.
- **Radius**: kartu `rounded-admin-card` (`1rem`), kontrol `rounded-admin-control` (`0.625rem`), tombol utama pil (`rounded-full`).
- **Gerakan**: transisi Tailwind bawaan; hormati `@media (prefers-reduced-motion: reduce)` yang sudah ada di CSS.

## 3. Kerangka layout & responsivitas

- **Layout** (`layouts/admin.blade.php` dan `layouts/supervisor.blade.php`): grid desktop `16.5rem` + konten; sidebar menjadi drawer slide-over di bawah `lg` dengan overlay. Kedua layout memakai `data-admin-layout` dan kelas `.admin-layout` yang sama.
- **Sidebar** (`x-admin.sidebar`): lebar `16.5rem`, merek SIMPEC-H di atas, tautan `side-nav-link`, penanda aktif netral (`--color-side-active`), dapat diciutkan menjadi rail `5rem` lewat tombol ciutkan (status hanya di sesi halaman, seperti Admin). Untuk Pengawas ditambah badge jumlah pengajuan menunggu pada menu Pemanenan bila datanya dikirim controller.
- **Topbar**: lengket, breadcrumb `Panel / Admin|Pengawas / <halaman>` pada desktop, merek pada mobile, tombol buka navigasi bulat. Admin: pencarian + pemilih periode + lonceng notifikasi + tombol "Penyewaan Baru". Pengawas (`x-supervisor.topbar`): pencarian petani/tagihan + lonceng ke tab tagihan tertunda + profil dan tombol keluar — gaya visualnya meniru topbar Admin (pil putih, avatar tinta `bg-admin-ink`, titik notifikasi tinta).
- **Konten**: padding halaman mengikuti pola Admin (`px-4 sm:px-6 lg:px-8`, dashboard lebih rapat: `py-4 lg:py-5 xl:px-8`, halaman lain `py-6 lg:py-8 xl:px-10`). Judul halaman `26–30px` `font-semibold`; pada dashboard judul layout menjadi `sr-only` dan sapaan menjadi judul visual `h2`, meniru dashboard Admin.
- **Alert**: sukses emerald dan error merah dengan `rounded-admin-control`, sama seperti Admin.

## 4. Tipografi & komponen

- **Sapaan dashboard**: tanggal kecil uppercase terentang, sapaan `26–30px` `font-semibold` tracking ketat, subteks `text-sm text-admin-muted`. Aksi kanan atas: tombol outlined pil putih dan tombol utama pil `bg-admin-ink`.
- **Kartu statistik (`x-admin.stat-card`)**: putih, garis `admin-line`, label kecil muted, nilai besar `font-semibold`, keterangan perbandingan kecil; ikon aksen sesuai makna (receipt / bags / clock / wallet).
- **Kartu grafik & panel (`x-admin.chart-card`, `x-admin.data-table`)**: header judul `15px` semibold + subjudul `11px` muted, isi dengan padding `p-4 sm:p-6`; tabel memakai header uppercase `10px` muted di atas `bg-admin-page/60`, baris `hover:bg-admin-page/50`, avatar inisial lingkaran `bg-admin-page`, angka `tabular-nums`.
- **Badge status (`x-admin.status-badge`)**: pil kecil dengan titik; Lunas emerald, Menunggu pembayaran amber, Gagal/Kedaluwarsa merah/netral, Dijadwalkan biru (`bg-admin-blue/10`), Terlambat/Ditolak merah. Selalu sertakan teks.
- **Tombol halaman dalam**: pola Admin halaman dalam — `rounded-admin-control bg-admin-blue` untuk aksi utama formulir, outlined `border-admin-line hover:bg-admin-page` untuk aksi sekunder, pil `bg-admin-ink` khusus CTA dashboard/topbar Admin.
- **Keadaan kosong**: kotak `rounded-admin-control bg-admin-page` berisi satu kalimat dan maksimal satu tombol aksi, meniru dashboard Admin.
- **Grafik**: batang memakai token `--color-admin-ink` (periode berjalan) dan `--color-admin-cyan`, grid `--color-admin-line`, label Inter `--color-admin-muted`, tooltip berlatar tinta — mengikuti `admin-dashboard.js`.

## 5. Isi Dashboard Pengawas

- Sapaan sesuai waktu + tanggal, tombol "Lihat Jadwal" (outlined) dan "Catat Karung" (utama, ke jadwal).
- Kartu KPI (`x-admin.stat-card`): **Belum Dibayar** (aksen clock/red), **Pendapatan Musim Ini** (receipt), **Total Karung** (bags), **Kas Desa** (wallet).
- Baris konten: **Karung per Minggu** (grafik batang mingguan), **Panen Berikutnya**, **Tagihan Menunggu** (tabel), **Aktivitas Terbaru**, **Bagi Hasil Tim**, **Pembayaran Musim Ini** (donat SVG dua segmen seperti kartu Status Pembayaran Admin), **Tagihan Terlama**.
- Gunakan hanya data dari database. Data kosong tetap mempertahankan susunan, dengan satu kalimat penjelasan.

## 6. Aturan bisnis yang memengaruhi UI

- Biaya = `bag_count × price_per_bag` (default Rp35.000), bukan dari luas lahan. 1 karung = 60 kg.
- Bagi hasil per karung: Pengawas Rp2.000, Operator Rp5.000, Pembantu Operator Rp4.000, Kas Desa Rp24.000.
- Pembayaran setelah panen: QRIS/VA (Midtrans Snap) atau tunai. Status lunas non-tunai hanya berubah dari webhook Midtrans.
- Biaya mobilisasi (solar 20–30 L per lahan) diinput manual Pengawas; sudah termasuk bagian Desa.
- Jarak pool ke lahan hanya informasi; jangan dipakai menghitung biaya.
- Notifikasi hanya WhatsApp (Fonnte). Tidak ada email.
- Pembagian dana ke pegawai tiap 3 hari.
- Alat hanya 1 unit.
- Petani tanpa nomor HP menampilkan badge "Tanpa nomor HP".
- Format uang `Rp6.370.000`, tanggal `12 Des 2026`.

## 7. Selesai jika

- [ ] Rapi di `1920px`, `1024px`, dan `390px`, tanpa scroll horizontal
- [ ] Semua angka dari database dan totalnya cocok
- [ ] Ada tampilan kosong, loading, dan error
- [ ] Kontras teks terbaca dan semua tombol bisa difokus lewat keyboard
- [ ] Tiap peran tidak bisa membuka halaman peran lain
- [ ] Tema Pengawas tidak menyimpang dari tema Admin (token `admin-*`, layout `admin-layout`, komponen `x-admin.*`)
