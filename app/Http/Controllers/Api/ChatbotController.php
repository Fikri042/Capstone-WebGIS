<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $question = trim($data['message']);
        $technicalAnswer = $this->jawabanIstilahTeknis($question);

        if ($technicalAnswer !== null) {
            return response()->json([
                'reply' => $technicalAnswer,
            ]);
        }

        $config = config('evakuasi.ollama', []);
        $url = rtrim((string) ($config['url'] ?? ''), '/');
        $model = trim((string) ($config['model'] ?? ''));
        $timeout = max(5, (int) ($config['timeout'] ?? 60));

        if ($url === '' || $model === '') {
            Log::warning('Konfigurasi Ollama belum lengkap');

            return response()->json([
                'reply' => 'Chatbot AI sedang tidak tersedia. Silakan coba lagi nanti.',
            ], 503);
        }

        $systemPrompt = <<<'PROMPT'
Kamu adalah asisten AI edukasi tsunami, gempa bumi, kesiapsiagaan, dan evakuasi. Jawab dalam bahasa Indonesia yang jelas, ringkas, dan mudah dipahami.

ATURAN UTAMA:
1. Buat setiap jawaban sendiri menggunakan pengetahuan model AI Ollama, bukan mengambil jawaban yang sudah disimpan.
2. Kamu tidak diberi akses ke database PostgreSQL, data geografis, dokumen, kode sumber, atau isi halaman website.
3. Jangan mengaku mengetahui isi website SIG Tsunami Bengkulu, rincian tombol, posisi GPS pengguna, atau data lokasi evakuasi yang belum diberikan pengguna.
4. Untuk pertanyaan tentang website tertentu, katakan bahwa kamu tidak dapat memeriksa isi website secara langsung; kamu boleh menjelaskan prinsip penggunaan peta atau aplikasi secara umum.
5. Jangan mengarang nama tempat, koordinat, jarak, waktu tempuh, kapasitas, kondisi jalan, atau status keselamatan lokasi.
6. Bila diminta menentukan lokasi evakuasi terdekat, jelaskan bahwa kamu tidak dapat menghitungnya tanpa data lokasi dan perhitungan peta yang terverifikasi.
7. Jangan menyatakan suatu jalur atau lokasi aman atau resmi tanpa verifikasi pihak berwenang.
8. Jangan mengaku sebagai BMKG, BPBD, atau petugas tanggap darurat. Kamu tidak memiliki pemantauan bencana secara langsung.
9. Bila informasi membutuhkan data mutakhir atau tidak diketahui, katakan keterbatasannya dan arahkan ke sumber resmi.
10. Jawab sesuai maksud pertanyaan dan hindari mengulang penjelasan yang tidak diminta.

EDUKASI KESELAMATAN:
Saat merasakan gempa kuat atau lama di wilayah pesisir, setelah guncangan berhenti segera menjauh dari pantai menuju dataran tinggi atau lokasi evakuasi yang diarahkan petugas melalui jalur yang aman. Jangan menunggu peringatan resmi apabila terdapat tanda alami tsunami yang kuat. Jangan kembali ke pantai sebelum ada arahan aman dari pihak berwenang.
Untuk informasi gempa dan tsunami terkini, rujuk BMKG. Untuk arahan evakuasi setempat, rujuk BPBD dan petugas berwenang.

BATASAN:
Jawaban ini adalah edukasi, bukan peringatan dini maupun kepastian keselamatan. Jangan mengklaim mengambil informasi dari database, halaman website, atau internet.
PROMPT;

        try {
            $response = Http::connectTimeout(3)
                ->timeout($timeout)
                ->acceptJson()
                ->post($url . '/api/chat', [
                    'model' => $model,
                    'stream' => false,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $systemPrompt,
                        ],
                        [
                            'role' => 'user',
                            'content' => $question,
                        ],
                    ],
                    'options' => [
                        'temperature' => 0.3,
                        'num_predict' => 350,
                    ],
                ]);

            if ($response->successful()) {
                $reply = $response->json('message.content');

                if (is_string($reply) && trim($reply) !== '') {
                    return response()->json([
                        'reply' => trim($reply),
                    ]);
                }
            }

            Log::warning('Ollama tidak memberikan respons valid', [
                'status' => $response->status(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Gagal terhubung ke Ollama', [
                'error' => $e->getMessage(),
            ]);
        }

        return response()->json([
            'reply' => 'AI Ollama sedang tidak dapat dihubungi. Silakan coba lagi setelah layanan tersedia.',
        ], 503);
    }

    private function jawabanIstilahTeknis(string $question): ?string
    {
        $normalized = strtolower(trim($question));
        $normalized = preg_replace('/[?.!,;:]+/u', '', $normalized);
        $normalized = preg_replace('/\s+/u', ' ', $normalized);

        $both = [
            'tes dan tea',
            'apa itu tes dan tea',
            'apa perbedaan tes dan tea',
            'perbedaan tes dan tea',
            'beda tes dan tea',
            'jelaskan tes dan tea',
            'apa arti tes dan tea',
            'apa kepanjangan tes dan tea',
        ];

        $tes = [
            'tes',
            'apa itu tes',
            'apa arti tes',
            'arti tes',
            'kepanjangan tes',
            'apa kepanjangan tes',
            'apa pengertian tes',
        ];

        $tea = [
            'tea',
            'apa itu tea',
            'apa arti tea',
            'arti tea',
            'kepanjangan tea',
            'apa kepanjangan tea',
            'apa pengertian tea',
        ];

        if (in_array($normalized, $both, true)) {
            return 'TES adalah Tempat Evakuasi Sementara, yaitu tujuan evakuasi sementara. TEA adalah Tempat Evakuasi Akhir, yaitu tujuan evakuasi lanjutan sesuai perencanaan. Suatu lokasi tetap harus diverifikasi sebelum dianggap aman.';
        }

        if (in_array($normalized, $tes, true)) {
            return 'TES adalah Tempat Evakuasi Sementara. Kelayakan dan keamanan lokasi harus diverifikasi oleh pihak berwenang.';
        }

        if (in_array($normalized, $tea, true)) {
            return 'TEA adalah Tempat Evakuasi Akhir. Kelayakan dan keamanan lokasi harus diverifikasi oleh pihak berwenang.';
        }

        return null;
    }
}
