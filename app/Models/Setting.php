<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_name', 'logo', 'hero_title', 'hero_subtitle', 'hero_image', 'about_text', 
        'checkin_time', 'checkout_time', 
        'facility_1', 'icon_1', 'facility_2', 'icon_2', 
        'facility_3', 'icon_3', 'facility_4', 'icon_4',
        'facility_5', 'icon_5', 'facility_6', 'icon_6',
        'facility_7', 'icon_7', 'facility_8', 'icon_8',
        'address', 'whatsapp', 'email', 'instagram'
    ];

    public function heroImages()
    {
        return $this->hasMany(HeroImage::class, 'setting_id');
    }
}