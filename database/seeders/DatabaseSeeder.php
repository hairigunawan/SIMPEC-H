<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $email = 'test@example.com';
        $attributes = User::factory()->make([
            'nama_lengkap' => 'Test User',
            'email' => $email,
        ])->getAttributes();

        User::query()->firstOrCreate(['email' => $email], $attributes);

        $this->call(AdminSeeder::class);
    }
}
