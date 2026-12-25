<?php

namespace Database\Factories;

use App\Models\Lahan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lahan>
 */
class LahanFactory extends Factory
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
            'nama_lahan' => 'Sawah '.fake()->words(2, true),
            'alamat_patokan' => fake()->address(),
            'desa' => fake()->randomElement(config('farmer.villages')),
            'lintang' => fake()->randomFloat(7, -4, -3),
            'bujur' => fake()->randomFloat(7, 114, 115),
            'luas_hektar' => fake()->randomFloat(2, 0.25, 10),
            'diarsipkan_pada' => null,
        ];
    }
}
