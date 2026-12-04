<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZonaBahaya extends Model
{
    public const TINGKAT = ['Rendah', 'Sedang', 'Tinggi'];

    /** Warna poligon per tingkat bahaya. */
    public const WARNA = ['Rendah' => '#facc15', 'Sedang' => '#f97316', 'Tinggi' => '#dc2626'];

    protected $table = 'zona_bahayas';

    protected $fillable = ['nama', 'tingkat', 'wilayah', 'geometri', 'sumber'];

    protected function casts(): array
    {
        return ['geometri' => 'array'];
    }

    public function warna(): string
    {
        return self::WARNA[$this->tingkat] ?? '#f59e0b';
    }
}
