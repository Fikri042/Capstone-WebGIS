
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>Data Evakuasi - SIG Tsunami Bengkulu</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --navy: #f8fafc;
            --panel: #ffffff;
            --black: #ffffff;
            --line: #a82537;
            --blue: #257ee7;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--navy);
            color: #172033;
            font-family: Arial, Helvetica, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .sig-nav {
            min-height: 64px;
            background: #dbeafe;
            border-bottom: 2px solid #93c5fd;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 32px;
            gap: 20px;
        }

        .sig-brand {
            font-size: 19px;
            font-weight: 800;
            white-space: nowrap;
        }

        .sig-links {
            display: flex;
            gap: 25px;
            align-items: center;
            font-size: 13px;
            font-weight: 750;
        }

        .sig-links a:hover {
            color: #1d4ed8;
        }

        .sig-page {
            width: min(1440px, 100%);
            margin: auto;
            min-height: calc(100vh - 64px);
            padding: 22px 35px 24px;
        }

        .sig-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
            padding: 18px 22px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
        }

        .sig-top h1 {
            font-size: 25px;
            margin: 0 0 7px;
            font-weight: bold;
            color: #1d4ed8;
        }

        .sig-top p {
            font-size: 13px;
            margin: 0;
            color: #475569;
        }

        .sig-heading {
            display: flex;
            gap: 14px;
            align-items: center;
        }

        .sig-big-icon {
            font-size: 36px;
        }

        .sig-search {
            width: 100%;
            padding: 11px 15px;
            background: #f1f5f9;
            color: #172033;
            border: 1px solid #294663;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 14px;
            outline: none;
        }

        .sig-search:focus {
            border-color: #398de9;
        }

        .sig-search::placeholder {
            color: #64748b;
        }

        .sig-table-wrap {
            background: #ffffff;
            overflow-x: auto;
            border: 1px solid #284459;
            border-radius: 7px;
        }

        .sig-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
        }

        .sig-table th,
        .sig-table td {
            border: 1px solid #34495e;
            padding: 7px 9px;
            text-align: center;
            font-size: 12px;
            line-height: 1.35;
        }

        .sig-table th {
            background: #ffffff;
            height: 39px;
            font-weight: bold;
        }

        .sig-table td {
            height: 40px;
        }

        .sig-table th:first-child,
        .sig-table td:first-child {
            width: 48px;
        }

        .sig-table th:nth-child(2) {
            width: 38%;
        }

        .sig-table th:nth-child(3) {
            width: 14%;
        }

        .sig-table th:nth-child(4) {
            width: 15%;
        }

        .sig-table th:nth-child(5) {
            width: 20%;
        }

        .sig-table th:last-child {
            width: 13%;
        }

        .sig-tag {
            display: inline-block;
            background: #079a77;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
            color: #ffffff;
        }

        .sig-action {
            display: inline-block;
            padding: 6px 10px;
            background: #2867ed;
            border-radius: 5px;
            font-size: 11px;
            white-space: nowrap;
            color: #ffffff;
        }

        .sig-action:hover {
            background: #1d55c8;
        }

        .sig-pager {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 7px;
            margin-top: 9px;
        }

        .sig-pager button {
            background: #e2e8f0;
            border: 1px solid #324159;
            color: #172033;
            border-radius: 4px;
            padding: 6px 10px;
            font-size: 12px;
            cursor: pointer;
        }

        .sig-pager .active {
            background: #db272b;
            color: #ffffff;
        }

        .sig-empty {
            color: #475569;
        }

        .titik-row[hidden] {
            display: none;
        }

        /* CHATBOT OLLAMA */
        #cb-root {
            z-index: 2000 !important;
        }

        #cb-fab {
            background: #267ddd !important;
        }

        #cb-panel {
            background: #0a1120 !important;
            border: 1px solid #2a82e4 !important;
        }

        #cb-panel #cb-send {
            background: #267ddd !important;
        }

        /* RESPONSIVE */
        @media (max-width: 950px) {
            .sig-nav {
                flex-wrap: wrap;
                padding: 13px 16px;
            }

            .sig-links {
                gap: 12px;
                flex-wrap: wrap;
                font-size: 11px;
            }

            .sig-page {
                padding: 22px 15px;
            }

            .sig-top {
                margin-bottom: 20px;
            }

            .sig-top h1 {
                font-size: 21px;
            }

            .sig-top p {
                font-size: 12px;
            }

            .sig-big-icon {
                font-size: 30px;
            }

            .sig-table th,
            .sig-table td {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="sig-nav">

        <a class="sig-brand" href="{{ url('/') }}">
            <img src="{{ asset('Figma/logo-ombak.png') }}" alt="" style="width:36px;height:27px;object-fit:contain;display:inline-block;vertical-align:middle;margin-right:8px">SIG TSUNAMI BENGKULU
        </a>

        <div class="sig-links">
            <a href="{{ url('/') }}">
                BERANDA
            </a>

            <a href="{{ route('peta') }}">
                PETA INTERAKTIF
            </a>

            <a href="{{ route('data-evakuasi') }}">
                TITIK EVAKUASI
            </a>

            <a href="{{ route('panduan') }}">
                PANDUAN DARURAT
            </a>
        </div>

    </nav>

    <!-- HALAMAN DATA EVAKUASI -->
    <main class="sig-page">

        <!-- JUDUL -->
        <div class="sig-top">

            <div class="sig-heading">

                <!-- IKON LOKASI ASLI FIGMA -->
                <span class="sig-big-icon">
                    <img
                        src="{{ asset('Figma/ikon-lokasi.png') }}"
                        alt="Ikon Lokasi"
                        style="width:36px;height:36px;object-fit:contain;display:block;"
                    >
                </span>

                <div>
                    <h1>
                        Daftar Titik Evakuasi dan Titik Kumpul Bengkulu
                    </h1>

                    <p>
                        Direktori titik evakuasi dan titik kumpul
                        berdasarkan data yang tersedia
                    </p>
                </div>

            </div>

        </div>

        <!-- PENCARIAN -->
        <label
            for="filter-titik"
            style="display:none"
        >
            Cari lokasi
        </label>

        <input
            id="filter-titik"
            class="sig-search"
            type="search"
            placeholder="🔎 Cari nama lokasi..."
            oninput="filterRows()"
        >

        <!-- TABEL DATA -->
        <div class="sig-table-wrap">

            <table class="sig-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama lokasi</th>
                        <th>Jenis</th>
                        <th>Kapasitas tampung</th>
                        <th>Koordinat (Lat, Lng)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="titik-body">

                    @forelse($titik as $t)

                        <tr class="titik-row">

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $t->nama_lokasi }}
                            </td>

                            <td>
                                <span class="sig-tag" style="background:{{ ['TES' => '#1d4ed8', 'TEA' => '#7e22ce', 'Titik Kumpul' => '#079a77'][$t->kategori] ?? '#079a77' }}">
                                    {{ $t->kategori }}
                                </span>
                            </td>

                            <td>
                                @if($t->kapasitas === null)
                                    Belum tersedia
                                @else
                                    {{ number_format($t->kapasitas, 0, ',', '.') }} jiwa
                                @endif
                            </td>

                            <td>
                                {{ ($t->latitude ?? null) !== null && ($t->longitude ?? null) !== null
                                    ? $t->latitude . ', ' . $t->longitude
                                    : '—'
                                }}
                            </td>

                            <td>

                                <a
                                    class="sig-action"
                                    href="{{ route('peta', ['lihat' => $t->kunci]) }}"
                                >
                                    {{ $t->kategori === 'Titik Kumpul' ? 'Lihat lokasi' : 'Lihat di peta' }}
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr class="sig-empty">
                            <td colspan="6">
                                Belum ada data titik evakuasi atau
                                titik kumpul tersimpan di database.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        <div class="sig-pager">

            <span
                id="page-info"
                style="
                    margin-right:auto;
                    color:#475569;
                    font-size:12px;
                "
            ></span>

            <button
                type="button"
                onclick="changePage(-1)"
                aria-label="Halaman sebelumnya"
            >
                ‹
            </button>

            <button
                class="active"
                id="page-indicator"
                type="button"
                aria-label="Halaman saat ini"
            >
                1
            </button>

            <button
                type="button"
                onclick="changePage(1)"
                aria-label="Halaman berikutnya"
            >
                ›
            </button>

        </div>

    </main>

    <!-- PENCARIAN DAN PAGINATION -->
    <script>
        let currentPage = 1;

        function filterRows() {
            currentPage = 1;
            renderRows();
        }

        function changePage(d) {
            const rows = [
                ...document.querySelectorAll('.titik-row')
            ].filter(function (r) {
                return r.textContent
                    .toLowerCase()
                    .includes(
                        document.getElementById('filter-titik')
                            .value.toLowerCase()
                    );
            });

            const totalPages = Math.max(
                1,
                Math.ceil(rows.length / 8)
            );

            currentPage = Math.max(
                1,
                Math.min(totalPages, currentPage + d)
            );

            renderRows();
        }

        function renderRows() {
            const q = document
                .getElementById('filter-titik')
                .value
                .toLowerCase();

            const all = [
                ...document.querySelectorAll('.titik-row')
            ];

            const found = all.filter(function (r) {
                return r.textContent.toLowerCase().includes(q);
            });

            const pages = Math.max(
                1,
                Math.ceil(found.length / 8)
            );

            currentPage = Math.min(
                currentPage,
                pages
            );

            all.forEach(function (r) {
                r.hidden = true;
            });

            found
                .slice(
                    (currentPage - 1) * 8,
                    currentPage * 8
                )
                .forEach(function (r) {
                    r.hidden = false;
                });

            document.getElementById(
                'page-indicator'
            ).textContent = currentPage;

            document.getElementById(
                'page-info'
            ).textContent = found.length
                ? `Menampilkan ${(currentPage - 1) * 8 + 1} - ${Math.min(currentPage * 8, found.length)} dari ${found.length} data`
                : '0 data';
        }

        document.addEventListener(
            'DOMContentLoaded',
            renderRows
        );
    </script>

    <!-- CHATBOT OLLAMA -->
    @include('partials.chatbot')

</body>
</html>
