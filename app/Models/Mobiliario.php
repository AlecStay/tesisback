<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mobiliario extends Model
{
    use SoftDeletes;
    
    protected $table = 'mobiliarios';
    protected $primaryKey = 'id_mobiliario';
    
    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = 'fecha_actualizacion';
    const DELETED_AT = 'fecha_eliminacion';
    
    protected $fillable = [
        'id_espacio',
        'categoria',
        'nombre_mobiliario',
        'descripcion',
        'detalle_tecnico',
        'disponible'
    ];
    
    protected $casts = [
        'detalle_tecnico' => 'array',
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
            'id_espacio' => 'required|exists:espacios,id_espacio',
            'categoria' => 'required|string|max:255',
            'nombre_mobiliario' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:255',
            'detalle_tecnico' => 'nullable|array',
            'disponible' => 'boolean'
        ];
    }

    /**
     * Mensajes de validación personalizados
     */
    public static function messages()
    {
        return [
            'id_espacio.required' => 'El espacio es obligatorio',
            'id_espacio.exists' => 'El espacio seleccionado no existe',
            'categoria.required' => 'La categoría es obligatoria',
            'nombre_mobiliario.required' => 'El nombre del mobiliario es obligatorio'
        ];
    }
    
    // Relación N:1 con Espacio (obligatoria)
    public function espacio(): BelongsTo
    {
        return $this->belongsTo(Espacio::class, 'id_espacio', 'id_espacio');
    }
}
