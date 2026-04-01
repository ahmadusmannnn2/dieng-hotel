<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - {{ $global_setting->hotel_name ?? 'Dieng Hotel' }}</title>
    @if(!empty($global_setting->logo)) <link rel="icon" type="image/png" href="{{ asset('storage/' . $global_setting->logo) }}"> @else <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}"> @endif
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; color: #1d1d1f; overflow: hidden; }
        .bg-mesh { position: fixed; inset: 0; z-index: -1; background-color: #f5f5f7; }
        .orb-1 { position: absolute; top: -10%; left: -10%; width: 50vw; height: 50vw; background: rgba(59, 130, 246, 0.4); border-radius: 50%; filter: blur(100px); animation: float 10s ease-in-out infinite alternate; }
        .orb-2 { position: absolute; bottom: -10%; right: -10%; width: 40vw; height: 40vw; background: rgba(168, 85, 247, 0.3); border-radius: 50%; filter: blur(120px); animation: float 12s ease-in-out infinite alternate-reverse; }
        @keyframes float { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(30px, 50px) scale(1.1); } }
        .glass-panel { background: rgba(255, 255, 255, 0.45); backdrop-filter: blur(40px); border: 1px solid rgba(255, 255, 255, 0.8); box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.15), inset 0 0 0 1px rgba(255, 255, 255, 0.5); }
        .glass-card { background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.9); }
        .fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .sidebar-transition { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        /* CSS KHUSUS SCROLLBAR HALUS */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.1); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(0,0,0,0.2); }
    </style>
