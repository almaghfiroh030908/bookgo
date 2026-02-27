<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class AdminPengembalianController extends Controller
{
    public function index()
    {
        // Get loans with different statuses
        $pengembaliaan = Peminjaman::with('buku', 'user')
            ->whereIn('status', ['dipinjam', 'terlambat', 'menunggu_pengembalian', 'disetujui_pengembalian'])
            ->get();
        
        return view('admin.pengembalian.index', compact('pengembaliaan'));
    }

    public function confirm(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            // allow approving return separately
            'status' => 'required|in:dipinjam,terlambat,menunggu_pengembalian,disetujui_pengembalian,kembali',
        ]);

        $oldStatus = $peminjaman->status;
        $newStatus = $request->status;

        // Update status
        $peminjaman->update(['status' => $newStatus]);

        // If changing to 'kembali' (returned), increment book stock
        if ($newStatus === 'kembali' && $oldStatus !== 'kembali') {
            if ($peminjaman->buku) {
                $peminjaman->buku->increment('stok');
            }
        }
        // If changing from 'kembali' to another status, decrement book stock
        else if ($oldStatus === 'kembali' && $newStatus !== 'kembali') {
            if ($peminjaman->buku) {
                $peminjaman->buku->decrement('stok');
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Status berhasil diubah']);
        }

        return redirect()->route('admin.pengembalian.index')->with('success', 'Status pengembalian berhasil diubah');
    }
}
