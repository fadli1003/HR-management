<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Karyawan;

class KontaksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Karyawan::all() as $key => $karyawan) {
            $karyawan->kontrak()->create([
                'jabatan_id' => $karyawan->jabatan_id,
                'tipe_harga' => 'perbulan',
                'awal_kontrak' => now()->startOfDay(),
                'selesai_kontrak' => now()->addYear()->endOfDay(),
                'harga' => 5000000,
            ]);
        }
    }
}
