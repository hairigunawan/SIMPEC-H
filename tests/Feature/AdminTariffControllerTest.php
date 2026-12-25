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
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.tariffs.index'))
            ->assertOk()
            ->assertSee('Bagian pengawas')
            ->assertSee('Bagian operator')
            ->assertSee('Bagian pengarungan');
    }

    public function test_admin_creates_village_tariff_and_records_the_creator(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('admin.tariffs.store'), [
                'desa' => 'Panjaratan',
                'harga_per_karung' => 25000,
                'bagian_pengawas' => 2000,
                'bagian_operator' => 5000,
                'bagian_pembantu' => 4000,
                'berlaku_mulai' => '2026-01-01',
            ])
            ->assertRedirect(route('admin.tariffs.index'));

        $tariff = VillageTariff::query()->where('desa', 'Panjaratan')->firstOrFail();

        $this->assertSame(25000, $tariff->harga_per_karung);
        $this->assertSame(2000, $tariff->bagian_pengawas);
        $this->assertSame(5000, $tariff->bagian_operator);
        $this->assertSame(4000, $tariff->bagian_pembantu);
        $this->assertSame('2026-01-01', $tariff->berlaku_mulai->toDateString());
        $this->assertSame($admin->id, $tariff->dibuat_oleh);
    }

    public function test_duplicate_village_and_effective_date_is_rejected(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);
        VillageTariff::factory()->create([
            'desa' => 'Panjaratan',
            'berlaku_mulai' => '2026-01-01',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tariffs.store'), [
                'desa' => 'Panjaratan',
                'harga_per_karung' => 30000,
                'bagian_pengawas' => 2000,
                'bagian_operator' => 5000,
                'bagian_pembantu' => 4000,
                'berlaku_mulai' => '2026-01-01',
            ])
            ->assertSessionHasErrors('berlaku_mulai');

        $this->assertSame(1, VillageTariff::query()->where('desa', 'Panjaratan')->count());
    }

    public function test_same_effective_date_is_allowed_for_a_different_village(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);
        VillageTariff::factory()->create([
            'desa' => 'Panjaratan',
            'berlaku_mulai' => '2026-01-01',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tariffs.store'), [
                'desa' => 'Kramat',
                'harga_per_karung' => 27000,
                'bagian_pengawas' => 2000,
                'bagian_operator' => 5000,
                'bagian_pembantu' => 4000,
                'berlaku_mulai' => '2026-01-01',
            ])
            ->assertRedirect(route('admin.tariffs.index'));

        $this->assertTrue(
            VillageTariff::query()
                ->where('desa', 'Kramat')
                ->whereDate('berlaku_mulai', '2026-01-01')
                ->exists()
        );
    }

    public function test_share_total_cannot_exceed_tariff_per_bag(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('admin.tariffs.store'), [
                'desa' => 'Panjaratan',
                'harga_per_karung' => 10000,
                'bagian_pengawas' => 4000,
                'bagian_operator' => 4000,
                'bagian_pembantu' => 3000,
                'berlaku_mulai' => '2026-03-01',
            ])
            ->assertSessionHasErrors('harga_per_karung');

        $this->assertDatabaseCount('tarif_desa', 0);
    }

    public function test_admin_cannot_update_existing_tariff_insert_only(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);
        VillageTariff::factory()->create([
            'desa' => 'Kramat',
            'harga_per_karung' => 20000,
            'berlaku_mulai' => '2026-02-01',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.tariffs.index'), [
                'desa' => 'Kramat',
                'harga_per_karung' => 30000,
                'bagian_pengawas' => 3000,
                'bagian_operator' => 5000,
                'bagian_pembantu' => 4000,
                'berlaku_mulai' => '2026-02-01',
            ])
            ->assertStatus(405);
    }

    public function test_admin_may_create_new_tariff_row_instead_of_editing_old_one(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);
        $lama = VillageTariff::query()->create([
            'desa' => 'Kramat',
            'harga_per_karung' => 20000,
            'bagian_pengawas' => 2000,
            'bagian_operator' => 5000,
            'bagian_pembantu' => 4000,
            'berlaku_mulai' => '2026-02-01',
            'dibuat_oleh' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tariffs.store'), [
                'desa' => 'Kramat',
                'harga_per_karung' => 30000,
                'bagian_pengawas' => 3000,
                'bagian_operator' => 5000,
                'bagian_pembantu' => 4000,
                'berlaku_mulai' => '2026-03-01',
            ])
            ->assertRedirect(route('admin.tariffs.index'));

        $this->assertSame(2, VillageTariff::query()->where('desa', 'Kramat')->count());
        $this->assertSame(20000, $lama->fresh()->harga_per_karung);

        $baru = VillageTariff::query()->where('desa', 'Kramat')->latest('berlaku_mulai')->firstOrFail();
        $this->assertSame('2026-03-01', $baru->berlaku_mulai->toDateString());
        $this->assertSame(30000, $baru->harga_per_karung);
    }

    public function test_non_admin_cannot_manage_tariffs(): void
    {
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER]);

        $this->actingAs($farmer)
            ->post(route('admin.tariffs.store'), [
                'desa' => 'Panjaratan',
                'harga_per_karung' => 25000,
                'berlaku_mulai' => '2026-01-01',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('tarif_desa', 0);
    }

    public function test_guest_is_redirected_to_admin_login_for_tariffs(): void
    {
        $this->get(route('admin.tariffs.index'))
            ->assertRedirect(route('admin.login'));
    }
}
