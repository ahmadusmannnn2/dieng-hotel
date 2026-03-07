<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        // Mengambil semua data kamar
        $rooms = Room::with('category')->latest()->get();
        
        // --- FITUR KREATIF: Menghitung Statistik untuk Dashboard ---
        $totalRooms = Room::count();
        $totalCategories = Category::count();
        $totalCapacity = Room::sum('capacity'); // Menghitung total daya tampung hotel
        
        return view('admin.dashboard', compact('rooms', 'totalRooms', 'totalCategories', 'totalCapacity'));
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
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('rooms', 'public');
        }

        Room::create($data);
        return redirect('/admin')->with('success', 'Kamar baru berhasil ditambahkan!');
    }

    public function show($id)
    {
        $room = Room::with('category')->findOrFail($id);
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
        return redirect('/admin')->with('success', 'Data kamar berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);

        if ($room->image && Storage::disk('public')->exists($room->image)) {
            Storage::disk('public')->delete($room->image);
        }

        $room->delete();
        return redirect('/admin')->with('success', 'Kamar berhasil dihapus!');
    }
}