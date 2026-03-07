<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id', 
        'nama', 
        'email',     // BARU
        'telepon',   // BARU
        'checkin', 
        'checkout', 
        'tamu', 
        'catatan',   // BARU
        'status'
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}