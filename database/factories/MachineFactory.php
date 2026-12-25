<?php

namespace Database\Factories;

use App\Models\Machine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Machine>
 */
class MachineFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode_unit' => fake()->unique()->bothify('MCH-####'),
            'nama' => fake()->randomElement(['Combine Harvester A', 'Combine Harvester B']),
            'model' => fake()->optional()->word(),
            'status' => Machine::STATUS_AVAILABLE,
            'catatan' => fake()->optional()->sentence(),
        ];
    }
}
