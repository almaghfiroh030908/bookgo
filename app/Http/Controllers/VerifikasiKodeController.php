<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class VerifikasiKodeController extends Controller
{
    public function index()
    {
        return view('petugas.verifikasi-kode');
    }

    public function cekKode(Request $request)
    {
        $request->validate([
            'kode' => 'required|string',
        ]);

        $kode = $request->kode;

        // Cari peminjaman berdasarkan kode
        $peminjaman = Peminjaman::with('buku', 'user')
            ->where('kode_peminjaman', $kode)
            ->first();

        if (!$peminjaman) {
            return response()->json([
                'success' => false,
                'message' => 'Kode peminjaman tidak ditemukan',
                'data' => null,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kode ditemukan',
            'data' => [
                'id' => $peminjaman->id,
                'kode' => $peminjaman->kode_peminjaman,
                'nama_peminjam' => $peminjaman->user->name,
                'email_peminjam' => $peminjaman->user->email,
                'judul_buku' => $peminjaman->buku->judul,
                'penulis_buku' => $peminjaman->buku->penulis ?? '-',
                'tanggal_pinjam' => $peminjaman->tanggal_pinjam,
                'tanggal_kembali' => $peminjaman->tanggal_kembali,
                'status' => $peminjaman->status,
                'status_label' => $this->getStatusLabel($peminjaman->status),
            ],
        ]);
    }

    private function getStatusLabel($status)
    {
        return match($status) {
            'ditinjau' => 'Menunggu Konfirmasi',
            'setuju' => 'Disetujui',
            'tolak' => 'Ditolak',
            'dipinjam' => 'Sedang Dipinjam',
            'terlambat' => 'Terlambat',
            'kembali' => 'Sudah Dikembalikan',
            default => ucfirst($status),
        };
    }

    public function pinjamkan(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Hanya bisa pinjamkan jika status setuju atau ditinjau
        if (!in_array($peminjaman->status, ['setuju', 'ditinjau'])) {
            return response()->json([
                'success' => false,
                'message' => 'Peminjaman tidak dapat dipinjamkan dengan status saat ini',
            ], 400);
        }

        // Update status ke dipinjam dan kurangi stok
        $peminjaman->status = 'dipinjam';
        $peminjaman->save();

        if ($peminjaman->buku && $peminjaman->buku->stok > 0) {
            $peminjaman->buku->decrement('stok');
        }

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil dipinjamkan!',
        ]);
    }

    /**
     * Halaman verifikasi kode pengembalian
     */
    public function indexPengembalian()
    {
        return view('petugas.verifikasi-kode-pengembalian');
    }

    /**
     * Cek kode pengembalian
     */
    public function cekKodePengembalian(Request $request)
    {
        $request->validate([
            'kode' => 'required|string',
        ]);

        $kode = $request->kode;

        // Cari peminjaman berdasarkan kode pengembalian
        $peminjaman = Peminjaman::with('buku', 'user')
            ->where('kode_peminjaman', $kode)
            ->whereIn('status', ['disetujui_pengembalian'])
            ->first();

        if (!$peminjaman) {
            return response()->json([
                'success' => false,
                'message' => 'Kode pengembalian tidak ditemukan atau belum disetujui',
                'data' => null,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kode ditemukan',
            'data' => [
                'id' => $peminjaman->id,
                'kode' => $peminjaman->kode_peminjaman,
                'nama_peminjam' => $peminjaman->user->name,
                'email_peminjam' => $peminjaman->user->email,
                'judul_buku' => $peminjaman->buku->judul,
                'penulis_buku' => $peminjaman->buku->penulis ?? '-',
                'tanggal_pinjam' => $peminjaman->tanggal_pinjam,
                'tanggal_kembali' => $peminjaman->tanggal_kembali,
                'status' => $peminjaman->status,
                'status_label' => $this->getStatusLabel($peminjaman->status),
            ],
        ]);
    }

    /**
     * Konfirmasi pengembalian
     */
    public function konfirmasiPengembalian(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Hanya bisa konfirmasi jika status disetujui_pengembalian
        if ($peminjaman->status !== 'disetujui_pengembalian') {
            return response()->json([
                'success' => false,
                'message' => 'Pengembalian tidak dapat dikonfirmasi dengan status saat ini',
            ], 400);
        }

        // Update status ke kembali dan increment stok
        $peminjaman->status = 'kembali';
        $peminjaman->save();

        if ($peminjaman->buku) {
            $peminjaman->buku->increment('stok');
        }

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil dikembalikan!',
        ]);
    }
}
