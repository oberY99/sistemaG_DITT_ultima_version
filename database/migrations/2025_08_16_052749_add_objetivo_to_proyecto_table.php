<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Verifica si la tabla existe y si no tiene la columna 'objetivo'
        if (Schema::hasTable('proyecto') && !Schema::hasColumn('proyecto', 'objetivo')) {
            Schema::table('proyecto', function (Blueprint $table) {
                // Agrega la columna 'objetivo' después de 'resumen_ejecutivo'
                $table->text('objetivo')->nullable()->after('resumen_ejecutivo');
            });
        }
    }

    public function down(): void
    {
        // Para deshacer los cambios si es necesario
        if (Schema::hasTable('proyecto') && Schema::hasColumn('proyecto', 'objetivo')) {
            Schema::table('proyecto', function (Blueprint $table) {
                $table->dropColumn('objetivo');
            });
        }
    }
};
