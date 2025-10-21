<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Mobiliario;
use App\Models\Espacio;

class MobiliarioController extends Controller
{
    /**
     * Verificar permisos de administrador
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
     * Listar todos los mobiliarios
     */
    public function index(Request $request)
    {
        $error = $this->verificarAdmin($request->user());
        if ($error) return $error;

        try {
            $mobiliarios = Mobiliario::with('espacio:id_espacio,nombre_espacio')
                ->orderBy('fecha_creacion', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Mobiliarios obtenidos exitosamente',
                'data' => [
                    'mobiliarios' => $mobiliarios,
                    'total' => $mobiliarios->count(),
                    'categorias' => $mobiliarios->pluck('categoria')->unique()->values(),
                    'estados' => [
                        'disponibles' => $mobiliarios->where('disponible', true)->count(),
                        'no_disponibles' => $mobiliarios->where('disponible', false)->count(),
                    ]
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener mobiliarios',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear un nuevo mobiliario
     */
    public function store(Request $request)
    {
        $error = $this->verificarAdmin($request->user());
        if ($error) return $error;

        $validator = Validator::make($request->all(), [
            'id_espacio' => 'required|exists:espacios,id_espacio',
            'categoria' => 'required|string|max:255',
            'nombre_mobiliario' => 'required|string|max:255|unique:mobiliarios,nombre_mobiliario',
            'descripcion' => 'nullable|string',
            'detalle_tecnico' => 'nullable|array',
            'disponible' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $mobiliario = Mobiliario::create([
                'id_espacio' => $request->id_espacio,
                'categoria' => $request->categoria,
                'nombre_mobiliario' => $request->nombre_mobiliario,
                'descripcion' => $request->descripcion,
                'detalle_tecnico' => $request->detalle_tecnico,
                'disponible' => $request->disponible ?? true,
            ]);

            $mobiliario->load('espacio:id_espacio,nombre_espacio');

            return response()->json([
                'success' => true,
                'message' => 'Mobiliario creado exitosamente',
                'data' => $mobiliario
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear mobiliario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar un mobiliario específico
     */
    public function show(Request $request, string $id)
    {
        $error = $this->verificarAdmin($request->user());
        if ($error) return $error;

        try {
            $mobiliario = Mobiliario::with('espacio:id_espacio,nombre_espacio')->find($id);

            if (!$mobiliario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mobiliario no encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $mobiliario
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener mobiliario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar un mobiliario
     */
    public function update(Request $request, string $id)
    {
        $error = $this->verificarAdmin($request->user());
        if ($error) return $error;

        try {
            $mobiliario = Mobiliario::find($id);

            if (!$mobiliario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mobiliario no encontrado'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'id_espacio' => 'sometimes|required|exists:espacios,id_espacio',
                'categoria' => 'sometimes|required|string|max:255',
                'nombre_mobiliario' => 'sometimes|required|string|max:255',
                'descripcion' => 'nullable|string',
                'detalle_tecnico' => 'nullable|array',
                'disponible' => 'boolean',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Errores de validación',
                    'errors' => $validator->errors()
                ], 422);
            }

            $mobiliario->update($request->only([
                'id_espacio', 'categoria', 'nombre_mobiliario', 
                'descripcion', 'detalle_tecnico', 'disponible'
            ]));

            $mobiliario->load('espacio:id_espacio,nombre_espacio');

            return response()->json([
                'success' => true,
                'message' => 'Mobiliario actualizado exitosamente',
                'data' => $mobiliario
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar mobiliario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar un mobiliario
     */
    public function destroy(Request $request, string $id)
    {
        $error = $this->verificarAdmin($request->user());
        if ($error) return $error;

        try {
            $mobiliario = Mobiliario::find($id);

            if (!$mobiliario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mobiliario no encontrado'
                ], 404);
            }

            $mobiliario->delete();

            return response()->json([
                'success' => true,
                'message' => 'Mobiliario eliminado exitosamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar mobiliario',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
