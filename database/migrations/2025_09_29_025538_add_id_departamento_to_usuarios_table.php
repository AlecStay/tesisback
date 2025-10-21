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
            $table->unsignedBigInteger('id_departamento')->nullable()->after('id_cargo');
            $table->foreign('id_departamento')->references('id_departamento')->on('departamentos')->onDelete('restrict');
        });

        // Crear un departamento por defecto si no existen
        DB::table('departamentos')->insertOrIgnore([
            'nombre_departamento' => 'Departamento General',
            'nomenclatura' => 'GRAL',
            'activo' => true,
            'fecha_creacion' => now(),
            'fecha_actualizacion' => now(),
        ]);

        // Asignar departamento por defecto a todos los usuarios existentes
        $departamentoGeneral = DB::table('departamentos')->where('nomenclatura', 'GRAL')->first();
        if ($departamentoGeneral) {
            DB::table('usuarios')->whereNull('id_departamento')->update([
                'id_departamento' => $departamentoGeneral->id_departamento
            ]);
        }

        // Hacer la columna NOT NULL después de asignar valores
        Schema::table('usuarios', function (Blueprint $table) {
            $table->unsignedBigInteger('id_departamento')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropForeign(['id_departamento']);
            $table->dropColumn('id_departamento');
        });
    }
};
