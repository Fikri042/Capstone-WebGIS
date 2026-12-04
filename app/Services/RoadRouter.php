<?php

namespace App\Services;

use App\Support\Geo;
use RuntimeException;
use SplPriorityQueue;

/**
 * Perhitungan rute pada jaringan jalan nyata (graf dari ruas_jalan.geojson)
 * menggunakan Dijkstra. Jarak = panjang jalan sebenarnya, bukan garis lurus.
 */
class RoadRouter
{
    private ?array $g = null;

    public function tersedia(): bool
    {
        return is_file(config('evakuasi.graf_jalan'));
    }

    /** @return array{lat:int[],lng:int[],off:int[],tgt:int[],dst:int[],flg:int[],n:int} */
    private function graf(): array
    {
        if ($this->g !== null) {
            return $this->g;
        }
        $path = config('evakuasi.graf_jalan');
        if (! is_file($path)) {
            throw new RuntimeException('Graf jalan belum dibuat. Jalankan: php artisan jalan:bangun-graf');
        }
        $raw = file_get_contents($path);
        if (substr($raw, 0, 3) !== 'GJ1') {
            throw new RuntimeException('Format graf jalan tidak dikenal. Jalankan ulang: php artisan jalan:bangun-graf');
        }
        ['n' => $n, 'e' => $e] = unpack('Vn/Ve', $raw, 3);
        $pos = 11;
        $baca = function (string $fmt, int $count, int $size) use ($raw, &$pos) {
            $arr = array_values(unpack($fmt.$count, $raw, $pos));
            $pos += $count * $size;

            return $arr;
        };

        return $this->g = [
            'n' => $n,
            'lat' => $baca('V', $n, 4),
            'lng' => $baca('V', $n, 4),
            'off' => $baca('V', $n + 1, 4),
            'tgt' => $baca('V', $e, 4),
            'dst' => $baca('V', $e, 4),
            'flg' => $baca('C', $e, 1),
        ];
    }

    /** Simpul terdekat dari titik. @return array{0:int,1:float}|null [id, jarak meter] */
    public function simpulTerdekat(float $lat, float $lng): ?array
    {
        $g = $this->graf();
        $latI = ($lat + 90) * 1e6;
        $lngI = ($lng + 180) * 1e6;
        $kos = cos(deg2rad($lat));
        $best = PHP_FLOAT_MAX;
        $id = -1;
        $la = $g['lat'];
        $lo = $g['lng'];
        for ($i = 0, $n = $g['n']; $i < $n; $i++) {
            $dy = $la[$i] - $latI;
            $dx = ($lo[$i] - $lngI) * $kos;
            $d = $dx * $dx + $dy * $dy;
            if ($d < $best) {
                $best = $d;
                $id = $i;
            }
        }
        if ($id < 0) {
            return null;
        }
        $jarak = Geo::haversine($lat, $lng, $g['lat'][$id] / 1e6 - 90, $g['lng'][$id] / 1e6 - 180);

        return $jarak <= config('evakuasi.maks_jarak_ke_jalan_m') ? [$id, $jarak] : null;
    }

    /**
     * Dijkstra dari satu asal sampai semua simpul target selesai (atau habis).
     *
     * @param  int[]  $targets  id simpul
     * @return array{dist: array<int,float>, prev: array<int,int>}  jarak (meter) simpul target yang terjangkau + peta prev
     */
    public function jelajahi(int $asal, array $targets, bool $kendaraan = false, int $limit = PHP_INT_MAX): array
    {
        $g = $this->graf();
        $sisa = array_fill_keys($targets, true);
        $dist = [$asal => 0];
        $prev = [];
        $selesai = [];
        $pq = new SplPriorityQueue;
        $pq->setExtractFlags(SplPriorityQueue::EXTR_BOTH);
        $pq->insert($asal, 0);
        $ditemukan = 0;

        while (! $pq->isEmpty()) {
            $x = $pq->extract();
            $u = $x['data'];
            $du = -$x['priority'];
            if (isset($selesai[$u])) {
                continue;
            }
            $selesai[$u] = true;
            if (isset($sisa[$u])) {
                unset($sisa[$u]);
                if (++$ditemukan >= $limit || ! $sisa) {
                    break;
                }
            }
            for ($k = $g['off'][$u], $end = $g['off'][$u + 1]; $k < $end; $k++) {
                if ($kendaraan && $g['flg'][$k]) {
                    continue;
                }
                $v = $g['tgt'][$k];
                if (isset($selesai[$v])) {
                    continue;
                }
                $nd = $du + $g['dst'][$k] / 10;
                if (! isset($dist[$v]) || $nd < $dist[$v]) {
                    $dist[$v] = $nd;
                    $prev[$v] = $u;
                    $pq->insert($v, -$nd);
                }
            }
        }

        return ['dist' => array_intersect_key($dist, array_diff_key(array_flip($targets), $sisa)), 'prev' => $prev, 'asal' => $asal];
    }

