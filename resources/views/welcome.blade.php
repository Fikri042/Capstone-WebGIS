<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIG Tsunami Bengkulu — Beranda</title>
    <!-- Tailwind dipakai oleh widget chatbot yang sudah ada -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root { --navy:#f8fafc; --panel:#ffffff; --red:#dc2626; --text:#172033; }
        * { box-sizing:border-box; }
        html, body { margin:0; min-height:100%; }
        body { font-family:Arial,Helvetica,sans-serif; background:var(--navy); color:var(--text); }
        .topbar { background:#dbeafe; min-height:58px; display:flex; align-items:center; justify-content:space-between; gap:24px; padding:10px 28px; border-bottom:2px solid #93c5fd; }
        .brand { display:flex; align-items:center; gap:10px; text-decoration:none; color:#172033; font-size:16px; font-weight:800; white-space:nowrap; }
        .brand img { width:28px; height:24px; object-fit:contain; }
        .nav { display:flex; align-items:center; gap:22px; flex-wrap:wrap; }
        .nav a { color:#172033; text-decoration:none; font-size:13px; font-weight:700; white-space:nowrap; }
        .nav a:hover,.nav a:focus-visible { color:#1d4ed8; }
        .hero { display:grid; grid-template-columns:40% 60%; min-height:380px; height:min(48vh,440px); border-bottom:2px solid #681c27; }
        .hero-copy { display:flex; flex-direction:column; align-items:flex-start; justify-content:flex-start; padding:48px 5vw 35px 5vw; }
        .hero-copy h1 { font-size:clamp(24px,2.25vw,34px); line-height:1.16; margin:0 0 22px; font-weight:800; }
        .hero-copy h1 em { font-style:normal; color:#ff315a; }
        .cta { background:#e42632; padding:13px 19px; border-radius:7px; font-weight:700; font-size:14px; color:#fff; text-decoration:none; }
        .cta:hover { background:#f0444c; }
        .hero-photo { position:relative; background-image:linear-gradient(rgba(4,10,26,.57),rgba(4,10,26,.57)),url('{{ asset('Figma/pantai-bengkulu.jpg') }}'); background-size:cover; background-position:center; }
        .cards { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:24px; padding:24px 28px 24px; }
        .card { display:block; min-height:174px; border:1.5px solid #8a1d36; border-radius:9px; padding:14px; background:#ffffff; text-decoration:none; color:#172033; transition:border-color .15s,transform .15s; }
        .card:hover { border-color:#f84a64; transform:translateY(-2px); }
        .card img { width:27px; height:31px; object-fit:contain; display:block; margin-bottom:8px; }
        .card h2 { font-size:15px; margin:0 0 8px; font-weight:800; }
        .card p { font-size:12px; line-height:1.4; margin:0; color:#475569; }
        .meta { color:#64748b; font-size:11px; text-align:center; padding:0 12px 18px; }
        @media (max-width:900px) { .topbar {padding:14px 20px; flex-wrap:wrap;} .nav {gap:14px;} .hero {grid-template-columns:1fr;height:auto;} .hero-copy {padding:52px 28px;} .hero-photo {min-height:250px;} .cards {grid-template-columns:1fr; padding:20px; gap:16px;} .card {min-height:160px;} }
        @media (min-width:901px) and (max-height:850px) { .hero { min-height:320px; height:43vh; } .hero-copy {padding-top:40px;} .cards {padding-top:18px;padding-bottom:18px;} .card {min-height:145px;} }
        @media (max-width:600px) { .topbar {padding:12px 14px;gap:12px;} .brand {font-size:13px;} .nav {gap:10px;} .nav a {font-size:10px;} .hero-copy {padding:34px 22px;} .hero-copy h1 {font-size:25px;} }
    </style>
</head>
<body>
    <header class="topbar">
        <a href="{{ route('beranda') }}" class="brand">
            <img src="{{ asset('Figma/logo-ombak.png') }}" alt="Ikon ombak">
            <span>SIG TSUNAMI BENGKULU</span>
        </a>
        <nav class="nav" aria-label="Navigasi publik">
            <a href="{{ route('beranda') }}">BERANDA</a>
            <a href="{{ route('peta') }}">PETA INTERAKTIF</a>
            <a href="{{ route('data-evakuasi') }}">TITIK EVAKUASI</a>
            <a href="{{ route('panduan') }}">PANDUAN DARURAT</a>
            @if (!empty($adminMode))
                @auth
                    <a href="{{ route('admin.dashboard') }}">DASHBOARD ADMIN</a>
                    <form method="POST" action="{{ route('admin.logout') }}">@csrf <button type="submit" style="background:#dc2626;color:#fff;border:0;border-radius:5px;padding:7px 10px;cursor:pointer;">KELUAR</button></form>
                @else
                    <a href="{{ route('admin.login') }}">LOGIN ADMIN</a>
                @endauth
            @endif
        </nav>
    </header>
    <main>
        <section class="hero" aria-label="Selamat datang">
            <div class="hero-copy">
                <h1>Sistem Informasi Geografis<br><em>Jalur Evakuasi Tsunami</em><br>Pesisir Bengkulu</h1>
                <a class="cta" href="{{ route('peta') }}">Buka Peta Interaktif</a>
            </div>
            <div class="hero-photo" role="img" aria-label="Foto pesisir Bengkulu dari desain Figma"></div>
        </section>
        <section class="cards" aria-label="Fitur utama">
            <a class="card" href="{{ route('peta') }}">
                <img src="{{ asset('Figma/ikon-lokasi.png') }}" alt="">
                <h2>Peta Rute Tercepat</h2>
                <p>Navigasi visual berbasis webGIS untuk menemukan jalur evakuasi dan tercepat menuju titik evakuasi.</p>
            </a>
            <a class="card" href="{{ route('data-evakuasi') }}">
                <img src="{{ asset('Figma/ikon-shelter.png') }}" alt="">
                <h2>Database Titik Evakuasi</h2>
                <p>Direktori lengkap Titik Evakuasi Sementara (TES) dan Titik Evakuasi Akhir (TEA) beserta kapasitas tampungnya.</p>
            </a>
            <a class="card" href="{{ route('panduan') }}">
                <img src="{{ asset('Figma/ikon-peringatan.png') }}" alt="">
                <h2>Panduan Tanggap Darurat</h2>
                <p>Instruksi langkah demi langkah sebelum, saat dan setelah ancaman tsunami.</p>
            </a>
        </section>
    </main>
    
    @include('partials.chatbot')
</body>
</html>
