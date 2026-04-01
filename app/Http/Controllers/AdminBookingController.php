<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Setting;
use Carbon\Carbon;

class AdminBookingController extends Controller
{
    // Menampilkan daftar semua pesanan
    public function index()
    {
        $bookings = Booking::with('room.category')->latest()->get();
        return view('admin.pesanan.index', compact('bookings'));
    }

    // Mengubah status pesanan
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

    // --- FUNGSI BARU: CETAK STRUK BUKTI PESANAN ---
    public function cetakStruk($id)
    {
        $booking = Booking::with('room.category')->findOrFail($id);
        $setting = Setting::first();
        
        // Hitung durasi menginap (Berapa Malam)
        $checkin = Carbon::parse($booking->checkin);
        $checkout = Carbon::parse($booking->checkout);
        $malam = $checkin->diffInDays($checkout);
        
        // Jika tamu check-in dan check-out di hari yang sama, hitung 1 malam
        if($malam == 0) { $malam = 1; }

        // Hitung Total Tagihan
        $totalHarga = ($booking->room->price ?? 0) * $malam;

        return view('admin.pesanan.struk', compact('booking', 'setting', 'malam', 'totalHarga'));
    }
}