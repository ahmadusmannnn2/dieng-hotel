<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Tamu - {{ \App\Models\Setting::first()->hotel_name ?? 'Dieng Hotel' }}</title>
    @if(!empty(\App\Models\Setting::first()->logo)) <link rel="icon" type="image/png" href="{{ asset('storage/' . \App\Models\Setting::first()->logo) }}"> @else <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}"> @endif
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; color: #1d1d1f; overflow: hidden; }
        .bg-mesh { position: fixed; inset: 0; z-index: -1; background-color: #f5f5f7; }
        .orb-1 { position: absolute; top: -10%; left: -10%; width: 50vw; height: 50vw; background: rgba(59, 130, 246, 0.4); border-radius: 50%; filter: blur(100px); animation: float 10s ease-in-out infinite alternate; }
        .orb-2 { position: absolute; bottom: -10%; right: -10%; width: 40vw; height: 40vw; background: rgba(168, 85, 247, 0.3); border-radius: 50%; filter: blur(120px); animation: float 12s ease-in-out infinite alternate-reverse; }
        @keyframes float { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(30px, 50px) scale(1.1); } }
        .glass-panel { background: rgba(255, 255, 255, 0.45); backdrop-filter: blur(40px); border: 1px solid rgba(255, 255, 255, 0.8); box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.15), inset 0 0 0 1px rgba(255, 255, 255, 0.5); }
        .glass-card { background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.9); }
        .fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .sidebar-transition { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.1); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(0,0,0,0.2); }
    </style>
