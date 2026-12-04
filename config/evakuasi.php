<?php

return [
    // Sumber data jalan (GeoJSON OSM) dan hasil graf biner untuk routing.
    'geojson_jalan' => public_path('data/ruas_jalan.geojson'),
    'graf_jalan' => storage_path('app/graf_jalan.bin'),

    // Cakupan graf default: Kota Bengkulu dan sekitarnya (min_lng,min_lat,max_lng,max_lat).
    // Perluas lewat: php artisan jalan:bangun-graf --bbox=...
    'bbox_graf' => '102.10,-4.10,102.50,-3.60',

    // Kecepatan rata-rata saat evakuasi (km/jam).
    'kecepatan_kmh' => [
        'jalan_kaki' => 4.0,
        'kendaraan' => 25.0,
    ],

    // Jarak maksimum (meter) titik pengguna/tujuan ke jaringan jalan terdekat.
    'maks_jarak_ke_jalan_m' => 1500,

    // Jumlah kandidat evakuasi terdekat yang dikembalikan.
    'jumlah_hasil' => 3,

    // Chatbot Ollama (lokal).
    'ollama' => [
        'url' => env('OLLAMA_URL', 'http://127.0.0.1:11434'),
        'model' => env('OLLAMA_MODEL', 'qwen2.5:1.5b'),
        'timeout' => (int) env('OLLAMA_TIMEOUT', 60),
    ],
];
