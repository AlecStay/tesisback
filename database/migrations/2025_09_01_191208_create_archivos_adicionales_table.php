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
        Schema::create('archivos_adicionales', function (Blueprint $table) {
            $table->bigInteger('id_archivos_adicionales')->autoIncrement()->primary();
            $table->bigInteger('id_solicitud');
            $table->string('file_path');
            $table->string('file_type');
            $table->integer('uploaded_by');
            $table->timestamp('uploaded_at')->useCurrent();
            $table->text('descripcion_archivo')->nullable();
            
            $table->foreign('uploaded_by')->references('id_usuario')->on('usuarios')->onDelete('cascade');
            // La foreign key de solicitud se agregará después en una migración separada
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archivos_adicionales');
    }
};
