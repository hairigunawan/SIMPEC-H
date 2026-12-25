<?php

namespace Tests\Feature;

use App\Models\Lahan;
use App\Models\Machine;
use App\Models\Rental;
use App\Models\User;
use App\Models\VillageTariff;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminRentalControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_records_rental_at_effective_village_rate_and_keeps_cost_snapshot(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'desa' => 'Panjaratan']);
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR]);
        $operator = User::factory()->create(['peran' => User::ROLE_OPERATOR]);
        $helper = User::factory()->create(['peran' => User::ROLE_HELPER]);
        $machine = Machine::factory()->create();
        $tariff = VillageTariff::query()->create([
            'desa' => 'Panjaratan',
            'harga_per_karung' => 25000,
            'bagian_pengawas' => 2000,
            'bagian_operator' => 5000,
            'bagian_pembantu' => 4000,
            'berlaku_mulai' => '2026-01-01',
            'dibuat_oleh' => $admin->id,
        ]);
        $lahan = Lahan::query()->create([
            'petani_id' => $farmer->id,
            'nama_lahan' => 'Sawah ujung desa',
            'alamat_patokan' => 'RT 01',
            'desa' => 'Panjaratan',
            'lintang' => -3.7659500,
            'bujur' => 114.6955115,
            'luas_hektar' => 1.00,
            'diarsipkan_pada' => null,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.rentals.store'), [
            'petani_id' => $farmer->id,
            'lahan_id' => $lahan->id,
            'pengawas_id' => $supervisor->id,
            'operator_id' => $operator->id,
            'pembantu_id' => $helper->id,
            'alat_id' => $machine->id,
            'tanggal_panen' => '2026-03-10',
            'jumlah_karung' => 12,
        ]);

        $response->assertRedirect(route('admin.rentals.index'));

        $rental = Rental::query()->firstOrFail();
        $this->assertSame(25000, $rental->harga_per_karung);
        $this->assertSame(300000, $rental->total_biaya);
        $this->assertSame(Rental::PAYMENT_UNPAID, $rental->status_pembayaran);
        $this->assertSame($tariff->id, $rental->tarif_desa_id);
        $this->assertSame(2000, $rental->bagian_pengawas);
        $this->assertSame(5000, $rental->bagian_operator);
        $this->assertSame(4000, $rental->bagian_pembantu);
        $this->assertSame(14000, $rental->bagian_kas_desa);

        // Tarif insert-only: menambah baris baru tidak mengubah snapshot transaksi lama.
        VillageTariff::query()->create([
            'desa' => 'Panjaratan',
            'harga_per_karung' => 30000,
            'bagian_pengawas' => 1000,
            'bagian_operator' => 4000,
            'bagian_pembantu' => 2000,
            'berlaku_mulai' => '2026-02-01',
            'dibuat_oleh' => $admin->id,
        ]);

        $this->assertSame(30000, VillageTariff::query()->where('desa', 'Panjaratan')->latest('berlaku_mulai')->first()->harga_per_karung);
        $this->assertSame(25000, $rental->refresh()->harga_per_karung);
        $this->assertSame(300000, $rental->total_biaya);
    }

    public function test_admin_cannot_create_rental_without_effective_village_rate(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'desa' => 'Panjaratan']);
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR]);
        $operator = User::factory()->create(['peran' => User::ROLE_OPERATOR]);
        $helper = User::factory()->create(['peran' => User::ROLE_HELPER]);
        $machine = Machine::factory()->create();
        $lahan = Lahan::query()->create([
            'petani_id' => $farmer->id,
            'nama_lahan' => 'Sawah ujung desa',
            'alamat_patokan' => 'RT 01',
            'desa' => 'Panjaratan',
            'lintang' => -3.7659500,
            'bujur' => 114.6955115,
            'luas_hektar' => 1.00,
            'diarsipkan_pada' => null,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.rentals.create'))
            ->post(route('admin.rentals.store'), [
                'petani_id' => $farmer->id,
                'lahan_id' => $lahan->id,
                'pengawas_id' => $supervisor->id,
                'operator_id' => $operator->id,
                'pembantu_id' => $helper->id,
                'alat_id' => $machine->id,
                'tanggal_panen' => '2026-03-10',
                'jumlah_karung' => 12,
            ])
            ->assertRedirect(route('admin.rentals.create'))
            ->assertSessionHasErrors('tanggal_panen');

        $this->assertDatabaseCount('transaksi_penyewaan', 0);
    }

    public function test_admin_rental_index_searches_by_farmer(): void
    {
        $this->travelTo('2026-12-02 12:00:00');
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);
        $matchingFarmer = User::factory()->create([
            'peran' => User::ROLE_FARMER,
            'nama_lengkap' => 'Sari Penyewaan Lunas',
        ]);
        $otherFarmer = User::factory()->create([
            'peran' => User::ROLE_FARMER,
            'nama_lengkap' => 'Budi Penyewaan Lunas',
        ]);

        Rental::factory()->create([
            'petani_id' => $matchingFarmer->id,
            'tanggal_panen' => '2026-03-10',
            'status_pembayaran' => Rental::PAYMENT_PAID,
            'jumlah_karung' => 12,
            'total_biaya' => 420000,
            'dibayar_pada' => '2026-03-12 09:00:00',
        ]);
        Rental::factory()->create([
            'petani_id' => $otherFarmer->id,
            'tanggal_panen' => '2026-03-11',
            'status_pembayaran' => Rental::PAYMENT_PAID,
            'jumlah_karung' => 8,
            'total_biaya' => 280000,
            'dibayar_pada' => '2026-03-12 09:00:00',
        ]);
        Rental::factory()->create([
            'petani_id' => $matchingFarmer->id,
            'tanggal_panen' => '2026-03-12',
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
            'jumlah_karung' => 5,
            'total_biaya' => 175000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.rentals.index', ['year' => 2026, 'search' => 'Sari']))
            ->assertOk()
            ->assertSee('Sari Penyewaan Lunas')
            ->assertDontSee('Budi Penyewaan Lunas</p>', false)
            ->assertViewHas('rentals', fn ($rentals): bool => $rentals->total() === 2)
            ->assertViewHas('summary', fn ($summary): bool => (int) $summary->rental_count === 2
                && (int) $summary->total_bags === 17
                && (int) $summary->total_income === 595000);
    }

    public function test_admin_rental_export_respects_status_filter(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);
        $farmer = User::factory()->create([
            'peran' => User::ROLE_FARMER,
            'nama_lengkap' => 'Ekspor Penyewaan Petani',
        ]);

        Rental::factory()->create([
            'petani_id' => $farmer->id,
            'tanggal_panen' => '2026-03-10',
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
            'jumlah_karung' => 10,
            'total_biaya' => 350000,
        ]);
        Rental::factory()->create([
            'petani_id' => $farmer->id,
            'tanggal_panen' => '2026-03-11',
            'status_pembayaran' => Rental::PAYMENT_PAID,
            'jumlah_karung' => 5,
            'total_biaya' => 175000,
            'dibayar_pada' => '2026-03-12 09:00:00',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.rentals.export', ['year' => 2026, 'status' => Rental::PAYMENT_UNPAID]));

        $response->assertDownload('data-penyewaan-2026.csv');

        $content = $response->streamedContent();
        $this->assertStringContainsString('Menunggu pembayaran', $content);
        $this->assertStringNotContainsString('Lunas', $content);
    }
}
