@php $zona = $zona ?? null; @endphp
<div class="grid2">
    <div class="full">
        <label class="lbl" for="nama">Nama Zona</label>
        <input class="inp" type="text" id="nama" name="nama" required maxlength="255" value="{{ old('nama', $zona?->nama) }}" placeholder="Contoh: Zona Pesisir Pantai Panjang">
        @error('nama') <div class="err">{{ $message }}</div> @enderror
    </div>
    <div>
        <label class="lbl" for="tingkat">Tingkat Bahaya</label>
        <select class="inp" id="tingkat" name="tingkat" required>
            @foreach (\App\Models\ZonaBahaya::TINGKAT as $t)
                <option value="{{ $t }}" @selected(old('tingkat', $zona?->tingkat ?? 'Sedang') === $t)>{{ $t }}</option>
            @endforeach
        </select>
        @error('tingkat') <div class="err">{{ $message }}</div> @enderror
    </div>
    <div>
        <label class="lbl" for="wilayah">Wilayah</label>
        <input class="inp" type="text" id="wilayah" name="wilayah" required maxlength="255" value="{{ old('wilayah', $zona?->wilayah) }}" placeholder="Contoh: Kec. Teluk Segara">
        @error('wilayah') <div class="err">{{ $message }}</div> @enderror
    </div>
    <div class="full">
        <label class="lbl" for="sumber">Sumber data</label>
        <input class="inp" type="text" id="sumber" name="sumber" maxlength="100" value="{{ old('sumber', $zona?->sumber ?? 'Admin') }}" placeholder="Admin / simulasi / BPBD / BMKG">
        <div class="hint">Isi "simulasi" bila belum resmi.</div>
    </div>
    @include('partials.admin.editor-peta', ['mode' => 'Polygon', 'nilai' => $zona ? json_encode($zona->geometri) : null])
</div>
<div class="form-actions">
    <button type="submit" class="btn">Simpan Data</button>
    <a href="{{ route('admin.zona.index') }}" class="btn btn-ghost">Batal</a>
</div>
