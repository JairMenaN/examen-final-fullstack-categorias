<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoriaController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/**
 * Rutas API para gestión de categorías
 * Prefijo: /api/categorias
 * 
 * Rutas disponibles:
 * - GET /api/categorias (listar todas)
 * - POST /api/categorias (crear nueva)
 */
Route::prefix('categorias')->group(function () {
    /**
     * GET /api/categorias
     * Obtener listado de todas las categorías
     */
    Route::get('/', [CategoriaController::class, 'index'])
        ->name('categorias.index');
    
    /**
     * POST /api/categorias
     * Crear nueva categoría
     * Requiere: { "nombre": "string" }
     */
    Route::post('/', [CategoriaController::class, 'store'])
        ->name('categorias.store');
});