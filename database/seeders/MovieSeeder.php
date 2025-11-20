<?php

namespace Database\Seeders;

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Showtime;
use Illuminate\Database\Seeder;


class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Movie::factory()
            ->count(10)
            ->has(Showtime::factory()->count(3))
            ->create();
    }
}
