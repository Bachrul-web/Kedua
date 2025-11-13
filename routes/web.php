<?php

namespace App;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Kaling\KalingDataController;
use App\Http\Controllers\Pkk\PkkDataController;
use App\Http\Controllers\DataEntryController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome-split');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Kaling
    Route::middleware('role:kaling')->prefix('kaling')->name('kaling.')->group(function(){
        Route::resource('data', KalingDataController::class);
    });

    // Pkk
    Route::middleware('role:pkk')->prefix('pkk')->name('pkk.')->group(function(){
        Route::resource('data', PkkDataController::class);
    });
    // Data Entry
    Route::post('/data', [DataEntryController::class, 'store'])->name('data.store');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
    


require __DIR__.'/auth.php';
