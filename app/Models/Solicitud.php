<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Solicitud extends Model
{
    use SoftDeletes;
    
    protected $table = 'solicitudes';
    protected $primaryKey = 'id_solicitud';
    
    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = 'fecha_actualizacion';
    const DELETED_AT = 'fecha_eliminacion';
    
    protected $fillable = [
        'id_usuario',
        'id_horario',
        'id_espacio',
        'tipo_evento',
        'cantidad_personas',
        'fecha_solicitud',
        'terminos_condiciones'
    ];
    
    protected $casts = [
        'fecha_solicitud' => 'date',
        'terminos_condiciones' => 'boolean',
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
            'id_usuario' => 'required|exists:usuarios,id_usuario',
            'id_horario' => 'required|exists:horarios,id_horario',
            'id_espacio' => 'required|exists:espacios,id_espacio',
            'tipo_evento' => 'required|string|max:255',
            'cantidad_personas' => 'required|integer|min:1',
            'fecha_solicitud' => 'required|date',
            'terminos_condiciones' => 'required|boolean|accepted'
        ];
    }

    /**
     * Mensajes de validación personalizados
     */
    public static function messages()
    {
        return [
            'id_usuario.required' => 'El usuario es obligatorio',
            'id_usuario.exists' => 'El usuario seleccionado no existe',
            'id_horario.required' => 'El horario es obligatorio',
            'id_horario.exists' => 'El horario seleccionado no existe',
            'id_espacio.required' => 'El espacio es obligatorio',
            'id_espacio.exists' => 'El espacio seleccionado no existe',
            'tipo_evento.required' => 'El tipo de evento es obligatorio',
            'cantidad_personas.required' => 'La cantidad de personas es obligatoria',
            'cantidad_personas.min' => 'La cantidad de personas debe ser al menos 1',
            'fecha_solicitud.required' => 'La fecha de solicitud es obligatoria',
            'terminos_condiciones.required' => 'Debe aceptar los términos y condiciones',
            'terminos_condiciones.accepted' => 'Debe aceptar los términos y condiciones'
        ];
    }
    
    // Relación N:1 con Usuario (obligatoria)
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
    
    // Relación N:1 con Horario (obligatoria)
    public function horario(): BelongsTo
    {
        return $this->belongsTo(Horario::class, 'id_horario', 'id_horario');
    }
    
    // Relación N:1 con Espacio (obligatoria)
    public function espacio(): BelongsTo
    {
        return $this->belongsTo(Espacio::class, 'id_espacio', 'id_espacio');
    }
    
    // Relación 1:N con SolicitudHistorial (obligatoria - al menos uno)
    public function solicitudHistoriales(): HasMany
    {
        return $this->hasMany(SolicitudHistorial::class, 'id_solicitud', 'id_solicitud');
    }
    
    // Relación 1:1 con Servicio (opcional)
    public function servicio(): HasOne
    {
        return $this->hasOne(Servicio::class, 'id_solicitud', 'id_solicitud');
    }
    
    // Relación 1:1 con ArchivosAdicionales (opcional)
    public function archivoAdicional(): HasOne
    {
        return $this->hasOne(ArchivoAdicional::class, 'id_solicitud', 'id_solicitud');
    }
}
