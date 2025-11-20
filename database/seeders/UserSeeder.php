<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a test user with known credentials
        // You can login with: test@example.com / password
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create 5 more random users for testing
        User::factory()->count(5)->create();

        // Total users created: 6
        // - 1 test user (known credentials)
        // - 5 random users (from factory)
    }
}
