<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class BangunGrafJalan extends Command
{
    protected $signature = 'jalan:bangun-graf {--bbox= : min_lng,min_lat,max_lng,max_lat (default dari config/evakuasi.php)}';

    protected $description = 'Membangun graf jaringan jalan (biner) dari ruas_jalan.geojson untuk perhitungan rute evakuasi';

    /** Kelas jalan yang tidak dipakai untuk evakuasi. */
    private const DIKECUALIKAN = ['motorway', 'motorway_link', 'construction', 'proposed', 'raceway', 'bus_guideway', 'razed', 'abandoned'];

    /** Hanya bisa dilalui pejalan kaki. */
    private const KHUSUS_PEJALAN = ['footway', 'path', 'steps', 'pedestrian', 'cycleway', 'bridleway'];

    public function handle(): int
    {
        ini_set('memory_limit', '-1');

        $sumber = config('evakuasi.geojson_jalan');
        $tujuan = config('evakuasi.graf_jalan');
        if (! is_file($sumber)) {
            $this->error("Berkas tidak ditemukan: {$sumber}");

            return self::FAILURE;
        }

        [$minLng, $minLat, $maxLng, $maxLat] = array_map('floatval', explode(',', $this->option('bbox') ?: config('evakuasi.bbox_graf')));

        $nodeId = [];      // "lat|lng" (mikro-derajat) => id
        $nodeLat = [];
        $nodeLng = [];
        $adj = [];         // id => [[tujuan, desimeter, flag], ...]
        $ruas = 0;

        $fh = fopen($sumber, 'r');
        while (($baris = fgets($fh)) !== false) {
            $baris = rtrim(trim($baris), ',');
            if (! str_starts_with($baris, '{"type":"Feature"')) {
                continue;
            }
            $f = json_decode($baris, true);
            $p = $f['properties'] ?? [];
            $kelas = $p['highway'] ?? null;
            if (! $kelas || in_array($kelas, self::DIKECUALIKAN, true)) {
                continue;
            }
            if (in_array($p['access'] ?? null, ['no', 'private'], true)) {
                continue;
            }
            $flag = (in_array($kelas, self::KHUSUS_PEJALAN, true) || in_array($p['motor_vehicle'] ?? null, ['no'], true)) ? 1 : 0;

            $garis = $f['geometry']['type'] === 'MultiLineString' ? $f['geometry']['coordinates'] : [$f['geometry']['coordinates']];
            $dipakai = false;
            foreach ($garis as $line) {
                $prev = null;
                foreach ($line as $pt) {
                    [$lng, $lat] = $pt;
                    if ($lng < $minLng || $lng > $maxLng || $lat < $minLat || $lat > $maxLat) {
                        $prev = null;

                        continue;
                    }
                    $key = (int) round($lat * 1e6).'|'.(int) round($lng * 1e6);
                    if (! isset($nodeId[$key])) {
                        $nodeId[$key] = count($nodeLat);
                        $nodeLat[] = $lat;
                        $nodeLng[] = $lng;
                        $adj[] = [];
                    }
                    $id = $nodeId[$key];
                    if ($prev !== null && $prev !== $id) {
                        $d = (int) round(\App\Support\Geo::haversine($nodeLat[$prev], $nodeLng[$prev], $lat, $lng) * 10);
                        $adj[$prev][] = [$id, $d, $flag];
                        $adj[$id][] = [$prev, $d, $flag];
                        $dipakai = true;
                    }
                    $prev = $id;
                }
            }
            $ruas += $dipakai ? 1 : 0;
        }
        fclose($fh);
        unset($nodeId);

        $n = count($nodeLat);
        $this->info("Ruas dipakai: {$ruas}, simpul: {$n}");

        // Simpan hanya komponen terhubung terbesar agar pencocokan titik ke jalan tidak "terjebak" di jalan terisolasi.
        $komp = array_fill(0, $n, -1);
        $ukuran = [];
        $c = 0;
        for ($s = 0; $s < $n; $s++) {
            if ($komp[$s] !== -1) {
                continue;
            }
            $stack = [$s];
            $komp[$s] = $c;
            $cnt = 0;
            while ($stack) {
                $u = array_pop($stack);
                $cnt++;
                foreach ($adj[$u] as [$v]) {
                    if ($komp[$v] === -1) {
                        $komp[$v] = $c;
                        $stack[] = $v;
                    }
                }
            }
            $ukuran[$c++] = $cnt;
        }
        arsort($ukuran);
        $terbesar = array_key_first($ukuran);
        $this->info("Komponen terbesar: {$ukuran[$terbesar]} dari {$n} simpul");

        $baru = [];
        $k = 0;
        for ($i = 0; $i < $n; $i++) {
            if ($komp[$i] === $terbesar) {
                $baru[$i] = $k++;
            }
        }

        $lat = $lng = $off = $tgt = $dst = $flg = [];
        $e = 0;
        $off[] = 0;
        foreach ($baru as $lama => $idBaru) {
            $lat[] = (int) round(($nodeLat[$lama] + 90) * 1e6);
            $lng[] = (int) round(($nodeLng[$lama] + 180) * 1e6);
            foreach ($adj[$lama] as [$v, $d, $fl]) {
                $tgt[] = $baru[$v];
                $dst[] = $d;
                $flg[] = $fl;
                $e++;
            }
            $off[] = $e;
        }

        $biner = 'GJ1'.pack('VV', $k, $e)
            .pack('V*', ...$lat).pack('V*', ...$lng)
            .pack('V*', ...$off).pack('V*', ...$tgt).pack('V*', ...$dst)
            .pack('C*', ...$flg);

        @mkdir(dirname($tujuan), 0777, true);
        file_put_contents($tujuan, $biner);
        $this->info('Graf disimpan: '.$tujuan.' ('.round(strlen($biner) / 1048576, 2)." MB, {$k} simpul, {$e} sisi)");

        return self::SUCCESS;
    }
}
