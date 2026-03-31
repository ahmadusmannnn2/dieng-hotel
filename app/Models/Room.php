<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom diisi
    protected $guarded = [];

    // Relasi ke tabel categories (Satu kamar punya satu kategori)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke tabel room_images (Satu kamar punya banyak foto galeri)
    public function images()
    {
        return $this->hasMany(RoomImage::class);
    }
}