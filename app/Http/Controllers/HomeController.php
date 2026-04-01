<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Category;
use App\Models\Booking;

class HomeController extends Controller
{
    public function index(Request $request) 
    {
        $unggulan = Room::with(['category', 'images'])->latest()->take(3)->get();
        $capacity = $request->capacity;

        $categories = Category::with(['rooms' => function($query) use ($capacity) {
            $query->with('images'); 
            if ($capacity == '1-2') { $query->whereBetween('capacity', [1, 2]); } 
            elseif ($capacity == '3-4') { $query->whereBetween('capacity', [3, 4]); } 
            elseif ($capacity == '5+') { $query->where('capacity', '>=', 5); }
        }])->get();

        // 👇 TAMBAHKAN 2 BARIS INI UNTUK MENGAMBIL DATA 👇
        $destinations = \App\Models\Destination::latest()->get();
        $galleries = \App\Models\GalleryImage::latest()->get();

        // Pastikan variabelnya dikirim lewat compact
        return view('welcome', compact('unggulan', 'categories', 'destinations', 'galleries'));
    }

    public function kategori()
    {
        $categories = Category::withCount('rooms')->get();
        return view('publik.kategori_list', compact('categories'));
    }

    public function kategoriDetail($id)
    {
        $category = Category::with('rooms')->findOrFail($id);
        return view('publik.kategori_detail', compact('category'));
    }

    public function room($id)
    {
        $room = Room::with('category')->findOrFail($id);
        return view('publik.kamar_detail', compact('room'));
    }

    public function formPesan($room_id)
    {
        $room = Room::findOrFail($room_id);
        return view('publik.form_pesan', compact('room'));
    }

    // UPDATE: Validasi Data Baru
    public function simpanPesanan(Request $request)
    {
        $request->validate([
            'room_id' => 'required',
            'nama' => 'required',
            'email' => 'required|email',
            'telepon' => 'required',
            'checkin' => 'required|date',
            'checkout' => 'required|date|after:checkin',
            'tamu' => 'required',
            'catatan' => 'nullable'
        ]);

        $booking = Booking::create($request->all());
        return redirect('/konfirmasi/' . $booking->id);
    }

    public function konfirmasi($id)
    {
        $booking = Booking::with('room.category')->findOrFail($id);
        return view('publik.konfirmasi', compact('booking'));
    }

    public function semuaKamar(Request $request)
    {
        // Tangkap input pencarian dari form
        $search = $request->input('search');

        // PERBAIKAN 1: Panggil model Setting (sesuai nama file modelmu)
        $global_setting = \App\Models\Setting::first(); 

        // PERBAIKAN 2: Gunakan Room:: (karena sudah di-use di atas)
        $rooms = Room::with('category') 
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                             ->orWhere('capacity', 'like', "%{$search}%")
                             ->orWhereHas('category', function($q) use ($search) {
                                 $q->where('name', 'like', "%{$search}%");
                             });
            })
            ->paginate(12);

        return view('kamar.index', compact('rooms', 'global_setting', 'search'));
    }
}