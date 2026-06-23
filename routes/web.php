<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\TransactionController;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return \Inertia\Inertia::render('Dashboard', [
            'totalTransactions' => \App\Models\Transaction::count(),
            'totalProducts' => \App\Models\Master::count(),
        ]);
    })->name('dashboard');
    Route::resource('masters', MasterController::class);
    Route::resource('transactions', TransactionController::class);
});

require __DIR__.'/settings.php';
