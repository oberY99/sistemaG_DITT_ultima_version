<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('actividad_documento')) {
            Schema::create('actividad_documento', function (Blueprint $table) {
                $table->id('id_actividad_documento');
                $table->unsignedBigInteger('id_actividad_formativa');
                $table->string('nombre');
                $table->string('path');
                $table->string('tipo', 50)->default('material');
                $table->boolean('visible_a_inscritos')->default(true);
                $table->timestamps();

                $table->foreign('id_actividad_formativa')->references('id_actividad_formativa')->on('actividad_formativa')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('actividad_documento');
    }
};


