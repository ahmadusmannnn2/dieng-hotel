<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroImage extends Model
{
    use HasFactory;

    protected $table = 'hero_images'; // Menegaskan nama tabel

    protected $fillable = [
        'setting_id',
        'image_path'
    ];

    public function setting()
    {
        return $this->belongsTo(Setting::class);
    }
}