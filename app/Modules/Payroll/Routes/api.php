<?php

use App\Modules\Payroll\Http\Controllers\PayrollController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'auth:sanctum', 'tenant'])
    ->prefix('api/v1/payroll')
    ->group(function () {
        Route::get('/periods', [PayrollController::class, 'periods']);
        Route::post('/periods', [PayrollController::class, 'storePeriod']);
        Route::post('/periods/{period}/generate', [PayrollController::class, 'generatePayslips']);
        Route::get('/payslips', [PayrollController::class, 'payslips']);
        Route::post('/payslips/{payslip}/approve', [PayrollController::class, 'approve']);
        Route::post('/payslips/{payslip}/mark-paid', [PayrollController::class, 'markPaid']);
        Route::get('/summary', [PayrollController::class, 'summary']);
    });