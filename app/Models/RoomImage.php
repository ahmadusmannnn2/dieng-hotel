<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomImage extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom diisi
    protected $guarded = [];

    // Relasi balik ke tabel rooms (Satu gambar galeri ini milik satu kamar spesifik)
    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}