<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('hotel_name')->default('Dieng Hotel.');
            $table->string('logo')->nullable();
            $table->string('hero_title')->default('Harmoni Alam & Kenyamanan Sempurna.');
            $table->text('hero_subtitle')->nullable();
            $table->text('about_text')->nullable();
            $table->string('address')->default('Kawasan Wisata Dieng, Wonosobo, Jawa Tengah.');
            $table->string('whatsapp')->default('6285117225037');
            $table->string('email')->default('ahmadusmannnn@gmail.com');
            $table->string('instagram')->default('@dienghotel');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};