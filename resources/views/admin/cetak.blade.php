<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - Dieng Hotel</title>
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: white; color: black; font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #cbd5e1; padding: 12px; text-align: left; }
        th { background-color: #f1f5f9; font-weight: bold; text-transform: uppercase; font-size: 12px; }
        @media print {
            @page { size: A4; margin: 15mm; }
            button { display: none !important; }
        }
    </style>
</head>
<body class="p-8 max-w-5xl mx-auto" onload="setTimeout(() => window.print(), 1000)">

    <div class="flex justify-between items-end border-b-2 border-black pb-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold uppercase">Laporan Kinerja & Pemesanan</h1>
            <p class="text-gray-600 mt-1 font-medium">{{ \App\Models\Setting::first()->hotel_name ?? 'Dieng Hotel' }}</p>
        </div>
        <div class="text-right">
            <p class="text-sm font-bold">Tanggal Cetak:</p>
            <p class="text-sm text-gray-600">{{ \Carbon\Carbon::now()->format('d M Y - H:i') }}</p>
        </div>
    </div>

    <div class="flex gap-8 mb-8 bg-gray-50 p-6 rounded-xl border border-gray-200">
        <div>
            <p class="text-xs font-bold text-gray-500 uppercase">Total Kamar Terdaftar</p>
            <p class="text-2xl font-extrabold">{{ $totalRooms }} Kamar</p>
        </div>
        <div>
            <p class="text-xs font-bold text-gray-500 uppercase">Maksimal Daya Tampung</p>
            <p class="text-2xl font-extrabold">{{ $totalCapacity }} Orang</p>
        </div>
        <div>
            <p class="text-xs font-bold text-gray-500 uppercase">Total Transaksi</p>
            <p class="text-2xl font-extrabold">{{ $bookings->count() }} Pesanan</p>
        </div>
    </div>

    <div class="mb-10">
        <h2 class="text-lg font-bold mb-4">Grafik Pemesanan (6 Bulan Terakhir)</h2>
        <div class="w-full h-64 border border-gray-200 p-4 rounded-xl">
            <canvas id="printChart"></canvas>
        </div>
    </div>

    <div>
        <h2 class="text-lg font-bold mb-2">Rincian Data Pesanan Masuk</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Tamu</th>
                    <th>No. Telepon</th>
                    <th>Tgl Check-in</th>
                    <th>Tgl Check-out</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $index => $booking)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="font-bold">{{ $booking->nama ?? 'Tamu' }}</td>
                    <td>{{ $booking->telepon ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($booking->checkin)->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($booking->checkout)->format('d M Y') }}</td>
                    <td class="font-bold {{ $booking->status == 'Selesai' ? 'text-green-600' : 'text-blue-600' }}">{{ $booking->status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-10 text-center">
        <button onclick="window.close()" class="bg-gray-800 text-white px-6 py-2 rounded-lg font-bold shadow hover:bg-black transition">Tutup Halaman Ini</button>
    </div>

    <script>
        const ctx = document.getElementById('printChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($labels6) !!},
                datasets: [{
                    label: 'Pesanan',
                    data: {!! json_encode($data6) !!},
                    backgroundColor: '#3b82f6',
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
                plugins: { legend: { display: false } }
            }
        });
    </script>
</body>
</html>