<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TascaController;
use App\Http\Controllers\Api\CategoriaController;
use Illuminate\Support\Facades\Route;

// Rutes públiques (sense token)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Rutes protegides (requereixen token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('tasks',      TascaController::class);
    Route::apiResource('categories', CategoriaController::class);
});