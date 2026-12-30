<?php

use App\Http\Controllers\QuoteController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing');
Route::post('/cotizaciones', [QuoteController::class, 'store'])->middleware('throttle:10,1')->name('quotes.store');
