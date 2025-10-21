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
        Schema::create('espacios', function (Blueprint $table) {
            $table->integer('id_espacio')->autoIncrement()->primary();
            $table->string('nombre_espacio');
            $table->string('nombre_salon')->nullable();
            $table->integer('capacidad');
            $table->string('descripcion')->nullable();
            $table->json('dimensiones')->nullable();
            $table->json('atributos_adicionales')->nullable();
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('fecha_actualizacion')->nullable();
            $table->timestamp('fecha_eliminacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('espacios');
    }
};
