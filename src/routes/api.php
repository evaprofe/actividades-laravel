<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Ruta que añade install:api (usuario autenticado con Sanctum)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Actividad 8: API REST de productos → /api/products
// apiResource crea 5 rutas: index, store, show, update y destroy (sin create ni edit, que son formularios)
Route::apiResource('products', ProductController::class);
