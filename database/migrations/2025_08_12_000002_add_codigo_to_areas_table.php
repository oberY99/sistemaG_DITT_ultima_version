<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('areas', 'codigo')) {
            Schema::table('areas', function (Blueprint $table) {
                $table->string('codigo', 10)->nullable()->after('nombre');
            });
            // Backfill provisional con slug del nombre para evitar nulos únicos
            $areas = DB::table('areas')->select('id', 'nombre')->get();
            foreach ($areas as $a) {
                $slug = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $a->nombre), 0, 10));
                DB::table('areas')->where('id', $a->id)->update(['codigo' => $slug ?: 'AREA'.$a->id]);
            }
            Schema::table('areas', function (Blueprint $table) {
                $table->string('codigo', 10)->unique()->change();
            });
        }
    }

    public function down(): void
    {
        Schema::table('areas', function (Blueprint $table) {
            if (Schema::hasColumn('areas', 'codigo')) {
                $table->dropUnique(['codigo']);
                $table->dropColumn('codigo');
            }
        });
    }
};


