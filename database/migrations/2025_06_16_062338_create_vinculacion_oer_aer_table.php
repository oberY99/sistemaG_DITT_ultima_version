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
        if (!Schema::hasTable('vinculacion_oer_aer')) {
            Schema::create('vinculacion_oer_aer', function (Blueprint $table) {
                $table->bigIncrements('id_vinculacion_oer_aer');
                $table->unsignedBigInteger('id_vinculacion_oer');
                $table->unsignedBigInteger('id_aer');
                $table->timestamps();
            });
            Schema::table('vinculacion_oer_aer', function (Blueprint $table) {
                $table->foreign('id_vinculacion_oer')->references('id_vinculacion_oer')->on('vinculacion_oer')->onDelete('cascade');
                // Asume que existe tabla 'aer' con PK 'id_aer'
                $table->foreign('id_aer')->references('id_aer')->on('aer')->onDelete('restrict');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vinculacion_oer_aer');
    }
};
