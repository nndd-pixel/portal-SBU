<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Seed the initial administrator account from environment credentials.
     */
    public function run(): void
    {
        $email = config('portal.admin.email');
        $password = config('portal.admin.password');

        if (! is_string($email) || trim($email) === '' || ! is_string($password) || $password === '') {
            throw new RuntimeException(
                'ADMIN_EMAIL dan ADMIN_PASSWORD wajib diisi di .env sebelum menjalankan seeder.'
            );
        }

        User::query()->updateOrCreate(
            ['email' => Str::lower(trim($email))],
            [
                'name' => 'Administrator INSBUD',
                'password' => $password,
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ],
        );
    }
}
