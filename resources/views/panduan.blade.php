
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Panduan Darurat - SIG Tsunami Bengkulu</title>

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
                color: #000000;
                font-family: Arial, Helvetica, sans-serif;
            }

            a {
                color: inherit;
                text-decoration: none;
            }

            .sig-nav {
                height: 72px;
                background: #dbeafe;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0 32px;
                gap: 20px;
                border-bottom: 2px solid #93c5fd;
            }

            .sig-brand {
                font-size: 20px;
                font-weight: 800;
                white-space: nowrap;
            }

            .sig-links {
                display: flex;
                gap: 30px;
                align-items: center;
                font-size: 14px;
                font-weight: 750;
            }

            .sig-links a:hover {
                color: #1d4ed8;
            }

            .sig-page {
                width: min(1440px, 100%);
                margin: auto;
                min-height: calc(100vh - 72px);
                padding: 36px 40px 42px;
            }

            /* KOTAK JUDUL UTAMA BIRU PASTEL */
            .sig-top {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                margin-bottom: 48px;
                background: #eff6ff;
                border: 1px solid #bfdbfe;
                border-radius: 10px;
                padding: 20px 24px;
            }

            .sig-top h1 {
                font-size: 32px;
                margin: 0 0 9px;
                color: #1d4ed8;
            }

            .sig-top p {
                font-size: 15px;
                margin: 0;
                color: #475569;
            }

            .sig-heading {
                display: flex;
                gap: 17px;
                align-items: center;
            }

            .sig-big-icon {
                font-size: 49px;
            }

            .sig-chat-anchor {
                width: 56px;
                height: 56px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                background: #267cde;
                font-size: 24px;
                cursor: pointer;
                border: 0;
                color: white;
            }

            .sig-grid {
                display: grid;
                grid-template-columns: 43% minmax(0,1fr);
                gap: 28px;
            }

            .sig-box {
                background: #ffffff;
                border: 1px solid #7c253c;
                border-radius: 12px;
                padding: 22px;
            }

            .sig-box h2 {
                margin: 0 0 25px;
                font-size: 25px;
            }

            .sig-buttons button {
                display: block;
                border: 0;
                color: white;
                font-weight: bold;
                font-size: 20px;
                padding: 14px;
                border-radius: 8px;
                width: min(100%,500px);
                margin: 0 0 28px;
                cursor: pointer;
                text-align: left;
            }

            .sig-map {
                background: #f8fafc;
                border: 1px solid #202c41;
                border-radius: 12px;
                min-height: 490px;
                overflow: hidden;
                position: relative;
            }

            #map {
                height: 490px;
                width: 100%;
                z-index: 1;
            }

            .sig-note {
                font-size: 12px;
                color: #000000;
                margin-top: 16px;
            }

            .sig-table-wrap {
                background: #ffffff;
                overflow: auto;
                border: 1px solid #284459;
                border-radius: 7px;
            }

            .sig-search {
                width: 100%;
                padding: 15px 18px;
                background: #f1f5f9;
                color: #000000;
                border: 1px solid #294663;
                border-radius: 9px;
                font-size: 16px;
                margin-bottom: 24px;
            }

            .sig-table {
                width: 100%;
                border-collapse: collapse;
                min-width: 750px;
            }

            .sig-table th,
            .sig-table td {
                border: 1px solid #34495e;
                padding: 13px;
                text-align: center;
                font-size: 14px;
            }

            .sig-table th {
                background: #ffffff;
            }

            .sig-table td {
                height: 55px;
            }

            .sig-tag {
                background: #079a77;
                padding: 5px 19px;
                border-radius: 8px;
                font-weight: bold;
            }

            .sig-action {
                padding: 7px 16px;
                background: #2867ed;
                border-radius: 6px;
            }

            .sig-pager {
                display: flex;
                justify-content: flex-end;
                gap: 8px;
                margin-top: 12px;
            }

            .sig-pager button {
                background: #e2e8f0;
                border: 1px solid #324159;
                color: #000000;
                border-radius: 4px;
                padding: 7px 12px;
                cursor: pointer;
            }

            .sig-pager .active {
                background: #db272b;
                color: #ffffff;
            }

            .sig-guide {
                display: grid;
                grid-template-columns: repeat(3,1fr);
                gap: 42px;
            }

            .sig-guide article {
                background: #ffffff;
                min-height: 580px;
                border: 4px solid #2879ec;
                padding: 32px 25px;
                border-radius: 10px;
            }

            .sig-guide article:nth-child(2) {
                border-color: #f9aa0b;
            }

            .sig-guide article:nth-child(3) {
                border-color: #e82733;
            }

            /* KOTAK JUDUL KETIGA KARTU */
            .sig-guide h2 {
                font-size: 22px;
                margin: 0 0 37px;
                padding: 14px 16px;
                border-radius: 8px;
                line-height: 1.4;
                font-weight: 700;
                border: 1px solid transparent;
            }

            /* KARTU 1 - BIRU PASTEL */
            .sig-guide article:nth-child(1) h2 {
                background: #eff6ff;
                border-color: #bfdbfe;
                color: #1d4ed8;
            }

            /* KARTU 2 - KUNING PASTEL */
            .sig-guide article:nth-child(2) h2 {
                background: #fffbeb;
                border-color: #fde68a;
                color: #92400e;
            }

            /* KARTU 3 - MERAH MUDA PASTEL */
            .sig-guide article:nth-child(3) h2 {
                background: #fff1f2;
                border-color: #fecdd3;
                color: #be123c;
            }

            .sig-guide p {
                font-size: 19px;
                line-height: 1.45;
                font-weight: 650;
                margin-bottom: 24px;
            }

            .sig-empty {
                color: #000000;
            }

            .sig-detail summary {
                cursor: pointer;
                font-weight: bold;
                margin: 15px 0;
            }

            .sig-detail {
                color: #000000;
                font-size: 14px;
            }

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

            @media (max-width:950px) {
                .sig-grid {
                    grid-template-columns: 1fr;
                }

                .sig-guide {
                    grid-template-columns: 1fr;
                    gap: 15px;
                }

                .sig-guide article {
                    min-height: auto;
                }

                .sig-links {
                    gap: 10px;
                    flex-wrap: wrap;
                    font-size: 11px;
                }

                .sig-nav {
                    height: auto;
                    min-height: 72px;
                    flex-wrap: wrap;
                    padding: 15px;
                }

                .sig-page {
                    padding: 25px 18px;
                }

                .sig-top {
                    margin-bottom: 24px;
                }

                .sig-top h1 {
                    font-size: 23px;
                }
            }
        </style>
    </head>

    <body>
        <nav class="sig-nav">
            <a class="sig-brand" href="{{ url('/') }}">
                🌊 SIG TSUNAMI BENGKULU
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

        <main class="sig-page">
            <div class="sig-top">
                <div class="sig-heading">
                    <span class="sig-big-icon">
                        ⚠️
                    </span>

                    <div>
                        <h1>
                            Panduan Tanggap Darurat Tsunami
                        </h1>

                        <p>
                            Prosedur evakuasi mandiri dan langkah mitigasi pengguna webGIS
                        </p>
                    </div>
                </div>
            </div>

            <div class="sig-guide">
                <article>
                    <h2>
                        🛡️ &nbsp; 1. Sebelum Bencana (Mitigasi)
                    </h2>

                    <p>
                        Kenali jalur evakuasi terdekat.
                    </p>

                    <p>
                        Siapkan tas siaga bencana (dokumen, P3K, logistik).
                    </p>

                    <p>
                        Ikuti sosialisasi mitigasi rutin.
                    </p>
                </article>

                <article>
                    <h2>
                        ⚠️ &nbsp; 2. Saat Terjadi Gempa &amp; Peringatan
                    </h2>

                    <p>
                        Lindungi kepala dan berlindung saat gempa bumi kuat.
                    </p>

                    <p>
                        Segera evakuasi mandiri ke tempat tinggi (TES/TEA) tanpa menunggu sirine jika merasakan guncangan lama.
                    </p>

                    <p>
                        Hindari pantai dan muara sungai.
                    </p>
                </article>

                <article>
                    <h2>
                        📞 &nbsp; 3. Nomor Kontak Darurat
                    </h2>

                    <p>
                        Hubungi BPBD atau layanan kedaruratan setempat melalui nomor resmi yang telah diverifikasi.
                    </p>

                    <p>
                        Darurat medis: 119
                    </p>

                    <p>
                        Polisi: 110
                    </p>
                </article>
            </div>
        </main>

        @include('partials.chatbot')
    </body>
</html>
