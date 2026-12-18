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

Route::get('/stage/4-coba', [GameController::class, 'showStage4Coba'])
    ->name('stage.four.coba');
Route::get('/stage/{stage}', [GameController::class, 'show'])
    ->whereNumber('stage')
    ->name('stage.show');

Route::get('/result', [GameController::class, 'result'])->name('game.result');

Route::post('/game-log/score', [GameController::class, 'storeStageLog'])->name('game.log.score');
Route::get('/game-log', [GameController::class, 'logs'])->name('game.log.index');