<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreFarmerRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phone = $this->input('no_hp');

        if (! is_string($phone) || preg_match('/^\+?[0-9\s().-]+$/', $phone) !== 1) {
            return;
        }

        $digits = preg_replace('/\D+/', '', $phone);

        if (! str_starts_with($phone, '+')) {
            if (str_starts_with($digits, '00')) {
                $digits = substr($digits, 2);
            }

            if (str_starts_with($digits, '0')) {
                $digits = '62'.substr($digits, 1);
            } elseif (! str_starts_with($digits, '62')) {
                $digits = '62'.$digits;
            }
        }

        $this->merge(['no_hp' => $digits]);
    }

    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'regex:/^\d{16}$/', Rule::unique('pengguna', 'nik')],
            'no_hp' => ['required', 'string', 'regex:/^\d{10,15}$/', Rule::unique('pengguna', 'no_hp')],
            'desa' => ['required', 'string', Rule::in(config('farmer.villages'))],
            'alamat' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'otp_consent' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.regex' => 'NIK harus terdiri dari tepat 16 digit.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_hp.regex' => 'Nomor WhatsApp harus berisi 10 sampai 15 digit.',
            'no_hp.unique' => 'Nomor WhatsApp sudah terdaftar.',
            'desa.required' => 'Desa wajib dipilih.',
            'desa.in' => 'Desa yang dipilih tidak tersedia.',
            'alamat.max' => 'Alamat maksimal 255 karakter.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password' => 'Password minimal 8 karakter dan harus mengandung huruf serta angka.',
            'otp_consent.accepted' => 'Persetujuan pengiriman OTP melalui WhatsApp wajib diberikan.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama_lengkap' => 'nama lengkap',
            'nik' => 'NIK',
            'no_hp' => 'nomor WhatsApp',
            'desa' => 'desa',
            'alamat' => 'alamat',
            'password' => 'password',
        ];
    }
}
