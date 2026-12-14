<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'member';

    protected $fillable = [
        'nama',
        'email',
        'telepon',
        'tingkat',
        'aktif_sejak',
        'status',
    ];

    protected $casts = [
        'aktif_sejak' => 'integer',
    ];
}
