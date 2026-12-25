<?php

namespace Database\Factories;

use App\Models\Machine;
use App\Models\TutupHariKerja;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TutupHariKerja>
 */
class TutupHariKerjaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'alat_id' => Machine::factory(),
            'tanggal' => now()->toDateString(),
            'dicatat_oleh' => User::factory(),
            'liter_bbm' => 25.00,
            'harga_per_liter' => 12000,
            'total_biaya' => 300000,
            'lintang' => fake()->latitude(-90, 90),
            'bujur' => fake()->longitude(-180, 180),
            'jumlah_karung' => 20,
        ];
    }
}
