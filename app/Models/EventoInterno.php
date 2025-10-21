<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventoInterno extends Model
{
    use SoftDeletes;
    
    protected $table = 'eventos_internos';
    protected $primaryKey = 'id_evento_interno';
    
    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = 'fecha_actualizacion';
    const DELETED_AT = 'fecha_eliminacion';
    
    protected $fillable = [
        'nombre_evento',
        'descripcion',
        'facultad_organizadora',
        'tipo_evento',
        'prioridad',
        'contacto_responsable',
        'telefono_responsable',
        'estado'
    ];
    
    protected $casts = [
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
            'nombre_evento' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'facultad_organizadora' => 'required|string|max:255',
            'tipo_evento' => 'required|string|max:255',
            'prioridad' => 'required|string|in:baja,media,alta,urgente',
            'contacto_responsable' => 'required|string|max:255',
            'telefono_responsable' => 'required|string|max:255',
            'estado' => 'required|string|in:pendiente,en_proceso,completado,cancelado'
        ];
    }

    /**
     * Mensajes de validación personalizados
     */
    public static function messages()
    {
        return [
            'nombre_evento.required' => 'El nombre del evento es obligatorio',
            'facultad_organizadora.required' => 'La facultad organizadora es obligatoria',
            'tipo_evento.required' => 'El tipo de evento es obligatorio',
            'prioridad.required' => 'La prioridad es obligatoria',
            'prioridad.in' => 'La prioridad debe ser: baja, media, alta o urgente',
            'contacto_responsable.required' => 'El contacto responsable es obligatorio',
            'telefono_responsable.required' => 'El teléfono del responsable es obligatorio',
            'estado.required' => 'El estado es obligatorio',
            'estado.in' => 'El estado debe ser: pendiente, en_proceso, completado o cancelado'
        ];
    }
    
    // Relación 1:N con Horario (un evento interno puede tener muchos horarios)
    public function horarios(): HasMany
    {
        return $this->hasMany(Horario::class, 'id_evento_interno', 'id_evento_interno');
    }
}
