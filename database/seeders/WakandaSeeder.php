<?php

namespace Database\Seeders;

use App\Models\Instruktur;
use App\Models\Lapangan;
use App\Models\Member;
use App\Models\Perlengkapan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class WakandaSeeder extends Seeder
{
    /**
     * Seed data awal Wakanda Olahraga agar Dashboard dan keempat modul siap digunakan.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'user01@wakanda.id'],
            [
                'name' => 'User01',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas@wakanda.id'],
            [
                'name' => 'Petugas01',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ]
        );

        if (Lapangan::count() === 0) {
            $lapangans = [
                ['nama' => 'Lapangan Futsal A', 'jenis_permukaan' => 'Rumput Sintetis', 'ukuran' => 'Ukuran Standar', 'status' => 'Tersedia', 'tarif_per_jam' => 150000],
                ['nama' => 'Lapangan Basket Indoor', 'jenis_permukaan' => 'Lantai Kayu', 'ukuran' => 'Ukuran Standar', 'status' => 'Digunakan', 'tarif_per_jam' => 220000],
                ['nama' => 'Lapangan Futsal B', 'jenis_permukaan' => 'Rumput Sintetis', 'ukuran' => 'Ukuran Standar', 'status' => 'Tersedia', 'tarif_per_jam' => 150000],
                ['nama' => 'Lapangan Badminton 1', 'jenis_permukaan' => 'Karpet Vinyl', 'ukuran' => 'Ukuran BWF', 'status' => 'Tersedia', 'tarif_per_jam' => 85000],
                ['nama' => 'Lapangan Badminton 2', 'jenis_permukaan' => 'Karpet Vinyl', 'ukuran' => 'Ukuran BWF', 'status' => 'Digunakan', 'tarif_per_jam' => 85000],
                ['nama' => 'Lapangan Badminton 3', 'jenis_permukaan' => 'Karpet Vinyl', 'ukuran' => 'Ukuran BWF', 'status' => 'Tersedia', 'tarif_per_jam' => 85000],
                ['nama' => 'Lapangan Tenis Outdoor', 'jenis_permukaan' => 'Hard Court', 'ukuran' => 'Ukuran ITF', 'status' => 'Tersedia', 'tarif_per_jam' => 175000],
                ['nama' => 'Lapangan Padel Court 1', 'jenis_permukaan' => 'Rumput Sintetis', 'ukuran' => '10m x 20m', 'status' => 'Digunakan', 'tarif_per_jam' => 250000],
                ['nama' => 'Lapangan Voli Indoor', 'jenis_permukaan' => 'Lantai Parket', 'ukuran' => '9m x 18m', 'status' => 'Tersedia', 'tarif_per_jam' => 140000],
                ['nama' => 'Mini Soccer Arena', 'jenis_permukaan' => 'Rumput Sintetis', 'ukuran' => '30m x 50m', 'status' => 'Tersedia', 'tarif_per_jam' => 450000],
                ['nama' => 'Studio Zumba & Senam', 'jenis_permukaan' => 'Lantai Kayu', 'ukuran' => '12m x 15m', 'status' => 'Tersedia', 'tarif_per_jam' => 180000],
                ['nama' => 'Area Personal Training', 'jenis_permukaan' => 'Rubber Mat', 'ukuran' => '10m x 12m', 'status' => 'Digunakan', 'tarif_per_jam' => 120000],
            ];

            foreach ($lapangans as $item) {
                Lapangan::create($item);
            }
        }

        if (Perlengkapan::count() === 0) {
            $perlengkapans = [
                ['nama' => 'Raket Badminton', 'merek' => 'Yonex', 'kategori' => 'Bulutangkis', 'kondisi' => 'Baik', 'tarif' => 25000, 'stok_tersedia' => 12, 'stok_disewa' => 0],
                ['nama' => 'Bola Basket', 'merek' => 'Spalding', 'kategori' => 'Basket', 'kondisi' => 'Baik', 'tarif' => 20000, 'stok_tersedia' => 8, 'stok_disewa' => 5],
                ['nama' => 'Bola Futsal Pro', 'merek' => 'Specs', 'kategori' => 'Futsal', 'kondisi' => 'Baik', 'tarif' => 15000, 'stok_tersedia' => 10, 'stok_disewa' => 2],
                ['nama' => 'Raket Padel Carbon', 'merek' => 'Babolat', 'kategori' => 'Padel', 'kondisi' => 'Baik', 'tarif' => 45000, 'stok_tersedia' => 10, 'stok_disewa' => 3],
                ['nama' => 'Rompi Latihan Set', 'merek' => 'Ortuseight', 'kategori' => 'Sepak Bola', 'kondisi' => 'Baik', 'tarif' => 30000, 'stok_tersedia' => 8, 'stok_disewa' => 1],
            ];

            foreach ($perlengkapans as $item) {
                Perlengkapan::create($item);
            }
        }

        if (Member::count() === 0) {
            $now = now();
            $featuredMembers = [
                [
                    'nama' => 'Ahmad Fauzi',
                    'email' => 'ahmad.fauzi@example.com',
                    'telepon' => '081234567890',
                    'tingkat' => 'VIP',
                    'aktif_sejak' => 2024,
                    'status' => 'Aktif',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'nama' => 'Siti Aminah',
                    'email' => 'siti.aminah@example.com',
                    'telepon' => '081234567891',
                    'tingkat' => 'Gold',
                    'aktif_sejak' => 2025,
                    'status' => 'Aktif',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ];

            Member::insert($featuredMembers);

            $tiers = ['Basic', 'Basic', 'Gold', 'VIP'];
            $bulkMembers = [];
            for ($i = 3; $i <= 152; $i++) {
                $bulkMembers[] = [
                    'nama' => 'Member Wakanda ' . str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                    'email' => "member{$i}@wakanda.id",
                    'telepon' => '08120000' . str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                    'tingkat' => $tiers[$i % count($tiers)],
                    'aktif_sejak' => ($i % 2 === 0) ? 2025 : 2024,
                    'status' => 'Aktif',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($bulkMembers, 50) as $chunk) {
                Member::insert($chunk);
            }
        }

        if (Instruktur::count() === 0) {
            $instrukturs = [
                ['nama' => 'Hanif', 'lisensi' => 'INT-123', 'spesialisasi' => 'Zumba', 'jadwal' => '08:00 - 10:00', 'status' => 'Aktif'],
                ['nama' => 'Deni Setiawan', 'lisensi' => 'INT-124', 'spesialisasi' => 'Personal Training', 'jadwal' => '13:00 - 14:00', 'status' => 'Aktif'],
                ['nama' => 'Rina Kusuma', 'lisensi' => 'INT-125', 'spesialisasi' => 'Badminton', 'jadwal' => '15:00 - 17:00', 'status' => 'Aktif'],
                ['nama' => 'Budi Santoso', 'lisensi' => 'INT-126', 'spesialisasi' => 'Futsal', 'jadwal' => '18:00 - 20:00', 'status' => 'Aktif'],
                ['nama' => 'Maya Putri', 'lisensi' => 'INT-127', 'spesialisasi' => 'Pilates', 'jadwal' => '09:00 - 11:00', 'status' => 'Aktif'],
                ['nama' => 'Reza Pratama', 'lisensi' => 'INT-128', 'spesialisasi' => 'Basket', 'jadwal' => '16:00 - 18:00', 'status' => 'Aktif'],
                ['nama' => 'Sari Indah', 'lisensi' => 'INT-129', 'spesialisasi' => 'Tenis', 'jadwal' => '07:00 - 09:00', 'status' => 'Aktif'],
                ['nama' => 'Agus Wijaya', 'lisensi' => 'INT-130', 'spesialisasi' => 'Strength & Conditioning', 'jadwal' => '19:00 - 21:00', 'status' => 'Aktif'],
            ];

            foreach ($instrukturs as $item) {
                Instruktur::create($item);
            }
        }
    }
}
