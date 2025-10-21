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
        Schema::table('horarios', function (Blueprint $table) {
            // Solo agregar las columnas primero (usando la PK correcta)
            $table->bigInteger('id_evento_interno')->after('id_horario');
            $table->enum('dia_semana', ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'])->after('id_evento_interno');
            $table->boolean('disponible')->default(true)->after('hora_fin');
            $table->text('observaciones')->nullable()->after('disponible');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('horarios', function (Blueprint $table) {
            $table->dropColumn(['id_evento_interno', 'dia_semana', 'disponible', 'observaciones']);
        });
    }
};
