<?php

namespace Tests\Feature;

use App\Models\Rental;
use App\Models\User;
use App\Models\VillageTariff;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminPaymentControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_filter_payment_records_by_status_and_harvest_year(): void
    {
        $this->travelTo('2026-12-02 12:00:00');
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER]);
        $tariff = VillageTariff::factory()->create();

        $pendingRental = Rental::factory()->for($farmer, 'farmer')->for($tariff, 'tariff')->create([
            'tanggal_panen' => '2026-03-10',
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
        ]);
        Rental::factory()->for($farmer, 'farmer')->for($tariff, 'tariff')->create([
            'tanggal_panen' => '2026-03-11',
            'status_pembayaran' => Rental::PAYMENT_PAID,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.payments.index', ['year' => 2026, 'status' => Rental::PAYMENT_UNPAID]))
            ->assertOk()
            ->assertViewHas('rentals', fn ($rentals): bool => $rentals->total() === 1
                && $rentals->first()->is($pendingRental))
            ->assertSee('Menunggu pembayaran');
    }

    public function test_payment_list_does_not_accept_unknown_status_filters(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.payments.index', ['status' => 'unknown']))
            ->assertRedirect()
            ->assertSessionHasErrors('status');
    }

    public function test_admin_can_search_payment_records_by_farmer_name(): void
    {
        $this->travelTo('2026-12-02 12:00:00');
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);
        $matchingFarmer = User::factory()->create([
            'peran' => User::ROLE_FARMER,
            'nama_lengkap' => 'Tini Pembayaran Cari',
        ]);
        $otherFarmer = User::factory()->create([
            'peran' => User::ROLE_FARMER,
            'nama_lengkap' => 'Joko Pembayaran Lain',
        ]);
        $tariff = VillageTariff::factory()->create();

        Rental::factory()->for($matchingFarmer, 'farmer')->for($tariff, 'tariff')->create([
            'tanggal_panen' => '2026-04-10',
            'status_pembayaran' => Rental::PAYMENT_PAID,
        ]);
        Rental::factory()->for($otherFarmer, 'farmer')->for($tariff, 'tariff')->create([
            'tanggal_panen' => '2026-04-11',
            'status_pembayaran' => Rental::PAYMENT_PAID,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.payments.index', ['year' => 2026, 'search' => 'Tini']))
            ->assertOk()
            ->assertSee('Tini Pembayaran Cari')
            ->assertDontSee('Joko Pembayaran Lain')
            ->assertSee('Detail')
            ->assertViewHas('rentals', fn ($rentals): bool => $rentals->total() === 1);
    }
}
