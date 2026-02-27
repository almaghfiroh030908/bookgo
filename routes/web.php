<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AdminBukuController;
use App\Http\Controllers\AdminPeminjamanController;
use App\Http\Controllers\AdminPengembalianController;
use App\Http\Controllers\AdminDendaController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminKelolAkunController;
use App\Http\Controllers\PetugasBukuController;
use App\Http\Controllers\PetugasPeminjamanController;
use App\Http\Controllers\PetugasPengembalianController;
use App\Http\Controllers\PetugasDendaController;
use App\Http\Controllers\VerifikasiKodeController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\SearchController;

/*
|--------------------------------------------------------------------------
| LANDING
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    // selalu tampilkan landing page di akses awal;
    // navbar sudah menangani tombol login agar tidak berganda ketika user sudah auth.
    return view('user.landing');
})->name('landing');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

// Login routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegistrasiForm'])->name('auth.registrasi')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('auth.registrasi.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

/*
|--------------------------------------------------------------------------
| USER AREA (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // HOME
    Route::get('/home', [\App\Http\Controllers\UserHomeController::class, 'index'])->name('user.home');

    // Koleksi (user)
    Route::get('/koleksi', [\App\Http\Controllers\UserKoleksiController::class, 'index'])->name('user.koleksi');

    // Profile (user)
    Route::get('/profile', [\App\Http\Controllers\UserProfileController::class, 'show'])->name('user.profile.show');
    Route::get('/profile/edit', [\App\Http\Controllers\UserProfileController::class, 'edit'])->name('user.profile.edit');
    Route::put('/profile', [\App\Http\Controllers\UserProfileController::class, 'update'])->name('user.profile.update');

    // SEARCH (PAKE CONTROLLER)
    Route::get('/search', [SearchController::class,'index'])->name('user.search');

    // DETAIL BUKU
    Route::get('/book/{id}', [\App\Http\Controllers\BukuController::class, 'show'])->name('user.book.detail');
    // API: get current stock for a book (used by detail page polling)
    Route::get('/api/book/{id}/stock', [\App\Http\Controllers\BukuController::class, 'stock'])->name('api.book.stock');
    // Borrow (user) - form and submit
    Route::get('/book/{id}/borrow', [\App\Http\Controllers\BukuController::class, 'borrowForm'])->name('user.book.borrow');
    Route::post('/book/{id}/borrow', [\App\Http\Controllers\BukuController::class, 'borrowStore'])->name('user.book.borrow.store');

    // Riwayat Peminjaman (user)
    Route::get('/riwayat', function () {
        $peminjamans = \App\Models\Peminjaman::where('user_id', auth()->id())->with('buku')->orderBy('tanggal_pinjam', 'desc')->get();
        return view('user.riwayat', compact('peminjamans'));
    })->name('user.riwayat');

    // Peminjaman receipt and status API
    Route::get('/peminjaman/{id}/bukti', [\App\Http\Controllers\PeminjamanController::class, 'showReceipt'])->name('user.peminjaman.bukti');
    Route::get('/peminjaman/{id}/review', [\App\Http\Controllers\PeminjamanController::class, 'showReviewForm'])->name('user.peminjaman.review');
    Route::get('/api/peminjaman/{id}/status', [\App\Http\Controllers\PeminjamanController::class, 'statusApi'])->name('api.peminjaman.status');
    Route::post('/peminjaman/{id}/return', [\App\Http\Controllers\PeminjamanController::class, 'submitReturn'])->name('user.peminjaman.return');
    Route::post('/peminjaman/{id}/review', [\App\Http\Controllers\PeminjamanController::class, 'submitReview'])->name('user.peminjaman.submit-review');

});

/*
|--------------------------------------------------------------------------
| ADMIN AREA (ROLE: ADMIN)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/api/low-stock-books', [AdminDashboardController::class, 'getLowStockBooks'])->name('admin.api.lowstock');
    
    // Buku Management
    Route::get('/admin/buku', [AdminBukuController::class, 'index'])->name('admin.buku.index');
    Route::get('/admin/buku/create', [AdminBukuController::class, 'create'])->name('admin.buku.create');
    Route::post('/admin/buku', [AdminBukuController::class, 'store'])->name('admin.buku.store');
    Route::get('/admin/buku/{buku}/edit', [AdminBukuController::class, 'edit'])->name('admin.buku.edit');
    Route::put('/admin/buku/{buku}', [AdminBukuController::class, 'update'])->name('admin.buku.update');
    Route::delete('/admin/buku/{buku}', [AdminBukuController::class, 'destroy'])->name('admin.buku.destroy');
    
    // Peminjaman Management
    Route::get('/admin/peminjaman', [AdminPeminjamanController::class, 'index'])->name('admin.peminjaman.index');
    Route::get('/admin/peminjaman/export/pdf', [AdminPeminjamanController::class, 'exportPDF'])->name('admin.peminjaman.exportPDF');
    Route::put('/admin/peminjaman/{peminjaman}/status', [AdminPeminjamanController::class, 'updateStatus'])->name('admin.peminjaman.updateStatus');
    
    // Pengembalian Management
    Route::get('/admin/pengembalian', [AdminPengembalianController::class, 'index'])->name('admin.pengembalian.index');
    Route::put('/admin/pengembalian/{peminjaman}/confirm', [AdminPengembalianController::class, 'confirm'])->name('admin.pengembalian.confirm');
    
    // Denda Management
    Route::get('/admin/denda', [AdminDendaController::class, 'index'])->name('admin.denda.index');
    Route::put('/admin/denda/{peminjaman}/update', [AdminDendaController::class, 'updateStatus'])->name('admin.denda.updateStatus');
    
    // Kelola User Management
    // redirect old kelolakun path to users page for compatibility/bookmarks
    Route::redirect('/admin/kelolakun', '/admin/users');
    // Users only
    Route::get('/admin/users', [AdminKelolAkunController::class, 'users'])->name('admin.users.index');
    Route::get('/admin/users/{user}/edit', [AdminKelolAkunController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [AdminKelolAkunController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [AdminKelolAkunController::class, 'destroy'])->name('admin.users.destroy');
    
    // Petugas management (separate page)
    Route::get('/admin/petugas-accounts', [AdminKelolAkunController::class, 'petugas'])->name('admin.petugas.index');
    Route::get('/admin/petugas/create', [AdminKelolAkunController::class, 'createPetugas'])->name('admin.petugas.create');
    Route::post('/admin/petugas', [AdminKelolAkunController::class, 'storePetugas'])->name('admin.petugas.store');
    Route::get('/admin/petugas/{user}/edit', [AdminKelolAkunController::class, 'editPetugas'])->name('admin.petugas.edit');
    Route::put('/admin/petugas/{user}', [AdminKelolAkunController::class, 'updatePetugas'])->name('admin.petugas.update');
    Route::delete('/admin/petugas/{user}', [AdminKelolAkunController::class, 'destroyPetugas'])->name('admin.petugas.destroy');
    
    // keep previous kelolakun endpoints as redirects for compatibility
    Route::redirect('/admin/kelolakun/{user}/edit', '/admin/users/{user}/edit');
    Route::redirect('/admin/kelolakun/{user}', '/admin/users/{user}');
});

/*
|--------------------------------------------------------------------------
| PETUGAS AREA (ROLE: PETUGAS)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/petugas/dashboard', function () {
        return view('petugas.dashboard');
    })->name('petugas.dashboard');
    
    // Buku Management
    Route::get('/petugas/buku', [PetugasBukuController::class, 'index'])->name('petugas.buku.index');
    Route::get('/petugas/buku/create', [PetugasBukuController::class, 'create'])->name('petugas.buku.create');
    Route::post('/petugas/buku', [PetugasBukuController::class, 'store'])->name('petugas.buku.store');
    Route::get('/petugas/buku/{buku}/edit', [PetugasBukuController::class, 'edit'])->name('petugas.buku.edit');
    Route::put('/petugas/buku/{buku}', [PetugasBukuController::class, 'update'])->name('petugas.buku.update');
    Route::delete('/petugas/buku/{buku}', [PetugasBukuController::class, 'destroy'])->name('petugas.buku.destroy');
    
    // Peminjaman Management
    Route::get('/petugas/peminjaman', [PetugasPeminjamanController::class, 'index'])->name('petugas.peminjaman.index');
    Route::put('/petugas/peminjaman/{peminjaman}/status', [PetugasPeminjamanController::class, 'updateStatus'])->name('petugas.peminjaman.updateStatus');
    
    // Verifikasi Kode
    Route::get('/petugas/verifikasi-kode', [VerifikasiKodeController::class, 'index'])->name('petugas.verifikasi-kode.index');
    Route::post('/petugas/verifikasi-kode/cek', [VerifikasiKodeController::class, 'cekKode'])->name('petugas.verifikasi-kode.cek');
    Route::post('/petugas/verifikasi-kode/{id}/pinjamkan', [VerifikasiKodeController::class, 'pinjamkan'])->name('petugas.verifikasi-kode.pinjamkan');
    
    // Verifikasi Kode Pengembalian
    Route::get('/petugas/verifikasi-kode-pengembalian', [VerifikasiKodeController::class, 'indexPengembalian'])->name('petugas.verifikasi-kode-pengembalian.index');
    Route::post('/petugas/verifikasi-kode-pengembalian/cek', [VerifikasiKodeController::class, 'cekKodePengembalian'])->name('petugas.verifikasi-kode-pengembalian.cek');
    Route::post('/petugas/verifikasi-kode-pengembalian/{id}/konfirmasi', [VerifikasiKodeController::class, 'konfirmasiPengembalian'])->name('petugas.verifikasi-kode-pengembalian.konfirmasi');
    
    // Pengembalian Management
    Route::get('/petugas/pengembalian', [PetugasPengembalianController::class, 'index'])->name('petugas.pengembalian.index');
    Route::put('/petugas/pengembalian/{peminjaman}/confirm', [PetugasPengembalianController::class, 'confirm'])->name('petugas.pengembalian.confirm');
    
    // Denda Management
    Route::get('/petugas/denda', [PetugasDendaController::class, 'index'])->name('petugas.denda.index');
    Route::put('/petugas/denda/{peminjaman}/update', [PetugasDendaController::class, 'updateStatus'])->name('petugas.denda.updateStatus');
});
