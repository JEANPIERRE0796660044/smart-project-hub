<?php

use App\Modules\Finance\Http\Controllers\FinanceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'auth:sanctum', 'tenant'])
    ->prefix('api/v1/finance')
    ->group(function () {
        Route::get('/categories', [FinanceController::class, 'categories']);
        Route::post('/categories', [FinanceController::class, 'storeCategory']);
        Route::get('/transactions', [FinanceController::class, 'index']);
        Route::post('/transactions', [FinanceController::class, 'store']);
        Route::get('/transactions/{transaction}', [FinanceController::class, 'show']);
        Route::patch('/transactions/{transaction}', [FinanceController::class, 'update']);
        Route::delete('/transactions/{transaction}', [FinanceController::class, 'destroy']);
        Route::get('/summary', [FinanceController::class, 'summary']);
    });