    /** Rekonstruksi garis [[lat,lng],...] dari hasil jelajahi() ke simpul target. */
    public function jalur(array $hasil, int $target): array
    {
        $g = $this->graf();
        $ids = [$target];
        $cur = $target;
        while ($cur !== $hasil['asal']) {
            if (! isset($hasil['prev'][$cur])) {
                return [];
            }
            $cur = $hasil['prev'][$cur];
            $ids[] = $cur;
        }

        return array_map(fn ($i) => [round($g['lat'][$i] / 1e6 - 90, 6), round($g['lng'][$i] / 1e6 - 180, 6)], array_reverse($ids));
    }

    public function koordinat(int $id): array
    {
        $g = $this->graf();

        return [$g['lat'][$id] / 1e6 - 90, $g['lng'][$id] / 1e6 - 180];
    }

    /**
     * Rute dari titik A ke titik B.
     *
     * @return array{jarak_m:float, waktu_menit:int, garis:array, tipe:string, catatan:?string}
     */
    public function rute(float $lat1, float $lng1, float $lat2, float $lng2, string $moda = 'jalan_kaki'): array
    {
        $kendaraan = $moda === 'kendaraan';
        $a = $this->simpulTerdekat($lat1, $lng1);
        $b = $this->simpulTerdekat($lat2, $lng2);
        if (! $a || ! $b) {
            return $this->garisLurus($lat1, $lng1, $lat2, $lng2, $moda, 'Titik berada jauh dari jaringan jalan yang tersedia; ditampilkan garis lurus.');
        }
        $h = $this->jelajahi($a[0], [$b[0]], $kendaraan);
        if (! isset($h['dist'][$b[0]])) {
            return $this->garisLurus($lat1, $lng1, $lat2, $lng2, $moda, 'Tidak ditemukan rute jalan yang menghubungkan kedua titik; ditampilkan garis lurus.');
        }

        return $this->susun($h, $b[0], [$lat1, $lng1], [$lat2, $lng2], $a[1], $b[1], $moda);
    }

    /** Menyusun hasil rute (dengan penghubung titik asli → jalan). */
    public function susun(array $hasil, int $targetNode, array $dari, array $ke, float $snapAwal, float $snapAkhir, string $moda): array
    {
        $garis = $this->jalur($hasil, $targetNode);
        array_unshift($garis, [$dari[0], $dari[1]]);
        $garis[] = [$ke[0], $ke[1]];
        $jarak = $hasil['dist'][$targetNode] + $snapAwal + $snapAkhir;

        return [
            'jarak_m' => round($jarak, 1),
            'waktu_menit' => $this->waktuMenit($jarak, $moda),
            'garis' => $garis,
            'tipe' => 'jaringan_jalan',
            'catatan' => null,
        ];
    }

    public function waktuMenit(float $meter, string $moda): int
    {
        $kmh = config('evakuasi.kecepatan_kmh.'.$moda, 4.0);

        return (int) max(1, ceil(($meter / 1000) / $kmh * 60));
    }

    private function garisLurus(float $lat1, float $lng1, float $lat2, float $lng2, string $moda, string $catatan): array
    {
        $jarak = Geo::haversine($lat1, $lng1, $lat2, $lng2);

        return [
            'jarak_m' => round($jarak, 1),
            'waktu_menit' => $this->waktuMenit($jarak, $moda),
            'garis' => [[$lat1, $lng1], [$lat2, $lng2]],
            'tipe' => 'garis_lurus',
            'catatan' => $catatan,
        ];
    }
}
