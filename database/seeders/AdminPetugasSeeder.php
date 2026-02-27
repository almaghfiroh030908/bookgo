<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminPetugasSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User if not exists
        if (!User::where('email', 'admin@gmail.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('000000'),
                'role' => 'admin',
            ]);
        }

        // Create Petugas User if not exists
        if (!User::where('email', 'petugas@gmail.com')->exists()) {
            User::create([
                'name' => 'Petugas',
                'email' => 'petugas@gmail.com',
                'password' => Hash::make('111111'),
                'role' => 'petugas',
            ]);
        }
    }
}
