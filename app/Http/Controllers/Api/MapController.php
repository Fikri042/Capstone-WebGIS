<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JalurEvakuasi;
use App\Models\TitikEvakuasi;
use App\Models\TitikKumpul;
use App\Models\ZonaBahaya;
use Illuminate\Http\JsonResponse;

class MapController extends Controller
{
    /** Zona rawan dampak tsunami (Polygon) dari database admin. */
    public function getKrb(): JsonResponse
    {
        $features = [];

        foreach (ZonaBahaya::orderBy('id')->get() as $z) {
            /** @var ZonaBahaya $z */
            $features[] = [
                'type' => 'Feature',
                'geometry' => $z->geometri,
                'properties' => [
                    'id' => $z->id,
                    'nama' => $z->nama,
                    'tingkat' => $z->tingkat,
                    'wilayah' => $z->wilayah,
                    'warna' => $z->warna(),
                    'sumber_data' => $z->sumber,
                ],
            ];
        }

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
            'metadata' => [
                'jumlah' => count($features),
                'description' => $features
                    ? 'Zona bahaya bersumber dari data admin; data bertanda "simulasi" bukan peta resmi.'
                    : 'Belum ada data zona bahaya.',
            ],
        ]);
    }

    /** Jalur evakuasi (LineString) dari database admin. */
    public function getJalur(): JsonResponse
    {
        $features = [];

        foreach (JalurEvakuasi::orderBy('id')->get() as $j) {
            /** @var JalurEvakuasi $j */
            $features[] = [
                'type' => 'Feature',
                'geometry' => $j->geometri,
                'properties' => [
                    'id' => $j->id,
                    'nama' => $j->nama,
                    'deskripsi' => $j->deskripsi,
                    'panjang_km' => $j->panjang_km,
                    'sumber_data' => $j->sumber,
                ],
            ];
        }

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
            'metadata' => [
                'jumlah' => count($features),
            ],
        ]);
    }

    /** Titik kumpul (sumber Ado Galo atau ditambahkan admin). */
    public function getTitikKumpul(): JsonResponse
    {
        $features = [];

        foreach (TitikKumpul::orderBy('nama_lokasi')->get() as $t) {
            /** @var TitikKumpul $t */
            $features[] = [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [
                        (float) $t->longitude,
                        (float) $t->latitude,
                    ],
                ],
                'properties' => [
                    'id' => $t->id,
                    'nama_lokasi' => $t->nama_lokasi,
                    'kapasitas' => $t->kapasitas,
                    'sumber_data' => $t->sumber,
                    'dari_ado_galo' => $t->dilindungi(),
                ],
            ];
        }

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }

    /** Titik evakuasi TES dan TEA. */
    public function getTesTea(): JsonResponse
    {
        $features = [];

        foreach (TitikEvakuasi::orderBy('nama_lokasi')->get() as $t) {
            /** @var TitikEvakuasi $t */
            $features[] = [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [
                        (float) $t->longitude,
                        (float) $t->latitude,
                    ],
                ],
                'properties' => [
                    'id' => $t->id,
                    'nama' => $t->nama_lokasi,
                    'nama_lokasi' => $t->nama_lokasi,
                    'kategori' => $t->kategori,
                    'kapasitas' => $t->kapasitas,
                    'status' => $t->status,
                    'sumber_data' => 'simulasi',
                ],
            ];
        }

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
            'metadata' => [
                'status' => 'simulasi',
                'description' => 'Titik TES/TEA merupakan data pengembangan, bukan lokasi evakuasi resmi.',
            ],
        ]);
    }
}
