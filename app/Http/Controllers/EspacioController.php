<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Espacio;

class EspacioController extends Controller
{
    /**
     * Verificar permisos de administrador en cada método
     */
    private function verificarAdmin($user)
    {
        if (!\App\Helpers\RoleHelper::isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para realizar esta acción'
            ], 403);
        }
        return null;
    }

    /**
     * Listar todos los espacios
     */
    public function index(Request $request)
    {
        // Verificar permisos
        $error = $this->verificarAdmin($request->user());
        if ($error) return $error;

        try {
            $espacios = Espacio::orderBy('fecha_creacion', 'desc')->get();

            return response()->json([
                'success' => true,
                'message' => 'Espacios obtenidos exitosamente',
                'data' => [
                    'espacios' => $espacios,
                    'total' => $espacios->count(),
                    'capacidad_total' => $espacios->sum('capacidad'),
                    'capacidad_promedio' => $espacios->avg('capacidad'),
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener espacios',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear un nuevo espacio
     */
    public function store(Request $request)
    {
        // Verificar permisos
        $error = $this->verificarAdmin($request->user());
        if ($error) return $error;

        $validator = Validator::make($request->all(), [
            'nombre_espacio' => 'required|string|max:255|unique:espacios,nombre_espacio',
            'nombre_salon' => 'nullable|string|max:255|unique:espacios,nombre_salon',
            'capacidad' => 'required|integer|min:1',
            'descripcion' => 'nullable|string',
            'dimensiones' => 'nullable|array',
            'atributos_adicionales' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $espacio = Espacio::create([
                'nombre_espacio' => $request->nombre_espacio,
                'nombre_salon' => $request->nombre_salon,
                'capacidad' => $request->capacidad,
                'descripcion' => $request->descripcion,
                'dimensiones' => $request->dimensiones,
                'atributos_adicionales' => $request->atributos_adicionales,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Espacio creado exitosamente',
                'data' => $espacio
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear espacio',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar un espacio específico
     */
    public function show(Request $request, string $id)
    {
        // Verificar permisos
        $error = $this->verificarAdmin($request->user());
        if ($error) return $error;

        try {
            $espacio = Espacio::find($id);

            if (!$espacio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Espacio no encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $espacio
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener espacio',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar un espacio
     */
    public function update(Request $request, string $id)
    {
        // Verificar permisos
        $error = $this->verificarAdmin($request->user());
        if ($error) return $error;

        try {
            $espacio = Espacio::find($id);

            if (!$espacio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Espacio no encontrado'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'nombre_espacio' => 'sometimes|required|string|max:255',
                'nombre_salon' => 'nullable|string|max:255',
                'capacidad' => 'sometimes|required|integer|min:1',
                'descripcion' => 'nullable|string',
                'dimensiones' => 'nullable|array',
                'atributos_adicionales' => 'nullable|array',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Errores de validación',
                    'errors' => $validator->errors()
                ], 422);
            }

            $espacio->update($request->only([
                'nombre_espacio', 'nombre_salon', 'capacidad', 
                'descripcion', 'dimensiones', 'atributos_adicionales'
            ]));

            return response()->json([
                'success' => true,
                'message' => 'Espacio actualizado exitosamente',
                'data' => $espacio->fresh()
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar espacio',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar un espacio
     */
    public function destroy(Request $request, string $id)
    {
        // Verificar permisos
        $error = $this->verificarAdmin($request->user());
        if ($error) return $error;

        try {
            $espacio = Espacio::find($id);

            if (!$espacio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Espacio no encontrado'
                ], 404);
            }

            $espacio->delete();

            return response()->json([
                'success' => true,
                'message' => 'Espacio eliminado exitosamente'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar espacio',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
