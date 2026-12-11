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
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR, 'is_active' => true]);

        $this->actingAs($supervisor)
            ->post(route('supervisor.staff.store'), [
                'nama_lengkap' => 'Operator Baru',
                'role' => User::ROLE_OPERATOR,
                'email' => 'operator.baru@example.test',
                'no_hp' => '6281111111111',
                'password' => 'rahasia123',
            ])
            ->assertRedirect();

        $this->actingAs($supervisor)
            ->post(route('supervisor.staff.store'), [
                'nama_lengkap' => 'Pengarungan Baru',
                'role' => User::ROLE_HELPER,
                'email' => 'pengarungan.baru@example.test',
                'no_hp' => '6282222222222',
                'password' => 'rahasia123',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 'operator.baru@example.test',
            'role' => User::ROLE_OPERATOR,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'pengarungan.baru@example.test',
            'role' => User::ROLE_HELPER,
            'is_active' => true,
        ]);
    }

    public function test_supervisor_cannot_create_privileged_roles(): void
    {
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR, 'is_active' => true]);

        $this->actingAs($supervisor)
            ->post(route('supervisor.staff.store'), [
                'nama_lengkap' => 'Admin Palsu',
                'role' => User::ROLE_ADMIN,
                'email' => 'admin.palsu@example.test',
                'no_hp' => '6283333333333',
                'password' => 'rahasia123',
            ])
            ->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'admin.palsu@example.test']);
    }

    public function test_supervisor_can_update_staff_and_toggle_status(): void
    {
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR, 'is_active' => true]);
        $operator = User::factory()->create([
            'role' => User::ROLE_OPERATOR,
            'email' => 'operator.lama@example.test',
            'is_active' => true,
        ]);

        $this->actingAs($supervisor)
            ->put(route('supervisor.staff.update', $operator), [
                'nama_lengkap' => 'Operator Diperbarui',
                'role' => User::ROLE_HELPER,
                'email' => 'operator.baru@example.test',
                'no_hp' => '6284444444444',
            ])
            ->assertRedirect();

        $operator->refresh();
        $this->assertSame('Operator Diperbarui', $operator->nama_lengkap);
        $this->assertSame(User::ROLE_HELPER, $operator->role);

        $this->actingAs($supervisor)
            ->patch(route('supervisor.staff.status', $operator))
            ->assertRedirect();

        $this->assertFalse($operator->refresh()->is_active);
    }

    public function test_supervisor_cannot_manage_non_staff_accounts(): void
    {
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR, 'is_active' => true]);
        $farmer = User::factory()->create(['role' => User::ROLE_FARMER]);

        $this->actingAs($supervisor)
            ->patch(route('supervisor.staff.status', $farmer))
            ->assertNotFound();

        $this->assertTrue($farmer->refresh()->is_active);
    }

    public function test_admin_cannot_manage_staff(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
        User::factory()->create(['role' => User::ROLE_OPERATOR]);

        $this->actingAs($admin)
            ->post(route('supervisor.staff.store'), [
                'nama_lengkap' => 'Tidak Boleh',
                'role' => User::ROLE_OPERATOR,
                'email' => 'tidak.boleh@example.test',
                'no_hp' => '6285555555555',
                'password' => 'rahasia123',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'tidak.boleh@example.test']);
    }

    public function test_guest_cannot_manage_staff(): void
    {
        $this->post(route('supervisor.staff.store'), [])->assertRedirect(route('supervisor.login'));
    }
}
