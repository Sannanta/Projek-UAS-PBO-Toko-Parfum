<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\Product; 
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AuthController; // <--- WAJIB DITAMBAHKAN

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- BAGIAN 1: RUTE PUBLIK (Bisa diakses siapa saja) ---
// Halaman Login & Proses Logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// --- BAGIAN 2: RUTE PRIVAT (Harus Login Dulu) ---
// Semua rute di dalam group ini DILINDUNGI oleh middleware 'auth'
Route::middleware(['auth'])->group(function () {

    // 1. Dashboard (Halaman Awal)
    Route::get('/', function () {
        $total_produk = Product::count();
        $total_stok = Product::sum('stock');
        return view('dashboard', compact('total_produk', 'total_stok'));
    });

    // 2. Manajemen Produk (CRUD)
    Route::resource('products', ProductController::class);

    // 3. Transaksi / Kasir
    Route::controller(TransactionController::class)->group(function() {
        Route::get('/transactions', 'index')->name('transactions.index');
        Route::get('/transactions/add/{id}', 'addToCart')->name('transactions.add');
        Route::get('/transactions/decrease/{id}', 'decreaseCart')->name('transactions.decrease'); 
        Route::get('/transactions/remove/{id}', 'removeCart')->name('transactions.remove');
        Route::get('/transactions/reset', 'resetCart')->name('transactions.reset');
        
        // Checkout (GET & POST)
        Route::any('/transactions/checkout', 'checkout')->name('transactions.checkout');
        
        // Route Riwayat & Cetak
        Route::get('/transactions/history', 'history')->name('transactions.history');
        Route::get('/transactions/print/{id}', 'print')->name('transactions.print');

        // Hapus Riwayat
        Route::delete('/transactions/delete/{id}', 'destroy')->name('transactions.destroy');
    });

});