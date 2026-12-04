<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebGIS Evakuasi Tsunami Pesisir Bengkulu</title>
    
    <!-- Tailwind CSS (Framework UI) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Leaflet CSS & JS (Library Peta) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <!-- FontAwesome (Ikon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <style>
        #map { height: calc(100vh - 64px); }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 font-sans antialiased overflow-hidden">

    <!-- 1. HEADER / NAVBAR UTAMA -->
    <header class="h-16 bg-slate-950 border-b border-slate-800 px-4 flex items-center justify-between z-10 relative">
        <div class="flex items-center space-x-3">
            <div class="bg-red-600 text-white p-2 rounded-lg shadow-lg shadow-red-600/30">
                <i class="fa-solid fa-triangle-exclamation text-xl"></i>
            </div>
            <div>
                <h1 class="font-bold text-base md:text-lg leading-tight text-white">SIG Evakuasi Tsunami</h1>
                <p class="text-xs text-slate-400">Pesisir Provinsi Bengkulu</p>
            </div>
        </div>

        <!-- Search Bar, GPS Status & TOMBOL ADMIN DI SISI KANAN -->
        <div class="flex items-center space-x-3">
            <div class="hidden md:flex items-center bg-slate-900 border border-slate-700 rounded-lg px-3 py-1.5 w-64 text-sm">
                <i class="fa-solid fa-magnifying-glass text-slate-400 mr-2"></i>
                <input type="text" placeholder="Cari desa/kelurahan..." class="bg-transparent border-none focus:outline-none text-white w-full placeholder-slate-500">
            </div>
            <button class="bg-emerald-600 hover:bg-emerald-500 text-white px-3 py-1.5 rounded-lg text-xs md:text-sm font-medium flex items-center transition shadow-lg shadow-emerald-600/20">
                <i class="fa-solid fa-location-crosshairs mr-2"></i> Lokasi Saya
            </button>

            {{-- TOMBOL LOGIN: hanya dirender pada rute admin (/admin). Beranda publik (/) tidak memuatnya sama sekali. --}}
            @if (!empty($adminMode))
                @auth
                    <a href="{{ route('admin.titik.index') }}" class="bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-1.5 rounded-lg font-medium transition flex items-center shadow-md">
                        <i class="fa-solid fa-user-shield mr-1.5"></i> Dashboard Admin
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-xs text-slate-400 hover:text-red-400 transition ml-1" title="Keluar">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('admin.login') }}" class="bg-red-600 hover:bg-red-700 text-white text-xs md:text-sm px-4 py-1.5 rounded-lg font-medium transition flex items-center shadow-md shadow-red-600/20">
                        <i class="fa-solid fa-right-to-bracket mr-1.5"></i> Login
                    </a>
                @endauth
            @endif
        </div>
    </header>

    <!-- CONTAINER UTAMA (SIDEBAR + MAP) -->
    <div class="flex flex-col md:flex-row w-full relative">

        <!-- 2. SIDEBAR KONTROL & INFORMASI -->
        <aside class="w-full md:w-96 bg-slate-900 border-r border-slate-800 p-4 overflow-y-auto z-10 max-h-[45vh] md:max-h-[calc(100vh-64px)] shadow-2xl">
            
            <!-- PANEL STATUS & KONTROL CEPAT -->
            <div class="bg-red-950/60 border border-red-800/80 rounded-xl p-3.5 mb-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold tracking-wider text-red-400 uppercase flex items-center">
                        <span class="w-2 h-2 rounded-full bg-red-500 animate-ping mr-2"></span>
                        Status Zona
                    </span>
                    <span class="text-xs bg-red-900 text-red-200 px-2 py-0.5 rounded font-medium">Bahaya (KRB I)</span>
                </div>
                <p class="text-xs text-slate-300">Posisi Anda berada di kawasan potensi genangan tsunami. Segera lakukan evakuasi!</p>
            </div>

            <!-- FORM HITUNG RUTE EVAKUASI -->
            <div class="bg-slate-950 border border-slate-800 rounded-xl p-4 mb-4">
                <h2 class="text-sm font-bold text-white mb-3 flex items-center">
                    <i class="fa-solid fa-route text-blue-500 mr-2"></i> Navigasi Jalur Evakuasi
                </h2>
                
                <div class="space-y-3 text-xs">
                    <div>
                        <label class="text-slate-400 mb-1 block">Titik Awal (Asal):</label>
                        <div class="bg-slate-900 p-2 rounded border border-slate-700 text-slate-200 flex items-center">
                            <i class="fa-solid fa-circle-dot text-red-500 mr-2"></i>
                            <span class="truncate">Jl. Pariwisata, Teluk Segara (GPS)</span>
                        </div>
                    </div>
                    <div>
                        <label class="text-slate-400 mb-1 block">Titik Tempat Evakuasi (TES):</label>
                        <select class="w-full bg-slate-900 border border-slate-700 rounded p-2 text-slate-200 focus:outline-none focus:border-blue-500">
                            <option>🟢 TES Bukit Besar (Terdekat - 1.2 Km)</option>
                            <option>🟢 TES Gedung Balai Kota (2.1 Km)</option>
                            <option>🟡 TES Lapangan Terbuka (3.0 Km)</option>
                        </select>
                    </div>
                    <button id="btn-route" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-semibold py-2 rounded-lg transition shadow-lg shadow-blue-600/30 flex items-center justify-center">
                        <i class="fa-solid fa-compass mr-2"></i> Hitung Rute Tercepat
                    </button>
                </div>
            </div>

            <!-- HASIL RINGKASAN RUTE -->
            <div class="bg-slate-950 border border-slate-800 rounded-xl p-4 mb-4">
                <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Ringkasan Analisis</h2>
                <div class="grid grid-cols-2 gap-2 text-center">
                    <div class="bg-slate-900 p-2.5 rounded-lg border border-slate-800">
                        <p class="text-[10px] text-slate-400">Jarak Tempuh</p>
                        <p class="text-base font-bold text-blue-400">1.25 Km</p>
                    </div>
                    <div class="bg-slate-900 p-2.5 rounded-lg border border-slate-800">
                        <p class="text-[10px] text-slate-400">Estimasi Waktu</p>
                        <p class="text-base font-bold text-emerald-400">15 Mnt <span class="text-[10px] text-slate-400 font-normal">(Jalan)</span></p>
                    </div>
                    <div class="bg-slate-900 p-2.5 rounded-lg border border-slate-800">
                        <p class="text-[10px] text-slate-400">Elevasi Tujuan</p>
                        <p class="text-base font-bold text-yellow-400">28 mdpl</p>
                    </div>
                    <div class="bg-slate-900 p-2.5 rounded-lg border border-slate-800">
                        <p class="text-[10px] text-slate-400">Kondisi Jalan</p>
                        <p class="text-base font-bold text-slate-200">Baik (Aspal)</p>
                    </div>
                </div>
            </div>

            <!-- LEGENDA PETA -->
            <div class="bg-slate-950 border border-slate-800 rounded-xl p-3 text-xs">
                <h3 class="font-bold text-slate-300 mb-2">Legenda Peta</h3>
                <div class="space-y-1.5 text-slate-400">
                    <div class="flex items-center"><span class="w-3 h-3 bg-red-500/50 border border-red-500 rounded-sm mr-2"></span> Zona Bahaya Tsunami (KRB)</div>
                    <div class="flex items-center"><span class="w-3 h-3 bg-emerald-500 rounded-full mr-2"></span> Tempat Evakuasi (TES/TEA)</div>
                    <div class="flex items-center"><span class="w-4 h-1 bg-blue-500 mr-2"></span> Jalur Evakuasi Rekomendasi</div>
                </div>
            </div>

        </aside>

        <!-- 3. MAP CANVAS (Leaflet.js) -->
        <main class="flex-1 relative">
            <div id="map" class="w-full bg-slate-950"></div>
        </main>

    </div>

    <!-- SCRIPT INFRASTRUKTUR PETA INTERAKTIF -->
    <script>
        const bengkuluLat = -3.7928;
        const bengkuluLng = 102.2607;
        
        const map = L.map('map', { zoomControl: false }).setView([bengkuluLat, bengkuluLng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
         attribution: '&copy; OpenStreetMap contributors',
         maxZoom: 19
        }).addTo(map);
        
        L.control.zoom({ position: 'topright' }).addTo(map);

        // Zona Bahaya Tsunami
        const tsunamiZone = L.polygon([
            [-3.785, 102.250],
            [-3.805, 102.255],
            [-3.815, 102.270],
            [-3.785, 102.262]
        ], {
            color: '#ef4444',
            fillColor: '#ef4444',
            fillOpacity: 0.35,
            weight: 2
        }).addTo(map);
        tsunamiZone.bindPopup("<b>⚠️ Zona Rawan Bencana (KRB) Tsunami</b><br>Tinggi potensi genangan > 3 meter.");

        // Lokasi Pengguna
        const userLocation = L.circleMarker([-3.795, 102.257], {
            radius: 8,
            fillColor: "#ef4444",
            color: "#ffffff",
            weight: 2,
            opacity: 1,
            fillOpacity: 0.9
        }).addTo(map);
        userLocation.bindPopup("<b>📍 Lokasi Anda Saat Ini</b><br>Jl. Pariwisata Pesisir.").openPopup();

        // Tempat Evakuasi Sementara (TES)
        const tesLocation = L.circleMarker([-3.788, 102.268], {
            radius: 10,
            fillColor: "#10b981",
            color: "#ffffff",
            weight: 2,
            opacity: 1,
            fillOpacity: 1
        }).addTo(map);
        tesLocation.bindPopup("<b>🟢 TES Bukit Besar</b><br>Ketinggian: 28 mdpl<br>Kapasitas: 1.500 Orang");

        // Jalur Evakuasi
        const routeLine = L.polyline([
            [-3.795, 102.257],
            [-3.793, 102.261],
            [-3.790, 102.264],
            [-3.788, 102.268]
        ], {
            color: '#3b82f6',
            weight: 5,
            opacity: 0.9,
            dashArray: '10, 10'
        }).addTo(map);
        routeLine.bindPopup("<b>🔵 Jalur Evakuasi Tercepat</b><br>Jarak: 1.25 km via Jl. Pembangunan");
    </script>
    
    @include('partials.chatbot')
</body>
</html>