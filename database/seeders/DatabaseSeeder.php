<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\PelangganSeeder;
use Database\Seeders\AdminSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PelangganSeeder::class,
        ]);

        $this->call([
            PelatihSeeder::class,
            AdminSeeder::class,
            LapanganSeeder::class,
        ]);
    }
}