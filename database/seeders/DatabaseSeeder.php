<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: pengguna, kelompok, tugas, lalu data pendukung.
        $this->call([
            UserSeeder::class,
            GroupSeeder::class,
            TaskSeeder::class,
            AvailabilitySeeder::class,
        ]);
    }
}
