<?php

use App\Http\Controllers\PlaceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WeatherController;
use App\Models\Place;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $places = Place::all();

    return view('welcome', compact('places'));
});

Route::get('/dashboard', [WeatherController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/weather', [WeatherController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('weather.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/places', [PlaceController::class, 'store'])
        ->name('places.store');

    Route::delete('/places/{place}', [PlaceController::class, 'destroy'])
    ->name('places.destroy');

    Route::patch('/places/{place}/favorite', [PlaceController::class, 'toggleFavorite'])
    ->name('places.favorite');

    Route::patch('/places/{place}/daily-report', [PlaceController::class, 'toggleDailyReport'])
    ->name('places.daily-report');

    Route::get('/weather/export', [WeatherController::class, 'export'])
    ->name('weather.export');
        
});

require __DIR__.'/auth.php';