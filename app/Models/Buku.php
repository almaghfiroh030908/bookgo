<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $fillable = [
        'judul',
        'penulis',
        'kategori',
        'stok',
        'tahun',
        'cover',
        'is_populer',
        'is_rekomendasi',
        'is_koleksi',
        'sinopsi',
    ];

    protected $casts = [
        'is_populer' => 'boolean',
        'is_rekomendasi' => 'boolean',
        'is_koleksi' => 'boolean',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function getAverageRating()
    {
        $ratings = $this->peminjaman()
            ->whereNotNull('rating')
            ->pluck('rating');
        
        if ($ratings->isEmpty()) {
            return null;
        }
        
        return round($ratings->average(), 1);
    }

    public function hasRating()
    {
        return $this->peminjaman()->whereNotNull('rating')->exists();
    }
}

