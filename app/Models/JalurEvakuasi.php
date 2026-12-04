<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JalurEvakuasi extends Model
{
    protected $table = 'jalur_evakuasis';

    protected $fillable = ['nama', 'deskripsi', 'geometri', 'panjang_km', 'sumber'];

    protected function casts(): array
    {
        return ['geometri' => 'array', 'panjang_km' => 'float'];
    }

    /** Titik awal dan akhir (teks) untuk kolom "Rute" pada tabel admin. */
    public function ringkasanRute(): string
    {
        $c = $this->geometri['coordinates'] ?? [];
        if (count($c) < 2) {
            return '—';
        }
        $f = fn ($p) => number_format($p[1], 5, '.', '').', '.number_format($p[0], 5, '.', '');

        return $f($c[0]).' → '.$f($c[count($c) - 1]).' ('.count($c).' titik)';
    }
}
