<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Departamento extends Model
{
    use SoftDeletes;

    protected $table = 'departamentos';
    protected $primaryKey = 'id_departamento';
    public $timestamps = false; // Usamos campos personalizados de auditoría

    protected $fillable = [
        'nombre_departamento',
        'nomenclatura',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    protected $dates = [
        'fecha_creacion',
        'fecha_actualizacion', 
        'fecha_eliminacion'
    ];

    // Campos de auditoría personalizados
    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = 'fecha_actualizacion';
    const DELETED_AT = 'fecha_eliminacion';

    /**
     * Reglas de validación para el modelo
     */
    public static function rules()
    {
        return [
            'nombre_departamento' => 'required|string|max:150|unique:departamentos,nombre_departamento',
            'nomenclatura' => 'required|string|max:10|unique:departamentos,nomenclatura',
            'activo' => 'boolean'
        ];
    }

    /**
     * Mensajes de validación personalizados
     */
    public static function messages()
    {
        return [
            'nombre_departamento.required' => 'El nombre del departamento es obligatorio',
            'nombre_departamento.string' => 'El nombre del departamento debe ser una cadena de texto',
            'nombre_departamento.max' => 'El nombre del departamento no puede exceder 150 caracteres',
            'nombre_departamento.unique' => 'Ya existe un departamento con ese nombre',
            'nomenclatura.required' => 'La nomenclatura es obligatoria',
            'nomenclatura.string' => 'La nomenclatura debe ser una cadena de texto',
            'nomenclatura.max' => 'La nomenclatura no puede exceder 10 caracteres',
            'nomenclatura.unique' => 'Ya existe un departamento con esa nomenclatura',
            'activo.boolean' => 'El campo activo debe ser verdadero o falso'
        ];
    }

    /**
     * Relación: Un departamento puede tener muchos usuarios
     */
    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'id_departamento', 'id_departamento');
    }

    /**
     * Scope: Solo departamentos activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}
