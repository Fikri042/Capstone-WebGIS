<?php

namespace App\Services;

use App\Models\TitikEvakuasi;
use App\Models\TitikKumpul;
use App\Models\ZonaBahaya;
use App\Support\Geo;

/**
 * Mencari titik evakuasi / titik kumpul terdekat (menurut panjang jalan sebenarnya)
 * dari sebuah lokasi, dengan memperhitungkan zona bahaya tsunami yang tersimpan di database.
 */
class EvakuasiTerdekat
{
    public function __construct(private RoadRouter $router) {}

    /** Seluruh tujuan evakuasi dari database (TES/TEA aktif + titik kumpul). */
    public function semuaTujuan(): array
    {
        $out = [];
        foreach (TitikEvakuasi::where('status', '!=', 'Tidak Aktif')->orderBy('nama_lokasi')->get() as $t) {
            $out[] = [
                'kunci' => strtolower($t->kategori).'-'.$t->id,
                'jenis' => $t->kategori,
                'id' => $t->id,
                'nama' => $t->nama_lokasi,
                'lat' => (float) $t->latitude,
                'lng' => (float) $t->longitude,
                'kapasitas' => $t->kapasitas,
                'sumber' => 'simulasi',
            ];
        }
        foreach (TitikKumpul::orderBy('nama_lokasi')->get() as $t) {
            $out[] = [
                'kunci' => 'kumpul-'.$t->id,
                'jenis' => 'Titik Kumpul',
                'id' => $t->id,
                'nama' => $t->nama_lokasi,
                'lat' => (float) $t->latitude,
                'lng' => (float) $t->longitude,
                'kapasitas' => $t->kapasitas,
                'sumber' => $t->sumber,
            ];
        }

        return $out;
    }

    public function cariTujuan(string $jenis, int $id): ?array
    {
        foreach ($this->semuaTujuan() as $t) {
            if ($t['id'] === $id && strtolower(str_replace(' ', '-', $t['jenis'])) === strtolower(str_replace(' ', '-', $jenis))) {
                return $t;
            }
        }

        return null;
    }

    /** Zona bahaya yang memuat titik tersebut. */
    public function zonaYangMemuat(float $lat, float $lng, ?iterable $zona = null): array
    {
        $hasil = [];
        foreach ($zona ?? ZonaBahaya::all() as $z) {
            if (Geo::dalamPoligon($lat, $lng, $z->geometri ?? [])) {
                $hasil[] = ['id' => $z->id, 'nama' => $z->nama, 'tingkat' => $z->tingkat, 'wilayah' => $z->wilayah, 'sumber' => $z->sumber];
            }
        }

        return $hasil;
    }

    /**
     * @return array{lokasi:array, di_zona_bahaya:bool, zona:array, hasil:array, pesan:?string}
     */
    public function cari(float $lat, float $lng, string $moda = 'jalan_kaki', ?int $jumlah = null): array
    {
        $jumlah ??= (int) config('evakuasi.jumlah_hasil');
        $kendaraan = $moda === 'kendaraan';
        $zona = ZonaBahaya::all();
        $zonaAsal = $this->zonaYangMemuat($lat, $lng, $zona);

        // Tujuan di dalam zona bahaya bukan tempat aman: dikeluarkan jika ada alternatif di luar zona.
        $kandidat = [];
        foreach ($this->semuaTujuan() as $t) {
            $t['di_zona_bahaya'] = $this->zonaYangMemuat($t['lat'], $t['lng'], $zona) !== [];
            $t['garis_lurus_m'] = Geo::haversine($lat, $lng, $t['lat'], $t['lng']);
            $kandidat[] = $t;
        }
        $aman = array_values(array_filter($kandidat, fn ($t) => ! $t['di_zona_bahaya']));
        $pesan = null;
        if ($aman === [] && $kandidat !== []) {
            $aman = $kandidat;
            $pesan = 'Seluruh tujuan tersimpan berada di dalam zona bahaya; periksa data titik evakuasi atau zona bahaya.';
        }
        usort($aman, fn ($a, $b) => $a['garis_lurus_m'] <=> $b['garis_lurus_m']);

        $out = [
            'lokasi' => ['lat' => $lat, 'lng' => $lng],
            'moda' => $moda,
            'di_zona_bahaya' => $zonaAsal !== [],
            'zona' => $zonaAsal,
            'hasil' => [],
            'pesan' => $pesan,
        ];
        if ($aman === []) {
            $out['pesan'] = 'Belum ada titik evakuasi atau titik kumpul tersimpan di database.';

            return $out;
        }

        // Pra-seleksi: kandidat terdekat menurut garis lurus, lalu urutkan ulang menurut jalan sebenarnya.
        $pra = array_slice($aman, 0, max($jumlah * 3, 8));
        $asal = $this->router->tersedia() ? $this->router->simpulTerdekat($lat, $lng) : null;
        $hitung = [];

        if ($asal) {
            $node = [];
            foreach ($pra as $i => $t) {
                $n = $this->router->simpulTerdekat($t['lat'], $t['lng']);
                if ($n) {
                    $node[$i] = $n;
                }
            }
            $h = $this->router->jelajahi($asal[0], array_map(fn ($n) => $n[0], $node), $kendaraan);
            foreach ($node as $i => $n) {
                if (isset($h['dist'][$n[0]])) {
                    $hitung[$i] = $this->router->susun($h, $n[0], [$lat, $lng], [$pra[$i]['lat'], $pra[$i]['lng']], $asal[1], $n[1], $moda);
                }
            }
        }

        $hasil = [];
        foreach ($pra as $i => $t) {
            $rute = $hitung[$i] ?? [
                'jarak_m' => round($t['garis_lurus_m'], 1),
                'waktu_menit' => $this->router->waktuMenit($t['garis_lurus_m'], $moda),
                'garis' => [[$lat, $lng], [$t['lat'], $t['lng']]],
                'tipe' => 'garis_lurus',
                'catatan' => 'Rute jalan tidak tersedia; jarak berupa garis lurus.',
            ];
            $hasil[] = ['tujuan' => $t, 'rute' => $rute];
        }
        // Rute jalan nyata diutamakan; sisanya menurut jarak.
        usort($hasil, fn ($a, $b) => [$a['rute']['tipe'] === 'jaringan_jalan' ? 0 : 1, $a['rute']['jarak_m']]
            <=> [$b['rute']['tipe'] === 'jaringan_jalan' ? 0 : 1, $b['rute']['jarak_m']]);

        $out['hasil'] = array_slice($hasil, 0, $jumlah);
        if (! $asal) {
            $out['pesan'] = trim(($out['pesan'] ?? '').' Lokasi jauh dari jaringan jalan atau graf jalan belum dibuat; jarak dihitung garis lurus.');
        }

        return $out;
    }
}
