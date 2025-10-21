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
        Schema::dropIfExists('info_usuario_internos');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recrear la tabla en caso de rollback
        Schema::create('info_usuario_internos', function (Blueprint $table) {
            $table->id('id_info_usuario_interno');
            $table->unsignedBigInteger('id_usuario');
            $table->string('codigo_universitario')->unique();
            $table->enum('tipo_usuario', ['estudiante', 'profesor', 'funcionario']);
            $table->string('programa_academico')->nullable();
            $table->string('semestre')->nullable();
            $table->string('facultad')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');
            $table->unique('id_usuario');
        });
    }
};
