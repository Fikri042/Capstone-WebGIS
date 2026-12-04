<?php

namespace Tests\Feature;

use App\Models\JalurEvakuasi;
use App\Models\TitikEvakuasi;
use App\Models\TitikKumpul;
use App\Models\User;
use App\Models\ZonaBahaya;
use App\Services\RoadRouter;
use App\Support\Geo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SigEvakuasiTest extends TestCase
{
    use RefreshDatabase;

    private string $grafUji;

    protected function setUp(): void
    {
        parent::setUp();

        $this->grafUji = sys_get_temp_dir().'/graf_uji_'.uniqid().'.bin';

        config([
            'evakuasi.graf_jalan' => $this->grafUji,
            'evakuasi.ollama.url' => 'http://127.0.0.1:11434',
            'evakuasi.ollama.model' => 'qwen2.5:1.5b',
        ]);
    }

    protected function tearDown(): void
    {
        @unlink($this->grafUji);
        parent::tearDown();
    }

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'rahasia123',
        ]);
    }

    private function buatGraf(): void
    {
        $nodes = [
            [-3.80, 102.26],
            [-3.80, 102.27],
            [-3.80, 102.28],
            [-3.79, 102.27],
        ];

        $edges = [[0, 1], [1, 2], [1, 3]];
        $adj = array_fill(0, 4, []);

        foreach ($edges as [$a, $b]) {
            $d = (int) round(
                Geo::haversine(
                    $nodes[$a][0],
                    $nodes[$a][1],
                    $nodes[$b][0],
                    $nodes[$b][1]
                ) * 10
            );

            $adj[$a][] = [$b, $d];
            $adj[$b][] = [$a, $d];
        }

        $off = [0];
        $tgt = $dst = $flg = [];

        foreach ($adj as $list) {
            foreach ($list as [$v, $d]) {
                $tgt[] = $v;
                $dst[] = $d;
                $flg[] = 0;
            }

            $off[] = count($tgt);
        }

        $lat = array_map(
            fn ($n) => (int) round(($n[0] + 90) * 1e6),
            $nodes
        );

        $lng = array_map(
            fn ($n) => (int) round(($n[1] + 180) * 1e6),
            $nodes
        );

        file_put_contents(
            $this->grafUji,
            'GJ1'.pack('VV', 4, count($tgt))
            .pack('V*', ...$lat)
            .pack('V*', ...$lng)
            .pack('V*', ...$off)
            .pack('V*', ...$tgt)
            .pack('V*', ...$dst)
            .pack('C*', ...$flg)
        );
    }

    private function zonaPantai(): ZonaBahaya
    {
        return ZonaBahaya::create([
            'nama' => 'Zona Uji',
            'tingkat' => 'Tinggi',
            'wilayah' => 'Pesisir Uji',
            'sumber' => 'simulasi',
            'geometri' => [
                'type' => 'Polygon',
                'coordinates' => [[
                    [102.255, -3.805],
                    [102.265, -3.805],
                    [102.265, -3.795],
                    [102.255, -3.795],
                    [102.255, -3.805],
                ]],
            ],
        ]);
    }

    // PENGUJIAN HALAMAN PUBLIK

    public function test_halaman_publik_tampil(): void
    {
        foreach ([
            '/',
            '/peta',
            '/data-evakuasi',
            '/panduan',
            '/admin/login',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    // PENGUJIAN LOGIN DAN AKSES ADMIN

    public function test_tamu_tidak_bisa_membuka_halaman_admin(): void
    {
        foreach ([
            'dashboard',
            'titik-evakuasi',
            'titik-evakuasi/create',
            'jalur-evakuasi',
            'jalur-evakuasi/create',
            'zona-bahaya',
            'zona-bahaya/create',
        ] as $path) {
            $this->get('/admin/'.$path)
                ->assertRedirect(route('admin.login'));
        }

        $this->post('/admin/titik-evakuasi', [])
            ->assertRedirect(route('admin.login'));

        $this->delete('/admin/jalur-evakuasi/1')
            ->assertRedirect(route('admin.login'));
    }

    public function test_login_berhasil_menuju_dashboard_dan_logout(): void
    {
        $this->admin();

        $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Admin');

        $this->post('/admin/logout')
            ->assertRedirect(route('admin.beranda'));

        $this->get('/admin/dashboard')
            ->assertRedirect(route('admin.login'));
    }

    public function test_login_dengan_email_dan_pesan_salah(): void
    {
        $this->admin();

        $this->post('/admin/login', [
            'username' => 'admin@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post('/admin/logout');

        $this->from('/admin/login')
            ->post('/admin/login', [
                'username' => 'admin',
                'password' => 'salah',
            ])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('username');
    }

    // PENGUJIAN DASHBOARD

    public function test_dashboard_menampilkan_jumlah_dari_database(): void
    {
        TitikEvakuasi::create([
            'nama_lokasi' => 'TES A',
            'kategori' => 'TES',
            'kapasitas' => 10,
            'latitude' => -3.8,
            'longitude' => 102.3,
            'status' => 'Siap Digunakan',
        ]);

        TitikKumpul::create([
            'nama_lokasi' => 'Kumpul A',
            'latitude' => -3.8,
            'longitude' => 102.3,
            'sumber' => 'Admin',
        ]);

        TitikKumpul::create([
            'nama_lokasi' => 'Kumpul B',
            'latitude' => -3.81,
            'longitude' => 102.3,
            'sumber' => 'Admin',
        ]);

        $this->zonaPantai();

        $r = $this->actingAs($this->admin())
            ->get('/admin/dashboard');

        $r->assertOk()
            ->assertSee('<b>1</b> titik evakuasi', false)
            ->assertSee('<b>2</b> titik kumpul', false)
            ->assertSee('<b>0</b> jalur evakuasi', false)
            ->assertSee('<b>1</b> zona bahaya', false)
            ->assertSee(route('admin.titik.index'), false)
            ->assertSee(route('admin.jalur.index'), false)
            ->assertSee(route('admin.zona.index'), false);
    }

    // PENGUJIAN KELOLA TITIK EVAKUASI

    public function test_tambah_edit_hapus_titik_evakuasi_dengan_kapasitas_kosong(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/titik-evakuasi', [
            'jenis' => 'TES',
            'nama_lokasi' => 'TES Baru',
            'kapasitas' => '',
            'latitude' => -3.8,
            'longitude' => 102.3,
            'status' => 'Siap Digunakan',
        ])->assertRedirect(route('admin.titik.index'));

        $t = TitikEvakuasi::firstWhere('nama_lokasi', 'TES Baru');

        $this->assertNotNull($t);
        $this->assertNull($t->kapasitas);

        $this->get('/data-evakuasi')
            ->assertSee('TES Baru')
            ->assertSee('Belum tersedia');

        $this->getJson('/api/tes-tea')
            ->assertJsonPath(
                'features.0.properties.nama_lokasi',
                'TES Baru'
            );

        $this->put('/admin/titik-evakuasi/'.$t->id, [
            'nama_lokasi' => 'TES Diubah',
            'kapasitas' => 500,
            'latitude' => -3.81,
            'longitude' => 102.31,
            'status' => 'Perlu Perawatan',
        ])->assertRedirect(route('admin.titik.index'));

        $this->assertDatabaseHas('titik_evakuasis', [
            'id' => $t->id,
            'nama_lokasi' => 'TES Diubah',
            'kapasitas' => 500,
        ]);

        $this->delete('/admin/titik-evakuasi/'.$t->id)
            ->assertRedirect(route('admin.titik.index'));

        $this->assertDatabaseMissing('titik_evakuasis', [
            'id' => $t->id,
        ]);
    }

    public function test_titik_kumpul_crud_dan_muncul_di_data_evakuasi_serta_api(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/titik-evakuasi', [
            'jenis' => 'Titik Kumpul',
            'nama_lokasi' => 'Balai Warga X',
            'kapasitas' => '',
            'latitude' => -3.79,
            'longitude' => 102.27,
        ])->assertRedirect(route('admin.titik.index'));

        $k = TitikKumpul::firstWhere('nama_lokasi', 'Balai Warga X');

        $this->assertSame('Admin', $k->sumber);

        $this->get('/data-evakuasi')
            ->assertSee('Balai Warga X')
            ->assertSee('kumpul-'.$k->id, false);

        $this->getJson('/api/titik-kumpul')
            ->assertJsonPath(
                'features.0.properties.nama_lokasi',
                'Balai Warga X'
            );

        $this->put('/admin/titik-kumpul/'.$k->id, [
            'nama_lokasi' => 'Balai Warga Y',
            'kapasitas' => 200,
            'latitude' => -3.79,
            'longitude' => 102.27,
        ])->assertRedirect(route('admin.titik.index'));

        $this->assertDatabaseHas('titik_kumpuls', [
            'id' => $k->id,
            'nama_lokasi' => 'Balai Warga Y',
            'kapasitas' => 200,
        ]);

        $this->delete('/admin/titik-kumpul/'.$k->id)
            ->assertRedirect(route('admin.titik.index'));

        $this->assertDatabaseMissing('titik_kumpuls', [
            'id' => $k->id,
        ]);
    }

    public function test_titik_kumpul_ado_galo_dilindungi_dari_hapus_tidak_sengaja(): void
    {
        $this->actingAs($this->admin());

        $k = TitikKumpul::create([
            'nama_lokasi' => 'Lap. Contoh',
            'latitude' => -3.79,
            'longitude' => 102.25,
            'sumber' => 'Ado Galo (tangkapan layar pengguna)',
        ]);

        $this->delete('/admin/titik-kumpul/'.$k->id)
            ->assertSessionHas('error');

        $this->delete('/admin/titik-kumpul/'.$k->id, [
            'konfirmasi' => 'hapus saja',
        ])->assertSessionHas('error');

        $this->assertDatabaseHas('titik_kumpuls', [
            'id' => $k->id,
        ]);

        $this->delete('/admin/titik-kumpul/'.$k->id, [
            'konfirmasi' => 'HAPUS',
        ])->assertSessionHas('success');

        $this->assertDatabaseMissing('titik_kumpuls', [
            'id' => $k->id,
        ]);
    }

    public function test_validasi_koordinat_di_luar_bengkulu_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/titik-evakuasi', [
                'jenis' => 'TEA',
                'nama_lokasi' => 'Salah',
                'latitude' => 3.8,
                'longitude' => 102.3,
                'status' => 'Siap Digunakan',
            ])
            ->assertSessionHasErrors('latitude');
    }

    public function test_halaman_peta_dan_data_evakuasi_tautan_lihat_di_peta(): void
    {
        $t = TitikEvakuasi::create([
            'nama_lokasi' => 'TEA Z',
            'kategori' => 'TEA',
            'kapasitas' => null,
            'latitude' => -3.8,
            'longitude' => 102.3,
            'status' => 'Siap Digunakan',
        ]);

        $this->get('/data-evakuasi')
            ->assertSee('lihat=tea-'.$t->id, false);

        $this->get('/peta')->assertSee('TEA Z');
    }

    // PENGUJIAN KELOLA JALUR EVAKUASI

    public function test_jalur_crud_menyimpan_geometri_dan_menghitung_panjang(): void
    {
        $this->actingAs($this->admin());

        $geom = json_encode([
            'type' => 'LineString',
            'coordinates' => [
                [102.26, -3.80],
                [102.27, -3.80],
                [102.27, -3.79],
            ],
        ]);

        $this->post('/admin/jalur-evakuasi', [
            'nama' => 'Jalur A',
            'geometri' => $geom,
            'sumber' => 'simulasi',
        ])->assertRedirect(route('admin.jalur.index'));

        $j = JalurEvakuasi::firstWhere('nama', 'Jalur A');

        $this->assertSame('LineString', $j->geometri['type']);
        $this->assertEqualsWithDelta(2.2, $j->panjang_km, 0.05);

        $this->get('/admin/jalur-evakuasi')
            ->assertSee('Jalur A')
            ->assertSee('lihat=jalur-'.$j->id, false);

        $this->getJson('/api/jalur-evakuasi')
            ->assertJsonPath('features.0.geometry.type', 'LineString')
            ->assertJsonPath('features.0.properties.nama', 'Jalur A');

        $geom2 = json_encode([
            'type' => 'LineString',
            'coordinates' => [
                [102.26, -3.80],
                [102.27, -3.80],
            ],
        ]);

        $this->put('/admin/jalur-evakuasi/'.$j->id, [
            'nama' => 'Jalur B',
            'geometri' => $geom2,
        ])->assertRedirect(route('admin.jalur.index'));

        $j->refresh();

        $this->assertSame('Jalur B', $j->nama);
        $this->assertEqualsWithDelta(1.1, $j->panjang_km, 0.05);

        $this->delete('/admin/jalur-evakuasi/'.$j->id)
            ->assertRedirect(route('admin.jalur.index'));

        $this->assertDatabaseCount('jalur_evakuasis', 0);
    }

    public function test_jalur_geometri_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/jalur-evakuasi', [
            'nama' => 'X',
            'geometri' => 'bukan json',
        ])->assertSessionHasErrors('geometri');

        $this->post('/admin/jalur-evakuasi', [
            'nama' => 'X',
            'geometri' => json_encode([
                'type' => 'LineString',
                'coordinates' => [[102.26, -3.80]],
            ]),
        ])->assertSessionHasErrors('geometri');

        $this->post('/admin/jalur-evakuasi', [
            'nama' => 'X',
            'geometri' => json_encode([
                'type' => 'LineString',
                'coordinates' => [
                    [-3.80, 102.26],
                    [-3.79, 102.27],
                ],
            ]),
        ])->assertSessionHasErrors('geometri');

        $this->assertDatabaseCount('jalur_evakuasis', 0);
    }

    // PENGUJIAN KELOLA ZONA BAHAYA

    public function test_zona_crud_dan_api_polygon_berwarna(): void
    {
        $this->actingAs($this->admin());

        $poly = json_encode([
            'type' => 'Polygon',
            'coordinates' => [[
                [102.25, -3.80],
                [102.26, -3.80],
                [102.26, -3.79],
            ]],
        ]);

        $this->post('/admin/zona-bahaya', [
            'nama' => 'Zona 1',
            'tingkat' => 'Tinggi',
            'wilayah' => 'Teluk Segara',
            'geometri' => $poly,
        ])->assertRedirect(route('admin.zona.index'));

        $z = ZonaBahaya::firstWhere('nama', 'Zona 1');
        $ring = $z->geometri['coordinates'][0];

        $this->assertSame($ring[0], $ring[count($ring) - 1]);

        $this->getJson('/api/zona-bahaya')
            ->assertJsonPath('features.0.geometry.type', 'Polygon')
            ->assertJsonPath('features.0.properties.warna', '#dc2626');

        $this->getJson('/api/krb')
            ->assertJsonPath('metadata.jumlah', 1);

        $this->put('/admin/zona-bahaya/'.$z->id, [
            'nama' => 'Zona 1',
            'tingkat' => 'Rendah',
            'wilayah' => 'Teluk Segara',
            'geometri' => json_encode($z->geometri),
        ])->assertRedirect(route('admin.zona.index'));

        $this->getJson('/api/zona-bahaya')
            ->assertJsonPath('features.0.properties.warna', '#facc15');

        $this->delete('/admin/zona-bahaya/'.$z->id)
            ->assertRedirect(route('admin.zona.index'));

        $this->assertDatabaseCount('zona_bahayas', 0);

        $this->post('/admin/zona-bahaya', [
            'nama' => 'Z',
            'tingkat' => 'Tinggi',
            'wilayah' => 'W',
            'geometri' => json_encode([
                'type' => 'Polygon',
                'coordinates' => [[
                    [102.25, -3.80],
                    [102.26, -3.80],
                ]],
            ]),
        ])->assertSessionHasErrors('geometri');
    }

    public function test_geo_titik_dalam_poligon_dengan_lubang(): void
    {
        $geom = [
            'type' => 'Polygon',
            'coordinates' => [
                [
                    [102, -4],
                    [106, -4],
                    [106, -3.0],
                    [102, -3.0],
                    [102, -4],
                ],
                [
                    [103, -3.7],
                    [104, -3.7],
                    [104, -3.3],
                    [103, -3.3],
                    [103, -3.7],
                ],
            ],
        ];

        $this->assertTrue(
            Geo::dalamPoligon(-3.9, 102.5, $geom)
        );

        $this->assertFalse(
            Geo::dalamPoligon(-3.5, 103.5, $geom)
        );

        $this->assertFalse(
            Geo::dalamPoligon(-2.0, 102.5, $geom)
        );
    }

    // PENGUJIAN RUTE DAN EVAKUASI TERDEKAT

    public function test_hitung_rute_memakai_tujuan_dari_database_dan_jalan_nyata(): void
    {
        $this->buatGraf();

        $kumpul = TitikKumpul::create([
            'nama_lokasi' => 'Tujuan C',
            'latitude' => -3.80,
            'longitude' => 102.28,
            'sumber' => 'Admin',
        ]);

        $r = $this->getJson('/api/route?'.http_build_query([
            'from_lat' => -3.80,
            'from_lng' => 102.26,
            'jenis' => 'Titik Kumpul',
            'id' => $kumpul->id,
        ]))->assertOk();

        $r->assertJsonPath('rute.tipe', 'jaringan_jalan')
            ->assertJsonPath('tujuan.nama', 'Tujuan C');

        $this->assertEqualsWithDelta(
            2190,
            $r->json('rute.jarak_m'),
            60
        );

        $this->assertEqualsWithDelta(
            33,
            $r->json('rute.waktu_menit'),
            1
        );

        $this->assertGreaterThan(
            2,
            count($r->json('rute.garis')) - 1
        );

        $this->getJson('/api/route?'.http_build_query([
            'from_lat' => -3.80,
            'from_lng' => 102.26,
            'jenis' => 'TES',
            'id' => 999,
        ]))->assertNotFound();

        $this->getJson('/api/route?from_lat=abc')
            ->assertStatus(422);
    }

    public function test_titik_terdekat_menurut_jalan_dan_menghindari_tujuan_di_zona_bahaya(): void
    {
        $this->buatGraf();
        $this->zonaPantai();

        TitikKumpul::create([
            'nama_lokasi' => 'Dalam Zona',
            'latitude' => -3.80,
            'longitude' => 102.261,
            'sumber' => 'Admin',
        ]);

        TitikKumpul::create([
            'nama_lokasi' => 'Utara D',
            'latitude' => -3.79,
            'longitude' => 102.27,
            'sumber' => 'Admin',
        ]);

        TitikKumpul::create([
            'nama_lokasi' => 'Timur C',
            'latitude' => -3.80,
            'longitude' => 102.28,
            'sumber' => 'Admin',
        ]);

        $r = $this->getJson(
            '/api/evakuasi-terdekat?lat=-3.80&lng=102.26'
        )->assertOk();

        $r->assertJsonPath('di_zona_bahaya', true)
            ->assertJsonPath('zona.0.tingkat', 'Tinggi');

        $nama = array_map(
            fn ($h) => $h['tujuan']['nama'],
            $r->json('hasil')
        );

        $this->assertNotContains('Dalam Zona', $nama);

        $this->assertSame(
            ['Timur C', 'Utara D'],
            $nama
        );

        $this->assertSame(
            'jaringan_jalan',
            $r->json('hasil.0.rute.tipe')
        );
    }

    public function test_titik_terdekat_di_luar_zona_dan_tanpa_graf_memakai_garis_lurus(): void
    {
        TitikKumpul::create([
            'nama_lokasi' => 'Dekat',
            'latitude' => -3.80,
            'longitude' => 102.27,
            'sumber' => 'Admin',
        ]);

        TitikKumpul::create([
            'nama_lokasi' => 'Jauh',
            'latitude' => -3.90,
            'longitude' => 102.35,
            'sumber' => 'Admin',
        ]);

        $r = $this->getJson(
            '/api/evakuasi-terdekat?lat=-3.80&lng=102.26'
        )->assertOk();

        $r->assertJsonPath('di_zona_bahaya', false)
            ->assertJsonPath('hasil.0.tujuan.nama', 'Dekat')
            ->assertJsonPath('hasil.0.rute.tipe', 'garis_lurus');

        $this->assertStringContainsString(
            'garis lurus',
            $r->json('pesan')
        );
    }

    public function test_tujuan_nonaktif_tidak_dipakai(): void
    {
        TitikEvakuasi::create([
            'nama_lokasi' => 'TES Mati',
            'kategori' => 'TES',
            'kapasitas' => 1,
            'latitude' => -3.80,
            'longitude' => 102.261,
            'status' => 'Tidak Aktif',
        ]);

        TitikEvakuasi::create([
            'nama_lokasi' => 'TES Hidup',
            'kategori' => 'TES',
            'kapasitas' => 1,
            'latitude' => -3.80,
            'longitude' => 102.30,
            'status' => 'Siap Digunakan',
        ]);

        $this->getJson(
            '/api/evakuasi-terdekat?lat=-3.80&lng=102.26'
        )->assertJsonPath(
            'hasil.0.tujuan.nama',
            'TES Hidup'
        );
    }

    public function test_rute_router_langsung(): void
    {
        $this->buatGraf();

        $r = app(RoadRouter::class)
            ->rute(-3.80, 102.26, -3.79, 102.27);

        $this->assertSame('jaringan_jalan', $r['tipe']);

        $this->assertEqualsWithDelta(
            2210,
            $r['jarak_m'],
            80
        );
    }

    // PENGUJIAN CHATBOT OLLAMA

    public function test_chatbot_menjawab_dari_ollama(): void
    {
        Http::fake([
            '*/api/chat' => Http::response([
                'message' => [
                    'content' => 'Segera menjauh dari pantai.',
                ],
            ], 200),
        ]);

        $this->postJson('/api/chatbot', [
            'message' => 'Apa yang dilakukan saat gempa kuat di pantai?',
        ])->assertOk()
          ->assertJsonPath(
              'reply',
              'Segera menjauh dari pantai.'
          );

        Http::assertSent(function ($request) {
            $data = $request->data();
            $messages = $data['messages'] ?? [];

            return str_ends_with(
                $request->url(),
                '/api/chat'
            )
                && ($data['stream'] ?? null) === false
                && ($messages[1]['role'] ?? null) === 'user'
                && ($messages[1]['content'] ?? null)
                    === 'Apa yang dilakukan saat gempa kuat di pantai?'
                && str_contains(
                    (string) ($messages[0]['content'] ?? ''),
                    'tidak diberi akses ke database'
                );
        });
    }

    public function test_chatbot_menangani_ollama_tidak_tersedia(): void
    {
        Http::fake([
            '*/api/chat' => fn () => throw new
                \Illuminate\Http\Client\ConnectionException('refused'),
        ]);

        $this->postJson('/api/chatbot', [
            'message' => 'Halo',
        ])->assertStatus(503)
          ->assertJsonStructure(['reply']);
    }

    public function test_chatbot_lokasi_dijawab_ollama_tanpa_membocorkan_data_database(): void
    {
        $jawaban = 'Saya tidak dapat menentukan lokasi evakuasi terdekat tanpa data lokasi yang terverifikasi.';

        Http::fake([
            '*/api/chat' => Http::response([
                'message' => [
                    'content' => $jawaban,
                ],
            ], 200),
        ]);

        TitikKumpul::create([
            'nama_lokasi' => 'Balai Tes Lokasi',
            'latitude' => -3.8,
            'longitude' => 102.3,
            'sumber' => 'Admin',
        ]);

        $this->postJson('/api/chatbot', [
            'message' => 'Di mana titik kumpul terdekat?',
        ])->assertOk()
          ->assertJsonPath('reply', $jawaban);

        Http::assertSent(function ($request) {
            $payload = json_encode(
                $request->data(),
                JSON_UNESCAPED_UNICODE
            );

            return str_ends_with(
                $request->url(),
                '/api/chat'
            )
                && str_contains(
                    (string) $payload,
                    'Di mana titik kumpul terdekat?'
                )
                && !str_contains(
                    (string) $payload,
                    'Balai Tes Lokasi'
                );
        });
    }

    public function test_chatbot_definisi_tes_tea_dan_validasi(): void
    {
        $this->postJson('/api/chatbot', [
            'message' => 'Apa itu TES dan TEA?',
        ])->assertOk()
          ->assertJsonPath(
              'reply',
              fn ($v) => str_contains(
                  $v,
                  'Tempat Evakuasi Sementara'
              )
          );

        $this->postJson('/api/chatbot', [
            'message' => ' ',
        ])->assertStatus(422);
    }
}
