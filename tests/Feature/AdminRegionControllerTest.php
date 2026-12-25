<?php

namespace Tests\Feature;

use App\Models\Lahan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminRegionControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_each_panel_shows_unarchived_plots_by_land_village(): void
    {
        $owner = User::factory()->create(['peran' => User::ROLE_FARMER, 'desa' => 'Kramat']);
        Lahan::factory()->count(2)->create(['petani_id' => $owner->id, 'desa' => 'Panjaratan', 'luas_hektar' => 1.25]);
        Lahan::factory()->create(['nama_lahan' => 'Sawah Lama', 'diarsipkan_pada' => now()]);

        foreach (['admin' => User::ROLE_ADMIN, 'supervisor' => User::ROLE_SUPERVISOR] as $panel => $role) {
            $this->actingAs(User::factory()->create(['peran' => $role, 'aktif' => true]))
                ->get(route($panel.'.regions.index'))->assertOk()->assertSee('Sebaran Lahan')
                ->assertSee('id="land-map"', false)->assertSee('<dialog id="land-list"', false)
                ->assertSee('value="satellite" checked', false)->assertSee('id="terrain-toggle"', false)
                ->assertDontSee('id="street-view"', false)->assertSee(route($panel.'.dashboard'))->assertDontSee('id="admin-sidebar"', false)
                ->assertSee($owner->nama_lengkap)->assertSee('2,50 ha')->assertDontSee('Sawah Lama')
                ->assertViewHas('groups', fn ($groups) => $groups->get('Panjaratan')->count() === 2);
        }
    }

    public function test_panjaratan_normalization_keeps_other_service_areas(): void
    {
        $owner = User::factory()->create(['peran' => User::ROLE_FARMER, 'desa' => 'Kramat']);
        $land = Lahan::factory()->create(['petani_id' => $owner->id, 'desa' => 'Penjaratan']);
        $migration = require database_path('migrations/2026_12_24_235959_normalisasi_panjaratan.php');
        $migration->up();

        $this->assertSame('Panjaratan', $land->fresh()->desa);
        $this->assertSame('Kramat', $owner->fresh()->desa);
    }

    public function test_local_boundaries_match_verified_villages(): void
    {
        $data = json_decode(file_get_contents(public_path('batas-pelaihari.geojson')), true, flags: JSON_THROW_ON_ERROR);
        $this->assertEqualsCanonicalizing(['Panggung Baru', 'Panjaratan', 'Tungkaran'], collect($data['features'])->pluck('properties.WADMKD')->all());
        $panggung = collect($data['features'])->firstWhere('properties.wilayah_layanan', 'Panggung');
        $this->assertSame('63.01.03.2020', $panggung['properties']['KDEPUM']);
        $this->assertContains('Panggung', config('farmer.villages'));
        foreach ($data['features'] as $feature) {
            $this->assertSame('Pelaihari', $feature['properties']['WADMKC']);
            $this->assertNotEmpty($feature['geometry']['coordinates']);
        }
    }

    public function test_other_roles_cannot_view_either_map(): void
    {
        foreach ([User::ROLE_FARMER, User::ROLE_OPERATOR, User::ROLE_HELPER] as $role) {
            $this->actingAs(User::factory()->create(['peran' => $role, 'aktif' => true]));
            $this->get(route('admin.regions.index'))->assertForbidden();
            $this->get(route('supervisor.regions.index'))->assertForbidden();
        }
    }
}
