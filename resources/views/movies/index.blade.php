@extends('layouts.app')

@section('title', 'All Movies')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1 class="display-4">Now Showing</h1>
        <p class="lead">Book your favorite movies now!</p>
    </div>
</div>

<div class="row">
    @forelse($movies as $movie)
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card movie-card h-100">
                <img src="{{ asset($movie->poster_url) }}" class="card-img-top" alt="{{ $movie->title }}" style="height: 400px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">{{ $movie->title }}</h5>
                    <p class="card-text text-muted small">
                        {{ Str::limit($movie->description, 60) }}
                    </p>
                    <div class="mb-2">
                        <span class="badge bg-primary">{{ $movie->genre }}</span>
                        <span class="badge bg-warning text-dark">⭐ {{ $movie->rating }}</span>
                    </div>
                    <p class="text-muted mb-2">
                        <small>Duration: {{ $movie->duration }} mins</small>
                    </p>
                    <a href="{{ route('movies.show', $movie->id) }}" class="btn btn-primary btn-sm w-100">
                        View Details & Book
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">
                No movies available at the moment. Please check back later!
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $movies->links() }}
</div>
@endsection
