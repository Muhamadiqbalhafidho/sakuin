<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\SavingGoalController;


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

// TARGET TABUNGAN
Route::get('/saving-goals', [
    SavingGoalController::class, 'index'
])->name('saving-goals.index');

Route::post('/saving-goals', [
    SavingGoalController::class, 'store'
])->name('saving-goals.store');

Route::get('/saving-goals/{id}/edit', [
    SavingGoalController::class, 'edit'
])->name('saving-goals.edit');

Route::put('/saving-goals/{id}', [
    SavingGoalController::class, 'update'
])->name('saving-goals.update');

Route::delete('/saving-goals/{id}', [
    SavingGoalController::class, 'destroy'
])->name('saving-goals.destroy');

// Setor dan tarik tabungan
Route::post('/saving-goals/{id}/movement', [
    SavingGoalController::class, 'movement'
])->name('saving-goals.movement');
