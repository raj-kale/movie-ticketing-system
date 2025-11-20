<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Register custom artisan commands.
     */
    protected $commands = [
        \App\Console\Commands\CleanOldBookings::class,
        \App\Console\Commands\UpdateMovieRatings::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule)
    {
        // Update movie ratings daily at midnight
        $schedule->command('movies:update-ratings')
                 ->daily()
                 ->at('00:00')
                 ->emailOutputOnFailure('admin@example.com');

        // Clean old cancelled bookings every Sunday at 2 AM
        $schedule->command('bookings:clean-old --days=180')
                 ->weekly()
                 ->sundays()
                 ->at('02:00');

        // Example future jobs:
        // $schedule->command('session:gc')->daily();
        // $schedule->command('backup:run')->daily()->at('03:00');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands()
    {
        // Auto-load all command classes in app/Console/Commands
        $this->load(__DIR__.'/Commands');

        // Include additional console routes
        require base_path('routes/console.php');
    }
}
