<?php

use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::get('categories', [ReportController::class, 'categories']);
    Route::get('reports/monthly', [ReportController::class, 'monthly']);
    Route::apiResource('transactions', TransactionController::class);
});
