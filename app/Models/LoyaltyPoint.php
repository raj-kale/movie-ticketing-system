<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoyaltyPoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'points', 
        'transaction_type', 
        'booking_id', 
        'description'
    ];

    // One loyalty point record belongs to one user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // One loyalty point record belongs to one booking (optional)
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
