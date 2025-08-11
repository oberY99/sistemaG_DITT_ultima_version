<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('semillero', function (Blueprint $table) {
            if (!Schema::hasColumn('semillero', 'estado')) {
                $table->enum('estado', ['Activo','En pausa','Inactivo'])
                    ->default('Activo')
                    ->after('activo');
            }
            // índice único simple (si falla porque ya existe, no romper la migración)
            try {
                $table->unique('codigo', 'uq_semillero_codigo');
            } catch (\Throwable $e) {
                // ignore
            }
        });
    }

    public function down(): void
    {
        Schema::table('semillero', function (Blueprint $table) {
            if (Schema::hasColumn('semillero', 'estado')) {
                $table->dropColumn('estado');
            }
            // no eliminamos el índice único por seguridad
        });
    }
};


