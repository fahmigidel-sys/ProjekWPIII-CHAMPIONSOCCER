<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    protected $fillable = ['name', 'description', 'price_per_hour', 'image'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
