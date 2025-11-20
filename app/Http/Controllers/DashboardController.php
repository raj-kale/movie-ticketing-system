<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get user's booking history with genres
        $bookedGenres = Booking::where('user_id', $user->id)
            ->join('showtimes', 'bookings.showtime_id', '=', 'showtimes.id')
            ->join('movies', 'showtimes.movie_id', '=', 'movies.id')
            ->select('movies.genre', DB::raw('count(*) as count'))
            ->groupBy('movies.genre')
            ->orderBy('count', 'desc')
            ->pluck('genre')
            ->toArray();

        // Recommend movies based on favorite genres
        $recommendations = Movie::with('showtimes')
            ->whereIn('genre', $bookedGenres)
            ->whereNotIn('id', function($query) use ($user) {
                $query->select('movies.id')
                    ->from('movies')
                    ->join('showtimes', 'movies.id', '=', 'showtimes.movie_id')
                    ->join('bookings', 'showtimes.id', '=', 'bookings.showtime_id')
                    ->where('bookings.user_id', $user->id);
            })
            ->orderBy('rating', 'desc')
            ->limit(5)
            ->get();

        // If no bookings, show popular movies
        if ($recommendations->isEmpty()) {
            $recommendations = Movie::with('showtimes')
                ->orderBy('rating', 'desc')
                ->limit(5)
                ->get();
        }

        // Get total loyalty points
        $totalPoints = $user->totalLoyaltyPoints();
        
        // Get recent bookings
        $recentBookings = Booking::with('showtime.movie')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact('recommendations', 'totalPoints', 'recentBookings'));
    }
}