<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('proyecto_documento')) {
            Schema::create('proyecto_documento', function (Blueprint $table) {
                $table->id('id_proyecto_documento');
                $table->unsignedBigInteger('id_proyecto');
                $table->string('nombre');
                $table->string('path');
                $table->string('tipo', 50)->default('material');
                $table->boolean('visible')->default(true);
                $table->timestamps();

                $table->foreign('id_proyecto')->references('id_proyecto')->on('proyecto')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('proyecto_documento');
    }
};
