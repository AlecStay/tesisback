<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rol extends Model
{
    use SoftDeletes;

    protected $table = 'rols';
    protected $primaryKey = 'id_rol';
    public $timestamps = false;

    protected $fillable = [
        'nombre_rol',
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
     * Reglas de validación
     */
    public static function rules()
    {
        return [
            'nombre_rol' => 'required|string|max:50|unique:rols,nombre_rol'
        ];
    }

    /**
     * Relación: Un rol puede tener muchos usuarios (a través de usuario_rols)
     */
    public function usuarios()
    {
        return $this->hasManyThrough(
            Usuario::class,
            UsuarioRol::class,
            'id_rol',      // FK en usuario_rols
            'id_usuario',  // FK en usuarios
            'id_rol',      // PK en rols
            'id_usuario'   // PK en usuario_rols
        );
    }

    /**
     * Relación: Un rol puede tener muchos permisos (a través de rol_permisos)
     */
    public function permisos()
    {
        return $this->belongsToMany(
            Permiso::class,
            'rol_permisos',
            'id_rol',
            'id_permiso',
            'id_rol',
            'id_permiso'
        )->withTimestamps();
    }

    /**
     * Relación directa con usuario_rols
     */
    public function usuarioRols()
    {
        return $this->hasMany(UsuarioRol::class, 'id_rol', 'id_rol');
    }

    /**
     * Relación directa con rol_permisos
     */
    public function rolPermisos()
    {
        return $this->hasMany(RolPermiso::class, 'id_rol', 'id_rol');
    }
}
