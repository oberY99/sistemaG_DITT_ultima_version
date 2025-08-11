<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('actividad_horario')) {
            Schema::create('actividad_horario', function (Blueprint $table) {
                $table->id('id_actividad_horario');
                $table->unsignedBigInteger('id_actividad_formativa');
                $table->date('fecha');
                $table->time('hora_inicio');
                $table->time('hora_fin');
                $table->string('modalidad', 50)->default('Presencial');
                $table->string('aula_o_lugar', 255)->nullable();
                $table->string('enlace_virtual', 255)->nullable();
                $table->timestamps();

                $table->foreign('id_actividad_formativa')->references('id_actividad_formativa')->on('actividad_formativa')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('actividad_horario');
    }
};


