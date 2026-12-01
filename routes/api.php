<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TransactionController;

// Ringkasan keuangan
Route::get('/summary', [
    TransactionController::class,
    'summary'
]);

// Daftar transaksi
Route::get('/transactions', [
    TransactionController::class,
    'index'
]);

// Detail transaksi
Route::get('/transactions/{id}', [
    TransactionController::class,
    'show'
])->whereNumber('id');

// Tambah transaksi
Route::post('/transactions', [
    TransactionController::class,
    'store'
]);

// Edit transaksi
Route::put('/transactions/{id}', [
    TransactionController::class,
    'update'
])->whereNumber('id');

// Hapus transaksi
Route::delete('/transactions/{id}', [
    TransactionController::class,
    'destroy'
])->whereNumber('id');
