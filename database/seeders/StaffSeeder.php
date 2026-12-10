<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Akun demo staff (lokal saja):
 *   admin    / Admin12345     -> role admin
 *   operator / Operator12345  -> role operator
 *
 *   php artisan db:seed --class=StaffSeeder
 */
class StaffSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator KursusKu',
                'email' => 'admin@example.test',
                'password' => Hash::make('Admin12345'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['username' => 'operator'],
            [
                'name' => 'Operator KursusKu',
                'email' => 'operator@example.test',
                'password' => Hash::make('Operator12345'),
                'role' => 'operator',
            ]
        );
    }
}
