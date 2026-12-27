<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/budgets', [DashboardController::class, 'saveBudget'])->name('budgets.save');
Route::resource('transactions', TransactionController::class)->only(['index', 'store', 'destroy']);
