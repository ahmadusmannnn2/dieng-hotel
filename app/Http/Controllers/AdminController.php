<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Category;
use App\Models\RoomImage; 
use App\Models\Booking; // KUNCI PERBAIKAN: Wajib dipanggil untuk grafik & laporan
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AdminController extends Controller
{
    // 1. Fungsi Dashboard (Beranda Admin)
    public function index()
    {
        // KUNCI PERBAIKAN: Menghapus tanda backslash (\) agar tidak error
        $totalRooms = Room::count();
        $totalCategories = Category::count();
        $totalCapacity = Room::sum('capacity'); 
        
        $labels6 = []; $data6 = []; $labels12 = []; $data12 = [];
        $bulanIndo = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $labels6[] = $bulanIndo[$date->month - 1];
            $data6[] = Booking::whereMonth('created_at', $date->month)->whereYear('created_at', $date->year)->count();
        }

        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $labels12[] = $bulanIndo[$date->month - 1];
            $data12[] = Booking::whereMonth('created_at', $date->month)->whereYear('created_at', $date->year)->count();
        }

        $recentBookings = Booking::latest()->take(10)->get();

        return view('admin.dashboard', compact('totalRooms', 'totalCategories', 'totalCapacity', 'labels6', 'data6', 'labels12', 'data12', 'recentBookings'));
    }

    // 2. Fungsi Halaman Kamar (Tabel CRUD)
    public function kamar()
    {
        $rooms = Room::with('category')->latest()->get();
        return view('admin.kamar', compact('rooms'));
    }

    // 3. Fungsi Khusus Cetak Laporan (Tab Baru)
    public function cetakLaporan()
    {
        $totalRooms = Room::count();
        $totalCapacity = Room::sum('capacity');
        
        $labels6 = []; $data6 = [];
        $bulanIndo = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $labels6[] = $bulanIndo[$date->month - 1];
            $data6[] = Booking::whereMonth('created_at', $date->month)->whereYear('created_at', $date->year)->count();
        }

        // Ambil semua riwayat pesanan
        $bookings = Booking::latest()->get();

        return view('admin.cetak', compact('totalRooms', 'totalCapacity', 'labels6', 'data6', 'bookings'));
    }

    public function create()
    {
        $categories = Category::all(); 
        return view('admin.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'capacity' => 'required|numeric',
            'facilities' => 'required',
            'status' => 'required', // <-- TAMBAHAN BARU
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('rooms', 'public');
        }

        Room::create($data);
        return redirect('/admin/kamar')->with('success', 'Kamar baru berhasil ditambahkan!');
    }

    public function show($id)
    {
        $room = Room::with(['category', 'images'])->findOrFail($id);
        return view('admin.show', compact('room'));
    }

    public function edit($id)
    {
        $room = Room::findOrFail($id);
        $categories = Category::all();
        return view('admin.edit', compact('room', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'capacity' => 'required|numeric',
            'facilities' => 'required',
            'status' => 'required', // <-- TAMBAHAN BARU
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($room->image && Storage::disk('public')->exists($room->image)) {
                Storage::disk('public')->delete($room->image);
            }
            $data['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room->update($data);
        return redirect('/admin/kamar')->with('success', 'Data kamar berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);

        if ($room->image && Storage::disk('public')->exists($room->image)) {
            Storage::disk('public')->delete($room->image);
        }

        $room->delete();
        return redirect('/admin/kamar')->with('success', 'Kamar berhasil dihapus!');
    }

    // --- FUNGSI KELOLA GALERI KAMAR ---
    public function uploadGallery(Request $request, $id)
    {
        $request->validate(['images.*' => 'required|image']);
        $room = Room::findOrFail($id);

        if ($request->hasFile('images')) {
            foreach($request->file('images') as $img) {
                $room->images()->create([
                    'image_path' => $img->store('room_galleries', 'public')
                ]);
            }
        }
        return back()->with('success', 'Foto galeri kamar berhasil ditambahkan!');
    }

    public function deleteGallery($id)
    {
        $image = RoomImage::findOrFail($id);
        if(Storage::disk('public')->exists($image->image_path)) { 
            Storage::disk('public')->delete($image->image_path); 
        }
        $image->delete();
        return back()->with('success', 'Foto galeri berhasil dihapus!');
    }
}