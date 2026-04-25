<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Controllers\Api\PropertyImageController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/property', [PropertyController::class, "store"]);
    Route::get('/properties/{page?}', [PropertyController::class, "index"]);
    Route::get('/property/{id}', [PropertyController::class, "show"]);
    Route::patch('/property/{id}', [PropertyController::class, "update"]);
    Route::delete('/property/{id}', [PropertyController::class, "destory"]);
    Route::get('properties/search/{page?}', [PropertyController::class, 'search']);

    Route::get('property-images/{id}', [PropertyImageController::class, "index"]);
    Route::post('property-images', [PropertyImageController::class, 'store']);
    Route::delete('property-images/{id}', [PropertyImageController::class, 'destroy']);
    Route::post('property-images/{id}/primary', [PropertyImageController::class, 'setPrimary']);

    Route::get('favorites', [FavoriteController::class, 'index']);
    Route::post('favorites', [FavoriteController::class, 'store']);
    Route::delete('favorites/{propertyId}', [FavoriteController::class, 'destroy']);
    Route::post('favorites/toggle', [FavoriteController::class, 'toggle']);

    Route::middleware('admin')->group(function () {
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('users', UserController::class);
    });
});
