<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class UserKoleksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($qbuilder) use ($q) {
                $qbuilder->where('judul', 'like', "%{$q}%")
                         ->orWhere('penulis', 'like', "%{$q}%");
            });
        }

        $books = $query->orderBy('judul')->get();

        // collect distinct categories for filter buttons
        $categories = Buku::select('kategori')->distinct()->pluck('kategori');

        return view('user.koleksi', compact('books', 'categories'));
    }
}
