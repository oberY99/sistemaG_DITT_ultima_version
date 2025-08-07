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
        Schema::table('poi_tareas', function (Blueprint $table) {
            $table->unsignedBigInteger('area_tematica_id')->nullable()->after('area_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('poi_tareas', function (Blueprint $table) {
            $table->dropColumn('area_tematica_id');
        });
    }
};
