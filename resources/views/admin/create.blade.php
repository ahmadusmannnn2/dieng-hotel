<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kamar Baru - Dieng Hotel</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; color: #1d1d1f; overflow-x: hidden; }
        
        /* Animasi Latar Belakang */
        .bg-mesh { position: fixed; inset: 0; z-index: -1; background-color: #f5f5f7; }
        .orb-1 { position: absolute; top: -10%; left: -10%; width: 50vw; height: 50vw; background: rgba(59, 130, 246, 0.4); border-radius: 50%; filter: blur(100px); animation: float 10s ease-in-out infinite alternate; }
        .orb-2 { position: absolute; bottom: -10%; right: -10%; width: 40vw; height: 40vw; background: rgba(168, 85, 247, 0.3); border-radius: 50%; filter: blur(120px); animation: float 12s ease-in-out infinite alternate-reverse; }
        @keyframes float { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(30px, 50px) scale(1.1); } }

        /* Panel Kaca */
        .glass-panel { background: rgba(255, 255, 255, 0.45); backdrop-filter: blur(40px); -webkit-backdrop-filter: blur(40px); border: 1px solid rgba(255, 255, 255, 0.8); box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.15), inset 0 0 0 1px rgba(255, 255, 255, 0.5); }
        .input-apple { background-color: rgba(255,255,255,0.5); border: 1px solid rgba(255,255,255,0.8); backdrop-filter: blur(10px); transition: all 0.3s ease; }
        .input-apple:focus { background-color: rgba(255,255,255,0.9); border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15); outline: none; }
        
        .fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="antialiased p-4 md:p-10 flex items-center justify-center min-h-screen">

    <div class="bg-mesh"><div class="orb-1"></div><div class="orb-2"></div></div>

    <div class="w-full max-w-3xl glass-panel rounded-[3rem] p-10 md:p-16 relative fade-in-up">
        
        <div class="flex items-center justify-between mb-10">
            <h1 class="text-3xl font-extrabold tracking-tight drop-shadow-sm">Kamar Baru</h1>
            <a href="/admin" class="text-sm font-bold text-gray-700 hover:text-black bg-white/60 border border-white hover:bg-white px-5 py-2.5 rounded-full shadow-sm transition">Batal</a>
        </div>

        <form action="/admin/tambah-kamar" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-widest mb-3">Nama Kamar</label>
                    <input type="text" name="name" required placeholder="Contoh: Kamar Melati" class="input-apple w-full rounded-[1.5rem] p-4 text-gray-900 font-bold shadow-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-widest mb-3">Kategori</label>
                    <select name="category_id" required class="input-apple w-full rounded-[1.5rem] p-4 text-gray-900 font-bold appearance-none shadow-sm cursor-pointer">
                        <option disabled selected>Pilih Kategori...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-widest mb-3">Harga (Rp)</label>
                    <input type="number" name="price" required placeholder="150000" class="input-apple w-full rounded-[1.5rem] p-4 text-gray-900 font-bold shadow-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-widest mb-3">Kapasitas (Orang)</label>
                    <input type="number" name="capacity" required placeholder="2" class="input-apple w-full rounded-[1.5rem] p-4 text-gray-900 font-bold shadow-sm">
                </div>
            </div>

            <div class="mb-4">
    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Status Ketersediaan Kamar</label>
    <select name="status" required class="w-full rounded-xl p-3 font-semibold text-sm border border-gray-300 outline-none bg-white focus:ring-2 focus:ring-blue-400">
        <option value="Tersedia" {{ (isset($room) && $room->status == 'Tersedia') ? 'selected' : '' }}>Tersedia (Bisa Dipesan)</option>
        <option value="Penuh" {{ (isset($room) && $room->status == 'Penuh') ? 'selected' : '' }}>Penuh (Sold Out)</option>
    </select>
</div>

            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-widest mb-3">Fasilitas Lengkap</label>
                <textarea name="facilities" required rows="3" placeholder="Kasur King Size, Smart TV, Wi-Fi..." class="input-apple w-full rounded-[1.5rem] p-4 text-gray-900 font-bold shadow-sm"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-widest mb-3">Unggah Visual (Opsional)</label>
                <div class="input-apple rounded-[1.5rem] p-2 flex items-center shadow-sm">
                    <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-600 file:mr-4 file:py-3 file:px-6 file:rounded-full file:border-0 file:text-sm file:font-extrabold file:bg-white/80 file:text-black hover:file:bg-white cursor-pointer transition">
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full bg-black/90 backdrop-blur-md hover:bg-black text-white font-extrabold text-lg py-4 px-8 rounded-full shadow-xl transition-transform transform hover:scale-[1.02] active:scale-95">
                    Simpan Kamar
                </button>
            </div>
        </form>
    </div>

</body>
</html>