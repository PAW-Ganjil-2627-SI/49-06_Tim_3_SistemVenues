<?php

namespace Database\Seeders;

use App\Models\Pelatih;
use App\StatusPelatih;
use Illuminate\Database\Seeder;

class PelatihSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_pelatih' => 'Budi Santoso',
                'lisensi' => 'LIS-FTS-2024-001',
                'jenis_lisensi' => 'AFC Futsal Level 1',
                'cabang_olahraga' => 'Futsal',
                'status' => StatusPelatih::Tersedia,
            ],
            [
                'nama_pelatih' => 'Siti Rahmawati',
                'lisensi' => 'LIS-BDM-2023-014',
                'jenis_lisensi' => 'PBSI Nasional',
                'cabang_olahraga' => 'Badminton',
                'status' => StatusPelatih::Disewa,
            ],
            [
                'nama_pelatih' => 'Andi Pratama',
                'lisensi' => 'LIS-BSK-2025-008',
                'jenis_lisensi' => 'PERBASI Lisensi B',
                'cabang_olahraga' => 'Basket',
                'status' => StatusPelatih::Tersedia,
            ],
            [
                'nama_pelatih' => 'Rina Wijaya',
                'lisensi' => 'LIS-TNS-2022-021',
                'jenis_lisensi' => 'PELTI Nasional',
                'cabang_olahraga' => 'Tenis',
                'status' => StatusPelatih::Cuti,
            ],
            [
                'nama_pelatih' => 'Dimas Nugroho',
                'lisensi' => 'LIS-MSC-2024-033',
                'jenis_lisensi' => 'PSSI Lisensi C',
                'cabang_olahraga' => 'Mini Soccer',
                'status' => StatusPelatih::Tersedia,
            ],
        ];

        foreach ($data as $item) {
            Pelatih::updateOrCreate(
                ['lisensi' => $item['lisensi']],
                $item
            );
        }
    }
}