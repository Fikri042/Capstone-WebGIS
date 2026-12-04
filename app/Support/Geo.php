<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * Fungsi geometri sederhana (tanpa ekstensi PostGIS) untuk data GeoJSON [lng, lat].
 */
class Geo
{
    public const BBOX = ['min_lat' => -5.6, 'max_lat' => -2.2, 'min_lng' => 101.0, 'max_lng' => 103.9];

    /** Jarak lingkaran besar dalam meter. */
    public static function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r = 6371008.8;
        $p1 = deg2rad($lat1);
        $p2 = deg2rad($lat2);
        $dp = $p2 - $p1;
        $dl = deg2rad($lng2 - $lng1);
        $a = sin($dp / 2) ** 2 + cos($p1) * cos($p2) * sin($dl / 2) ** 2;

        return 2 * $r * asin(min(1, sqrt($a)));
    }

    /** Panjang garis ([[lng,lat],...]) dalam kilometer. */
    public static function panjangKm(array $coordinates): float
    {
        $total = 0.0;
        for ($i = 1; $i < count($coordinates); $i++) {
            $total += self::haversine(
                $coordinates[$i - 1][1], $coordinates[$i - 1][0],
                $coordinates[$i][1], $coordinates[$i][0]
            );
        }

        return round($total / 1000, 3);
    }

    /** Titik di dalam cincin poligon (ray casting). Cincin: [[lng,lat],...]. */
    public static function dalamCincin(float $lat, float $lng, array $ring): bool
    {
        $inside = false;
        $n = count($ring);
        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            $xi = $ring[$i][0];
            $yi = $ring[$i][1];
            $xj = $ring[$j][0];
            $yj = $ring[$j][1];
            if ((($yi > $lat) !== ($yj > $lat))
                && ($lng < ($xj - $xi) * ($lat - $yi) / (($yj - $yi) ?: 1e-12) + $xi)) {
                $inside = ! $inside;
            }
        }

        return $inside;
    }

    /** Titik di dalam geometri Polygon / MultiPolygon GeoJSON (lubang diperhitungkan). */
    public static function dalamPoligon(float $lat, float $lng, array $geometry): bool
    {
        $polygons = match ($geometry['type'] ?? null) {
            'Polygon' => [$geometry['coordinates']],
            'MultiPolygon' => $geometry['coordinates'],
            default => [],
        };

        foreach ($polygons as $rings) {
            if (! isset($rings[0]) || ! self::dalamCincin($lat, $lng, $rings[0])) {
                continue;
            }
            $dalamLubang = false;
            foreach (array_slice($rings, 1) as $hole) {
                if (self::dalamCincin($lat, $lng, $hole)) {
                    $dalamLubang = true;
                    break;
                }
            }
            if (! $dalamLubang) {
                return true;
            }
        }

        return false;
    }

    /**
     * Membaca teks/array GeoJSON dari formulir admin menjadi geometry yang bersih.
     * Menerima Geometry, Feature, atau FeatureCollection (fitur pertama).
     *
     * @param  'LineString'|'Polygon'  $type
     *
     * @throws InvalidArgumentException bila tidak valid
     */
    public static function bersihkan(string|array|null $input, string $type): array
    {
        if (is_string($input)) {
            $input = json_decode($input, true);
        }
        if (! is_array($input)) {
            throw new InvalidArgumentException('Geometri bukan JSON yang valid.');
        }

        if (($input['type'] ?? null) === 'FeatureCollection') {
            $input = $input['features'][0] ?? [];
        }
        if (($input['type'] ?? null) === 'Feature') {
            $input = $input['geometry'] ?? [];
        }

        if (($input['type'] ?? null) !== $type || ! is_array($input['coordinates'] ?? null)) {
            throw new InvalidArgumentException("Geometri harus bertipe {$type}.");
        }

        $clean = fn (array $pts) => array_map(function ($p) {
            if (! is_array($p) || count($p) < 2 || ! is_numeric($p[0]) || ! is_numeric($p[1])) {
                throw new InvalidArgumentException('Koordinat harus berupa pasangan [longitude, latitude].');
            }
            [$lng, $lat] = [(float) $p[0], (float) $p[1]];
            if ($lat < self::BBOX['min_lat'] || $lat > self::BBOX['max_lat']
                || $lng < self::BBOX['min_lng'] || $lng > self::BBOX['max_lng']) {
                throw new InvalidArgumentException(
                    "Koordinat [{$lng}, {$lat}] berada di luar wilayah Provinsi Bengkulu (periksa urutan longitude, latitude)."
                );
            }

            return [round($lng, 7), round($lat, 7)];
        }, $pts);

        if ($type === 'LineString') {
            $coords = $clean($input['coordinates']);
            if (count($coords) < 2) {
                throw new InvalidArgumentException('Jalur membutuhkan minimal 2 titik.');
            }

            return ['type' => 'LineString', 'coordinates' => $coords];
        }

        $rings = [];
        foreach ($input['coordinates'] as $ring) {
            if (! is_array($ring)) {
                throw new InvalidArgumentException('Struktur poligon tidak valid.');
            }
            $ring = $clean($ring);
            if (count($ring) >= 1 && $ring[0] !== $ring[count($ring) - 1]) {
                $ring[] = $ring[0]; // tutup cincin otomatis
            }
            if (count($ring) < 4) {
                throw new InvalidArgumentException('Zona membutuhkan minimal 3 titik sudut.');
            }
            $rings[] = $ring;
        }
        if ($rings === []) {
            throw new InvalidArgumentException('Zona membutuhkan minimal 3 titik sudut.');
        }

        return ['type' => 'Polygon', 'coordinates' => $rings];
    }
}
