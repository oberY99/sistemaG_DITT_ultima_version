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
        Schema::table('integrante', function (Blueprint $table) {
            // Verificar si la columna ya existe antes de añadirla
            if (!Schema::hasColumn('integrante', 'id_persona')) {
                $table->unsignedBigInteger('id_persona')->nullable()->after('proyecto_id');

                // Definir la clave foránea
                $table->foreign('id_persona')
                      ->references('id_persona')->on('personas')
                      ->onDelete('set null'); // Mantener el integrante aunque la persona se elimine
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('integrante', function (Blueprint $table) {
            // Verificar si la columna existe para evitar errores al revertir
            if (Schema::hasColumn('integrante', 'id_persona')) {
                // El nombre de la restricción es generado por Laravel, la forma segura de eliminarla es por columna
                $table->dropForeign(['id_persona']);
                $table->dropColumn('id_persona');
            }
        });
    }
};
