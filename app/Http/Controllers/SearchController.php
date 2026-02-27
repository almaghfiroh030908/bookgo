<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->q;

        $books = Buku::where('judul','LIKE','%'.$keyword.'%')
                    ->orWhere('penulis','LIKE','%'.$keyword.'%')
                    ->get();

        return view('user.search', compact('books','keyword'));
    }
}
