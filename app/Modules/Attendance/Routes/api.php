<?php

use App\Modules\Attendance\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'auth:sanctum', 'tenant'])
    ->prefix('api/v1/attendance')
    ->group(function () {
        Route::get('/', [AttendanceController::class, 'index']);
        Route::post('/clock-in', [AttendanceController::class, 'clockIn']);
        Route::post('/clock-out', [AttendanceController::class, 'clockOut']);
        Route::get('/summary', [AttendanceController::class, 'summary']);
    });