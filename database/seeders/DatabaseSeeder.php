<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\PelangganSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PelangganSeeder::class,
        ]);
    }
}