<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminRegionControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_map_shows_only_farmers_with_coordinates_and_village_counts_include_unmapped_farmers(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        User::factory()->create([
            'role' => User::ROLE_FARMER,
            'nama_lengkap' => 'Petani Aktif',
            'desa' => 'Penjaratan',
            'is_active' => true,
            'latitude' => '-3.1234567',
            'longitude' => '114.1234567',
        ]);
        User::factory()->create([
            'role' => User::ROLE_FARMER,
            'nama_lengkap' => 'Petani Diblokir',
            'desa' => 'Penjaratan',
            'is_active' => false,
            'latitude' => '-3.2234567',
            'longitude' => '114.2234567',
        ]);
        User::factory()->create([
            'role' => User::ROLE_FARMER,
            'nama_lengkap' => 'Petani Belum Dipetakan',
            'desa' => 'Penjaratan',
            'latitude' => null,
            'longitude' => null,
        ]);
        User::factory()->create([
            'role' => User::ROLE_OPERATOR,
            'nama_lengkap' => 'Operator Bukan Petani',
            'latitude' => '-3.3234567',
            'longitude' => '114.3234567',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.regions.index'))
            ->assertOk()
            ->assertSee('Petani Aktif')
            ->assertSee('Petani Diblokir')
            ->assertDontSee('Petani Belum Dipetakan')
            ->assertDontSee('Operator Bukan Petani')
            ->assertSee('2 akun memiliki koordinat');
    }
}
