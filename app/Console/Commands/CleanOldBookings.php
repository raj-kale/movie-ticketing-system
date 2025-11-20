<?php
namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CleanOldBookings extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'bookings:clean-old 
                            {--days=180 : Number of days to keep}
                            {--dry-run : Show what would be deleted without deleting}';

    /**
     * The console command description.
     */
    protected $description = 'Clean up old cancelled bookings (default: older than 180 days)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        $dryRun = $this->option('dry-run');
        
        $this->info("Cleaning bookings older than {$days} days...");
        $this->newLine();
        
        // Find old cancelled bookings
        $cutoffDate = Carbon::now()->subDays($days);
        
        $query = Booking::where('status', 'cancelled')
                        ->where('created_at', '<', $cutoffDate);
        
        $count = $query->count();
        
        if ($count === 0) {
            $this->info('No old bookings found to clean.');
            return Command::SUCCESS;
        }
        
        if ($dryRun) {
            $this->warn("DRY RUN MODE: Would delete {$count} bookings");
            
            // Show sample bookings
            $samples = $query->limit(5)->get();
            $this->table(
                ['ID', 'Code', 'User', 'Date', 'Status'],
                $samples->map(function($booking) {
                    return [
                        $booking->id,
                        $booking->booking_code,
                        $booking->user->name,
                        $booking->created_at->format('Y-m-d'),
                        $booking->status
                    ];
                })
            );
            
            return Command::SUCCESS;
        }
        
        // Confirm deletion
        if (!$this->confirm("Delete {$count} old cancelled bookings?")) {
            $this->info('Cancelled.');
            return Command::SUCCESS;
        }
        
        // Delete bookings
        $deleted = $query->delete();
        
        $this->info("✅ Deleted {$deleted} old bookings successfully!");
        
        return Command::SUCCESS;
    }
}
