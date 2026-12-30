<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pelatih;

class Lapangan extends Model
{
    use HasFactory;

    protected $table = 'lapangans';

    protected $fillable = [
        'nama',
        'kategori',
        'jenis',
        'panjang',
        'lebar',
        'status',
    ];

    public function pelatih() {
        return $this->hasMany(Pelatih::class, 'lapangan_id', 'id');
    }
}