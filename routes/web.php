<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuoteController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('api')->group(function () {
    Route::post('/api/quotes', [QuoteController::class, 'store']);
    Route::get('/api/quotes', [QuoteController::class, 'index']);
});
