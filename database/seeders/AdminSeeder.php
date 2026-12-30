<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => env('SEED_ADMIN_EMAIL')],
            
            [
                'name' => env('SEED_ADMIN_USERNAME'),
                'password' => env('SEED_ADMIN_PASSWORD'),
                'role' => 'admin',
            ]
        );
        
    }
}
