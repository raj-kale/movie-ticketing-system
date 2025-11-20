namespace App\Jobs;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Facades\Mail; // Uncomment when ready to send emails
// use App\Mail\BookingConfirmed; // Create this mail class

class SendBookingConfirmation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The booking instance.
     */
    protected $booking;

    /**
     * The number of times the job may be attempted.
     */
    public $tries = 3;

    /**
     * The number of seconds to wait before retrying.
     */
    public $backoff = 10;

    /**
     * Create a new job instance.
     */
    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        // Log the start
        Log::info("Processing booking confirmation for: {$this->booking->booking_code}");
        
        try {
            // In production, send actual email:
            // Mail::to($this->booking->user->email)->send(
            //     new BookingConfirmed($this->booking)
            // );
            
            // For now, just log it (simulating email send)
            sleep(2); // Simulate email sending delay
            
            Log::info("Booking confirmation sent successfully for: {$this->booking->booking_code}", [
                'user_email' => $this->booking->user->email,
                'booking_code' => $this->booking->booking_code,
                'movie' => $this->booking->showtime->movie->title,
                'showtime' => $this->booking->showtime->show_time,
            ]);
            
        } catch (\Exception $e) {
            // Log error and let Laravel retry
            Log::error("Failed to send booking confirmation: " . $e->getMessage(), [
                'booking_id' => $this->booking->id,
                'booking_code' => $this->booking->booking_code,
            ]);
            
            // Re-throw to trigger retry
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception)
    {
        // Called when job fails after all retries
        Log::error("Booking confirmation job failed permanently", [
            'booking_id' => $this->booking->id,
            'booking_code' => $this->booking->booking_code,
            'error' => $exception->getMessage(),
        ]);
        
        // You could notify admin here
        // Mail::to('admin@example.com')->send(new JobFailedNotification($this->booking));
    }
}