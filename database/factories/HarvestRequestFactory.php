<?php

namespace Database\Factories;

use App\Models\HarvestRequest;
use App\Models\Machine;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HarvestRequest>
 */
class HarvestRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'farmer_id' => User::factory()->state(['role' => User::ROLE_FARMER]),
            'village' => fake()->randomElement(config('farmer.villages')),
            'preferred_date' => now()->addDays(3)->toDateString(),
            'estimated_kg' => 1000,
            'estimated_bag_count' => 20,
            'notes' => fake()->optional()->sentence(),
            'status' => HarvestRequest::STATUS_PENDING,
            'supervisor_id' => null,
            'operator_id' => null,
            'helper_id' => null,
            'machine_id' => null,
            'scheduled_at' => null,
            'agreed_at' => null,
            'decision_notes' => null,
        ];
    }

    public function scheduled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => HarvestRequest::STATUS_SCHEDULED,
            'supervisor_id' => User::factory()->state(['role' => User::ROLE_SUPERVISOR]),
            'operator_id' => User::factory()->state(['role' => User::ROLE_OPERATOR]),
            'helper_id' => User::factory()->state(['role' => User::ROLE_HELPER]),
            'machine_id' => Machine::factory(),
            'scheduled_at' => now()->addDay(),
            'agreed_at' => now(),
        ]);
    }
}
