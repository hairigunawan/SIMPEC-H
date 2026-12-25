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
            'petani_id' => User::factory()->state(['peran' => User::ROLE_FARMER]),
            'desa' => fake()->randomElement(config('farmer.villages')),
            'tanggal_diinginkan' => now()->addDays(3)->toDateString(),
            'perkiraan_kg' => 1000,
            'perkiraan_jumlah_karung' => 20,
            'catatan' => fake()->optional()->sentence(),
            'status' => HarvestRequest::STATUS_PENDING,
            'pengawas_id' => null,
            'operator_id' => null,
            'pembantu_id' => null,
            'alat_id' => null,
            'dijadwalkan_pada' => null,
            'disepakati_pada' => null,
            'catatan_keputusan' => null,
        ];
    }

    public function scheduled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => HarvestRequest::STATUS_SCHEDULED,
            'pengawas_id' => User::factory()->state(['peran' => User::ROLE_SUPERVISOR]),
            'operator_id' => User::factory()->state(['peran' => User::ROLE_OPERATOR]),
            'pembantu_id' => User::factory()->state(['peran' => User::ROLE_HELPER]),
            'alat_id' => Machine::factory(),
            'dijadwalkan_pada' => now()->addDay(),
            'disepakati_pada' => now(),
        ]);
    }
}
