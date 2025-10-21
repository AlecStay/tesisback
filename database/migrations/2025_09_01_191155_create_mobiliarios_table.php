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
        Schema::create('mobiliarios', function (Blueprint $table) {
            $table->bigInteger('id_mobiliario')->autoIncrement()->primary();
            $table->integer('id_espacio');
            $table->string('categoria');
            $table->string('nombre_mobiliario');
            $table->string('descripcion')->nullable();
            $table->json('detalle_tecnico')->nullable();
            $table->boolean('disponible')->default(true);
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('fecha_actualizacion')->nullable();
            $table->timestamp('fecha_eliminacion')->nullable();
            
            $table->foreign('id_espacio')->references('id_espacio')->on('espacios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobiliarios');
    }
};
