<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ !empty($global_setting->hotel_name) ? $global_setting->hotel_name : 'Dieng Hotel' }} | Pengalaman Menginap Premium</title>
    
    @if(!empty($global_setting->logo))
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $global_setting->logo) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif

    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; color: #1d1d1f; overflow-x: hidden; background-color: #f8f8fb; }
        .bg-mesh { position: fixed; inset: 0; z-index: -1; }
        .orb-1 { position: absolute; top: -10%; left: -10%; width: 50vw; height: 50vw; background: rgba(59, 130, 246, 0.3); border-radius: 50%; filter: blur(120px); animation: float 15s ease-in-out infinite alternate; }
        .orb-2 { position: absolute; bottom: 10%; right: -5%; width: 40vw; height: 40vw; background: rgba(168, 85, 247, 0.2); border-radius: 50%; filter: blur(140px); animation: float 18s ease-in-out infinite alternate-reverse; }
        @keyframes float { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(40px, 60px) scale(1.1); } }
        .glass-nav { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(30px); border: 1px solid rgba(255, 255, 255, 0.8); }
        .glass-card { background: rgba(255, 255, 255, 0.5); backdrop-filter: blur(30px); border: 1px solid rgba(255, 255, 255, 0.8); box-shadow: 0 20px 40px -10px rgba(0,0,0,0.05), inset 0 0 0 1px rgba(255, 255, 255, 0.5); }
        .fade-in-up { animation: fadeInUp 1s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
        .text-gradient { background: linear-gradient(135deg, #1d1d1f 0%, #434344 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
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
                
                <a href="/kategori" class="hover:text-black transition-colors flex items-center gap-2 group" title="Kategori Kamar">
                    <svg class="w-6 h-6 md:w-5 md:h-5 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="hidden md:block group-hover:text-blue-600 transition-colors">Kategori</span>
                </a>

                <a href="/#kamar" class="hover:text-black transition-colors flex items-center gap-2 group" title="Daftar Kamar">
                    <svg class="w-6 h-6 md:w-5 md:h-5 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 11h18M3 15h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v9a2 2 0 002 2z"></path></svg>
                    <span class="hidden md:block group-hover:text-blue-600 transition-colors">Kamar</span>
                </a>

            </div>

            <a href="/#kamar" class="bg-black/90 backdrop-blur-md text-white px-4 md:px-6 py-2.5 rounded-full text-sm font-bold hover:bg-black transition transform hover:scale-105 shadow-lg shrink-0 flex items-center gap-2">
                <svg class="w-5 h-5 md:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                <span class="hidden md:block">Pesan</span>
            </a>
        </nav>
    </div>

    <header id="beranda" class="relative pt-32 pb-20 lg:pt-44 lg:pb-32 px-4 flex items-center min-h-[95vh]">
        <div class="container mx-auto max-w-7xl relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <div class="lg:col-span-6 text-center lg:text-left fade-in-up">
                    <div class="inline-block bg-blue-100 text-blue-700 font-bold px-4 py-1.5 rounded-full text-xs tracking-widest uppercase mb-6 shadow-sm border border-blue-200">
                        Pengalaman Tak Terlupakan
                    </div>
                    
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold tracking-tighter mb-6 text-gradient leading-tight drop-shadow-sm">
                        {!! !empty($global_setting->hero_title) ? nl2br(e($global_setting->hero_title)) : 'Harmoni Alam &<br>Kenyamanan Sempurna.' !!}
                    </h1>
                    
                    <p class="text-lg md:text-xl text-gray-600 mb-10 max-w-xl mx-auto lg:mx-0 font-medium leading-relaxed">
                        {{ !empty($global_setting->hero_subtitle) ? $global_setting->hero_subtitle : 'Temukan ketenangan di setiap sudut. Dirancang dengan sentuhan modern untuk menyempurnakan cerita liburan Anda di kawasan kami yang asri.' }}
                    </p>

                    <form action="/#kamar" method="GET" class="glass-card p-3 rounded-[2rem] flex flex-col md:flex-row gap-3 items-center shadow-xl hover:shadow-2xl transition max-w-xl mx-auto lg:mx-0">
                        <div class="flex-1 w-full px-4 py-2">
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1 text-left">Pilih Kapasitas Tamu</label>
                            <select name="capacity" class="w-full bg-transparent text-gray-900 font-bold text-lg focus:outline-none cursor-pointer appearance-none">
                                <option value="" {{ request('capacity') == '' ? 'selected' : '' }}>Tampilkan Semua Kamar</option>
                                <option value="1-2" {{ request('capacity') == '1-2' ? 'selected' : '' }}>Untuk 1 - 2 Orang</option>
                                <option value="3-4" {{ request('capacity') == '3-4' ? 'selected' : '' }}>Untuk 3 - 4 Orang</option>
                                <option value="5+" {{ request('capacity') == '5+' ? 'selected' : '' }}>Rombongan (>4 Orang)</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-8 rounded-full shadow-lg transform hover:scale-105 transition">Temukan Kamar</button>
                    </form>
                </div>

                <div class="lg:col-span-6 relative hidden md:block fade-in-up delay-100" 
                     x-data="{ 
                        active: 0, 
                        images: [
                            @if(isset($global_setting) && $global_setting->heroImages && $global_setting->heroImages->count() > 0)
                                @foreach($global_setting->heroImages as $img) '{{ asset('storage/' . $img->image_path) }}', @endforeach
                            @else
                                'https://images.unsplash.com/photo-1582719478250-c89404bb8a0e?q=80&w=1000&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=1000&auto=format&fit=crop'
                            @endif
                        ],
                        timer: null
                     }"
                     x-init="timer = setInterval(() => { active = (active + 1) % images.length }, 4000)"
                     @mouseenter="clearInterval(timer)" 
                     @mouseleave="timer = setInterval(() => { active = (active + 1) % images.length }, 4000)">
                    
                    <div class="relative w-full h-[500px] xl:h-[600px] rounded-[3rem] overflow-hidden shadow-2xl border-[6px] border-white/60 bg-gray-100">
                        <template x-for="(img, index) in images" :key="index">
                            <img :src="img" alt="Visual Penginapan" class="absolute inset-0 w-full h-full object-cover transition-opacity duration-[2000ms]"
                                 x-show="active === index"
                                 x-transition:enter="transition opacity-0 duration-1000"
                                 x-transition:enter-end="opacity-100"
                                 x-transition:leave="transition opacity-100 duration-1000"
                                 x-transition:leave-end="opacity-0">
                        </template>

                        <div class="absolute top-8 right-8 bg-white/80 backdrop-blur-md px-5 py-3 rounded-2xl shadow-lg flex items-center gap-3 z-10">
                            <span class="text-yellow-500 text-2xl">⭐</span>
                            <div>
                                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Rating Tamu</p>
                                <p class="text-sm font-extrabold text-gray-900">5.0 Luar Biasa</p>
                            </div>
                        </div>

                        <div class="absolute bottom-10 left-[-20px] bg-white/90 backdrop-blur-xl px-6 py-4 rounded-[2rem] shadow-xl flex items-center gap-4 border border-white z-10">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-2xl">🍃</div>
                            <div>
                                <p class="text-xs font-bold text-gray-500 uppercase tracking-widest">Suasana Alam</p>
                                <p class="text-lg font-extrabold text-gray-900 tracking-tight">Asri & Tenang</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <section id="profil" class="py-24 relative z-20">
        <div class="container mx-auto px-6 max-w-5xl">
            <div class="glass-card rounded-[3rem] p-10 md:p-16 text-center shadow-lg fade-in-up">
                <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900 mb-6 drop-shadow-sm">Tentang {{ !empty($global_setting->hotel_name) ? $global_setting->hotel_name : 'Dieng Hotel' }}</h2>
                <div class="w-16 h-1.5 bg-blue-500 mx-auto mb-8 rounded-full"></div>
                
                <p class="max-w-3xl mx-auto text-gray-600 leading-relaxed text-lg md:text-xl font-medium mb-12">
                    {{ !empty($global_setting->about_text) ? $global_setting->about_text : 'Kami hadir untuk memberikan pengalaman menginap terbaik dengan harga yang sangat terjangkau. Memadukan keramahtamahan lokal dengan kebersihan fasilitas, ini adalah pilihan tepat bagi Anda yang mencari tempat istirahat yang tenang, strategis, dan nyaman seperti di rumah sendiri.' }}
                </p>

                <div class="flex justify-center flex-wrap gap-6 md:gap-12 pt-8 border-t border-gray-300/50">
                    <div class="bg-white/60 px-8 py-5 rounded-[2rem] border border-white shadow-sm flex-1 max-w-xs hover:-translate-y-1 transition-transform">
                        <span class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Check-in Mulai</span>
                        <span class="text-2xl font-extrabold text-blue-600">{{ !empty($global_setting->checkin_time) ? $global_setting->checkin_time : '14:00 WIB' }}</span>
                    </div>
                    <div class="bg-white/60 px-8 py-5 rounded-[2rem] border border-white shadow-sm flex-1 max-w-xs hover:-translate-y-1 transition-transform">
                        <span class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Check-out Maksimal</span>
                        <span class="text-2xl font-extrabold text-red-500">{{ !empty($global_setting->checkout_time) ? $global_setting->checkout_time : '12:00 WIB' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fasilitas" class="py-16 relative z-20">
        <div class="container mx-auto px-6 max-w-6xl text-center fade-in-up delay-100">
            <h2 class="text-2xl font-extrabold tracking-tight text-gray-900 mb-10">Layanan & Fasilitas Premium</h2>
            <div class="flex flex-wrap justify-center gap-6">
                @for($i = 1; $i <= 8; $i++)
                    @php $fac = 'facility_'.$i; $ico = 'icon_'.$i; @endphp
                    @if(!empty($global_setting->$fac))
                    <div class="glass-card p-6 rounded-3xl hover:-translate-y-2 transition-transform duration-300 w-[calc(50%-12px)] md:w-56 flex flex-col items-center justify-center shadow-sm border border-white/60">
                        <div class="text-4xl mb-4 drop-shadow-sm">{{ !empty($global_setting->$ico) ? $global_setting->$ico : '✨' }}</div>
                        <h3 class="font-bold text-gray-900 text-center">{{ $global_setting->$fac }}</h3>
                    </div>
                    @endif
                @endfor
            </div>
        </div>
    </section>

    <section id="kamar" class="py-24 relative z-20">
        <div class="container mx-auto px-6 max-w-7xl">
            @if(request()->has('capacity') && request('capacity') != '')
                <div class="text-center mb-10 fade-in-up">
                    <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full font-bold text-sm border border-blue-200">Hasil Filter: Kapasitas {{ request('capacity') }} Orang</span>
                    <br><a href="/" class="text-sm font-bold text-red-500 hover:text-red-700 mt-3 inline-block transition">Hapus Pencarian ×</a>
                </div>
                
                @php $adaKamar = false; @endphp
                @foreach($categories as $category)
                    @if($category->rooms->count() > 0)
                    @php $adaKamar = true; @endphp
                    <div class="mb-16 pt-6 fade-in-up">
                        <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 mb-8 border-b border-gray-300/50 pb-4">{{ $category->name }}</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            @foreach($category->rooms as $room)
                            
                            <div class="group glass-card rounded-[2.5rem] p-4 transition-all duration-500 {{ isset($room->status) && $room->status == 'Penuh' ? 'opacity-75 cursor-not-allowed grayscale-[30%]' : 'hover:shadow-2xl hover:-translate-y-2 cursor-pointer' }}" 
                                 onclick="{{ isset($room->status) && $room->status == 'Penuh' ? '' : 'window.location.href=\'/kamar/'.$room->id.'\'' }}">
                                
                                <div class="relative h-64 rounded-[2rem] overflow-hidden mb-6 bg-white/40 shadow-inner border border-white/50">
                                    @if(isset($room->status) && $room->status == 'Penuh')
                                        <div class="absolute inset-0 bg-black/40 backdrop-blur-[2px] z-20 flex items-center justify-center">
                                            <span class="bg-red-600 text-white font-black px-6 py-2 rounded-full text-xl tracking-widest shadow-2xl border-2 border-white/50 transform -rotate-12">SOLD OUT</span>
                                        </div>
                                    @endif

                                    @if($room->image) 
                                        <img src="{{ asset('storage/' . $room->image) }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110"> 
                                    @endif
                                </div>
                                <div class="px-4 pb-2">
                                    <h3 class="font-extrabold text-2xl tracking-tight text-gray-900 mb-1">{{ $room->name }}</h3>
                                    <p class="text-gray-500 font-medium text-sm mb-4">Maks {{ $room->capacity }} Orang</p>
                                    <div class="flex justify-between items-center pt-4 border-t border-gray-300/50">
                                        <span class="text-gray-900 font-extrabold text-xl tracking-tight">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                                        @if(isset($room->status) && $room->status == 'Penuh')
                                            <div class="px-4 py-2 bg-gray-400 text-white rounded-full font-bold text-sm">Penuh</div>
                                        @else
                                            <div class="px-4 py-2 bg-black text-white rounded-full font-bold text-sm transition-transform transform group-hover:scale-105">Lihat Detail</div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @endforeach
                        </div>
                    </div>
                    @endif
                @endforeach
            @else
                <div class="text-center mb-16 fade-in-up">
                    <h2 class="text-4xl font-extrabold tracking-tight text-gray-900 drop-shadow-sm">Pilihan Unggulan.</h2>
                    <p class="text-gray-600 mt-4 text-lg font-medium">Kamar terfavorit untuk kenyamanan Anda.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                    @foreach($unggulan as $room)
                    
                    <div class="group glass-card rounded-[2.5rem] p-4 transition-all duration-500 {{ isset($room->status) && $room->status == 'Penuh' ? 'opacity-75 cursor-not-allowed grayscale-[30%]' : 'hover:shadow-2xl hover:-translate-y-2 cursor-pointer' }} fade-in-up" 
                         onclick="{{ isset($room->status) && $room->status == 'Penuh' ? '' : 'window.location.href=\'/kamar/'.$room->id.'\'' }}">
                        
                        <div class="relative h-64 rounded-[2rem] overflow-hidden mb-6 bg-white/40 shadow-inner border border-white/50">
                            <div class="absolute top-4 left-4 bg-white/80 backdrop-blur-md text-gray-900 text-xs font-bold px-4 py-2 rounded-full z-10 shadow-sm">{{ $room->category->name }}</div>
                            
                            @if(isset($room->status) && $room->status == 'Penuh')
                                <div class="absolute inset-0 bg-black/40 backdrop-blur-[2px] z-20 flex items-center justify-center">
                                    <span class="bg-red-600 text-white font-black px-6 py-2 rounded-full text-xl tracking-widest shadow-2xl border-2 border-white/50 transform -rotate-12">SOLD OUT</span>
                                </div>
                            @endif

                            @if($room->image) 
                                <img src="{{ asset('storage/' . $room->image) }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110"> 
                            @endif
                        </div>
                        <div class="px-4 pb-2">
                            <h3 class="font-extrabold text-2xl tracking-tight text-gray-900 mb-1">{{ $room->name }}</h3>
                            <p class="text-gray-500 font-medium text-sm mb-4">Maks {{ $room->capacity }} Orang</p>
                            <div class="flex justify-between items-center pt-4 border-t border-gray-300/50">
                                <span class="text-gray-900 font-extrabold text-xl tracking-tight">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                                
                                @if(isset($room->status) && $room->status == 'Penuh')
                                    <div class="px-4 py-2 bg-gray-400 text-white rounded-full font-bold text-sm">Penuh</div>
                                @else
                                    <div class="w-10 h-10 bg-black text-white rounded-full flex items-center justify-center transition-transform transform group-hover:translate-x-2">→</div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="text-center fade-in-up">
                    <a href="/kategori" class="inline-flex items-center gap-3 bg-white/60 backdrop-blur-md border border-white hover:bg-white text-black font-extrabold text-lg py-5 px-10 rounded-full shadow-lg transition-transform transform hover:scale-[1.02] hover:shadow-xl">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                        Jelajahi Semua Kategori Kamar
                    </a>
                </div>
            @endif
        </div>
    </section>

    @if(isset($destinations) && count($destinations) > 0)
    <section class="py-20 relative z-20">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-12 fade-in-up">
                <h2 class="text-4xl font-extrabold tracking-tight text-gray-900 mb-4">Jelajahi Pesona Dieng.</h2>
                <p class="text-gray-600 font-medium text-lg">Akses mudah ke berbagai destinasi wisata ikonik.</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 fade-in-up">
                @foreach($destinations as $dest)
                <div class="bg-white rounded-2xl overflow-hidden shadow-md border border-gray-100 flex flex-col">
                    <div class="relative w-full h-56 bg-gray-100">
                        <img src="{{ asset('storage/'.$dest->image_path) }}" class="w-full h-full object-cover">
                        <div class="absolute top-3 right-3 bg-white text-gray-900 text-xs font-extrabold px-3 py-1.5 rounded-full shadow-sm">
                            ⏱️ {{ $dest->distance }}
                        </div>
                    </div>
                    
                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="font-extrabold text-xl text-gray-900 mb-2 truncate" title="{{ $dest->name }}">{{ $dest->name }}</h3>
                        <p class="text-sm text-gray-500 line-clamp-3 font-medium">{{ !empty($dest->description) ? $dest->description : 'Daya tarik wisata ikonik yang wajib dikunjungi saat Anda berlibur ke Dieng, menawarkan pemandangan memukau.' }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if(isset($galleries) && count($galleries) > 0)
    <section class="py-20 relative z-20"
             x-data="{ 
                showLightbox: false, 
                activeImage: '', 
                images: [ @foreach($galleries as $gal) '{{ asset('storage/'.$gal->image_path) }}', @endforeach ], 
                currentIndex: 0,
                openLightbox(imgSrc, index) {
                    this.activeImage = imgSrc;
                    this.currentIndex = index;
                    this.showLightbox = true;
                    document.body.style.overflow = 'hidden';
                },
                closeLightbox() {
                    this.showLightbox = false;
                    document.body.style.overflow = 'auto';
                },
                prev() {
                    this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
                    this.activeImage = this.images[this.currentIndex];
                },
                next() {
                    this.currentIndex = (this.currentIndex + 1) % this.images.length;
                    this.activeImage = this.images[this.currentIndex];
                }
             }">
             
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-12 fade-in-up">
                <h2 class="text-4xl md:text-5xl font-extrabold tracking-tight text-gray-900">Galeri Momen.</h2>
                <p class="text-gray-600 mt-3 font-medium text-lg">Kepingan kenangan indah di {{ $global_setting->hotel_name ?? 'Dieng Hotel' }}</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 fade-in-up">
                @foreach($galleries as $index => $gal)
                <div class="rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all group border-[4px] border-white/50 bg-gray-100 relative cursor-pointer" 
                     style="padding-bottom: 100%;"
                     @click="openLightbox('{{ asset('storage/'.$gal->image_path) }}', {{ $index }})">
                    
                    <img src="{{ asset('storage/'.$gal->image_path) }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    
                    <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <svg class="w-10 h-10 text-white drop-shadow-md" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div x-show="showLightbox" 
             x-transition:enter="transition opacity-0 duration-300"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition opacity-100 duration-300"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[100] bg-black/95 backdrop-blur-sm flex items-center justify-center p-4 md:p-10"
             @keydown.escape.window="closeLightbox()"
             @keydown.right.window="next()"
             @keydown.left.window="prev()"
             style="display: none;">
            
            <button @click="closeLightbox()" class="absolute top-6 right-6 text-white/70 hover:text-white transition-colors z-[110]">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <button @click.stop="prev()" class="absolute left-4 md:left-10 text-white/50 hover:text-white transition-colors z-[110]">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>

            <div class="max-w-5xl max-h-full flex items-center justify-center relative" @click.away="closeLightbox()">
                <img :src="activeImage" class="max-w-full max-h-[85vh] object-contain rounded-lg shadow-2xl">
            </div>

            <button @click.stop="next()" class="absolute right-4 md:right-10 text-white/50 hover:text-white transition-colors z-[110]">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>

            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 text-white/60 font-bold tracking-widest text-sm z-[110]">
                <span x-text="currentIndex + 1"></span> / <span x-text="images.length"></span>
            </div>
        </div>
    </section>
    @endif

    <section class="py-24 relative z-20 mt-10">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center mb-16 fade-in-up">
                <h2 class="text-4xl font-extrabold tracking-tight text-gray-900 drop-shadow-sm">Apa Kata Mereka?</h2>
                <p class="text-gray-600 mt-3 font-medium text-lg">Ulasan jujur dari tamu yang telah menginap bersama kami.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 fade-in-up">
                
                <div class="glass-card p-8 rounded-[2.5rem] relative hover:-translate-y-2 transition-transform duration-300 bg-white/40 shadow-sm">
                    <div class="text-yellow-400 text-xl mb-6 tracking-widest">⭐⭐⭐⭐⭐</div>
                    <p class="text-gray-700 italic font-medium leading-relaxed mb-8">"Pengalaman menginap yang sangat luar biasa! Pemandangan dari kamar langsung menghadap kebun dan kabut pagi. Sangat direkomendasikan untuk healing."</p>
                    <div class="flex items-center gap-4 border-t border-gray-200/50 pt-6">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Ahmad Susanto" class="w-14 h-14 rounded-full object-cover shadow-md border-2 border-white">
                        <div>
                            <p class="font-extrabold text-gray-900 text-lg">Ahmad Susanto</p>
                            <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mt-0.5">Tamu Keluarga</p>
                        </div>
                    </div>
                </div>
                
                <div class="glass-card p-8 rounded-[2.5rem] relative hover:-translate-y-2 transition-transform duration-300 mt-0 md:mt-8 bg-white/40 shadow-sm border border-blue-100">
                    <div class="text-yellow-400 text-xl mb-6 tracking-widest">⭐⭐⭐⭐⭐</div>
                    <p class="text-gray-700 italic font-medium leading-relaxed mb-8">"Fasilitasnya super lengkap dan bersih. Yang paling saya suka adalah pelayanan staff-nya yang super ramah dan sangat membantu."</p>
                    <div class="flex items-center gap-4 border-t border-gray-200/50 pt-6">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Dina Mariana" class="w-14 h-14 rounded-full object-cover shadow-md border-2 border-white">
                        <div>
                            <p class="font-extrabold text-gray-900 text-lg">Dina Mariana</p>
                            <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mt-0.5">Solo Traveler</p>
                        </div>
                    </div>
                </div>

                <div class="glass-card p-8 rounded-[2.5rem] relative hover:-translate-y-2 transition-transform duration-300 bg-white/40 shadow-sm">
                    <div class="text-yellow-400 text-xl mb-6 tracking-widest">⭐⭐⭐⭐⭐</div>
                    <p class="text-gray-700 italic font-medium leading-relaxed mb-8">"Lokasinya sangat strategis, dekat dengan tempat wisata utama di Dieng. Kamarnya hangat, cocok untuk cuaca Dieng yang dingin. Recommended!"</p>
                    <div class="flex items-center gap-4 border-t border-gray-200/50 pt-6">
                        <img src="https://randomuser.me/api/portraits/men/65.jpg" alt="Budi Setiawan" class="w-14 h-14 rounded-full object-cover shadow-md border-2 border-white">
                        <div>
                            <p class="font-extrabold text-gray-900 text-lg">Budi Setiawan</p>
                            <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mt-0.5">Tamu Pasangan</p>
                        </div>
                    </div>
                </div>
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
                        <li><a href="#beranda" class="hover:text-blue-600 transition-colors flex items-center gap-2 group"><svg class="w-4 h-4 shrink-0 text-blue-500 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg> <span>Beranda</span></a></li>
                        <li><a href="#profil" class="hover:text-blue-600 transition-colors flex items-center gap-2 group"><svg class="w-4 h-4 shrink-0 text-blue-500 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg> <span>Tentang Kami</span></a></li>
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
    
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>