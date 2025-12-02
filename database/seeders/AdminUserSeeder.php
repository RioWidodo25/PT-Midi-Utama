<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default admin user
        User::create([
            'nik' => 'ADMIN001',
            'name' => 'Administrator',
            'email' => 'admin@otd.com',
            'pin' => Hash::make('123456'),
            'password' => Hash::make('password'), // fallback password
            'role' => 'admin',
        ]);
    }
}
