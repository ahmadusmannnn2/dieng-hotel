<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Panel - {{ $global_setting->hotel_name ?? 'Dieng Hotel' }}</title>

    @if(!empty($global_setting->logo))
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $global_setting->logo) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif

    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #1d1d1f;
            overflow: hidden;
            background-color: #f5f5f7;
        }

        .bg-mesh {
            position: fixed;
            inset: 0;
            z-index: -1;
        }

        .orb-1 {
            position: absolute;
            top: -10%;
            left: -10%;
            width: 50vw;
            height: 50vw;
            background: rgba(59, 130, 246, 0.4);
            border-radius: 50%;
            filter: blur(100px);
            animation: float 10s ease-in-out infinite alternate;
        }

        .orb-2 {
            position: absolute;
            bottom: -10%;
            right: -10%;
            width: 40vw;
            height: 40vw;
            background: rgba(168, 85, 247, 0.3);
            border-radius: 50%;
            filter: blur(120px);
            animation: float 12s ease-in-out infinite alternate-reverse;
        }

        @keyframes float {
            0% {
                transform: translate(0, 0) scale(1);
            }

            100% {
                transform: translate(30px, 50px) scale(1.1);
            }
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(40px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.15);
        }

        .input-apple {
            background-color: rgba(255, 255, 255, 0.7);
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .input-apple:focus {
            background-color: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
            outline: none;
        }

        .fade-in-up {
            animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .sidebar-transition {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>

<body class="h-screen flex antialiased p-3 md:p-4 gap-4">
    <div class="bg-mesh">
        <div class="orb-1"></div>
        <div class="orb-2"></div>
    </div>

    <aside id="sidebar" class="w-64 glass-panel rounded-[2rem] flex flex-col h-full z-20 relative sidebar-transition">
        <div class="p-6 flex items-center overflow-hidden">
            @if(!empty($global_setting->logo))
                <img src="{{ asset('storage/' . $global_setting->logo) }}" alt="Logo" class="w-8 h-8 min-w-[32px] min-h-[32px] object-contain bg-white rounded-full p-0.5 shadow-lg shrink-0 transition-transform">
            @else
                <div class="w-8 h-8 min-w-[32px] min-h-[32px] bg-black rounded-full flex items-center justify-center shrink-0 shadow-lg transition-transform">
                    <span class="text-white font-bold text-sm">{{ substr($global_setting->hotel_name ?? 'D', 0, 1) }}</span>
                </div>
            @endif
            <h2 id="sidebar-brand" class="text-xl font-extrabold tracking-tight text-black whitespace-nowrap sidebar-transition drop-shadow-sm ml-3">{{ $global_setting->hotel_name ?? 'Hotel' }}</h2>
        </div>


        <nav class="flex-1 px-4 space-y-2 mt-2">
            <a href="/admin" class="flex items-center px-4 py-3.5 text-gray-700 hover:bg-white/40 hover:text-black rounded-2xl transition-all group border border-transparent hover:border-white/50">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="font-medium text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Kamar</span>
            </a>
            <a href="/admin/kategori" class="flex items-center px-4 py-3.5 text-gray-700 hover:bg-white/40 hover:text-black rounded-2xl transition-all group border border-transparent hover:border-white/50">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span class="font-medium text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Kategori</span>
            </a>
            <a href="/admin/pesanan" class="flex items-center px-4 py-3.5 text-gray-700 hover:bg-white/40 hover:text-black rounded-2xl transition-all group border border-transparent hover:border-white/50">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                <span class="font-medium text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Pesanan Tamu</span>
            </a>
            
            <a href="/admin/pengaturan" class="flex items-center px-4 py-3.5 bg-white/60 text-black rounded-2xl transition-transform transform hover:scale-[1.02] shadow-sm border border-white group">
                <svg class="w-5 h-5 shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span class="font-bold text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Pengaturan</span>
            </a>

            <a href="/admin/pengelola" class="flex items-center px-4 py-3.5 text-gray-700 hover:bg-white/40 hover:text-black rounded-2xl transition-all group border border-transparent hover:border-white/50">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span class="font-medium text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Pengelola Akun</span>
            </a>
        </nav>

        <div class="p-4">
            <form action="/logout" method="POST">
                @csrf
                <button type="submit"
                    class="w-full bg-white/40 hover:bg-red-500 hover:text-white text-red-500 font-semibold py-3.5 rounded-2xl transition shadow-sm flex items-center justify-center">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                    <span class="text-sm ml-2 whitespace-nowrap sidebar-text sidebar-transition">Keluar Sesi</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 glass-panel rounded-[2.5rem] overflow-y-auto relative fade-in-up p-6 md:p-10 custom-scrollbar">
        <header class="flex justify-between items-center mb-10 border-b border-white/50 pb-6 gap-4">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()"
                    class="p-2 bg-white/50 border border-white hover:bg-white rounded-full text-gray-700 shadow-sm transition focus:outline-none shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h7"></path>
                    </svg>
                </button>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-gray-900">Pengaturan Website</h1>
                    <p class="text-xs md:text-sm text-gray-600 font-medium mt-1">Kustomisasi identitas, konten, dan
                        fasilitas.</p>
                </div>
            </div>
            <a href="/" target="_blank"
                class="hidden md:flex bg-black hover:bg-gray-800 text-white px-6 py-3 rounded-full font-bold text-sm transition shadow-lg items-center gap-2">Lihat
                Beranda &rarr;</a>
        </header>

        @if(session('success'))
            <div id="toast"
                class="bg-green-500/10 border border-green-500/30 text-green-700 px-6 py-4 rounded-2xl mb-8 font-bold text-sm flex items-center shadow-sm transition-opacity duration-500">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <form action="/admin/pengaturan" method="POST" enctype="multipart/form-data" class="space-y-8 max-w-5xl">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div
                    class="bg-white/60 backdrop-blur-md p-8 rounded-[2rem] border border-white shadow-sm space-y-5 hover:shadow-md transition">
                    <h3 class="font-extrabold text-lg text-gray-900 border-b border-gray-200 pb-2">1. Identitas Utama
                    </h3>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Nama Penginapan /
                            Vila</label>
                        <input type="text" name="hotel_name" value="{{ $setting->hotel_name }}"
                            class="input-apple w-full rounded-2xl p-3.5 font-bold text-gray-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Logo Website</label>
                        @if($setting->logo) <img src="{{ asset('storage/' . $setting->logo) }}"
                            class="h-12 mb-3 object-contain bg-white p-2 rounded-xl shadow-sm border border-gray-100">
                        @endif
                        <input type="file" name="logo" accept="image/*"
                            class="input-apple w-full rounded-2xl p-2 text-sm cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                </div>

                <div
                    class="bg-white/60 backdrop-blur-md p-8 rounded-[2rem] border border-white shadow-sm space-y-5 hover:shadow-md transition">
                    <h3 class="font-extrabold text-lg text-gray-900 border-b border-gray-200 pb-2">2. Waktu Operasional
                    </h3>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Jam Check-in (Mulai)</label>
                        <input type="text" name="checkin_time" value="{{ $setting->checkin_time }}"
                            class="input-apple w-full rounded-2xl p-3.5 font-bold text-gray-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Jam Check-out
                            (Maksimal)</label>
                        <input type="text" name="checkout_time" value="{{ $setting->checkout_time }}"
                            class="input-apple w-full rounded-2xl p-3.5 font-bold text-gray-900">
                    </div>
                </div>
            </div>

            <div
                class="bg-white/60 backdrop-blur-md p-8 rounded-[2rem] border border-white shadow-sm hover:shadow-md transition">
                <h3
                    class="font-extrabold text-lg text-gray-900 border-b border-gray-200 pb-2 mb-5 flex justify-between items-center">
                    <span>3. Fasilitas Beranda (Hingga 8 Pilihan)</span>
                    <span
                        class="text-[10px] bg-blue-100 text-blue-700 px-3 py-1 rounded-full hidden md:inline">Kosongkan
                        jika tak ingin ditampilkan</span>
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                    @for($i = 1; $i <= 8; $i++)
                        @php $fac = 'facility_' . $i;
                        $ico = 'icon_' . $i; @endphp
                        <div class="bg-white/50 p-4 rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                            <label class="block text-[10px] font-bold text-gray-500 uppercase mb-2">Fasilitas
                                {{ $i }}</label>
                            <div class="flex gap-2 w-full">
                                <input type="text" name="{{ $ico }}" value="{{ $setting->$ico }}"
                                    class="input-apple w-12 shrink-0 rounded-xl p-3 text-center text-xl" placeholder="❄️"
                                    title="Ketik Emoji">
                                <input type="text" name="{{ $fac }}" value="{{ $setting->$fac }}"
                                    class="input-apple min-w-0 flex-1 rounded-xl p-3 font-semibold text-sm truncate"
                                    placeholder="Nama Fasilitas...">
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <div class="bg-white/60 backdrop-blur-md p-8 rounded-[2rem] border border-white shadow-sm space-y-5 hover:shadow-md transition">
                <h3 class="font-extrabold text-lg text-gray-900 border-b border-gray-200 pb-2">4. Konten Teks & Visual</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Judul Utama Beranda</label>
                        <input type="text" name="hero_title" value="{{ $setting->hero_title }}" class="input-apple w-full rounded-2xl p-3.5 font-bold text-gray-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Gambar Utama Beranda (Hero)</label>
                        @if($setting->hero_image) 
                            <img src="{{ asset('storage/' . $setting->hero_image) }}" class="h-12 mb-2 object-cover bg-white p-1 rounded-xl shadow-sm border border-gray-100"> 
                        @endif
                        <input type="file" name="hero_image" accept="image/*" class="input-apple w-full rounded-2xl p-2 text-sm cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Subjudul (Paragraf Beranda)</label>
                        <textarea name="hero_subtitle" rows="3" class="input-apple w-full rounded-2xl p-3.5 font-medium text-gray-700 leading-relaxed">{{ $setting->hero_subtitle }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Teks "Tentang Kami"</label>
                        <textarea name="about_text" rows="3" class="input-apple w-full rounded-2xl p-3.5 font-medium text-gray-700 leading-relaxed">{{ $setting->about_text }}</textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-2">Alamat Lengkap</label>
                        <input type="text" name="address" value="{{ $setting->address }}" class="input-apple w-full rounded-xl p-3 font-semibold text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-green-600 uppercase mb-2">No. WhatsApp</label>
                        <input type="text" name="whatsapp" value="{{ $setting->whatsapp }}" class="input-apple w-full rounded-xl p-3 font-semibold text-sm" placeholder="628...">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-pink-600 uppercase mb-2">Instagram</label>
                        <input type="text" name="instagram" value="{{ $setting->instagram }}" class="input-apple w-full rounded-xl p-3 font-semibold text-sm" placeholder="@username">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-blue-600 uppercase mb-2">Email</label>
                        <input type="email" name="email" value="{{ $setting->email }}" class="input-apple w-full rounded-xl p-3 font-semibold text-sm">
                    </div>
                </div>
            </div>

            <div class="pt-4 pb-20">
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-lg py-5 rounded-full shadow-xl transition-transform hover:scale-[1.02] active:scale-95">
                    Simpan Semua Perubahan
                </button>
            </div>
        </form>
    </main>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const texts = document.querySelectorAll('.sidebar-text');
            const brand = document.getElementById('sidebar-brand');
            
            if (sidebar.classList.contains('w-64')) {
                sidebar.classList.replace('w-64', 'w-20');
                brand.classList.add('opacity-0', 'w-0');
                brand.classList.remove('ml-3'); 
                texts.forEach(t => { t.classList.add('opacity-0', 'w-0'); t.classList.remove('ml-3'); });
            } else {
                sidebar.classList.replace('w-20', 'w-64');
                brand.classList.remove('opacity-0', 'w-0');
                brand.classList.add('ml-3');
                setTimeout(() => { texts.forEach(t => { t.classList.remove('opacity-0', 'w-0'); t.classList.add('ml-3'); }); }, 100);
            }
        }
        setTimeout(() => { let t = document.getElementById('toast'); if(t) { t.style.opacity = '0'; setTimeout(() => t.remove(), 500); } }, 4000);
    </script>
</body>

</html>