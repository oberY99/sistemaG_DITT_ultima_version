<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('integrante', function (Blueprint $table) {
            if (!Schema::hasColumn('integrante', 'id_persona')) {
                $table->unsignedBigInteger('id_persona')->nullable()->after('proyecto_id');
                $table->foreign('id_persona')
                    ->references('id_persona')->on('persona')
                    ->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('integrante', function (Blueprint $table) {
            if (Schema::hasColumn('integrante', 'id_persona')) {
                $table->dropForeign(['id_persona']);
                $table->dropColumn('id_persona');
            }
        });
    }
};
