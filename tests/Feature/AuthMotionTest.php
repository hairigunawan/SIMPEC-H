<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AuthMotionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_public_auth_forms_expose_the_shared_motion_hooks(): void
    {
        foreach (['login', 'admin.login', 'supervisor.login', 'register', 'password.request'] as $route) {
            $page = $this->get(route($route))->assertOk();
            $page->assertSee('data-auth-page="'.$route.'"', false);
            foreach (['container', 'logo', 'heading', 'description', 'field', 'button', 'links'] as $hook) {
                $page->assertSee('data-auth-'.$hook);
            }
        }
    }

    public function test_login_only_displays_success_feedback_from_the_session(): void
    {
        $this->get(route('login'))->assertOk()
            ->assertDontSee('<div data-auth-success', false)
            ->assertSee('type="password"', false)
            ->assertSee('data-password-toggle');

        $this->withSession(['status' => 'Password berhasil diubah.'])
            ->get(route('login'))->assertOk()
            ->assertSee('<div data-auth-success', false)
            ->assertSee('Password berhasil diubah.');
    }

    public function test_login_associates_validation_feedback_with_phone_field(): void
    {
        $this->followingRedirects()->from(route('login'))->post(route('login.store'), [])->assertOk()
            ->assertSee('id="auth-error-no_hp"', false)
            ->assertSee('aria-describedby="auth-error-no_hp"', false)
            ->assertSee('aria-invalid="true"', false);
    }
}
