<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $bukus = [
            [
                'judul' => 'Anonymous Crush',
                'penulis' => 'HanilFiah',
                'kategori' => 'Fiksi Romance',
                'stok' => 12,
                'tahun' => 2023,
            ],
            [
                'judul' => 'Laut Bercerita',
                'penulis' => 'Leila S. Chudori',
                'kategori' => 'Fiksi Sejarah',
                'stok' => 8,
                'tahun' => 2017,
            ],
            [
                'judul' => 'Cantik Itu Luka',
                'penulis' => 'Eka Kurniawan',
                'kategori' => 'Fiksi Sejarah, Romansa',
                'stok' => 5,
                'tahun' => 2002,
            ],
            [
                'judul' => 'Risol Mas Marvel',
                'penulis' => 'Anita Firdaus',
                'kategori' => 'Fiksi Romance',
                'stok' => 10,
                'tahun' => 2022,
            ],
            [
                'judul' => 'Act Of Money',
                'penulis' => 'Dinda Delvira',
                'kategori' => 'Fiksi Romance',
                'stok' => 7,
                'tahun' => 2021,
            ],
        ];

        foreach ($bukus as $buku) {
            Buku::create($buku);
        }
    }
}
