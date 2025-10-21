<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Rol;
use App\Models\UsuarioRol;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserManagementController extends Controller
{
    /**
     * Obtener todos los usuarios (solo administradores)
     */
    public function index(Request $request)
    {
        // Verificar que el usuario autenticado sea administrador
        if (!\App\Helpers\RoleHelper::isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para realizar esta acción'
            ], 403);
        }

        try {
            $usuarios = Usuario::with(['cargo', 'rolActivo'])
                ->orderBy('fecha_creacion', 'desc')
                ->get();

            // Formatear los datos de respuesta
            $usuariosFormateados = $usuarios->map(function ($usuario) {
                return [
                    'id_usuario' => $usuario->id_usuario,
                    'nombres_completos' => $usuario->nombres_completos,
                    'email' => $usuario->email,
                    'tipo_identificacion' => $usuario->tipo_identificacion,
                    'identificacion' => $usuario->identificacion,
                    'telefono' => $usuario->telefono,
                    'rol' => $usuario->rolActivo->nombre_rol ?? 'Usuario',
                    'cargo' => $usuario->cargo->nombre_cargo ?? null,
                    'activo' => $usuario->activo,
                    'fecha_creacion' => $usuario->fecha_creacion,
                    'fecha_actualizacion' => $usuario->fecha_actualizacion,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Usuarios obtenidos correctamente',
                'data' => $usuariosFormateados
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener usuarios: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener estadísticas de usuarios (solo administradores)
     */
    public function estadisticas(Request $request)
    {
        // Verificar que el usuario autenticado sea administrador
        if (!\App\Helpers\RoleHelper::isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para realizar esta acción'
            ], 403);
        }

        try {
            $usuarios = Usuario::with('rolActivo')->get();

            $stats = [
                'total' => $usuarios->count(),
                'activos' => $usuarios->where('activo', true)->count(),
                'inactivos' => $usuarios->where('activo', false)->count(),
                'por_rol' => [
                    'administrador' => $usuarios->filter(function($user) {
                        return $user->rolActivo && $user->rolActivo->nombre_rol === 'Administrador';
                    })->count(),
                    'usuario' => $usuarios->filter(function($user) {
                        return $user->rolActivo && $user->rolActivo->nombre_rol === 'Usuario';
                    })->count(),
                ],
                'registros_recientes' => $usuarios->where('fecha_creacion', '>=', now()->subDays(7))->count()
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cambiar rol de un usuario (solo administradores)
     */
    public function cambiarRol(Request $request, $id)
    {
        // Verificar que el usuario autenticado sea administrador
        if (!\App\Helpers\RoleHelper::isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para realizar esta acción'
            ], 403);
        }

        // Validar datos de entrada
        $validator = Validator::make($request->all(), [
            'nombre_rol' => 'required|in:Administrador,Usuario',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos de validación incorrectos',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $usuario = Usuario::find($id);
            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ], 404);
            }

            // Obtener el rol solicitado
            $rol = Rol::where('nombre_rol', $request->nombre_rol)->first();
            if (!$rol) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rol no encontrado'
                ], 404);
            }

            // Desactivar rol actual (soft delete)
            UsuarioRol::where('id_usuario', $usuario->id_usuario)
                     ->whereNull('fecha_eliminacion')
                     ->update(['fecha_eliminacion' => now()]);

            // Asignar nuevo rol
            UsuarioRol::create([
                'id_usuario' => $usuario->id_usuario,
                'id_rol' => $rol->id_rol
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Rol actualizado correctamente',
                'data' => [
                    'usuario' => [
                        'id_usuario' => $usuario->id_usuario,
                        'nombres_completos' => $usuario->nombres_completos,
                        'email' => $usuario->email,
                        'rol' => $rol->nombre_rol,
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar rol: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Activar/Desactivar usuario (solo administradores)
     */
    public function toggleActivacion(Request $request, $id)
    {
        // Verificar que el usuario autenticado sea administrador
        if (!\App\Helpers\RoleHelper::isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para realizar esta acción'
            ], 403);
        }

        try {
            $usuario = Usuario::find($id);
            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ], 404);
            }

            // No permitir que el admin se desactive a sí mismo
            if ($usuario->id_usuario === $request->user()->id_usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'No puedes desactivarte a ti mismo'
                ], 422);
            }

            $usuario->activo = !$usuario->activo;
            $usuario->save();

            return response()->json([
                'success' => true,
                'message' => $usuario->activo ? 'Usuario activado correctamente' : 'Usuario desactivado correctamente',
                'data' => [
                    'id_usuario' => $usuario->id_usuario,
                    'nombres_completos' => $usuario->nombres_completos,
                    'email' => $usuario->email,
                    'activo' => $usuario->activo
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar estado: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar usuario (solo administradores)
     */
    public function eliminar(Request $request, $id)
    {
        // Verificar que el usuario autenticado sea administrador
        if (!\App\Helpers\RoleHelper::isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para realizar esta acción'
            ], 403);
        }

        try {
            $usuario = Usuario::find($id);
            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ], 404);
            }

            // No permitir que el admin se elimine a sí mismo
            if ($usuario->id_usuario === $request->user()->id_usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'No puedes eliminarte a ti mismo'
                ], 422);
            }

            // Usar soft delete
            $usuario->delete();

            return response()->json([
                'success' => true,
                'message' => 'Usuario eliminado correctamente'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar usuario: ' . $e->getMessage()
            ], 500);
        }
    }
}
