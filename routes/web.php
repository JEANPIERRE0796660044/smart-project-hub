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
    Route::post('/finance/categories', [WebController::class, 'storeFinanceCategory'])->name('finance.categories.store');
    Route::post('/finance/transactions', [WebController::class, 'storeFinanceTransaction'])->name('finance.transactions.store');
    Route::get('/dashboard', [WebController::class, 'dashboard'])->name('dashboard');
    Route::get('/projects', [WebController::class, 'projects'])->name('projects.index');
    Route::post('/projects', [WebController::class, 'storeProject'])->name('projects.store');
    Route::get('/tasks', [WebController::class, 'tasks'])->name('tasks.index');
    Route::post('/tasks', [WebController::class, 'storeTask'])->name('tasks.store');
});