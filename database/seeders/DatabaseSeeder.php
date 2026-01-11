<?php

namespace Database\Seeders;

use App\Models\Kontrak;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Laravel\Prompts\Key;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );
        
        $this->call([
            PerusahaanSeeder::class,
            DepartementSeeder::class,
            KaryawanSeeder::class,
            KontaksSeeder::class,
        ]);
    }
}
