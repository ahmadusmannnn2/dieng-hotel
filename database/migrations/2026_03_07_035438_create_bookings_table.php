<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            // Menyambungkan pesanan dengan kamar yang dipilih
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->string('nama');
            $table->date('checkin');
            $table->date('checkout');
            $table->integer('tamu');
            $table->string('status')->default('Pending'); // Status awal pesanan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};