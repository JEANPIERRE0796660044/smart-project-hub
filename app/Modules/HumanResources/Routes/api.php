<?php

use App\Modules\HumanResources\Http\Controllers\HRController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'auth:sanctum', 'tenant'])
    ->prefix('api/v1/hr')
    ->group(function () {
        Route::get('/departments', [HRController::class, 'departments']);
        Route::post('/departments', [HRController::class, 'storeDepartment']);
        Route::get('/employees', [HRController::class, 'employees']);
        Route::post('/employees', [HRController::class, 'storeEmployee']);
        Route::get('/employees/{employee}', [HRController::class, 'showEmployee']);
        Route::patch('/employees/{employee}', [HRController::class, 'updateEmployee']);
        Route::delete('/employees/{employee}', [HRController::class, 'destroyEmployee']);
        Route::get('/summary', [HRController::class, 'summary']);
    });