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
        // Para PostgreSQL necesitamos usar SQL directo para modificar ENUMs
        DB::statement("ALTER TABLE usuarios DROP CONSTRAINT usuarios_rol_check");
        DB::statement("ALTER TABLE usuarios ADD CONSTRAINT usuarios_rol_check CHECK (rol IN ('administrador', 'docente', 'externo'))");
        
        // Actualizar cualquier registro existente que tenga 'interno' a 'docente'
        DB::table('usuarios')->where('rol', 'interno')->update(['rol' => 'docente']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir los cambios
        DB::statement("ALTER TABLE usuarios DROP CONSTRAINT usuarios_rol_check");
        DB::statement("ALTER TABLE usuarios ADD CONSTRAINT usuarios_rol_check CHECK (rol IN ('administrador', 'interno', 'externo'))");
        
        // Revertir cualquier registro que tenga 'docente' a 'interno'
        DB::table('usuarios')->where('rol', 'docente')->update(['rol' => 'interno']);
    }
};
