<?php

use App\Http\Middleware\UseAreaSessionCookie;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(UseAreaSessionCookie::class);

        // TLS ends at Railway's proxy; trust it so generated URLs use https.
        $middleware->trustProxies(at: '*');

        $middleware->redirectGuestsTo(
            fn (Request $request): string => $request->is('admin/*')
                ? route('admin.login')
                : ($request->is('pengawas/*')
                    ? route('supervisor.login')
                    : (Route::has('login') ? route('login') : route('register')))
        );
        $middleware->preventRequestForgery(except: [
            'webhooks/whatsapp/fonnte/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
