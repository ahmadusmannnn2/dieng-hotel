<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $room->name }} - Dieng Hotel</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; color: #1d1d1f; overflow-x: hidden; background-color: #f8f8fb; }
        .bg-mesh { position: fixed; inset: 0; z-index: -1; }
        .orb-1 { position: absolute; top: -10%; left: -10%; width: 50vw; height: 50vw; background: rgba(59, 130, 246, 0.3); border-radius: 50%; filter: blur(120px); animation: float 15s ease-in-out infinite alternate; }
        @keyframes float { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(40px, 60px) scale(1.1); } }
        .glass-panel { background: rgba(255, 255, 255, 0.65); backdrop-filter: blur(40px); border: 1px solid rgba(255, 255, 255, 0.9); box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.08), inset 0 0 0 1px rgba(255, 255, 255, 0.5); }
        .fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Menyembunyikan Scrollbar tapi tetap bisa di-scroll */
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="antialiased p-4 md:p-8 flex items-center justify-center min-h-screen">

    <div class="bg-mesh"><div class="orb-1"></div></div>

    <a href="/#kamar" class="fixed top-6 left-6 md:top-8 md:left-8 bg-white/80 backdrop-blur-md text-black px-5 py-2.5 rounded-full text-sm font-bold shadow-md hover:bg-white hover:scale-105 transition-all z-50 flex items-center gap-2 border border-white">
        &larr; <span class="hidden md:inline">Kembali</span>
    </a>

    <div class="w-full max-w-5xl glass-panel rounded-[3rem] overflow-hidden flex flex-col lg:flex-row fade-in-up mt-16 md:mt-0">
        
        <div class="lg:w-1/2 p-6 md:p-10 flex flex-col justify-center">
            
            <div class="mb-4">
                <span class="bg-blue-100 text-blue-700 px-4 py-1.5 rounded-full text-xs font-extrabold tracking-widest uppercase border border-blue-200">{{ $room->category->name }}</span>
            </div>
            
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-gray-900 mb-6 drop-shadow-sm">{{ $room->name }}</h1>

            <div class="w-full aspect-[4/3] rounded-[2rem] overflow-hidden shadow-lg bg-white/40 mb-4 border border-white">
                @if($room->image)
                    <img id="mainImage" src="{{ asset('storage/' . $room->image) }}" class="w-full h-full object-cover transition-opacity duration-500">
                @else
                    <div class="flex items-center justify-center h-full text-gray-500 font-bold">Visual Belum Tersedia</div>
                @endif
            </div>

            <div class="flex gap-3 overflow-x-auto pb-2 pt-1 scrollbar-hide">
                @if($room->image)
                    <img src="{{ asset('storage/' . $room->image) }}" onclick="changeImage(this.src)" class="w-20 h-20 shrink-0 rounded-[1rem] object-cover border-[3px] border-white hover:border-blue-400 shadow-sm cursor-pointer hover:opacity-80 transition">
                @endif

                @if($room->images && $room->images->count() > 0)
                    @foreach($room->images as $img)
                        <img src="{{ asset('storage/' . $img->image_path) }}" onclick="changeImage(this.src)" class="w-20 h-20 shrink-0 rounded-[1rem] object-cover border-[3px] border-white hover:border-blue-400 shadow-sm cursor-pointer hover:opacity-80 transition">
                    @endforeach
                @endif
            </div>
        </div>

        <div class="lg:w-1/2 bg-white/60 backdrop-blur-xl p-8 md:p-12 border-l border-white/50 flex flex-col">
            
            <div class="mb-8 border-b border-gray-200 pb-6 flex justify-between items-center">
                <div>
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-widest mb-1">Tarif Menginap</p>
                    <p class="text-3xl font-extrabold tracking-tighter text-black">Rp {{ number_format($room->price, 0, ',', '.') }}<span class="text-sm font-medium">/malam</span></p>
                </div>
                <div class="bg-black text-white px-5 py-2 rounded-full text-center">
                    <span class="block text-xs text-gray-400 font-bold uppercase">Kapasitas</span>
                    <span class="font-bold text-lg">{{ $room->capacity }} Orang</span>
                </div>
            </div>

            <div class="mb-8 flex-1">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Fasilitas Premium</h3>
                
                @php 
                    $fasilitasArray = explode(',', $room->facilities); 
                @endphp
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($fasilitasArray as $fasilitas)
                    @php
                        $f = strtolower(trim($fasilitas));
                        // Default Checkmark
                        $iconSvg = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>';
                        
                        if (str_contains($f, 'wifi') || str_contains($f, 'internet')) {
                            $iconSvg = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path></svg>';
                        } elseif (str_contains($f, 'mushola') || str_contains($f, 'masjid')) {
                            $iconSvg = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2L3 9h3v11h12V9h3L12 2zm0 4.5a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path></svg>';
                        } elseif (str_contains($f, 'ac') || str_contains($f, 'pendingin')) {
                            $iconSvg = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18m0-18l-3 3m3-3l3 3M6.5 6.5L17.5 17.5m-11 0L17.5 6.5M3 12h18"></path></svg>';
                        } elseif (str_contains($f, 'tv') || str_contains($f, 'televisi')) {
                            $iconSvg = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>';
                        } elseif (str_contains($f, 'sarapan') || str_contains($f, 'makan')) {
                            $iconSvg = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
                        } elseif (str_contains($f, 'mandi') || str_contains($f, 'air')) {
                            $iconSvg = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>';
                        }
                    @endphp
                    <div class="flex items-center gap-3 bg-white/80 p-3 rounded-2xl border border-white shadow-sm hover:shadow-md transition">
                        <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center shrink-0">
                            {!! $iconSvg !!}
                        </div>
                        <span class="text-gray-800 font-semibold text-sm">{{ trim($fasilitas) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            @if(isset($room->status) && $room->status == 'Penuh')
                <button disabled class="block w-full text-center bg-gray-400 text-white font-extrabold text-lg py-5 rounded-full shadow-inner cursor-not-allowed mt-auto border-2 border-gray-300">
                    Kamar Sedang Penuh (Sold Out)
                </button>
            @else
                <a href="/pesan/{{ $room->id }}" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-lg py-5 rounded-full shadow-lg shadow-blue-500/30 transition-transform transform hover:scale-[1.02] active:scale-95 mt-auto">
                    Mulai Reservasi Kamar
                </a>
            @endif
        </div>
    </div>

    <script>
        function changeImage(src) {
            const mainImg = document.getElementById('mainImage');
            mainImg.style.opacity = 0;
            setTimeout(() => {
                mainImg.src = src;
                mainImg.style.opacity = 1;
            }, 200);
        }
    </script>
</body>
</html>