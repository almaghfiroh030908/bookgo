<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Halaman Home User (Dashboard)
     */
    public function home()
    {
        $user = Auth::user();

        // sementara dummy dulu
        $borrowedCount = 0;

        return view('user.home', compact('user', 'borrowedCount'));
    }

    /**
     * Halaman daftar buku yang dipinjam user
     * (JANGAN DIPAKE DULU KALO TABEL BELUM FIX)
     */
    public function bukuDipinjam()
    {
        return view('books.dipinjam', [
            'borrowedBooks' => []
        ]);
    }
}
