<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('curso_documento')) {
            Schema::create('curso_documento', function (Blueprint $table) {
            $table->id('id_curso_documento');
            $table->unsignedBigInteger('id_curso');
            $table->string('nombre');
            $table->string('path');
            $table->string('tipo', 50)->default('material');
            $table->boolean('visible_a_inscritos')->default(true);
            $table->timestamps();

            $table->foreign('id_curso')->references('id_curso')->on('curso')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('curso_documento');
    }
};


