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
        // Call user seeder (creates admin users)
        $this->call(UserSeeder::class);

        // Call doctor seeder
        $this->call(DoctorSeeder::class);
    }
}
