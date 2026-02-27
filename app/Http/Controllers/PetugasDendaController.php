<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PetugasDendaController extends Controller
{
    public function index()
    {
        // Get all loans to calculate fines
        $dendas = Peminjaman::with('buku', 'user')
            ->get()
            ->map(function ($peminjaman) {
                // Calculate days overdue
                $daysLate = 0;
                if ($peminjaman->tanggal_kembali && \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->isPast()) {
                    $daysLate = \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->diffInDays(\Carbon\Carbon::now());
                }
                
                // Add fine calculation to the model
                $peminjaman->hari_terlambat = $daysLate;
                $peminjaman->nominal_denda = $daysLate > 0 ? $daysLate * 5000 : 0;
                $peminjaman->status_pembayaran = $peminjaman->status_denda ?? 'belum_dibayar';
                
                return $peminjaman;
            })
            ->filter(function ($peminjaman) {
                // Only show if there's a fine
                return $peminjaman->hari_terlambat > 0;
            });
        
        return view('petugas.denda.index', compact('dendas'));
    }

    public function updateStatus(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'status_pembayaran' => 'required|in:belum_dibayar,lunas',
        ]);

        $peminjaman->update(['status_denda' => $request->status_pembayaran]);

        return redirect()->route('petugas.denda.index')->with('success', 'Status denda berhasil diubah');
    }
}
