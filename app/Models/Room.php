<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    // Mengizinkan kolom ini diisi data (sangat penting untuk Admin nanti)
    protected $fillable = [
        'category_id', 
        'name', 
        'capacity', 
        'price', 
        'facilities', 
        'image'
    ];

    // INILAH KABEL PENGHUBUNGNYA
    // Memberitahu Laravel bahwa Kamar ini punya satu Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}