<?php

use App\Http\Controllers\BusinessController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/health-check', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
    ]);
})->name('health-check');

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

// Business Dashboard - main functionality
Route::get('dashboard', [BusinessController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Business Management Routes (Protected)
Route::middleware(['auth', 'verified'])->group(function () {
    // Business Reports
    Route::resource('reports', ReportController::class)->only(['index']);

    // Customer & Supplier Management
    Route::resource('customers', CustomerController::class);

    // Product & Inventory Management
    Route::resource('products', ProductController::class);

    // Transaction Management (Sales & Purchases)
    Route::resource('transactions', TransactionController::class);

    // Finance Management
    Route::resource('finance', FinanceController::class);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
