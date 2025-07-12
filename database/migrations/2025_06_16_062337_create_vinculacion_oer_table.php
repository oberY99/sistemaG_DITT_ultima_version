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
        if (!Schema::hasTable('vinculacion_oer')) {
            Schema::create('vinculacion_oer', function (Blueprint $table) {
                $table->bigIncrements('id_vinculacion_oer');
                $table->unsignedBigInteger('id_vinculacion');
                $table->unsignedBigInteger('id_oer');
                $table->timestamps();
            });
            Schema::table('vinculacion_oer', function (Blueprint $table) {
                $table->foreign('id_vinculacion')->references('id_vinculacion')->on('vinculacion')->onDelete('cascade');
                // Asume que existe tabla 'oer' con PK 'id_oer'
                $table->foreign('id_oer')->references('id_oer')->on('oer')->onDelete('restrict');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vinculacion_oer');
    }
};
