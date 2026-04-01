<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Mengizinkan kolom ini diisi data (penting untuk Admin nanti)
    protected $fillable = [
        'name', 
        'description',
        'image' // <-- TAMBAHAN BARU
    ];

    // INILAH KABEL PENGHUBUNGNYA
    // Memberitahu Laravel bahwa 1 Kategori bisa memiliki BANYAK Kamar
    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}