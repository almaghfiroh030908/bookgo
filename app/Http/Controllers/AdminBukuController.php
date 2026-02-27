<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class AdminBukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::all();
        return view('admin.buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('admin.buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'tahun' => 'nullable|integer|min:1900',
            'sinopsi' => 'nullable|string|max:5000',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $buku = new Buku();
        $buku->judul = $request->judul;
        $buku->penulis = $request->penulis;
        $buku->kategori = $request->kategori;
        $buku->stok = $request->stok;
        $buku->tahun = $request->tahun;
        $buku->sinopsi = $request->sinopsi;
        // Feature flags set by admin
        $buku->is_populer = $request->has('is_populer');
        $buku->is_rekomendasi = $request->has('is_rekomendasi');
        $buku->is_koleksi = $request->has('is_koleksi');
        
        // Handle file upload
        if ($request->hasFile('cover')) {
            try {
                $file = $request->file('cover');
                
                if ($file->isValid()) {
                    $filename = 'cover_' . time() . '.' . $file->getClientOriginalExtension();
                    $destination = storage_path('app/public/covers');
                    
                    if (!file_exists($destination)) {
                        mkdir($destination, 0755, true);
                    }
                    
                    if ($file->move($destination, $filename)) {
                        $buku->cover = 'covers/' . $filename;
                    }
                }
            } catch (\Exception $e) {
                // Jika upload gagal, tetap simpan buku tanpa cover
            }
        }
        
        $buku->save();

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit(Buku $buku)
    {
        return view('admin.buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'tahun' => 'nullable|integer|min:1900',
            'sinopsi' => 'nullable|string|max:5000',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $buku->judul = $request->judul;
        $buku->penulis = $request->penulis;
        $buku->kategori = $request->kategori;
        $buku->stok = $request->stok;
        $buku->tahun = $request->tahun;
        $buku->sinopsi = $request->sinopsi;
        // Feature flags set by admin
        $buku->is_populer = $request->has('is_populer');
        $buku->is_rekomendasi = $request->has('is_rekomendasi');
        $buku->is_koleksi = $request->has('is_koleksi');
        // Handle file upload
        if ($request->hasFile('cover')) {
            try {
                $file = $request->file('cover');
                
                if ($file->isValid()) {
                    // Hapus cover lama jika ada
                    if ($buku->cover) {
                        $oldFile = storage_path('app/public/' . $buku->cover);
                        if (file_exists($oldFile)) {
                            unlink($oldFile);
                        }
                    }
                    
                    $filename = 'cover_' . time() . '.' . $file->getClientOriginalExtension();
                    $destination = storage_path('app/public/covers');
                    
                    if (!file_exists($destination)) {
                        mkdir($destination, 0755, true);
                    }
                    
                    if ($file->move($destination, $filename)) {
                        $buku->cover = 'covers/' . $filename;
                    }
                }
            } catch (\Exception $e) {
                // Jika upload gagal, tetap simpan buku tanpa ubah cover
            }
        }
        
        $buku->save();

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();
        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil dihapus');
    }
}
