<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FoodItem>
 */
class FoodItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $categories = ['snacks', 'drinks', 'combos'];
        $snacks = ['Popcorn', 'Nachos', 'Hot Dog', 'French Fries', 'Samosa'];
        $drinks = ['Coke', 'Pepsi', 'Sprite', 'Coffee', 'Water'];
        $combos = ['Popcorn + Coke Combo', 'Nachos + Pepsi Combo', 'Hot Dog Combo'];
        
        $category = $this->faker->randomElement($categories);
        
        if ($category === 'snacks') {
            $name = $this->faker->randomElement($snacks);
        } elseif ($category === 'drinks') {
            $name = $this->faker->randomElement($drinks);
        } else {
            $name = $this->faker->randomElement($combos);
        }

        return [
            'name' => $name,
            'description' => $this->faker->sentence(),
            'price' => $this->faker->randomFloat(2, 50, 300),
            'category' => $category,
            'available' => true,
        ];
    }
}
