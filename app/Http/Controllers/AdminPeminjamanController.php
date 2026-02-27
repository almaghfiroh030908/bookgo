<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class AdminPeminjamanController extends Controller
{
    public function index()
    {
        // exclude items currently in return workflow; those are handled under pengembalian
        $peminjamans = Peminjaman::with('buku', 'user')
            ->whereNotIn('status', ['menunggu_pengembalian', 'disetujui_pengembalian'])
            ->get();
        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function updateStatus(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'status' => 'required|in:setuju,tolak,dipinjam,disetujui_pengembalian,kembali,terlambat',
        ]);

        $old = $peminjaman->status;
        $new = $request->status;

        // Prevent status change if already set
        if ($old === $new) {
            return redirect()->route('admin.peminjaman.index')
                ->with('error', 'Status sudah sama dengan status sebelumnya');
        }

        // If approving (ditinjau -> setuju)
        if ($old === 'ditinjau' && $new === 'setuju') {
            // generate kode when moving to setuju (only if not exists)
            if (empty($peminjaman->kode_peminjaman)) {
                $peminjaman->kode_peminjaman = $peminjaman->generateKodePeminjaman();
            }
            // decrement book stock if available
            if ($peminjaman->buku && $peminjaman->buku->stok > 0) {
                $peminjaman->buku->decrement('stok');
            }
        }

        // If rejecting (ditinjau -> tolak)
        if ($old === 'ditinjau' && $new === 'tolak') {
            // Just change status to tolak, no stock changes
            $peminjaman->kode_peminjaman = null;
        }

        // If changing from setuju to dipinjam
        if ($old === 'setuju' && $new === 'dipinjam') {
            // Stock already decremented, just update status
            // kode already generated
        }

        // If changing from setuju/dipinjam/menunggu_pengembalian to tolak (user cancels)
        if (($old === 'setuju' || $old === 'dipinjam' || $old === 'menunggu_pengembalian') && $new === 'tolak') {
            if ($peminjaman->buku) {
                $peminjaman->buku->increment('stok');
            }
            $peminjaman->kode_peminjaman = null;
        }

        // If approving return request (menunggu_pengembalian -> disetujui_pengembalian)
        if ($old === 'menunggu_pengembalian' && $new === 'disetujui_pengembalian') {
            // Generate kode pengembalian (replace peminjaman code)
            $peminjaman->kode_peminjaman = $peminjaman->generateKodePengembalian();
            // Stock NOT incremented yet - waits for actual return
        }

        // If changing from dipinjam/menunggu_pengembalian to kembali, increment stok
        if (($old === 'dipinjam' || $old === 'menunggu_pengembalian') && $new === 'kembali') {
            if ($peminjaman->buku) {
                $peminjaman->buku->increment('stok');
            }
            // remove kode after return
            $peminjaman->kode_peminjaman = null;
        }

        // If changing from disetujui_pengembalian to kembali, increment stok
        if ($old === 'disetujui_pengembalian' && $new === 'kembali') {
            if ($peminjaman->buku) {
                $peminjaman->buku->increment('stok');
            }
            $peminjaman->kode_peminjaman = null;
        }

        try {
            $peminjaman->status = $new;
            $peminjaman->save();

            return redirect()->route('admin.peminjaman.index')
                ->with('success', 'Status peminjaman berhasil diubah');
        } catch (\Illuminate\Database\QueryException $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                return redirect()->route('admin.peminjaman.index')
                    ->with('error', 'Kode peminjaman sudah terdaftar di sistem. Silakan hubungi administrator.');
            }
            throw $e;
        }
    }

    public function exportPDF()
    {
        $peminjamans = Peminjaman::with('buku', 'user')->get();
        
        $html = view('admin.peminjaman.pdf', compact('peminjamans'))->render();
        
        header('Content-Type: text/html; charset=utf-8');
        header('Content-Disposition: inline; filename="laporan-peminjaman.html"');
        
        return $html;
    }
}
