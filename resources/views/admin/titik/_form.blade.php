@php
    $titik = $titik ?? null;
    $jenis = old('jenis', $jenis ?? 'TES');
    $tetap = $editing ?? false;
@endphp

<div class="grid2">
    <div class="full">
        <label class="lbl" for="nama_lokasi">Nama Lokasi</label>
        <input class="inp" type="text" id="nama_lokasi" name="nama_lokasi" required maxlength="255"
               value="{{ old('nama_lokasi', $titik?->nama_lokasi) }}" placeholder="Contoh: Lapangan Merdeka, Kec. Teluk Segara">
        @error('nama_lokasi') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="lbl" for="jenis">Jenis</label>
        @if ($tetap)
            <input class="inp" type="text" value="{{ $jenis }}" disabled>
            <input type="hidden" name="jenis" id="jenis" value="{{ $jenis }}">
        @else
            <select class="inp" id="jenis" name="jenis" required>
                @foreach (\App\Http\Controllers\Admin\TitikEvakuasiController::JENIS as $j)
                    <option value="{{ $j }}" @selected($jenis === $j)>{{ $j === 'TES' ? 'TES (Tempat Evakuasi Sementara)' : ($j === 'TEA' ? 'TEA (Tempat Evakuasi Akhir)' : 'Titik Kumpul') }}</option>
                @endforeach
            </select>
        @endif
        @error('jenis') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="lbl" for="kapasitas">Kapasitas (jiwa) — boleh dikosongkan</label>
        <input class="inp" type="number" id="kapasitas" name="kapasitas" min="0" step="1"
               value="{{ old('kapasitas', $titik?->kapasitas) }}" placeholder="Kosongkan bila belum tersedia">
        @error('kapasitas') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="lbl" for="latitude">Latitude</label>
        <input class="inp" type="number" id="latitude" name="latitude" step="any" required min="-5.6" max="-2.2"
               value="{{ old('latitude', $titik?->latitude) }}" placeholder="-3.800000">
        @error('latitude') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="lbl" for="longitude">Longitude</label>
        <input class="inp" type="number" id="longitude" name="longitude" step="any" required min="101" max="103.9"
               value="{{ old('longitude', $titik?->longitude) }}" placeholder="102.300000">
        @error('longitude') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="full" id="wrap-status">
        <label class="lbl" for="status">Status (TES/TEA)</label>
        <select class="inp" id="status" name="status">
            @foreach (\App\Models\TitikEvakuasi::STATUS as $s)
                <option value="{{ $s }}" @selected(old('status', $titik->status ?? 'Siap Digunakan') === $s)>{{ $s }}</option>
            @endforeach
        </select>
        <div class="hint">Titik berstatus "Tidak Aktif" tidak dipakai sebagai tujuan evakuasi terdekat.</div>
        @error('status') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="full">
        <label class="lbl">Pilih lokasi di peta (klik untuk mengisi koordinat)</label>
        <div id="ed-map" class="editor-map" style="height:340px"></div>
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn">Simpan Data</button>
    <a href="{{ route('admin.titik.index') }}" class="btn btn-ghost">Batal</a>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    var lat = document.getElementById('latitude'), lng = document.getElementById('longitude');
    var jenis = document.getElementById('jenis'), wrap = document.getElementById('wrap-status');
    function toggle() { wrap.hidden = jenis.value === 'Titik Kumpul'; }
    jenis.addEventListener('change', toggle); toggle();

    var map = L.map('ed-map').setView([-3.80, 102.27], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom: 19, attribution: '&copy; OpenStreetMap'}).addTo(map);
    var marker = null;
    function put(la, lo, pan) {
        if (isNaN(la) || isNaN(lo)) return;
        if (!marker) marker = L.marker([la, lo]).addTo(map); else marker.setLatLng([la, lo]);
        if (pan) map.setView([la, lo], 15);
    }
    map.on('click', function (e) {
        lat.value = e.latlng.lat.toFixed(6); lng.value = e.latlng.lng.toFixed(6); put(e.latlng.lat, e.latlng.lng, false);
    });
    [lat, lng].forEach(function (el) { el.addEventListener('change', function () { put(parseFloat(lat.value), parseFloat(lng.value), true); }); });
    put(parseFloat(lat.value), parseFloat(lng.value), true);
    setTimeout(function () { map.invalidateSize(); }, 200);
})();
</script>
@endpush
