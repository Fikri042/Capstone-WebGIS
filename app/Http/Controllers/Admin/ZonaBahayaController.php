<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ZonaBahaya;
use App\Support\Geo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class ZonaBahayaController extends Controller
{
    public function index()
    {
        return view('admin.zona.index', ['zona' => ZonaBahaya::orderBy('nama')->paginate(10)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.zona.create', ['zona' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        ZonaBahaya::create($data);

        return redirect()->route('admin.zona.index')->with('success', "Zona \"{$data['nama']}\" berhasil ditambahkan.");
    }

    public function edit(ZonaBahaya $zona)
    {
        return view('admin.zona.edit', ['zona' => $zona]);
    }

    public function update(Request $request, ZonaBahaya $zona)
    {
        $zona->update($this->validated($request));

        return redirect()->route('admin.zona.index')->with('success', 'Zona bahaya berhasil diperbarui.');
    }

    public function destroy(ZonaBahaya $zona)
    {
        $nama = $zona->nama;
        $zona->delete();

        return redirect()->route('admin.zona.index')->with('success', "Zona \"{$nama}\" berhasil dihapus.");
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tingkat' => ['required', Rule::in(ZonaBahaya::TINGKAT)],
            'wilayah' => ['required', 'string', 'max:255'],
            'sumber' => ['nullable', 'string', 'max:100'],
            'geometri' => ['required', 'string'],
        ]);

        try {
            $geom = Geo::bersihkan($data['geometri'], 'Polygon');
        } catch (InvalidArgumentException $e) {
            throw ValidationException::withMessages(['geometri' => $e->getMessage()]);
        }

        return [
            'nama' => $data['nama'],
            'tingkat' => $data['tingkat'],
            'wilayah' => $data['wilayah'],
            'sumber' => ($data['sumber'] ?? null) ?: 'Admin',
            'geometri' => $geom,
        ];
    }
}
