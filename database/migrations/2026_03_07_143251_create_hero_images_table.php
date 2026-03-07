<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Membuat tabel khusus untuk menyimpan banyak gambar hero
        Schema::create('hero_images', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel settings (asumsi ID setting selalu 1)
            $table->foreignId('setting_id')->default(1)->constrained('settings')->onDelete('cascade');
            $table->string('image_path'); // Lokasi file gambar
            $table->timestamps();
        });

        // Hapus kolom hero_image yang lama di tabel settings karena sudah tidak dipakai
        if (Schema::hasColumn('settings', 'hero_image')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('hero_image');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_images');
        // Kembalikan kolom lama jika rollback (opsional)
        Schema::table('settings', function (Blueprint $table) {
            $table->string('hero_image')->nullable();
        });
    }
};