<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('actividad_asistencia')) {
            Schema::create('actividad_asistencia', function (Blueprint $table) {
                $table->id('id_actividad_asistencia');
                $table->unsignedBigInteger('id_actividad_inscripcion');
                $table->unsignedBigInteger('id_actividad_horario');
                $table->boolean('asistio')->default(false);
                $table->text('justificacion')->nullable();
                $table->decimal('calificacion', 5, 2)->nullable();
                $table->timestamps();

                $table->foreign('id_actividad_inscripcion')->references('id_actividad_inscripcion')->on('actividad_inscripcion')->cascadeOnDelete();
                $table->foreign('id_actividad_horario')->references('id_actividad_horario')->on('actividad_horario')->cascadeOnDelete();
                $table->unique(['id_actividad_inscripcion','id_actividad_horario'], 'uq_actividad_asistencia');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('actividad_asistencia');
    }
};


