<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;

Route::get('/', [
    DashboardController::class,
    'index'
])->name('dashboard');

Route::get('/transactions', [
    TransactionController::class,
    'index'
])->name('transactions.index');

Route::post('/transactions', [
    TransactionController::class,
    'store'
])->name('transactions.store');


// Edit transaksi
Route::get('/transactions/{id}/edit', [
    TransactionController::class, 'edit'
])->name('transactions.edit');

// Update transaksi
Route::put('/transactions/{id}', [
    TransactionController::class, 'update'
])->name('transactions.update');

// Hapus transaksi
Route::delete('/transactions/{id}', [
    TransactionController::class, 'destroy'
])->name('transactions.destroy');

