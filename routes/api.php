<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PraticienController;
use App\Http\Controllers\Api\ComptePraticienController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('praticiens', App\Http\Controllers\Api\PraticienController::class);

Route::apiResource('comptepraticiens', App\Http\Controllers\Api\ComptePraticienController::class);

Route::apiResource('compteexterieurs', App\Http\Controllers\Api\CompteExterieurController::class);

Route::apiResource('notations', App\Http\Controllers\Api\NotationController::class);

