<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class AdminBookingController extends Controller
{
    // Menampilkan daftar semua pesanan
    public function index()
    {
        // Ambil data pesanan terbaru, sertakan data kamar dan kategorinya
        $bookings = Booking::with('room.category')->latest()->get();
        return view('admin.pesanan.index', compact('bookings'));
    }

    // Mengubah status pesanan (Misal: Pending -> Dikonfirmasi)
    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    // Menghapus data pesanan dari riwayat
    public function destroy($id)
    {
        Booking::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data pesanan berhasil dihapus dari riwayat.');
    }
}