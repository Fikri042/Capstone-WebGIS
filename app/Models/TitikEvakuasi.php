<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TitikEvakuasi extends Model
{
    public const KATEGORI = ['TES' => 'TES (Sementara)', 'TEA' => 'TEA (Akhir)'];
    public const STATUS = ['Siap Digunakan', 'Perlu Perawatan', 'Tidak Aktif'];

    protected $fillable = ['nama_lokasi', 'kategori', 'kapasitas', 'latitude', 'longitude', 'status'];

    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }
}