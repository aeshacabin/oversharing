<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/onboarding', [GameController::class, 'categories'])->name('onboarding.category');
Route::get('/onboarding/{category}', [GameController::class, 'identityForm'])
    ->whereIn('category', ['mahasiswa', 'dosen', 'staf'])
    ->name('onboarding.form');
Route::post('/onboarding', [GameController::class, 'storeIdentity'])->name('onboarding.store');

Route::get('/stage/{stage}', [GameController::class, 'show'])
    ->whereNumber('stage')
    ->name('stage.show');

Route::get('/result', [GameController::class, 'result'])->name('game.result');
Route::get('/preview-ui', function () {
    return view('welcome_v2');
})->name('welcome.v2');