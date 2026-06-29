<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\AuthController;

// RUTAS PÚBLICAS
// Registra automáticamente index, store, show, update y destroy para categorías
Route::apiResource('categorias', CategoriaController::class);

// Ruta pública para iniciar sesión y obtener el token
Route::post('/login', [AuthController::class, 'login']);


// RUTAS PROTEGIDAS CON SANCTUM (Requieren Token Bearer)
Route::middleware('auth:sanctum')->group(function () {
    
    // Rutas de autenticación de la API
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/perfil', [AuthController::class, 'perfil']);
    
    // API de Productos protegida (Solo usuarios con token válido pueden acceder)
    Route::apiResource('productos', ProductoController::class);
});