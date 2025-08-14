<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('fases_ditt')) { return; }
        try {
            DB::table('fases_ditt')
                ->whereRaw("LOWER(nombre) REGEXP 'propiedad|intelect'")
                ->update(['activo' => false, 'orden' => 99]);
        } catch (\Throwable $e) {}
    }

    public function down(): void
    {
        if (!Schema::hasTable('fases_ditt')) { return; }
        try {
            DB::table('fases_ditt')
                ->where('nombre', 'Propiedad Intelectual')
                ->update(['activo' => true]);
        } catch (\Throwable $e) {}
    }
};


