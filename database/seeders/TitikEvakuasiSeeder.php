<?php

namespace Database\Seeders;

use App\Models\TitikEvakuasi;
use Illuminate\Database\Seeder;

class TitikEvakuasiSeeder extends Seeder
{
    /** DATA CONTOH (dummy). Ganti dengan data resmi BMKG/BPBD sebelum dipakai nyata. */
    public function run(): void
    {
        $rows = [
            ['nama_lokasi' => 'TES Lapangan Terbuka Padang Serai', 'kategori' => 'TES', 'kapasitas' => 1500, 'latitude' => -3.7850, 'longitude' => 102.2700],
            ['nama_lokasi' => 'TES Gedung Balai Kota Bengkulu', 'kategori' => 'TES', 'kapasitas' => 3000, 'latitude' => -3.7750, 'longitude' => 102.2800],
            ['nama_lokasi' => 'TEA Bukit Barisan (Kawasan Tinggi)', 'kategori' => 'TEA', 'kapasitas' => 10000, 'latitude' => -3.7950, 'longitude' => 102.2500],
        ];

        foreach ($rows as $r) {
            TitikEvakuasi::firstOrCreate(['nama_lokasi' => $r['nama_lokasi']], $r + ['status' => 'Siap Digunakan']);
        }
    }
}