</head>
<body class="h-screen flex antialiased p-3 md:p-4 gap-4">

    <div class="bg-mesh"><div class="orb-1"></div><div class="orb-2"></div></div>

    <aside id="sidebar" class="w-64 glass-panel rounded-[2rem] flex flex-col h-full z-20 relative sidebar-transition shrink-0 overflow-x-hidden">
        <div class="p-6 flex items-center overflow-hidden">
            @if(!empty($global_setting->logo)) <img src="{{ asset('storage/' . $global_setting->logo) }}" alt="Logo" class="w-8 h-8 min-w-[32px] min-h-[32px] object-contain bg-white rounded-full p-0.5 shadow-lg shrink-0"> @else <div class="w-8 h-8 min-w-[32px] min-h-[32px] bg-black rounded-full flex items-center justify-center shrink-0 shadow-lg"><span class="text-white font-bold text-sm">{{ substr($global_setting->hotel_name ?? 'D', 0, 1) }}</span></div> @endif
            <h2 id="sidebar-brand" class="text-xl font-extrabold tracking-tight text-black whitespace-nowrap ml-3">{{ $global_setting->hotel_name ?? 'Hotel' }}</h2>
        </div>

        <nav class="flex-1 px-4 space-y-2 mt-2 overflow-y-auto custom-scrollbar overflow-x-hidden">
            <a href="/admin" class="flex items-center px-4 py-3.5 bg-white/60 text-black rounded-2xl transition-transform transform hover:scale-[1.02] shadow-sm border border-white group">
                <svg class="w-5 h-5 shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span class="font-bold text-sm ml-3 whitespace-nowrap sidebar-text sidebar-transition">Dashboard</span>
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
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-gray-900 drop-shadow-sm">Laporan Dashboard</h1>
                    <p class="text-xs md:text-sm text-gray-600 mt-1 font-medium">Statistik & Kinerja {{ $global_setting->hotel_name ?? 'Dieng Hotel' }}</p>
                </div>
            </div>
            
            <div class="flex items-center gap-3">
                <a href="/admin/pesanan" class="relative p-2.5 bg-white/60 border border-white rounded-full text-gray-600 hover:text-blue-600 hover:bg-white transition shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    <span class="absolute top-2 right-2 flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500 shadow-sm border border-white"></span>
                    </span>
                </a>

                <a href="/admin/cetak-laporan" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-full shadow-lg transition-transform transform hover:scale-105 active:scale-95 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    <span class="hidden md:inline">Cetak Laporan</span>
                </a>
            </div>
        </header>

        <div class="p-6 md:p-10 flex-1">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 fade-in-up delay-100">
                <div class="glass-card p-6 rounded-[2rem] shadow-sm flex items-center justify-between transition border-l-4 border-l-blue-500 hover:shadow-md">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Total Kamar</p>
                        <p class="text-3xl font-extrabold text-black drop-shadow-sm">{{ $totalRooms }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center border border-blue-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m3-4h1m-1 4h1m-5 8h5"></path></svg>
                    </div>
                </div>

                <div class="glass-card p-6 rounded-[2rem] shadow-sm flex items-center justify-between transition border-l-4 border-l-orange-500 hover:shadow-md">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Daya Tampung</p>
                        <p class="text-3xl font-extrabold text-black drop-shadow-sm">{{ $totalCapacity }} <span class="text-sm text-gray-500 font-medium tracking-normal">Tamu</span></p>
                    </div>
                    <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center border border-orange-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </div>

                <div class="glass-card p-6 rounded-[2rem] shadow-sm flex items-center justify-between transition border-l-4 border-l-purple-500 hover:shadow-md">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Tipe Kategori</p>
                        <p class="text-3xl font-extrabold text-black drop-shadow-sm">{{ $totalCategories }}</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-full flex items-center justify-center border border-purple-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="glass-card p-6 rounded-[2rem] shadow-sm mb-8 fade-in-up delay-100">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                    <div>
                        <h2 class="text-xl font-extrabold text-gray-900 drop-shadow-sm">Grafik Tren Pemesanan</h2>
                        <p class="text-xs text-gray-500 font-medium mt-1">Akumulasi pesanan kamar yang masuk ke dalam sistem.</p>
                    </div>
                    <select id="chartFilter" onchange="updateChartData()" class="bg-white/60 backdrop-blur-md border border-gray-200 text-gray-700 text-sm font-bold py-2.5 px-4 rounded-xl shadow-sm focus:outline-none cursor-pointer focus:ring-2 focus:ring-blue-400">
                        <option value="6bulan">6 Bulan Terakhir</option>
                        <option value="1tahun">1 Tahun Terakhir</option>
                    </select>
                </div>
                <div class="chart-container relative w-full h-[300px]">
                    <canvas id="bookingChart"></canvas>
                </div>
            </div>

            <div class="glass-card p-6 rounded-[2rem] shadow-sm mb-8 fade-in-up delay-200">
                <h2 class="text-xl font-extrabold text-gray-900 drop-shadow-sm mb-4">10 Pesanan Terbaru</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-gray-50/50 border-b border-gray-200/50">
                            <tr>
                                <th class="px-6 py-4 font-bold text-xs text-gray-500 uppercase tracking-widest">Tamu</th>
                                <th class="px-6 py-4 font-bold text-xs text-gray-500 uppercase tracking-widest">Check-in</th>
                                <th class="px-6 py-4 font-bold text-xs text-gray-500 uppercase tracking-widest">Check-out</th>
                                <th class="px-6 py-4 font-bold text-xs text-gray-500 uppercase tracking-widest">Tanggal Order</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200/30">
                            @if(isset($recentBookings) && count($recentBookings) > 0)
                                @foreach($recentBookings as $booking)
                                <tr>
                                    <td class="px-6 py-4 font-bold text-gray-900">{{ $booking->nama ?? 'Tamu' }}</td>
                                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($booking->checkin)->format('d M Y') }}</td>
                                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($booking->checkout)->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-gray-500">{{ $booking->created_at->format('d M Y H:i') }}</td>
                                </tr>
                                @endforeach
                            @else
                                <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500 font-bold">Belum ada pesanan terbaru.</td></tr>
                            @endif
                        </tbody>
                    </table>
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

        const ctx = document.getElementById('bookingChart').getContext('2d');
        const labels6 = {!! json_encode($labels6) !!};
        const data6 = {!! json_encode($data6) !!};
        const labels12 = {!! json_encode($labels12) !!};
        const data12 = {!! json_encode($data12) !!};

        let bookingChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels6,
                datasets: [{
                    label: 'Pesanan Masuk',
                    data: data6,
                    backgroundColor: 'rgba(37, 99, 235, 0.8)',
                    borderColor: 'rgba(37, 99, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 8,
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { 
                    y: { beginAtZero: true, grid: { color: 'rgba(0, 0, 0, 0.05)' }, ticks: { stepSize: 1, font: {family: 'Inter', weight: 'bold'} } }, 
                    x: { grid: { display: false }, ticks: { font: {family: 'Inter', weight: 'bold'} } } 
                },
                plugins: { legend: { display: false }, tooltip: { titleFont: {family: 'Inter'}, bodyFont: {family: 'Inter'} } }
            }
        });

        function updateChartData() {
            const filter = document.getElementById('chartFilter').value;
            if (filter === '6bulan') { bookingChart.data.labels = labels6; bookingChart.data.datasets[0].data = data6; } 
            else { bookingChart.data.labels = labels12; bookingChart.data.datasets[0].data = data12; }
            bookingChart.update();
        }
    </script>
</body>
</html>