<?php

namespace Database\Seeders;

use App\Models\Lapangan;
use Illuminate\Database\Seeder;

class LapanganSeeder extends Seeder
{
    public function run(): void
    {
        Lapangan::updateOrCreate(
            ['nama' => 'Futsal A'],
            ['kategori' => 'Indoor', 'jenis' => 'Futsal', 'panjang' => 25, 'lebar' => 15, 'status' => 'Tersedia']
        );

        Lapangan::updateOrCreate(
            ['nama' => 'Badminton 1'],
            ['kategori' => 'Indoor', 'jenis' => 'Badminton', 'panjang' => 13.4, 'lebar' => 6.1, 'status' => 'Tersedia']
        );
        Lapangan::updateOrCreate(
          ['nama' => 'Basket Utama'],
         ['kategori' => 'Outdoor', 'jenis' => 'Basket', 'panjang' => 28, 'lebar' => 15, 'status' => 'Tersedia']
        );
    }
}