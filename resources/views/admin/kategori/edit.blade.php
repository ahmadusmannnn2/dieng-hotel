<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Dieng Hotel</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; color: #1d1d1f; overflow-x: hidden; }
        .bg-mesh { position: fixed; inset: 0; z-index: -1; background-color: #f5f5f7; }
        .orb-1 { position: absolute; top: -10%; left: -10%; width: 50vw; height: 50vw; background: rgba(59, 130, 246, 0.4); border-radius: 50%; filter: blur(100px); animation: float 10s ease-in-out infinite alternate; }
        .orb-2 { position: absolute; bottom: -10%; right: -10%; width: 40vw; height: 40vw; background: rgba(168, 85, 247, 0.3); border-radius: 50%; filter: blur(120px); animation: float 12s ease-in-out infinite alternate-reverse; }
        @keyframes float { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(30px, 50px) scale(1.1); } }
        .glass-panel { background: rgba(255, 255, 255, 0.45); backdrop-filter: blur(40px); border: 1px solid rgba(255, 255, 255, 0.8); box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.15), inset 0 0 0 1px rgba(255, 255, 255, 0.5); }
        .input-apple { background-color: rgba(255,255,255,0.5); border: 1px solid rgba(255,255,255,0.8); backdrop-filter: blur(10px); transition: all 0.3s ease; }
        .input-apple:focus { background-color: rgba(255,255,255,0.9); border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15); outline: none; }
        .fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="antialiased p-4 md:p-10 flex items-center justify-center min-h-screen">
    <div class="bg-mesh"><div class="orb-1"></div><div class="orb-2"></div></div>

    <div class="w-full max-w-2xl glass-panel rounded-[3rem] p-10 md:p-16 relative fade-in-up">
        
        <div class="flex items-center justify-between mb-10">
            <h1 class="text-3xl font-extrabold tracking-tight drop-shadow-sm">Edit Kategori</h1>
            <a href="/admin/kategori" class="text-sm font-bold text-gray-700 hover:text-black bg-white/60 border border-white hover:bg-white px-5 py-2.5 rounded-full shadow-sm transition">Batal</a>
        </div>

        <form action="/admin/edit-kategori/{{ $category->id }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-widest mb-3">Nama Kategori</label>
                <input type="text" name="name" value="{{ $category->name }}" required class="input-apple w-full rounded-[1.5rem] p-4 text-gray-900 font-bold shadow-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-widest mb-3">Deskripsi Singkat</label>
                <textarea name="description" rows="3" class="input-apple w-full rounded-[1.5rem] p-4 text-gray-900 font-bold shadow-sm">{{ $category->description }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-4">
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-widest mb-3">Banner Saat Ini</label>
                    <div class="w-full h-24 bg-gray-200 rounded-[1.5rem] overflow-hidden border border-white/50 shadow-inner">
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-xs text-gray-400 font-bold">Kosong</div>
                        @endif
                    </div>
                </div>
                <div class="md:col-span-8">
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-widest mb-3">Ganti Foto Banner (Opsional)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer bg-white/50 border border-white/80 backdrop-blur-md rounded-full shadow-sm">
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full bg-black/90 backdrop-blur-md hover:bg-black text-white font-extrabold text-lg py-4 px-8 rounded-full shadow-xl transition-transform transform hover:scale-[1.02] active:scale-95">
                    Perbarui Kategori
                </button>
            </div>
        </form>
    </div>
</body>
</html>