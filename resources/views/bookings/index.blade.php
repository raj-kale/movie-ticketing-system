@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
<h2 class="mb-4">My Bookings</h2>

@forelse($bookings as $booking)
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="card-title">{{ $booking->showtime->movie->title }}</h5>
                    <p class="mb-1 text-muted">
                        <strong>Booking Code:</strong> <span class="text-primary">{{ $booking->booking_code }}</span><br>
                        <strong>Showtime:</strong> {{ \Carbon\Carbon::parse($booking->showtime->show_time)->format('d M Y, h:i A') }}<br>
                        <strong>Screen:</strong> {{ $booking->showtime->screen_number }}<br>
                        <strong>Tickets:</strong> {{ $booking->number_of_tickets }}
                        @if($booking->is_group_booking)
                            <span class="badge bg-success ms-2">Group Booking</span>
                        @endif
                    </p>
                    <small class="text-muted">
                        Booked on: {{ $booking->created_at->format('d M Y, h:i A') }}
                    </small>
                </div>
                <div class="col-md-4 text-end">
                    <h4 class="text-success mb-2">₹{{ number_format($booking->total_amount, 2) }}</h4>
                    <span class="badge 
                        @if($booking->status == 'confirmed') bg-success
                        @elseif($booking->status == 'cancelled') bg-danger
                        @else bg-warning @endif">
                        {{ ucfirst($booking->status) }}
                    </span><br>
                    <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-sm btn-primary mt-2">
                        View Details
                    </a>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-info">
        <h5 class="alert-heading">No bookings yet!</h5>
        <p class="mb-0">You haven't made any bookings yet. <a href="{{ route('movies.index') }}" class="alert-link">Browse movies</a> to get started!</p>
    </div>
@endforelse

<!-- Pagination -->
@if($bookings->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $bookings->links() }}
    </div>
@endif
@endsection