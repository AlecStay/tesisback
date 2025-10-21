<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Espacio extends Model
{
    use SoftDeletes;
    
    protected $table = 'espacios';
    protected $primaryKey = 'id_espacio';
    
    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = 'fecha_actualizacion';
    const DELETED_AT = 'fecha_eliminacion';
    
    protected $fillable = [
        'nombre_espacio',
        'nombre_salon',
        'capacidad',
        'descripcion',
        'dimensiones',
        'atributos_adicionales'
    ];
    
    protected $casts = [
        'dimensiones' => 'array',
        'atributos_adicionales' => 'array',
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
            'nombre_espacio' => 'required|string|max:255',
            'nombre_salon' => 'nullable|string|max:255',
            'capacidad' => 'required|integer|min:1',
            'descripcion' => 'nullable|string|max:255',
            'dimensiones' => 'nullable|array',
            'atributos_adicionales' => 'nullable|array'
        ];
    }

    /**
     * Mensajes de validación personalizados
     */
    public static function messages()
    {
        return [
            'nombre_espacio.required' => 'El nombre del espacio es obligatorio',
            'capacidad.required' => 'La capacidad es obligatoria',
            'capacidad.min' => 'La capacidad debe ser mayor a 0'
        ];
    }
    
    // Relación 1:N con Mobiliario
    public function mobiliarios(): HasMany
    {
        return $this->hasMany(Mobiliario::class, 'id_espacio', 'id_espacio');
    }
    
    // Relación 1:N con Solicitud
    public function solicitudes(): HasMany
    {
        return $this->hasMany(Solicitud::class, 'id_espacio', 'id_espacio');
    }
}
