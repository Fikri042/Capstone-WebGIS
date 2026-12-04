<?php

namespace Database\Seeders;

use App\Models\ZonaBahaya;
use Illuminate\Database\Seeder;

class ZonaBahayaSeeder extends Seeder
{
    /**
     * DATA SIMULASI (bukan peta resmi BPBD/BMKG): sabuk pesisir Kota Bengkulu
     * dibuat dari garis pantai perkiraan + jarak ke arah darat.
     * Ganti/hapus lewat halaman Kelola Zona Bahaya setelah data resmi tersedia.
     */
    public function run(): void
    {
        // Garis pantai perkiraan [lng, lat] dari barat laut ke tenggara.
        $pantai = [
            [102.2340, -3.7155], [102.2474, -3.7308], [102.2578, -3.7503],
            [102.2500, -3.7700], [102.2471, -3.7884], [102.2649, -3.8105],
            [102.2814, -3.8305], [102.2966, -3.8517],
        ];

        foreach ([
            ['Zona Simulasi Pesisir Kota Bengkulu — Tinggi', 'Tinggi', 0.006],
            ['Zona Simulasi Pesisir Kota Bengkulu — Sedang', 'Sedang', 0.014],
        ] as [$nama, $tingkat, $jarak]) {
            // Geser ke arah darat (timur laut) sejauh $jarak derajat.
            $darat = array_map(fn ($p) => [round($p[0] + $jarak * 0.77, 6), round($p[1] + $jarak * 0.64, 6)], array_reverse($pantai));
            $ring = array_merge($pantai, $darat, [$pantai[0]]);

            ZonaBahaya::updateOrCreate(['nama' => $nama], [
                'tingkat' => $tingkat,
                'wilayah' => 'Pesisir Kota Bengkulu',
                'geometri' => ['type' => 'Polygon', 'coordinates' => [$ring]],
                'sumber' => 'simulasi',
            ]);
        }
    }
}
