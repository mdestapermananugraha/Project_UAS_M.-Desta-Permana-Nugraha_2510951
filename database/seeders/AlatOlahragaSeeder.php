<?php

namespace Database\Seeders;

use App\Models\AlatOlahraga;
use Illuminate\Database\Seeder;

class AlatOlahragaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_alat' => 'Bola Basket',
                'kategori'  => 'Bola',
                'stok'      => 5,
                'deskripsi' => 'Bola basket standar ukuran 7 untuk latihan mahasiswa.',
            ],
            [
                'nama_alat' => 'Bola Futsal',
                'kategori'  => 'Bola',
                'stok'      => 6,
                'deskripsi' => 'Bola futsal ukuran 4 kondisi baik siap pakai.',
            ],
            [
                'nama_alat' => 'Raket Badminton',
                'kategori'  => 'Raket',
                'stok'      => 8,
                'deskripsi' => 'Raket bulu tangkis ringan lengkap dengan grip.',
            ],
            [
                'nama_alat' => 'Bet Tenis Meja',
                'kategori'  => 'Raket',
                'stok'      => 4,
                'deskripsi' => 'Bet pingpong standar untuk permainan tunggal/ganda.',
            ],
            [
                'nama_alat' => 'Cone Latihan',
                'kategori'  => 'Perlengkapan',
                'stok'      => 10,
                'deskripsi' => 'Cone pembatas latihan kelincahan dan futsal.',
            ],
            [
                'nama_alat' => 'Papan Strategi',
                'kategori'  => 'Perlengkapan',
                'stok'      => 0,
                'deskripsi' => 'Papan taktik pelatih (stok 0 untuk uji badge Habis).',
            ],
        ];

        foreach ($data as $item) {
            AlatOlahraga::create($item); // simpan setiap data alat ke database
        }
    }
}