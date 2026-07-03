<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use App\Models\Kategori;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    // Mengambil data real-time dari database langsung di dalam route
    $totalProduk = Product::count();
    $totalNilaiInventaris = Product::sum('price');
    $totalKategori = Kategori::count();

    return view('dashboard', compact('totalProduk', 'totalNilaiInventaris', 'totalKategori'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('kategori', KategoriController::class);
    Route::resource('produk', ProductController::class)->parameters(['produk' => 'product']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
