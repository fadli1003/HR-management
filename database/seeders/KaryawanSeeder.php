<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\Perusahaan;
use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Factory::create();
        $perusahaan = Perusahaan::all();
        foreach ($perusahaan as $key => $p){
            foreach ($p->departement as $departement){
                foreach ($departement->jabatan as $key => $jabatan){
                    for ($i = 0; $i < 3; $i++){
                        Karyawan::create([
                            'jabatan_id' => $jabatan->id,
                            'nama' => $faker->name(), //anonymous
                            'email' => $faker->unique()->safeEmail, //anonymous
                            'no_hp' => $faker->phoneNumber, //anonymous
                            'alamat' => $faker->address, //anonymous
                        ]);
                    }
                }
            }
        }
    }
}
