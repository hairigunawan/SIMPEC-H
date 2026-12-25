<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_sign_in_and_open_the_admin_dashboard(): void
    {
        $admin = $this->seedAdmin();

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.test',
            'password' => 'local-admin-test-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Admin SIMPEC-H');
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_farmer_cannot_open_admin_dashboard(): void
    {
        $farmer = User::factory()->create(['peran' => 'petani']);

        $this->actingAs($farmer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_login_is_rate_limited_after_five_failed_attempts_per_minute(): void
    {
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('admin.login.store'), [
                'email' => 'admin@example.test',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.test',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_farmer_credentials_are_rejected_by_admin_login(): void
    {
        User::factory()->create([
            'email' => 'farmer@example.test',
            'password' => 'local-admin-test-password',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'farmer@example.test',
            'password' => 'local-admin-test-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    private function seedAdmin(): User
    {
        config([
            'simpec.admin.name' => 'Admin SIMPEC-H',
            'simpec.admin.email' => 'admin@example.test',
            'simpec.admin.password' => 'local-admin-test-password',
        ]);

        $this->seed(AdminSeeder::class);

        return User::query()->where('email', 'admin@example.test')->firstOrFail();
    }
}
