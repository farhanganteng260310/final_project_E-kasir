<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;
use App\Models\Product;
use App\Models\Transaction;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $totalProduk = Product::sum('stok');
    $totalTransaksi = Transaction::count();
    $pendapatan = Transaction::sum('total');
    return view('dashboard', compact('totalProduk', 'totalTransaksi', 'pendapatan'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});

Route::get('/transaksi', [TransactionController::class, 'index'])
    ->middleware(['auth'])
    ->name('transaksi');



Route::middleware('auth')->group(function () {
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transaksi');
    Route::post('/transaksi/tambah/{product}', [TransactionController::class, 'add'])->name('transaksi.add');
    Route::post('/transaksi/kurang/{product}', [TransactionController::class, 'decrease'])->name('transaksi.decrease');
    Route::post('/transaksi/checkout', [TransactionController::class, 'checkout'])->name('transaksi.checkout');
    Route::get('/histori-transaksi', [TransactionController::class, 'history'])->name('transaksi.history');
    Route::get('/histori-transaksi/{transaction}', [TransactionController::class, 'show'])->name('transaksi.show');
    Route::delete('/histori-transaksi/{transaction}', [TransactionController::class, 'destroy'])->name('transaksi.destroy');
});

require __DIR__.'/auth.php';
