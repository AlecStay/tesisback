<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Departamento;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Helpers\RoleHelper;

class DepartamentoController extends Controller
{
    /**
     * Verificar si el usuario es admin
     */
    private function isAdmin(): bool
    {
        return RoleHelper::isAdmin();
    }

    /**
     * Display a listing of the resource (público)
     */
    public function index()
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $departamentos = Departamento::where('activo', true)
                                   ->with('usuarios:id_usuario,nombres_completos,id_departamento')
                                   ->orderBy('nombre_departamento')
                                   ->get();

        return response()->json([
            'departamentos' => $departamentos,
            'total' => $departamentos->count()
        ]);
    }

    /**
     * Display a listing of all departamentos for admin (incluye inactivos)
     */
    public function adminIndex()
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        if (!$this->isAdmin()) {
            return response()->json(['error' => 'Solo administradores pueden ver todos los departamentos'], 403);
        }

        $departamentos = Departamento::with('usuarios:id_usuario,nombres_completos,id_departamento')
                                   ->orderBy('nombre_departamento')
                                   ->get();

        return response()->json([
            'departamentos' => $departamentos,
            'total' => $departamentos->count()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!$this->isAdmin()) {
            return response()->json(['error' => 'Solo los administradores pueden crear departamentos'], 403);
        }

        $validator = Validator::make($request->all(), Departamento::rules(), Departamento::messages());

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos de validación incorrectos',
                'details' => $validator->errors()
            ], 422);
        }

        try {
            $departamento = Departamento::create([
                'nombre_departamento' => trim($request->nombre_departamento),
                'nomenclatura' => strtoupper(trim($request->nomenclatura)),
                'activo' => $request->input('activo', true)
            ]);

            return response()->json([
                'message' => 'Departamento creado exitosamente',
                'departamento' => $departamento
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al crear el departamento',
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

        $departamento = Departamento::with('usuarios:id_usuario,nombres_completos,email,id_departamento')->find($id);

        if (!$departamento) {
            return response()->json(['error' => 'Departamento no encontrado'], 404);
        }

        return response()->json(['departamento' => $departamento]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (!$this->isAdmin()) {
            return response()->json(['error' => 'Solo los administradores pueden actualizar departamentos'], 403);
        }

        $departamento = Departamento::find($id);
        if (!$departamento) {
            return response()->json(['error' => 'Departamento no encontrado'], 404);
        }

        $rules = [
            'nombre_departamento' => 'required|string|max:150|unique:departamentos,nombre_departamento,' . $id . ',id_departamento',
            'nomenclatura' => 'required|string|max:10|unique:departamentos,nomenclatura,' . $id . ',id_departamento',
            'activo' => 'boolean'
        ];

        $validator = Validator::make($request->all(), $rules, Departamento::messages());

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos de validación incorrectos',
                'details' => $validator->errors()
            ], 422);
        }

        try {
            $departamento->update([
                'nombre_departamento' => trim($request->nombre_departamento),
                'nomenclatura' => strtoupper(trim($request->nomenclatura)),
                'activo' => $request->input('activo', $departamento->activo)
            ]);

            return response()->json([
                'message' => 'Departamento actualizado exitosamente',
                'departamento' => $departamento
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al actualizar el departamento',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (!$this->isAdmin()) {
            return response()->json(['error' => 'Solo los administradores pueden eliminar departamentos'], 403);
        }

        $departamento = Departamento::find($id);
        if (!$departamento) {
            return response()->json(['error' => 'Departamento no encontrado'], 404);
        }

        // Verificar si tiene usuarios asignados
        if ($departamento->usuarios()->count() > 0) {
            return response()->json([
                'error' => 'No se puede eliminar el departamento porque tiene usuarios asignados'
            ], 422);
        }

        try {
            $departamento->delete();
            return response()->json(['message' => 'Departamento eliminado exitosamente']);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al eliminar el departamento',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener solo departamentos activos
     */
    public function activos()
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $departamentos = Departamento::activos()
                                   ->orderBy('nombre_departamento')
                                   ->get(['id_departamento', 'nombre_departamento', 'nomenclatura']);

        return response()->json([
            'departamentos' => $departamentos,
            'total' => $departamentos->count()
        ]);
    }

    /**
     * Activar/Desactivar departamento
     */
    public function toggleActivacion(Request $request, string $id)
    {
        if (!$this->isAdmin()) {
            return response()->json(['error' => 'Solo los administradores pueden cambiar el estado de departamentos'], 403);
        }

        $departamento = Departamento::find($id);
        if (!$departamento) {
            return response()->json(['error' => 'Departamento no encontrado'], 404);
        }

        try {
            $departamento->activo = !$departamento->activo;
            $departamento->save();

            return response()->json([
                'message' => $departamento->activo ? 'Departamento activado correctamente' : 'Departamento desactivado correctamente',
                'departamento' => $departamento
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al cambiar estado del departamento',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}