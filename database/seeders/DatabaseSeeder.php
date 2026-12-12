<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,         // isi akun admin & mahasiswa
            AlatOlahragaSeeder::class, // isi 6 data alat olahraga awal
        ]);
    }
}