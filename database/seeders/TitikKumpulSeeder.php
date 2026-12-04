<?php

namespace Database\Seeders;

use App\Models\TitikKumpul;
use Illuminate\Database\Seeder;

class TitikKumpulSeeder extends Seeder
{
    public function run(): void
    {
        $lokasi = [
            [
                'Masjid Agung At Taqwa, Anggut Atas, Kec. Ratu Samban',
                -3.800062,
                102.259121
            ],
            [
                'Lap. Merdeka, Malabero, Kec. Teluk Segara',
                -3.790199,
                102.250855
            ],
            [
                'Kantor Lurah Kampung Kelawi, Kec. Sungai Serut',
                -3.782378,
                102.265400
            ],
            [
                'Stadion Semarak, Sawah Lebar Baru, Kec. Ratu Agung',
                -3.793021,
                102.272844
            ],
            [
                'Jl. Soeprapto Dalam, Betungan, Kec. Selebar',
                -3.882879,
                102.350237
            ],
            [
                'Lapangan Pagar Dewa, Kec. Selebar',
                -3.848497,
                102.315564
            ],
            [
                'Komplek STQ, Kel. Pagar Dewa, Kec. Selebar',
                -3.830352,
                102.331178
            ],
            [
                'Simpang Empat Nakau, Surabaya, Kec. Sungai Serut',
                -3.785056,
                102.323593
            ],
            [
                'Bentiring Permai, Kec. Muara Bangka Hulu',
                -3.759678,
                102.303092
            ],
            [
                'UNIB, Kandang Limun, Kec. Muara Bangka Hulu',
                -3.759438,
                102.272342
            ],
            [
                'Balai Buntar, Jalan Gedang, Kec. Gading Cempaka',
                -3.821520,
                102.296817
            ],
            [
                'SMKN 2, Tanah Patah, Ratu Agung',
                -3.816311,
                102.280479
            ],
            [
                'Simp. 4 Pantai, Nusa Indah, Kec. Ratu Agung',
                -3.809773,
                102.273237
            ],
        ];

        foreach ($lokasi as [$nama, $latitude, $longitude]) {
            TitikKumpul::updateOrCreate(
                [
                    'nama_lokasi' => $nama
                ],
                [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'sumber' => 'Ado Galo (tangkapan layar pengguna)'
                ]
            );
        }
    }
}
