<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('farmer-registration', fn (Request $request): Limit => Limit::perMinute(5)
            ->by('farmer-registration|'.$request->ip()));

        RateLimiter::for('farmer-otp-verify', function (Request $request): array {
            return [
                Limit::perMinute(10)->by('farmer-otp-verify|'.$request->session()->getId()),
                Limit::perMinute(30)->by('farmer-otp-verify-ip|'.$request->ip()),
            ];
        });

        RateLimiter::for('farmer-otp-resend', function (Request $request): array {
            return [
                Limit::perMinute(5)->by('farmer-otp-resend|'.$request->session()->getId()),
                Limit::perMinute(20)->by('farmer-otp-resend-ip|'.$request->ip()),
            ];
        });

        RateLimiter::for('farmer-password-reset-request', function (Request $request): array {
            return [
                Limit::perMinute(5)->by('farmer-password-reset-request|'.$request->session()->getId()),
                Limit::perMinute(20)->by('farmer-password-reset-request-ip|'.$request->ip()),
            ];
        });

        RateLimiter::for('farmer-password-reset-update', function (Request $request): array {
            return [
                Limit::perMinute(10)->by('farmer-password-reset-update|'.$request->session()->getId()),
                Limit::perMinute(30)->by('farmer-password-reset-update-ip|'.$request->ip()),
            ];
        });
    }
}
