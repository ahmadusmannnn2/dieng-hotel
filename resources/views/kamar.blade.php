<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan {{ $room->name }} - Dieng Hotel</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; color: #1d1d1f; overflow-x: hidden; background-color: #f8f8fb; }
        .bg-mesh { position: fixed; inset: 0; z-index: -1; }
        .orb-1 { position: absolute; top: -10%; left: -10%; width: 50vw; height: 50vw; background: rgba(59, 130, 246, 0.3); border-radius: 50%; filter: blur(120px); animation: float 15s ease-in-out infinite alternate; }
        .orb-2 { position: absolute; bottom: 10%; right: -5%; width: 40vw; height: 40vw; background: rgba(168, 85, 247, 0.2); border-radius: 50%; filter: blur(140px); animation: float 18s ease-in-out infinite alternate-reverse; }
        @keyframes float { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(40px, 60px) scale(1.1); } }
        
        .glass-panel { background: rgba(255, 255, 255, 0.65); backdrop-filter: blur(40px); border: 1px solid rgba(255, 255, 255, 0.9); box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.08), inset 0 0 0 1px rgba(255, 255, 255, 0.5); }
        
        /* Desain Input Formulir yang Sangat Rapi */
        .input-form { background-color: #ffffff; border: 1px solid #e5e7eb; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
        .input-form:focus { border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15); outline: none; }
        
        .fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="antialiased p-4 md:p-8 flex items-center justify-center min-h-screen">

    <div class="bg-mesh"><div class="orb-1"></div><div class="orb-2"></div></div>

    <a href="/" class="fixed top-6 left-6 md:top-8 md:left-8 bg-white/80 backdrop-blur-md text-black px-5 py-2.5 rounded-full text-sm font-bold shadow-md hover:bg-white hover:scale-105 transition-all z-50 flex items-center gap-2 border border-white">
        &larr; <span class="hidden md:inline">Kembali</span>
    </a>

    <div class="w-full max-w-6xl glass-panel rounded-[2.5rem] overflow-hidden flex flex-col lg:flex-row fade-in-up mt-16 lg:mt-0">
        
        <div class="lg:w-1/2 p-6 md:p-10 flex flex-col justify-center">
            <div class="mb-6">
                <span class="bg-blue-100 text-blue-700 px-4 py-1.5 rounded-full text-xs font-extrabold tracking-widest uppercase border border-blue-200">
                    {{ $room->category->name }}
                </span>
            </div>
            
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-gray-900 mb-6 drop-shadow-sm">
                {{ $room->name }}
            </h1>

            <div class="w-full aspect-video rounded-[2rem] overflow-hidden shadow-lg bg-white/40 mb-8 border border-white relative group">
                @if($room->image)
                    <img src="{{ asset('storage/' . $room->image) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                @else
                    <div class="flex items-center justify-center h-full text-gray-400 font-bold">Visual Belum Tersedia</div>
                @endif
            </div>

            <div class="bg-white/80 backdrop-blur-md p-6 rounded-[1.5rem] border border-white shadow-sm">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Fasilitas Termasuk</h3>
                <p class="text-gray-800 font-medium leading-relaxed">{{ $room->facilities }}</p>
            </div>
        </div>

        <div class="lg:w-1/2 bg-white/70 backdrop-blur-xl p-8 md:p-12 border-l border-white/50 flex flex-col">
            
            <div class="mb-8">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-widest mb-1">Tarif Menginap</p>
                <p class="text-4xl font-extrabold tracking-tighter text-black">Rp {{ number_format($room->price, 0, ',', '.') }}<span class="text-base text-gray-500 font-medium tracking-normal">/malam</span></p>
            </div>

            <h3 class="text-xl font-extrabold text-gray-900 mb-6 border-b border-gray-200 pb-4">Formulir Reservasi</h3>

            <form id="bookingForm" class="space-y-6 flex-1 flex flex-col" onsubmit="sendToWhatsApp(event)">
                
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Nama Pemesan</label>
                    <input type="text" id="nama" required placeholder="Masukkan nama lengkap Anda..." class="input-form w-full rounded-xl p-3.5 text-gray-900 font-semibold text-sm">
                </div>

                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Check-in</label>
                        <input type="date" id="checkin" required class="input-form w-full rounded-xl p-3.5 text-gray-900 font-semibold text-sm">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Check-out</label>
                        <input type="date" id="checkout" required class="input-form w-full rounded-xl p-3.5 text-gray-900 font-semibold text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Jumlah Tamu</label>
                    <select id="tamu" required class="input-form w-full rounded-xl p-3.5 text-gray-900 font-semibold text-sm appearance-none cursor-pointer">
                        <option value="" disabled selected>Pilih jumlah tamu...</option>
                        @for($i = 1; $i <= $room->capacity; $i++)
                            <option value="{{ $i }}">{{ $i }} Orang</option>
                        @endfor
                        <option value="Lebih">Lebih dari {{ $room->capacity }} Orang</option>
                    </select>
                </div>

                <div class="pt-8 mt-auto">
                    <button type="submit" class="w-full bg-black text-white hover:bg-gray-800 font-extrabold text-base py-4 px-8 rounded-xl shadow-lg transition-transform transform hover:-translate-y-1 flex items-center justify-center gap-3">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.385 0 0 5.385 0 12.031c0 2.126.554 4.197 1.604 6.01L.067 24l6.113-1.606A11.968 11.968 0 0012.031 24c6.646 0 12.031-5.385 12.031-12.031S18.677 0 12.031 0zm0 22.015a9.96 9.96 0 01-5.075-1.378l-.364-.216-3.774.99.99-3.68-.236-.376a9.967 9.967 0 01-1.526-5.324c0-5.503 4.48-9.983 9.985-9.983s9.985 4.48 9.985 9.983-4.482 9.983-9.985 9.983zm5.474-7.468c-.3-.15-1.773-.876-2.046-.976-.273-.101-.473-.15-.673.15-.2.301-.773.976-.946 1.176-.174.201-.348.226-.648.076-2.037-.996-3.486-2.071-4.708-4.148-.173-.296-.019-.456.13-.606.134-.135.3-.35.45-.526.15-.175.2-.3.3-.5s.05-.375-.025-.525c-.075-.15-.673-1.625-.922-2.225-.24-.585-.485-.505-.673-.514l-.574-.01c-.2 0-.523.075-.797.375C5.877 7.55 5 8.376 5 10.027s1.82 3.251 2.07 3.583c.25.332 2.443 3.733 5.918 5.233.826.357 1.47.57 1.972.73.829.263 1.583.226 2.179.137.668-.1 2.046-.837 2.336-1.646.29-.81.29-1.503.204-1.647-.086-.144-.31-.231-.61-.38z"/></svg>
                        Kirim Pesanan via WA
                    </button>
                    <p class="text-center text-xs text-gray-400 font-bold mt-4 tracking-widest uppercase">Admin Akan Segera Merespon</p>
                </div>
            </form>
        </div>
    </div>

    <script>
        function sendToWhatsApp(event) {
            event.preventDefault();
            const nama = document.getElementById('nama').value;
            const checkin = document.getElementById('checkin').value;
            const checkout = document.getElementById('checkout').value;
            const tamu = document.getElementById('tamu').value;
            const namaKamar = "{{ $room->name }}";
            const kategori = "{{ $room->category->name }}";
            
            const pesan = `Halo Admin Dieng Hotel! 🏨\n\nSaya ingin menanyakan ketersediaan kamar dengan detail berikut:\n\n*Informasi Kamar:*\n- Tipe: ${kategori}\n- Nama Kamar: ${namaKamar}\n\n*Data Pemesan:*\n- Atas Nama: ${nama}\n- Tanggal Check-in: ${checkin}\n- Tanggal Check-out: ${checkout}\n- Jumlah Tamu: ${tamu}\n\nApakah kamar ini tersedia? Terima kasih!`;
            const teksWA = encodeURIComponent(pesan);
            
            // Ganti 08 menjadi 628
            let phone = "085117225037"; //
            if(phone.startsWith("0")) {
                phone = "62" + phone.slice(1);
            }

            window.open(`https://wa.me/${phone}?text=${teksWA}`, '_blank');
        }
    </script>
</body>
</html>