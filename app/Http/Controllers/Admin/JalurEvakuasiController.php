<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JalurEvakuasi;
use App\Support\Geo;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class JalurEvakuasiController extends Controller
{
    public function index()
    {
        return view('admin.jalur.index', ['jalur' => JalurEvakuasi::orderBy('nama')->paginate(10)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.jalur.create', ['jalur' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        JalurEvakuasi::create($data);

        return redirect()->route('admin.jalur.index')->with('success', "Jalur \"{$data['nama']}\" berhasil ditambahkan.");
    }

    public function edit(JalurEvakuasi $jalur)
    {
        return view('admin.jalur.edit', ['jalur' => $jalur]);
    }

    public function update(Request $request, JalurEvakuasi $jalur)
    {
        $jalur->update($this->validated($request));

        return redirect()->route('admin.jalur.index')->with('success', 'Jalur evakuasi berhasil diperbarui.');
    }

    public function destroy(JalurEvakuasi $jalur)
    {
        $nama = $jalur->nama;
        $jalur->delete();

        return redirect()->route('admin.jalur.index')->with('success', "Jalur \"{$nama}\" berhasil dihapus.");
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'sumber' => ['nullable', 'string', 'max:100'],
            'geometri' => ['required', 'string'],
        ]);

        try {
            $geom = Geo::bersihkan($data['geometri'], 'LineString');
        } catch (InvalidArgumentException $e) {
            throw ValidationException::withMessages(['geometri' => $e->getMessage()]);
        }

        return [
            'nama' => $data['nama'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'sumber' => ($data['sumber'] ?? null) ?: 'Admin',
            'geometri' => $geom,
            'panjang_km' => Geo::panjangKm($geom['coordinates']),
        ];
    }
}
