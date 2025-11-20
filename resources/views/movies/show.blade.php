@extends('layouts.app')

@section('title', $movie->title)

@section('content')
<div class="row">
    <!-- Movie Poster -->
    <div class="col-md-4">
        <img src="{{ asset($movie->poster_url) }}" class="img-fluid rounded shadow" alt="{{ $movie->title }}">
    </div>
    
    <!-- Movie Details -->
    <div class="col-md-8">
        <h1 class="display-4">{{ $movie->title }}</h1>
        <p class="lead">{{ $movie->description }}</p>
        
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Movie Information</h5>
                <ul class="list-unstyled">
                    <li><strong>Genre:</strong> <span class="badge bg-primary">{{ $movie->genre }}</span></li>
                    <li><strong>Duration:</strong> {{ $movie->duration }} minutes</li>
                    <li><strong>Rating:</strong> ⭐ {{ $movie->rating }}/5</li>
                    <li><strong>Release Date:</strong> {{ \Carbon\Carbon::parse($movie->release_date)->format('d M Y') }}</li>
                </ul>
            </div>
        </div>

        <h3 class="mb-3">Available Showtimes</h3>
        
        @if($movie->showtimes->count() > 0)
            <div class="row">
                @foreach($movie->showtimes as $showtime)
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    {{ \Carbon\Carbon::parse($showtime->show_time)->format('d M Y, h:i A') }}
                                </h5>
                                <p class="card-text">
                                    <strong>{{ $showtime->screen_number }}</strong><br>
                                    <span class="text-success">Price: ₹{{ number_format($showtime->price, 2) }}</span><br>
                                    <span class="text-info">Available Seats: {{ $showtime->available_seats }}/{{ $showtime->total_seats }}</span>
                                </p>
                                
                               @if($showtime->available_seats > 0)
    <a href="{{ route('bookings.create', $showtime->id) }}" class="btn btn-success w-100">
        Book Now
    </a>
@else
    <button class="btn btn-secondary w-100" disabled>Sold Out</button>
@endif


                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-warning">
                No showtimes available for this movie at the moment.
            </div>
        @endif
        
        <a href="{{ route('movies.index') }}" class="btn btn-outline-secondary mt-3">
            ← Back to Movies
        </a>
    </div>
</div>
@endsection