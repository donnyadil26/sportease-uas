<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddOn extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi: Satu alat bisa disewa di banyak transaksi booking
    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_addon', 'add_on_id', 'booking_id')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
}