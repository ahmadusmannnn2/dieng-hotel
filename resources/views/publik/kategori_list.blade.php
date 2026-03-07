<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Kamar - Dieng Hotel</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; color: #1d1d1f; overflow-x: hidden; background-color: #f8f8fb; }
        .bg-mesh { position: fixed; inset: 0; z-index: -1; }
        .orb-1 { position: absolute; top: 10%; left: -10%; width: 40vw; height: 40vw; background: rgba(59, 130, 246, 0.2); border-radius: 50%; filter: blur(100px); animation: float 12s ease-in-out infinite alternate; }
        .orb-2 { position: absolute; bottom: 10%; right: -5%; width: 40vw; height: 40vw; background: rgba(168, 85, 247, 0.2); border-radius: 50%; filter: blur(140px); animation: float 18s ease-in-out infinite alternate-reverse; }
        @keyframes float { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(30px, 40px) scale(1.1); } }
        .glass-nav { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(30px); border: 1px solid rgba(255, 255, 255, 0.8); }
        .glass-card { background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(30px); border: 1px solid rgba(255, 255, 255, 0.9); box-shadow: 0 20px 40px -10px rgba(0,0,0,0.05); }
        .fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="antialiased selection:bg-blue-200 selection:text-blue-900">

    <div class="bg-mesh"><div class="orb-1"></div><div class="orb-2"></div></div>

    <div class="fixed top-6 left-0 w-full z-50 flex justify-center px-4">
        <nav class="glass-nav shadow-md rounded-full px-8 py-3.5 w-full max-w-6xl flex justify-between items-center transition-transform hover:scale-[1.01]">
            <a href="/" class="text-xl font-extrabold tracking-tight text-gray-900 drop-shadow-sm">Dieng Hotel.</a>
            <div class="hidden md:flex space-x-8 font-bold text-sm text-gray-600 items-center">
                <a href="/" class="hover:text-black transition-colors">Beranda</a>
                <a href="/kategori" class="text-black transition-colors">Kategori Kamar</a>
            </div>
            <a href="/" class="bg-white/80 border border-gray-200 text-gray-900 px-5 py-2 rounded-full text-sm font-bold hover:bg-white transition shadow-sm">&larr; Kembali</a>
        </nav>
    </div>

    <section class="pt-40 pb-20 relative z-20 min-h-screen">
        <div class="container mx-auto px-6 max-w-6xl">
            <div class="text-center mb-16 fade-in-up">
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-gray-900 drop-shadow-sm mb-4">Pilih Pengalaman Anda.</h1>
                <p class="text-gray-600 text-lg font-medium max-w-2xl mx-auto">Kami menyediakan berbagai tipe ruang yang disesuaikan dengan kebutuhan istirahat Anda.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($categories as $category)
                @php
                    $catName = strtolower($category->name);
                    $icon = '<svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m3-4h1m-1 4h1m-5 8h5"></path></svg>'; // Gedung default
                    
                    if (str_contains($catName, 'vip') || str_contains($catName, 'suite') || str_contains($catName, 'premium')) {
                        // Ikon Mahkota
                        $icon = '<svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>';
                    } elseif (str_contains($catName, 'family') || str_contains($catName, 'keluarga')) {
                        // Ikon Orang banyak
                        $icon = '<svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>';
                    } elseif (str_contains($catName, 'standard') || str_contains($catName, 'reguler')) {
                        // Ikon Kasur
                        $icon = '<svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>';
                    }
                @endphp

                <div class="group glass-card rounded-[3rem] p-8 transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 cursor-pointer fade-in-up" onclick="window.location.href='/kategori/{{ $category->id }}'">
                    <div class="flex justify-between items-start mb-6">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-white/80 rounded-2xl flex items-center justify-center shadow-sm border border-gray-100">
                                {!! $icon !!}
                            </div>
                            <h2 class="text-3xl font-extrabold tracking-tight text-gray-900">{{ $category->name }}</h2>
                        </div>
                        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-4 py-2 rounded-full mt-2">{{ $category->rooms_count }} Ruang</span>
                    </div>
                    <p class="text-gray-500 font-medium leading-relaxed mb-8 h-12">{{ $category->description ?? 'Nikmati kenyamanan maksimal dengan fasilitas terbaik di kelasnya.' }}</p>
                    <div class="flex items-center text-black font-bold group-hover:text-blue-600 transition-colors">
                        Lihat Daftar Kamar <span class="ml-2 transform group-hover:translate-x-2 transition-transform">&rarr;</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

</body>
</html>