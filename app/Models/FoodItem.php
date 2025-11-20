<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'description', 
        'price', 
        'category', 
        'available'
    ];

    // Relationship: One food item can be in many food orders
    public function foodOrders()
    {
        return $this->hasMany(FoodOrder::class);
    }
}
