<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@medicinainterna.local'],
            [
                'name' => 'Administrador Principal',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}
