<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Servicio extends Model
{
    protected $table = 'servicios';
    protected $primaryKey = 'id_servicio';
    
    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = 'fecha_actualizacion';
    
    protected $fillable = [
        'id_solicitud',
        'tipo_servicio',
        'descripcion',
        'cantidad',
        'costo_unitario',
        'costo_total',
        'requerimientos_especiales'
    ];
    
    protected $casts = [
        'costo_unitario' => 'float',
        'costo_total' => 'float',
        'fecha_creacion' => 'datetime',
        'fecha_actualizacion' => 'datetime'
    ];
    
    /**
     * Reglas de validación para el modelo
     */
    public static function rules()
    {
        return [
            'id_solicitud' => 'required|exists:solicitudes,id_solicitud',
            'tipo_servicio' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'cantidad' => 'nullable|integer|min:1',
            'costo_unitario' => 'nullable|numeric|min:0',
            'costo_total' => 'nullable|numeric|min:0',
            'requerimientos_especiales' => 'nullable|string'
        ];
    }

    /**
     * Mensajes de validación personalizados
     */
    public static function messages()
    {
        return [
            'id_solicitud.required' => 'La solicitud es obligatoria',
            'id_solicitud.exists' => 'La solicitud seleccionada no existe',
            'tipo_servicio.required' => 'El tipo de servicio es obligatorio',
            'cantidad.min' => 'La cantidad debe ser al menos 1',
            'costo_unitario.min' => 'El costo unitario no puede ser negativo',
            'costo_total.min' => 'El costo total no puede ser negativo'
        ];
    }
    
    // Relación N:1 con Solicitud (obligatoria)
    public function solicitud(): BelongsTo
    {
        return $this->belongsTo(Solicitud::class, 'id_solicitud', 'id_solicitud');
    }
}
