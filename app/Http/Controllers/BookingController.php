<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Showtime;
use App\Models\FoodItem;
use App\Models\FoodOrder;
use App\Models\LoyaltyPoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // Show booking form
    public function create($showtimeId)
    {
        $showtime = Showtime::with('movie')->findOrFail($showtimeId);
        $foodItems = FoodItem::where('available', true)->get();
        
        return view('bookings.create', compact('showtime', 'foodItems'));
    }

    // Store booking
    public function store(Request $request)
    {
        $validated = $request->validate([
    'showtime_id' => 'required|exists:showtimes,id',
    'selected_seats' => 'required|string',
    'food_items' => 'nullable|array',
    'food_items.*.id' => 'nullable|exists:food_items,id',
    'food_items.*.quantity' => 'integer|min:0',
]);
$selectedSeats = json_decode($validated['selected_seats'], true);
$numberOfTickets = count($selectedSeats);










        DB::beginTransaction();
        try {
            $showtime = Showtime::findOrFail($validated['showtime_id']);

$alreadyBooked = $showtime->booked_seats ?? [];

foreach ($selectedSeats as $seat) {
    if (in_array($seat, $alreadyBooked)) {
        return back()->with('error', 'One or more selected seats are already booked!');
    }
}

            
            // Check seat availability
            if ($showtime->available_seats < $numberOfTickets) {
                return back()->with('error', 'Not enough seats available!');
            }

            // Calculate total amount
            $ticketAmount = $showtime->price * $numberOfTickets;
            $foodAmount = 0;
            
            if (isset($validated['food_items'])) {
                foreach ($validated['food_items'] as $item) {
                    $foodItem = FoodItem::find($item['id']);
                    $foodAmount += $foodItem->price * $item['quantity'];
                }
            }

            $totalAmount = $ticketAmount + $foodAmount;
            
            // Check for group booking discount (4+ tickets get 10% off)
            $isGroupBooking = $numberOfTickets >= 4;
            if ($isGroupBooking) {
                $totalAmount = $totalAmount * 0.9; // 10% discount
            }

            // Create booking
            // Generate unique booking code
$bookingCode = 'BK' . strtoupper(uniqid());

$booking = Booking::create([
    'user_id' => Auth::id(),
    'showtime_id' => $validated['showtime_id'],
    'number_of_tickets' => $numberOfTickets,
    'selected_seats' => json_encode($selectedSeats),
    'total_amount' => $totalAmount,
    'is_group_booking' => $isGroupBooking,
    'status' => 'confirmed',
    'booking_code' => $bookingCode,
]);

$merged = array_merge($alreadyBooked, $selectedSeats);

$showtime->update([
    'booked_seats' => $merged,
]);

$showtime->decrement('available_seats', $numberOfTickets);



            // Create food orders
            if (isset($validated['food_items'])) {
                foreach ($validated['food_items'] as $item) {
                    $foodItem = FoodItem::find($item['id']);
                    FoodOrder::create([
                        'booking_id' => $booking->id,
                        'food_item_id' => $item['id'],
                        'quantity' => $item['quantity'],
                        'subtotal' => $foodItem->price * $item['quantity'],
                    ]);
                }
            }

            // Update available seats
            $showtime->decrement('available_seats', $numberOfTickets);

            // Award loyalty points (10 points per ₹100 spent)
            $points = floor($totalAmount / 100) * 10;
            LoyaltyPoint::create([
                'user_id' => Auth::id(),
                'points' => $points,
                'transaction_type' => 'earned',
                'booking_id' => $booking->id,
                'description' => "Earned from booking {$booking->booking_code}",
            ]);

            DB::commit();

            return redirect()->route('bookings.show', $booking->id)
                ->with('success', 'Booking confirmed! You earned ' . $points . ' loyalty points.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Booking failed: ' . $e->getMessage());
        }
    }

    // Show booking details
    public function show($id)
{
    $booking = Booking::with(['showtime.movie', 'foodOrders.foodItem'])
        ->findOrFail($id);

    return view('bookings.show', compact('booking'));
}


    // List user's bookings
    public function index()
    {
        $bookings = Booking::with('showtime.movie')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
            
        return view('bookings.index', compact('bookings'));
    }
}