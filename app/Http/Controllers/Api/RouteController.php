<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\EvakuasiTerdekat;
use App\Services\RoadRouter;
use App\Support\Geo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RouteController extends Controller
{
    public function __construct(private RoadRouter $router, private EvakuasiTerdekat $terdekat) {}

    /** Daftar tujuan evakuasi dari database (untuk pilihan "Tujuan evakuasi"). */
    public function tujuan(): JsonResponse
    {
        return response()->json(['data' => $this->terdekat->semuaTujuan()]);
    }

    /**
     * Rute dari lokasi pengguna ke tujuan yang tersimpan di database.
     * GET /api/route?from_lat&from_lng&jenis=TES|TEA|Titik Kumpul&id=1&moda=jalan_kaki|kendaraan
     */
    public function calculateRoute(Request $request): JsonResponse
    {
        $v = $request->validate($this->aturanKoordinat('from') + [
            'jenis' => ['required', Rule::in(['TES', 'TEA', 'Titik Kumpul'])],
            'id' => ['required', 'integer'],
            'moda' => ['nullable', Rule::in(['jalan_kaki', 'kendaraan'])],
        ]);

        $tujuan = $this->terdekat->cariTujuan($v['jenis'], (int) $v['id']);
        if (! $tujuan) {
            return response()->json(['message' => 'Tujuan evakuasi tidak ditemukan atau tidak aktif.'], 404);
        }

        $moda = $v['moda'] ?? 'jalan_kaki';
        $rute = $this->router->tersedia()
            ? $this->router->rute((float) $v['from_lat'], (float) $v['from_lng'], $tujuan['lat'], $tujuan['lng'], $moda)
            : $this->lurus((float) $v['from_lat'], (float) $v['from_lng'], $tujuan, $moda);

        return response()->json(['tujuan' => $tujuan, 'moda' => $moda, 'rute' => $rute]);
    }

    /**
     * Titik evakuasi / titik kumpul terdekat dari sebuah lokasi.
     * GET /api/evakuasi-terdekat?lat&lng&moda=
     */
    public function terdekat(Request $request): JsonResponse
    {
        $v = $request->validate($this->aturanKoordinat('') + [
            'moda' => ['nullable', Rule::in(['jalan_kaki', 'kendaraan'])],
        ]);

        return response()->json($this->terdekat->cari((float) $v['lat'], (float) $v['lng'], $v['moda'] ?? 'jalan_kaki'));
    }

    private function aturanKoordinat(string $prefix): array
    {
        $b = Geo::BBOX;
        $p = $prefix === '' ? '' : $prefix.'_';

        return [
            $p.'lat' => ['required', 'numeric', "between:{$b['min_lat']},{$b['max_lat']}"],
            $p.'lng' => ['required', 'numeric', "between:{$b['min_lng']},{$b['max_lng']}"],
        ];
    }

    private function lurus(float $lat, float $lng, array $tujuan, string $moda): array
    {
        $m = Geo::haversine($lat, $lng, $tujuan['lat'], $tujuan['lng']);

        return [
            'jarak_m' => round($m, 1),
            'waktu_menit' => $this->router->waktuMenit($m, $moda),
            'garis' => [[$lat, $lng], [$tujuan['lat'], $tujuan['lng']]],
            'tipe' => 'garis_lurus',
            'catatan' => 'Graf jalan belum dibuat (php artisan jalan:bangun-graf); jarak berupa garis lurus.',
        ];
    }
}
