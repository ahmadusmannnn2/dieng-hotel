<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail - {{ $room->name }}</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; color: #1d1d1f; overflow-x: hidden; }
        
        .bg-mesh { position: fixed; inset: 0; z-index: -1; background-color: #f5f5f7; }
        .orb-1 { position: absolute; top: -10%; left: -10%; width: 50vw; height: 50vw; background: rgba(59, 130, 246, 0.4); border-radius: 50%; filter: blur(100px); animation: float 10s ease-in-out infinite alternate; }
        .orb-2 { position: absolute; bottom: -10%; right: -10%; width: 40vw; height: 40vw; background: rgba(168, 85, 247, 0.3); border-radius: 50%; filter: blur(120px); animation: float 12s ease-in-out infinite alternate-reverse; }
        .orb-3 { position: absolute; top: 30%; left: 40%; width: 30vw; height: 30vw; background: rgba(249, 115, 22, 0.25); border-radius: 50%; filter: blur(90px); animation: float 14s ease-in-out infinite alternate; }
        @keyframes float { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(30px, 50px) scale(1.1); } }

        .glass-panel { 
            background: rgba(255, 255, 255, 0.45); 
            backdrop-filter: blur(40px); -webkit-backdrop-filter: blur(40px); 
            border: 1px solid rgba(255, 255, 255, 0.8); 
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.2), inset 0 0 0 1px rgba(255, 255, 255, 0.5);
        }
        .fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="antialiased p-4 md:p-10 flex flex-col items-center min-h-screen relative">

    <div class="bg-mesh"><div class="orb-1"></div><div class="orb-2"></div><div class="orb-3"></div></div>

    <div class="w-full max-w-5xl mb-6 relative">
        <a href="javascript:history.back()" class="inline-flex bg-white/60 backdrop-blur-md text-black px-6 py-3 rounded-full text-sm font-bold shadow-sm hover:bg-white transition items-center gap-2 border border-white/50 relative z-10">
            &larr; Kembali
        </a>
        
        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/30 text-green-700 px-6 py-4 rounded-2xl mt-4 font-bold text-sm flex items-center shadow-sm">
                ✅ {{ session('success') }}
            </div>
        @endif
    </div>

    <div class="w-full max-w-5xl glass-panel rounded-[3rem] overflow-hidden flex flex-col md:flex-row fade-in-up mb-10">
        <div class="md:w-1/2 p-4">
            <div class="h-full w-full rounded-[2.5rem] overflow-hidden shadow-inner bg-white/30 relative">
                
                @if(isset($room->status) && $room->status == 'Penuh')
                    <div class="absolute inset-0 bg-black/40 backdrop-blur-[2px] z-20 flex items-center justify-center">
                        <span class="bg-red-600 text-white font-black px-6 py-2 rounded-full text-2xl tracking-widest shadow-2xl border-2 border-white/50 transform -rotate-12">SOLD OUT</span>
                    </div>
                @endif

                @if($room->image)
                    <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->name }}" class="w-full h-full object-cover min-h-[400px]">
                @else
                    <div class="flex items-center justify-center h-full min-h-[400px] text-gray-500 font-medium">Visual Utama Belum Tersedia</div>
                @endif
            </div>
        </div>

        <div class="md:w-1/2 p-10 md:p-14 flex flex-col justify-center bg-transparent">
            <div class="mb-4">
                <span class="bg-blue-500/10 text-blue-700 px-4 py-1.5 rounded-full text-xs font-extrabold tracking-widest uppercase border border-blue-500/20 backdrop-blur-sm">
                    {{ $room->category->name }}
                </span>
            </div>

            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-gray-900 mb-6 drop-shadow-sm">
                {{ $room->name }}
            </h1>

            <div class="mb-8">
                <p class="text-sm text-gray-500 font-semibold uppercase tracking-widest mb-1">Mulai dari</p>
                <p class="text-4xl font-extrabold tracking-tighter text-black">Rp {{ number_format($room->price, 0, ',', '.') }}<span class="text-lg text-gray-500 font-medium tracking-normal">/malam</span></p>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-8 border-t border-gray-300/30 pt-8">
                <div class="bg-white/40 backdrop-blur-md p-5 rounded-[1.5rem] border border-white/60 shadow-sm">
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-widest mb-1">Kapasitas</p>
                    <p class="text-lg font-bold text-gray-900">{{ $room->capacity }} Orang</p>
                </div>
                <div class="bg-white/40 backdrop-blur-md p-5 rounded-[1.5rem] border border-white/60 shadow-sm">
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-widest mb-1">Status</p>
                    @if(isset($room->status) && $room->status == 'Penuh')
                        <p class="text-lg font-bold text-red-600">Penuh</p>
                    @else
                        <p class="text-lg font-bold text-green-600">Tersedia</p>
                    @endif
                </div>
            </div>

            <div class="mb-10">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-widest mb-3">Fasilitas Ruangan</p>
                <p class="text-gray-700 leading-relaxed text-base bg-white/40 backdrop-blur-md p-6 rounded-[1.5rem] border border-white/60 shadow-sm">
                    {{ $room->facilities }}
                </p>
            </div>

            <div class="mt-auto pt-2">
                <a href="/admin/edit-kamar/{{ $room->id }}" class="block w-full text-center bg-black/90 backdrop-blur-md hover:bg-black text-white font-bold py-4 px-8 rounded-full shadow-xl transition-transform transform hover:scale-[1.02] active:scale-95 text-lg">
                    Edit Pengaturan Kamar
                </a>
            </div>
        </div>
    </div>

    <div class="w-full max-w-5xl glass-panel p-8 rounded-[3rem] fade-in-up" style="animation-delay: 0.2s;">
        <h3 class="font-extrabold text-2xl text-gray-900 border-b border-white/50 pb-4 mb-6">Kelola Galeri Foto Tambahan</h3>
        
        <form action="/admin/kamar/{{ $room->id }}/upload-foto" method="POST" enctype="multipart/form-data" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end; background-color: rgba(255,255,255,0.4); padding: 20px; border-radius: 1.5rem; border: 1px solid rgba(255,255,255,0.8); margin-bottom: 30px;">
            @csrf
            <div style="flex: 1 1 300px;">
                <label style="display: block; font-size: 11px; font-weight: bold; color: #6b7280; text-transform: uppercase; margin-bottom: 8px;">Pilih Foto Tambahan (Bisa Banyak Sekaligus)</label>
                <input type="file" name="images[]" multiple required accept="image/*" style="width: 100%; height: 46px; box-sizing: border-box; padding: 10px 15px; border-radius: 10px; border: 1px solid #d1d5db; font-size: 13px; background: white; color: #4b5563; cursor: pointer;">
            </div>
            <div style="flex: 0 1 180px;">
                <button type="submit" style="width: 100%; height: 46px; box-sizing: border-box; background-color: #2563eb; color: white; font-weight: bold; border-radius: 10px; border: none; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);">+ Upload Foto Kamar</button>
            </div>
        </form>

        @if($room->images && $room->images->count() > 0)
            <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                @foreach($room->images as $img)
                    <div style="width: 150px; border-radius: 1rem; overflow: hidden; border: 1px solid rgba(255,255,255,0.8); background: white; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                        <img src="{{ asset('storage/' . $img->image_path) }}" style="width: 100%; height: 150px; object-fit: cover;">
                        <form action="/admin/kamar/foto/{{ $img->id }}" method="POST" style="margin: 0;" onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" style="width: 100%; padding: 10px; background: #fee2e2; color: #dc2626; font-size: 12px; font-weight: bold; border: none; cursor: pointer; text-align: center; transition: all 0.3s;" onmouseover="this.style.background='#f87171'; this.style.color='white';" onmouseout="this.style.background='#fee2e2'; this.style.color='#dc2626';">Hapus Foto</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-10 bg-white/40 rounded-2xl border border-white/50">
                <p class="text-gray-500 text-sm font-semibold">Belum ada foto galeri tambahan untuk kamar ini.</p>
            </div>
        @endif
    </div>

</body>
</html>