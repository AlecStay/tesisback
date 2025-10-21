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
        Schema::create('eventos_internos', function (Blueprint $table) {
            $table->bigInteger('id_evento_interno')->autoIncrement()->primary();
            $table->bigInteger('id_horario');
            $table->string('nombre_evento');
            $table->text('descripcion')->nullable();
            $table->string('facultad_organizadora');
            $table->string('tipo_evento');
            $table->string('prioridad');
            $table->string('contacto_responsable');
            $table->string('telefono_responsable');
            $table->string('estado');
            $table->timestamp('fecha_inicio');
            $table->timestamp('fecha_fin');
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('fecha_actualizacion')->nullable();
            $table->timestamp('fecha_eliminacion')->nullable();
            
            $table->foreign('id_horario')->references('id_horario')->on('horarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eventos_internos');
    }
};
