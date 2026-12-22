<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@pontianak.go.id');
        $password = env('ADMIN_PASSWORD');

        if (! is_string($password) || trim($password) === '') {
            throw new RuntimeException('ADMIN_PASSWORD belum diatur pada file .env.');
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrator Satu Data',
                'password' => Hash::make($password),
            ]
        );
    }
}

