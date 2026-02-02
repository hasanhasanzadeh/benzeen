<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CreditController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FuelPurchaseController;
use App\Http\Controllers\FuelSaleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TankController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('tanks', TankController::class)->except(['show']);
    Route::resource('purchases', FuelPurchaseController::class)->except(['show']);
    Route::resource('sales', FuelSaleController::class)->parameters(['sales' => 'sale'])->except(['show']);

    Route::get('credits', [CreditController::class, 'index'])->name('credits.index');
    Route::get('credits/{credit}', [CreditController::class, 'show'])->name('credits.show');
    Route::post('credits/{credit}/payments', [CreditController::class, 'storePayment'])->name('credits.payments.store');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
    Route::get('reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
});
