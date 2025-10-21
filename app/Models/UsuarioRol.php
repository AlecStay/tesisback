<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UsuarioRol extends Model
{
    use SoftDeletes;

    protected $table = 'usuario_rols';
    protected $primaryKey = 'id_usuario_rol';
    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'id_rol',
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
            'id_usuario' => 'required|exists:usuarios,id_usuario',
            'id_rol' => 'required|exists:rols,id_rol'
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
            'id_rol.required' => 'El rol es obligatorio',
            'id_rol.exists' => 'El rol seleccionado no existe'
        ];
    }

    /**
     * Relación: Pertenece a un usuario
     */
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    /**
     * Relación: Pertenece a un rol
     */
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }
}
