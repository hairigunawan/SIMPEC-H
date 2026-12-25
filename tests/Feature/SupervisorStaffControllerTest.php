<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SupervisorStaffControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_supervisor_can_add_operator_and_helper(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);

        $this->actingAs($supervisor)
            ->post(route('supervisor.staff.store'), [
                'nama_lengkap' => 'Operator Baru',
                'peran' => User::ROLE_OPERATOR,
                'email' => 'operator.baru@example.test',
                'no_hp' => '6281111111111',
                'password' => 'rahasia123',
            ])
            ->assertRedirect();

        $this->actingAs($supervisor)
            ->post(route('supervisor.staff.store'), [
                'nama_lengkap' => 'Pengarungan Baru',
                'peran' => User::ROLE_HELPER,
                'email' => 'pengarungan.baru@example.test',
                'no_hp' => '6282222222222',
                'password' => 'rahasia123',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('pengguna', [
            'email' => 'operator.baru@example.test',
            'peran' => User::ROLE_OPERATOR,
            'aktif' => true,
        ]);
        $this->assertDatabaseHas('pengguna', [
            'email' => 'pengarungan.baru@example.test',
            'peran' => User::ROLE_HELPER,
            'aktif' => true,
        ]);
    }

    public function test_supervisor_cannot_create_privileged_roles(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);

        $this->actingAs($supervisor)
            ->post(route('supervisor.staff.store'), [
                'nama_lengkap' => 'Admin Palsu',
                'peran' => User::ROLE_ADMIN,
                'email' => 'admin.palsu@example.test',
                'no_hp' => '6283333333333',
                'password' => 'rahasia123',
            ])
            ->assertSessionHasErrors('peran');

        $this->assertDatabaseMissing('pengguna', ['email' => 'admin.palsu@example.test']);
    }

    public function test_supervisor_can_update_staff_and_toggle_status(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $operator = User::factory()->create([
            'peran' => User::ROLE_OPERATOR,
            'email' => 'operator.lama@example.test',
            'aktif' => true,
        ]);

        $this->actingAs($supervisor)
            ->put(route('supervisor.staff.update', $operator), [
                'nama_lengkap' => 'Operator Diperbarui',
                'peran' => User::ROLE_HELPER,
                'email' => 'operator.baru@example.test',
                'no_hp' => '6284444444444',
            ])
            ->assertRedirect();

        $operator->refresh();
        $this->assertSame('Operator Diperbarui', $operator->nama_lengkap);
        $this->assertSame(User::ROLE_HELPER, $operator->peran);

        $this->actingAs($supervisor)
            ->patch(route('supervisor.staff.status', $operator))
            ->assertRedirect();

        $this->assertFalse($operator->refresh()->aktif);
    }

    public function test_supervisor_cannot_manage_non_staff_accounts(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER]);

        $this->actingAs($supervisor)
            ->patch(route('supervisor.staff.status', $farmer))
            ->assertNotFound();

        $this->assertTrue($farmer->refresh()->aktif);
    }

    public function test_admin_cannot_manage_staff(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN, 'aktif' => true]);
        User::factory()->create(['peran' => User::ROLE_OPERATOR]);

        $this->actingAs($admin)
            ->post(route('supervisor.staff.store'), [
                'nama_lengkap' => 'Tidak Boleh',
                'peran' => User::ROLE_OPERATOR,
                'email' => 'tidak.boleh@example.test',
                'no_hp' => '6285555555555',
                'password' => 'rahasia123',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('pengguna', ['email' => 'tidak.boleh@example.test']);
    }

    public function test_guest_cannot_manage_staff(): void
    {
        $this->post(route('supervisor.staff.store'), [])->assertRedirect(route('supervisor.login'));
    }

    public function test_staff_index_shows_single_table_with_create_and_detail_dialogs(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $operator = User::factory()->create([
            'peran' => User::ROLE_OPERATOR,
            'nama_lengkap' => 'Operator Tabel',
            'aktif' => true,
        ]);
        $helper = User::factory()->create([
            'peran' => User::ROLE_HELPER,
            'nama_lengkap' => 'Pembantu Tabel',
            'aktif' => false,
        ]);

        $this->actingAs($supervisor)
            ->get(route('supervisor.staff.index'))
            ->assertOk()
            ->assertSee('Data Staf Alat')
            ->assertSee('Operator Tabel')
            ->assertSee('Pembantu Tabel')
            ->assertSee('Pembantu')
            ->assertSee('staff-create-dialog', false)
            ->assertSee('staff-detail-'.$operator->id, false)
            ->assertSee('staff-detail-'.$helper->id, false)
            ->assertSee('edit-staff-'.$operator->id, false)
            ->assertSee('deactivate-staff-'.$operator->id, false)
            ->assertDontSee('tambah-staf-title', false);
    }
}
