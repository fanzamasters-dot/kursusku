<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Akun demo untuk UAS (hanya untuk lokal).
 *   admin     / Admin12345   (role admin)
 *   mahasiswa / Mahasiswa123 (role user)
 *
 *   php artisan db:seed --class=AdminSeeder
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@example.test',
                'password' => Hash::make('Admin12345'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['username' => 'mahasiswa'],
            [
                'name' => 'Mahasiswa Demo',
                'email' => 'mahasiswa@example.test',
                'password' => Hash::make('Mahasiswa123'),
                'role' => 'user',
            ]
        );
    }
}
