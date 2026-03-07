<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('checkin_time')->default('14:00 WIB')->after('about_text');
            $table->string('checkout_time')->default('12:00 WIB')->after('checkin_time');
            $table->string('facility_1')->default('Free Wi-Fi')->after('checkout_time');
            $table->string('facility_2')->default('Sarapan Pagi')->after('facility_1');
            $table->string('facility_3')->default('Area Parkir Luas')->after('facility_2');
            $table->string('facility_4')->default('Kamar Ber-AC')->after('facility_3');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['checkin_time', 'checkout_time', 'facility_1', 'facility_2', 'facility_3', 'facility_4']);
        });
    }
};