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
        body { font-family: 'Inter', sans-serif; color: #1d1d1f; overflow: hidden; background-color: #f5f5f7; }
        .bg-mesh { position: fixed; inset: 0; z-index: -1; }
        .orb-1 { position: absolute; top: -10%; left: -10%; width: 50vw; height: 50vw; background: rgba(59, 130, 246, 0.4); border-radius: 50%; filter: blur(100px); animation: float 10s ease-in-out infinite alternate; }
        .orb-2 { position: absolute; bottom: -10%; right: -10%; width: 40vw; height: 40vw; background: rgba(168, 85, 247, 0.3); border-radius: 50%; filter: blur(120px); animation: float 12s ease-in-out infinite alternate-reverse; }
        @keyframes float { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(30px, 50px) scale(1.1); } }
        .glass-panel { background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(40px); border: 1px solid rgba(255, 255, 255, 0.8); box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.15); }
        .input-apple { background-color: rgba(255, 255, 255, 0.7); border: 1px solid #e5e7eb; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02); }
        .input-apple:focus { background-color: #ffffff; border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15); outline: none; }
        .fade-in-up { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .sidebar-transition { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
    </style>
</head>

<body class="h-screen flex antialiased p-3 md:p-4 gap-4">
    <div class="bg-mesh">
        <div class="orb-1"></div>
        <div class="orb-2"></div>
    </div>

    <aside id="sidebar" class="w-64 glass-panel rounded-[2rem] flex flex-col h-full z-20 relative sidebar-transition shrink-0 overflow-x-hidden no-print">
        <div class="p-6 flex items-center overflow-hidden">
            @if(!empty(\App\Models\Setting::first()->logo)) <img src="{{ asset('storage/' . \App\Models\Setting::first()->logo) }}" alt="Logo" class="w-8 h-8 min-w-[32px] min-h-[32px] object-contain bg-white rounded-full p-0.5 shadow-lg shrink-0"> @else <div class="w-8 h-8 min-w-[32px] min-h-[32px] bg-black rounded-full flex items-center justify-center shrink-0 shadow-lg"><span class="text-white font-bold text-sm">{{ substr(\App\Models\Setting::first()->hotel_name ?? 'D', 0, 1) }}</span></div> @endif
            <h2 id="sidebar-brand" class="text-xl font-extrabold tracking-tight text-black whitespace-nowrap ml-3 sidebar-transition">{{ \App\Models\Setting::first()->hotel_name ?? 'Hotel' }}</h2>
        </div>

        <nav class="flex-1 px-4 space-y-2 mt-2 overflow-y-auto custom-scrollbar overflow-x-hidden">
            <a href="/admin" class="flex items-center px-4 py-3.5 text-gray-700 hover:bg-white/40 hover:text-black rounded-2xl transition-all group border border-transparent hover:border-white/50">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span class="font-medium text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Dashboard</span>
            </a>
            <a href="/admin/kamar" class="flex items-center px-4 py-3.5 text-gray-700 hover:bg-white/40 hover:text-black rounded-2xl transition-all group border border-transparent hover:border-white/50">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="font-medium text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Kamar</span>
            </a>
            <a href="/admin/kategori" class="flex items-center px-4 py-3.5 text-gray-700 hover:bg-white/40 hover:text-black rounded-2xl transition-all group border border-transparent hover:border-white/50">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                <span class="font-medium text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Kategori</span>
            </a>
            <a href="/admin/pesanan" class="flex items-center px-4 py-3.5 text-gray-700 hover:bg-white/40 hover:text-black rounded-2xl transition-all group border border-transparent hover:border-white/50 relative">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                <span class="font-medium text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Pesanan Tamu</span>
                <span class="absolute right-4 flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500 shadow-sm border border-white"></span>
                </span>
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
        
        <div class="p-4 no-print">
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="w-full bg-white/40 hover:bg-red-500 hover:text-white text-red-500 font-semibold py-3.5 rounded-2xl transition shadow-sm flex items-center justify-center">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span class="text-sm ml-2 whitespace-nowrap sidebar-text sidebar-transition">Keluar Sesi</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 glass-panel rounded-[2.5rem] overflow-y-auto relative fade-in-up p-6 md:p-10 custom-scrollbar flex flex-col">
        
        <div class="w-full mb-8">
            <header class="flex justify-between items-start md:items-center border-b border-white/50 pb-6 gap-4">
                <div class="flex items-start md:items-center gap-4">
                    <button onclick="toggleSidebar()" class="p-2 mt-1 md:mt-0 bg-white/50 border border-white hover:bg-white rounded-full text-gray-700 shadow-sm transition focus:outline-none shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                    </button>
                    <div>
                        <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-gray-900">Pengaturan Website</h1>
                        <p class="text-xs md:text-sm text-gray-600 font-medium mt-1">Kustomisasi identitas, konten, dan fasilitas.</p>
                    </div>
                </div>
                <a href="/" target="_blank" class="hidden md:flex bg-black hover:bg-gray-800 text-white px-6 py-3 rounded-full font-bold text-sm transition shadow-lg items-center gap-2 shrink-0">
                    Lihat Beranda &rarr;
                </a>
            </header>

            @if(session('success'))
                <div id="toast" class="bg-green-500/10 border border-green-500/30 text-green-700 px-6 py-4 rounded-2xl mt-6 font-bold text-sm flex items-center shadow-sm transition-opacity duration-500">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </div>
            @endif
        </div>

        <form action="/admin/pengaturan" method="POST" enctype="multipart/form-data" class="w-full space-y-8 mb-8">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white/60 backdrop-blur-md p-8 rounded-[2rem] border border-white shadow-sm space-y-5 hover:shadow-md transition">
                    <h3 class="font-extrabold text-lg text-gray-900 border-b border-gray-200 pb-2">1. Identitas Utama</h3>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Nama Penginapan / Vila</label>
                        <input type="text" name="hotel_name" value="{{ $setting->hotel_name }}" class="input-apple w-full rounded-2xl p-3.5 font-bold text-gray-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Logo Website</label>
                        @if($setting->logo) 
                            <img src="{{ asset('storage/' . $setting->logo) }}" class="h-12 mb-3 object-contain bg-white p-2 rounded-xl shadow-sm border border-gray-100">
                        @endif
                        <input type="file" name="logo" accept="image/*" class="input-apple w-full rounded-2xl p-2 text-sm cursor-pointer bg-white">
                    </div>
                </div>

                <div class="bg-white/60 backdrop-blur-md p-8 rounded-[2rem] border border-white shadow-sm space-y-5 hover:shadow-md transition">
                    <h3 class="font-extrabold text-lg text-gray-900 border-b border-gray-200 pb-2">2. Waktu Operasional</h3>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Jam Check-in (Mulai)</label>
                        <input type="text" name="checkin_time" value="{{ $setting->checkin_time }}" class="input-apple w-full rounded-2xl p-3.5 font-bold text-gray-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Jam Check-out (Maksimal)</label>
                        <input type="text" name="checkout_time" value="{{ $setting->checkout_time }}" class="input-apple w-full rounded-2xl p-3.5 font-bold text-gray-900">
                    </div>
                </div>
            </div>

            <div class="bg-white/60 backdrop-blur-md p-8 rounded-[2rem] border border-white shadow-sm hover:shadow-md transition w-full">
                <h3 class="font-extrabold text-lg text-gray-900 border-b border-gray-200 pb-2 mb-5 flex justify-between items-center">
                    <span>3. Fasilitas Beranda (Hingga 8 Pilihan)</span>
                    <span class="text-[10px] bg-blue-100 text-blue-700 px-3 py-1 rounded-full hidden md:inline">Kosongkan jika tak ingin ditampilkan</span>
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                    @for($i = 1; $i <= 8; $i++)
                        @php $fac = 'facility_' . $i; $ico = 'icon_' . $i; @endphp
                        <div class="bg-white/50 p-4 rounded-2xl border border-gray-100 shadow-sm flex flex-col">
                            <label class="block text-[10px] font-bold text-gray-500 uppercase mb-2">Fasilitas {{ $i }}</label>
                            <div class="flex gap-2 w-full mt-auto">
                                <input type="text" name="{{ $ico }}" value="{{ $setting->$ico }}" class="input-apple w-12 shrink-0 rounded-xl p-3 text-center text-xl" placeholder="❄️" title="Ketik Emoji">
                                <input type="text" name="{{ $fac }}" value="{{ $setting->$fac }}" class="input-apple min-w-0 flex-1 rounded-xl p-3 font-semibold text-sm truncate" placeholder="Nama Fasilitas...">
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <div class="bg-white/60 backdrop-blur-md p-8 rounded-[2rem] border border-white shadow-sm space-y-5 hover:shadow-md transition w-full">
                <h3 class="font-extrabold text-lg text-gray-900 border-b border-gray-200 pb-2">4. Konten Teks & Visual</h3>
                
                <div class="grid grid-cols-1 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Judul Utama Beranda</label>
                        <input type="text" name="hero_title" value="{{ $setting->hero_title }}" class="input-apple w-full rounded-2xl p-3.5 font-bold text-gray-900">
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

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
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

            <div class="pt-4 pb-8">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-lg py-5 rounded-full shadow-xl transition-transform hover:scale-[1.02] active:scale-95">
                    Simpan Semua Perubahan
                </button>
            </div>
        </form>

        <div class="w-full border-t border-white/60 my-2"></div>

        <div class="w-full bg-white/60 backdrop-blur-md p-8 rounded-[2rem] border border-white shadow-sm mb-8 mt-6 relative">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e5e7eb; padding-bottom: 16px; margin-bottom: 24px;">
                <h3 style="font-weight: 800; font-size: 18px; color: #111827; margin: 0;">Galeri Gambar Slideshow Utama (Hero)</h3>
                <span style="background: #dbeafe; color: #1d4ed8; font-weight: bold; font-size: 12px; padding: 4px 12px; border-radius: 9999px;">{{ isset($setting->heroImages) ? $setting->heroImages->count() : 0 }} Gambar</span>
            </div>

            <form action="/admin/pengaturan" method="POST" enctype="multipart/form-data" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end; background-color: rgba(255,255,255,0.6); padding: 20px; border-radius: 16px; border: 1px solid #e5e7eb; margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                @csrf @method('PUT')
                <div style="flex: 1 1 300px;">
                    <label style="display: block; font-size: 11px; font-weight: bold; color: #6b7280; text-transform: uppercase; margin-bottom: 8px;">Pilih Foto Hero (Bisa Banyak Sekaligus)</label>
                    <input type="file" name="hero_images[]" multiple required accept="image/*" style="width: 100%; height: 46px; box-sizing: border-box; padding: 10px 15px; border-radius: 10px; border: 1px solid #d1d5db; font-size: 13px; background: white; color: #4b5563; cursor: pointer;">
                </div>
                <div style="flex: 0 1 180px;">
                    <button type="submit" style="width: 100%; height: 46px; box-sizing: border-box; background-color: #2563eb; color: white; font-weight: bold; border-radius: 10px; border: none; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);">+ Upload Foto Hero</button>
                </div>
            </form>

            @if(isset($setting->heroImages) && $setting->heroImages->count() > 0)
                <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                    @foreach($setting->heroImages as $img)
                        <div style="width: 150px; border-radius: 12px; overflow: hidden; border: 1px solid #e5e7eb; background: white;">
                            <img src="{{ asset('storage/' . $img->image_path) }}" style="width: 100%; height: 150px; object-fit: cover;">
                            <form action="/admin/pengaturan/hero-image/{{ $img->id }}" method="POST" style="margin: 0;" onsubmit="return confirm('Hapus gambar ini dari slideshow?');">
                                @csrf @method('DELETE')
                                <button type="submit" style="width: 100%; padding: 8px; background: #fee2e2; color: #dc2626; font-size: 12px; font-weight: bold; border: none; cursor: pointer; text-align: center;">Hapus</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="color: #6b7280; font-size: 14px; font-style: italic; text-align: center; padding: 24px 0;">Belum ada gambar slideshow.</p>
            @endif
        </div>

        <div class="w-full bg-white/60 backdrop-blur-md p-8 rounded-[2rem] border border-white shadow-sm mb-8 relative">
            <h3 style="font-weight: 800; font-size: 18px; color: #111827; border-bottom: 1px solid #e5e7eb; padding-bottom: 16px; margin-bottom: 24px; margin-top: 0;">Kelola Destinasi Wisata Terdekat</h3>
            
            <form action="/admin/pengaturan/destinasi" method="POST" enctype="multipart/form-data" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-start; background-color: rgba(255,255,255,0.6); padding: 20px; border-radius: 16px; border: 1px solid #e5e7eb; margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                @csrf
                <div style="flex: 1 1 200px;">
                    <label style="display: block; font-size: 11px; font-weight: bold; color: #6b7280; text-transform: uppercase; margin-bottom: 8px;">Nama Tempat Wisata</label>
                    <input type="text" name="name" required placeholder="Misal: Kawah Sikidang" style="width: 100%; height: 46px; box-sizing: border-box; padding: 0 15px; border-radius: 10px; border: 1px solid #d1d5db; font-size: 14px; outline: none;">
                </div>
                <div style="flex: 0 1 180px; display: flex; gap: 10px;">
                    <div style="flex: 1;">
                        <label style="display: block; font-size: 11px; font-weight: bold; color: #6b7280; text-transform: uppercase; margin-bottom: 8px;">Jarak</label>
                        <input type="number" name="distance_number" required placeholder="10" style="width: 100%; height: 46px; box-sizing: border-box; padding: 0 10px; border-radius: 10px; border: 1px solid #d1d5db; font-size: 14px; text-align: center; outline: none;">
                    </div>
                    <div style="flex: 1;">
                        <label style="display: block; font-size: 11px; font-weight: bold; color: #6b7280; text-transform: uppercase; margin-bottom: 8px;">Satuan</label>
                        <select name="distance_unit" style="width: 100%; height: 46px; box-sizing: border-box; padding: 0 10px; border-radius: 10px; border: 1px solid #d1d5db; font-size: 13px; outline: none; cursor: pointer; background: white;">
                            <option value="Menit">Menit</option>
                            <option value="Jam">Jam</option>
                        </select>
                    </div>
                </div>
                <div style="flex: 1 1 200px;">
                    <label style="display: block; font-size: 11px; font-weight: bold; color: #6b7280; text-transform: uppercase; margin-bottom: 8px;">Foto Destinasi</label>
                    <input type="file" name="image" required accept="image/*" style="width: 100%; height: 46px; box-sizing: border-box; padding: 10px 15px; border-radius: 10px; border: 1px solid #d1d5db; font-size: 13px; background: white; color: #4b5563; cursor: pointer;">
                </div>
                <div style="flex: 1 1 100%;">
                    <label style="display: block; font-size: 11px; font-weight: bold; color: #6b7280; text-transform: uppercase; margin-bottom: 8px;">Deskripsi Singkat Wisata</label>
                    <textarea name="description" required placeholder="Tuliskan daya tarik dari tempat ini..." rows="2" style="width: 100%; box-sizing: border-box; padding: 15px; border-radius: 10px; border: 1px solid #d1d5db; font-size: 14px; outline: none; font-family: inherit; resize: vertical;"></textarea>
                </div>
                <div style="flex: 1 1 100%; display: flex; justify-content: flex-end;">
                    <button type="submit" style="background-color: #2563eb; color: white; font-weight: bold; padding: 0 30px; height: 46px; border-radius: 10px; border: none; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);">+ Tambah Destinasi</button>
                </div>
            </form>

            @if(isset($destinations) && count($destinations) > 0)
            <div style="display: flex; flex-wrap: wrap; gap: 20px;">
                @foreach($destinations as $dest)
                <div style="width: 220px; background: white; border-radius: 16px; border: 1px solid #e5e7eb; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    <img src="{{ asset('storage/' . $dest->image_path) }}" style="width: 100%; height: 160px; object-fit: cover; background: #f3f4f6;">
                    
                    <div style="padding: 16px; display: flex; flex-direction: column; flex: 1;">
                        <h4 style="font-weight: 800; font-size: 16px; margin: 0 0 4px 0; color: #111827; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $dest->name }}">{{ $dest->name }}</h4>
                        <p style="font-size: 14px; font-weight: 600; color: #16a34a; margin: 0 0 8px 0;">{{ $dest->distance }}</p>
                        <p style="font-size: 12px; color: #6b7280; margin: 0 0 16px 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $dest->description }}</p>
                        
                        <div style="display: flex; gap: 8px; margin-top: auto; padding-top: 16px; border-top: 1px solid #f3f4f6;">
                            <button type="button" onclick="editDestinasi({{ $dest->id }}, '{{ addslashes($dest->name) }}', '{{ addslashes($dest->distance) }}', '{{ addslashes(str_replace(array("\r", "\n"), '', $dest->description)) }}')" style="flex: 1; padding: 8px; background: #dbeafe; color: #1d4ed8; font-size: 12px; font-weight: bold; border: none; border-radius: 8px; cursor: pointer;">Edit</button>
                            
                            <form action="/admin/pengaturan/destinasi/{{ $dest->id }}" method="POST" style="flex: 1; margin: 0;" onsubmit="return confirm('Hapus destinasi ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" style="width: 100%; padding: 8px; background: #fee2e2; color: #dc2626; font-size: 12px; font-weight: bold; border: none; border-radius: 8px; cursor: pointer;">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
                <p style="color: #6b7280; font-size: 14px; font-style: italic; text-align: center; padding: 24px 0;">Belum ada destinasi ditambahkan.</p>
            @endif
            
            <div id="editModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">
                <div class="bg-white rounded-[2rem] p-8 w-full max-w-md shadow-2xl">
                    <h3 class="font-extrabold text-xl text-gray-900 mb-6">Edit Destinasi</h3>
                    <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf @method('PUT')
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 uppercase mb-2">Nama Tempat Wisata</label>
                            <input type="text" id="editName" name="name" required class="w-full rounded-xl p-3 font-semibold text-sm border border-gray-300 outline-none">
                        </div>
                        <div class="flex gap-3">
                            <div class="flex-1">
                                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-2">Jarak Angka</label>
                                <input type="number" id="editDistanceNumber" name="distance_number" required class="w-full rounded-xl p-3 font-semibold text-sm border border-gray-300 outline-none text-center">
                            </div>
                            <div class="flex-1">
                                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-2">Satuan</label>
                                <select id="editDistanceUnit" name="distance_unit" class="w-full rounded-xl p-3 font-semibold text-sm border border-gray-300 outline-none bg-white">
                                    <option value="Menit">Menit</option>
                                    <option value="Jam">Jam</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 uppercase mb-2">Deskripsi</label>
                            <textarea id="editDescription" name="description" required class="w-full rounded-xl p-3 font-semibold text-sm border border-gray-300 outline-none" rows="3"></textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 uppercase mb-2">Ganti Foto (Opsional)</label>
                            <input type="file" name="image" accept="image/*" class="w-full rounded-xl p-2 text-sm bg-gray-50 border border-gray-300">
                        </div>
                        <div class="flex gap-3 pt-4 border-t border-gray-100 mt-4">
                            <button type="button" onclick="closeEditModal()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold rounded-xl py-3 transition">Batal</button>
                            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl py-3 shadow-md transition">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="w-full bg-white/60 backdrop-blur-md p-8 rounded-[2rem] border border-white shadow-sm mb-16 relative">
            <h3 style="font-weight: 800; font-size: 18px; color: #111827; border-bottom: 1px solid #e5e7eb; padding-bottom: 16px; margin-bottom: 24px; margin-top: 0;">Kelola Galeri Momen Hotel</h3>
            
            <form action="/admin/pengaturan/galeri" method="POST" enctype="multipart/form-data" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end; background-color: rgba(255,255,255,0.6); padding: 20px; border-radius: 16px; border: 1px solid #e5e7eb; margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                @csrf
                <div style="flex: 1 1 300px;">
                    <label style="display: block; font-size: 11px; font-weight: bold; color: #6b7280; text-transform: uppercase; margin-bottom: 8px;">Pilih Foto (Bisa Banyak Sekaligus)</label>
                    <input type="file" name="images[]" multiple required accept="image/*" style="width: 100%; height: 46px; box-sizing: border-box; padding: 10px 15px; border-radius: 10px; border: 1px solid #d1d5db; font-size: 13px; background: white; color: #4b5563; cursor: pointer;">
                </div>
                <div style="flex: 0 1 150px;">
                    <button type="submit" style="width: 100%; height: 46px; box-sizing: border-box; background-color: #2563eb; color: white; font-weight: bold; border-radius: 10px; border: none; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);">+ Upload Foto</button>
                </div>
            </form>

            @if(isset($galleries) && count($galleries) > 0)
            <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                @foreach($galleries as $gal)
                <div style="width: 150px; border-radius: 12px; overflow: hidden; border: 1px solid #e5e7eb; background: white;">
                    <img src="{{ asset('storage/' . $gal->image_path) }}" style="width: 100%; height: 150px; object-fit: cover;">
                    <form action="/admin/pengaturan/galeri/{{ $gal->id }}" method="POST" style="margin: 0;" onsubmit="return confirm('Hapus foto galeri ini?');">
                        @csrf @method('DELETE')
                        <button type="submit" style="width: 100%; padding: 8px; background: #fee2e2; color: #dc2626; font-size: 12px; font-weight: bold; border: none; cursor: pointer;">Hapus</button>
                    </form>
                </div>
                @endforeach
            </div>
            @else
                 <p style="color: #6b7280; font-size: 14px; font-style: italic; text-align: center; padding: 24px 0;">Belum ada foto galeri momen ditambahkan.</p>
            @endif
        </div>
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

       function editDestinasi(id, name, distance, description) {
            document.getElementById('editName').value = name;
            document.getElementById('editDescription').value = description;
            
            // Memecah "10 Menit" menjadi "10" dan "Menit"
            let parts = distance.split(' ');
            document.getElementById('editDistanceNumber').value = parts[0] || '';
            document.getElementById('editDistanceUnit').value = parts[1] || 'Menit';
            
            document.getElementById('editForm').action = '/admin/pengaturan/destinasi/' + id;
            const modal = document.getElementById('editModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>