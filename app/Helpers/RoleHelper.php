<?php

namespace App\Helpers;

use App\Models\UsuarioRol;
use App\Models\Rol;
use Illuminate\Support\Facades\Auth;

class RoleHelper
{
    /**
     * Verificar si el usuario autenticado tiene un rol específico
     */
    public static function hasRole($roleName)
    {
        if (!Auth::check()) {
            return false;
        }

        $usuario = Auth::user();
        $usuarioRol = UsuarioRol::where('id_usuario', $usuario->id_usuario)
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
     * Verificar si el usuario autenticado es administrador (incluye SuperAdmin)
     */
    public static function isAdmin()
    {
        return self::hasRole('Administrador') || self::isSuperAdmin();
    }

    /**
     * Verificar si el usuario autenticado es super administrador
     */
    public static function isSuperAdmin()
    {
        return self::hasRole('SuperAdmin');
    }

    /**
     * Verificar si el usuario tiene permisos de administrador (Admin o SuperAdmin)
     */
    public static function canAdmin()
    {
        return self::isSuperAdmin() || self::isAdmin();
    }
}