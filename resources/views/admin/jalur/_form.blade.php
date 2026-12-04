@php $jalur = $jalur ?? null; @endphp
<div class="grid2">
    <div class="full">
        <label class="lbl" for="nama">Nama Jalur</label>
        <input class="inp" type="text" id="nama" name="nama" required maxlength="255" value="{{ old('nama', $jalur?->nama) }}" placeholder="Contoh: Jalur Pantai Panjang menuju Bukit">
        @error('nama') <div class="err">{{ $message }}</div> @enderror
    </div>
    <div class="full">
        <label class="lbl" for="deskripsi">Deskripsi (opsional)</label>
        <textarea class="inp" id="deskripsi" name="deskripsi" rows="2" maxlength="2000">{{ old('deskripsi', $jalur?->deskripsi) }}</textarea>
        @error('deskripsi') <div class="err">{{ $message }}</div> @enderror
    </div>
    <div class="full">
        <label class="lbl" for="sumber">Sumber data</label>
        <input class="inp" type="text" id="sumber" name="sumber" maxlength="100" value="{{ old('sumber', $jalur?->sumber ?? 'Admin') }}" placeholder="Admin / simulasi / BPBD">
        <div class="hint">Isi "simulasi" bila belum resmi, agar peta membedakannya dari data terverifikasi.</div>
    </div>
    @include('partials.admin.editor-peta', ['mode' => 'LineString', 'nilai' => $jalur ? json_encode($jalur->geometri) : null])
</div>
<div class="form-actions">
    <button type="submit" class="btn">Simpan Data</button>
    <a href="{{ route('admin.jalur.index') }}" class="btn btn-ghost">Batal</a>
</div>
