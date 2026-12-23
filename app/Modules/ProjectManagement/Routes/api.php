<?php

use App\Modules\ProjectManagement\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'auth:sanctum', 'tenant'])
    ->prefix('api/v1/projects')
    ->group(function () {
        Route::get('/', [ProjectController::class, 'index']);
        Route::post('/', [ProjectController::class, 'store']);
        Route::get('/{project}', [ProjectController::class, 'show']);
        Route::patch('/{project}', [ProjectController::class, 'update']);
        Route::delete('/{project}', [ProjectController::class, 'destroy']);
    });
