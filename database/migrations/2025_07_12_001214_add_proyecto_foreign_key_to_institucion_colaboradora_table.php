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
        Schema::table('institucion_colaboradora', function (Blueprint $table) {
            // 1. Añadir la columna para la clave foránea después de la columna 'id'.
            // Se usa nullable() como buena práctica en caso de que la tabla ya contenga datos.
            $table->unsignedBigInteger('id_proyecto')->nullable()->after('id');

            // 2. Añadir la restricción de clave foránea con eliminación en cascada.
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
        Schema::table('institucion_colaboradora', function (Blueprint $table) {
            // 1. Eliminar la restricción de clave foránea.
            // Laravel nombra la restricción automáticamente como: table_column_foreign
            $table->dropForeign(['id_proyecto']);

            // 2. Eliminar la columna.
            $table->dropColumn('id_proyecto');
        });
    }
};
