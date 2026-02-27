<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'kode_peminjaman',
        'buku_id',
        'user_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'rating',
        'review',
    ];

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generate kode peminjaman dengan format BG-YYYYMMDD-[buku_id]
     * Contoh: BG-20260225-13
     */
    public function generateKodePeminjaman()
    {
        if ($this->buku) {
            $tanggal = Carbon::parse($this->tanggal_pinjam)->format('Ymd');
            $buku_id = str_pad($this->buku->id, 2, '0', STR_PAD_LEFT);
            return "BG-{$tanggal}-{$buku_id}";
        }
        return null;
    }

    /**
     * Generate kode pengembalian dengan format BG-YYYYMMDD-[kode_buku]
     * Gunakan tanggal pengembalian real-time (hari saat ini)
     * Contoh: BG-20260225-01
     */
    public function generateKodePengembalian()
    {
        if ($this->buku) {
            $tanggal = Carbon::now()->format('Ymd');
            $buku_id = str_pad($this->buku->id, 2, '0', STR_PAD_LEFT);
            return "BG-{$tanggal}-{$buku_id}";
        }
        return null;
    }
}
