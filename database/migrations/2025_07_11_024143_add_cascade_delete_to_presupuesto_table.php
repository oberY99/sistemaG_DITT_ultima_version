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
        Schema::table('presupuesto', function (Blueprint $table) {
            // 1. Eliminar la clave foránea existente si tiene un nombre por defecto
            // Laravel suele nombrar las claves como: {tabla}_{columna}_foreign
            $table->dropForeign(['id_proyecto']);

            // 2. Añadir la clave foránea con onDelete('cascade')
            $table->foreign('id_proyecto')
                  ->references('id_proyecto')->on('proyecto')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('presupuesto', function (Blueprint $table) {
            // Revertir los cambios: eliminar la clave con cascada y volver a la normal
            $table->dropForeign(['id_proyecto']);

            $table->foreign('id_proyecto')
                  ->references('id_proyecto')->on('proyecto');
        });
    }
};
