<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        // Mengambil semua kategori beserta jumlah kamar di dalamnya
        $categories = Category::withCount('rooms')->latest()->get();
        return view('admin.kategori.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable'
        ]);

        Category::create($request->all());
        return redirect('/admin/kategori')->with('success', 'Kategori tipe kamar baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.kategori.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        
        $request->validate([
            'name' => 'required',
            'description' => 'nullable'
        ]);

        $category->update($request->all());
        return redirect('/admin/kategori')->with('success', 'Nama kategori berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        // Catatan: Karena di database kita pakai onDelete('cascade'), 
        // menghapus kategori otomatis menghapus kamar di dalamnya.
        $category->delete();
        
        return redirect('/admin/kategori')->with('success', 'Kategori dan seluruh kamarnya berhasil dihapus!');
    }
}