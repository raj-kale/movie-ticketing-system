<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        faker->numberBetween(1, 6);
        $isGroupBooking = $tickets >= 4;
        return [
            'user_id' => User::factory(),
            'showtime_id' => Showtime::factory(),
            'number_of_tickets' => $tickets,
            'total_amount' => $tickets * $this->faker->randomFloat(2, 200, 500),
            'is_group_booking' => $isGroupBooking,
            'booking_code' => 'BK' . strtoupper(Str::random(8)),
            'status' => 'confirmed',
        ];
    }
}
