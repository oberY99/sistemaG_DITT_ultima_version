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
        if (!Schema::hasTable('vinculacion')) {
            Schema::create('vinculacion', function (Blueprint $table) {
                $table->bigIncrements('id_vinculacion');
                $table->unsignedBigInteger('id_proyecto');
                $table->timestamps();
            });
            Schema::table('vinculacion', function (Blueprint $table) {
                $table->foreign('id_proyecto')->references('id_proyecto')->on('proyecto')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vinculacion');
    }
};
