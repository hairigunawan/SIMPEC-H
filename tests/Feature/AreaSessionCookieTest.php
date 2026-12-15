<?php

namespace Tests\Feature;

use App\Http\Middleware\UseAreaSessionCookie;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AreaSessionCookieTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_area_uses_its_own_session_cookie(): void
    {
        $base = config('session.cookie');

        $response = $this->get(route('admin.login'));

        $response->assertOk();
        $this->assertSetCookie($response, $base.'-admin');
    }

    public function test_supervisor_area_uses_its_own_session_cookie(): void
    {
        $base = config('session.cookie');

        $response = $this->get(route('supervisor.login'));

        $response->assertOk();
        $this->assertSetCookie($response, $base.'-pengawas');
    }

    public function test_farmer_area_keeps_the_default_session_cookie(): void
    {
        $base = config('session.cookie');

        $response = $this->get(route('landing'));

        $response->assertOk();
        $this->assertSetCookie($response, $base);
    }

    public function test_middleware_switches_the_cookie_name_based_on_the_path(): void
    {
        config(['session.cookie' => 'simpec-session']);

        $middleware = new UseAreaSessionCookie;

        foreach ([
            ['admin/dashboard', 'simpec-session-admin'],
            ['pengawas/dashboard', 'simpec-session-pengawas'],
            ['dashboard', 'simpec-session'],
        ] as [$path, $expected]) {
            $middleware->handle(Request::create('/'.$path), function () use ($expected): Response {
                $this->assertSame($expected, config('session.cookie'));

                return response('ok');
            });
        }
    }

    private function assertSetCookie(TestResponse $response, string $name): void
    {
        $names = array_map(
            fn ($cookie) => $cookie->getName(),
            $response->headers->getCookies()
        );

        $this->assertContains($name, $names, "Cookie [{$name}] tidak dikirim pada respons.");
    }
}
