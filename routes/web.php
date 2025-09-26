<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\GameController;

Route::get('/', [GameController::class, 'start'])->name('game.start');      // start page
Route::post('/start', [GameController::class, 'begin'])->name('game.begin'); // create number, go to game

Route::get('/game', [GameController::class, 'index'])->name('game.index');   // guessing page
Route::post('/game/guess', [GameController::class, 'guess'])->name('game.guess');

