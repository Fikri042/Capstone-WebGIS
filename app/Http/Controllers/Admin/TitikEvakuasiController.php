<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TitikEvakuasi;
use App\Models\TitikKumpul;
use App\Support\Geo;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;

class TitikEvakuasiController extends Controller
{
    public const JENIS = ['TES', 'TEA', 'Titik Kumpul'];

    /** Gabungan TES/TEA dan titik kumpul langsung dari database (dipakai publik & admin). */
    private function gabungan()
    {
        $evakuasi = TitikEvakuasi::all()->map(fn (TitikEvakuasi $t) => (object) [
            'model' => $t,
            'id' => $t->id,
            'kunci' => strtolower($t->kategori).'-'.$t->id,
            'nama_lokasi' => $t->nama_lokasi,
            'kategori' => $t->kategori,
            'kapasitas' => $t->kapasitas,
            'latitude' => $t->latitude,
            'longitude' => $t->longitude,
            'status' => $t->status,
            'sumber' => 'simulasi',
            'dilindungi' => false,
        ]);

        $kumpul = TitikKumpul::all()->map(fn (TitikKumpul $t) => (object) [
            'model' => $t,
            'id' => $t->id,
            'kunci' => 'kumpul-'.$t->id,
            'nama_lokasi' => $t->nama_lokasi,
            'kategori' => 'Titik Kumpul',
            'kapasitas' => $t->kapasitas,
            'latitude' => $t->latitude,
            'longitude' => $t->longitude,
            'status' => null,
            'sumber' => $t->sumber,
            'dilindungi' => $t->dilindungi(),
        ]);

        return $evakuasi->concat($kumpul)->sortBy('nama_lokasi', SORT_NATURAL | SORT_FLAG_CASE)->values();
    }

    /** Tabel read-only untuk publik; selalu mengikuti data terbaru di database. */
    public function publicIndex()
    {
        return view('data-evakuasi', ['titik' => $this->gabungan()]);
    }

    public function index(Request $request)
    {
        $semua = $this->gabungan();
        $per = 10;
        $page = max(1, (int) $request->query('page', 1));
        $paginator = new LengthAwarePaginator(
            $semua->forPage($page, $per)->values(),
            $semua->count(),
            $per,
            $page,
            ['path' => $request->url()]
        );

        return view('admin.titik.index', ['titik' => $paginator]);
    }

    public function create()
    {
        return view('admin.titik.create', ['titik' => null, 'jenis' => old('jenis', 'TES')]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($data['jenis'] === 'Titik Kumpul') {
            $request->validate(['nama_lokasi' => [Rule::unique('titik_kumpuls', 'nama_lokasi')]], ['nama_lokasi.unique' => 'Nama titik kumpul sudah ada.']);
            TitikKumpul::create([
                'nama_lokasi' => $data['nama_lokasi'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'kapasitas' => $data['kapasitas'],
                'sumber' => 'Admin',
            ]);
        } else {
            TitikEvakuasi::create([
                'nama_lokasi' => $data['nama_lokasi'],
                'kategori' => $data['jenis'],
                'kapasitas' => $data['kapasitas'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'status' => $data['status'] ?? 'Siap Digunakan',
            ]);
        }

        return redirect()->route('admin.titik.index')->with('success', "{$data['jenis']} \"{$data['nama_lokasi']}\" berhasil ditambahkan.");
    }

    public function edit(TitikEvakuasi $titik)
    {
        return view('admin.titik.edit', ['titik' => $titik, 'jenis' => $titik->kategori]);
    }

    public function update(Request $request, TitikEvakuasi $titik)
    {
        $data = $this->validated($request, $titik->kategori);
        $titik->update([
            'nama_lokasi' => $data['nama_lokasi'],
            'kategori' => $data['jenis'],
            'kapasitas' => $data['kapasitas'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'status' => $data['status'] ?? $titik->status,
        ]);

        return redirect()->route('admin.titik.index')->with('success', 'Titik evakuasi berhasil diperbarui.');
    }

    public function destroy(TitikEvakuasi $titik)
    {
        $nama = $titik->nama_lokasi;
        $titik->delete();

        return redirect()->route('admin.titik.index')->with('success', "\"{$nama}\" berhasil dihapus.");
    }

    /** Aturan validasi bersama (kapasitas boleh kosong bila belum tersedia). */
    public function validated(Request $request, ?string $jenisTetap = null): array
    {
        $b = Geo::BBOX;

        $data = $request->validate([
            'jenis' => $jenisTetap ? ['nullable'] : ['required', Rule::in(self::JENIS)],
            'nama_lokasi' => ['required', 'string', 'max:255'],
            'kapasitas' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            // Batas kasar wilayah Provinsi Bengkulu: mencegah salah ketik koordinat
            'latitude' => ['required', 'numeric', "between:{$b['min_lat']},{$b['max_lat']}"],
            'longitude' => ['required', 'numeric', "between:{$b['min_lng']},{$b['max_lng']}"],
            'status' => ['nullable', Rule::in(TitikEvakuasi::STATUS)],
        ]);

        $data['jenis'] = $jenisTetap ?: $data['jenis'];
        $data['kapasitas'] = ($data['kapasitas'] ?? '') === '' ? null : (int) $data['kapasitas'];

        return $data;
    }
}
