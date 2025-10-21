<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Permiso extends Model
{
    use SoftDeletes;

    protected $table = 'permisos';
    protected $primaryKey = 'id_permiso';
    public $timestamps = false;

    protected $fillable = [
        'nombre_permiso',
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
            'nombre_permiso' => 'required|string|max:100|unique:permisos,nombre_permiso'
        ];
    }

    /**
     * Relación: Un permiso puede estar en muchos roles (a través de rol_permisos)
     */
    public function roles()
    {
        return $this->belongsToMany(
            Rol::class,
            'rol_permisos',
            'id_permiso',
            'id_rol',
            'id_permiso',
            'id_rol'
        )->withTimestamps();
    }

    /**
     * Relación directa con rol_permisos
     */
    public function rolPermisos()
    {
        return $this->hasMany(RolPermiso::class, 'id_permiso', 'id_permiso');
    }
}
