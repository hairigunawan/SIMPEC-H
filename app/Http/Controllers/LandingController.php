<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        return view('landing', [
            // Kartu layanan (kolom ke-2 baris 1 otomatis diisi foto di view).
            // 'icon' = id symbol di sprite SVG pada landing.blade.php.
            'services' => [
                ['icon' => 'i-phone', 'title' => 'Pengajuan Sewa Online',          'desc' => 'Petani mendaftar sekali (nama, NIK, alamat, no. HP) lalu mengajukan sewa Combine Harvester kapan saja dari ponsel.'],
                ['img' => 'i-pin',   'title' => 'Informasi Jarak Lahan',          'desc' => 'Google Distance Matrix API menampilkan jarak alat ke titik lahan sebagai informasi pendukung bagi Pengawas.'],
                ['icon' => 'i-wheat', 'title' => 'Perhitungan per Karung',         'desc' => 'Tagihan dihitung dari jumlah karung hasil panen yang dicatat Pengawas, bukan dari perkiraan luas lahan.'],
                ['icon' => 'i-card',  'title' => 'Pembayaran QRIS & Virtual Account', 'desc' => 'Pembayaran pasca-panen lewat Midtrans. Status lunas diperbarui otomatis melalui webhook.'],
                ['icon' => 'i-chat',  'title' => 'Notifikasi WhatsApp',            'desc' => 'Persetujuan sewa, invoice, bukti bayar, dan rincian bagi hasil terkirim otomatis ke WhatsApp pihak terkait.'],
            ],

            // Temuan wawancara + jawaban sistem (menggantikan testimoni, karena sistem belum dipakai nyata).
            'findings' => [
                ['title' => 'Petani lupa atau telat membayar', 'text' => 'Pembayaran dilakukan tunai setelah panen, tanpa pengingat, sehingga mudah tertunda.', 'solution' => 'Tagihan dan rincian pembayaran langsung dikirim ke WhatsApp, bayar lewat QRIS atau Virtual Account.'],
                ['title' => 'Petani sulit dihubungi', 'text' => 'Sebagian petani tidak punya nomor telepon yang tercatat sehingga susah ditagih atau dikabari.', 'solution' => 'Nomor HP wajib saat pendaftaran dan diverifikasi lewat OTP WhatsApp.'],
                ['title' => 'Selisih paham jumlah karung', 'text' => 'Beda hitungan membuat Pengawas kadang menalangi kekurangan dengan uang pribadi.', 'solution' => 'Jumlah karung dicatat di sistem dan dapat diperiksa petani sebelum tagihan terbit.'],
                ['title' => 'Bagi hasil dicatat di buku tulis', 'text' => 'Uang dititipkan ke satu orang lalu dibagikan tiap 3 hari, rawan salah hitung dan tidak sampai.', 'solution' => 'Bagian Pengawas, Operator, Pembantu, dan kas Desa tercatat otomatis per transaksi.'],
            ],

            // Pengelola. 'tone' dipetakan ke class warna di view (jangan taruh class Tailwind di sini).
            'team' => [
                ['name' => 'Pengawas',          'role' => 'Penanggung jawab utama', 'icon' => 'i-check',  'tone' => 'sage',  'desc' => 'Menyetujui pengajuan sewa, mencatat jumlah karung, dan memverifikasi pembayaran petani.'],
                ['name' => 'Operator',          'role' => 'Mengoperasikan alat',    'icon' => 'i-wheat',  'tone' => 'sand',  'desc' => 'Menjalankan Combine Harvester di lahan serta mengunggah foto bukti pekerjaan.'],
                ['name' => 'Pembantu Operator', 'role' => 'Pendamping di lahan',    'icon' => 'i-user',   'tone' => 'mint',  'desc' => 'Membantu mobilitas alat dan pengumpulan hasil panen selama proses berlangsung.'],
                ['name' => 'Admin Sistem',      'role' => 'Pengelola akun',         'icon' => 'i-shield', 'tone' => 'lilac', 'desc' => 'Mengelola data petani, tagihan, dan notifikasi WhatsApp pada sistem SIMPEC-H.'],
            ],

            'faqs' => [
                ['q' => 'Siapa saja yang bisa menyewa Combine Harvester?', 'a' => 'Petani di Desa Tungkaran, Panggung, Kramat, dan Penjaratan (Kecamatan Pelaihari). Cukup mendaftar dengan nama, NIK, alamat, dan nomor HP.'],
                ['q' => 'Bagaimana biaya sewa dihitung?', 'a' => 'Berdasarkan jumlah karung hasil panen, bukan luas lahan. Tarifnya Rp35.000 per karung.'],
                ['q' => 'Ke mana uang sewa dibagikan?', 'a' => 'Per karung: Rp24.000 kas Desa Tungkaran (sudah termasuk biaya mobilisasi BBM solar), Rp5.000 Operator, Rp4.000 Pembantu Operator, dan Rp2.000 Pengawas.'],
                ['q' => 'Apakah ada biaya mobilisasi tambahan untuk petani?', 'a' => 'Tidak ditagihkan terpisah. Biaya BBM solar (20–30 liter per lahan) dihitung Pengawas dan sudah termasuk bagian Desa. Jarak di peta hanya informasi pendukung.'],
                ['q' => 'Kapan dan bagaimana saya membayar?', 'a' => 'Setelah panen selesai dan jumlah karung dicatat. Pembayaran lewat QRIS atau Virtual Account (Midtrans), status lunas masuk otomatis.'],
                ['q' => 'Notifikasi dikirim lewat apa?', 'a' => 'WhatsApp. Isinya persetujuan sewa serta rincian pembayaran: invoice, bukti bayar, dan bagi hasil.'],
            ],

            // Isi modal "Alur Layanan". Jumlahnya otomatis tampil di judul modal & badge video.
            // Ganti dengan tahapan versi proposalmu bila perlu.
            'steps' => [
                ['title' => 'Registrasi petani',          'desc' => 'Petani mengisi nama, NIK, alamat, dan nomor HP, lalu verifikasi OTP lewat WhatsApp.'],
                ['title' => 'Pengajuan sewa',             'desc' => 'Petani memilih tanggal dan titik lahan. Jarak dari alat ke lahan tampil lewat Google Distance Matrix API.'],
                ['title' => 'Persetujuan Pengawas',       'desc' => 'Pengawas menyetujui atau menolak, dan petani menerima kabar lewat WhatsApp.'],
                ['title' => 'Pelaksanaan panen',          'desc' => 'Operator dan Pembantu Operator memanen di lahan, lalu Operator mengunggah foto bukti pekerjaan.'],
                ['title' => 'Pencatatan karung & tagihan', 'desc' => 'Pengawas mencatat jumlah karung (1 karung = 60 kg). Tagihan = jumlah karung × Rp35.000.'],
                ['title' => 'Pembayaran & bagi hasil',    'desc' => 'Petani membayar lewat QRIS/Virtual Account. Pengawas menekan "Selesaikan Penyewaan" dan bagi hasil tercatat serta terkirim ke WhatsApp.'],
            ],
        ]);
    }
}
