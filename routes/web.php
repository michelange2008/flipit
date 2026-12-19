<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarteController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\LearningController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CarteController::class, 'index'])->name('home');
Route::middleware('guest')->group(function (): void {
    Route::get('/connexion', [AuthController::class, 'show'])->name('login');
    Route::post('/connexion', [AuthController::class, 'send'])->middleware('throttle:6,1')->name('login.send');
    Route::get('/connexion/code', [AuthController::class, 'challenge'])->name('login.verify');
    Route::post('/connexion/code', [AuthController::class, 'verify'])->middleware('throttle:10,1')->name('login.check');
});
Route::middleware('auth')->group(function (): void {
    Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');
    Route::get('/cartes/nouvelle', [CarteController::class, 'create'])->name('cards.create');
    Route::post('/cartes', [CarteController::class, 'store'])->name('cards.store');
    Route::get('/cartes/{carte}/modifier', [CarteController::class, 'edit'])->name('cards.edit');
    Route::put('/cartes/{carte}', [CarteController::class, 'update'])->name('cards.update');
    Route::delete('/cartes/{carte}', [CarteController::class, 'destroy'])->name('cards.destroy');
    Route::post('/apprendre', [LearningController::class, 'start'])->name('learning.start');
    Route::get('/apprendre/{learning}', [LearningController::class, 'show'])->name('learning.show');
    Route::post('/apprendre/{learning}', [LearningController::class, 'act'])->name('learning.act');
    Route::post('/jouer', [GameController::class, 'start'])->name('game.start');
    Route::get('/jouer/{game}', [GameController::class, 'show'])->name('game.show');
    Route::post('/jouer/{game}/retourner', [GameController::class, 'reveal'])->name('game.reveal');
    Route::post('/jouer/{game}/repondre', [GameController::class, 'answer'])->name('game.answer');
    Route::post('/jouer/{game}/terminer', [GameController::class, 'stop'])->name('game.stop');
});
