<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\HeroImage;
use App\Models\Destination; 
use App\Models\GalleryImage;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        // Ambil setting beserta relasi gambar heronya
        $setting = Setting::with('heroImages')->firstOrCreate(['id' => 1]);
        
        // Ambil data destinasi & galeri dari database untuk ditampilkan di Admin
        $destinations = Destination::latest()->get();
        $galleries = GalleryImage::latest()->get();

        return view('admin.pengaturan.index', compact('setting', 'destinations', 'galleries'));
    }

    public function update(Request $request)
    {
        $setting = Setting::findOrFail(1);
        $data = $request->except(['logo', 'hero_image', 'hero_images']); 

        // 1. Simpan Logo
        if ($request->hasFile('logo')) {
            if ($setting->logo && Storage::disk('public')->exists($setting->logo)) {
                Storage::disk('public')->delete($setting->logo);
            }
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }

        // 2. Simpan Gambar Hero
        if ($request->hasFile('hero_images')) {
            foreach ($request->file('hero_images') as $image) {
                $path = $image->store('hero_images', 'public');
                $setting->heroImages()->create(['image_path' => $path]);
            }
        }

        $setting->update($data);
        return redirect()->back()->with('success', 'Pengaturan Berhasil Diperbarui!');
    }

    public function destroyHeroImage($id)
    {
        $heroImage = HeroImage::findOrFail($id);
        if (Storage::disk('public')->exists($heroImage->image_path)) {
            Storage::disk('public')->delete($heroImage->image_path);
        }
        $heroImage->delete();
        return redirect()->back()->with('success', 'Satu gambar hero berhasil dihapus.');
    }

    // --- FUNGSI DESTINASI WISATA ---
    public function storeDestination(Request $request)
    {
        $request->validate([
            'name' => 'required', 
            'distance_number' => 'required|numeric', 
            'distance_unit' => 'required',
            'description' => 'required',
            'image' => 'required|image'
        ]);

        Destination::create([
            'name' => $request->name,
            'distance' => $request->distance_number . ' ' . $request->distance_unit,
            'description' => $request->description,
            'image_path' => $request->file('image')->store('destinations', 'public')
        ]);

        return redirect()->back()->with('success', 'Destinasi Wisata berhasil ditambahkan!');
    }

    public function updateDestination(Request $request, $id)
    {
        $dest = Destination::findOrFail($id);
        $request->validate([
            'name' => 'required', 
            'distance_number' => 'required|numeric', 
            'distance_unit' => 'required',
            'description' => 'required',
            'image' => 'nullable|image'
        ]);

        $data = [
            'name' => $request->name, 
            'distance' => $request->distance_number . ' ' . $request->distance_unit,
            'description' => $request->description
        ];

        if ($request->hasFile('image')) {
            if(Storage::disk('public')->exists($dest->image_path)) { 
                Storage::disk('public')->delete($dest->image_path); 
            }
            $data['image_path'] = $request->file('image')->store('destinations', 'public');
        }

        $dest->update($data);
        return redirect()->back()->with('success', 'Destinasi berhasil diperbarui!');
    }

    public function destroyDestination($id)
    {
        $dest = Destination::findOrFail($id);
        if(Storage::disk('public')->exists($dest->image_path)) { 
            Storage::disk('public')->delete($dest->image_path); 
            }
        $dest->delete();
        return redirect()->back()->with('success', 'Destinasi berhasil dihapus!');
    }

    // --- FUNGSI GALERI MOMEN ---
    public function storeGallery(Request $request)
    {
        $request->validate(['images.*' => 'required|image']);
        if ($request->hasFile('images')) {
            foreach($request->file('images') as $img) {
                GalleryImage::create(['image_path' => $img->store('galleries', 'public')]);
            }
        }
        return redirect()->back()->with('success', 'Foto Galeri Momen ditambahkan!');
    }

    public function destroyGallery($id)
    {
        $gal = GalleryImage::findOrFail($id);
        if(Storage::disk('public')->exists($gal->image_path)) { 
            Storage::disk('public')->delete($gal->image_path); 
        }
        $gal->delete();
        return redirect()->back()->with('success', 'Foto Galeri berhasil dihapus!');
    }
}