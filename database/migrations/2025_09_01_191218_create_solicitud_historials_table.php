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
        Schema::create('solicitud_historials', function (Blueprint $table) {
            $table->bigInteger('id_solicitud_historial')->autoIncrement()->primary();
            $table->bigInteger('id_solicitud');
            $table->string('estado_solicitud');
            $table->string('comentario_historial')->nullable();
            $table->string('estado_resultante');
            
            $table->foreign('id_solicitud')->references('id_solicitud')->on('solicitudes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitud_historials');
    }
};
