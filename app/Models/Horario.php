<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Horario extends Model
{
    use SoftDeletes;
    
    protected $table = 'horarios';
    protected $primaryKey = 'id_horario';
    
    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = 'fecha_actualizacion';
    const DELETED_AT = 'fecha_eliminacion';
    
    protected $fillable = [
        'fecha_inicio',
        'fecha_fin',
        'hora_inicio',
        'hora_fin',
        'id_evento_interno',
        'dia_semana',
        'disponible',
        'observaciones'
    ];
    
    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
        'hora_inicio' => 'datetime',
        'hora_fin' => 'datetime',
        'disponible' => 'boolean',
        'fecha_creacion' => 'datetime',
        'fecha_actualizacion' => 'datetime',
        'fecha_eliminacion' => 'datetime'
    ];
    
    /**
     * Reglas de validación para el modelo
     */
    public static function rules()
    {
        return [
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
            'id_evento_interno' => 'nullable|exists:eventos_internos,id_evento_interno',
            'dia_semana' => 'required|string|max:255',
            'disponible' => 'boolean',
            'observaciones' => 'nullable|string'
        ];
    }

    /**
     * Mensajes de validación personalizados
     */
    public static function messages()
    {
        return [
            'fecha_inicio.required' => 'La fecha de inicio es obligatoria',
            'fecha_fin.required' => 'La fecha de fin es obligatoria',
            'fecha_fin.after_or_equal' => 'La fecha de fin debe ser igual o posterior a la de inicio',
            'hora_inicio.required' => 'La hora de inicio es obligatoria',
            'hora_fin.required' => 'La hora de fin es obligatoria',
            'hora_fin.after' => 'La hora de fin debe ser posterior a la de inicio',
            'dia_semana.required' => 'El día de la semana es obligatorio'
        ];
    }
    
    // Relación 1:1 con Solicitud (obligatoria)
    public function solicitud(): HasOne
    {
        return $this->hasOne(Solicitud::class, 'id_horario', 'id_horario');
    }
    
    // Relación 1:N con EventoInterno (un horario pertenece a un evento interno)
    public function eventoInterno(): BelongsTo
    {
        return $this->belongsTo(EventoInterno::class, 'id_evento_interno', 'id_evento_interno');
    }
}
