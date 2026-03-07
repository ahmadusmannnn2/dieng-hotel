<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | {{ $global_setting->hotel_name ?? 'Dieng Hotel' }}</title>
    
    @if(!empty($global_setting->logo))
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $global_setting->logo) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif

    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            color: #1d1d1f; 
            background: #f5f7fa;
            /* OVERFLOW HIDDEN DIHAPUS - Halaman kini bisa di-scroll jika layar kecil */
        }
        
        .bg-mesh { position: fixed; inset: 0; z-index: -1; overflow: hidden; }
        .orb { position: absolute; border-radius: 50%; filter: blur(100px); opacity: 0.5; animation: float infinite alternate; }
        .orb-1 { top: -20%; left: -10%; width: 70vw; height: 70vw; background: #c7d2fe; animation-duration: 18s; }
        .orb-2 { bottom: -20%; right: -10%; width: 60vw; height: 60vw; background: #e9d5ff; animation-duration: 22s; animation-direction: alternate-reverse; }
        .orb-3 { top: 30%; left: 40%; width: 50vw; height: 50vw; background: #d1fae5; animation-duration: 25s; }
        
        @keyframes float { 
            0% { transform: translate(0, 0) scale(1); } 
            100% { transform: translate(40px, 60px) scale(1.05); } 
        }

        .ultimate-glass { 
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(50px) saturate(120%);
            -webkit-backdrop-filter: blur(50px) saturate(120%);
            border: 1px solid rgba(255, 255, 255, 0.8); 
            box-shadow: 0 40px 80px -20px rgba(0, 0, 0, 0.08), inset 0 0 0 1px rgba(255, 255, 255, 0.5);
        }

        .glass-input {
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.8);
            color: #1d1d1f;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.01);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-input:focus {
            background: rgba(255, 255, 255, 0.9);
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
            outline: none;
        }

        .fade-in-up { animation: fadeInUp 1s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>

<body class="min-h-screen w-full flex items-center justify-center p-4 md:p-8 overflow-y-auto overflow-x-hidden">

    <div class="bg-mesh">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <div class="w-full max-w-5xl flex flex-col lg:flex-row rounded-[3rem] ultimate-glass fade-in-up relative z-10 shadow-2xl my-auto">
        
        <div class="hidden lg:block lg:w-1/2 p-4">
            <div class="relative h-full min-h-[550px] w-full rounded-[2.5rem] overflow-hidden shadow-2xl border border-white/50 bg-gray-200"
                 x-data="{ 
                    active: 0, 
                    images: [
                        @if(isset($global_setting) && $global_setting->heroImages->count() > 0)
                            @foreach($global_setting->heroImages as $img) '{{ asset('storage/' . $img->image_path) }}', @endforeach
                        @else
                            'https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=1000&auto=format&fit=crop',
                            'https://images.unsplash.com/photo-1582719478250-c89404bb8a0e?q=80&w=1000&auto=format&fit=crop'
                        @endif
                    ] 
                 }"
                 x-init="setInterval(() => { active = (active + 1) % images.length }, 4000)">
                
                <template x-for="(img, index) in images" :key="index">
                    <img :src="img" 
                         class="absolute inset-0 w-full h-full object-cover transition-all duration-[2500ms]"
                         x-show="active === index"
                         x-transition:enter="opacity-0 scale-105"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="opacity-100"
                         x-transition:leave-end="opacity-0">
                </template>

                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/5 to-transparent z-10"></div>
                
                <div class="absolute bottom-10 left-10 right-10 text-white z-20">
                    <p class="text-xs font-bold tracking-[0.2em] uppercase opacity-90 mb-2 drop-shadow-md text-blue-200">Sistem Manajemen Terpadu</p>
                    <h2 class="text-3xl xl:text-4xl font-extrabold tracking-tighter leading-tight drop-shadow-lg">Keindahan dalam <br> Kendali Anda.</h2>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 p-8 md:p-12 lg:p-16 flex flex-col justify-center relative">
            
            <div class="mb-10 text-center lg:text-left">
                @if(!empty($global_setting->logo))
                    <img src="{{ asset('storage/' . $global_setting->logo) }}" class="h-16 mb-6 mx-auto lg:mx-0 drop-shadow-xl">
                @else
                    <div class="w-16 h-16 bg-white/70 border border-white rounded-3xl flex items-center justify-center mb-6 mx-auto lg:mx-0 shadow-xl backdrop-blur-md rotate-3">
                        <span class="text-blue-600 font-black text-2xl">D</span>
                    </div>
                @endif
                <h1 class="text-4xl font-extrabold tracking-tighter text-gray-900 drop-shadow-sm">Selamat Datang.</h1>
                <p class="text-gray-700 font-medium mt-2">Masuk untuk mengelola {{ $global_setting->hotel_name ?? 'Hotel' }} hari ini.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                
                <div class="space-y-1.5">
                    <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-widest ml-1 drop-shadow-sm">Alamat Email</label>
                    <input type="email" name="email" required autofocus
                           class="glass-input w-full rounded-2xl p-4 font-bold placeholder-gray-500"
                           placeholder="admin@hotel.com">
                    @error('email') <p class="text-red-600 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-widest ml-1 drop-shadow-sm">Kata Sandi</label>
                    <input type="password" name="password" required
                           class="glass-input w-full rounded-2xl p-4 font-bold placeholder-gray-500"
                           placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between px-1 pt-2">
                    <label class="flex items-center text-sm font-bold text-gray-700 cursor-pointer hover:text-black transition-colors">
                        <input type="checkbox" name="remember" class="rounded-lg border-gray-400 text-blue-600 mr-2 w-4 h-4 shadow-sm bg-white/50 focus:ring-blue-500">
                        Ingat Perangkat
                    </label>
                    <a href="/" class="text-sm font-bold text-blue-600 hover:text-blue-800 hover:underline transition-colors drop-shadow-sm">Buka Beranda</a>
                </div>

                <div class="pt-6">
                    <button type="submit" 
                            class="w-full bg-black/90 hover:bg-black text-white font-extrabold py-4 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 active:scale-95 text-lg border border-gray-700">
                        Masuk Dashboard &rarr;
                    </button>
                </div>
            </form>

            <div class="mt-16 text-center lg:text-left">
                <p class="text-[10px] text-gray-600 font-bold uppercase tracking-[0.2em]">
                    &copy; {{ date('Y') }} {{ $global_setting->hotel_name ?? 'Hotel' }} Management
                </p>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>