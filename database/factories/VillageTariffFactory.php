<?php

namespace Database\Factories;

use App\Models\VillageTariff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VillageTariff>
 */
class VillageTariffFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'desa' => fake()->randomElement(config('farmer.villages')),
            'harga_per_karung' => fake()->numberBetween(10000, 50000),
            'bagian_pengawas' => fake()->numberBetween(1000, 3000),
            'bagian_operator' => fake()->numberBetween(3000, 6000),
            'bagian_pembantu' => fake()->numberBetween(2000, 5000),
            'berlaku_mulai' => fake()->unique()->dateTimeBetween('-5 years', 'today')->format('Y-m-d'),
            'dibuat_oleh' => null,
        ];
    }
}