</head>
<body class="h-screen flex antialiased p-3 md:p-4 gap-4">

    <div class="bg-mesh"><div class="orb-1"></div><div class="orb-2"></div></div>

    <aside id="sidebar" class="w-64 glass-panel rounded-[2rem] flex flex-col h-full z-20 relative sidebar-transition shrink-0 overflow-x-hidden">
        <div class="p-6 flex items-center overflow-hidden">
            @if(!empty(\App\Models\Setting::first()->logo)) <img src="{{ asset('storage/' . \App\Models\Setting::first()->logo) }}" alt="Logo" class="w-8 h-8 min-w-[32px] min-h-[32px] object-contain bg-white rounded-full p-0.5 shadow-lg shrink-0"> @else <div class="w-8 h-8 min-w-[32px] min-h-[32px] bg-black rounded-full flex items-center justify-center shrink-0 shadow-lg"><span class="text-white font-bold text-sm">{{ substr(\App\Models\Setting::first()->hotel_name ?? 'D', 0, 1) }}</span></div> @endif
            <h2 id="sidebar-brand" class="text-xl font-extrabold tracking-tight text-black whitespace-nowrap ml-3">{{ \App\Models\Setting::first()->hotel_name ?? 'Hotel' }}</h2>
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
            
            <a href="/admin/pesanan" class="flex items-center px-4 py-3.5 bg-white/60 text-black rounded-2xl transition-transform transform hover:scale-[1.02] shadow-sm border border-white group relative">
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

    <main class="flex-1 flex flex-col h-full glass-panel rounded-[2.5rem] overflow-y-auto relative fade-in-up custom-scrollbar">

        <header class="pt-6 pb-4 px-6 md:px-10 flex flex-wrap justify-between items-center border-b border-gray-200/50 gap-4 sticky top-0 bg-white/40 backdrop-blur-xl z-10">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="p-2 bg-white/60 border border-white hover:bg-white rounded-full text-gray-700 shadow-sm transition focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                </button>
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-gray-900 drop-shadow-sm">Pesanan Tamu</h1>
                    <p class="text-xs md:text-sm text-gray-600 mt-1 font-medium">Kelola reservasi dan hubungi tamu secara otomatis.</p>
                </div>
            </div>
            
            <div class="relative w-full md:w-80">
                <svg class="w-5 h-5 absolute left-4 top-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Cari nama pemesan..." class="w-full pl-12 pr-4 py-2.5 bg-white/60 backdrop-blur-md border border-white/80 rounded-full shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none focus:bg-white text-sm font-bold transition">
            </div>
        </header>

        <div class="p-6 md:p-10 flex-1">

            @if(session('success'))
                <div id="toast" class="bg-green-500/10 backdrop-blur-md border border-green-500/30 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm fade-in-up">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <div class="glass-card rounded-[2rem] overflow-hidden shadow-sm fade-in-up delay-100 border border-white/60">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm whitespace-nowrap" id="pesananTable">
                        <thead class="bg-white/40 border-b border-white/50">
                            <tr>
                                <th class="px-8 py-5 font-bold text-xs text-gray-500 uppercase tracking-widest">Detail Tamu</th>
                                <th class="px-8 py-5 font-bold text-xs text-gray-500 uppercase tracking-widest">Kamar & Jadwal</th>
                                <th class="px-8 py-5 font-bold text-xs text-gray-500 uppercase tracking-widest text-center">Status</th>
                                <th class="px-8 py-5 font-bold text-xs text-gray-500 uppercase tracking-widest text-right">Aksi & WA</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/40">
                            @foreach($bookings as $booking)
                                <tr class="hover:bg-white/50 transition duration-200 group pesanan-row">
                                    
                                    <td class="px-8 py-6">
                                        <p class="font-extrabold text-gray-900 text-base pesanan-name">{{ $booking->nama ?? 'Tanpa Nama' }}</p>
                                        <p class="text-xs text-gray-600 mt-1 font-semibold flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                            {{ $booking->telepon ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="px-8 py-6">
                                        <p class="font-bold text-blue-700 text-sm bg-blue-50 px-3 py-1 rounded-lg inline-block border border-blue-100 shadow-sm mb-2">
                                            {{ $booking->room->name ?? 'Kamar Dihapus' }} ({{ $booking->tamu }} Tamu)
                                        </p>
                                        <p class="text-xs text-gray-600 font-bold flex items-center gap-2">
                                            <span class="text-green-600 bg-green-50 px-2 py-0.5 rounded border border-green-100">In: {{ \Carbon\Carbon::parse($booking->checkin)->format('d M y') }}</span> 
                                            &rarr; 
                                            <span class="text-red-600 bg-red-50 px-2 py-0.5 rounded border border-red-100">Out: {{ \Carbon\Carbon::parse($booking->checkout)->format('d M y') }}</span>
                                        </p>
                                    </td>

                                    <td class="px-8 py-6 text-center">
                                        <form action="/admin/pesanan/{{ $booking->id }}" method="POST" class="inline-block">
                                            @csrf @method('PUT')
                                            <select name="status" onchange="this.form.submit()" class="bg-white/80 border border-gray-200 text-sm font-bold rounded-xl px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none cursor-pointer shadow-sm
                                                {{ $booking->status == 'Selesai' ? 'text-green-600 border-green-200' : '' }}
                                                {{ $booking->status == 'Batal' ? 'text-red-600 border-red-200' : '' }}
                                                {{ $booking->status == 'Dikonfirmasi' ? 'text-blue-600 border-blue-200' : '' }}
                                                {{ $booking->status == 'Pending' ? 'text-orange-500 border-orange-200' : '' }}
                                            ">
                                                <option value="Pending" {{ $booking->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="Dikonfirmasi" {{ $booking->status == 'Dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                                                <option value="Selesai" {{ $booking->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                                <option value="Batal" {{ $booking->status == 'Batal' ? 'selected' : '' }}>Batal</option>
                                            </select>
                                        </form>
                                    </td>

                                    <td class="px-8 py-6 text-right space-x-2 flex justify-end items-center">
                                        <button type="button" 
                                            onclick="kirimWA('{{ addslashes($booking->nama) }}', '{{ $booking->telepon }}', '{{ addslashes($booking->room->name ?? 'Kamar') }}', '{{ \Carbon\Carbon::parse($booking->checkin)->format('d M Y') }}', '{{ \Carbon\Carbon::parse($booking->checkout)->format('d M Y') }}', '{{ $booking->status }}')" 
                                            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2.5 rounded-full text-xs font-bold transition shadow-md flex items-center gap-2 transform hover:scale-105 active:scale-95" title="Kirim Info via WhatsApp">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.385 0 0 5.385 0 12.031c0 2.126.554 4.197 1.604 6.01L.067 24l6.113-1.606A11.968 11.968 0 0012.031 24c6.646 0 12.031-5.385 12.031-12.031S18.677 0 12.031 0zm0 22.015a9.96 9.96 0 01-5.075-1.378l-.364-.216-3.774.99.99-3.68-.236-.376a9.967 9.967 0 01-1.526-5.324c0-5.503 4.48-9.983 9.985-9.983s9.985 4.48 9.985 9.983-4.482 9.983-9.985 9.983zM17.5 14.548c-.3-.15-1.773-.876-2.046-.976-.273-.101-.473-.15-.673.15-.2.301-.773.976-.946 1.176-.174.201-.348.226-.648.076-2.037-.996-3.486-2.071-4.708-4.148-.173-.296-.019-.456.13-.606.134-.135.3-.35.45-.526.15-.175.2-.3.3-.5s.05-.375-.025-.525c-.075-.15-.673-1.625-.922-2.225-.24-.585-.485-.505-.673-.514l-.574-.01c-.2 0-.523.075-.797.375C5.877 7.55 5 8.376 5 10.027s1.82 3.251 2.07 3.583c.25.332 2.443 3.733 5.918 5.233.826.357 1.47.57 1.972.73.829.263 1.583.226 2.179.137.668-.1 2.046-.837 2.336-1.646.29-.81.29-1.503.204-1.647-.086-.144-.31-.231-.61-.38z"/></svg>
                                            Kirim Pesan
                                        </button>

                                        <a href="/admin/pesanan/{{ $booking->id }}/struk" target="_blank" 
   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-full text-xs font-bold transition shadow-md flex items-center gap-2 transform hover:scale-105 active:scale-95" title="Lihat & Cetak Struk">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
    Struk
</a>

                                        <form action="/admin/pesanan/{{ $booking->id }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus pesanan dari {{ $booking->nama }}? Data yang dihapus tidak bisa dikembalikan.');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="bg-red-500/10 border border-red-500/20 hover:bg-red-500 hover:text-white text-red-600 p-2.5 rounded-full font-bold transition shadow-sm" title="Hapus Riwayat">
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

        function searchTable() {
            let input = document.getElementById("searchInput");
            let filter = input.value.toLowerCase();
            let table = document.getElementById("pesananTable");
            let tr = table.getElementsByClassName("pesanan-row");

            for (let i = 0; i < tr.length; i++) {
                let nameElement = tr[i].querySelector(".pesanan-name");
                if (nameElement) {
                    let txtValue = nameElement.textContent || nameElement.innerText;
                    if (txtValue.toLowerCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }       
            }
        }

        // LOGIKA AUTOMATED WHATSAPP TEMPLATE
        function kirimWA(nama, telepon, kamar, checkin, checkout, status) {
            if (!telepon || telepon.trim() === '-' || telepon.trim() === '') {
                alert('Tamu ini tidak mencantumkan nomor telepon.');
                return;
            }

            // Rapikan nomor telepon (Ubah 08 jadi 628)
            let phone = telepon.trim().replace(/\D/g, ''); 
            if (phone.startsWith('0')) {
                phone = '62' + phone.substring(1);
            }

            let hotelName = "{{ \App\Models\Setting::first()->hotel_name ?? 'Dieng Hotel' }}";
            let pesan = '';

            // Template berdasarkan Status yang dipilih
            if (status === 'Dikonfirmasi') {
                pesan = `Halo Kak *${nama}*,\n\nTerima kasih telah melakukan reservasi di *${hotelName}*.\n\nBerikut adalah detail pesanan Anda yang telah *DIKONFIRMASI* ✅:\n🏨 Kamar: ${kamar}\n📅 Check-in: ${checkin}\n📅 Check-out: ${checkout}\n\nKami sangat menantikan kedatangan Kakak. Jika ada pertanyaan atau kebutuhan khusus, silakan balas pesan ini ya.\n\nSalam hangat,\nResepsionis ${hotelName}`;
            } else if (status === 'Pending') {
                pesan = `Halo Kak *${nama}*,\n\nKami telah menerima permintaan reservasi Anda untuk kamar *${kamar}* (Check-in: ${checkin}).\n\nSaat ini pesanan Anda sedang dalam status *PENDING* ⏳. Mohon segera menyelesaikan administrasi/pembayaran atau melakukan konfirmasi ulang agar kamar dapat kami siapkan.\n\nTerima kasih,\nResepsionis ${hotelName}`;
            } else if (status === 'Selesai') {
                pesan = `Halo Kak *${nama}*,\n\nTerima kasih telah menginap di *${hotelName}*.\n\nKami harap Kakak menikmati waktu istirahat dan liburannya. Jangan lupa tinggalkan ulasan positif untuk kami ya!\n\nSampai jumpa di liburan selanjutnya! ✨`;
            } else if (status === 'Batal') {
                pesan = `Halo Kak *${nama}*,\n\nMohon maaf, pesanan Anda untuk kamar *${kamar}* pada tanggal ${checkin} terpaksa kami *BATALKAN* ❌.\n\nSilakan hubungi kami jika ini adalah sebuah kesalahan atau jika Kakak ingin melakukan penjadwalan ulang.\n\nTerima kasih,\nResepsionis ${hotelName}`;
            } else {
                pesan = `Halo Kak *${nama}*,\n\nIni adalah pesan dari *${hotelName}* terkait pesanan Anda untuk kamar ${kamar}.`;
            }

            const encodedMessage = encodeURIComponent(pesan);
            window.open(`https://wa.me/${phone}?text=${encodedMessage}`, '_blank');
        }
    </script>
</body>
</html>