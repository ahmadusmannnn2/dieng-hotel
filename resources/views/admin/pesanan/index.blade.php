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
        .glass-panel { background: rgba(255, 255, 255, 0.55); backdrop-filter: blur(40px); border: 1px solid rgba(255, 255, 255, 0.8); box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.15), inset 0 0 0 1px rgba(255, 255, 255, 0.5); }
        .fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .sidebar-transition { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        
        /* Modifikasi Dropdown Native (Menyembunyikan panah bawaan browser) */
        .select-status { appearance: none; -webkit-appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='currentColor'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 0.7rem top 50%; background-size: 0.8rem auto; }
    </style>
</head>
<body class="h-screen flex antialiased p-3 md:p-4 gap-4">

    <div class="bg-mesh"><div class="orb-1"></div><div class="orb-2"></div></div>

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
            
            <a href="/admin/pesanan" class="flex items-center px-4 py-3.5 bg-white/60 text-black rounded-2xl transition-transform transform hover:scale-[1.02] shadow-sm border border-white group">
                <svg class="w-5 h-5 shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                <span class="font-bold text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Pesanan Tamu</span>
            </a>

            <a href="/admin/pengaturan" class="flex items-center px-4 py-3.5 text-gray-700 hover:bg-white/40 hover:text-black rounded-2xl transition-all group border border-transparent hover:border-white/50">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span class="font-medium text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Pengaturan</span>
            </a>
            <a href="/admin/pengelola" class="flex items-center px-4 py-3.5 text-gray-700 hover:bg-white/40 hover:text-black rounded-2xl transition-all group border border-transparent hover:border-white/50">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span class="font-medium text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Pengelola Akun</span>
            </a>
        </nav>

        <div class="p-4">
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="w-full bg-white/40 hover:bg-red-500 hover:text-white text-red-500 font-semibold py-3.5 rounded-2xl transition shadow-sm flex items-center justify-center">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span class="text-sm ml-2 whitespace-nowrap sidebar-text sidebar-transition">Keluar Sesi</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full glass-panel rounded-[2.5rem] overflow-hidden relative fade-in-up">
        
        <header class="pt-6 pb-4 px-6 md:px-10 flex flex-wrap justify-between items-center border-b border-white/40 gap-4">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="p-2 bg-white/50 border border-white hover:bg-white rounded-full text-gray-700 shadow-sm transition focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                </button>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-gray-900 drop-shadow-sm">Daftar Pesanan</h1>
                    <p class="text-xs md:text-sm text-gray-600 mt-1 font-medium">Riwayat reservasi tamu hotel Anda</p>
                </div>
            </div>
            <div class="bg-blue-600 text-white font-bold py-2.5 px-6 rounded-full shadow-lg text-sm">
                Total: {{ count($bookings) }} Pesanan
            </div>
        </header>

        <div class="p-6 md:p-10 overflow-y-auto flex-1 custom-scrollbar">
            
            @if(session('success'))
            <div id="toast" class="bg-green-500/10 backdrop-blur-md border border-green-500/30 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm fade-in-up">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold text-sm">{{ session('success') }}</span>
            </div>
            @endif

            <div class="bg-white/60 backdrop-blur-md border border-white/90 rounded-[2rem] overflow-hidden shadow-sm fade-in-up">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-white/50 border-b border-white/60">
                            <tr>
                                <th class="px-6 py-5 font-bold text-xs text-gray-500 uppercase tracking-widest">ID</th>
                                <th class="px-6 py-5 font-bold text-xs text-gray-500 uppercase tracking-widest">Tamu & Kontak</th>
                                <th class="px-6 py-5 font-bold text-xs text-gray-500 uppercase tracking-widest">Kamar</th>
                                <th class="px-6 py-5 font-bold text-xs text-gray-500 uppercase tracking-widest">Tgl Menginap</th>
                                <th class="px-6 py-5 font-bold text-xs text-gray-500 uppercase tracking-widest">Status</th>
                                <th class="px-6 py-5 font-bold text-xs text-gray-500 uppercase tracking-widest text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/50">
                            @foreach($bookings as $book)
                            <tr class="hover:bg-white/70 transition duration-200 group">
                                <td class="px-6 py-6 font-extrabold text-gray-900">#{{ $book->id }}</td>
                                <td class="px-6 py-6">
                                    <p class="font-extrabold text-gray-900 text-base drop-shadow-sm">{{ $book->nama }}</p>
                                    <p class="text-gray-600 font-medium text-xs mt-1">{{ $book->telepon }} | {{ $book->email }}</p>
                                    @if($book->catatan)
                                        <p class="text-orange-600 font-medium text-xs mt-1 italic max-w-[200px] truncate" title="{{ $book->catatan }}">"{{ $book->catatan }}"</p>
                                    @endif
                                </td>
                                <td class="px-6 py-6">
                                    <p class="font-bold text-gray-900">{{ $book->room->name }}</p>
                                    <p class="text-gray-500 font-medium text-xs mt-1">{{ $book->tamu }} Orang</p>
                                </td>
                                <td class="px-6 py-6">
                                    <p class="font-bold text-gray-900">{{ date('d M Y', strtotime($book->checkin)) }}</p>
                                    <p class="text-gray-500 font-medium text-xs mt-1">s/d {{ date('d M Y', strtotime($book->checkout)) }}</p>
                                </td>
                                <td class="px-6 py-6">
                                    <form action="/admin/pesanan/{{ $book->id }}" method="POST">
                                        @csrf @method('PUT')
                                        <select name="status" onchange="this.form.submit()" class="select-status px-5 py-2.5 rounded-full text-xs font-extrabold border cursor-pointer shadow-sm focus:outline-none focus:ring-4 transition-all pr-8
                                            {{ $book->status == 'Pending' ? 'bg-orange-100 text-orange-700 border-orange-200 focus:ring-orange-100' : '' }}
                                            {{ $book->status == 'Dikonfirmasi' ? 'bg-blue-100 text-blue-700 border-blue-200 focus:ring-blue-100' : '' }}
                                            {{ $book->status == 'Selesai' ? 'bg-green-100 text-green-700 border-green-200 focus:ring-green-100' : '' }}
                                            {{ $book->status == 'Batal' ? 'bg-red-100 text-red-700 border-red-200 focus:ring-red-100' : '' }}
                                        ">
                                            <option value="Pending" {{ $book->status == 'Pending' ? 'selected' : '' }} class="bg-white text-black">Pending</option>
                                            <option value="Dikonfirmasi" {{ $book->status == 'Dikonfirmasi' ? 'selected' : '' }} class="bg-white text-black">Dikonfirmasi</option>
                                            <option value="Selesai" {{ $book->status == 'Selesai' ? 'selected' : '' }} class="bg-white text-black">Selesai</option>
                                            <option value="Batal" {{ $book->status == 'Batal' ? 'selected' : '' }} class="bg-white text-black">Batal</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-6 py-6 text-right">
                                    <form action="/admin/pesanan/{{ $book->id }}" method="POST" onsubmit="return confirm('Hapus riwayat pesanan atas nama {{ $book->nama }}?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-red-500/10 border border-red-500/20 hover:bg-red-500 hover:text-white text-red-600 p-2.5 rounded-xl font-bold transition shadow-sm" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if(count($bookings) == 0)
                        <div class="text-center py-16 text-gray-500 font-bold text-sm bg-white/30">Belum ada pesanan yang masuk.</div>
                    @endif
                </div>
            </div>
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
    </script>
</body>
</html>