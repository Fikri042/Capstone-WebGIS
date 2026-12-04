<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('titik_evakuasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi');
            $table->enum('kategori', ['TES', 'TEA']);
            $table->integer('kapasitas');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('status')->default('Siap Digunakan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('titik_evakuasis');
    }
};