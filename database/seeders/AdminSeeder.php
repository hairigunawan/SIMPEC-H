<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('simpec.admin.name');
        $email = config('simpec.admin.email');
        $password = config('simpec.admin.password');

        if (
            ! is_string($name)
            || trim($name) === ''
            || ! is_string($email)
            || filter_var($email, FILTER_VALIDATE_EMAIL) === false
            || ! is_string($password)
            || mb_strlen($password) < 12
        ) {
            throw new InvalidArgumentException(
                'Set SIMPEC_ADMIN_NAME, SIMPEC_ADMIN_EMAIL, and a SIMPEC_ADMIN_PASSWORD of at least 12 characters in .env before seeding.'
            );
        }

        $email = Str::lower(trim($email));
        $admin = User::query()->firstOrCreate(
            ['email' => $email],
            [
                'nama_lengkap' => trim($name),
                'email_verified_at' => now(),
                'password' => $password,
                'role' => 'admin',
                'is_active' => true,
            ],
        );

        if ($admin->role !== 'admin') {
            throw new RuntimeException(
                'SIMPEC_ADMIN_EMAIL already belongs to a non-admin account. Configure a different admin email.'
            );
        }
    }
}
