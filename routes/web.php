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
