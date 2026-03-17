<?php

use App\Http\Controllers\Admin\ServiceRequestAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/requests', [ServiceRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/create', [ServiceRequestController::class, 'create'])->name('requests.create');
    Route::post('/requests', [ServiceRequestController::class, 'store'])->name('requests.store');

    Route::get('/calculator', [CalculatorController::class, 'index'])->name('calculator.index');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/requests', [ServiceRequestAdminController::class, 'index'])->name('requests.index');
        Route::patch('/requests/{serviceRequest}/status', [ServiceRequestAdminController::class, 'updateStatus'])->name('requests.status');
        Route::post('/requests/{serviceRequest}/comments', [ServiceRequestAdminController::class, 'addComment'])->name('requests.comments');
    });
});
