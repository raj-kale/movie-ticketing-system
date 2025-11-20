<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(3),
            'genre' => $this->faker->randomElement(['Action', 'Comedy', 'Drama', 'Horror', 'Sci-Fi', 'Romance']),
            'duration' => $this->faker->numberBetween(90, 180),
            'poster_url' => 'https://via.placeholder.com/300x450',
            'rating' => $this->faker->randomFloat(1, 3.0, 5.0),
            'release_date' => $this->faker->dateTimeBetween('-1 year', '+6 months'),
        ];
    }
}
