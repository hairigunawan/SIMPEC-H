<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\FonnteWhatsAppApi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rules\Password;
use RuntimeException;

class FarmerPasswordResetController extends Controller
{
    public function __construct(private FonnteWhatsAppApi $whatsApp) {}

    public function create(): View
    {
        return view('auth.farmer-password-request');
    }

    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'no_hp' => ['required', 'string', 'min:10', 'max:14'],
        ], [
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_hp.min' => 'Nomor WhatsApp minimal 10 digit.',
            'no_hp.max' => 'Nomor WhatsApp maksimal 14 karakter.',
        ]);

        $user = User::query()
            ->where('no_hp', $this->normalizePhone($validated['no_hp']))
            ->where('aktif', true)
            ->first();

        $token = bin2hex(random_bytes(32));
        $relativeUrl = URL::signedRoute(
            'password.reset',
            ['token' => $token],
            absolute: false,
        );
        $resetUrl = rtrim((string) config('app.url'), '/').$relativeUrl;

        if ($user !== null) {
            $otp = (string) random_int(100000, 999999);
            $expiresAt = now()->addMinutes(10);

            DB::table('tantangan_reset_password')->updateOrInsert(
                ['pengguna_id' => $user->getKey()],
                [
                    'hash_token' => hash('sha256', $token),
                    'hash_otp' => Hash::make($otp),
                    'percobaan' => 0,
                    'kedaluwarsa_pada' => $expiresAt,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );

            try {
                $this->whatsApp->sendPasswordReset($user->no_hp, $otp, $resetUrl);
            } catch (ConnectionException|RuntimeException $exception) {
                DB::table('tantangan_reset_password')
                    ->where('pengguna_id', $user->getKey())
                    ->where('hash_token', hash('sha256', $token))
                    ->delete();

                Log::error('Fonnte API could not send a farmer password reset link.', [
                    'exception' => $exception::class,
                    'reason' => $exception->getMessage(),
                ]);
            }
        }

        return redirect()->to($relativeUrl)->with(
            'status',
            'Jika nomor WhatsApp terdaftar, kode OTP akan dikirim. Masukkan kode tersebut di bawah ini untuk melanjutkan.',
        );
    }

    public function show(string $token): View
    {
        return view('auth.farmer-password-reset');
    }

    public function update(Request $request, string $token): RedirectResponse
    {
        $validated = $request->validate([
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus terdiri dari 6 digit.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password' => 'Password minimal 8 karakter dan harus mengandung huruf serta angka.',
        ]);

        $result = DB::transaction(function () use ($token, $validated): string {
            $challenge = DB::table('tantangan_reset_password')
                ->where('hash_token', hash('sha256', $token))
                ->lockForUpdate()
                ->first();

            if ($challenge === null || now()->greaterThanOrEqualTo($challenge->kedaluwarsa_pada) || $challenge->percobaan >= 3) {
                return 'invalid';
            }

            if (! Hash::check($validated['otp'], $challenge->hash_otp)) {
                $percobaan = $challenge->percobaan + 1;

                if ($percobaan >= 3) {
                    DB::table('tantangan_reset_password')->where('id', $challenge->id)->delete();
                } else {
                    DB::table('tantangan_reset_password')
                        ->where('id', $challenge->id)
                        ->update(['percobaan' => $percobaan, 'updated_at' => now()]);
                }

                return 'invalid';
            }

            $user = User::query()
                ->whereKey($challenge->pengguna_id)
                ->where('aktif', true)
                ->lockForUpdate()
                ->first();

            if ($user === null) {
                DB::table('tantangan_reset_password')->where('id', $challenge->id)->delete();

                return 'invalid';
            }

            $user->forceFill(['password' => $validated['password']])->save();
            DB::table('tantangan_reset_password')->where('id', $challenge->id)->delete();

            return 'updated';
        });

        if ($result !== 'updated') {
            return redirect()->to($request->fullUrl())
                ->withErrors(['otp' => 'Kode OTP atau tautan tidak valid. Minta tautan ubah password yang baru.']);
        }

        return redirect()->route('login')->with('status', 'Password berhasil diubah. Silakan masuk dengan password baru.');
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
