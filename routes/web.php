<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MushroomController;
use App\Http\Controllers\MushroomdleController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/mushrooms');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/mushrooms', [MushroomController::class, 'index'])->name('mushrooms.index');
Route::get('/mushrooms/search', [MushroomController::class, 'search'])->name('mushrooms.search');

Route::get('/mushroomdle', [MushroomdleController::class, 'index'])->name('mushroomdle.index');
Route::post('/mushroomdle/guess', [MushroomdleController::class, 'guess'])->name('mushroomdle.guess');
Route::post('/mushroomdle/new', [MushroomdleController::class, 'newGame'])->name('mushroomdle.new');
Route::get('/mushroomdle/stats', [MushroomdleController::class, 'stats'])
    ->middleware('auth')
    ->name('mushroomdle.stats');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/mushrooms/create', [MushroomController::class, 'create'])->name('mushrooms.createform');
    Route::post('/mushrooms/store', [MushroomController::class, 'store'])->name('mushrooms.store');
    Route::get('/mushrooms/{mushroom}/edit', [MushroomController::class, 'edit'])->name('mushrooms.edit');
    Route::put('/mushrooms/{mushroom}', [MushroomController::class, 'update'])->name('mushrooms.update');
    Route::delete('/mushrooms/{mushroom}', [MushroomController::class, 'destroy'])->name('mushrooms.destroy');
});

Route::get('/mushrooms/{slug}', [MushroomController::class, 'info'])
    // ->whereNumber('id')
    ->name('mushrooms.info');


Route::get('/mushrooms/{mushroom}/edit', [MushroomController::class, 'edit'])
    ->name('mushrooms.edit');

Route::put('/mushrooms/{mushroom}', [MushroomController::class,'update'])
->name('mushrooms.update');

Route::delete('/mushrooms/{mushroom}', [MushroomController::class,'destroy'])
->name('mushrooms.destroy');

Route::get('/mushroomdle', [MushroomdleController::class, 'index'])->name('mushroomdle.index');
Route::post('/mushroomdle/guess', [MushroomdleController::class, 'guess'])->name('mushroomdle.guess');
Route::post('/mushroomdle/new', [MushroomdleController::class, 'newGame'])->name('mushroomdle.new');

