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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->integer('id_usuario')->autoIncrement()->primary();
            $table->string('nombres_completos');
            $table->string('email')->unique();
            $table->string('tipo_identificacion');
            $table->string('identificacion')->unique();
            $table->string('telefono')->nullable();
            $table->string('contraseña');
            $table->boolean('activo')->default(true);
            $table->enum('rol', ['administrador', 'docente', 'externo']);
            $table->rememberToken();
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
        Schema::dropIfExists('usuarios');
    }
};
