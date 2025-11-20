@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4">Welcome back, {{ Auth::user()->name }}!</h2>
        
        <!-- Loyalty Points Card -->
        <div class="card mb-4 bg-gradient text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body text-center py-4">
                <h4 class="mb-2">Your Loyalty Points</h4>
                <h1 class="display-3 mb-2">{{ $totalPoints }}</h1>
                <p class="mb-0">Keep booking to earn more rewards! 🎁</p>
                <small>You earn 10 points for every ₹100 spent</small>
            </div>
        </div>

        <!-- Recommended Movies -->
        <h3 class="mb-3">🎯 Recommended for You</h3>
        <p class="text-muted mb-4">Based on your booking history and preferences</p>
        
        @if($recommendations->count() > 0)
            <div class="row mb-5">
                @foreach($recommendations as $movie)
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="card movie-card h-100">
                            <img src="{{ $movie->poster_url }}" class="card-img-top" alt="{{ $movie->title }}" style="height: 300px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title">{{ $movie->title }}</h5>
                                <p class="card-text">
                                    <span class="badge bg-primary">{{ $movie->genre }}</span>
                                    <span class="badge bg-warning text-dark">⭐ {{ $movie->rating }}</span>
                                </p>
                                <a href="{{ route('movies.show', $movie->id) }}" class="btn btn-primary btn-sm w-100">
                                    Book Now
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info mb-5">
                Start booking movies to get personalized recommendations!
            </div>
        @endif

        <!-- Recent Bookings -->
        <h3 class="mb-3">📋 Recent Bookings</h3>
        
        @if($recentBookings->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Booking Code</th>
                            <th>Movie</th>
                            <th>Showtime</th>
                            <th>Tickets</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentBookings as $booking)
                            <tr>
                                <td><strong>{{ $booking->booking_code }}</strong></td>
                                <td>{{ $booking->showtime->movie->title }}</td>
                                <td>{{ \Carbon\Carbon::parse($booking->showtime->show_time)->format('d M, h:i A') }}</td>
                                <td>{{ $booking->number_of_tickets }}</td>
                                <td>₹{{ number_format($booking->total_amount, 2) }}</td>
                                <td>
                                    <span class="badge 
                                        @if($booking->status == 'confirmed') bg-success
                                        @elseif($booking->status == 'cancelled') bg-danger
                                        @else bg-warning @endif">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <a href="{{ route('bookings.index') }}" class="btn btn-outline-primary">View All Bookings →</a>
        @else
            <div class="alert alert-info">
                <p class="mb-0">No bookings yet. <a href="{{ route('movies.index') }}" class="alert-link">Start booking movies</a> to see them here!</p>
            </div>
        @endif
    </div>
</div>
@endsection