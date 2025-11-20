<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Showtime extends Model
{
     use HasFactory;

    protected $fillable = [
        'movie_id', 'show_time', 'total_seats', 
        'available_seats', 'price', 'screen_number'
    ];

    protected $casts = [
        'show_time' => 'datetime',
    ];

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
