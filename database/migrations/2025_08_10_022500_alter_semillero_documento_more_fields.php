<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('semillero_documento')) {
            Schema::table('semillero_documento', function (Blueprint $table) {
                if (!Schema::hasColumn('semillero_documento', 'id_integrante')) {
                    $table->unsignedBigInteger('id_integrante')->nullable()->after('id_semillero');
                    $table->index('id_integrante');
                }
                if (!Schema::hasColumn('semillero_documento', 'prioridad')) {
                    $table->enum('prioridad', ['Baja','Media','Alta'])->default('Media')->after('avance');
                }
                if (!Schema::hasColumn('semillero_documento', 'etiquetas')) {
                    $table->text('etiquetas')->nullable()->after('prioridad'); // JSON como texto
                }
                if (!Schema::hasColumn('semillero_documento', 'id_proyecto')) {
                    $table->unsignedBigInteger('id_proyecto')->nullable()->after('etiquetas');
                    $table->index('id_proyecto');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('semillero_documento')) {
            Schema::table('semillero_documento', function (Blueprint $table) {
                if (Schema::hasColumn('semillero_documento', 'id_proyecto')) {
                    $table->dropColumn('id_proyecto');
                }
                if (Schema::hasColumn('semillero_documento', 'etiquetas')) {
                    $table->dropColumn('etiquetas');
                }
                if (Schema::hasColumn('semillero_documento', 'prioridad')) {
                    $table->dropColumn('prioridad');
                }
                if (Schema::hasColumn('semillero_documento', 'id_integrante')) {
                    $table->dropColumn('id_integrante');
                }
            });
        }
    }
};






