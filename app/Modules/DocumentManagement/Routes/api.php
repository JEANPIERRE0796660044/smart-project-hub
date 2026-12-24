<?php

use App\Modules\DocumentManagement\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'auth:sanctum', 'tenant'])
    ->prefix('api/v1/documents')
    ->group(function () {
        Route::get('/folders', [DocumentController::class, 'folders']);
        Route::post('/folders', [DocumentController::class, 'storeFolder']);
        Route::get('/', [DocumentController::class, 'index']);
        Route::post('/', [DocumentController::class, 'store']);
        Route::get('/{document}/download', [DocumentController::class, 'download']);
        Route::delete('/{document}', [DocumentController::class, 'destroy']);
    });