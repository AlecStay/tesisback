<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class HorarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        try {
            // Verificar autenticación
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }

            $horarios = Horario::with('eventoInterno')->get();

            return response()->json([
                'success' => true,
                'message' => 'Horarios obtenidos exitosamente',
                'data' => $horarios
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los horarios',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            // Verificar autenticación
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }

            // Validaciones
            $validator = Validator::make($request->all(), [
                'fecha_inicio' => 'required|date|after_or_equal:today',
                'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
                'hora_inicio' => 'required|date_format:H:i',
                'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
                'id_evento_interno' => 'nullable|exists:eventos_internos,id_evento_interno',
                'dia_semana' => 'nullable|string|in:lunes,martes,miercoles,jueves,viernes,sabado,domingo',
                'disponible' => 'boolean',
                'observaciones' => 'nullable|string|max:1000'
            ], [
                'fecha_inicio.required' => 'La fecha de inicio es obligatoria',
                'fecha_inicio.after_or_equal' => 'La fecha de inicio no puede ser anterior a hoy',
                'fecha_fin.required' => 'La fecha de fin es obligatoria',
                'fecha_fin.after_or_equal' => 'La fecha de fin debe ser igual o posterior a la fecha de inicio',
                'hora_inicio.required' => 'La hora de inicio es obligatoria',
                'hora_inicio.date_format' => 'La hora de inicio debe tener formato HH:MM',
                'hora_fin.required' => 'La hora de fin es obligatoria',
                'hora_fin.date_format' => 'La hora de fin debe tener formato HH:MM',
                'hora_fin.after' => 'La hora de fin debe ser posterior a la hora de inicio',
                'id_evento_interno.exists' => 'El evento interno seleccionado no existe',
                'dia_semana.in' => 'El día de la semana debe ser uno de: lunes, martes, miercoles, jueves, viernes, sabado, domingo',
                'observaciones.max' => 'Las observaciones no pueden exceder los 1000 caracteres'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Errores de validación',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Validación adicional: verificar que no se solapen horarios
            $overlap = Horario::where('fecha_inicio', '<=', $request->fecha_fin)
                ->where('fecha_fin', '>=', $request->fecha_inicio)
                ->where(function ($query) use ($request) {
                    $query->where(function ($q) use ($request) {
                        // Hora de inicio está dentro del rango existente
                        $q->whereTime('hora_inicio', '<=', $request->hora_inicio)
                          ->whereTime('hora_fin', '>', $request->hora_inicio);
                    })->orWhere(function ($q) use ($request) {
                        // Hora de fin está dentro del rango existente
                        $q->whereTime('hora_inicio', '<', $request->hora_fin)
                          ->whereTime('hora_fin', '>=', $request->hora_fin);
                    })->orWhere(function ($q) use ($request) {
                        // El nuevo horario contiene completamente al existente
                        $q->whereTime('hora_inicio', '>=', $request->hora_inicio)
                          ->whereTime('hora_fin', '<=', $request->hora_fin);
                    });
                })
                ->exists();

            if ($overlap) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya existe un horario que se solapa con el rango de fechas y horas especificado'
                ], 422);
            }

            $horario = Horario::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Horario creado exitosamente',
                'data' => $horario->load('eventoInterno')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el horario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            // Verificar autenticación
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }

            $horario = Horario::with('eventoInterno')->find($id);

            if (!$horario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Horario no encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Horario obtenido exitosamente',
                'data' => $horario
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el horario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            // Verificar autenticación
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }

            $horario = Horario::find($id);

            if (!$horario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Horario no encontrado'
                ], 404);
            }

            // Validaciones
            $validator = Validator::make($request->all(), [
                'fecha_inicio' => 'sometimes|required|date|after_or_equal:today',
                'fecha_fin' => 'sometimes|required|date|after_or_equal:fecha_inicio',
                'hora_inicio' => 'sometimes|required|date_format:H:i',
                'hora_fin' => 'sometimes|required|date_format:H:i|after:hora_inicio',
                'id_evento_interno' => 'nullable|exists:eventos_internos,id_evento_interno',
                'dia_semana' => 'nullable|string|in:lunes,martes,miercoles,jueves,viernes,sabado,domingo',
                'disponible' => 'boolean',
                'observaciones' => 'nullable|string|max:1000'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Errores de validación',
                    'errors' => $validator->errors()
                ], 422);
            }

            $horario->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Horario actualizado exitosamente',
                'data' => $horario->load('eventoInterno')
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el horario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            // Verificar autenticación
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }

            $horario = Horario::find($id);

            if (!$horario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Horario no encontrado'
                ], 404);
            }

            $horario->delete();

            return response()->json([
                'success' => true,
                'message' => 'Horario eliminado exitosamente'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el horario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Consultar horarios disponibles por rango de fechas
     */
    public function disponiblesPorFecha(Request $request): JsonResponse
    {
        try {
            // Verificar autenticación
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }

            $validator = Validator::make($request->all(), [
                'fecha_inicio' => 'required|date',
                'fecha_fin' => 'required|date|after_or_equal:fecha_inicio'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Errores de validación',
                    'errors' => $validator->errors()
                ], 422);
            }

            $horariosOcupados = Horario::where('fecha_inicio', '<=', $request->fecha_fin)
                ->where('fecha_fin', '>=', $request->fecha_inicio)
                ->with('eventoInterno')
                ->get();

            // Agrupar por fecha para mostrar qué horas están ocupadas
            $ocupacionPorFecha = $horariosOcupados->groupBy(function ($horario) {
                return $horario->fecha_inicio->format('Y-m-d');
            })->map(function ($horarios, $fecha) {
                return [
                    'fecha' => $fecha,
                    'horarios_ocupados' => $horarios->map(function ($horario) {
                        return [
                            'hora_inicio' => $horario->hora_inicio,
                            'hora_fin' => $horario->hora_fin,
                            'evento' => $horario->eventoInterno?->nombre_evento ?? 'Sin evento'
                        ];
                    })
                ];
            })->values();

            return response()->json([
                'success' => true,
                'message' => 'Disponibilidad obtenida exitosamente',
                'data' => [
                    'rango_consultado' => [
                        'fecha_inicio' => $request->fecha_inicio,
                        'fecha_fin' => $request->fecha_fin
                    ],
                    'ocupacion_por_fecha' => $ocupacionPorFecha
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al consultar disponibilidad',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
