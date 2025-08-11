<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('curso_asistencia')) {
            Schema::create('curso_asistencia', function (Blueprint $table) {
            $table->id('id_curso_asistencia');
            $table->unsignedBigInteger('id_curso_inscripcion');
            $table->unsignedBigInteger('id_curso_horario');
            $table->boolean('asistio')->default(false);
            $table->text('justificacion')->nullable();
            $table->decimal('calificacion', 5, 2)->nullable();
            $table->timestamps();

            $table->foreign('id_curso_inscripcion')->references('id_curso_inscripcion')->on('curso_inscripcion')->cascadeOnDelete();
            $table->foreign('id_curso_horario')->references('id_curso_horario')->on('curso_horario')->cascadeOnDelete();
            $table->unique(['id_curso_inscripcion','id_curso_horario'], 'uq_asistencia');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('curso_asistencia');
    }
};


