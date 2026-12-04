
@php
$jalanUtama = ['type' => 'FeatureCollection', 'features' => []]; $lokasiJalan = public_path('data/ruas_jalan.geojson'); if (is_readable($lokasiJalan)) { $handle = fopen($lokasiJalan, 'r');
if ($handle) { while (($baris = fgets($handle)) !== false) { if (!str_starts_with(ltrim($baris), '{"type":"Feature"')) { continue;
} if (!preg_match('/"highway":"(trunk|primary|secondary|tertiary)"/', $baris)) { continue; }
$f = json_decode(rtrim(trim($baris), ','), true); if (!is_array($f)) { continue; }
$g = $f['geometry'] ?? []; $lines = ($g['type'] ?? '') === 'LineString' ? [$g['coordinates']] : ((($g['type'] ?? '') === 'MultiLineString')
? ($g['coordinates'] ?? []) : []); $dalam = false; foreach ($lines as $line) {
foreach ($line as $p) { if ( isset($p[0], $p[1]) && $p[0] >= 102.17 &&
$p[0] <= 102.48 && $p[1] >= -4.03 && $p[1] <= -3.62 ) {
$dalam = true; break 2; } }
} if (!$dalam) { continue; }
$jalanUtama['features'][] = [ 'type' => 'Feature', 'geometry' => $g, 'properties' => [
'nama' => $f['properties']['name'] ?? 'Jalan umum', ], ]; }
fclose($handle); } }
@endphp
<!DOCTYPE html> <html lang="id"> <head>
<meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Peta Interaktif - SIG Tsunami Bengkulu</title>
<script src="https://cdn.tailwindcss.com"></script> <link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" >
<style>
:root{--navy:#f8fafc;--panel:#ffffff;--black:#ffffff;--line:#a82537;--blue:#257ee7;}
*{box-sizing:border-box;}
body{margin:0;background:var(--navy);color:#172033;font-family:Arial,Helvetica,sans-serif;}
a{color:inherit;text-decoration:none;}
.sig-nav{min-height:72px;background:#dbeafe;display:flex;align-items:center;justify-content:space-between;padding:15px 32px;gap:20px;border-bottom:2px solid #93c5fd;}
.sig-brand{font-size:20px;font-weight:800;white-space:nowrap;}
.sig-links{display:flex;gap:30px;align-items:center;font-size:14px;font-weight:750;}
.sig-links a:hover{color:#1d4ed8;}
.sig-page{max-width:1440px;width:100%;margin:auto;padding:36px 40px 42px;min-height:calc(100vh - 72px);}
.sig-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:35px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:20px 24px;}
.sig-top h1{font-size:32px;font-weight:bold;margin:0 0 9px;color:#1d4ed8;}
.sig-top p{font-size:15px;color:#475569;margin:0;}
.sig-grid{display:grid;grid-template-columns:43% minmax(0,1fr);gap:28px;align-items:stretch;}
.sig-box{background:#ffffff;border:1px solid #7c253c;border-radius:12px;padding:22px;min-width:0;}
.sig-box h2{font-size:25px;font-weight:bold;margin:0 0 25px;padding:14px 16px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;color:#1d4ed8;line-height:1.4;}
.sig-buttons button{display:block;width:100%;border:0;border-radius:8px;color:white;font-size:20px;font-weight:bold;padding:14px;text-align:left;margin-bottom:28px;cursor:pointer;}
.sig-buttons button:hover{filter:brightness(1.12);}
.sig-note{font-size:12px;color:#475569;margin-top:20px;line-height:1.6;}
.sig-detail{font-size:14px;color:#475569;}
.sig-detail summary{cursor:pointer;font-weight:bold;margin:15px 0;}
.sig-map{position:relative;background:#0a101b;border:1px solid #202c41;border-radius:12px;overflow:hidden;min-width:0;min-height:490px;}
#map{width:100%;height:100%;min-height:490px;position:relative;z-index:1;}
.leaflet-container{width:100%;height:100%;background:#0a101b;}
.leaflet-container img.leaflet-tile{max-width:none !important;max-height:none !important;}
.leaflet-container img{max-width:none !important;}
#cb-root{z-index:2000 !important;}
#cb-fab{background:#267ddd !important;}
#cb-panel{background:#0a1120 !important;border:1px solid #2a82e4 !important;}
#cb-panel #cb-send{background:#267ddd !important;}
.layer-btn{display:flex !important;align-items:center;justify-content:space-between;transition:opacity .15s,outline-color .15s;outline:3px solid transparent;font-size:19px !important;margin-bottom:16px !important;}
.layer-btn .chk{font-size:16px;}
.layer-btn[aria-pressed="false"]{opacity:.42;filter:grayscale(.4);}
.layer-btn[aria-pressed="true"]{outline-color:rgba(255,255,255,.35);}
.sig-sub{font-size:17px;font-weight:bold;margin:22px 0 10px;}
.sig-field{width:100%;padding:11px;background:#f1f5f9;color:#172033;border:1px solid #294663;border-radius:8px;margin-top:8px;font-size:14px;}
.sig-btn{background:#2875e1;color:#fff;padding:11px 16px;border-radius:6px;border:0;cursor:pointer;font-weight:bold;font-size:14px;}
.sig-btn:hover{background:#1d62c4;}
.sig-btn.alt{background:#0f766e;}
.sig-btn.alt:hover{background:#0d5f58;}
.sig-btn:disabled{opacity:.6;cursor:wait;}
.sig-row{display:flex;gap:10px;flex-wrap:wrap;margin-top:10px;}
.sig-status{margin-top:16px;border:1px solid #cbd5e1;border-radius:12px;padding:11px 14px;background:#ffffff;font-size:12.5px;line-height:1.55;}
.sig-status b.red{color:#ef4444;}
.hasil-item{border:1px solid #294663;background:#f1f5f9;border-radius:8px;padding:10px 12px;margin-top:8px;cursor:pointer;font-size:13px;}
.hasil-item:hover,.hasil-item.aktif{border-color:#38bdf8;background:#e2e8f0;}
.hasil-item .t{font-weight:bold;margin-bottom:3px;}
.hasil-item .m{color:#475569;font-size:12px;}
.zona-alert{border-radius:8px;padding:10px 12px;margin-top:12px;font-size:13px;line-height:1.5;}
.zona-alert.bahaya{background:rgba(220,38,38,.18);border:1px solid #dc2626;}
.zona-alert.aman{background:rgba(16,185,129,.15);border:1px solid #10b981;}
.leaflet-popup-content{font-size:13px;line-height:1.45;color:#111;}
.leaflet-popup-content .pbtn{background:#2875e1;color:#fff;border:0;border-radius:5px;padding:5px 9px;cursor:pointer;margin-top:6px;font-size:12px;}
.tag-sim{display:inline-block;background:#fde68a;color:#78350f;font-size:10px;font-weight:bold;border-radius:4px;padding:1px 6px;}
.tag-nyata{display:inline-block;background:#bbf7d0;color:#14532d;font-size:10px;font-weight:bold;border-radius:4px;padding:1px 6px;}
.sig-ab-info{margin-top:14px;padding:12px;border:1px solid #345371;background:#f1f5f9;border-radius:8px;font-size:12px;line-height:1.8;}
.sig-ab-key{display:inline-flex;justify-content:center;align-items:center;width:23px;height:23px;border:2px solid #fff;border-radius:50%;font-weight:bold;margin-right:4px;}
.sig-ab-key.a,.sig-map-pin.a{background:#2563eb;}
.sig-ab-key.b,.sig-map-pin.b{background:#16a34a;}
.sig-map-pin{width:32px;height:32px;border-radius:50%;border:3px solid white;display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:bold;color:white;box-shadow:0 2px 7px #0006;}
.sig-location-dot{width:20px;height:20px;background:#2684ed;border:4px solid white;border-radius:50%;box-shadow:0 0 0 6px #2684ed30,0 2px 6px #0005;}
.sig-destination-pin{width:27px;height:27px;background:#15803d;border:3px solid white;border-radius:50% 50% 50% 0;transform:rotate(-45deg);box-shadow:-2px 2px 6px #0005;}
.sig-destination-pin:after{content:"";display:block;width:9px;height:9px;background:white;border-radius:50%;margin:6px;}
.sig-map-label{background:#092138;color:white;font-size:12px;font-weight:bold;border:1px solid #8eb5cd;border-radius:5px;box-shadow:0 2px 6px #0004;}
.sig-map-label:before{border-top-color:#092138!important;}
.sig-map-legend{position:absolute;left:12px;bottom:12px;z-index:500;pointer-events:none;background:#fffffff0;color:#172033;border:1px solid #517294;border-radius:8px;padding:9px 12px;font-size:11px;line-height:1.7;}
#btn-jalur[aria-pressed="false"]{opacity:.78;filter:none;}
#status-rute,#stat-note{color:#92400e!important;}
.sig-box>p.sig-detail b[style*="#a5d8f5"]{color:#1d6687!important;}
@media (max-width:950px){.sig-grid{grid-template-columns:1fr;}
.sig-nav{flex-wrap:wrap;padding:15px;}
.sig-links{gap:12px;flex-wrap:wrap;font-size:12px;}
.sig-page{padding:25px 18px;}
.sig-top h1{font-size:24px;}
.sig-box h2{font-size:21px;}
.sig-buttons button{font-size:16px;}
.sig-map,#map{min-height:420px;}
}
</style></head> <body> <nav class="sig-nav">
<a class="sig-brand" href="{{ url('/') }}"> <img src="{{ asset('Figma/logo-ombak.png') }}"
alt="" style="width:40px;height:30px;object-fit:contain;display:inline-block;vertical-align:middle;margin-right:10px" >SIG TSUNAMI BENGKULU
</a> <div class="sig-links"> <a href="{{ url('/') }}">BERANDA</a>
<a href="{{ route('peta') }}">PETA INTERAKTIF</a> <a href="{{ route('data-evakuasi') }}">TITIK EVAKUASI</a> <a href="{{ route('panduan') }}">PANDUAN DARURAT</a>
</div> </nav> <main class="sig-page">
<div class="sig-top"> <div> <h1>Peta Sebaran Rute &amp; Zona Evakuasi</h1>
<p> Pemantauan titik rawan, jalur evakuasi utama, dan shelter terdekat
</p> </div> </div>
<div class="sig-grid"> <section class="sig-box"> <h2>🗺️ Layer Peta Aktif</h2>
<div class="sig-buttons"> <button type="button"
class="layer-btn" id="btn-jalur" aria-pressed="false"
style="background:#dc2626" > <span>Jaringan Jalan Bengkulu</span>
<span class="chk"></span> </button> <button
type="button" class="layer-btn" id="btn-shelter"
aria-pressed="true" style="background:#10b981" >
<span>Titik Kumpul/Shelter</span> <span class="chk">✓</span> </button>
<button type="button" class="layer-btn"
id="btn-zona" aria-pressed="true" style="background:#f59e0b"
> <span>Zona Rawan Dampak Tsunami</span> <span class="chk">✓</span>
</button> </div> <p
class="sig-detail" style="font-size:12px;line-height:1.6" >
Tombol ini menampilkan <b style="color:#a5d8f5">garis jalan umum berwarna biru keabu-abuan</b>. Garis jalur referensi merah tidak ditampilkan. Jalan umum bukan jalur evakuasi terverifikasi. Rute navigasi dihitung secara terpisah. </p> <div class="sig-sub">
🚨 Titik Evakuasi Terdekat </div> <div class="sig-detail">
Klik peta atau seret penanda untuk menentukan lokasi, atau gunakan lokasi Anda. Sistem memeriksa zona bahaya dan mencari tujuan
terdekat berdasarkan data jaringan jalan. </div> <div class="sig-row">
<button type="button" class="sig-btn alt"
id="btn-gps" > 📍 Gunakan Lokasi Saya
</button> <button type="button"
class="sig-btn" id="btn-terdekat" >
Cari Titik Evakuasi Terdekat </button> </div>
<div class="sig-ab-info" aria-live="polite"> <div> <span aria-hidden="true">🔵</span>
<b>Titik awal:</b> <span id="label-asal"> Posisi contoh, bukan GPS Anda.
</span> </div> <div>
<span aria-hidden="true">📍</span> <b>Tujuan:</b> <span id="label-tujuan">
Belum dipilih. </span> </div>
<div> 🔹 Jalan umum (biru keabu-abuan) · 🔵 Rute navigasi (simulasi) </div> <div
id="status-rute" style="color:#fcd34d" ></div>
</div> <label for="moda"
style="font-size:13px;display:block;margin-top:12px" > Moda perjalanan:
</label> <select id="moda"
class="sig-field" style="margin-top:6px" >
<option value="jalan_kaki"> Jalan kaki (± 4 km/jam) </option>
<option value="kendaraan"> Kendaraan (± 25 km/jam) </option>
</select> <div id="hasil-zona"></div> <div id="hasil-list"></div>
<details class="sig-detail"> <summary> Navigasi rute (pilih tujuan dan hitung rute)
</summary> <label for="select-destination"> Tujuan evakuasi:
</label> <select id="select-destination"
class="sig-field" > @forelse (collect($tujuan)->groupBy('jenis') as $jenis => $daftar)
<optgroup label="{{ $jenis }}"> @foreach ($daftar as $t) <option
value="{{ $t['kunci'] }}" data-jenis="{{ $t['jenis'] }}" data-id="{{ $t['id'] }}"
data-lat="{{ $t['lat'] }}" data-lng="{{ $t['lng'] }}" >
{{ $t['nama'] }} </option> @endforeach
</optgroup> @empty <option value="">
Belum ada tujuan di database </option> @endforelse
</select> <button id="btn-calculate"
type="button" class="sig-btn" style="margin-top:12px"
> Hitung Rute </button>
<div style="margin-top:12px"> Jarak: <span id="stat-distance">—</span>
| Waktu: <span id="stat-time">—</span>
</div> <div id="stat-note"
style="margin-top:6px;font-size:12px;color:#fcd34d" ></div> </details>
<div class="sig-status"> <b class="red">Status Data:</b> <span id="status-data">
memuat data… </span> </div>
<div class="sig-note"> Titik kumpul bersumber dari Ado Galo. Zona bahaya, jalur, dan TES/TEA
masih memerlukan verifikasi. Jangan jadikan data simulasi sebagai satu-satunya acuan saat keadaan darurat.
Ikuti informasi resmi BMKG dan BPBD. </div> </section>
<section class="sig-map"> <div id="map" aria-label="Peta interaktif"></div> <div class="sig-map-legend">
🔹 Jalan umum, bukan jalur evakuasi terverifikasi <br> 🔵 Lokasi Anda · 📍 Titik Evakuasi
<br> 🔵 Rute navigasi simulasi </div>
</section> </div> </main>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () { var API = { jalur: "{{ url('api/jalur-evakuasi') }}", zona: "{{ url('api/zona-bahaya') }}",
kumpul: "{{ url('api/titik-kumpul') }}", tesTea: "{{ url('api/tes-tea') }}", route: "{{ url('api/route') }}", terdekat: "{{ url('api/evakuasi-terdekat') }}"
}; var JALAN_UTAMA = @json($jalanUtama); var ICON_KUMPUL = "{{ asset('Figma/ikon-lokasi.png') }}"; var ICON_SHELTER = "{{ asset('Figma/ikon-shelter.png') }}";
var map = L.map('map', { zoomControl: false }).setView([-3.7925, 102.2608], 13); L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'
} ).addTo(map); L.control.zoom({ position: 'bottomright'
}).addTo(map); window.map = map; function refreshMapSize() { map.invalidateSize({pan: false});
} window.addEventListener('load', function () { requestAnimationFrame(function () { refreshMapSize();
setTimeout(refreshMapSize, 300); }); }); window.addEventListener('resize', refreshMapSize);
if (typeof ResizeObserver !== 'undefined') { new ResizeObserver(refreshMapSize) .observe(document.querySelector('.sig-map')); }
function el(tag, props, children) { var e = document.createElement(tag); Object.keys(props || {}).forEach(function (k) { if (k === 'text') {
e.textContent = props[k]; } else { e.setAttribute(k, props[k]); }
}); (children || []).forEach(function (c) { e.appendChild( typeof c === 'string'
? document.createTextNode(c) : c ); });
return e; } function sumberTag(sumber) { var sim = !sumber || /simulasi/i.test(sumber);
return el('span', { class: sim ? 'tag-sim' : 'tag-nyata', text: sim ? 'SIMULASI' : sumber });
} function fmtJarak(m) { return m >= 1000 ? (m / 1000).toFixed(2) + ' km'
: Math.round(m) + ' m'; } function getJSON(url) { return fetch(url, {
headers: { 'Accept': 'application/json' } }).then(function (r) {
if (!r.ok) { throw new Error('HTTP ' + r.status); } return r.json();
}); } var layers = { jalur: L.featureGroup(),
jalan: L.featureGroup(), zona: L.featureGroup().addTo(map), shelter: L.featureGroup().addTo(map) };
var markerByNama = {}; var markerByKey = {}; var shapeByKey = {}; L.geoJSON(JALAN_UTAMA, {
style: { color: '#4484a3', weight: 3.2, opacity: .86
}, bubblingMouseEvents: false, onEachFeature: function (f, l) { var nama = f.properties.nama || 'Jalan umum';
var popup = el('div', { text: nama + ' — jaringan jalan umum, bukan jalur evakuasi yang diverifikasi.' });
l.bindPopup(popup); } }).addTo(layers.jalan); function tulisStatusRute(teks) {
document.getElementById('status-rute') .textContent = teks; } function toggleLayer(name, btn) {
var on = btn.getAttribute('aria-pressed') === 'true'; if (on) { map.removeLayer(layers[name]);
} else { map.addLayer(layers[name]); } btn.setAttribute(
'aria-pressed', on ? 'false' : 'true' ); btn.querySelector('.chk').textContent =
on ? '' : '✓'; } function ensureLayerOn(name, btnId) { var btn = document.getElementById(btnId);
if (btn.getAttribute('aria-pressed') !== 'true') { toggleLayer(name, btn); } }
document.getElementById('btn-jalur') .addEventListener('click', function () { toggleLayer('jalan', this); if (map.hasLayer(layers.jalan)) {
tulisStatusRute('Jalan umum ditampilkan dengan garis biru keabu-abuan. Bukan jalur evakuasi terverifikasi.'); } else {
tulisStatusRute('Jaringan jalan umum disembunyikan. Rute navigasi tetap terpisah.'); }
}); document.getElementById('btn-shelter') .addEventListener('click', function () { toggleLayer('shelter', this);
}); document.getElementById('btn-zona') .addEventListener('click', function () { toggleLayer('zona', this);
}); var counts = { jalur: null, zona: null,
kumpul: null, tesTea: null }; function updateStatus() {
var s = document.getElementById('status-data'); function n(v, label) { return v === null ? label + ': …'
: v === 'x' ? label + ': gagal dimuat' : label + ': ' + v; }
s.textContent = [ n(JALAN_UTAMA.features.length, 'jalan umum'), n(counts.zona, 'zona'), n(counts.kumpul, 'titik kumpul'),
n(counts.tesTea, 'TES/TEA') ].join(' · '); } updateStatus();
function popupTitik(p, jenis, key, latlng) { var box = el('div'); box.appendChild( el('strong', {
text: p.nama_lokasi || p.nama }) ); box.appendChild(
el('div', { text: jenis + ' · Kapasitas: ' + (
p.kapasitas == null ? 'Belum tersedia' : p.kapasitas.toLocaleString('id-ID') + ' jiwa' )
}) ); var sumber = el('div'); sumber.appendChild(
document.createTextNode('Sumber: ') ); sumber.appendChild( sumberTag(p.sumber_data)
); box.appendChild(sumber); var btn = el('button', { type: 'button',
class: 'pbtn', text: 'Rute ke sini' }); btn.addEventListener('click', function () {
pilihTujuan(key); hitungRute(); }); box.appendChild(btn);
var a = el('a', { href: 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(
latlng[0] + ',' + latlng[1] ), target: '_blank', rel: 'noopener noreferrer',
text: ' Google Maps' }); box.appendChild(a); return box;
} var iconKumpul = L.icon({ iconUrl: ICON_KUMPUL, iconSize: [32, 40],
iconAnchor: [16, 39], popupAnchor: [0, -36] }); var iconShelter = L.icon({
iconUrl: ICON_SHELTER, iconSize: [34, 34], iconAnchor: [17, 33], popupAnchor: [0, -30]
}); var loads = []; loads.push( getJSON(API.kumpul).then(function (fc) {
fc.features.forEach(function (f) { var p = f.properties; var ll = [ f.geometry.coordinates[1],
f.geometry.coordinates[0] ]; var key = 'kumpul-' + p.id; var m = L.marker(ll, {
icon: iconKumpul }).addTo(layers.shelter); m.bindPopup(function () { return popupTitik(
p, 'Titik Kumpul', key, ll
); }); markerByKey[key] = m; markerByNama[p.nama_lokasi] = m;
}); counts.kumpul = fc.features.length; updateStatus(); }).catch(function () {
counts.kumpul = 'x'; updateStatus(); }) );
loads.push( getJSON(API.tesTea).then(function (fc) { fc.features.forEach(function (f) { var p = f.properties;
var ll = [ f.geometry.coordinates[1], f.geometry.coordinates[0] ];
var key = p.kategori.toLowerCase() + '-' + p.id; var m = L.marker(ll, { icon: iconShelter
}).addTo(layers.shelter); m.bindPopup(function () { return popupTitik( p,
p.kategori + ' (' + p.status + ')', key, ll );
}); markerByKey[key] = m; }); counts.tesTea = fc.features.length;
updateStatus(); }).catch(function () { counts.tesTea = 'x'; updateStatus();
}) ); loads.push( getJSON(API.zona).then(function (fc) {
fc.features.forEach(function (f) { var p = f.properties; var gl = L.geoJSON(f, { bubblingMouseEvents: false,
style: { color: p.warna, weight: 2, fillColor: p.warna,
fillOpacity: .28 } }); gl.eachLayer(function (l) {
var box = el('div'); box.appendChild( el('strong', { text: p.nama
}) ); box.appendChild( el('div', {
text: 'Tingkat bahaya: ' + p.tingkat })
); box.appendChild( el('div', { text: 'Wilayah: ' + p.wilayah
}) ); var sumber = el('div'); sumber.appendChild(
document.createTextNode('Sumber: ') ); sumber.appendChild( sumberTag(p.sumber_data)
); box.appendChild(sumber); l.bindPopup(box); l.addTo(layers.zona);
shapeByKey['zona-' + p.id] = l; }); }); counts.zona = fc.features.length;
updateStatus(); }).catch(function () { counts.zona = 'x'; updateStatus();
}) ); loads.push( getJSON(API.jalur).then(function (fc) {
fc.features.forEach(function (f) { shapeByKey['jalur-' + f.properties.id] = L.geoJSON(f); });
counts.jalur = fc.features.length; updateStatus();
}).catch(function () { counts.jalur = 'x'; updateStatus(); })
); var lokasi = { lat: -3.7925, lng: 102.2608
}; var asalDitentukan = false; var tujuanDipilihManual = false; var versiLokasi = 0;
var tokenRute = 0; var tokenTerdekat = 0; function ikonAB(huruf) { return L.divIcon({
className: '', html: huruf === 'A' ? '<div class="sig-location-dot"></div>' : '<div class="sig-destination-pin"></div>',
iconSize: huruf === 'A' ? [20,20] : [27,32], iconAnchor: huruf === 'A' ? [10,10] : [13,29]
}); } var userMarker = null; var routeLine = null; var routeCasing = null;
var destMarker = null;
function perbaruiLabel(){
if(userMarker){if(asalDitentukan && map.getZoom()>=15)userMarker.openTooltip();else userMarker.closeTooltip();}
if(destMarker){if(map.getZoom()>=15)destMarker.openTooltip();else destMarker.closeTooltip();}
}
map.on('zoomend',perbaruiLabel);
function bersihkanRute() { [ routeLine,
routeCasing, destMarker ].forEach(function (layer) { if (layer) {
map.removeLayer(layer); } }); routeLine = null;
routeCasing = null; destMarker = null; document.getElementById('label-tujuan') .textContent = 'Belum dipilih.';
document.getElementById('stat-distance') .textContent = '—'; document.getElementById('stat-time') .textContent = '—';
document.getElementById('stat-note') .textContent = ''; } function setLokasi(lat, lng, pan, sumber) {
lokasi = { lat: lat, lng: lng };
asalDitentukan = true; versiLokasi++; tokenRute++; tokenTerdekat++;
if(!userMarker){userMarker=L.marker([lat,lng],{draggable:true,icon:ikonAB('A'),title:'Titik awal'}).addTo(map)
.bindPopup('').bindTooltip('',{direction:'top',offset:[0,-12],className:'sig-map-label'});
userMarker.on('dragend',function(){var p=userMarker.getLatLng();setLokasi(p.lat,p.lng,false,'Pilihan manual');cariTerdekat();});}
userMarker.setLatLng([lat,lng]);
userMarker.setTooltipContent(sumber==='GPS'?'Lokasi Anda':'Titik Awal Pilihan');
userMarker.setPopupContent('Lokasi awal: '+sumber+' ('+lat.toFixed(5)+', '+lng.toFixed(5)+')');
document.getElementById('label-asal') .textContent =
sumber + ' (' + lat.toFixed(5) + ', ' +
lng.toFixed(5) + ')'; bersihkanRute(); document.getElementById('hasil-zona')
.textContent = ''; document.getElementById('hasil-list') .textContent = ''; if (pan) {
map.setView( [lat, lng], Math.max(map.getZoom(), 15) );
} perbaruiLabel(); }
map.on('click', function (e) { setLokasi( e.latlng.lat, e.latlng.lng,
false, 'Pilihan manual' ); cariTerdekat();
}); document.getElementById('btn-gps') .addEventListener('click', function () { var btn = this;
if (!navigator.geolocation) { alert( 'Peramban Anda tidak mendukung geolokasi.' );
return; } btn.disabled = true; navigator.geolocation.getCurrentPosition(
function (pos) { btn.disabled = false; setLokasi( pos.coords.latitude,
pos.coords.longitude, true, 'GPS' );
cariTerdekat(); }, function () { btn.disabled = false;
alert( 'Lokasi tidak dapat diakses. Izinkan akses lokasi ' + 'atau klik peta untuk memilih lokasi secara manual.' );
}, { enableHighAccuracy: true, timeout: 10000
} ); }); function gambarRute(rute, namaTujuan, dest) {
bersihkanRute(); var lurus = rute.tipe !== 'jaringan_jalan'; routeCasing = L.polyline(
rute.garis, { color: '#0b1730', weight: 9,
opacity: .8 } ).addTo(map); routeLine = L.polyline(
rute.garis, { color: '#38bdf8', weight: 5,
opacity: 1, dashArray: lurus ? '10,10' : null }
).addTo(map); if (dest) { destMarker = L.marker( dest,
{ icon: ikonAB('B'), title: 'Titik Evakuasi: ' + namaTujuan }
).addTo(map).bindPopup( 'Titik Evakuasi: ' + namaTujuan + ' (lokasi belum diverifikasi aman)'
).bindTooltip('Titik Evakuasi',{direction:'top',offset:[0,-29],className:'sig-map-label'}); } document.getElementById('label-tujuan') .textContent =
namaTujuan + ( lurus ? ' (garis lurus, bukan jalur jalan)'
: ' (rute jalan)' ); map.fitBounds( routeLine.getBounds(),
{ padding: [50, 50] } ); perbaruiLabel();
} function pilihTujuan(key) { tujuanDipilihManual = true; tokenTerdekat++;
var sel = document.getElementById( 'select-destination' ); for (var i = 0; i < sel.options.length; i++) {
if (sel.options[i].value === key) { sel.selectedIndex = i; break; }
} document.querySelector('details.sig-detail') .open = true; }
function hitungRute() { var sel = document.getElementById( 'select-destination' );
var opt = sel.options[sel.selectedIndex]; var note = document.getElementById('stat-note'); if (!asalDitentukan) { note.textContent =
'Pilih titik awal melalui GPS atau klik peta.'; return; } if (!opt || !opt.dataset.id) {
note.textContent = 'Tujuan belum tersedia.'; return; }
tujuanDipilihManual = true; tokenTerdekat++; var versi = versiLokasi; var token = ++tokenRute;
var btn = document.getElementById( 'btn-calculate' ); btn.disabled = true;
note.textContent = 'Menghitung rute…'; var q = new URLSearchParams({ from_lat: lokasi.lat, from_lng: lokasi.lng,
jenis: opt.dataset.jenis, id: opt.dataset.id, moda: document.getElementById('moda').value });
getJSON(API.route + '?' + q) .then(function (d) { if ( versi !== versiLokasi ||
token !== tokenRute ) { return; }
gambarRute( d.rute, d.tujuan.nama, [
d.tujuan.lat, d.tujuan.lng ] );
document.getElementById('stat-distance') .textContent = fmtJarak(d.rute.jarak_m); document.getElementById('stat-time')
.textContent = d.rute.waktu_menit + ' mnt'; note.textContent = d.rute.catatan ||
'Rute simulasi, belum diverifikasi aman.'; }) .catch(function () { if (
versi === versiLokasi && token === tokenRute ) { note.textContent =
'Rute tidak dapat dihitung. ' + 'Periksa lokasi atau koneksi.'; } })
.finally(function () { btn.disabled = false; }); }
document.getElementById('btn-calculate') .addEventListener('click', hitungRute); document.getElementById('select-destination') .addEventListener('change', function () {
tujuanDipilihManual = true; tokenTerdekat++; tokenRute++; bersihkanRute();
}); function cariTerdekat() { if (!asalDitentukan) { tulisStatusRute(
'Pilih titik awal dahulu. ' + 'Posisi contoh bukan GPS Anda.' ); return;
} tujuanDipilihManual = false; var versi = versiLokasi; var token = ++tokenTerdekat;
tokenRute++; bersihkanRute(); var btn = document.getElementById( 'btn-terdekat'
); var list = document.getElementById( 'hasil-list' );
var zona = document.getElementById( 'hasil-zona' ); btn.disabled = true;
list.textContent = 'Mencari titik evakuasi terdekat…'; zona.textContent = ''; var q = new URLSearchParams({
lat: lokasi.lat, lng: lokasi.lng, moda: document.getElementById('moda').value });
getJSON(API.terdekat + '?' + q) .then(function (d) { if ( versi !== versiLokasi ||
token !== tokenTerdekat ) { return; }
zona.textContent = ''; var a = el('div', { class: 'zona-alert ' +
( d.di_zona_bahaya ? 'bahaya' : 'aman'
) }); if (d.di_zona_bahaya) { a.textContent =
'⚠️ Titik awal termasuk zona bahaya simulasi: ' + (d.zona || []).map(function (z) { return z.nama + ' (' + z.tingkat + ')';
}).join('; ') + '. Ikuti arahan resmi.'; } else { a.textContent =
'Titik awal di luar zona bahaya yang tercatat ' + 'pada data simulasi. Ini bukan jaminan aman.'; } zona.appendChild(a);
list.textContent = ''; if (d.pesan) { list.appendChild( el('div', {
class: 'sig-note', text: d.pesan }) );
} if (!d.hasil || !d.hasil.length) { list.appendChild( el('div', {
class: 'sig-note', text: 'Tidak ada titik yang tersedia.' }) );
return; } d.hasil.forEach(function (h, i) { var t = h.tujuan;
var r = h.rute; var item = el( 'div', {
class: 'hasil-item' + (i === 0 ? ' aktif' : ''), tabindex: '0'
}, [ el('div', { class: 't',
text: (i + 1) + '. ' + t.nama
}), el('div', { class: 'm', text:
t.jenis + ' · ' + fmtJarak(r.jarak_m) + ' · ± ' +
r.waktu_menit + ' menit' + ( r.tipe === 'jaringan_jalan'
? '' : ' (garis lurus)' ) })
] ); function pilih() { if (
versi !== versiLokasi || token !== tokenTerdekat ) { return;
} list.querySelectorAll( '.hasil-item' ).forEach(function (x) {
x.classList.remove('aktif'); }); item.classList.add('aktif'); gambarRute(
r, t.nama, [ t.lat,
t.lng ] ); document.getElementById(
'stat-distance' ).textContent = fmtJarak(r.jarak_m); document.getElementById(
'stat-time' ).textContent = r.waktu_menit + ' mnt'; document.getElementById(
'stat-note' ).textContent = r.catatan || 'Rute simulasi; belum diverifikasi aman.';
pilihTujuanQuiet(t.kunci); } item.addEventListener( 'click',
pilih ); item.addEventListener( 'keydown',
function (e) { if (e.key === 'Enter') { pilih(); }
} ); list.appendChild(item); if (i === 0) {
pilih(); } }); })
.catch(function () { if ( versi === versiLokasi && token === tokenTerdekat
) { list.textContent = 'Gagal mencari titik terdekat. ' + 'Periksa lokasi atau koneksi.';
} }) .finally(function () { btn.disabled = false;
}); } function pilihTujuanQuiet(key) { var sel = document.getElementById(
'select-destination' ); for (var i = 0; i < sel.options.length; i++) { if (sel.options[i].value === key) {
sel.selectedIndex = i; break; } }
} document.getElementById('btn-terdekat') .addEventListener('click', cariTerdekat); document.getElementById('moda')
.addEventListener('change', function () { if (asalDitentukan) { if (tujuanDipilihManual) { hitungRute();
} else { cariTerdekat(); } }
}); function fokusDariUrl() { var qs = new URLSearchParams( window.location.search
); var kunci = qs.get('lihat'); var nama = qs.get('titik'); var m = null;
if (kunci && markerByKey[kunci]) { m = markerByKey[kunci]; } else if (nama && markerByNama[nama]) { m = markerByNama[nama];
} if (m) { ensureLayerOn( 'shelter',
'btn-shelter' ); refreshMapSize(); map.setView(
m.getLatLng(), 17 ); m.openPopup();
return; } if (kunci && shapeByKey[kunci]) { var l = shapeByKey[kunci];
if (kunci.indexOf('zona') === 0) { ensureLayerOn('zona','btn-zona'); }
else if (!map.hasLayer(layers.jalan)) { document.getElementById('btn-jalur').click(); }
refreshMapSize(); map.fitBounds(l.getBounds(),{padding:[50,50]});
if (kunci.indexOf('zona') === 0) l.openPopup(l.getBounds().getCenter());
else L.popup().setLatLng(l.getBounds().getCenter()).setContent('Lokasi jalur referensi tanpa garis merah. Jalan umum bukan jalur evakuasi terverifikasi.').openOn(map);
}
} Promise.all(loads).then(function () { setTimeout(fokusDariUrl, 150); });
})();
</script>@include('partials.chatbot') </body> </html>
