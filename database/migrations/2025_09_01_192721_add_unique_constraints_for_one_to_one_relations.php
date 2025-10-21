<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Agregar restricción única para relación 1:1 entre usuario e info_usuario_interno
        Schema::table('info_usuario_internos', function (Blueprint $table) {
            $table->unique('id_usuario');
        });
        
        // Agregar restricción única para relación 1:1 entre solicitud y horario
        Schema::table('solicitudes', function (Blueprint $table) {
            $table->unique('id_horario');
        });
        
        // La relación 1:1 entre solicitud y servicio ya está implícita por la FK
        // La relación 1:1 entre solicitud y archivo_adicional ya está implícita por la FK
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('info_usuario_internos', function (Blueprint $table) {
            $table->dropUnique(['id_usuario']);
        });
        
        Schema::table('solicitudes', function (Blueprint $table) {
            $table->dropUnique(['id_horario']);
        });
    }
};
