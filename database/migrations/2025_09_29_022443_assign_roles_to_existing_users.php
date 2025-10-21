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
        // Obtener IDs de roles
        $rolAdmin = DB::table('rols')->where('nombre_rol', 'Administrador')->first();
        $rolUsuario = DB::table('rols')->where('nombre_rol', 'Usuario')->first();
        
        if (!$rolAdmin || !$rolUsuario) {
            throw new \Exception('Los roles Administrador y Usuario deben existir antes de ejecutar esta migración');
        }

        // Asignar rol de Administrador al usuario con email admin@universidad.edu.co
        $adminUser = DB::table('usuarios')->where('email', 'admin@universidad.edu.co')->first();
        if ($adminUser) {
            DB::table('usuario_rols')->insert([
                'id_usuario' => $adminUser->id_usuario,
                'id_rol' => $rolAdmin->id_rol,
                'fecha_creacion' => now(),
                'fecha_actualizacion' => now()
            ]);
        }

        // Asignar rol de Usuario a todos los demás usuarios
        $otherUsers = DB::table('usuarios')->where('email', '!=', 'admin@universidad.edu.co')->get();
        foreach ($otherUsers as $user) {
            DB::table('usuario_rols')->insert([
                'id_usuario' => $user->id_usuario,
                'id_rol' => $rolUsuario->id_rol,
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
        DB::table('usuario_rols')->truncate();
    }
};
