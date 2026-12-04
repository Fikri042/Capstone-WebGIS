
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - SIG Tsunami Bengkulu</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        :root { --navy:#f8fafc; --black:#dbeafe; --card:#ffffff; --card2:#f1f5f9; --line:#cbd5e1; --blue:#2b6cb0; --blue2:#3b82d6; --red:#e8223b; --muted:#64748b; --ok:#10b981; --warn:#f59e0b; }
        * { box-sizing:border-box; }
        html,body { margin:0; }
        body { background:var(--navy); color:#172033; font-family:Inter,Arial,Helvetica,sans-serif; min-height:100vh; }
        a { color:inherit; text-decoration:none; }

        .adm-nav { min-height:72px; background:var(--black); display:flex; align-items:center; justify-content:space-between; gap:20px; padding:12px 32px; flex-wrap:wrap; border-bottom:2px solid #93c5fd; }
        .adm-brand { display:flex; align-items:center; gap:12px; font-size:20px; font-weight:800; white-space:nowrap; }
        .adm-brand img { width:40px; height:30px; object-fit:contain; }
        .adm-links { display:flex; gap:26px; align-items:center; font-size:14px; font-weight:700; flex-wrap:wrap; }
        .adm-links a:hover { color:#1d4ed8; }
        .adm-links form { margin:0; }
        .adm-links button { background:var(--red); color:#fff; border:0; border-radius:6px; padding:8px 12px; font-weight:700; cursor:pointer; font-size:13px; }

        .adm-page { width:min(1280px,100%); margin:0 auto; padding:56px 40px 70px; }
        .adm-page h1 { font-size:40px; margin:0 0 14px; font-weight:800; }
        .adm-page .sub { font-size:18px; font-weight:700; margin:0 0 44px; color:#475569; }

        .adm-card { background:var(--card); border:1px solid #bfdbfe; border-radius:18px; padding:32px; }
        .adm-card-head { display:flex; justify-content:space-between; align-items:center; gap:14px; margin-bottom:26px; flex-wrap:wrap; }
        .adm-card-head h2 { margin:0; font-size:24px; }

        .btn { display:inline-flex; align-items:center; gap:8px; background:var(--blue); color:#fff; border:0; border-radius:8px; padding:11px 20px; font-size:15px; font-weight:700; cursor:pointer; font-family:inherit; }
        .btn:hover { background:var(--blue2); }
        .btn-red { background:var(--red); } .btn-red:hover { background:#f2445a; }
        .btn-ghost { background:var(--card2); border:1px solid var(--line); color:#172033; }
        .btn-ghost:hover { background:#e2e8f0; }
        .btn-sm { padding:7px 14px; font-size:13px; border-radius:6px; }

        .flash { border-radius:10px; padding:12px 16px; margin-bottom:22px; font-size:14px; }
        .flash.ok { background:rgba(16,185,129,.12); border:1px solid #10b981; color:#065f46; }
        .flash.err { background:rgba(232,34,59,.12); border:1px solid var(--red); color:#be123c; }
        .note { background:rgba(245,158,11,.1); border:1px solid rgba(245,158,11,.35); color:#92400e; border-radius:10px; padding:11px 15px; font-size:13px; margin-bottom:22px; line-height:1.5; }

        table.adm { width:100%; border-collapse:collapse; }
        table.adm th { text-align:left; padding:14px 12px; font-size:14px; border-bottom:1px solid var(--line); }
        table.adm td { padding:14px 12px; font-size:14px; border-bottom:1px solid var(--line); vertical-align:middle; }
        table.adm tr:hover td { background:rgba(37,99,235,.05); }
        .tbl-wrap { overflow-x:auto; }
        .tag { display:inline-block; padding:3px 10px; border-radius:6px; font-size:12px; font-weight:700; white-space:nowrap; color:#fff; }
        .tag.tes { background:#1d4ed8; } .tag.tea { background:#7e22ce; } .tag.kumpul { background:#079a77; }
        .tag.t-Tinggi { background:#dc2626; } .tag.t-Sedang { background:#ea580c; } .tag.t-Rendah { background:#ca8a04; color:#172033; }
        .src { font-size:11px; color:var(--muted); display:block; margin-top:3px; }
        .acts { display:flex; gap:8px; flex-wrap:wrap; }
        .empty { text-align:center; color:var(--muted); padding:44px 10px !important; }

        .pager { display:flex; justify-content:space-between; align-items:center; margin-top:26px; gap:12px; flex-wrap:wrap; color:var(--muted); font-weight:700; }
        .pager nav { display:flex; gap:10px; flex-wrap:wrap; }
        .pager a, .pager span.pg { background:var(--card2); border:1px solid var(--line); color:#172033; border-radius:6px; padding:9px 16px; font-size:14px; font-weight:700; }
        .pager span.cur { background:var(--blue); border-color:var(--blue); color:#fff; }
        .pager span.dis { opacity:.4; }

        .back { display:flex; justify-content:flex-end; margin-top:46px; }

        /* Formulir */
        .grid2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
        .full { grid-column:1/-1; }
        label.lbl { display:block; font-size:14px; font-weight:700; margin-bottom:8px; color:#172033; }
        .inp, select.inp, textarea.inp { width:100%; background:var(--card2); border:1px solid var(--line); border-radius:10px; padding:12px 14px; color:#172033; font-size:14px; font-family:inherit; }
        .inp:focus { outline:none; border-color:var(--blue2); }
        .hint { font-size:12px; color:var(--muted); margin-top:6px; line-height:1.5; }
        .err { color:#be123c; font-size:12px; margin-top:6px; }
        .form-actions { display:flex; gap:12px; margin-top:28px; flex-wrap:wrap; }
        .editor-map { height:420px; border-radius:12px; border:1px solid var(--line); overflow:hidden; }
        .editor-tools { display:flex; gap:8px; margin:10px 0; flex-wrap:wrap; align-items:center; font-size:13px; color:var(--muted); }
        .leaflet-container img.leaflet-tile { max-width:none !important; }
        .leaflet-container img { max-width:none !important; }

        /* Dashboard */
        .dash { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:60px 80px; }
        .dcard { background:#eaf3ff; border:1px solid #93c5fd; border-radius:18px; padding:40px; min-height:260px; display:flex; flex-direction:column; justify-content:space-between; gap:18px; }
        .dcard .top { display:flex; gap:20px; }
        .dcard .ico { width:64px; height:64px; background:#2b6cb0; border-radius:12px; display:grid; place-items:center; font-size:30px; flex:none; }
        .dcard h2 { margin:0 0 8px; font-size:30px; font-weight:800; }
        .dcard p { margin:0; font-size:20px; color:#475569; line-height:1.35; }
        .dcard .foot { display:flex; justify-content:space-between; align-items:flex-end; gap:12px; }
        .dcard .stat { font-size:14px; color:var(--muted); line-height:1.7; }
        .dcard .stat b { color:#172033; font-size:18px; }
        .dcard .go { background:var(--red); color:#fff; border-radius:10px; width:56px; height:56px; display:grid; place-items:center; font-size:26px; font-weight:800; }
        .dcard .go:hover { background:#f2445a; }

        /* Modal hapus */
        dialog.modal { background:var(--card); color:#172033; border:1px solid var(--line); border-radius:16px; padding:28px; width:min(460px,92vw); }
        dialog.modal::backdrop { background:rgba(2,6,18,.7); }
        dialog.modal h3 { margin:0 0 10px; font-size:20px; }
        dialog.modal p { color:#475569; font-size:14px; line-height:1.55; margin:0 0 14px; }

        @media (max-width:900px) {
            .adm-nav { padding:12px 16px; } .adm-links { gap:12px; font-size:12px; }
            .adm-page { padding:32px 16px 50px; } .adm-page h1 { font-size:28px; } .adm-page .sub { font-size:15px; margin-bottom:26px; }
            .dash { grid-template-columns:1fr; gap:22px; } .dcard { padding:24px; min-height:0; } .dcard h2 { font-size:22px; } .dcard p { font-size:15px; }
            .grid2 { grid-template-columns:1fr; } .adm-card { padding:20px; }
        }
    </style>
    @stack('head')
</head>
<body>

    <header class="adm-nav">
        <a class="adm-brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('Figma/logo-ombak.png') }}" alt="">
            <span>SIG TSUNAMI BENGKULU</span>
        </a>
        <nav class="adm-links" aria-label="Navigasi admin">
            <a href="{{ route('beranda') }}">BERANDA</a>
            <a href="{{ route('peta') }}">PETA INTERAKTIF</a>
            <a href="{{ route('data-evakuasi') }}">TITIK EVAKUASI</a>
            <a href="{{ route('panduan') }}">PANDUAN DARURAT</a>

            @auth
                <a href="{{ route('admin.dashboard') }}">DASHBOARD</a>

                <a href="{{ route('beranda') }}"
                   style="background:#2563eb;color:#fff;border-radius:6px;padding:8px 12px;">
                    LIHAT HALAMAN PUBLIK
                </a>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit">LOGOUT AKUN</button>
                </form>
            @endauth
        </nav>
    </header>

    <main class="adm-page">
        @if (session('success'))
            <div class="flash ok" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="flash err" role="alert">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <!-- MODAL HAPUS -->
    <dialog class="modal" id="dlg-hapus">
        <form method="POST" id="dlg-form">
            @csrf
            @method('DELETE')

            <h3>Hapus data?</h3>
            <p id="dlg-teks"></p>

            <div id="dlg-ketat" hidden>
                <p style="color:#92400e">
                    Data ini bersumber dari Ado Galo dan dilindungi.
                    Ketik <b>HAPUS</b> untuk melanjutkan.
                </p>

                <input class="inp"
                       type="text"
                       name="konfirmasi"
                       id="dlg-konfirmasi"
                       autocomplete="off"
                       placeholder="HAPUS">
            </div>

            <div class="form-actions" style="margin-top:18px">
                <button type="submit" class="btn btn-red">Ya, hapus</button>
                <button type="button" class="btn btn-ghost" id="dlg-batal">Batal</button>
            </div>
        </form>
    </dialog>

    <script>
        (function () {
            var dlg = document.getElementById('dlg-hapus');
            var form = document.getElementById('dlg-form');
            var ketat = document.getElementById('dlg-ketat');
            var input = document.getElementById('dlg-konfirmasi');

            document.querySelectorAll('[data-hapus]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    form.action = btn.dataset.hapus;
                    document.getElementById('dlg-teks').textContent =
                        'Anda akan menghapus "' + btn.dataset.nama +
                        '". Tindakan ini tidak dapat dibatalkan.';

                    var perlu = btn.dataset.ketat === '1';
                    ketat.hidden = !perlu;
                    input.required = perlu;
                    input.value = '';
                    dlg.showModal();
                });
            });

            document.getElementById('dlg-batal')
                .addEventListener('click', function () {
                    dlg.close();
                });
        })();
    </script>

    @stack('scripts')
</body>
</html>
