<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permiso;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PermisoController extends Controller
{
    /**
     * Verificar si el usuario es SuperAdmin
     */
    private function isSuperAdmin(): bool
    {
        return \App\Helpers\RoleHelper::isSuperAdmin();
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
            return response()->json(['error' => 'Solo el Super Administrador puede ver permisos'], 403);
        }

        $permisos = Permiso::with('roles:id_rol,nombre_rol')
                          ->orderBy('nombre_permiso')
                          ->get();

        return response()->json([
            'permisos' => $permisos,
            'total' => $permisos->count()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!$this->isSuperAdmin()) {
            return response()->json(['error' => 'Solo el Super Administrador puede crear permisos'], 403);
        }

        $validator = Validator::make($request->all(), Permiso::rules());

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos de validación incorrectos',
                'details' => $validator->errors()
            ], 422);
        }

        try {
            $permiso = Permiso::create([
                'nombre_permiso' => trim($request->nombre_permiso)
            ]);

            return response()->json([
                'message' => 'Permiso creado exitosamente',
                'permiso' => $permiso
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al crear el permiso',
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

        $permiso = Permiso::with('roles:id_rol,nombre_rol')->find($id);

        if (!$permiso) {
            return response()->json(['error' => 'Permiso no encontrado'], 404);
        }

        return response()->json(['permiso' => $permiso]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (!$this->isSuperAdmin()) {
            return response()->json(['error' => 'Solo el Super Administrador puede actualizar permisos'], 403);
        }

        $permiso = Permiso::find($id);
        if (!$permiso) {
            return response()->json(['error' => 'Permiso no encontrado'], 404);
        }

        $rules = [
            'nombre_permiso' => 'required|string|max:100|unique:permisos,nombre_permiso,' . $id . ',id_permiso'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos de validación incorrectos',
                'details' => $validator->errors()
            ], 422);
        }

        try {
            $permiso->update([
                'nombre_permiso' => trim($request->nombre_permiso)
            ]);

            return response()->json([
                'message' => 'Permiso actualizado exitosamente',
                'permiso' => $permiso
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al actualizar el permiso',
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
            return response()->json(['error' => 'Solo el Super Administrador puede eliminar permisos'], 403);
        }

        $permiso = Permiso::find($id);
        if (!$permiso) {
            return response()->json(['error' => 'Permiso no encontrado'], 404);
        }

        // Verificar si está siendo usado por algún rol
        if ($permiso->roles()->count() > 0) {
            return response()->json([
                'error' => 'No se puede eliminar el permiso porque está asignado a uno o más roles'
            ], 422);
        }

        try {
            $permiso->delete();
            return response()->json(['message' => 'Permiso eliminado exitosamente']);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al eliminar el permiso',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}
