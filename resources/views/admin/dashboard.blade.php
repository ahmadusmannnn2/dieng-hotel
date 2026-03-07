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
        }

        /* Background Animasi Mesh Gradient */
        .bg-mesh {
            position: fixed;
            inset: 0;
            z-index: -1;
            background-color: #f5f5f7;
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

        .orb-3 {
            position: absolute;
            top: 30%;
            left: 40%;
            width: 30vw;
            height: 30vw;
            background: rgba(249, 115, 22, 0.25);
            border-radius: 50%;
            filter: blur(90px);
            animation: float 14s ease-in-out infinite alternate;
        }

        @keyframes float {
            0% {
                transform: translate(0, 0) scale(1);
            }

            100% {
                transform: translate(30px, 50px) scale(1.1);
            }
        }

        /* Kaca Super Jernih & Asik */
        .glass-panel {
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(40px);
            -webkit-backdrop-filter: blur(40px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.15), inset 0 0 0 1px rgba(255, 255, 255, 0.5);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.9);
        }

        .fade-in-up {
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
        }

        .delay-100 {
            animation-delay: 100ms;
        }

        .delay-200 {
            animation-delay: 200ms;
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
        <div class="orb-3"></div>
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
            <a href="/admin" class="flex items-center px-4 py-3.5 bg-white/60 text-black rounded-2xl transition-transform transform hover:scale-[1.02] shadow-sm border border-white group">
                <svg class="w-5 h-5 shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="font-bold text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Kamar</span>
            </a>
            <a href="/admin/kategori" class="flex items-center px-4 py-3.5 text-gray-700 hover:bg-white/40 hover:text-black rounded-2xl transition-all group border border-transparent hover:border-white/50">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span class="font-medium text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Kategori</span>
            </a>
            <a href="/admin/pesanan" class="flex items-center px-4 py-3.5 text-gray-700 hover:bg-white/40 hover:text-black rounded-2xl transition-all group border border-transparent hover:border-white/50">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                <span class="font-medium text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Pesanan Tamu</span>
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

        <header
            class="pt-6 pb-4 px-6 md:px-10 flex flex-wrap justify-between items-center border-b border-white/40 gap-4">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()"
                    class="p-2 bg-white/50 border border-white hover:bg-white rounded-full text-gray-700 shadow-sm transition focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h7"></path>
                    </svg>
                </button>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-gray-900 drop-shadow-sm">
                        Workspace</h1>
                    <p class="text-xs md:text-sm text-gray-600 mt-1 font-medium">Halo, {{ Auth::user()->name }}</p>
                </div>
            </div>
            <a href="/admin/tambah-kamar"
                class="bg-black/90 backdrop-blur-md hover:bg-black text-white font-semibold py-2.5 px-6 rounded-full shadow-lg transition-transform transform hover:scale-105 active:scale-95 text-sm flex items-center gap-2">
                <span>+</span> <span class="hidden md:inline">Tambah Kamar</span>
            </a>
        </header>

        <div class="p-6 md:p-10 overflow-y-auto flex-1 custom-scrollbar">

            @if(session('success'))
                <div id="toast"
                    class="bg-green-500/10 backdrop-blur-md border border-green-500/30 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm fade-in-up">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 fade-in-up delay-100">
                <div
                    class="glass-card p-6 rounded-[2rem] shadow-sm flex items-center justify-between hover:shadow-md transition">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Total Kamar</p>
                        <p class="text-3xl font-extrabold text-black drop-shadow-sm">{{ $totalRooms }}</p>
                    </div>
                    <div
                        class="w-12 h-12 bg-blue-500/20 text-blue-700 rounded-full flex items-center justify-center border border-blue-500/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m3-4h1m-1 4h1m-5 8h5">
                            </path>
                        </svg>
                    </div>
                </div>

                <div
                    class="glass-card p-6 rounded-[2rem] shadow-sm flex items-center justify-between hover:shadow-md transition">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Daya Tampung</p>
                        <p class="text-3xl font-extrabold text-black drop-shadow-sm">{{ $totalCapacity }} <span
                                class="text-sm text-gray-500 font-medium tracking-normal">Tamu</span></p>
                    </div>
                    <div
                        class="w-12 h-12 bg-orange-500/20 text-orange-700 rounded-full flex items-center justify-center border border-orange-500/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                </div>

                <div
                    class="glass-card p-6 rounded-[2rem] shadow-sm flex items-center justify-between hover:shadow-md transition">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Tipe Kategori</p>
                        <p class="text-3xl font-extrabold text-black drop-shadow-sm">{{ $totalCategories }}</p>
                    </div>
                    <div
                        class="w-12 h-12 bg-purple-500/20 text-purple-700 rounded-full flex items-center justify-center border border-purple-500/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="flex flex-col md:flex-row justify-between items-center mb-6 fade-in-up delay-200 gap-4">
                <h2 class="text-xl font-extrabold text-gray-900 drop-shadow-sm">Inventaris Kamar</h2>
                <div class="relative w-full md:w-72">
                    <svg class="w-5 h-5 absolute left-4 top-3 text-gray-500" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Cari ruangan..."
                        class="w-full pl-12 pr-4 py-3 bg-white/60 backdrop-blur-md border border-white/80 rounded-full shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none focus:bg-white text-sm font-bold transition">
                </div>
            </div>

            <div class="glass-card rounded-[2rem] overflow-hidden shadow-sm fade-in-up delay-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm whitespace-nowrap" id="roomsTable">
                        <thead class="bg-white/40 border-b border-white/50">
                            <tr>
                                <th class="px-8 py-5 font-bold text-xs text-gray-500 uppercase tracking-widest">Ruangan
                                </th>
                                <th class="px-8 py-5 font-bold text-xs text-gray-500 uppercase tracking-widest">Kategori
                                </th>
                                <th class="px-8 py-5 font-bold text-xs text-gray-500 uppercase tracking-widest">Harga
                                </th>
                                <th
                                    class="px-8 py-5 font-bold text-xs text-gray-500 uppercase tracking-widest text-right">
                                    Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/40">
                            @foreach($rooms as $room)
                                <tr class="hover:bg-white/50 transition duration-200 group room-row">
                                    <td class="px-8 py-6">
                                        <p class="font-bold text-gray-900 text-base room-name drop-shadow-sm">
                                            {{ $room->name }}</p>
                                        <p class="text-xs text-gray-500 mt-1 font-medium">Kapasitas {{ $room->capacity }}
                                            Orang</p>
                                    </td>
                                    <td class="px-8 py-6">
                                        <span
                                            class="bg-white/60 border border-white text-gray-700 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide shadow-sm">
                                            {{ $room->category->name }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 font-extrabold text-gray-900 drop-shadow-sm">
                                        Rp {{ number_format($room->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-8 py-6 text-right space-x-2">
                                        <a href="/admin/detail-kamar/{{ $room->id }}"
                                            class="bg-white/80 border border-white hover:bg-white text-black px-5 py-2.5 rounded-full text-xs font-bold transition shadow-sm inline-block">Detail</a>
                                        <a href="/admin/edit-kamar/{{ $room->id }}"
                                            class="bg-blue-500/10 border border-blue-500/20 hover:bg-blue-500 hover:text-white text-blue-700 px-5 py-2.5 rounded-full text-xs font-bold transition shadow-sm inline-block">Edit</a>

                                        <form action="/admin/hapus-kamar/{{ $room->id }}" method="POST" class="inline-block"
                                            onsubmit="return confirm('Hapus kamar {{ $room->name }}?');">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-500/10 border border-red-500/20 hover:bg-red-500 hover:text-white text-red-600 px-5 py-2.5 rounded-full text-xs font-bold transition shadow-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if(count($rooms) == 0)
                        <div class="text-center py-16 text-gray-500 font-bold text-sm bg-white/30">Belum ada inventaris
                            ruangan.</div>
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