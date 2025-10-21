<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cargo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CargoController extends Controller
{
    /**
     * Verificar si el usuario es admin (incluye SuperAdmin)
     */
    private function isAdmin(): bool
    {
        return \App\Helpers\RoleHelper::isAdmin();
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        if (!$this->isAdmin()) {
            return response()->json(['error' => 'Solo administradores pueden ver cargos'], 403);
        }

        $cargos = Cargo::with('usuarios:id_usuario,nombres_completos,id_cargo')
                      ->orderBy('nombre_cargo')
                      ->get();

        return response()->json([
            'cargos' => $cargos,
            'total' => $cargos->count()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!$this->isAdmin()) {
            return response()->json(['error' => 'Solo los administradores pueden crear cargos'], 403);
        }

        $validator = Validator::make($request->all(), Cargo::rules(), Cargo::messages());

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos de validación incorrectos',
                'details' => $validator->errors()
            ], 422);
        }

        try {
            $cargo = Cargo::create([
                'nombre_cargo' => trim($request->nombre_cargo)
            ]);

            return response()->json([
                'message' => 'Cargo creado exitosamente',
                'cargo' => $cargo
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al crear el cargo',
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

        $cargo = Cargo::with('usuarios:id_usuario,nombres_completos,email,id_cargo')->find($id);

        if (!$cargo) {
            return response()->json(['error' => 'Cargo no encontrado'], 404);
        }

        return response()->json(['cargo' => $cargo]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (!$this->isAdmin()) {
            return response()->json(['error' => 'Solo los administradores pueden actualizar cargos'], 403);
        }

        $cargo = Cargo::find($id);
        if (!$cargo) {
            return response()->json(['error' => 'Cargo no encontrado'], 404);
        }

        $rules = [
            'nombre_cargo' => 'required|string|max:100|unique:cargos,nombre_cargo,' . $id . ',id_cargo'
        ];

        $validator = Validator::make($request->all(), $rules, Cargo::messages());

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos de validación incorrectos',
                'details' => $validator->errors()
            ], 422);
        }

        try {
            $cargo->update([
                'nombre_cargo' => trim($request->nombre_cargo)
            ]);

            return response()->json([
                'message' => 'Cargo actualizado exitosamente',
                'cargo' => $cargo
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al actualizar el cargo',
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
            return response()->json(['error' => 'Solo los administradores pueden eliminar cargos'], 403);
        }

        $cargo = Cargo::find($id);
        if (!$cargo) {
            return response()->json(['error' => 'Cargo no encontrado'], 404);
        }

        // Verificar si tiene usuarios asignados
        if ($cargo->usuarios()->count() > 0) {
            return response()->json([
                'error' => 'No se puede eliminar el cargo porque tiene usuarios asignados'
            ], 422);
        }

        try {
            $cargo->delete();
            return response()->json(['message' => 'Cargo eliminado exitosamente']);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al eliminar el cargo',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}
