<?php

namespace Database\Factories;

use App\Models\Movie;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Showtime>
 */
class ShowtimeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Generate seats
        $totalSeats = $this->faker->numberBetween(50, 200);
        $bookedSeats = $this->faker->numberBetween(0, $totalSeats);

        return [
            'movie_id' => Movie::factory(),
            'show_time' => $this->faker->dateTimeBetween('now', '+7 days'),
            'total_seats' => $totalSeats,
            'available_seats' => $totalSeats - $bookedSeats,
            'price' => $this->faker->randomFloat(2, 200, 500),
            'screen_number' => 'Screen ' . $this->faker->numberBetween(1, 5),
        ];
    }
}
