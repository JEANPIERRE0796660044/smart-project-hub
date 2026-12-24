<?php

use App\Http\Controllers\Web\WebController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebController::class, 'home'])->name('home');
Route::get('/register', [WebController::class, 'registerForm'])->name('register');
Route::post('/register', [WebController::class, 'register'])->name('register.post');
Route::get('/login', [WebController::class, 'loginForm'])->name('login');
Route::post('/login', [WebController::class, 'login'])->name('login.post');
Route::post('/logout', [WebController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/finance', [WebController::class, 'finance'])->name('finance.index');
    Route::get('/attendance', [WebController::class, 'attendance'])->name('attendance.index');
    Route::get('/hr', [WebController::class, 'hr'])->name('hr.index');
    Route::get('/documents', [WebController::class, 'documents'])->name('documents.index');
    Route::get('/payroll', [WebController::class, 'payroll'])->name('payroll.index');
    Route::post('/payroll/periods', [WebController::class, 'storePayrollPeriod'])->name('payroll.periods.store');
    Route::post('/payroll/periods/{period}/generate', [WebController::class, 'generatePayroll'])->name('payroll.generate');
    Route::post('/payroll/payslips/{payslip}/paid', [WebController::class, 'markPayslipPaid'])->name('payroll.payslips.paid');
    Route::post('/documents/folders', [WebController::class, 'storeDocumentFolder'])->name('documents.folders.store');
    Route::post('/documents/upload', [WebController::class, 'uploadDocument'])->name('documents.upload');
    Route::get('/documents/{document}/download', [WebController::class, 'downloadDocument'])->name('documents.download');
    Route::post('/hr/departments', [WebController::class, 'storeDepartment'])->name('hr.departments.store');
    Route::post('/hr/employees', [WebController::class, 'storeEmployee'])->name('hr.employees.store');
    Route::get('/attendance/my', [WebController::class, 'myAttendance'])->name('attendance.my');
    Route::post('/attendance/clock-in', [WebController::class, 'clockIn'])->name('attendance.clock-in');
    Route::post('/attendance/clock-out', [WebController::class, 'clockOut'])->name('attendance.clock-out');
    Route::post('/finance/categories', [WebController::class, 'storeFinanceCategory'])->name('finance.categories.store');
    Route::post('/finance/transactions', [WebController::class, 'storeFinanceTransaction'])->name('finance.transactions.store');
    Route::get('/dashboard', [WebController::class, 'dashboard'])->name('dashboard');
    Route::get('/projects', [WebController::class, 'projects'])->name('projects.index');
    Route::post('/projects', [WebController::class, 'storeProject'])->name('projects.store');
    Route::get('/tasks', [WebController::class, 'tasks'])->name('tasks.index');
    Route::post('/tasks', [WebController::class, 'storeTask'])->name('tasks.store');
});