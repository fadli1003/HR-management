<?php

namespace Database\Seeders;

use App\Models\Perusahaan;
use Illuminate\Container\Attributes\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PerusahaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Perusahaan::insert([
            [
                'nama' => 'Aqua',
                'email' => 'contact@aqua.com',
                'website' => 'https://www.aqua.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Indofood',
                'email' => 'contact@indofood.com',
                'website' => 'https://www.indofood.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Wings',
                'email' => 'contact@wings.com',
                'website' => 'https://www.wings.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Nokia',
                'email' => 'contact@nokia.com',
                'website' => 'https://www.nokia.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        foreach (Perusahaan::all() as $key => $perusahaan) {
            $perusahaan->users()->attach(1);  
        }
    }
}
