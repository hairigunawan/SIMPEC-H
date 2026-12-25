<?php

namespace Database\Factories;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ActivityLog>
 */
class ActivityLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pengguna_id' => User::factory(),
            'aksi' => fake()->randomElement([
                ActivityLog::ACTION_CREATED,
                ActivityLog::ACTION_UPDATED,
                ActivityLog::ACTION_DELETED,
            ]),
            'tipe_subjek' => null,
            'id_subjek' => null,
            'label_subjek' => null,
            'deskripsi' => fake()->sentence(4),
            'perubahan' => null,
            'alamat_ip' => fake()->ipv4(),
        ];
    }
}
