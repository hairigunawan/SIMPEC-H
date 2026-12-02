<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SupervisorAuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_active_supervisor_can_sign_in_and_open_payment_queue(): void
    {
        $supervisor = User::factory()->create([
            'role' => User::ROLE_SUPERVISOR,
            'email' => 'supervisor@example.test',
            'password' => 'supervisor-test-password',
        ]);

        $this->post(route('supervisor.login.store'), [
            'email' => 'supervisor@example.test',
            'password' => 'supervisor-test-password',
        ])->assertRedirect(route('supervisor.payments.index'));

        $this->assertAuthenticatedAs($supervisor);

        $this->get(route('supervisor.payments.index'))
            ->assertOk()
            ->assertSee('Verifikasi pembayaran');
    }

    public function test_operator_credentials_are_rejected_by_supervisor_login(): void
    {
        User::factory()->create([
            'role' => User::ROLE_OPERATOR,
            'email' => 'operator@example.test',
            'password' => 'operator-test-password',
        ]);

        $this->post(route('supervisor.login.store'), [
            'email' => 'operator@example.test',
            'password' => 'operator-test-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_inactive_supervisor_cannot_sign_in(): void
    {
        User::factory()->create([
            'role' => User::ROLE_SUPERVISOR,
            'email' => 'inactive-supervisor@example.test',
            'password' => 'supervisor-test-password',
            'is_active' => false,
        ]);

        $this->post(route('supervisor.login.store'), [
            'email' => 'inactive-supervisor@example.test',
            'password' => 'supervisor-test-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
