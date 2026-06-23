<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/kategori', [DashboardController::class, 'kategori'])->name('kategori');
Route::get('/transaksi', [TransactionController::class, 'index'])->name('transaksi.index');
Route::post('/transaksi', [TransactionController::class, 'store'])->name('transaksi.store');
