<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'booking_date',
        'total_price',
        'status',
    ];

    // 💡 RELASI YANG DICARI LARAVEL: One-to-Many ke BookingDetail
    public function bookingDetails()
    {
        return $this->hasMany(BookingDetail::class);
    }

    // Relasi ke User (yang sudah ada sebelumnya)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function addons()
    {
        // 💡 Diubah dari 'booking_addons' menjadi 'booking_add_on'
        return $this->belongsToMany(AddOn::class, 'booking_add_on') 
                    ->withPivot('quantity');
    }
}