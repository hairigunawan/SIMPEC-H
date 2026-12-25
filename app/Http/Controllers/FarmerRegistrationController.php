<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFarmerRegistrationRequest;
use App\Models\User;
use App\Services\FonnteWhatsAppApi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class FarmerRegistrationController extends Controller
{
    private const PENDING_REGISTRATION = 'farmer_registration_pending';

    public function __construct(private FonnteWhatsAppApi $whatsApp) {}

    public function create(Request $request): View
    {
        $phone = $request->query('no_hp');

        return view('auth.farmer-register', [
            'villages' => config('farmer.villages'),
            'phone' => is_string($phone) ? $phone : '',
        ]);
    }

    public function store(StoreFarmerRegistrationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $otp = (string) random_int(100000, 999999);
        $coordinates = config('farmer.village_coordinates.'.$data['desa']);

        $deliveryFailure = $this->deliverOtp($request, $data['no_hp'], $otp, 'no_hp');

        if ($deliveryFailure !== null) {
            return $deliveryFailure;
        }

        $this->storePendingRegistration($request, [
            'nama_lengkap' => $data['nama_lengkap'],
            'nik' => $data['nik'],
            'no_hp' => $data['no_hp'],
            'desa' => $data['desa'],
            'alamat' => $data['alamat'] ?? null,
            'lintang' => is_array($coordinates) ? $coordinates['lintang'] : null,
            'bujur' => is_array($coordinates) ? $coordinates['bujur'] : null,
            'password' => $data['password'],
            'otp_hash' => Hash::make($otp),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5)->timestamp,
            'resend_available_at' => now()->addSeconds(60)->timestamp,
        ]);

        return redirect()->route('register.otp')
            ->with('status', 'Kode verifikasi telah dikirim ke WhatsApp Anda.');
    }

    public function showOtp(Request $request): View|RedirectResponse
    {
        $pending = $this->pendingRegistration($request);

        if ($pending === null) {
            return redirect()->route('register')
                ->withErrors(['no_hp' => 'Silakan isi formulir pendaftaran terlebih dahulu.']);
        }

        return view('auth.farmer-otp', [
            'phoneSuffix' => substr($pending['no_hp'], -4),
            'resendWaitSeconds' => max(0, $pending['resend_available_at'] - now()->timestamp),
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $pending = $this->pendingRegistration($request);

        if ($pending === null) {
            return redirect()->route('register')
                ->withErrors(['no_hp' => 'Silakan isi formulir pendaftaran terlebih dahulu.']);
        }

        $validated = $request->validate(
            ['otp' => ['required', 'digits:6']],
            [
                'otp.required' => 'Kode OTP wajib diisi.',
                'otp.digits' => 'Kode OTP harus terdiri dari 6 digit.',
            ],
        );

        if ($pending['expires_at'] <= now()->timestamp) {
            return redirect()->route('register.otp')
                ->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Minta kode baru.']);
        }

        if ($pending['attempts'] >= 3) {
            return redirect()->route('register.otp')
                ->withErrors(['otp' => 'Batas 3 kali percobaan tercapai. Minta kode OTP baru.']);
        }

        if (! Hash::check($validated['otp'], $pending['otp_hash'])) {
            $pending['attempts']++;
            $this->storePendingRegistration($request, $pending);

            $message = $pending['attempts'] >= 3
                ? 'Kode OTP salah. Batas 3 kali percobaan tercapai; minta kode baru.'
                : 'Kode OTP salah. Silakan periksa kembali.';

            return redirect()->route('register.otp')->withErrors(['otp' => $message]);
        }

        $user = DB::transaction(fn (): User => User::create([
            'nama_lengkap' => $pending['nama_lengkap'],
            'nik' => $pending['nik'],
            'no_hp' => $pending['no_hp'],
            'desa' => $pending['desa'],
            'alamat' => $pending['alamat'] ?? null,
            'lintang' => $pending['lintang'] ?? null,
            'bujur' => $pending['bujur'] ?? null,
            'password' => $pending['password'],
            'peran' => 'petani',
            'aktif' => true,
            'no_hp_terverifikasi_pada' => now(),
            'persetujuan_otp_wa_pada' => now(),
        ]));

        $request->session()->forget(self::PENDING_REGISTRATION);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', 'Registrasi berhasil. Selamat datang!');
    }

    public function resend(Request $request): RedirectResponse
    {
        $pending = $this->pendingRegistration($request);

        if ($pending === null) {
            return redirect()->route('register')
                ->withErrors(['no_hp' => 'Silakan isi formulir pendaftaran terlebih dahulu.']);
        }

        $remainingSeconds = $pending['resend_available_at'] - now()->timestamp;

        if ($remainingSeconds > 0) {
            return redirect()->route('register.otp')->withErrors([
                'otp' => "Kirim ulang tersedia dalam {$remainingSeconds} detik.",
            ]);
        }

        $otp = (string) random_int(100000, 999999);
        $deliveryFailure = $this->deliverOtp($request, $pending['no_hp'], $otp, 'otp');

        if ($deliveryFailure !== null) {
            return $deliveryFailure;
        }

        $pending['otp_hash'] = Hash::make($otp);
        $pending['attempts'] = 0;
        $pending['expires_at'] = now()->addMinutes(5)->timestamp;
        $pending['resend_available_at'] = now()->addSeconds(60)->timestamp;
        $this->storePendingRegistration($request, $pending);

        return redirect()->route('register.otp')->with('status', 'Kode OTP baru telah dikirim ke WhatsApp Anda.');
    }

    private function deliverOtp(Request $request, string $phone, string $otp, string $errorField): ?RedirectResponse
    {
        try {
            $this->whatsApp->sendRegistrationOtp($phone, $otp);
        } catch (ConnectionException|RuntimeException $exception) {
            Log::error('Fonnte API could not send a farmer registration OTP.', [
                'exception' => $exception::class,
                'reason' => $exception->getMessage(),
            ]);

            if ($errorField === 'otp') {
                return redirect()->route('register.otp')
                    ->withErrors(['otp' => 'OTP belum dapat dikirim. Silakan coba kembali nanti.']);
            }

            return back()
                ->withInput($request->only(['nama_lengkap', 'nik', 'no_hp', 'desa', 'alamat', 'lintang', 'bujur']))
                ->withErrors(['no_hp' => 'OTP belum dapat dikirim. Silakan coba kembali nanti.']);
        }

        return null;
    }

    /**
     * @param array{
     *     nama_lengkap:string,
     *     nik:string,
     *     no_hp:string,
     *     desa:string,
     *     alamat:?string,
     *     lintang:?string,
     *     bujur:?string,
     *     password:string,
     *     otp_hash:string,
     *     attempts:int,
     *     expires_at:int,
     *     resend_available_at:int
     * } $pending
     */
    private function storePendingRegistration(Request $request, array $pending): void
    {
        $request->session()->put(
            self::PENDING_REGISTRATION,
            Crypt::encryptString(json_encode($pending, JSON_THROW_ON_ERROR)),
        );
    }

    /**
     * @return array{
     *     nama_lengkap:string,
     *     nik:string,
     *     no_hp:string,
     *     desa:string,
     *     alamat:?string,
     *     lintang:?string,
     *     bujur:?string,
     *     password:string,
     *     otp_hash:string,
     *     attempts:int,
     *     expires_at:int,
     *     resend_available_at:int
     * }|null
     */
    private function pendingRegistration(Request $request): ?array
    {
        $encrypted = $request->session()->get(self::PENDING_REGISTRATION);

        if (! is_string($encrypted)) {
            return null;
        }

        $pending = json_decode(Crypt::decryptString($encrypted), true, flags: JSON_THROW_ON_ERROR);

        return is_array($pending) ? $pending : null;
    }
}
