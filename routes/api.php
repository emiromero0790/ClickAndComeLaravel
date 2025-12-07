<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RestauranteApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/restaurantes', [RestauranteApiController::class, 'index']);

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/restaurantes', [RestauranteApiController::class, 'store']);
    Route::delete('/restaurantes/{id}', [RestauranteApiController::class, 'destroy']);
});
