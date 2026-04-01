<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pesanan - {{ $booking->nama }}</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; color: #000; }
        .struk-container { background: #fff; max-width: 800px; margin: 2rem auto; padding: 3rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border-top: 8px solid #2563eb; }
        
        @media print {
            body { background-color: #fff; }
            .struk-container { margin: 0; padding: 0; box-shadow: none; border-top: none; max-width: 100%; }
            .no-print { display: none !important; }
            @page { size: A4; margin: 15mm; }
        }
    </style>
</head>
<body>

    <div class="max-w-[800px] mx-auto mt-8 flex justify-between items-center no-print px-4">
        <button onclick="window.close()" class="text-gray-500 hover:text-gray-800 font-bold flex items-center gap-2 transition">
            &larr; Kembali
        </button>
        <div class="flex gap-3">
            <button onclick="kirimStrukWA()" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2.5 px-6 rounded-lg shadow transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.385 0 0 5.385 0 12.031c0 2.126.554 4.197 1.604 6.01L.067 24l6.113-1.606A11.968 11.968 0 0012.031 24c6.646 0 12.031-5.385 12.031-12.031S18.677 0 12.031 0zm0 22.015a9.96 9.96 0 01-5.075-1.378l-.364-.216-3.774.99.99-3.68-.236-.376a9.967 9.967 0 01-1.526-5.324c0-5.503 4.48-9.983 9.985-9.983s9.985 4.48 9.985 9.983-4.482 9.983-9.985 9.983zM17.5 14.548c-.3-.15-1.773-.876-2.046-.976-.273-.101-.473-.15-.673.15-.2.301-.773.976-.946 1.176-.174.201-.348.226-.648.076-2.037-.996-3.486-2.071-4.708-4.148-.173-.296-.019-.456.13-.606.134-.135.3-.35.45-.526.15-.175.2-.3.3-.5s.05-.375-.025-.525c-.075-.15-.673-1.625-.922-2.225-.24-.585-.485-.505-.673-.514l-.574-.01c-.2 0-.523.075-.797.375C5.877 7.55 5 8.376 5 10.027s1.82 3.251 2.07 3.583c.25.332 2.443 3.733 5.918 5.233.826.357 1.47.57 1.972.73.829.263 1.583.226 2.179.137.668-.1 2.046-.837 2.336-1.646.29-.81.29-1.503.204-1.647-.086-.144-.31-.231-.61-.38z"/></svg>
                Kirim via WA
            </button>
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-lg shadow transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak PDF
            </button>
        </div>
    </div>

    <div class="struk-container relative">
        
        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-10 pointer-events-none select-none z-0">
            <h1 class="text-[120px] font-black uppercase transform -rotate-12 whitespace-nowrap">{{ $booking->status }}</h1>
        </div>

        <div class="flex justify-between items-start border-b-2 border-gray-200 pb-8 mb-8 relative z-10">
            <div class="flex items-center gap-4">
                @if(!empty($setting->logo))
                    <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo" class="h-16 object-contain">
                @endif
                <div>
                    <h2 class="text-3xl font-extrabold tracking-tight text-gray-900">{{ $setting->hotel_name ?? 'Dieng Hotel' }}</h2>
                    <p class="text-sm text-gray-500 mt-1 max-w-xs">{{ $setting->address ?? 'Alamat Hotel' }}</p>
                    <p class="text-sm text-gray-500 font-medium">WA: {{ $setting->whatsapp ?? '-' }} | Email: {{ $setting->email ?? '-' }}</p>
                </div>
            </div>
            <div class="text-right">
                <h1 class="text-4xl font-black text-gray-200 uppercase tracking-widest mb-2">INVOICE</h1>
                <p class="text-sm font-bold text-gray-800">No: INV-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                <p class="text-sm text-gray-500">Tanggal: {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-8 mb-8 relative z-10">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Ditagihkan Kepada:</p>
                <p class="text-lg font-extrabold text-gray-900">{{ $booking->nama }}</p>
                <p class="text-sm text-gray-600 mt-1">{{ $booking->telepon ?? 'Nomor Telepon Tidak Tersedia' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Check-In</p>
                        <p class="text-sm font-bold text-gray-900 mt-1">{{ \Carbon\Carbon::parse($booking->checkin)->format('d M Y') }}</p>
                        <p class="text-xs text-gray-500">{{ $setting->checkin_time ?? '14:00 WIB' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Check-Out</p>
                        <p class="text-sm font-bold text-gray-900 mt-1">{{ \Carbon\Carbon::parse($booking->checkout)->format('d M Y') }}</p>
                        <p class="text-xs text-gray-500">{{ $setting->checkout_time ?? '12:00 WIB' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-8 relative z-10">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-widest border-b-2 border-gray-200 rounded-tl-lg">Deskripsi Kamar</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-widest border-b-2 border-gray-200 text-center">Durasi</th>
                        <th class="py-3 px-4 text-xs font-bold text-gray-500 uppercase tracking-widest border-b-2 border-gray-200 text-right rounded-tr-lg">Harga / Malam</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-gray-100">
                        <td class="py-4 px-4">
                            <p class="font-extrabold text-gray-900 text-lg">{{ $booking->room->name ?? 'Kamar Telah Dihapus' }}</p>
                            <p class="text-xs text-gray-500 font-medium mt-1">Kategori: {{ $booking->room->category->name ?? '-' }} | Tamu: {{ $booking->tamu }} Orang</p>
                        </td>
                        <td class="py-4 px-4 text-center font-bold text-gray-700">{{ $malam }} Malam</td>
                        <td class="py-4 px-4 text-right font-bold text-gray-700">Rp {{ number_format($booking->room->price ?? 0, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex justify-between items-end border-t-2 border-gray-200 pt-6 relative z-10">
            <div class="max-w-sm">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Catatan Tamu:</p>
                <p class="text-sm text-gray-600 italic">{{ !empty($booking->catatan) ? '"'.$booking->catatan.'"' : 'Tidak ada catatan khusus.' }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Total Tagihan</p>
                <p class="text-4xl font-black text-blue-600 tracking-tighter">Rp {{ number_format($totalHarga, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="mt-16 text-center text-xs text-gray-400 font-medium relative z-10">
            <p>Terima kasih telah mempercayakan akomodasi Anda kepada kami.</p>
            <p>Dokumen ini merupakan bukti reservasi yang sah.</p>
        </div>

    </div>

    <script>
        function kirimStrukWA() {
            let telepon = "{{ $booking->telepon ?? '' }}";
            if (!telepon || telepon.trim() === '-' || telepon.trim() === '') {
                alert('Tamu ini tidak mencantumkan nomor telepon!');
                return;
            }

            // Rapikan nomor
            let phone = telepon.trim().replace(/\D/g, ''); 
            if (phone.startsWith('0')) { phone = '62' + phone.substring(1); }

            // Template Teks Invoice WA
            let text = `🧾 *INVOICE PEMESANAN*\n`;
            text += `*{{ $setting->hotel_name ?? 'Dieng Hotel' }}*\n`;
            text += `-----------------------------------\n`;
            text += `*No. Invoice:* INV-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}\n`;
            text += `*Nama:* {{ $booking->nama }}\n`;
            text += `*Status:* {{ strtoupper($booking->status) }}\n\n`;
            text += `*Detail Kamar:*\n`;
            text += `Kamar: {{ $booking->room->name ?? 'Kamar' }}\n`;
            text += `Check-In: {{ \Carbon\Carbon::parse($booking->checkin)->format('d M Y') }} ({{ $setting->checkin_time ?? '14:00' }})\n`;
            text += `Check-Out: {{ \Carbon\Carbon::parse($booking->checkout)->format('d M Y') }} ({{ $setting->checkout_time ?? '12:00' }})\n`;
            text += `Durasi: {{ $malam }} Malam\n\n`;
            text += `*TOTAL TAGIHAN: Rp {{ number_format($totalHarga, 0, ',', '.') }}*\n`;
            text += `-----------------------------------\n`;
            text += `Terima kasih! 🙏\nAnda dapat meminta admin untuk mengirimkan file struk PDF jika dibutuhkan.`;

            window.open(`https://wa.me/${phone}?text=${encodeURIComponent(text)}`, '_blank');
        }
    </script>
</body>
</html>