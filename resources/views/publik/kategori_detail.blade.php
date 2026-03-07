<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori {{ $category->name }} - Dieng Hotel</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; color: #1d1d1f; overflow-x: hidden; background-color: #f8f8fb; }
        .bg-mesh { position: fixed; inset: 0; z-index: -1; }
        .orb-1 { position: absolute; top: -10%; left: 20%; width: 40vw; height: 40vw; background: rgba(59, 130, 246, 0.2); border-radius: 50%; filter: blur(120px); animation: float 10s ease-in-out infinite alternate; }
        @keyframes float { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(20px, 30px) scale(1.1); } }
        .glass-nav { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(30px); border: 1px solid rgba(255, 255, 255, 0.8); }
        .glass-card { background: rgba(255, 255, 255, 0.5); backdrop-filter: blur(30px); border: 1px solid rgba(255, 255, 255, 0.8); box-shadow: 0 20px 40px -10px rgba(0,0,0,0.05); }
        .fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="antialiased">

    <div class="bg-mesh"><div class="orb-1"></div></div>

    <div class="fixed top-6 left-0 w-full z-50 flex justify-center px-4">
        <nav class="glass-nav shadow-md rounded-full px-8 py-3.5 w-full max-w-6xl flex justify-between items-center transition-transform hover:scale-[1.01]">
            <a href="/" class="text-xl font-extrabold tracking-tight text-gray-900">Dieng Hotel.</a>
            <div class="hidden md:flex space-x-8 font-bold text-sm text-gray-600">
                <a href="/kategori" class="hover:text-black transition-colors">Semua Kategori</a>
                <span class="text-black">Tipe {{ $category->name }}</span>
            </div>
            <a href="/kategori" class="bg-white/80 border border-gray-200 text-gray-900 px-5 py-2 rounded-full text-sm font-bold hover:bg-white transition shadow-sm">&larr; Kembali</a>
        </nav>
    </div>

    <section class="pt-40 pb-20 relative z-20 min-h-screen">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="mb-12 border-b border-gray-300/50 pb-6 fade-in-up">
                <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight text-gray-900 drop-shadow-sm mb-4">{{ $category->name }}</h1>
                <p class="text-gray-600 text-lg font-medium max-w-3xl">{{ $category->description ?? 'Ruang istirahat eksklusif yang dirancang khusus untuk Anda.' }}</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($category->rooms as $room)
                <div class="group glass-card rounded-[2.5rem] p-4 transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 cursor-pointer fade-in-up" onclick="window.location.href='/kamar/{{ $room->id }}'">
                    <div class="relative h-64 rounded-[2rem] overflow-hidden mb-6 bg-white/40 shadow-inner">
                        @if($room->image)
                            <img src="{{ asset('storage/' . $room->image) }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                        @else
                            <div class="flex items-center justify-center h-full text-gray-500 font-bold">Visual Belum Tersedia</div>
                        @endif
                    </div>
                    <div class="px-4 pb-2">
                        <h3 class="font-extrabold text-2xl tracking-tight text-gray-900 mb-1">{{ $room->name }}</h3>
                        <p class="text-gray-500 font-medium text-sm mb-4">Maksimal {{ $room->capacity }} Orang</p>
                        <div class="flex justify-between items-center pt-4 border-t border-gray-300/50">
                            <span class="text-gray-900 font-extrabold text-xl tracking-tight">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                            <div class="px-4 py-2 bg-black text-white rounded-full font-bold text-sm transition-transform transform group-hover:scale-105">Detail & Pesan</div>
                        </div>
                    </div>
                </div>
                @endforeach
                
                @if($category->rooms->count() == 0)
                    <div class="col-span-full text-center py-20 bg-white/40 rounded-[3rem] shadow-sm">
                        <h3 class="text-2xl font-extrabold text-gray-900 mb-2">Kamar Kosong</h3>
                        <p class="text-gray-600 font-medium">Belum ada kamar yang terdaftar di kategori ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

</body>
</html>