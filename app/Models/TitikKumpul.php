<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TitikKumpul extends Model
{
    protected $table = 'titik_kumpuls';

    protected $fillable = [
        'nama_lokasi',
        'latitude',
        'longitude',
        'kapasitas',
        'sumber',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'kapasitas' => 'integer',
        ];
    }

    /** Data dari Ado Galo dilindungi dari penghapusan tidak sengaja. */
    public function dilindungi(): bool
    {
        return str_starts_with((string) $this->sumber, 'Ado Galo');
    }
}
