<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ElectionController;

Route::get('/', function () {
    return redirect()->route('polling-unit.result');
});

Route::get('/polling-unit-result', [ElectionController::class, 'showPollingUnitResult'])
    ->name('polling-unit.result');

Route::get('/lga-result', [ElectionController::class, 'showLgaResult'])
    ->name('lga.result');

Route::get('/new-polling-unit', [ElectionController::class, 'createPollingUnit'])
    ->name('polling-unit.create');

Route::post('/new-polling-unit', [ElectionController::class, 'storePollingUnit'])
    ->name('polling-unit.store');
