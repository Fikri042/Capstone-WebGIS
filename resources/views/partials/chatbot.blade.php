
@auth
    <a href="{{ route('admin.dashboard') }}"
       style="position:fixed;top:76px;right:16px;z-index:1990;display:inline-block;background:#2563eb;color:white;padding:10px 14px;border-radius:8px;font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;text-decoration:none;box-shadow:0 4px 12px rgba(0,0,0,.35);">
        DASHBOARD ADMIN
    </a>
@endauth

<div id="cb-root" class="fixed right-4 bottom-4 z-[1100] font-sans">
    <div id="cb-panel"
         class="hidden mb-3 w-[22rem] max-w-[calc(100vw-2rem)] h-[32rem] max-h-[70vh] bg-white border border-blue-200 rounded-2xl shadow-2xl flex-col overflow-hidden"
         style="background:#ffffff !important;border-color:#bfdbfe !important;">

        <div class="bg-blue-100 border-b border-blue-200 px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center text-sm">🤖</span>
                <div>
                    <p class="text-sm font-semibold text-slate-900">Asisten Evakuasi</p>
                    <p class="text-[10px] text-slate-600">Informasi dan simulasi</p>
                </div>
            </div>
            <button id="cb-close" type="button"
                    class="text-slate-600 hover:text-blue-700"
                    aria-label="Tutup chatbot">✕</button>
        </div>

        <div id="cb-log"
             class="flex-1 min-h-0 overflow-y-auto p-4 space-y-3 text-xs leading-relaxed"
             aria-live="polite"></div>

        <button id="cb-keyword-toggle" type="button"
                class="w-full px-4 py-2 border-t border-blue-200 text-left text-xs font-semibold text-blue-800 hover:bg-blue-50 flex justify-between items-center"
                aria-expanded="false" aria-controls="cb-keyword-panel">
            <span id="cb-keyword-label">📚 Daftar keyword</span>
            <span id="cb-keyword-arrow" aria-hidden="true">▾</span>
        </button>

        <div id="cb-keyword-panel"
             class="hidden max-h-44 overflow-y-auto px-4 py-2 bg-blue-50 border-t border-blue-200 space-y-3"></div>

        <p class="px-4 py-2 text-[10px] text-slate-600 border-t border-blue-200">
            Data lokasi dan rute belum diverifikasi aman. Saat darurat, ikuti BMKG dan BPBD.
        </p>

        <div class="p-3 border-t border-blue-200 flex gap-2">
            <input id="cb-input" type="text" maxlength="500"
                   placeholder="Ketik pertanyaan Anda..." autocomplete="off"
                   class="flex-1 min-w-0 bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs text-slate-900 focus:outline-none focus:border-blue-500">
            <button id="cb-send" type="button"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 rounded-lg text-xs font-semibold">Kirim</button>
        </div>
    </div>

    <button id="cb-fab" type="button"
            class="ml-auto flex w-14 h-14 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-2xl items-center justify-center shadow-lg transition"
            aria-label="Buka chatbot">💬</button>
</div>

