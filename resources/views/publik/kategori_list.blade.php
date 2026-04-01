@php $global_setting = \App\Models\Setting::first(); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kategori | {{ !empty($global_setting->hotel_name) ? $global_setting->hotel_name : 'Dieng Hotel' }}</title>
    
    @if(!empty($global_setting->logo))
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $global_setting->logo) }}">
    @endif

    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; color: #1d1d1f; overflow-x: hidden; background-color: #f8f8fb; }
        .bg-mesh { position: fixed; inset: 0; z-index: -1; }
        .orb-1 { position: absolute; top: -10%; left: -10%; width: 50vw; height: 50vw; background: rgba(59, 130, 246, 0.3); border-radius: 50%; filter: blur(120px); animation: float 15s ease-in-out infinite alternate; }
        .orb-2 { position: absolute; bottom: 10%; right: -5%; width: 40vw; height: 40vw; background: rgba(168, 85, 247, 0.2); border-radius: 50%; filter: blur(140px); animation: float 18s ease-in-out infinite alternate-reverse; }
        @keyframes float { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(40px, 60px) scale(1.1); } }
        .glass-nav { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(30px); border: 1px solid rgba(255, 255, 255, 0.8); }
        .glass-card { background: rgba(255, 255, 255, 0.5); backdrop-filter: blur(30px); border: 1px solid rgba(255, 255, 255, 0.8); box-shadow: 0 20px 40px -10px rgba(0,0,0,0.05); }
        .fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="antialiased selection:bg-blue-200 selection:text-blue-900">

    <div class="bg-mesh"><div class="orb-1"></div><div class="orb-2"></div></div>

    <div class="fixed top-4 md:top-6 left-0 w-full z-50 flex justify-center px-4">
        <nav class="glass-nav shadow-lg rounded-full px-5 md:px-8 py-3 w-full max-w-6xl flex justify-between items-center transition-transform hover:scale-[1.01]">
            
            <a href="/" class="flex items-center gap-3 shrink-0">
                @if(!empty($global_setting->logo))
                    <img src="{{ asset('storage/' . $global_setting->logo) }}" alt="Logo" class="h-8 md:h-10 object-contain">
                @endif
                <span class="text-xl font-extrabold tracking-tight text-gray-900 drop-shadow-sm hidden lg:block">{{ !empty($global_setting->hotel_name) ? $global_setting->hotel_name : 'Dieng Hotel' }}</span>
            </a>
            
            <div class="flex space-x-6 md:space-x-8 font-bold text-sm text-gray-600 items-center justify-center flex-1 lg:flex-none">
                <a href="/" class="hover:text-black transition-colors flex items-center gap-2 group" title="Beranda">
                    <svg class="w-6 h-6 md:w-5 md:h-5 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="hidden md:block group-hover:text-blue-600 transition-colors">Beranda</span>
                </a>
                <a href="/kategori" class="text-blue-600 transition-colors flex items-center gap-2 group" title="Kategori Kamar">
                    <svg class="w-6 h-6 md:w-5 md:h-5 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="hidden md:block transition-colors">Kategori</span>
                </a>
                <a href="/kamar" class="hover:text-black transition-colors flex items-center gap-2 group" title="Daftar Kamar">
                    <svg class="w-6 h-6 md:w-5 md:h-5 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 11h18M3 15h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v9a2 2 0 002 2z"></path></svg>
                    <span class="hidden md:block group-hover:text-blue-600 transition-colors">Kamar</span>
                </a>
            </div>

            <a href="javascript:history.back()" class="bg-white/90 border border-gray-200 text-gray-900 px-4 md:px-5 py-2.5 rounded-full text-sm font-bold hover:bg-white transition transform hover:-translate-x-1 shadow-sm shrink-0 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span class="hidden md:block">Kembali</span>
            </a>
        </nav>
    </div>

    <section class="pt-32 pb-24 relative z-20 min-h-screen">
        <div class="container mx-auto px-6 max-w-7xl">
            
            <div class="text-center mb-16 fade-in-up">
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-gray-900 drop-shadow-sm mb-4">Pilih Kategori Anda</h1>
                <p class="text-gray-600 font-medium text-lg">Sesuaikan penginapan dengan preferensi dan gaya liburan Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($categories as $category)
                <a href="/kategori/{{ $category->id }}" class="group glass-card rounded-[2.5rem] p-4 transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 block fade-in-up border border-white/60">
                    
                    <div class="relative h-64 rounded-[2rem] overflow-hidden mb-6 bg-white/40 shadow-inner">
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                        @endif
                        <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-md text-gray-900 text-xs font-bold px-4 py-2 rounded-full z-10 shadow-sm">
                            {{ $category->rooms_count ?? 0 }} Kamar Tersedia
                        </div>
                    </div>
                    
                    <div class="px-4 pb-4 text-center">
                        <h3 class="font-extrabold text-2xl tracking-tight text-gray-900 mb-2">{{ $category->name }}</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">{{ $category->description }}</p>
                        <div class="inline-block bg-black text-white px-8 py-3 rounded-full font-bold text-sm transition-transform transform group-hover:scale-105 shadow-md">
                            Lihat Tipe Ini
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

        </div>
    </section>

    <footer id="kontak" class="glass-nav mt-10 pt-16 pb-12 relative z-20 border-t border-white shadow-[0_-10px_40px_rgba(0,0,0,0.02)]">
        <div class="container mx-auto px-6 max-w-6xl">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-10 border-b border-gray-300/50 pb-12">
                
                <div>
                    <div class="mb-4 flex items-center gap-3">
                        @if(!empty($global_setting->logo))
                            <img src="{{ asset('storage/' . $global_setting->logo) }}" alt="Logo" class="h-10 object-contain grayscale opacity-80 hover:grayscale-0 hover:opacity-100 transition-all">
                        @endif
                        <h4 class="font-extrabold text-2xl md:text-3xl tracking-tight text-blue-600 drop-shadow-sm">{{ $global_setting->hotel_name ?? 'Dieng Hotel' }}</h4>
                    </div>
                    <p class="text-gray-600 mb-4 text-sm leading-relaxed font-medium">Pilihan penginapan cerdas untuk pengalaman liburan yang tak terlupakan. Memadukan keramahtamahan lokal dengan kenyamanan modern.</p>
                    
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($global_setting->address ?? 'Kawasan Wisata Dieng, Wonosobo, Jawa Tengah') }}" 
                       target="_blank" 
                       class="text-gray-700 font-medium text-sm flex items-start gap-3 group/map hover:text-blue-600 transition-colors">
                        <svg class="w-5 h-5 shrink-0 text-red-500 group-hover/map:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span class="underline decoration-dotted decoration-gray-400 group-hover/map:decoration-blue-600">
                            {{ $global_setting->address ?? 'Kawasan Wisata Dieng, Wonosobo, Jawa Tengah' }}
                        </span>
                    </a>
                </div>
                
                <div>
                    <h4 class="font-bold text-lg mb-6 text-gray-900 drop-shadow-sm">Navigasi Cepat</h4>
                    <ul class="space-y-4 text-sm font-bold text-gray-600">
                        <li><a href="/#beranda" class="hover:text-blue-600 transition-colors flex items-center gap-2 group"><svg class="w-4 h-4 shrink-0 text-blue-500 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg> <span>Beranda</span></a></li>
                        <li><a href="/#profil" class="hover:text-blue-600 transition-colors flex items-center gap-2 group"><svg class="w-4 h-4 shrink-0 text-blue-500 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg> <span>Tentang Kami</span></a></li>
                        <li><a href="/kategori" class="hover:text-blue-600 transition-colors flex items-center gap-2 group"><svg class="w-4 h-4 shrink-0 text-blue-500 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg> <span>Daftar Kategori</span></a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-6 text-gray-900 drop-shadow-sm">Terhubung Bersama Kami</h4>
                    <ul class="space-y-4 text-sm font-bold text-gray-600">
                        <li>
                            <a href="https://wa.me/{{ $global_setting->whatsapp ?? '6285117225037' }}" target="_blank" class="flex items-center gap-3 p-2 rounded-xl hover:bg-green-50 transition-all group">
                                <svg class="w-6 h-6 shrink-0 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.385 0 0 5.385 0 12.031c0 2.126.554 4.197 1.604 6.01L.067 24l6.113-1.606A11.968 11.968 0 0012.031 24c6.646 0 12.031-5.385 12.031-12.031S18.677 0 12.031 0zm0 22.015a9.96 9.96 0 01-5.075-1.378l-.364-.216-3.774.99.99-3.68-.236-.376a9.967 9.967 0 01-1.526-5.324c0-5.503 4.48-9.983 9.985-9.983s9.985 4.48 9.985 9.983-4.482 9.983-9.985 9.983zM17.5 14.548c-.3-.15-1.773-.876-2.046-.976-.273-.101-.473-.15-.673.15-.2.301-.773.976-.946 1.176-.174.201-.348.226-.648.076-2.037-.996-3.486-2.071-4.708-4.148-.173-.296-.019-.456.13-.606.134-.135.3-.35.45-.526.15-.175.2-.3.3-.5s.05-.375-.025-.525c-.075-.15-.673-1.625-.922-2.225-.24-.585-.485-.505-.673-.514l-.574-.01c-.2 0-.523.075-.797.375C5.877 7.55 5 8.376 5 10.027s1.82 3.251 2.07 3.583c.25.332 2.443 3.733 5.918 5.233.826.357 1.47.57 1.972.73.829.263 1.583.226 2.179.137.668-.1 2.046-.837 2.336-1.646.29-.81.29-1.503.204-1.647-.086-.144-.31-.231-.61-.38z"/></svg>
                                <span class="group-hover:text-green-600 transition-colors">{{ $global_setting->whatsapp ?? '085117225037' }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="mailto:{{ $global_setting->email ?? 'ahmadusmannnn@gmail.com' }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-blue-50 transition-all group">
                                <svg class="w-6 h-6 shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                <span class="group-hover:text-blue-600 transition-colors">{{ $global_setting->email ?? 'ahmadusmannnn@gmail.com' }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://instagram.com/{{ !empty($global_setting->instagram) ? str_replace('@', '', $global_setting->instagram) : 'dienghotel' }}" target="_blank" class="flex items-center gap-3 p-2 rounded-xl hover:bg-pink-50 transition-all group">
                                <svg class="w-6 h-6 shrink-0 text-pink-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.88z"/></svg>
                                <span class="group-hover:text-pink-600 transition-colors">{{ $global_setting->instagram ?? '@dienghotel' }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="text-center text-gray-500 text-xs font-bold tracking-widest uppercase">
                © {{ date('Y') }} {{ $global_setting->hotel_name ?? 'Dieng Hotel' }}. Dirancang dengan presisi.
            </div>
        </div>
    </footer>

</body>
</html>