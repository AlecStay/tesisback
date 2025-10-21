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
        Schema::table('cargos', function (Blueprint $table) {
            // Modificar la columna nombre_cargo para asegurar NOT NULL y longitud máxima
            $table->string('nombre_cargo', 100)->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cargos', function (Blueprint $table) {
            // Revertir los cambios
            $table->string('nombre_cargo')->nullable()->change();
        });
    }
};
