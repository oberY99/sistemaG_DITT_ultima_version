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
        Schema::table('spin_offs', function (Blueprint $table) {
            // -- Columna y Clave Foránea --
            // Ser Idempotente: Solo añadir si no existe
            if (!Schema::hasColumn('spin_offs', 'estado_spin_off_id')) {
                $table->unsignedBigInteger('estado_spin_off_id')->nullable();

                $table->foreign('estado_spin_off_id')
                      ->references('id')
                      ->on('estados_spin_off')
                      ->onDelete('set null');
            }

            // -- Limpieza de Columnas Antiguas --
            // Eliminar si existen para limpiar estados inconsistentes
            if (Schema::hasColumn('spin_offs', 'estado')) {
                $table->dropColumn('estado');
            }
            if (Schema::hasColumn('spin_offs', 'estado_deprecated')) {
                $table->dropColumn('estado_deprecated');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('spin_offs', function (Blueprint $table) {
            if (Schema::hasColumn('spin_offs', 'estado_spin_off_id')) {
                // Se debe eliminar la clave foránea antes que la columna
                // El nombre de la clave es generado por Laravel: {tabla}_{columna}_foreign
                $table->dropForeign(['estado_spin_off_id']);
                $table->dropColumn('estado_spin_off_id');
            }

            if (!Schema::hasColumn('spin_offs', 'estado')) {
                $table->enum('estado', ['Planificación', 'Incubación','Operativa','Cerrada'])->default('Planificación');
            }
        });
    }
};
