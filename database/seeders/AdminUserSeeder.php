<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@quiz.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'total_score' => 0,
        ]);

        // Create a regular test user
        User::create([
            'name' => 'Test User',
            'email' => 'user@quiz.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'total_score' => 0,
        ]);
    }
}
