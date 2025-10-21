<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermisoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permisos = [
            // Gestión de usuarios
            'crear_usuarios',
            'ver_usuarios', 
            'editar_usuarios',
            'eliminar_usuarios',
            
            // Gestión de espacios
            'crear_espacios',
            'ver_espacios',
            'editar_espacios', 
            'eliminar_espacios',
            
            // Gestión de solicitudes
            'crear_solicitudes',
            'ver_solicitudes',
            'editar_solicitudes',
            'eliminar_solicitudes',
            'aprobar_solicitudes',
            'rechazar_solicitudes',
            
            // Gestión de horarios
            'crear_horarios',
            'ver_horarios',
            'editar_horarios',
            'eliminar_horarios',
            
            // Gestión de eventos internos
            'crear_eventos_internos',
            'ver_eventos_internos',
            'editar_eventos_internos',
            'eliminar_eventos_internos',
            
            // Gestión de cargos
            'crear_cargos',
            'ver_cargos',
            'editar_cargos',
            'eliminar_cargos',
            
            // Gestión de roles y permisos
            'crear_roles',
            'ver_roles',
            'editar_roles',
            'eliminar_roles',
            'asignar_permisos',
            'ver_permisos',
            
            // Administración general
            'acceso_admin',
            'ver_reportes',
            'configurar_sistema'
        ];

        foreach ($permisos as $permiso) {
            DB::table('permisos')->insertOrIgnore([
                'nombre_permiso' => $permiso,
                'fecha_creacion' => now(),
                'fecha_actualizacion' => now(),
            ]);
        }
    }
}
