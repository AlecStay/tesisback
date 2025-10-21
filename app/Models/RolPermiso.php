<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RolPermiso extends Model
{
    use SoftDeletes;

    protected $table = 'rol_permisos';
    protected $primaryKey = 'id_rol_permiso';
    public $timestamps = false;

    protected $fillable = [
        'id_rol',
        'id_permiso',
    ];

    protected $dates = [
        'fecha_creacion',
        'fecha_actualizacion', 
        'fecha_eliminacion'
    ];

    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = 'fecha_actualizacion';
    const DELETED_AT = 'fecha_eliminacion';

    /**
     * Reglas de validación para el modelo
     */
    public static function rules()
    {
        return [
            'id_rol' => 'required|exists:rols,id_rol',
            'id_permiso' => 'required|exists:permisos,id_permiso'
        ];
    }

    /**
     * Mensajes de validación personalizados
     */
    public static function messages()
    {
        return [
            'id_rol.required' => 'El rol es obligatorio',
            'id_rol.exists' => 'El rol seleccionado no existe',
            'id_permiso.required' => 'El permiso es obligatorio',
            'id_permiso.exists' => 'El permiso seleccionado no existe'
        ];
    }

    /**
     * Relación: Pertenece a un rol
     */
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }

    /**
     * Relación: Pertenece a un permiso
     */
    public function permiso()
    {
        return $this->belongsTo(Permiso::class, 'id_permiso', 'id_permiso');
    }
}
