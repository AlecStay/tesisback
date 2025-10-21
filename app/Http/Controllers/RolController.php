<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rol;
use App\Models\Permiso;
use App\Models\RolPermiso;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RolController extends Controller
{
    /**
     * Verificar si el usuario es super admin
     */
    private function isSuperAdmin(): bool
    {
        return \App\Helpers\RoleHelper::isSuperAdmin();
    }

    /**
     * Verificar si el usuario puede administrar (cualquier admin)
     */
    private function canAdmin(): bool
    {
        return \App\Helpers\RoleHelper::canAdmin();
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        if (!$this->isSuperAdmin()) {
            return response()->json(['error' => 'Solo el Super Administrador puede ver roles'], 403);
        }

        $roles = Rol::with('permisos')
                   ->orderBy('nombre_rol')
                   ->get();

        return response()->json([
            'roles' => $roles,
            'total' => $roles->count()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!$this->isSuperAdmin()) {
            return response()->json(['error' => 'Solo el Super Administrador puede crear roles'], 403);
        }

        $validator = Validator::make($request->all(), Rol::rules());

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos de validación incorrectos',
                'details' => $validator->errors()
            ], 422);
        }

        try {
            $rol = Rol::create([
                'nombre_rol' => trim($request->nombre_rol)
            ]);

            return response()->json([
                'message' => 'Rol creado exitosamente',
                'rol' => $rol
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al crear el rol',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $rol = Rol::with(['permisos', 'usuarios:id_usuario,nombres_completos,email'])->find($id);

        if (!$rol) {
            return response()->json(['error' => 'Rol no encontrado'], 404);
        }

        return response()->json(['rol' => $rol]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (!$this->isSuperAdmin()) {
            return response()->json(['error' => 'Solo el Super Administrador puede actualizar roles'], 403);
        }

        $rol = Rol::find($id);
        if (!$rol) {
            return response()->json(['error' => 'Rol no encontrado'], 404);
        }

        $rules = [
            'nombre_rol' => 'required|string|max:50|unique:rols,nombre_rol,' . $id . ',id_rol'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos de validación incorrectos',
                'details' => $validator->errors()
            ], 422);
        }

        try {
            $rol->update([
                'nombre_rol' => trim($request->nombre_rol)
            ]);

            return response()->json([
                'message' => 'Rol actualizado exitosamente',
                'rol' => $rol
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al actualizar el rol',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (!$this->isSuperAdmin()) {
            return response()->json(['error' => 'Solo el Super Administrador puede eliminar roles'], 403);
        }

        $rol = Rol::find($id);
        if (!$rol) {
            return response()->json(['error' => 'Rol no encontrado'], 404);
        }

        // No permitir eliminar roles básicos
        if (in_array($rol->nombre_rol, ['Administrador', 'Usuario'])) {
            return response()->json([
                'error' => 'No se pueden eliminar los roles básicos del sistema'
            ], 422);
        }

        // Verificar si tiene usuarios asignados
        if ($rol->usuarios()->count() > 0) {
            return response()->json([
                'error' => 'No se puede eliminar el rol porque tiene usuarios asignados'
            ], 422);
        }

        try {
            $rol->delete();
            return response()->json(['message' => 'Rol eliminado exitosamente']);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al eliminar el rol',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Asignar permisos a un rol
     */
    public function asignarPermisos(Request $request, string $id)
    {
        if (!$this->isSuperAdmin()) {
            return response()->json(['error' => 'Solo el Super Administrador puede asignar permisos'], 403);
        }

        $rol = Rol::find($id);
        if (!$rol) {
            return response()->json(['error' => 'Rol no encontrado'], 404);
        }

        $validator = Validator::make($request->all(), [
            'permisos' => 'required|array',
            'permisos.*' => 'exists:permisos,id_permiso'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos de validación incorrectos',
                'details' => $validator->errors()
            ], 422);
        }

        try {
            // Eliminar permisos actuales
            RolPermiso::where('id_rol', $rol->id_rol)->delete();

            // Asignar nuevos permisos
            foreach ($request->permisos as $permisoId) {
                RolPermiso::create([
                    'id_rol' => $rol->id_rol,
                    'id_permiso' => $permisoId
                ]);
            }

            return response()->json([
                'message' => 'Permisos asignados exitosamente',
                'rol' => $rol->load('permisos')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al asignar permisos',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}
