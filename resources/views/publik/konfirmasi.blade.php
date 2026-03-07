<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan - Dieng Hotel</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f8fb; color: #1d1d1f; overflow-x: hidden;}
        .bg-mesh { position: fixed; inset: 0; z-index: -1; }
        .orb-1 { position: absolute; top: -10%; left: -10%; width: 50vw; height: 50vw; background: rgba(59, 130, 246, 0.3); border-radius: 50%; filter: blur(120px); animation: float 15s ease-in-out infinite alternate; }
        .glass-panel { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(40px); border: 1px solid rgba(255, 255, 255, 0.9); box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.08); }
        .fade-in-up { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="antialiased p-4 md:p-8 flex items-center justify-center min-h-screen">

    <div class="bg-mesh"><div class="orb-1"></div></div>

    <div class="w-full max-w-2xl glass-panel rounded-[3rem] p-8 md:p-14 text-center fade-in-up">
        
        <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm border border-green-200">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>

        <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 mb-2">Data Tersimpan!</h1>
        <p class="text-gray-500 font-medium mb-10">Satu langkah terakhir. Silakan kirim data ini ke WhatsApp Admin agar pesanan segera diproses.</p>

        <div class="bg-white/60 backdrop-blur-md rounded-[2rem] p-8 text-left mb-10 border border-white shadow-sm">
            <h3 class="text-sm font-extrabold text-blue-600 uppercase tracking-widest mb-6 border-b border-gray-200 pb-3">Ringkasan Pesanan (#{{ $booking->id }})</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div><span class="text-xs text-gray-400 block font-bold uppercase">Pemesan</span> <span class="font-extrabold text-gray-900 text-lg">{{ $booking->nama }}</span></div>
                    <div><span class="text-xs text-gray-400 block font-bold uppercase">Kontak</span> <span class="font-bold text-gray-700">{{ $booking->telepon }} <br> <span class="text-sm font-normal">{{ $booking->email }}</span></span></div>
                </div>
                <div class="space-y-4">
                    <div><span class="text-xs text-gray-400 block font-bold uppercase">Kamar & Tamu</span> <span class="font-bold text-gray-900">{{ $booking->room->name }} ({{ $booking->tamu }} Org)</span></div>
                    <div class="flex gap-4">
                        <div><span class="text-xs text-gray-400 block font-bold uppercase">Check-in</span> <span class="font-bold text-gray-900">{{ date('d M Y', strtotime($booking->checkin)) }}</span></div>
                        <div><span class="text-xs text-gray-400 block font-bold uppercase">Check-out</span> <span class="font-bold text-gray-900">{{ date('d M Y', strtotime($booking->checkout)) }}</span></div>
                    </div>
                    @if($booking->catatan)
                        <div><span class="text-xs text-gray-400 block font-bold uppercase">Catatan</span> <span class="font-medium text-gray-700 italic">"{{ $booking->catatan }}"</span></div>
                    @endif
                </div>
            </div>
        </div>

        @php
            $catatanPesan = $booking->catatan ? "\n- Catatan: " . $booking->catatan : "";
            $teksWA = "Halo Admin Dieng Hotel! 🏨\n\nSaya telah membuat pesanan dengan ID *#" . $booking->id . "*. Berikut detailnya:\n\n*Kamar:*\n- Tipe: " . $booking->room->name . "\n\n*Pemesan:*\n- Nama: " . $booking->nama . "\n- Telepon: " . $booking->telepon . "\n- Email: " . $booking->email . "\n- Check-in: " . date('d/m/Y', strtotime($booking->checkin)) . "\n- Check-out: " . date('d/m/Y', strtotime($booking->checkout)) . "\n- Tamu: " . $booking->tamu . " Orang" . $catatanPesan . "\n\nMohon konfirmasinya. Terima kasih!";
            
            // Format nomor WA (ganti 08 jadi 628 jika perlu)
            $noWA = "6285117225037"; 
            $linkWA = "https://wa.me/" . $noWA . "?text=" . urlencode($teksWA);
        @endphp

        <a href="{{ $linkWA }}" target="_blank" class="block w-full bg-[#25D366] hover:bg-[#1ebd5b] text-white font-extrabold text-lg py-5 rounded-full shadow-lg shadow-green-500/30 transition-transform transform hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-3">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.385 0 0 5.385 0 12.031c0 2.126.554 4.197 1.604 6.01L.067 24l6.113-1.606A11.968 11.968 0 0012.031 24c6.646 0 12.031-5.385 12.031-12.031S18.677 0 12.031 0zm0 22.015a9.96 9.96 0 01-5.075-1.378l-.364-.216-3.774.99.99-3.68-.236-.376a9.967 9.967 0 01-1.526-5.324c0-5.503 4.48-9.983 9.985-9.983s9.985 4.48 9.985 9.983-4.482 9.983-9.985 9.983zm5.474-7.468c-.3-.15-1.773-.876-2.046-.976-.273-.101-.473-.15-.673.15-.2.301-.773.976-.946 1.176-.174.201-.348.226-.648.076-2.037-.996-3.486-2.071-4.708-4.148-.173-.296-.019-.456.13-.606.134-.135.3-.35.45-.526.15-.175.2-.3.3-.5s.05-.375-.025-.525c-.075-.15-.673-1.625-.922-2.225-.24-.585-.485-.505-.673-.514l-.574-.01c-.2 0-.523.075-.797.375C5.877 7.55 5 8.376 5 10.027s1.82 3.251 2.07 3.583c.25.332 2.443 3.733 5.918 5.233.826.357 1.47.57 1.972.73.829.263 1.583.226 2.179.137.668-.1 2.046-.837 2.336-1.646.29-.81.29-1.503.204-1.647-.086-.144-.31-.231-.61-.38z"/></svg>
            Lanjut ke WhatsApp Admin
        </a>
        <a href="/" class="block mt-6 text-sm font-bold text-gray-500 hover:text-black transition">Selesai & Kembali ke Beranda</a>
    </div>

</body>
</html>