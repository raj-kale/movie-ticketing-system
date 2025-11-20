<?php

namespace Database\Seeders;

use App\Models\FoodItem;
use Illuminate\Database\Seeder;

class FoodItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 15 random food items using factory
        FoodItem::factory()->count(15)->create();

        // This will create items like:
        // - Popcorn, Nachos, Hot Dog (snacks)
        // - Coke, Pepsi, Coffee (drinks)
        // - Combo meals
    }
}
