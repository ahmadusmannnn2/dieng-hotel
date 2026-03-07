<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi - {{ $room->name }}</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f8fb; color: #1d1d1f; overflow-x: hidden; }
        .bg-mesh { position: fixed; inset: 0; z-index: -1; }
        .orb-1 { position: absolute; top: -10%; left: -10%; width: 50vw; height: 50vw; background: rgba(59, 130, 246, 0.3); border-radius: 50%; filter: blur(120px); animation: float 15s ease-in-out infinite alternate; }
        .glass-panel { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(40px); border: 1px solid rgba(255, 255, 255, 0.9); box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.08); }
        .input-form { background-color: rgba(255,255,255,0.8); border: 1px solid #e5e7eb; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.02); backdrop-filter: blur(10px); }
        .input-form:focus { background-color: #ffffff; border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15); outline: none; }
        
        /* CSS Khusus Kalender (Date Picker) biar Estetik */
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer; opacity: 0.6; transition: 0.3s;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='black'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'%3E%3C/path%3E%3C/svg%3E");
            background-size: contain; width: 20px; height: 20px;
        }
        input[type="date"]::-webkit-calendar-picker-indicator:hover { opacity: 1; transform: scale(1.1); }
        
        .fade-in-up { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="antialiased p-4 md:p-8 flex items-center justify-center min-h-screen">

    <div class="bg-mesh"><div class="orb-1"></div></div>

    <div class="w-full max-w-3xl glass-panel rounded-[3rem] p-8 md:p-14 relative fade-in-up">
        
        <div class="mb-8 text-center border-b border-gray-200 pb-6">
            <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 mb-2">Formulir Reservasi</h1>
            <p class="text-gray-500 font-medium">Anda memesan <span class="text-blue-600 font-bold">{{ $room->name }}</span> (Rp {{ number_format($room->price, 0, ',', '.') }}/malam)</p>
        </div>

        <form action="/pesan" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="room_id" value="{{ $room->id }}">
            
            <div class="bg-white/60 backdrop-blur-md p-6 md:p-8 rounded-[2.5rem] border border-white shadow-sm space-y-5">
                <h3 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs">1</span> Data Pemesan
                </h3>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Nama Lengkap</label>
                    <input type="text" name="nama" required placeholder="Sesuai KTP..." class="input-form w-full rounded-2xl p-4 text-gray-900 font-semibold text-base">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Email</label>
                        <input type="email" name="email" required placeholder="email@contoh.com" class="input-form w-full rounded-2xl p-4 text-gray-900 font-semibold text-base">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">No. WhatsApp</label>
                        <input type="tel" name="telepon" required placeholder="08..." class="input-form w-full rounded-2xl p-4 text-gray-900 font-semibold text-base">
                    </div>
                </div>
            </div>

            <div class="bg-white/60 backdrop-blur-md p-6 md:p-8 rounded-[2.5rem] border border-white shadow-sm space-y-5">
                <h3 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs">2</span> Rincian Menginap
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Check-in</label>
                        <input type="date" name="checkin" required class="input-form w-full rounded-2xl p-4 text-gray-900 font-semibold text-base cursor-pointer">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Check-out</label>
                        <input type="date" name="checkout" required class="input-form w-full rounded-2xl p-4 text-gray-900 font-semibold text-base cursor-pointer">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Jumlah Tamu</label>
                        <select name="tamu" required class="input-form w-full rounded-2xl p-4 text-gray-900 font-semibold text-base cursor-pointer appearance-none bg-[url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23000000%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E')] bg-[length:0.7rem_auto] bg-[right_1.5rem_center] bg-no-repeat">
                            <option value="" disabled selected>Pilih jumlah tamu...</option>
                            @for($i = 1; $i <= $room->capacity; $i++)
                                <option value="{{ $i }}">{{ $i }} Orang</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Catatan (Opsional)</label>
                        <input type="text" name="catatan" placeholder="Contoh: Extra bed..." class="input-form w-full rounded-2xl p-4 text-gray-900 font-semibold text-base">
                    </div>
                </div>
            </div>

            <div class="pt-4 flex gap-4">
                <a href="/kamar/{{ $room->id }}" class="flex-1 text-center bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold py-4 rounded-full transition-transform transform hover:scale-[1.02] shadow-sm">Kembali</a>
                <button type="submit" class="flex-[2] bg-blue-600 hover:bg-blue-700 text-white font-extrabold py-4 rounded-full shadow-lg shadow-blue-500/30 transition-transform transform hover:scale-[1.02] active:scale-95">
                    Selesaikan Pesanan
                </button>
            </div>
        </form>
    </div>

</body>
</html>