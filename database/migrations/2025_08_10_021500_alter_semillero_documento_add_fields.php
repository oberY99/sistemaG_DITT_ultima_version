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
                if (!Schema::hasColumn('semillero_documento', 'fecha')) {
                    $table->date('fecha')->nullable()->after('id_semillero');
                }
                if (!Schema::hasColumn('semillero_documento', 'entregable')) {
                    $table->string('entregable', 100)->nullable()->after('titulo');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('semillero_documento')) {
            Schema::table('semillero_documento', function (Blueprint $table) {
                if (Schema::hasColumn('semillero_documento', 'fecha')) {
                    $table->dropColumn('fecha');
                }
                if (Schema::hasColumn('semillero_documento', 'entregable')) {
                    $table->dropColumn('entregable');
                }
            });
        }
    }
};


