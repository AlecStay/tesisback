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
        Schema::table('usuarios', function (Blueprint $table) {
            // Agregar columna nullable primero
            $table->unsignedBigInteger('id_cargo')->nullable()->after('id_usuario');
            $table->foreign('id_cargo')->references('id_cargo')->on('cargos')->onDelete('restrict');
        });

        // Crear cargos básicos si no existen
        $cargosBasicos = [
            'Estudiante', 'Profesor', 'Decano', 'Funcionario Administrativo'
        ];
        
        foreach ($cargosBasicos as $cargo) {
            DB::table('cargos')->insertOrIgnore([
                'nombre_cargo' => $cargo,
                'fecha_creacion' => now(),
                'fecha_actualizacion' => now(),
            ]);
        }

        // Asignar un cargo por defecto (Estudiante) a todos los usuarios existentes que no tengan cargo
        $cargoEstudiante = DB::table('cargos')->where('nombre_cargo', 'Estudiante')->first();
        if ($cargoEstudiante) {
            DB::table('usuarios')->whereNull('id_cargo')->update([
                'id_cargo' => $cargoEstudiante->id_cargo
            ]);
        }

        // Hacer la columna NOT NULL después de asignar valores
        Schema::table('usuarios', function (Blueprint $table) {
            $table->unsignedBigInteger('id_cargo')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropForeign(['id_cargo']);
            $table->dropColumn('id_cargo');
        });
    }
};
