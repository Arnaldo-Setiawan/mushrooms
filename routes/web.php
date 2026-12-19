<?php

use App\Http\Controllers\MushroomController;
use App\Http\Controllers\MushroomdleController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/mushrooms');

Route::get('/mushrooms', [MushroomController::class, 'index'])->name('mushrooms.index');
Route::get('/mushrooms/search', [MushroomController::class, 'search'])->name('mushrooms.search');
Route::get('/mushrooms/create',[MushroomController::class,'create'])->name('mushrooms.createform');
Route::post('/processForm', [MushroomController::class,'processForm']);

Route::get('/mushrooms/{slug}', [MushroomController::class, 'info'])
    ->name('mushrooms.info');

Route::get('/mushroomdle', [MushroomdleController::class, 'index'])->name('mushroomdle.index');
Route::post('/mushroomdle/guess', [MushroomdleController::class, 'guess'])->name('mushroomdle.guess');
Route::post('/mushroomdle/new', [MushroomdleController::class, 'newGame'])->name('mushroomdle.new');

