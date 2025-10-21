<?php

namespace App\Http\Controllers;

use App\Models\EventoInterno;
use App\Models\Horario;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class EventoInternoController extends Controller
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

            // Verificar permisos de administrador
            if (!$this->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo administradores pueden ver eventos internos'
                ], 403);
            }

            $eventos = EventoInterno::with('horarios')->get();

            return response()->json([
                'success' => true,
                'message' => 'Eventos internos obtenidos exitosamente',
                'data' => $eventos
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los eventos internos',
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
            // Verificar autenticación y permisos de admin
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }

            if (!$this->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permisos para realizar esta acción'
                ], 403);
            }

            // Validaciones para evento interno
            $validator = Validator::make($request->all(), [
                'nombre_evento' => 'required|string|max:255',
                'descripcion' => 'nullable|string|max:1000',
                'facultad_organizadora' => 'required|string|max:255',
                'tipo_evento' => 'required|in:academico,cultural,deportivo,administrativo,ceremonial',
                'prioridad' => 'required|in:baja,media,alta,critica',
                'contacto_responsable' => 'required|string|max:255',
                'telefono_responsable' => 'required|string|max:20',
                'estado' => 'required|in:planificado,en_curso,completado,cancelado',
                
                // Validaciones para horario
                'fecha_inicio' => 'required|date|after_or_equal:today',
                'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
                'hora_inicio' => 'required|date_format:H:i',
                'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
                'dia_semana' => 'nullable|string|in:lunes,martes,miercoles,jueves,viernes,sabado,domingo',
                'disponible' => 'boolean',
                'observaciones' => 'nullable|string|max:1000'
            ], [
                'nombre_evento.required' => 'El nombre del evento es obligatorio',
                'nombre_evento.max' => 'El nombre del evento no puede exceder los 255 caracteres',
                'facultad_organizadora.required' => 'La facultad organizadora es obligatoria',
                'tipo_evento.required' => 'El tipo de evento es obligatorio',
                'tipo_evento.in' => 'El tipo de evento debe ser: academico, cultural, deportivo, administrativo o ceremonial',
                'prioridad.required' => 'La prioridad es obligatoria',
                'prioridad.in' => 'La prioridad debe ser: baja, media, alta o critica',
                'contacto_responsable.required' => 'El contacto responsable es obligatorio',
                'telefono_responsable.required' => 'El teléfono responsable es obligatorio',
                'estado.required' => 'El estado es obligatorio',
                'estado.in' => 'El estado debe ser: planificado, en_curso, completado o cancelado',
                'fecha_inicio.required' => 'La fecha de inicio es obligatoria',
                'fecha_inicio.after_or_equal' => 'La fecha de inicio no puede ser anterior a hoy',
                'fecha_fin.required' => 'La fecha de fin es obligatoria',
                'fecha_fin.after_or_equal' => 'La fecha de fin debe ser igual o posterior a la fecha de inicio',
                'hora_inicio.required' => 'La hora de inicio es obligatoria',
                'hora_inicio.date_format' => 'La hora de inicio debe tener formato HH:MM',
                'hora_fin.required' => 'La hora de fin es obligatoria',
                'hora_fin.date_format' => 'La hora de fin debe tener formato HH:MM',
                'hora_fin.after' => 'La hora de fin debe ser posterior a la hora de inicio'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Errores de validación',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Validación de solapamiento de horarios
            $horarioSolapado = Horario::where('fecha_inicio', '<=', $request->fecha_fin)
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

            if ($horarioSolapado) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya existe un horario que se solapa con las fechas y horas especificadas. Puedes usar la misma fecha pero con horas diferentes.'
                ], 422);
            }

            // Usar transacción para crear evento y horario juntos
            DB::beginTransaction();

            try {
                // Crear el evento interno
                $eventoData = $request->only([
                    'nombre_evento', 'descripcion', 'facultad_organizadora',
                    'tipo_evento', 'prioridad', 'contacto_responsable',
                    'telefono_responsable', 'estado'
                ]);
                
                $evento = EventoInterno::create($eventoData);

                // Crear el horario asociado
                $horarioData = $request->only([
                    'fecha_inicio', 'fecha_fin', 'hora_inicio', 'hora_fin',
                    'dia_semana', 'disponible', 'observaciones'
                ]);
                $horarioData['id_evento_interno'] = $evento->id_evento_interno;
                $horarioData['disponible'] = $horarioData['disponible'] ?? true;

                $horario = Horario::create($horarioData);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Evento interno y horario creados exitosamente',
                    'data' => [
                        'evento' => $evento->load('horarios'),
                        'horario' => $horario
                    ]
                ], 201);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el evento interno',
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

            $evento = EventoInterno::with('horarios')->find($id);

            if (!$evento) {
                return response()->json([
                    'success' => false,
                    'message' => 'Evento interno no encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Evento interno obtenido exitosamente',
                'data' => $evento
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el evento interno',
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
            // Verificar autenticación y permisos de admin
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }

            if (!$this->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permisos para realizar esta acción'
                ], 403);
            }

            $evento = EventoInterno::with('horarios')->find($id);

            if (!$evento) {
                return response()->json([
                    'success' => false,
                    'message' => 'Evento interno no encontrado'
                ], 404);
            }

            // Validaciones
            $validator = Validator::make($request->all(), [
                'nombre_evento' => 'sometimes|required|string|max:255',
                'descripcion' => 'nullable|string|max:1000',
                'facultad_organizadora' => 'sometimes|required|string|max:255',
                'tipo_evento' => 'sometimes|required|in:academico,cultural,deportivo,administrativo,ceremonial',
                'prioridad' => 'sometimes|required|in:baja,media,alta,critica',
                'contacto_responsable' => 'sometimes|required|string|max:255',
                'telefono_responsable' => 'sometimes|required|string|max:20',
                'estado' => 'sometimes|required|in:planificado,en_curso,completado,cancelado',
                
                // Validaciones para horario (opcionales en update)
                'fecha_inicio' => 'sometimes|required|date|after_or_equal:today',
                'fecha_fin' => 'sometimes|required|date|after_or_equal:fecha_inicio',
                'hora_inicio' => 'sometimes|required|date_format:H:i',
                'hora_fin' => 'sometimes|required|date_format:H:i|after:hora_inicio',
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

            // Verificar si se están actualizando datos de horario
            $horarioFields = ['fecha_inicio', 'fecha_fin', 'hora_inicio', 'hora_fin', 'dia_semana', 'disponible', 'observaciones'];
            $hasHorarioData = collect($horarioFields)->some(fn($field) => $request->has($field));

            if ($hasHorarioData) {
                // Validar solapamiento solo si se actualiza el horario
                $fechaInicio = $request->fecha_inicio ?? $evento->horarios->first()?->fecha_inicio;
                $fechaFin = $request->fecha_fin ?? $evento->horarios->first()?->fecha_fin;
                $horaInicio = $request->hora_inicio ?? $evento->horarios->first()?->hora_inicio;
                $horaFin = $request->hora_fin ?? $evento->horarios->first()?->hora_fin;

                $horarioSolapado = Horario::where('fecha_inicio', '<=', $fechaFin)
                    ->where('fecha_fin', '>=', $fechaInicio)
                    ->where('id_evento_interno', '!=', $evento->id_evento_interno) // Excluir el propio evento
                    ->where(function ($query) use ($horaInicio, $horaFin) {
                        $query->where(function ($q) use ($horaInicio, $horaFin) {
                            $q->whereTime('hora_inicio', '<=', $horaInicio)
                              ->whereTime('hora_fin', '>', $horaInicio);
                        })->orWhere(function ($q) use ($horaInicio, $horaFin) {
                            $q->whereTime('hora_inicio', '<', $horaFin)
                              ->whereTime('hora_fin', '>=', $horaFin);
                        })->orWhere(function ($q) use ($horaInicio, $horaFin) {
                            $q->whereTime('hora_inicio', '>=', $horaInicio)
                              ->whereTime('hora_fin', '<=', $horaFin);
                        });
                    })
                    ->exists();

                if ($horarioSolapado) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Ya existe un horario que se solapa con las fechas y horas especificadas.'
                    ], 422);
                }
            }

            DB::beginTransaction();

            try {
                // Actualizar el evento interno
                $eventoData = $request->only([
                    'nombre_evento', 'descripcion', 'facultad_organizadora',
                    'tipo_evento', 'prioridad', 'contacto_responsable',
                    'telefono_responsable', 'estado'
                ]);
                
                $evento->update(array_filter($eventoData));

                // Actualizar el horario si hay datos
                if ($hasHorarioData && $evento->horarios->isNotEmpty()) {
                    $horario = $evento->horarios->first();
                    $horarioData = $request->only($horarioFields);
                    $horario->update(array_filter($horarioData));
                }

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Evento interno actualizado exitosamente',
                    'data' => $evento->fresh()->load('horarios')
                ], 200);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el evento interno',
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
            // Verificar autenticación y permisos de admin
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }

            if (!$this->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permisos para realizar esta acción'
                ], 403);
            }

            $evento = EventoInterno::find($id);

            if (!$evento) {
                return response()->json([
                    'success' => false,
                    'message' => 'Evento interno no encontrado'
                ], 404);
            }

            $evento->delete();

            return response()->json([
                'success' => true,
                'message' => 'Evento interno eliminado exitosamente'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el evento interno',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
