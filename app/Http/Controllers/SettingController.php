<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\HeroImage;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        // Ambil setting beserta relasi gambar heronya
        $setting = Setting::with('heroImages')->firstOrCreate(['id' => 1]);
        return view('admin.pengaturan.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::findOrFail(1);
        
        // KUNCI PERBAIKAN: Kita membuang 'logo', 'hero_image', dan 'hero_images' dari data 
        // agar tidak dimasukkan secara paksa ke dalam tabel settings.
        $data = $request->except(['logo', 'hero_image', 'hero_images']); 

        // 1. Simpan Logo (Single File)
        if ($request->hasFile('logo')) {
            if ($setting->logo && Storage::disk('public')->exists($setting->logo)) {
                Storage::disk('public')->delete($setting->logo);
            }
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }

        // 2. Simpan BANYAK Gambar Hero (Jika form menggunakan name="hero_images[]")
        if ($request->hasFile('hero_images')) {
            foreach ($request->file('hero_images') as $image) {
                $path = $image->store('hero_images', 'public');
                $setting->heroImages()->create([
                    'image_path' => $path
                ]);
            }
        }

        // 3. Cadangan: Jika form Anda menggunakan name="hero_image" (tanpa 's' / satu gambar)
        if ($request->hasFile('hero_image')) {
            $path = $request->file('hero_image')->store('hero_images', 'public');
            $setting->heroImages()->create([
                'image_path' => $path
            ]);
        }

        // Update teks/data lainnya ke tabel settings
        $setting->update($data);
        
        return redirect()->back()->with('success', 'Pengaturan & Gambar Berhasil Diperbarui!');
    }

    // Fungsi Menghapus satu gambar hero spesifik
    public function destroyHeroImage($id)
    {
        $heroImage = HeroImage::findOrFail($id);
        
        // Hapus file dari storage
        if (Storage::disk('public')->exists($heroImage->image_path)) {
            Storage::disk('public')->delete($heroImage->image_path);
        }
        
        // Hapus record dari database
        $heroImage->delete();

        return redirect()->back()->with('success', 'Satu gambar hero berhasil dihapus.');
    }
}