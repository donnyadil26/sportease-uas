<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'court_id',
        'start_time',
        'end_time',
    ];

    // Relasi balik ke Booking
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    // 💡 RELASI KE COURT (Sangat Penting untuk cetak struk)
    public function court()
    {
        return $this->belongsTo(Court::class);
    }
}