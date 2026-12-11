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
            'village' => fake()->randomElement(config('farmer.villages')),
            'price_per_bag' => fake()->numberBetween(10000, 50000),
            'supervisor_share' => fake()->numberBetween(1000, 3000),
            'operator_share' => fake()->numberBetween(3000, 6000),
            'helper_share' => fake()->numberBetween(2000, 5000),
            'effective_from' => fake()->unique()->dateTimeBetween('-5 years', 'today')->format('Y-m-d'),
            'created_by' => null,
        ];
    }
}
