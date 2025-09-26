<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TirozamiController;


Route::get('/', [TirozamiController::class, 'index']);


Route::post('/tirage', [TirozamiController::class, 'tirage']);
