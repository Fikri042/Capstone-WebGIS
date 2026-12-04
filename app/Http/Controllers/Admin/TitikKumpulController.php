<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TitikKumpul;
use App\Support\Geo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TitikKumpulController extends Controller
{
    public function edit(TitikKumpul $kumpul)
    {
        return view('admin.titik.edit', ['titik' => $kumpul, 'jenis' => 'Titik Kumpul']);
    }

    public function update(Request $request, TitikKumpul $kumpul)
    {
        $b = Geo::BBOX;
        $data = $request->validate([
            'nama_lokasi' => ['required', 'string', 'max:255', Rule::unique('titik_kumpuls', 'nama_lokasi')->ignore($kumpul->id)],
            'kapasitas' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'latitude' => ['required', 'numeric', "between:{$b['min_lat']},{$b['max_lat']}"],
            'longitude' => ['required', 'numeric', "between:{$b['min_lng']},{$b['max_lng']}"],
        ], ['nama_lokasi.unique' => 'Nama titik kumpul sudah ada.']);

        $data['kapasitas'] = ($data['kapasitas'] ?? '') === '' ? null : (int) $data['kapasitas'];
        $kumpul->update($data);

        return redirect()->route('admin.titik.index')->with('success', 'Titik kumpul berhasil diperbarui.');
    }

    public function destroy(Request $request, TitikKumpul $kumpul)
    {
        // Data Ado Galo hanya terhapus bila admin mengetik "HAPUS" (perlindungan dari klik tidak sengaja).
        if ($kumpul->dilindungi() && $request->input('konfirmasi') !== 'HAPUS') {
            return redirect()->route('admin.titik.index')
                ->with('error', "\"{$kumpul->nama_lokasi}\" bersumber dari Ado Galo dan tidak dihapus: konfirmasi \"HAPUS\" tidak sesuai.");
        }

        $nama = $kumpul->nama_lokasi;
        $kumpul->delete();

        return redirect()->route('admin.titik.index')->with('success', "\"{$nama}\" berhasil dihapus.");
    }
}
