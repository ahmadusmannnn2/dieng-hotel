<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void { }

    public function boot(): void
    {
        $default_setting = new Setting([
            'hotel_name' => 'Dieng Hotel',
            'hero_title' => 'Harmoni Alam & Kenyamanan Sempurna.',
            'hero_subtitle' => 'Temukan ketenangan di setiap sudut. Dirancang untuk menyempurnakan cerita liburan Anda.',
            'about_text' => 'Kami hadir untuk memberikan pengalaman menginap terbaik.',
            'checkin_time' => '14:00 WIB', 'checkout_time' => '12:00 WIB',
            'facility_1' => 'Free Wi-Fi', 'icon_1' => '📶',
            'facility_2' => 'Sarapan Pagi', 'icon_2' => '🍳',
            'facility_3' => 'Area Parkir Luas', 'icon_3' => '🚗',
            'facility_4' => 'Kamar Ber-AC', 'icon_4' => '❄️',
            'address' => 'Wonosobo, Jawa Tengah', 'whatsapp' => '6285117225037',
            'email' => 'ahmadusmannnn@gmail.com', 'instagram' => '@dienghotel'
        ]);

        try {
            if (Schema::hasTable('settings')) {
                $setting_db = Setting::with('heroImages')->first();
                $global_setting = $setting_db ? $setting_db : $default_setting;
            } else {
                $global_setting = $default_setting;
            }
        } catch (\Exception $e) {
            $global_setting = $default_setting;
        }

        View::share('global_setting', $global_setting);
    }
}