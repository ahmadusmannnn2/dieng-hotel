<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Admin | {{ $global_setting->hotel_name ?? 'Dieng Hotel' }}</title>
    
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
        .input-apple { background-color: rgba(255,255,255,0.7); border: 1px solid #e5e7eb; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
        .input-apple:focus { background-color: #ffffff; border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15); outline: none; }
        .fade-in-up { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .sidebar-transition { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
    </style>
</head>

<body class="h-screen flex antialiased p-3 md:p-4 gap-4" x-data="{ modalOpen: false, editId: '', editName: '' }">
    <div class="bg-mesh"><div class="orb-1"></div><div class="orb-2"></div></div>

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

            <a href="/admin/pengaturan" class="flex items-center px-4 py-3.5 text-gray-700 hover:bg-white/40 hover:text-black rounded-2xl transition-all group border border-transparent hover:border-white/50">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span class="font-medium text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Pengaturan</span>
            </a>

            <a href="/admin/pengelola" class="flex items-center px-4 py-3.5 bg-white/60 text-black rounded-2xl transition-transform transform hover:scale-[1.02] shadow-sm border border-white group">
                <svg class="w-5 h-5 shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span class="font-bold text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Pengelola Akun</span>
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

    <main class="flex-1 glass-panel rounded-[2.5rem] overflow-y-auto relative fade-in-up p-6 md:p-10 custom-scrollbar">
        <header class="flex justify-between items-center mb-10 border-b border-white/50 pb-6 gap-4">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="p-2 bg-white/50 border border-white hover:bg-white rounded-full text-gray-700 shadow-sm transition focus:outline-none shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                </button>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-gray-900">Pengelola Sistem</h1>
                    <p class="text-xs md:text-sm text-gray-600 font-medium mt-1">Tambah admin baru, hapus, atau ganti kata sandi.</p>
                </div>
            </div>
            <a href="/" target="_blank" class="hidden md:flex bg-black hover:bg-gray-800 text-white px-6 py-3 rounded-full font-bold text-sm transition shadow-lg items-center gap-2">Lihat Beranda &rarr;</a>
        </header>

        @if(session('success'))
            <div id="toast" class="bg-green-500/10 border border-green-500/30 text-green-700 px-6 py-4 rounded-2xl mb-8 font-bold text-sm flex items-center shadow-sm transition-opacity duration-500">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div id="toast" class="bg-red-500/10 border border-red-500/30 text-red-700 px-6 py-4 rounded-2xl mb-8 font-bold text-sm flex items-center shadow-sm transition-opacity duration-500">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-4">
                <h3 class="font-extrabold text-lg text-gray-900 mb-4 border-b border-gray-200 pb-2">Daftar Admin Aktif</h3>
                
                @foreach($admins as $admin)
                <div class="bg-white/60 backdrop-blur-md p-5 rounded-[2rem] border border-white shadow-sm hover:shadow-md transition flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-tr from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-inner">
                            {{ substr($admin->name, 0, 1) }}
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-lg">
                                {{ $admin->name }} 
                                @if(auth()->id() === $admin->id) 
                                    <span class="text-[10px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full ml-1 align-middle">Anda</span> 
                                @endif
                            </h4>
                            <p class="text-sm text-gray-500 font-medium">{{ $admin->email }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <button @click="modalOpen = true; editId = '{{ $admin->id }}'; editName = '{{ $admin->name }}'" class="bg-white hover:bg-blue-50 text-blue-600 border border-gray-200 px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm">
                            Ganti Sandi
                        </button>
                        
                        @if(auth()->id() !== $admin->id)
                        <form action="/admin/pengelola/{{ $admin->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus admin ini secara permanen?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="bg-white hover:bg-red-50 text-red-500 border border-gray-200 p-2 rounded-xl text-xs font-bold transition shadow-sm" title="Hapus Admin">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <div>
                <div class="bg-white/60 backdrop-blur-md p-6 lg:p-8 rounded-[2rem] border border-white shadow-sm sticky top-0">
                    <h3 class="font-extrabold text-lg text-gray-900 border-b border-gray-200 pb-2 mb-6">Tambah Admin Baru</h3>
                    
                    <form action="/admin/pengelola" method="POST" class="space-y-5">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Nama Lengkap</label>
                            <input type="text" name="name" required class="input-apple w-full rounded-2xl p-3.5 font-bold text-gray-900" placeholder="John Doe">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Alamat Email</label>
                            <input type="email" name="email" required class="input-apple w-full rounded-2xl p-3.5 font-bold text-gray-900" placeholder="admin@hotel.com">
                            @error('email') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Kata Sandi (Min 8 Karakter)</label>
                            <input type="password" name="password" required minlength="8" class="input-apple w-full rounded-2xl p-3.5 font-bold text-gray-900" placeholder="••••••••">
                        </div>
                        <button type="submit" class="w-full bg-black hover:bg-gray-800 text-white font-extrabold py-4 rounded-xl shadow-lg transition-transform hover:-translate-y-0.5 mt-2">
                            + Simpan Admin
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <div x-show="modalOpen" class="fixed inset-0 z-50 flex items-center justify-center px-4" style="display: none;">
        <div x-show="modalOpen" x-transition.opacity class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="modalOpen = false"></div>
        
        <div x-show="modalOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform scale-90"
             x-transition:enter-end="opacity-100 transform scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform scale-100"
             x-transition:leave-end="opacity-0 transform scale-90"
             class="bg-white/90 backdrop-blur-xl border border-white p-8 rounded-[2.5rem] shadow-2xl w-full max-w-md relative z-10">
             
            <h3 class="text-2xl font-extrabold text-gray-900 mb-2">Ganti Kata Sandi</h3>
            <p class="text-gray-500 text-sm mb-6 font-medium">Ubah sandi untuk admin: <span class="font-bold text-blue-600" x-text="editName"></span></p>
            
            <form :action="'/admin/pengelola/' + editId + '/password'" method="POST" class="space-y-5">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Kata Sandi Baru</label>
                    <input type="password" name="password" required minlength="8" class="input-apple w-full rounded-2xl p-4 font-bold text-gray-900" placeholder="Masukkan sandi baru...">
                </div>
                
                <div class="flex gap-3 pt-2">
                    <button type="button" @click="modalOpen = false" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3.5 rounded-xl transition">Batal</button>
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-lg transition">Simpan Sandi</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const texts = document.querySelectorAll('.sidebar-text');
            const brand = document.getElementById('sidebar-brand');
            
            if (sidebar.classList.contains('w-64')) {
                sidebar.classList.replace('w-64', 'w-20');
                brand.classList.add('opacity-0', 'w-0');
                brand.classList.remove('ml-3'); 
                
                texts.forEach(t => { 
                    t.classList.add('opacity-0', 'w-0'); 
                    t.classList.remove('ml-3'); 
                });
            } else {
                sidebar.classList.replace('w-20', 'w-64');
                brand.classList.remove('opacity-0', 'w-0');
                brand.classList.add('ml-3');
                
                setTimeout(() => { 
                    texts.forEach(t => { 
                        t.classList.remove('opacity-0', 'w-0'); 
                        t.classList.add('ml-3'); 
                    }); 
                }, 100);
            }
        }

        setTimeout(() => { 
            let t = document.getElementById('toast'); 
            if(t) { t.style.opacity = '0'; setTimeout(() => t.remove(), 500); } 
        }, 4000);
    </script>
</body>
</html>