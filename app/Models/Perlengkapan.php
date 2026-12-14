<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perlengkapan extends Model
{
    protected $table = 'perlengkapan';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'merek',
        'kategori',
        'kondisi',
        'tarif',
        'stok_tersedia',
        'stok_disewa',
    ];

    protected $casts = [
        'tarif' => 'integer',
        'stok_tersedia' => 'integer',
        'stok_disewa' => 'integer',
    ];
}
