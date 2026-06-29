<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticuloController;
use Illuminate\Support\Facades\Route;

// Ruta pública de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// Ruta del Dashboard (protegida y requiere verificación de email)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// RUTA SOLO PARA ADMINISTRADORES
Route::get('/admin/panel', function () {
    return view('admin.panel');
})->middleware(['auth', 'verificar.rol:admin'])->name('admin.panel');

// GRUPO DE RUTAS PARA EDITORES
Route::middleware(['auth', 'verificar.rol:editor'])->group(function () {
    Route::get('/editor/articulos', [ArticuloController::class, 'index']);
    Route::post('/editor/articulos', [ArticuloController::class, 'store']);
});

// GRUPO DE RUTAS PROTEGIDAS PARA DETECCIÓN MÓVIL
Route::middleware(['solo.celular'])->group(function () {
    Route::get('/catalogo', function () { return 'Catálogo'; });
    Route::get('/inicio', function () { return 'Inicio'; });
    
    // Mantenemos tu vista original de perfil, pero ahora también filtra por celular
    Route::get('/perfil', function () {
        return view('perfil', ['user' => auth()->user()]);
    })->middleware('auth')->name('perfil');
});

// Ruta de destino para evitar el error 404 cuando detecta un móvil
Route::get('/movil', function () { 
    return 'Versión móvil no disponible por ahora.'; 
})->name('movil');

// Todas las rutas dentro de este grupo requieren estar autenticado (Breeze Profile)
Route::middleware('auth')->group(function () {
    // Rutas del ProfileController (vienen por defecto en Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas de autenticación de Laravel (Login, Registro, Password Reset, etc.)
require __DIR__.'/auth.php';