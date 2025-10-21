<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cargo extends Model
{
    use SoftDeletes;

    protected $table = 'cargos';
    protected $primaryKey = 'id_cargo';
    public $timestamps = false; // Usamos campos personalizados de auditoría

    protected $fillable = [
        'nombre_cargo',
    ];

    protected $dates = [
        'fecha_creacion',
        'fecha_actualizacion', 
        'fecha_eliminacion'
    ];

    /**
     * Reglas de validación para el modelo
     */
    public static function rules()
    {
        return [
            'nombre_cargo' => 'required|string|max:100|unique:cargos,nombre_cargo'
        ];
    }

    /**
     * Mensajes de validación personalizados
     */
    public static function messages()
    {
        return [
            'nombre_cargo.required' => 'El nombre del cargo es obligatorio',
            'nombre_cargo.string' => 'El nombre del cargo debe ser una cadena de texto',
            'nombre_cargo.max' => 'El nombre del cargo no puede exceder 100 caracteres',
            'nombre_cargo.unique' => 'Ya existe un cargo con ese nombre'
        ];
    }

    // Campos de auditoría personalizados
    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = 'fecha_actualizacion';
    const DELETED_AT = 'fecha_eliminacion';

    /**
     * Relación: Un cargo puede tener muchos usuarios
     */
    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'id_cargo', 'id_cargo');
    }
}