<script>
(() => {
    const $ = (id) => document.getElementById(id);
    const panel = $('cb-panel');
    const log = $('cb-log');
    const input = $('cb-input');
    const fab = $('cb-fab');
    const sendButton = $('cb-send');
    const keywordToggle = $('cb-keyword-toggle');
    const keywordPanel = $('cb-keyword-panel');
    const keywordArrow = $('cb-keyword-arrow');
    let busy = false;

    const topics = [
        {
            title: 'Tsunami',
            questions: [
                'Apa itu tsunami?',
                'Bagaimana tsunami terjadi?',
                'Apa penyebab tsunami?',
                'Apa tanda-tanda alami tsunami?',
                'Apa yang harus dilakukan jika air laut surut tiba-tiba?',
                'Apakah tsunami selalu didahului gempa?',
                'Mengapa wilayah pesisir berisiko tsunami?'
            ]
        },
        {
            title: 'Gempa dan Kesiapsiagaan',
            questions: [
                'Apa yang harus dilakukan saat gempa kuat?',
                'Apa yang harus dilakukan setelah gempa berhenti?',
                'Kapan harus segera menjauh dari pantai?',
                'Apa saja isi tas siaga bencana?',
                'Bagaimana membuat rencana evakuasi keluarga?',
                'Apa yang harus dilakukan setelah tsunami?'
            ]
        },
        {
            title: 'Titik dan Tempat Evakuasi',
            questions: [
                'Apa itu TES dan TEA?',
                'Apa perbedaan TES dan TEA?',
                'Apa itu titik kumpul atau shelter?',
                'Di mana lokasi titik evakuasi yang tersedia?',
                'Bagaimana mencari titik evakuasi terdekat?',
                'Apa yang harus diperhatikan saat memilih tujuan evakuasi?',
                'Apakah lokasi evakuasi di website sudah resmi?'
            ]
        },
        {
            title: 'Peta Interaktif dan Navigasi',
            questions: [
                'Bagaimana cara memakai peta interaktif?',
                'Bagaimana menggunakan tombol Gunakan Lokasi Saya?',
                'Bagaimana memilih titik awal secara manual?',
                'Bagaimana memilih tujuan evakuasi?',
                'Bagaimana cara menghitung rute evakuasi?',
                'Apa perbedaan lokasi awal dan lokasi tujuan?',
                'Apa fungsi tombol jalur evakuasi?',
                'Apa arti garis rute pada peta?',
                'Bagaimana mengubah moda perjalanan?',
                'Apa arti jarak dan waktu tempuh?',
                'Bagaimana membuka lokasi melalui Google Maps?'
            ]
        },
        {
            title: 'Zona Bahaya dan Sumber Data',
            questions: [
                'Apa itu zona rawan tsunami?',
                'Apa arti warna pada zona bahaya?',
                'Bagaimana menampilkan atau menyembunyikan layer peta?',
                'Dari mana sumber data titik kumpul?',
                'Apa maksud data simulasi?',
                'Apakah jalur evakuasi pada peta sudah pasti aman?',
                'Apakah chatbot memberikan peringatan tsunami secara langsung?'
            ]
        },
        {
            title: 'Halaman dan Fitur Website',
            questions: [
                'Apa fungsi website SIG Tsunami Bengkulu?',
                'Apa isi halaman Beranda?',
                'Apa fungsi halaman Peta Interaktif?',
                'Apa isi halaman Titik Evakuasi?',
                'Apa isi halaman Panduan Darurat?',
                'Apa fungsi chatbot ini?'
            ]
        },
        {
            title: 'Panduan dan Informasi Resmi',
            questions: [
                'Apa yang perlu disiapkan sebelum tsunami?',
                'Apa yang harus dilakukan saat ada ancaman tsunami?',
                'Kapan boleh kembali ke daerah pantai?',
                'Di mana mendapatkan informasi tsunami resmi?',
                'Apa peran BMKG dan BPBD saat bencana?'
            ]
        }
    ];

    function add(role, message) {
        const element = document.createElement('div');
        element.className = role === 'user'
            ? 'ml-auto max-w-[80%] bg-blue-600 text-white px-3 py-2 rounded-xl whitespace-pre-line'
            : 'max-w-[85%] bg-blue-50 text-slate-900 px-3 py-2 rounded-xl whitespace-pre-line';
        element.textContent = message;
        log.appendChild(element);
        log.scrollTop = log.scrollHeight;
        return element;
    }

    function showKeywords(open) {
        keywordPanel.classList.toggle('hidden', !open);
        keywordToggle.setAttribute('aria-expanded', String(open));
        keywordArrow.textContent = open ? '▴' : '▾';
    }

    function renderKeywords() {
        const count = topics.reduce((total, topic) => total + topic.questions.length, 0);
        $('cb-keyword-label').textContent = `📚 Daftar keyword (${count})`;

        topics.forEach((topic) => {
            const group = document.createElement('section');
            const heading = document.createElement('h3');
            heading.className = 'text-[11px] font-semibold text-slate-900 mb-2';
            heading.textContent = topic.title;
            group.appendChild(heading);

            const chips = document.createElement('div');
            chips.className = 'flex flex-wrap gap-1.5';

            topic.questions.forEach((question) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'cb-chip border border-blue-200 rounded-lg px-2 py-1.5 text-left text-[11px] text-slate-800 hover:bg-blue-100';
                button.textContent = question;
                button.addEventListener('click', () => {
                    showKeywords(false);
                    send(question);
                });
                chips.appendChild(button);
            });

            group.appendChild(chips);
            keywordPanel.appendChild(group);
        });
    }

    function toggle(open) {
        panel.classList.toggle('hidden', !open);
        panel.classList.toggle('flex', open);
        fab.textContent = open ? '✕' : '💬';
        fab.setAttribute('aria-label', open ? 'Tutup chatbot' : 'Buka chatbot');

        if (open) {
            if (!log.children.length) {
                add('bot', 'Halo! Saya Asisten Evakuasi Tsunami Bengkulu. Ada yang ingin Anda tanyakan?');
            }
            input.focus();
        }
    }

    async function send(message) {
        message = message.trim();
        if (!message || busy) return;

        input.value = '';
        add('user', message);

        if (/^(keyword|keywords|kata[ -]?kunci|daftar keyword|menu keyword|bantuan)$/i.test(message)) {
            showKeywords(true);
            add('bot', 'Daftar keyword sudah dibuka. Pilih salah satu pertanyaan untuk mengirimnya.');
            return;
        }

        showKeywords(false);
        busy = true;
        sendButton.disabled = true;
        const waitingMessage = add('bot', 'Mengetik...');

        try {
            const response = await fetch(@json(url('api/chatbot')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({message})
            });

            const data = await response.json();
            if (!response.ok || !data || typeof data.reply !== 'string') {
                throw new Error('Jawaban chatbot tidak tersedia');
            }

            waitingMessage.textContent = data.reply;
        } catch (error) {
            waitingMessage.textContent =
                'Maaf, chatbot sedang tidak dapat dihubungi. Coba lagi nanti. Untuk keadaan darurat, ikuti informasi resmi BMKG dan BPBD.';
        } finally {
            busy = false;
            sendButton.disabled = false;
            log.scrollTop = log.scrollHeight;
        }
    }

    renderKeywords();

    keywordToggle.addEventListener('click', () => {
        showKeywords(keywordPanel.classList.contains('hidden'));
    });

    fab.addEventListener('click', () => {
        toggle(panel.classList.contains('hidden'));
    });

    $('cb-close').addEventListener('click', () => toggle(false));
    sendButton.addEventListener('click', () => send(input.value));
    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') send(input.value);
    });
})();
</script>
