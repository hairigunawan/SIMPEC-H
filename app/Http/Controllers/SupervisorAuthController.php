<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SupervisorAuthController extends Controller
{
    public function create(): View
    {
        return view('auth.supervisor-login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:254'],
            'password' => ['required', 'string'],
        ]);

        $supervisor = User::query()
            ->where('email', Str::lower($validated['email']))
            ->where('role', User::ROLE_SUPERVISOR)
            ->where('is_active', true)
            ->first();

        if (! $supervisor || ! Hash::check($validated['password'], $supervisor->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password pengawas tidak cocok.'],
            ]);
        }

        Auth::guard()->login($supervisor, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('supervisor.payments.index'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('supervisor.login');
    }
}
