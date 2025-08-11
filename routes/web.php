<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\TeamController;
use App\Http\Middleware\GuestMiddleware;
use Illuminate\Support\Facades\Route;


Route::get('/', [MainController::class, 'home'])->name('home');

Route::get('ligue', [MainController::class, 'ligue'])->name('ligue');
Route::get('match', [MainController::class, 'match'])->name('match');

Route::middleware([GuestMiddleware::class])->group(function () {
    Route::get('/', [MainController::class, 'home'])->name('home');
    Route::get('/login', [MainController::class, 'login'])->name('login');

    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::get('/admin', [MainController::class, 'admin'])->name('admin')->middleware("auth");
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


Route::resource('teams', TeamController::class)->except(['show'])->middleware('auth');
Route::get('/teams/{team}', [TeamController::class, 'show'])->name('teams.show');

Route::resource('competitions', CompetitionController::class)->except(['show'])->middleware('auth');
Route::get('/competitions/{competition}', [CompetitionController::class, 'show'])->name('competitions.show');

Route::resource('players', PlayerController::class)->except(['show'])->middleware('auth');
Route::get('/players/{player}', [PlayerController::class, 'show'])->name('players.show');

Route::resource('goals', GoalController::class)->except(['show'])->middleware('auth');
Route::get('/goals/{goal}', [GoalController::class, 'show'])->name('goals.show');