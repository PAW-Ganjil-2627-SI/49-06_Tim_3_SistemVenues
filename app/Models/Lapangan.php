<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    protected $table = 'lapangan';

    protected $fillable = [
        'nama',
        'jenis_permukaan',
        'ukuran',
        'status',
        'tarif_per_jam',
    ];

    protected $casts = [
        'tarif_per_jam' => 'integer',
    ];
}
