<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\DisasterController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public read-only API endpoints
Route::get('/disasters', [DisasterController::class, 'index']);
Route::get('/disasters/{disaster}', [DisasterController::class, 'show']);
Route::get('/alerts', [AlertController::class, 'index']);
