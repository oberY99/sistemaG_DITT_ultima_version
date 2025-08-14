<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('fases_ditt')) {
            return; // nada que actualizar
        }

        Schema::table('fases_ditt', function (Blueprint $table) {
            if (!Schema::hasColumn('fases_ditt', 'activo')) {
                $table->boolean('activo')->default(true)->after('descripcion');
            }
            if (!Schema::hasColumn('fases_ditt', 'orden')) {
                $table->unsignedInteger('orden')->nullable()->after('activo');
            }
        });

        // Normalizar nombres y orden sugerido sin romper FKs
        try {
            // Dirección de Innovación y Transferencia Tecnológica
            DB::table('fases_ditt')
                ->whereRaw("LOWER(nombre) REGEXP 'innov|transfer'")
                ->update(['nombre' => 'Dirección de Innovación y Transferencia Tecnológica', 'orden' => 1, 'activo' => true]);

            // Incubadora
            DB::table('fases_ditt')
                ->whereRaw("LOWER(nombre) REGEXP 'incub'")
                ->update(['nombre' => 'Incubadora', 'orden' => 2, 'activo' => true]);

            // Dirección de Investigación
            DB::table('fases_ditt')
                ->whereRaw("LOWER(nombre) REGEXP 'investig'")
                ->update(['nombre' => 'Dirección de Investigación', 'orden' => 3, 'activo' => true]);

            // Propiedad Intelectual (si existe)
            DB::table('fases_ditt')
                ->whereRaw("LOWER(nombre) REGEXP 'propiedad|intelect'")
                ->update(['nombre' => 'Propiedad Intelectual', 'orden' => 4, 'activo' => true]);

            // Asegurar que otras fases queden activas y al final
            DB::table('fases_ditt')->whereNull('orden')->update(['orden' => 99]);
        } catch (\Throwable $e) {
            // Ignorar errores de actualización de datos para no romper la migración
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('fases_ditt')) { return; }
        Schema::table('fases_ditt', function (Blueprint $table) {
            if (Schema::hasColumn('fases_ditt', 'orden')) {
                $table->dropColumn('orden');
            }
            if (Schema::hasColumn('fases_ditt', 'activo')) {
                $table->dropColumn('activo');
            }
        });
    }
};


