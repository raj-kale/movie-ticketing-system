<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
  use HasFactory;

    protected $fillable = [
        'title', 'description', 'genre', 'duration', 
        'poster_url', 'rating', 'release_date'
    ];

    // Relationship: One movie has many showtimes
    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }  
}
