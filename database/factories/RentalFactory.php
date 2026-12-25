<?php

namespace Database\Factories;

use App\Models\Machine;
use App\Models\Rental;
use App\Models\User;
use App\Models\VillageTariff;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Rental>
 */
class RentalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'petani_id' => User::factory()->state(['peran' => User::ROLE_FARMER]),
            'tarif_desa_id' => VillageTariff::factory(),
            'pengawas_id' => User::factory()->state(['peran' => User::ROLE_SUPERVISOR]),
            'operator_id' => User::factory()->state(['peran' => User::ROLE_OPERATOR]),
            'pembantu_id' => User::factory()->state(['peran' => User::ROLE_HELPER]),
            'alat_id' => Machine::factory(),
            'dibuat_oleh' => User::factory()->state(['peran' => User::ROLE_ADMIN]),
            'desa' => 'Panjaratan',
            'tanggal_panen' => Carbon::today()->toDateString(),
            'jumlah_karung' => 20,
            'harga_per_karung' => 25000,
            'total_biaya' => 500000,
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
            'status' => Rental::STATUS_ACTIVE,
            'dibayar_oleh' => null,
            'dibayar_pada' => null,
            'selesai_pada' => null,
            'bukti_foto' => null,
            'catatan' => null,
        ];
    }
}
