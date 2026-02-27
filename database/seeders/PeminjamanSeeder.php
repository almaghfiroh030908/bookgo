<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $peminjamans = [
            [
                'kode_peminjaman' => 'JWW-20260320-782',
                'buku_id' => 1,
                'user_id' => 3,
                'tanggal_pinjam' => '2026-01-27',
                'tanggal_kembali' => '2026-01-31',
                'status' => 'dipinjam',
            ],
            [
                'kode_peminjaman' => 'JWW-20260320-783',
                'buku_id' => 2,
                'user_id' => 3,
                'tanggal_pinjam' => '2026-01-27',
                'tanggal_kembali' => '2026-01-31',
                'status' => 'terlambat',
            ],
            [
                'kode_peminjaman' => 'JWW-20260320-784',
                'buku_id' => 3,
                'user_id' => 3,
                'tanggal_pinjam' => '2026-01-27',
                'tanggal_kembali' => '2026-01-31',
                'status' => 'kembali',
            ],
            [
                'kode_peminjaman' => 'JWW-20260320-785',
                'buku_id' => 4,
                'user_id' => 3,
                'tanggal_pinjam' => '2026-01-27',
                'tanggal_kembali' => '2026-01-31',
                'status' => 'kembali',
            ],
        ];

        foreach ($peminjamans as $peminjaman) {
            Peminjaman::create($peminjaman);
        }
    }
}
