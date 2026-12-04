<?php

namespace Database\Seeders;

use App\Models\JalurEvakuasi;
use App\Support\Geo;
use Illuminate\Database\Seeder;

class JalurEvakuasiSeeder extends Seeder
{
    /**
     * Mengimpor ruas jalan bertag OpenStreetMap evacuation_route=yes dari ruas_jalan.geojson.
     * Ini data OSM (bukan jalur resmi BPBD); sumbernya diberi label agar terpisah dari data simulasi.
     */
    public function run(): void
    {
        $path = config('evakuasi.geojson_jalan');
        if (! is_file($path)) {
            $this->command?->warn("Berkas {$path} tidak ada; seeder jalur dilewati.");

            return;
        }

        $fh = fopen($path, 'r');
        while (($baris = fgets($fh)) !== false) {
            $baris = rtrim(trim($baris), ',');
            if (! str_starts_with($baris, '{"type":"Feature"') || ! str_contains($baris, '"evacuation_route":"yes"')) {
                continue;
            }
            $f = json_decode($baris, true);
            if (($f['properties']['evacuation_route'] ?? null) !== 'yes') {
                continue;
            }
            $garis = $f['geometry']['type'] === 'MultiLineString' ? $f['geometry']['coordinates'] : [$f['geometry']['coordinates']];
            foreach ($garis as $i => $line) {
                try {
                    $geom = Geo::bersihkan(['type' => 'LineString', 'coordinates' => $line], 'LineString');
                } catch (\InvalidArgumentException) {
                    continue;
                }
                $osm = $f['properties']['osm_id'] ?? '?';
                $nama = ($f['properties']['name'] ?? 'Ruas tanpa nama')." (OSM {$osm}".($i ? "-{$i}" : '').')';
                JalurEvakuasi::updateOrCreate(['nama' => $nama], [
                    'deskripsi' => 'Ruas bertag evacuation_route=yes di OpenStreetMap.',
                    'geometri' => $geom,
                    'panjang_km' => Geo::panjangKm($geom['coordinates']),
                    'sumber' => 'OpenStreetMap (evacuation_route)',
                ]);
            }
        }
        fclose($fh);
    }
}
