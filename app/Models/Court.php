<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi: Lapangan ini termasuk dalam suatu kategori
    public function category()
    {
        return $this->belongsTo(CourtCategory::class, 'court_category_id');
    }

    // Relasi: Lapangan ini bisa punya banyak log jadwal sewa
    public function details()
    {
        return $this->hasMany(BookingDetail::class, 'court_id');
    }
}