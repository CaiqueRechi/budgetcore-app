<?php

use App\Http\Controllers\CashAccountController;
use App\Http\Controllers\CashMovementController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PayableController;
use App\Http\Controllers\ReceivableController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('cash-accounts', CashAccountController::class);
    Route::get('cash-movements/transfers/create', [CashMovementController::class, 'createTransfer'])
        ->name('cash-movements.transfers.create');
    Route::post('cash-movements/transfers', [CashMovementController::class, 'storeTransfer'])
        ->name('cash-movements.transfers.store');
    Route::resource('cash-movements', CashMovementController::class);
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('clients', ClientController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('payables', PayableController::class);
    Route::resource('receivables', ReceivableController::class);
});

require __DIR__.'/auth.php';
