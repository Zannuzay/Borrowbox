<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BorrowerController;
use App\Http\Controllers\BorrowingController;

// PANGGIL MODEL DATABASE DI SINI AGAR BISA DIHITUNG ANGKA ASLINYA
use App\Models\Item;       
use App\Models\Category;   
use App\Models\Borrower;   
use App\Models\Borrowing;  

// 1. HALAMAN UTAMA (Diakses pertama kali langsung ke login agar aman)
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. ROUTE DASHBOARD (Sekarang sudah otomatis menghitung data asli dari database!)
Route::get('/dashboard', function () {
    $totalBarang = Item::count();
    $totalKategori = Category::count();
    $totalPeminjam = Borrower::count();
    $totalTransaksi = Borrowing::count();

    // Mengirimkan hasil hitungan ke file resources/views/dashboard.blade.php
    return view('dashboard', compact('totalBarang', 'totalKategori', 'totalPeminjam', 'totalTransaksi'));
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. ROUTE DATA BARANG, KATEGORI, PEMINJAM & TRANSAKSI
Route::middleware('auth')->group(function () {
    Route::resource('items', ItemController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('borrowers', BorrowerController::class);
    Route::resource('borrowings', BorrowingController::class);
});

// 4. GERBANG LOGIN & REGISTER OTOMATIS (Bawaan Laravel Auth)
require __DIR__.'/auth.php';