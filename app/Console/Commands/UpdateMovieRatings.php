<?php
namespace App\Console\Commands;

use App\Models\Movie;
use Illuminate\Console\Command;

class UpdateMovieRatings extends Command
{
    /**
     * The name and signature of the console command.
     * This is what you type in terminal to run the command
     *
     * @var string
     */
    protected $signature = 'movies:update-ratings';

    /**
     * The console command description.
     * Shows when you run: php artisan list
     *
     * @var string
     */
    protected $description = 'Update movie ratings based on booking popularity';

    /**
     * Execute the console command.
     * This is the main function that runs
     */
    public function handle()
    {
        $this->info('Starting movie ratings update...');
        $this->newLine();
        
        // Get all movies with their showtimes and bookings
        // Using 'with' to avoid N+1 query problem (loads relationships efficiently)
        $movies = Movie::with('showtimes.bookings')->get();
        
        $updatedCount = 0;
        
        // Progress bar for better UX (shows progress in terminal)
        $bar = $this->output->createProgressBar($movies->count());
        $bar->start();
        
        foreach ($movies as $movie) {
            // Count total bookings for this movie across all showtimes
            $totalBookings = $movie->showtimes->sum(function($showtime) {
                return $showtime->bookings->count();
            });
            
            // Calculate new rating based on popularity
            // Logic: More bookings = Higher rating
            if ($totalBookings > 10) {
                // Formula: Base 4.0 + (bookings/100), max 5.0
                $newRating = min(5.0, 4.0 + ($totalBookings / 100));
                $newRating = round($newRating, 1); // Round to 1 decimal
                
                // Update movie rating in database
                $movie->update(['rating' => $newRating]);
                
                // Show update message
                $this->newLine();
                $this->line("✓ Updated {$movie->title}: {$newRating} ⭐ ({$totalBookings} bookings)");
                
                $updatedCount++;
            }
            
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine(2);
        
        // Summary
        $this->info("✅ Ratings update completed!");
        $this->info("   Updated: {$updatedCount} movies");
        $this->info("   Total movies: {$movies->count()}");
        
        return Command::SUCCESS; // Return 0 (success code)
    }
}
