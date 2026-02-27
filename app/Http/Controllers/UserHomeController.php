<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class UserHomeController extends Controller
{
    public function index()
    {
        // First, try to use admin-selected books. Fallback to automatic selection if not enough.
        $bukuPopuler = Buku::where('is_populer', true)->take(5)->get();

        if ($bukuPopuler->count() < 5) {
            $needed = 5 - $bukuPopuler->count();
            $excludeIds = $bukuPopuler->pluck('id')->toArray();
            $additional = Buku::all()->filter(function($buku) use ($excludeIds) {
                return !in_array($buku->id, $excludeIds);
            })->sortByDesc(function($buku) {
                return $buku->getAverageRating() ?? 0;
            })->take($needed)->values();

            $bukuPopuler = $bukuPopuler->concat($additional);
        }

        // Recommendations: admin-selected first, then random if needed
        $rekomendasi = Buku::where('is_rekomendasi', true)->take(5)->get();
        if ($rekomendasi->count() < 5) {
            $needed = 5 - $rekomendasi->count();
            $excludeIds = $rekomendasi->pluck('id')->toArray();
            $additional = Buku::whereNotIn('id', $excludeIds)->inRandomOrder()->limit($needed)->get();
            $rekomendasi = $rekomendasi->concat($additional);
        }

        return view('user.home', compact('bukuPopuler', 'rekomendasi'));
    }
}

