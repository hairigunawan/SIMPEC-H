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
            'farmer_id' => User::factory()->state(['role' => User::ROLE_FARMER]),
            'village_tariff_id' => VillageTariff::factory(),
            'supervisor_id' => User::factory()->state(['role' => User::ROLE_SUPERVISOR]),
            'operator_id' => User::factory()->state(['role' => User::ROLE_OPERATOR]),
            'helper_id' => User::factory()->state(['role' => User::ROLE_HELPER]),
            'machine_id' => Machine::factory(),
            'created_by' => User::factory()->state(['role' => User::ROLE_ADMIN]),
            'village' => 'Penjaratan',
            'harvest_date' => Carbon::today()->toDateString(),
            'harvest_kg' => 1000,
            'bag_count' => 20,
            'price_per_bag' => 25000,
            'total_amount' => 500000,
            'payment_status' => Rental::PAYMENT_UNPAID,
            'paid_by' => null,
            'paid_at' => null,
            'notes' => null,
        ];
    }
}
