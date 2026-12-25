<?php

namespace App\Http\Requests;

use App\Models\Lahan;
use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class StoreHarvestRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User
            && $user->peran === User::ROLE_FARMER
            && $user->aktif;
    }

    public function rules(): array
    {
        $farmer = $this->user();

        return [
            'lahan_id' => [
                'required',
                'integer',
                function (string $attribute, mixed $value, Closure $fail) use ($farmer): void {
                    $lahan = Lahan::query()->find($value);

                    if (! $lahan) {
                        $fail('Lahan yang dipilih tidak ditemukan.');

                        return;
                    }

                    if ((int) $lahan->petani_id !== (int) $farmer->id) {
                        $fail('Lahan yang dipilih bukan milik Anda.');

                        return;
                    }

                    if ($lahan->diarsipkan_pada !== null) {
                        $fail('Lahan yang dipilih sudah diarsipkan.');
                    }
                },
            ],
            'tanggal_diinginkan' => ['required', 'date', 'after_or_equal:today'],
            'perkiraan_kg' => ['nullable', 'numeric', 'decimal:0,2', 'gt:0', 'max:1000000'],
            'perkiraan_jumlah_karung' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'lahan_id.required' => 'Lahan wajib dipilih.',
            'lahan_id.integer' => 'Lahan yang dipilih tidak valid.',
            'tanggal_diinginkan.required' => 'Tanggal yang diinginkan wajib diisi.',
            'tanggal_diinginkan.date' => 'Tanggal yang diinginkan tidak valid.',
            'tanggal_diinginkan.after_or_equal' => 'Tanggal yang diinginkan tidak boleh sebelum hari ini.',
            'perkiraan_kg.numeric' => 'Perkiraan hasil panen harus berupa angka.',
            'perkiraan_kg.gt' => 'Perkiraan hasil panen harus lebih dari 0.',
            'perkiraan_jumlah_karung.integer' => 'Perkiraan jumlah karung harus berupa bilangan bulat.',
            'perkiraan_jumlah_karung.min' => 'Perkiraan jumlah karung minimal 1.',
            'catatan.max' => 'Catatan maksimal 2000 karakter.',
        ];
    }
}
