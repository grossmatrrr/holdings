<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HoldingsController;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');



    // Holdings Controller resources
    Route::get('preference', [HoldingsController::class, 'create'])->name('cread');
    Route::get('edit={id}', [HoldingsController::class, 'edit'])->name('edit');
    Route::post('store', [HoldingsController::class, 'store'])->name('store');
    Route::put('update={id}', [HoldingsController::class, 'update'])->name('update');
    Route::delete('destroy={id}', [HoldingsController::class, 'destroy'])->name('destroy');
    Route::resource('crud', HoldingsController::class);
});

require __DIR__.'/settings.php';
