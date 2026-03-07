<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\HeroImage; // Import model baru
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
        $data = $request->except('hero_images'); // Jangan masukkan array file ke update setting langsung

        // 1. Simpan Logo (Single File)
        if ($request->hasFile('logo')) {
            if ($setting->logo && Storage::disk('public')->exists($setting->logo)) {
                Storage::disk('public')->delete($setting->logo);
            }
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }

        // 2. Simpan BANYAK Gambar Hero (Multiple Files)
        if ($request->hasFile('hero_images')) {
            foreach ($request->file('hero_images') as $image) {
                // Upload file
                $path = $image->store('hero_images', 'public');
                // Simpan ke database tabel baru
                $setting->heroImages()->create([
                    'image_path' => $path
                ]);
            }
        }

        $setting->update($data);
        return redirect()->back()->with('success', 'Pengaturan & Gambar Berhasil Diperbarui!');
    }

    // Fungsi Baru: Menghapus satu gambar hero spesifik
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