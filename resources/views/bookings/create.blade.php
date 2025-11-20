@extends('layouts.app')

@section('title', 'Book Tickets')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <h2 class="mb-4">Book Your Tickets</h2>
        
        <!-- Movie & Showtime Info -->
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">{{ $showtime->movie->title }}</h5>
                <p class="mb-1">
                    <strong>Showtime:</strong> {{ \Carbon\Carbon::parse($showtime->show_time)->format('d M Y, h:i A') }}<br>
                    <strong>Screen:</strong> {{ $showtime->screen_number }}<br>
                    <strong>Price per ticket:</strong> ₹{{ number_format($showtime->price, 2) }}<br>
                    <strong>Available Seats:</strong> {{ $showtime->available_seats }}
                </p>
            </div>
        </div>

        <!-- Booking Form -->
        <form method="POST" action="{{ route('bookings.store') }}" id="bookingForm">
            @csrf
            <input type="hidden" name="showtime_id" value="{{ $showtime->id }}">

            <!-- Seat Selection -->
<h3 class="mt-4 mb-3">🎟 Select Your Seats</h3>

<style>
    .seat {
        width: 35px;
        height: 35px;
        border-radius: 5px;
        margin: 4px;
        text-align: center;
        line-height: 35px;
        cursor: pointer;
        font-size: 14px;
        background-color: #28a745;
        color: white;
    }
    .seat.booked {
        background-color: #dc3545 !important;
        cursor: not-allowed;
    }
    .seat.selected {
        background-color: #007bff !important;
    }
</style>

<div class="mb-3">
    <div id="seat-grid" class="d-flex flex-wrap" style="max-width: 320px;"></div>
</div>

<input type="hidden" id="selected_seats" name="selected_seats">


            <!-- Food Pre-order -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">🍿 Pre-order Food & Beverages</h5>
                    <p class="text-muted small">Skip the queue! Order your snacks now.</p>
                    
                    @foreach($foodItems as $item)
                        <div class="card mb-2">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <strong>{{ $item->name }}</strong>
                                        <p class="mb-0 text-muted small">{{ $item->description }}</p>
                                        <span class="badge bg-info">{{ ucfirst($item->category) }}</span>
                                    </div>
                                    <div class="col-md-3">
                                        <strong class="text-success">₹{{ number_format($item->price, 2) }}</strong>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Quantity</label>
                                        <input type="number" name="food_items[{{ $loop->index }}][quantity]" 
                                               class="form-control food-quantity" min="0" value="0" 
                                               data-price="{{ $item->price }}" data-id="{{ $item->id }}">
                                        <input type="hidden" name="food_items[{{ $loop->index }}][id]" value="{{ $item->id }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Price Summary -->
            <div class="card mb-3 border-primary">
                <div class="card-body">
                    <h5 class="card-title">💰 Price Summary</h5>
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td>Ticket Amount:</td>
                            <td class="text-end"><strong id="ticketAmount">₹{{ number_format($showtime->price, 2) }}</strong></td>
                        </tr>
                        <tr>
                            <td>Food Amount:</td>
                            <td class="text-end"><strong id="foodAmount">₹0.00</strong></td>
                        </tr>
                        <tr id="discountRow" style="display: none;">
                            <td>Group Discount (10%):</td>
                            <td class="text-end text-success"><strong id="discount">-₹0.00</strong></td>
                        </tr>
                        <tr class="table-active">
                            <td><h5 class="mb-0">Total Amount:</h5></td>
                            <td class="text-end"><h5 class="mb-0 text-primary" id="totalAmount">₹{{ number_format($showtime->price, 2) }}</h5></td>
                        </tr>
                    </table>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100">
                🎟️ Confirm Booking
            </button>
        </form>
    </div>
</div>

<!-- JavaScript for Price Calculation -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ---- SEAT GRID ----
    const seatGrid = document.getElementById('seat-grid');
    const selectedSeatsField = document.getElementById('selected_seats');
    const ticketPrice = {{ $showtime->price }};
    const foodQuantities = document.querySelectorAll('.food-quantity');

    let selectedSeats = [];

    // Generate 40 seats (A1 - D10)
    const rows = ['A','B','C','D'];
    for (let r = 0; r < rows.length; r++) {
        for (let n = 1; n <= 10; n++) {
            let seatId = rows[r] + n;

            let seat = document.createElement('div');
            seat.classList.add('seat');
            seat.textContent = seatId;
            seat.dataset.id = seatId;

            seat.addEventListener('click', function () {
                if (seat.classList.contains('booked')) return;

                if (seat.classList.contains('selected')) {
                    seat.classList.remove('selected');
                    selectedSeats = selectedSeats.filter(s => s !== seatId);
                } else {
                    seat.classList.add('selected');
                    selectedSeats.push(seatId);
                }

                selectedSeatsField.value = JSON.stringify(selectedSeats);

                calculateTotal();
            });

            seatGrid.appendChild(seat);
        }
    }

    // ---- PRICE CALCULATION ----
    function calculateTotal() {

        const tickets = selectedSeats.length;

        let ticketAmount = tickets * ticketPrice;

        let foodAmount = 0;
        foodQuantities.forEach(input => {
            const qty = parseInt(input.value) || 0;
            const price = parseFloat(input.dataset.price);
            foodAmount += qty * price;
        });

        let totalAmount = ticketAmount + foodAmount;

        let discount = 0;
        if (tickets >= 4) {
            discount = totalAmount * 0.1;
            totalAmount -= discount;
            document.getElementById('discountRow').style.display = '';
            document.getElementById('discount').textContent = "-₹" + discount.toFixed(2);
        } else {
            document.getElementById('discountRow').style.display = 'none';
        }

        document.getElementById('ticketAmount').textContent = "₹" + ticketAmount.toFixed(2);
        document.getElementById('foodAmount').textContent = "₹" + foodAmount.toFixed(2);
        document.getElementById('totalAmount').textContent = "₹" + totalAmount.toFixed(2);
    }

    // Food input triggers update
    foodQuantities.forEach(input => {
        input.addEventListener('input', calculateTotal);
    });

});
</script>


@endsection
