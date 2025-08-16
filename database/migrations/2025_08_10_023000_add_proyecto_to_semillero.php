<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('semillero')) return;
        Schema::table('semillero', function (Blueprint $table) {
            if (!Schema::hasColumn('semillero', 'id_proyecto')) {
                $table->unsignedBigInteger('id_proyecto')->nullable()->after('id_coordinador');
                $table->index('id_proyecto');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('semillero')) return;
        Schema::table('semillero', function (Blueprint $table) {
            if (Schema::hasColumn('semillero', 'id_proyecto')) {
                $table->dropColumn('id_proyecto');
            }
        });
    }
};






