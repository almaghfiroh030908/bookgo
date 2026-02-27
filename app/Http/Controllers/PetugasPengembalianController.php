<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PetugasPengembalianController extends Controller
{
    public function index()
    {
        // Get loans with status 'terlambat' or those that need to be returned
        $pengembalians = Peminjaman::with('buku', 'user')
            ->whereIn('status', ['dipinjam', 'terlambat', 'menunggu_pengembalian', 'disetujui_pengembalian'])
            ->get();
        
        return view('petugas.pengembalian.index', compact('pengembalians'));
    }

    public function confirm(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'denda' => 'nullable|numeric|min:0',
        ]);

        // Update status to 'kembali' (returned)
        $peminjaman->update(['status' => 'kembali']);

        // Update book stock back
        if ($peminjaman->buku) {
            $peminjaman->buku->increment('stok');
        }

        return redirect()->route('petugas.pengembalian.index')->with('success', 'Pengembalian buku berhasil dicatat');
    }
}
