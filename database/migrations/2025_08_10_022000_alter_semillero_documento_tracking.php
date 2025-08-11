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
                if (!Schema::hasColumn('semillero_documento', 'estado')) {
                    $table->enum('estado', ['Pendiente','En proceso','Completado','Observado'])->default('Pendiente')->after('entregable');
                }
                if (!Schema::hasColumn('semillero_documento', 'avance')) {
                    $table->unsignedTinyInteger('avance')->default(0)->after('estado');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('semillero_documento')) {
            Schema::table('semillero_documento', function (Blueprint $table) {
                if (Schema::hasColumn('semillero_documento', 'avance')) {
                    $table->dropColumn('avance');
                }
                if (Schema::hasColumn('semillero_documento', 'estado')) {
                    $table->dropColumn('estado');
                }
            });
        }
    }
};


