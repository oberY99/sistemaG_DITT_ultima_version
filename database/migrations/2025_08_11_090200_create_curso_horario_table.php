<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('curso_horario')) {
            Schema::create('curso_horario', function (Blueprint $table) {
            $table->id('id_curso_horario');
            $table->unsignedBigInteger('id_curso');
            $table->date('fecha');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->string('modalidad', 50)->default('Presencial');
            $table->string('aula_o_lugar', 255)->nullable();
            $table->string('enlace_virtual', 255)->nullable();
            $table->timestamps();

            $table->foreign('id_curso')->references('id_curso')->on('curso')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('curso_horario');
    }
};


