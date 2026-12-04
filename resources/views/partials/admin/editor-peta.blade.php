{{--
    Editor geometri di peta (tanpa pustaka tambahan).
    Variabel: $mode ('LineString'|'Polygon'), $nilai (string GeoJSON awal atau null)
    Isi <textarea name="geometri"> dapat diedit/ditempel manual (GeoJSON), peta ikut diperbarui.
--}}
<div class="full">
    <label class="lbl" for="geometri">
        {{ $mode === 'Polygon' ? 'Batas Zona (Polygon)' : 'Garis Jalur (LineString)' }}
    </label>
    <div class="editor-tools">
        <span>Klik peta untuk menambah titik{{ $mode === 'Polygon' ? ' sudut' : '' }} secara berurutan.</span>
        <button type="button" class="btn btn-ghost btn-sm" id="ed-undo">↶ Urungkan titik</button>
        <button type="button" class="btn btn-ghost btn-sm" id="ed-clear">Hapus semua titik</button>
        <span id="ed-info"></span>
    </div>
    <div id="ed-map" class="editor-map"></div>
    <textarea class="inp" id="geometri" name="geometri" rows="5" style="margin-top:12px;font-family:monospace;font-size:12px" spellcheck="false"
        placeholder='Atau tempel GeoJSON {{ $mode }}: {"type":"{{ $mode }}","coordinates":[...]} (urutan [longitude, latitude])'>{{ old('geometri', $nilai) }}</textarea>
    @error('geometri') <div class="err">{{ $message }}</div> @enderror
    <div class="hint">Format koordinat mengikuti GeoJSON: <b>[longitude, latitude]</b>. {{ $mode === 'Polygon' ? 'Cincin poligon ditutup otomatis.' : 'Panjang jalur dihitung otomatis saat disimpan.' }}</div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    var MODE = @json($mode);
    var map = L.map('ed-map').setView([-3.80, 102.27], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom: 19, attribution: '&copy; OpenStreetMap'}).addTo(map);
    var ta = document.getElementById('geometri');
    var info = document.getElementById('ed-info');
    var pts = [];            // [[lat,lng],...]
    var shape = null, dots = L.layerGroup().addTo(map);

    function fromText() {
        pts = [];
        var t = ta.value.trim();
        if (!t) return;
        try {
            var g = JSON.parse(t);
            if (g.type === 'FeatureCollection') g = (g.features[0] || {}).geometry || {};
            if (g.type === 'Feature') g = g.geometry || {};
            var c = g.coordinates || [];
            if (MODE === 'Polygon') c = c[0] || [];
            pts = c.map(function (p) { return [p[1], p[0]]; });
            if (MODE === 'Polygon' && pts.length > 1) {
                var a = pts[0], b = pts[pts.length - 1];
                if (a[0] === b[0] && a[1] === b[1]) pts.pop();
            }
        } catch (e) { pts = []; }
    }

    function toText() {
        if (!pts.length) { ta.value = ''; return; }
        var c = pts.map(function (p) { return [+p[1].toFixed(7), +p[0].toFixed(7)]; });
        if (MODE === 'Polygon') {
            if (c.length < 3) { ta.value = ''; return; }
            c.push(c[0]);
            ta.value = JSON.stringify({type: 'Polygon', coordinates: [c]});
        } else {
            if (c.length < 2) { ta.value = ''; return; }
            ta.value = JSON.stringify({type: 'LineString', coordinates: c});
        }
    }

    function km() {
        var t = 0;
        for (var i = 1; i < pts.length; i++) t += map.distance(pts[i - 1], pts[i]);
        return (t / 1000).toFixed(2);
    }

    function draw(fit) {
        if (shape) map.removeLayer(shape);
        dots.clearLayers();
        pts.forEach(function (p, i) {
            L.circleMarker(p, {radius: 5, color: '#fff', weight: 2, fillColor: i === 0 ? '#10b981' : '#2563eb', fillOpacity: 1}).addTo(dots);
        });
        if (pts.length > 1) {
            shape = MODE === 'Polygon'
                ? L.polygon(pts, {color: '#dc2626', weight: 2, fillOpacity: .25})
                : L.polyline(pts, {color: '#ef4444', weight: 5});
            shape.addTo(map);
            if (fit) map.fitBounds(shape.getBounds(), {padding: [30, 30]});
        }
        info.textContent = pts.length + ' titik' + (MODE === 'LineString' && pts.length > 1 ? ' · ' + km() + ' km' : '');
    }

    map.on('click', function (e) { pts.push([e.latlng.lat, e.latlng.lng]); toText(); draw(false); });
    document.getElementById('ed-undo').addEventListener('click', function () { pts.pop(); toText(); draw(false); });
    document.getElementById('ed-clear').addEventListener('click', function () { pts = []; toText(); draw(false); });
    ta.addEventListener('change', function () { fromText(); draw(true); });

    fromText(); draw(true);
    setTimeout(function () { map.invalidateSize(); }, 200);
})();
</script>
@endpush
