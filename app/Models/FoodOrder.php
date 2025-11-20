<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id', 
        'food_item_id', 
        'quantity', 
        'subtotal'
    ];

    // One food order belongs to one booking
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    // One food order belongs to one food item
    public function foodItem()
    {
        return $this->belongsTo(FoodItem::class);
    }
}
