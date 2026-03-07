<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail - {{ $room->name }}</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; color: #1d1d1f; overflow-x: hidden; }
        
        /* Background Animasi Mesh Gradient */
        .bg-mesh { position: fixed; inset: 0; z-index: -1; background-color: #f5f5f7; }
        .orb-1 { position: absolute; top: -10%; left: -10%; width: 50vw; height: 50vw; background: rgba(59, 130, 246, 0.4); border-radius: 50%; filter: blur(100px); animation: float 10s ease-in-out infinite alternate; }
        .orb-2 { position: absolute; bottom: -10%; right: -10%; width: 40vw; height: 40vw; background: rgba(168, 85, 247, 0.3); border-radius: 50%; filter: blur(120px); animation: float 12s ease-in-out infinite alternate-reverse; }
        .orb-3 { position: absolute; top: 30%; left: 40%; width: 30vw; height: 30vw; background: rgba(249, 115, 22, 0.25); border-radius: 50%; filter: blur(90px); animation: float 14s ease-in-out infinite alternate; }
        @keyframes float { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(30px, 50px) scale(1.1); } }

        /* Kaca Super Jernih & Asik */
        .glass-panel { 
            background: rgba(255, 255, 255, 0.45); 
            backdrop-filter: blur(40px); -webkit-backdrop-filter: blur(40px); 
            border: 1px solid rgba(255, 255, 255, 0.8); 
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.2), inset 0 0 0 1px rgba(255, 255, 255, 0.5);
        }
        .fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="antialiased p-4 md:p-10 flex items-center justify-center min-h-screen">

    <div class="bg-mesh"><div class="orb-1"></div><div class="orb-2"></div><div class="orb-3"></div></div>

    <div class="w-full max-w-5xl glass-panel rounded-[3rem] overflow-hidden flex flex-col md:flex-row fade-in-up">
        
        <div class="md:w-1/2 relative p-4">
            <a href="/admin" class="absolute top-8 left-8 bg-white/60 backdrop-blur-md text-black px-5 py-2.5 rounded-full text-sm font-semibold shadow-sm hover:bg-white transition z-10 flex items-center gap-2 border border-white/50">
                &larr; Kembali
            </a>

            <div class="h-full w-full rounded-[2.5rem] overflow-hidden shadow-inner bg-white/30">
                @if($room->image)
                    <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->name }}" class="w-full h-full object-cover min-h-[400px]">
                @else
                    <div class="flex items-center justify-center h-full min-h-[400px] text-gray-500 font-medium">Visual Belum Tersedia</div>
                @endif
            </div>
        </div>

        <div class="md:w-1/2 p-10 md:p-14 flex flex-col justify-center bg-transparent">
            
            <div class="mb-4">
                <span class="bg-blue-500/10 text-blue-700 px-4 py-1.5 rounded-full text-xs font-extrabold tracking-widest uppercase border border-blue-500/20 backdrop-blur-sm">
                    {{ $room->category->name }}
                </span>
            </div>

            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-gray-900 mb-6 drop-shadow-sm">
                {{ $room->name }}
            </h1>

            <div class="mb-8">
                <p class="text-sm text-gray-500 font-semibold uppercase tracking-widest mb-1">Mulai dari</p>
                <p class="text-4xl font-extrabold tracking-tighter text-black">Rp {{ number_format($room->price, 0, ',', '.') }}<span class="text-lg text-gray-500 font-medium tracking-normal">/malam</span></p>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-8 border-t border-gray-300/30 pt-8">
                <div class="bg-white/40 backdrop-blur-md p-5 rounded-[1.5rem] border border-white/60 shadow-sm">
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-widest mb-1">Kapasitas</p>
                    <p class="text-lg font-bold text-gray-900">{{ $room->capacity }} Orang</p>
                </div>
                <div class="bg-white/40 backdrop-blur-md p-5 rounded-[1.5rem] border border-white/60 shadow-sm">
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-widest mb-1">Status</p>
                    <p class="text-lg font-bold text-green-600">Siap Huni</p>
                </div>
            </div>

            <div class="mb-10">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-widest mb-3">Fasilitas Ruangan</p>
                <p class="text-gray-700 leading-relaxed text-base bg-white/40 backdrop-blur-md p-6 rounded-[1.5rem] border border-white/60 shadow-sm">
                    {{ $room->facilities }}
                </p>
            </div>

            <div class="mt-auto pt-2">
                <a href="/admin/edit-kamar/{{ $room->id }}" class="block w-full text-center bg-black/90 backdrop-blur-md hover:bg-black text-white font-bold py-4 px-8 rounded-full shadow-xl transition-transform transform hover:scale-[1.02] active:scale-95 text-lg">
                    Edit Pengaturan Kamar
                </a>
            </div>
        </div>
    </div>

</body>
</html>