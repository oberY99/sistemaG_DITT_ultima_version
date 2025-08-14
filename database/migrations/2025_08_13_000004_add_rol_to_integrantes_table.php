<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('integrantes')) { return; }
        Schema::table('integrantes', function (Blueprint $table) {
            if (!Schema::hasColumn('integrantes', 'rol')) {
                $table->string('rol', 80)->nullable()->after('vinculo');
            }
        });

        try {
            DB::table('integrantes')->whereNull('rol')->update(['rol' => 'Investigador']);
        } catch (\Throwable $e) {}
    }

    public function down(): void
    {
        if (!Schema::hasTable('integrantes')) { return; }
        Schema::table('integrantes', function (Blueprint $table) {
            if (Schema::hasColumn('integrantes', 'rol')) {
                $table->dropColumn('rol');
            }
        });
    }
};


