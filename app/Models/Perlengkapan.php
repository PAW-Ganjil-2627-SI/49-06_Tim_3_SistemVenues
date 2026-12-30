<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perlengkapan extends Model
{
    protected $table = 'perlengkapan';

    public $timestamps = false;

    protected $fillable = [
        'lapangan_id',
        'nama',
        'merek',
        'kategori',
        'kondisi',
        'tarif',
        'stok_tersedia',
        'stok_disewa',
    ];

    protected $casts = [
        'lapangan_id' => 'integer',
        'tarif' => 'integer',
        'stok_tersedia' => 'integer',
        'stok_disewa' => 'integer',
    ];

    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class, 'lapangan_id');
    }
}
