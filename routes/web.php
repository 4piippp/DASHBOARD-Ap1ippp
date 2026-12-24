<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/sales', [DashboardController::class, 'sales'])->name('sales.index');
    Route::post('/sales', [DashboardController::class, 'storeSale'])->name('sales.store');
    Route::patch('/sales/{sale}/status', [DashboardController::class, 'updateSaleStatus'])->name('sales.status');
    Route::get('/sales/export', [DashboardController::class, 'exportSales'])->name('sales.export');

    Route::get('/sales-people', [DashboardController::class, 'salesPeople'])->name('sales-people.index');
    Route::post('/sales-people', [DashboardController::class, 'storeSalesPerson'])->name('sales-people.store');

    Route::get('/protection', [DashboardController::class, 'protection'])->name('protection.index');
    Route::post('/protection', [DashboardController::class, 'storeProtection'])->name('protection.store');

    Route::get('/incentives', [DashboardController::class, 'incentives'])->name('incentives.index');

    Route::get('/growth', [DashboardController::class, 'growth'])->name('growth.index');

    Route::get('/management', [DashboardController::class, 'management'])->name('management.index');
    Route::post('/management/products', [DashboardController::class, 'storeProduct'])->name('management.products.store');
    Route::patch('/management/targets/{target}', [DashboardController::class, 'updateTarget'])->name('management.targets.update');
});
