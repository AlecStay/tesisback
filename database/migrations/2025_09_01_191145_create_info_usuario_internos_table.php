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
        Schema::create('info_usuario_internos', function (Blueprint $table) {
            $table->bigInteger('id_informacion_interno')->autoIncrement()->primary();
            $table->integer('id_usuario');
            $table->string('cargo_institucion');
            $table->string('facultad');
            $table->string('carrera_facultad');
            $table->boolean('es_administrativo');
            $table->string('cargo_administrativo')->nullable();
            $table->boolean('es_autoridad');
            $table->string('cargo_autoridad')->nullable();
            
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('info_usuario_internos');
    }
};
