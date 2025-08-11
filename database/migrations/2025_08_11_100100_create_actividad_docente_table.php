<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('actividad_docente')) {
            Schema::create('actividad_docente', function (Blueprint $table) {
                $table->id('id_actividad_docente');
                $table->unsignedBigInteger('id_actividad_formativa');
                $table->unsignedInteger('id_persona');
                $table->string('rol', 50)->default('Facilitador');
                $table->integer('horas_asignadas')->nullable();
                $table->decimal('remuneracion', 12, 2)->nullable();
                $table->text('observaciones')->nullable();
                $table->timestamps();

                $table->foreign('id_actividad_formativa')->references('id_actividad_formativa')->on('actividad_formativa')->cascadeOnDelete();
                // Evitar error de FKs si la tabla persona no coincide de motor/colación
                if (Schema::hasTable('persona')) {
                    try {
                        $table->foreign('id_persona')->references('id_persona')->on('persona');
                    } catch (\Throwable $e) {
                        // Si falla, continuar sin FK dura
                    }
                }
                $table->unique(['id_actividad_formativa','id_persona'], 'uq_actividad_docente');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('actividad_docente');
    }
};


