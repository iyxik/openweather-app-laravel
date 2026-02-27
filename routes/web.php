<?php

use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Route;

Route::get('/weather', [WeatherController::class, 'index'])->name('weather');

// Optional: redirect / to weather
Route::get('/', fn() => redirect()->route('weather'));
