<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PetugasPeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with('buku', 'user')
            ->whereNotIn('status', ['menunggu_pengembalian', 'disetujui_pengembalian'])
            ->get();
        return view('petugas.peminjaman.index', compact('peminjamans'));
    }

    public function updateStatus(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'status' => 'required|in:setuju,tolak,dipinjam,disetujui_pengembalian,kembali,terlambat',
        ]);

        $peminjaman->update(['status' => $request->status]);

        return redirect()->route('petugas.peminjaman.index')->with('success', 'Status peminjaman berhasil diubah');
    }
}
