<?php

namespace Database\Seeders;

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
        // Run seeders in this order
        // Order matters because of foreign key relationships!
        
        $this->call([
            UserSeeder::class,        // 1. Create users first
            MovieSeeder::class,       // 2. Create movies & showtimes
            FoodItemSeeder::class,    // 3. Create food items
        ]);

        $this->command->info('Database seeded successfully!');
    }
}
