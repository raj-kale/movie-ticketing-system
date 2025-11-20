namespace App\Jobs;

use App\Models\Booking;
use App\Models\LoyaltyPoint;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessLoyaltyPoints implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $booking;

    public $tries = 3;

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
        // Calculate loyalty points (10 points per ₹100)
        $points = floor($this->booking->total_amount / 100) * 10;
        
        if ($points > 0) {
            // Award loyalty points
            LoyaltyPoint::create([
                'user_id' => $this->booking->user_id,
                'points' => $points,
                'transaction_type' => 'earned',
                'booking_id' => $this->booking->id,
                'description' => "Earned from booking {$this->booking->booking_code}",
            ]);
            
            Log::info("Loyalty points awarded", [
                'user_id' => $this->booking->user_id,
                'points' => $points,
                'booking_code' => $this->booking->booking_code,
            ]);
        }
    }
}
