<?php

use App\Http\Controllers\FoodController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('foods.daily');
});

Route::prefix('foods')->name('foods.')->group(function () {
    Route::get('/add', [FoodController::class, 'create'])->name('create');
    Route::post('/add', [FoodController::class, 'store'])->name('store');
    Route::get('/daily', [FoodController::class, 'daily'])->name('daily');
    Route::post('/log', [FoodController::class, 'log'])->name('log');
    Route::delete('/log/{foodLog}', [FoodController::class, 'deleteLog'])->name('log.delete');
    Route::get('/search', [FoodController::class, 'search'])->name('search');
    Route::get('/units', [FoodController::class, 'getUnits'])->name('units');
    Route::get('/settings', [FoodController::class, 'settings'])->name('settings');
    Route::post('/settings', [FoodController::class, 'updateSettings'])->name('settings.update');
    Route::get('/{food}', [FoodController::class, 'show'])->name('show');
    Route::put('/{food}', [FoodController::class, 'update'])->name('update');
});
