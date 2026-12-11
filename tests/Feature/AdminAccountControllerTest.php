<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccountControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_creates_farmer_with_map_coordinates(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($admin)->post(route('admin.accounts.store'), [
            'nama_lengkap' => 'Petani Peta',
            'account_mode' => 'farmer',
            'role' => User::ROLE_FARMER,
            'email' => null,
            'no_hp' => '6281234567890',
            'nik' => '1234567890123456',
            'desa' => 'Penjaratan',
            'latitude' => '-3.76595003',
            'longitude' => '114.6955115',
            'password' => 'farmer-test-password',
        ]);

        $response->assertRedirect(route('admin.accounts.index', ['group' => 'farmers']));

        $farmer = User::query()->where('no_hp', '6281234567890')->firstOrFail();

        $this->assertModelExists($farmer);
        $this->assertSame('-3.76595003', $farmer->latitude);
        $this->assertSame('114.69551150', $farmer->longitude);
        $this->assertTrue(Hash::check('farmer-test-password', $farmer->password));
    }

    public function test_admin_cannot_save_coordinates_outside_geographic_bounds(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->from(route('admin.accounts.create'))
            ->post(route('admin.accounts.store'), [
                'nama_lengkap' => 'Petani Tanpa Koordinat',
                'account_mode' => 'farmer',
                'role' => User::ROLE_FARMER,
                'no_hp' => '6281234567891',
                'nik' => '1234567890123457',
                'desa' => 'Penjaratan',
                'latitude' => '91',
                'longitude' => '114.1234567',
                'password' => 'farmer-test-password',
            ])
            ->assertRedirect(route('admin.accounts.create'))
            ->assertSessionHasErrors('latitude');

        $this->assertDatabaseMissing('users', ['no_hp' => '6281234567891']);
    }

    public function test_operator_cannot_manage_accounts(): void
    {
        $operator = User::factory()->create(['role' => User::ROLE_OPERATOR]);

        $this->actingAs($operator)
            ->get(route('admin.accounts.index'))
            ->assertForbidden();
    }

    public function test_admin_account_list_can_be_filtered_to_a_managed_role(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        User::factory()->create([
            'role' => User::ROLE_FARMER,
            'nama_lengkap' => 'Petani Tampil',
        ]);
        User::factory()->create([
            'role' => User::ROLE_OPERATOR,
            'nama_lengkap' => 'Operator Tampil',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.accounts.index'))
            ->assertOk()
            ->assertSee('Petani Tampil')
            ->assertSee('Operator Tampil');
    }

    public function test_admin_account_list_can_be_filtered_to_staff_or_farmers(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        User::factory()->create([
            'role' => User::ROLE_FARMER,
            'nama_lengkap' => 'Petani Tampil',
        ]);
        User::factory()->create([
            'role' => User::ROLE_OPERATOR,
            'nama_lengkap' => 'Operator Tampil',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.accounts.index', ['group' => 'staff']))
            ->assertOk()
            ->assertSee('Operator Tampil')
            ->assertDontSee('Petani Tampil');

        $this->get(route('admin.accounts.index', ['group' => 'farmers']))
            ->assertOk()
            ->assertSee('Petani Tampil')
            ->assertDontSee('Operator Tampil');
    }

    public function test_farmer_list_shows_farmer_cta_and_farmer_only_create_form(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.accounts.index', ['group' => 'farmers']))
            ->assertOk()
            ->assertSee('Tambah akun petani')
            ->assertSee(route('admin.accounts.create', ['group' => 'farmers']), false);

        $this->get(route('admin.accounts.create', ['group' => 'farmers']))
            ->assertOk()
            ->assertSee('Tambah akun petani')
            ->assertSee('NIK')
            ->assertSee('Desa')
            ->assertDontSee('Peran')
            ->assertDontSee('Email');
    }

    public function test_staff_create_form_does_not_show_farmer_profile_fields(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.accounts.create', ['group' => 'staff']))
            ->assertOk()
            ->assertSee('Tambah akun staf')
            ->assertSee('Peran')
            ->assertSee('Email')
            ->assertDontSee('NIK')
            ->assertDontSee('Profil petani');
    }
}
