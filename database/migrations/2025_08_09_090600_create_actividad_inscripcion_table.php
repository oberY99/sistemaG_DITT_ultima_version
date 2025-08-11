<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividad_inscripcion', function (Blueprint $table) {
            $table->id('id_actividad_inscripcion');
            $table->unsignedBigInteger('id_actividad_formativa');
            $table->unsignedInteger('id_persona')->nullable();
            $table->string('dni', 12)->nullable();
            $table->string('nombre', 255)->nullable();
            $table->string('correo', 255)->nullable();
            $table->string('estado', 50)->default('Inscrito');
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index(['id_actividad_formativa']);
            $table->foreign('id_actividad_formativa')->references('id_actividad_formativa')->on('actividad_formativa')->cascadeOnDelete();
            if (Schema::hasTable('persona')) {
                $table->foreign('id_persona')->references('id_persona')->on('persona');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividad_inscripcion');
    }
};
