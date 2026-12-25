<?php

namespace Tests\Feature;

use App\Models\Rental;
use App\Models\User;
use App\Models\VillageTariff;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminDashboardControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_landing_navbar_links_to_admin_dashboard(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('landing'))
            ->assertOk()
            ->assertSee(route('dashboard'), false);

        $this->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_dashboard_aggregates_selected_harvest_year_and_previous_year(): void
    {
        $this->travelTo('2026-12-02 12:00:00');
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER]);
        $tariff = VillageTariff::factory()->create();

        Rental::factory()->for($farmer, 'farmer')->for($tariff, 'tariff')->create([
            'tanggal_panen' => '2026-03-10',
            'jumlah_karung' => 12,
            'status_pembayaran' => Rental::PAYMENT_PAID,
            'total_biaya' => 350000,
        ]);
        Rental::factory()->for($farmer, 'farmer')->for($tariff, 'tariff')->create([
            'tanggal_panen' => '2026-04-10',
            'jumlah_karung' => 8,
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
            'total_biaya' => 100000,
        ]);
        Rental::factory()->for($farmer, 'farmer')->for($tariff, 'tariff')->create([
            'tanggal_panen' => '2026-05-10',
            'jumlah_karung' => 4,
            'status_pembayaran' => Rental::PAYMENT_FAILED,
            'total_biaya' => 100000,
        ]);
        Rental::factory()->for($farmer, 'farmer')->for($tariff, 'tariff')->create([
            'tanggal_panen' => '2025-03-10',
            'jumlah_karung' => 3,
            'status_pembayaran' => Rental::PAYMENT_PAID,
            'total_biaya' => 60000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['year' => 2026]))
            ->assertOk()
            ->assertViewHas('metrics', fn (array $metrics): bool => $metrics === [
                'transactions' => 3,
                'bags' => 24,
                'pending_payments' => 1,
                'paid_payments' => 1,
                'failed_or_expired' => 1,
            ])
            ->assertViewHas('previousMetrics', fn (array $metrics): bool => $metrics === [
                'transactions' => 1,
                'bags' => 3,
                'pending_payments' => 0,
                'paid_payments' => 1,
                'failed_or_expired' => 0,
            ])
            ->assertViewHas('kpis', fn (array $kpis): bool => $kpis['transactions']['change'] === '+200,0%'
                && $kpis['transactions']['trend'] === 'up'
                && $kpis['cash_balance']['value'] === 'Belum tersedia')
            ->assertViewHas('chartData', function (array $chartData): bool {
                $harvestDay = collect($chartData)->firstWhere('date', '10 Mar 2026');

                return count($chartData) === 336
                    && $harvestDay['bags'] === 12
                    && $harvestDay['transactions'] === 1
                    && $harvestDay['total_biaya'] === 350000;
            })
            ->assertSee('Total Transaksi Musim Ini')
            ->assertSee('Total Karung Dipanen')
            ->assertSee('Pembayaran Menunggu')
            ->assertSee('Saldo Kas Desa')
            ->assertSee('Rp 350.000')
            ->assertSee('10 Mar 2026');
    }

    public function test_dashboard_search_filters_recent_rentals_but_keeps_period_totals(): void
    {
        $this->travelTo('2026-12-02 12:00:00');
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);
        $tariff = VillageTariff::factory()->create();
        $farmer = User::factory()->create([
            'peran' => User::ROLE_FARMER,
            'nama_lengkap' => 'Petani Sari',
            'desa' => 'Panjaratan',
        ]);
        $otherFarmer = User::factory()->create([
            'peran' => User::ROLE_FARMER,
            'nama_lengkap' => 'Petani Rudi',
            'desa' => 'Tungkaran',
        ]);

        $rental = Rental::factory()->for($farmer, 'farmer')->for($tariff, 'tariff')->create([
            'tanggal_panen' => '2026-01-11',
        ]);
        Rental::factory()->for($otherFarmer, 'farmer')->for($tariff, 'tariff')->create([
            'tanggal_panen' => '2026-01-12',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['search' => 'Sari']))
            ->assertOk()
            ->assertViewHas('metrics', fn (array $metrics): bool => $metrics['transactions'] === 2)
            ->assertViewHas('recentRentals', fn ($rentals): bool => $rentals->count() === 1
                && $rentals->first()->farmer->nama_lengkap === 'Petani Sari');

        $this->get(route('admin.dashboard', ['search' => 'SWH-'.str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT)]))
            ->assertOk()
            ->assertViewHas('recentRentals', fn ($rentals): bool => $rentals->count() === 1
                && $rentals->first()->is($rental));
    }

    public function test_dashboard_rejects_an_invalid_harvest_year(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['year' => 1999]))
            ->assertRedirect()
            ->assertSessionHasErrors('year');
    }

    public function test_non_admin_cannot_open_admin_dashboard(): void
    {
        $operator = User::factory()->create(['peran' => User::ROLE_OPERATOR]);

        $this->actingAs($operator)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }
}
