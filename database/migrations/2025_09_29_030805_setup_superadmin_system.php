<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Primero asegurar que el rol SuperAdmin existe
        $superAdminRol = DB::table('rols')->where('nombre_rol', 'SuperAdmin')->first();
        if (!$superAdminRol) {
            DB::table('rols')->insert([
                'nombre_rol' => 'SuperAdmin',
                'fecha_creacion' => now(),
                'fecha_actualizacion' => now(),
            ]);
            $superAdminRol = DB::table('rols')->where('nombre_rol', 'SuperAdmin')->first();
        }

        // Asignar rol SuperAdmin al usuario admin@universidad.edu.co
        $adminUser = DB::table('usuarios')->where('email', 'admin@universidad.edu.co')->first();
        if ($adminUser && $superAdminRol) {
            // Eliminar rol actual del admin
            DB::table('usuario_rols')
              ->where('id_usuario', $adminUser->id_usuario)
              ->update(['fecha_eliminacion' => now()]);

            // Asignar rol SuperAdmin
            DB::table('usuario_rols')->insert([
                'id_usuario' => $adminUser->id_usuario,
                'id_rol' => $superAdminRol->id_rol,
                'fecha_creacion' => now(),
                'fecha_actualizacion' => now()
            ]);
        }

        // Asignar todos los permisos al rol SuperAdmin
        $permisos = DB::table('permisos')->get();
        foreach ($permisos as $permiso) {
            DB::table('rol_permisos')->insertOrIgnore([
                'id_rol' => $superAdminRol->id_rol,
                'id_permiso' => $permiso->id_permiso,
                'fecha_creacion' => now(),
                'fecha_actualizacion' => now()
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir cambios
        $superAdminRol = DB::table('rols')->where('nombre_rol', 'SuperAdmin')->first();
        if ($superAdminRol) {
            // Eliminar asignaciones de permisos
            DB::table('rol_permisos')->where('id_rol', $superAdminRol->id_rol)->delete();
            
            // Cambiar usuario admin de vuelta a Administrador
            $adminUser = DB::table('usuarios')->where('email', 'admin@universidad.edu.co')->first();
            $adminRol = DB::table('rols')->where('nombre_rol', 'Administrador')->first();
            
            if ($adminUser && $adminRol) {
                DB::table('usuario_rols')
                  ->where('id_usuario', $adminUser->id_usuario)
                  ->update(['fecha_eliminacion' => now()]);

                DB::table('usuario_rols')->insert([
                    'id_usuario' => $adminUser->id_usuario,
                    'id_rol' => $adminRol->id_rol,
                    'fecha_creacion' => now(),
                    'fecha_actualizacion' => now()
                ]);
            }
            
            // Eliminar el rol SuperAdmin
            DB::table('rols')->where('nombre_rol', 'SuperAdmin')->delete();
        }
    }
};
