<?php

namespace App\Providers;

use App\Models\HarvestRequest;
use App\Models\Machine;
use App\Models\MachineExpense;
use App\Models\Rental;
use App\Models\User;
use App\Models\VillageTariff;
use App\Observers\ActivityLogObserver;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        Gate::define('access-admin', fn (User $user): bool => $user->role === User::ROLE_ADMIN && $user->is_active);
        Gate::define('access-supervisor', fn (User $user): bool => $user->role === User::ROLE_SUPERVISOR && $user->is_active);

        User::observe(ActivityLogObserver::class);
        Machine::observe(ActivityLogObserver::class);
        VillageTariff::observe(ActivityLogObserver::class);
        Rental::observe(ActivityLogObserver::class);
        HarvestRequest::observe(ActivityLogObserver::class);
        MachineExpense::observe(ActivityLogObserver::class);

        RateLimiter::for('admin-login', function (Request $request): array {
            $email = $request->input('email');
            $emailKey = is_string($email) ? Str::lower($email) : '';

            return [
                Limit::perMinute(5)->by('admin-login|'.$emailKey.'|'.$request->ip()),
                Limit::perMinute(20)->by('admin-login-ip|'.$request->ip()),
            ];
        });

        RateLimiter::for('supervisor-login', function (Request $request): array {
            $email = $request->input('email');
            $emailKey = is_string($email) ? Str::lower($email) : '';

            return [
                Limit::perMinute(5)->by('supervisor-login|'.$emailKey.'|'.$request->ip()),
                Limit::perMinute(20)->by('supervisor-login-ip|'.$request->ip()),
            ];
        });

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
