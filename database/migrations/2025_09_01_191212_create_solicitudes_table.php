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
        Schema::create('solicitudes', function (Blueprint $table) {
            $table->bigInteger('id_solicitud')->autoIncrement()->primary();
            $table->integer('id_usuario');
            $table->bigInteger('id_horario');
            $table->integer('id_espacio');
            $table->string('tipo_evento');
            $table->integer('cantidad_personas');
            $table->date('fecha_solicitud');
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('fecha_actualizacion')->nullable();
            $table->timestamp('fecha_eliminacion')->nullable();
            $table->boolean('terminos_condiciones');
            
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');
            $table->foreign('id_horario')->references('id_horario')->on('horarios')->onDelete('cascade');
            $table->foreign('id_espacio')->references('id_espacio')->on('espacios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitudes');
    }
};
