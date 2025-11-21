<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/login');
}); // Redirect root ke login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['penjual'])->group(function () {
    Route::get('/penjual/dashboard', function () {
        return view('penjual.dashboard');
    });

    // Create (Tambah)
    Route::get('/penjual/produk/create', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/penjual/produk', [ProdukController::class, 'store'])->name('produk.store');

    // Edit (Ubah)
    Route::get('/penjual/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/penjual/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
});


Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });

    // Edit (Admin boleh edit data produk kalau ada yg salah)
    Route::get('/admin/produk/{id}/edit', [ProdukController::class, 'edit']); // Form Edit
    Route::put('/admin/produk/{id}', [ProdukController::class, 'update']);    // Proses Update

    // Delete (Hapus)
    Route::delete('/admin/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');
});


Route::middleware(['pembeli'])->group(function () {
    Route::get('/pembeli/dashboard', function () {
        return view('pembeli.dashboard');
    });

    // Lihat Produk
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');

    // Masuk Keranjang
    Route::post('/keranjang/{id}', [KeranjangController::class, 'store'])->name('keranjang.store');
});
