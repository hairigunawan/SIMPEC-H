<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\VillageTariff;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminTariffControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_tariff_page_shows_all_share_inputs(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.tariffs.index'))
            ->assertOk()
            ->assertSee('Bagian pengawas')
            ->assertSee('Bagian operator')
            ->assertSee('Bagian pengarungan');
    }

    public function test_admin_creates_village_tariff_and_records_the_creator(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('admin.tariffs.store'), [
                'village' => 'Penjaratan',
                'price_per_bag' => 25000,
                'supervisor_share' => 2000,
                'operator_share' => 5000,
                'helper_share' => 4000,
                'effective_from' => '2026-01-01',
            ])
            ->assertRedirect(route('admin.tariffs.index'));

        $tariff = VillageTariff::query()->where('village', 'Penjaratan')->firstOrFail();

        $this->assertSame(25000, $tariff->price_per_bag);
        $this->assertSame(2000, $tariff->supervisor_share);
        $this->assertSame(5000, $tariff->operator_share);
        $this->assertSame(4000, $tariff->helper_share);
        $this->assertSame('2026-01-01', $tariff->effective_from->toDateString());
        $this->assertSame($admin->id, $tariff->created_by);
    }

    public function test_duplicate_village_and_effective_date_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        VillageTariff::factory()->create([
            'village' => 'Penjaratan',
            'effective_from' => '2026-01-01',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tariffs.store'), [
                'village' => 'Penjaratan',
                'price_per_bag' => 30000,
                'supervisor_share' => 2000,
                'operator_share' => 5000,
                'helper_share' => 4000,
                'effective_from' => '2026-01-01',
            ])
            ->assertSessionHasErrors('effective_from');

        $this->assertSame(1, VillageTariff::query()->where('village', 'Penjaratan')->count());
    }

    public function test_same_effective_date_is_allowed_for_a_different_village(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        VillageTariff::factory()->create([
            'village' => 'Penjaratan',
            'effective_from' => '2026-01-01',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tariffs.store'), [
                'village' => 'Kramat',
                'price_per_bag' => 27000,
                'supervisor_share' => 2000,
                'operator_share' => 5000,
                'helper_share' => 4000,
                'effective_from' => '2026-01-01',
            ])
            ->assertRedirect(route('admin.tariffs.index'));

        $this->assertTrue(
            VillageTariff::query()
                ->where('village', 'Kramat')
                ->whereDate('effective_from', '2026-01-01')
                ->exists()
        );
    }

    public function test_share_total_cannot_exceed_tariff_per_bag(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('admin.tariffs.store'), [
                'village' => 'Penjaratan',
                'price_per_bag' => 10000,
                'supervisor_share' => 4000,
                'operator_share' => 4000,
                'helper_share' => 3000,
                'effective_from' => '2026-03-01',
            ])
            ->assertSessionHasErrors('price_per_bag');

        $this->assertDatabaseCount('village_tariffs', 0);
    }

    public function test_admin_updates_a_tariff_without_affecting_its_identity(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $tariff = VillageTariff::factory()->create([
            'village' => 'Kramat',
            'price_per_bag' => 20000,
            'effective_from' => '2026-02-01',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.tariffs.update', $tariff), [
                'village' => 'Kramat',
                'price_per_bag' => 30000,
                'supervisor_share' => 3000,
                'operator_share' => 5000,
                'helper_share' => 4000,
                'effective_from' => '2026-02-01',
            ])
            ->assertRedirect(route('admin.tariffs.index'));

        $this->assertSame(30000, $tariff->refresh()->price_per_bag);
        $this->assertSame(3000, $tariff->supervisor_share);
        $this->assertSame('Kramat', $tariff->village);
    }

    public function test_non_admin_cannot_manage_tariffs(): void
    {
        $farmer = User::factory()->create(['role' => User::ROLE_FARMER]);

        $this->actingAs($farmer)
            ->post(route('admin.tariffs.store'), [
                'village' => 'Penjaratan',
                'price_per_bag' => 25000,
                'effective_from' => '2026-01-01',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('village_tariffs', 0);
    }

    public function test_guest_is_redirected_to_admin_login_for_tariffs(): void
    {
        $this->get(route('admin.tariffs.index'))
            ->assertRedirect(route('admin.login'));
    }
}
