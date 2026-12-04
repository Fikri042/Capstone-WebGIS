<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kapasitas TES/TEA boleh kosong bila informasinya belum tersedia.
        Schema::table('titik_evakuasis', function (Blueprint $table) {
            $table->integer('kapasitas')->nullable()->change();
        });

        // Titik kumpul: kapasitas opsional (belum tersedia dari sumber Ado Galo).
        Schema::table('titik_kumpuls', function (Blueprint $table) {
            $table->unsignedInteger('kapasitas')->nullable()->after('longitude');
        });

        Schema::create('jalur_evakuasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            // GeoJSON geometry bertipe LineString: {"type":"LineString","coordinates":[[lng,lat],...]}
            $table->text('geometri');
            $table->decimal('panjang_km', 8, 3)->default(0);
            $table->string('sumber')->default('simulasi');
            $table->timestamps();
        });

        Schema::create('zona_bahayas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('tingkat')->default('Sedang'); // Rendah | Sedang | Tinggi
            $table->string('wilayah');
            // GeoJSON geometry bertipe Polygon: {"type":"Polygon","coordinates":[[[lng,lat],...]]}
            $table->text('geometri');
            $table->string('sumber')->default('simulasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zona_bahayas');
        Schema::dropIfExists('jalur_evakuasis');

        Schema::table('titik_kumpuls', function (Blueprint $table) {
            $table->dropColumn('kapasitas');
        });
    }
};
