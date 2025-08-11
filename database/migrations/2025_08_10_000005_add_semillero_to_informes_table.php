<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('informes')) {
            Schema::table('informes', function (Blueprint $table) {
                if (!Schema::hasColumn('informes', 'id_semillero')) {
                    $table->unsignedInteger('id_semillero')->nullable()->after('id');
                    $table->index('id_semillero', 'idx_inf_semillero');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('informes')) {
            Schema::table('informes', function (Blueprint $table) {
                if (Schema::hasColumn('informes', 'id_semillero')) {
                    $table->dropIndex('idx_inf_semillero');
                    $table->dropColumn('id_semillero');
                }
            });
        }
    }
};


