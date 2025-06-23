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
        Schema::table('proyecto', function (Blueprint $table) {
            $table->unsignedBigInteger('id_sublinea_investigacion')->nullable()->after('id_escuela');
            $table->foreign('id_sublinea_investigacion')
                  ->references('id')->on('sub_linea_investigacion')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proyecto', function (Blueprint $table) {
            $table->dropForeign(['id_sublinea_investigacion']);
            $table->dropColumn('id_sublinea_investigacion');
        });
    }
};
