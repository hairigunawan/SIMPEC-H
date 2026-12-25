<?php

namespace Tests\Feature;

use App\Models\DistribusiDana;
use App\Models\Pembayaran;
use App\Models\Rental;
use App\Models\User;
use App\Services\PembayaranService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DistribusiDanaTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_distribusi_dana_dibuat_saat_pembayaran_tunai_dan_jumlah_bagian_sama_dengan_total_biaya(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $operator = User::factory()->create(['peran' => User::ROLE_OPERATOR, 'aktif' => true]);
        $helper = User::factory()->create(['peran' => User::ROLE_HELPER, 'aktif' => true]);

        $rental = Rental::factory()->create([
            'pengawas_id' => $supervisor->id,
            'operator_id' => $operator->id,
            'pembantu_id' => $helper->id,
            'status_verifikasi' => Rental::STATUS_VERIFIKASI_KONFIRMASI_LANGSUNG,
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
            'jumlah_karung' => 10,
            'harga_per_karung' => 35000,
            'total_biaya' => 350000,
            'bagian_pengawas' => 2000,
            'bagian_operator' => 5000,
            'bagian_pembantu' => 4000,
            'bagian_kas_desa' => 24000,
        ]);

        $payment = Pembayaran::query()->create([
            'transaksi_penyewaan_id' => $rental->id,
            'metode' => Pembayaran::METODE_TUNAI,
            'status' => Pembayaran::STATUS_PENDING,
            'jumlah' => (int) $rental->total_biaya,
            'dikonfirmasi_oleh' => $supervisor->id,
        ]);

        app(PembayaranService::class)->markPaidCash($payment, $supervisor);

        $this->assertSame(Rental::PAYMENT_PAID, $rental->refresh()->status_pembayaran);

        $distribusi = DistribusiDana::query()->where('transaksi_penyewaan_id', $rental->id)->first();
        $this->assertNotNull($distribusi);
        $this->assertSame(10, $distribusi->jumlah_karung);
        $this->assertSame(20000, $distribusi->bagian_pengawas);
        $this->assertSame(50000, $distribusi->bagian_operator);
        $this->assertSame(40000, $distribusi->bagian_pembantu);
        $this->assertSame(240000, $distribusi->bagian_kas_desa);
        $this->assertSame(350000, $distribusi->totalBagian());
        $this->assertSame($rental->total_biaya, $distribusi->totalBagian());
        $this->assertSame($supervisor->id, $distribusi->pengawas_id);
        $this->assertSame($operator->id, $distribusi->operator_id);
        $this->assertSame($helper->id, $distribusi->pembantu_id);
    }
}
