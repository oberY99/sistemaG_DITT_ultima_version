<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividad_formativa', function (Blueprint $table) {
            $table->id('id_actividad_formativa');
            $table->string('codigo', 50)->unique();
            $table->string('nombre', 255);
            $table->text('descripcion')->nullable();
            $table->string('tipo', 50)->default('Taller'); // Taller, Charla, Seminario
            $table->string('modalidad', 50)->default('Presencial');
            $table->date('fecha')->nullable();
            $table->integer('duracion_horas')->nullable();
            $table->integer('cupos')->nullable();
            $table->string('estado', 50)->default('Programado');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividad_formativa');
    }
};
