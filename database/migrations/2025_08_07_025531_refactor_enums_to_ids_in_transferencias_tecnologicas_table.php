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
        Schema::table('transferencias_tecnologicas', function (Blueprint $table) {
            // Añadir nuevas columnas con claves foráneas
            $table->foreignId('estado_desarrollo_id')->nullable()->after('nivel_trl')->constrained('estados_desarrollo');
            $table->foreignId('propiedad_intelectual_id')->nullable()->after('estado_desarrollo_id')->constrained('tipos_propiedad_intelectual');
            $table->foreignId('estado_id')->nullable()->after('propiedad_intelectual_id')->constrained('estados_transferencia');

            // Eliminar las columnas antiguas de tipo enum/string
            $table->dropColumn('estado_desarrollo');
            $table->dropColumn('propiedad_intelectual');
            $table->dropColumn('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transferencias_tecnologicas', function (Blueprint $table) {
            // Re-añadir las columnas antiguas (proceso inverso)
            $table->string('estado_desarrollo')->nullable();
            $table->string('propiedad_intelectual')->nullable();
            $table->string('estado')->nullable();

            // Eliminar las nuevas columnas y sus claves foráneas
            $table->dropForeign(['estado_desarrollo_id']);
            $table->dropColumn('estado_desarrollo_id');
            $table->dropForeign(['propiedad_intelectual_id']);
            $table->dropColumn('propiedad_intelectual_id');
            $table->dropForeign(['estado_id']);
            $table->dropColumn('estado_id');
        });
    }
};
