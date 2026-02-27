<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    // Show receipt page for user (only owner)
    public function showReceipt($id)
    {
        $p = Peminjaman::with('buku')->findOrFail($id);
        $uid = \Illuminate\Support\Facades\Auth::id();
        if ($uid !== $p->user_id) {
            abort(403);
        }

        return view('user.peminjaman.bukti', compact('p'));
    }

    // API to return current status and kode for polling
    public function statusApi($id)
    {
        $p = Peminjaman::findOrFail($id);
        $uid = \Illuminate\Support\Facades\Auth::id();
        if ($uid !== $p->user_id) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        return response()->json([
            'id' => $p->id,
            'status' => $p->status,
            'kode_peminjaman' => $p->kode_peminjaman,
        ]);
    }

    // Submit return request
    public function submitReturn($id)
    {
        $p = Peminjaman::findOrFail($id);
        $uid = \Illuminate\Support\Facades\Auth::id();
        
        // Authorization check
        if ($uid !== $p->user_id) {
            abort(403);
        }

        // Check if status is 'dipinjam'
        if ($p->status !== 'dipinjam') {
            return redirect()->route('user.peminjaman.bukti', $p->id)
                ->with('error', 'Hanya buku yang sedang dipinjam dapat dikembalikan');
        }

        // Update status to 'menunggu_pengembalian'
        $p->status = 'menunggu_pengembalian';
        $p->save();

        return redirect()->route('user.peminjaman.bukti', $p->id)
            ->with('success', 'Permintaan pengembalian buku sudah diajukan! Menunggu persetujuan admin atau petugas.');
    }

    // Submit review and rating
    public function submitReview(Request $request, $id)
    {
        $p = Peminjaman::findOrFail($id);
        $uid = \Illuminate\Support\Facades\Auth::id();
        
        // Authorization check
        if ($uid !== $p->user_id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        // Check if status is 'kembali' (already returned)
        if ($p->status !== 'kembali') {
            return response()->json(['message' => 'Buku belum dikembalikan'], 400);
        }

        // Check if already reviewed
        if ($p->rating) {
            return response()->json(['message' => 'Anda sudah memberikan ulasan untuk peminjaman ini'], 400);
        }

        // Validate input
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        // Update peminjaman with rating and review
        $p->rating = $request->input('rating');
        $p->review = $request->input('review') ?: null;
        $p->save();

        return response()->json([
            'message' => 'Ulasan berhasil disimpan',
            'rating' => $p->rating,
            'review' => $p->review,
        ]);
    }

    // Show review form page for a peminjaman (user)
    public function showReviewForm($id)
    {
        $p = Peminjaman::with('buku')->findOrFail($id);
        $uid = \Illuminate\Support\Facades\Auth::id();
        if ($uid !== $p->user_id) {
            abort(403);
        }

        return view('user.peminjaman.review', compact('p'));
    }
}