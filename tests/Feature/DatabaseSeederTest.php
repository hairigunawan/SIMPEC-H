<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_running_database_seeder_twice_keeps_seeded_users_once(): void
    {
        config([
            'simpec.admin.name' => 'Admin SIMPEC-H',
            'simpec.admin.email' => 'admin@example.test',
            'simpec.admin.password' => 'local-admin-test-password',
        ]);

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('pengguna', 2);
        $this->assertDatabaseHas('pengguna', [
            'email' => 'test@example.com',
            'nama_lengkap' => 'Test User',
        ]);
        $this->assertDatabaseHas('pengguna', [
            'email' => 'admin@example.test',
            'nama_lengkap' => 'Admin SIMPEC-H',
            'peran' => 'admin',
        ]);
        $this->assertTrue(Hash::check(
            'local-admin-test-password',
            User::query()->where('email', 'admin@example.test')->firstOrFail()->password,
        ));
    }
}
