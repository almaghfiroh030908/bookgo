<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\JsonResponse;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Get books with low stock (5 or less)
        $bukuStokRendah = Buku::where('stok', '<=', 5)
            ->orderBy('stok', 'asc')
            ->get();

        return view('admin.dashboard', compact('bukuStokRendah'));
    }

    public function getLowStockBooks(): JsonResponse
    {
        $bukuStokRendah = Buku::where('stok', '<=', 5)
            ->orderBy('stok', 'asc')
            ->get(['id', 'judul', 'penulis', 'stok']);

        return response()->json($bukuStokRendah);
    }
}
