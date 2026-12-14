<?php

namespace App\Models;

<<<<<<< HEAD
=======
use Illuminate\Database\Eloquent\Factories\HasFactory;
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
<<<<<<< HEAD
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
=======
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
}
>>>>>>> 7604f517acbcf226082e6a943330c5a7170696d0
