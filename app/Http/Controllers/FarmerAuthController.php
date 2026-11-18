<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class FarmerAuthController extends Controller
{
    public function create(): View
    {
        return view('auth.farmer-login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_hp' => ['required', 'string', 'min:10'],
            'password' => ['required', 'string'],
        ], [
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_hp.min' => 'Nomor WhatsApp minimal 10 digit.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::query()
            ->where('no_hp', $this->normalizePhone($validated['no_hp']))
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password) || ! $user->is_active) {
            throw ValidationException::withMessages([
                'no_hp' => ['Nomor WhatsApp atau password salah.'],
            ]);
        }

        Auth::guard()->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? $phone;

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (! str_starts_with($digits, '62')) {
            $digits = '62'.$digits;
        }

        return $digits;
    }
}
