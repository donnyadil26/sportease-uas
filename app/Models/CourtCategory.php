<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourtCategory extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom diisi massal saat seeding
    protected $guarded = [];

    // Relasi: Satu kategori punya banyak lapangan
    public function courts()
    {
        return $this->hasMany(Court::class, 'court_category_id');
    }
}