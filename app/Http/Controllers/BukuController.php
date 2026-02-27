<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;

class BukuController extends Controller
{
    public function show($id)
    {
        $buku = Buku::findOrFail($id);
        
        // Get all reviews for this book (with rating and review text)
        $reviews = Peminjaman::where('buku_id', $buku->id)
            ->whereIn('status', ['kembali', 'terlambat'])
            ->whereNotNull('rating')
            ->with('user')
            ->orderBy('updated_at', 'desc')
            ->get();
        
        return view('user.buku.detail', compact('buku', 'reviews'));
    }

    // API endpoint to return current stock for a book (used for real-time status)
    public function stock($id)
    {
        $buku = Buku::find($id);

        if (! $buku) {
            return response()->json(['error' => 'Buku tidak ditemukan'], 404);
        }

        return response()->json(['id' => $buku->id, 'stok' => (int) $buku->stok]);
    }

    public function search(Request $request)
    {
        $keyword = $request->q;

        $books = Buku::where('judul', 'LIKE', "%$keyword%")
                    ->orWhere('penulis', 'LIKE', "%$keyword%")
                    ->get();

        return view('user.search', compact('books','keyword'));
    }

    // Show borrow form
    public function borrowForm($id)
    {
        $buku = Buku::findOrFail($id);
        return view('user.peminjaman.create', compact('buku'));
    }

    // Store borrow request
    public function borrowStore(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        if (($buku->stok ?? 0) < 1) {
            return redirect()->back()->with('error', 'Stok buku sedang habis.');
        }

        $request->validate([
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'agree' => 'accepted',
        ]);

        $uid = \Illuminate\Support\Facades\Auth::id();
        // Insert with NULL for `kode_peminjaman`. The migration makes the
        // column nullable so this will not violate the DB constraint.
        $peminjaman = Peminjaman::create([
            'kode_peminjaman' => null,
            'buku_id' => $buku->id,
            'user_id' => $uid,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'ditinjau',
        ]);

        // Do NOT decrement stock yet — wait for admin/petugas confirmation

        return redirect()->route('user.peminjaman.bukti', $peminjaman->id)->with('success', 'Peminjaman diajukan. Menunggu konfirmasi petugas.');
    }
}
