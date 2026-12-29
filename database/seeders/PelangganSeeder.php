<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pelanggan')->insert([
            [
                'nama' => 'Andi Saputra',
                'email' => 'andi@gmail.com',
                'telepon' => '081234567890',
                'alamat' => 'Solo',
                'level_member' => 'Basic',
                'dibuat_pada' => now(),
            ],
            [
                'nama' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'telepon' => '081234567891',
                'alamat' => 'Surakarta',
                'level_member' => 'Gold',
                'dibuat_pada' => now(),
            ],
            [
                'nama' => 'Citra Amelia',
                'email' => 'citra@gmail.com',
                'telepon' => '081234567892',
                'alamat' => 'Sukoharjo',
                'level_member' => 'VIP',
                'dibuat_pada' => now(),
            ],
        ]);
    }
}