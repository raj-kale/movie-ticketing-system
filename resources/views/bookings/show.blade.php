@extends('layouts.app')

@section('title', 'Booking Confirmed')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <!-- Success Message -->
        <div class="alert alert-success text-center py-4">
            <h2>✅ Booking Confirmed!</h2>
            <p class="lead mb-0">Your booking code: <strong class="text-primary">{{ $booking->booking_code }}</strong></p>
        </div>

        <!-- Booking Details Card -->
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Booking Details</h5>
            </div>
            <div class="card-body">
                <h5 class="card-title">{{ $booking->showtime->movie->title }}</h5>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <p class="mb-2">
                            <strong>Showtime:</strong><br>
                            {{ \Carbon\Carbon::parse($booking->showtime->show_time)->format('d M Y, h:i A') }}
                        </p>
                        <p class="mb-2">
                            <strong>Screen:</strong> {{ $booking->showtime->screen_number }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2">
                            <strong>Number of Tickets:</strong> {{ $booking->number_of_tickets }}
                            @if($booking->is_group_booking)
                                <span class="badge bg-success ms-2">Group Booking</span>
                            @endif
                        </p>
                        <p class="mb-2">
                            <strong>Total Amount:</strong> 
                            <span class="text-success h5">₹{{ number_format($booking->total_amount, 2) }}</span>
                        </p>
                    </div>
                </div>

                <!-- Food Orders -->
                @if($booking->foodOrders->count() > 0)
                    <hr>
                    <h5 class="mt-4">🍿 Food Pre-order</h5>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($booking->foodOrders as $order)
                                <tr>
                                    <td>{{ $order->foodItem->name }}</td>
                                    <td class="text-center">{{ $order->quantity }}</td>
                                    <td class="text-end">₹{{ number_format($order->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

                <!-- Instructions -->
                <div class="alert alert-info mt-4">
                    <h6 class="alert-heading">📌 Important Instructions</h6>
                    <ul class="mb-0">
                        <li>Please arrive 15 minutes before showtime</li>
                        <li>Show this booking code at the counter: <strong>{{ $booking->booking_code }}</strong></li>
                        <li>Carry a valid ID proof</li>
                        @if($booking->foodOrders->count() > 0)
                            <li>Collect your pre-ordered food at the F&B counter</li>
                        @endif
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                    <a href="{{ route('bookings.index') }}" class="btn btn-primary">
                        View All Bookings
                    </a>
                    <a href="{{ route('movies.index') }}" class="btn btn-outline-secondary">
                        Book More Movies
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

