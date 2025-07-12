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
        if (!Schema::hasTable('vinculacion_ods')) {
            Schema::create('vinculacion_ods', function (Blueprint $table) {
                $table->bigIncrements('id_vinculacion_ods');
                $table->unsignedBigInteger('id_vinculacion');
                $table->unsignedBigInteger('id_ods');
                $table->timestamps();
            });
            Schema::table('vinculacion_ods', function (Blueprint $table) {
                $table->foreign('id_vinculacion')->references('id_vinculacion')->on('vinculacion')->onDelete('cascade');
                // Asume que existe tabla 'ods' con PK 'id_ods'
                $table->foreign('id_ods')->references('id_ods')->on('ods')->onDelete('restrict');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vinculacion_ods');
    }
};
