<?php

namespace Database\Seeders;

use App\Models\Perusahaan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $perusahaan = Perusahaan::all();

        foreach ($perusahaan as $p){
            $departement = $p->departement()->createMany([
                ['nama' => 'Teknik'],
                ['nama' => 'Human Resources'],
                ['nama' => 'Keuangan'],
                ['nama' => 'Marketing'],
            ]);        
            foreach ($departement as $d){
                switch ($d->nama){
                    case 'Teknik':
                        $jabatan = [
                            'Software Engineer',
                            'Senior Engineer',
                            'Engineering Manager',
                            'Director of Engineering',
                        ];
                        break;
                    case 'Human Resources':
                        $jabatan = [
                            'HR Coordinator',
                            'HR Manager',
                            'HR Director',
                            'VP of HR',
                        ];
                        break;
                    case 'Keuangan':
                        $jabatan = [
                            'Akuntan',
                            'Senior Akuntan',
                            'Manager Akuntan',
                            'Chief Financial Officer',
                        ];
                        break;
                    case 'Marketing':
                        $jabatan = [
                            'Spesialis Marketing',
                            'Manajer Marketing',
                            'Director of Marketing',
                            'VP of Marketing',
                        ];
                        break;

                    default:
                        $jabatan = [];
                        break;
                }
                foreach ($jabatan as $j){
                    $d->jabatan()->create([
                        'jabatan' => $j,
                    ]);
                }
            }
        }
    }
}
