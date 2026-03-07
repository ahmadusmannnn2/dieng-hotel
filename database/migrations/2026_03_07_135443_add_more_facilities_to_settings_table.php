<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('icon_1')->default('📶')->nullable();
            $table->string('icon_2')->default('🍳')->nullable();
            $table->string('icon_3')->default('🚗')->nullable();
            $table->string('icon_4')->default('❄️')->nullable();
            $table->string('facility_5')->nullable();
            $table->string('icon_5')->nullable();
            $table->string('facility_6')->nullable();
            $table->string('icon_6')->nullable();
            $table->string('facility_7')->nullable();
            $table->string('icon_7')->nullable();
            $table->string('facility_8')->nullable();
            $table->string('icon_8')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'icon_1', 'icon_2', 'icon_3', 'icon_4',
                'facility_5', 'icon_5', 'facility_6', 'icon_6',
                'facility_7', 'icon_7', 'facility_8', 'icon_8'
            ]);
        });
    }
};