<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;

// Imports para el nuevo sistema de roles
use App\Models\UsuarioRol;
use App\Models\Rol;
use App\Models\RolPermiso;

class Usuario extends Authenticatable
{
    use HasApiTokens, Notifiable, SoftDeletes;
    
    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    
    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = 'fecha_actualizacion';
    const DELETED_AT = 'fecha_eliminacion';
    
    protected $fillable = [
        'nombres_completos',
        'email',
        'tipo_identificacion',
        'identificacion',
        'telefono',
        'contraseña',
        'activo',
        'id_cargo',
        'id_departamento'
    ];
    
    protected $hidden = [
        'contraseña'
    ];
    
    protected $casts = [
        'activo' => 'boolean',
        'fecha_creacion' => 'datetime',
        'fecha_actualizacion' => 'datetime',
        'fecha_eliminacion' => 'datetime',
        'email_verified_at' => 'datetime',
    ];
    
    // Mutador para hashear la contraseña automáticamente
    public function setContraseñaAttribute($value)
    {
        $this->attributes['contraseña'] = Hash::make($value);
    }
    
    // Sobrescribir métodos de autenticación para usar campos personalizados
    public function getAuthIdentifierName()
    {
        return 'id_usuario';
    }
    
    public function getAuthIdentifier()
    {
        return $this->getKey();
    }
    
    public function getAuthPasswordName()
    {
        return 'contraseña';
    }
    
    public function getAuthPassword()
    {
        return $this->contraseña;
    }
    
    public function getRememberToken()
    {
        return $this->{$this->getRememberTokenName()};
    }
    
    public function setRememberToken($value)
    {
        $this->{$this->getRememberTokenName()} = $value;
    }
    
    public function getRememberTokenName()
    {
        return 'remember_token';
    }

    /**
     * Reglas de validación para el modelo
     */
    public static function rules()
    {
        return [
            'nombres_completos' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:usuarios,email',
            'tipo_identificacion' => 'required|string|max:255',
            'identificacion' => 'required|string|max:255|unique:usuarios,identificacion',
            'telefono' => 'nullable|string|max:255',
            'contraseña' => 'required|string|min:8|max:255',
            'activo' => 'boolean',
            'id_cargo' => 'required|exists:cargos,id_cargo',
            'id_departamento' => 'required|exists:departamentos,id_departamento'
        ];
    }

    /**
     * Mensajes de validación personalizados
     */
    public static function messages()
    {
        return [
            'nombres_completos.required' => 'El nombre completo es obligatorio',
            'email.required' => 'El email es obligatorio',
            'email.email' => 'El email debe ser válido',
            'email.unique' => 'El email ya existe en el sistema',
            'identificacion.unique' => 'La identificación ya existe en el sistema',
            'contraseña.min' => 'La contraseña debe tener al menos 8 caracteres',
            'id_cargo.exists' => 'El cargo seleccionado no existe',
            'id_departamento.exists' => 'El departamento seleccionado no existe'
        ];
    }
    
    // Relación N:1 con Cargo (obligatoria)
    public function cargo()
    {
        return $this->belongsTo(Cargo::class, 'id_cargo', 'id_cargo');
    }

    // Relación N:1 con Departamento (obligatoria)
    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'id_departamento', 'id_departamento');
    }
    
    // Relación 1:N con Solicitud
    public function solicitudes(): HasMany
    {
        return $this->hasMany(Solicitud::class, 'id_usuario', 'id_usuario');
    }
    
    // Relación 1:N con ArchivosAdicionales (como uploader)
    public function archivosSubidos(): HasMany
    {
        return $this->hasMany(ArchivoAdicional::class, 'uploaded_by', 'id_usuario');
    }

    /**
     * Relación: Un usuario puede tener muchos roles (a través de usuario_rols)
     */
    public function roles()
    {
        return $this->hasManyThrough(
            Rol::class,
            UsuarioRol::class,
            'id_usuario',  // FK en usuario_rols
            'id_rol',      // FK en rols
            'id_usuario',  // PK en usuarios
            'id_rol'       // PK en usuario_rols
        );
    }

    /**
     * Relación directa con usuario_rols
     */
    public function usuarioRols()
    {
        return $this->hasMany(UsuarioRol::class, 'id_usuario', 'id_usuario');
    }

    /**
     * Obtener el rol activo del usuario (el más reciente sin eliminar)
     */
    public function rolActivo()
    {
        return $this->hasOneThrough(
            Rol::class,
            UsuarioRol::class,
            'id_usuario',
            'id_rol',
            'id_usuario',
            'id_rol'
        )->whereNull('usuario_rols.fecha_eliminacion')
          ->orderBy('usuario_rols.fecha_creacion', 'desc');
    }

    /**
     * Verificar si el usuario tiene un rol específico
     */
    public function hasRole($roleName)
    {
        $usuarioRol = UsuarioRol::where('id_usuario', $this->id_usuario)
                                ->whereNull('fecha_eliminacion')
                                ->orderBy('fecha_creacion', 'desc')
                                ->first();
        
        if (!$usuarioRol) {
            return false;
        }

        $rol = Rol::find($usuarioRol->id_rol);
        return $rol && $rol->nombre_rol === $roleName;
    }

    /**
     * Verificar si el usuario tiene un permiso específico
     */
    public function hasPermission($permisoName)
    {
        $usuarioRol = UsuarioRol::where('id_usuario', $this->id_usuario)
                                ->whereNull('fecha_eliminacion')
                                ->first();
        
        if (!$usuarioRol) {
            return false;
        }

        return RolPermiso::whereHas('permiso', function($query) use ($permisoName) {
                $query->where('nombre_permiso', $permisoName);
            })
            ->where('id_rol', $usuarioRol->id_rol)
            ->whereNull('fecha_eliminacion')
            ->exists();
    }
}
