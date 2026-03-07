<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PengelolaController extends Controller
{
    public function index()
    {
        $admins = User::all();
        $global_setting = Setting::first();
        return view('admin.pengelola.index', compact('admins', 'global_setting'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Admin baru berhasil ditambahkan!');
    }

    public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:8'
        ]);

        $admin = User::findOrFail($id);
        $admin->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password admin berhasil diubah!');
    }

    public function destroy($id)
    {
        $admin = User::findOrFail($id);

        // Proteksi 1: Jangan biarkan admin menghapus dirinya sendiri
        if ($admin->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri saat sedang login!');
        }

        // Proteksi 2: Harus ada minimal 1 admin di dalam sistem
        if (User::count() <= 1) {
            return back()->with('error', 'Gagal! Harus tersisa minimal 1 admin di dalam sistem.');
        }

        $admin->delete();
        return back()->with('success', 'Admin berhasil dihapus dari sistem.');
    }
}