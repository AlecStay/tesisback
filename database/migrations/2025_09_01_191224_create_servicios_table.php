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
        Schema::create('servicios', function (Blueprint $table) {
            $table->bigInteger('id_servicio')->autoIncrement()->primary();
            $table->bigInteger('id_solicitud');
            $table->string('tipo_servicio');
            $table->text('descripcion')->nullable();
            $table->integer('cantidad')->nullable();
            $table->float('costo_unitario')->nullable();
            $table->float('costo_total')->nullable();
            $table->text('requerimientos_especiales')->nullable();
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('fecha_actualizacion')->nullable();
            
            $table->foreign('id_solicitud')->references('id_solicitud')->on('solicitudes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servicios');
    }
};
