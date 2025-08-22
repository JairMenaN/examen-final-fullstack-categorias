<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index():JsonResponse
    {
        try {
            // Obtener todas las categorías ordenadas por nombre
            $categorias = Categoria::orderBy('nombre', 'asc')->get();

            // Verificar si existen categorías
            if ($categorias->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'message' => 'No hay categorías registradas',
                    'data' => []
                ], 200);
            }

            // Respuesta exitosa con las categorías
            return response()->json([
                'success' => true,
                'message' => 'Categorías obtenidas correctamente',
                'data' => $categorias,
                'total' => $categorias->count()
            ], 200);

        } catch (Exception $e) {
            // Manejo de errores
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las categorías',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(CategoriaRequest $request):JsonResponse
    {
        try {
            // Los datos ya están validados por CategoriaRequest
            // Crear nueva categoría
            $categoria = Categoria::create([
                'nombre' => $request->input('nombre')
            ]);

            // Verificar que se creó correctamente
            if ($categoria) {
                return response()->json([
                    'success' => true,
                    'message' => 'Categoría creada exitosamente',
                    'data' => $categoria
                ], 201); // HTTP Status 201 Created
            }

            // Si no se pudo crear (caso raro)
            return response()->json([
                'success' => false,
                'message' => 'No se pudo crear la categoría'
            ], 400);

        } catch (Exception $e) {
            // Manejo de errores específicos
            if (str_contains($e->getMessage(), 'Duplicate entry')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya existe una categoría con ese nombre',
                    'error' => 'Nombre duplicado'
                ], 409); // HTTP Status 409 Conflict
            }

            // Error genérico
            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor al crear la categoría',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

