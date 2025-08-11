<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('curso_docente')) {
            Schema::create('curso_docente', function (Blueprint $table) {
                $table->id('id_curso_docente');
                $table->unsignedBigInteger('id_curso');
                $table->unsignedInteger('id_persona');
                $table->string('rol', 50)->default('Principal');
                $table->integer('horas_asignadas')->nullable();
                $table->decimal('remuneracion', 12, 2)->nullable();
                $table->text('observaciones')->nullable();
                $table->timestamps();

                $table->foreign('id_curso')->references('id_curso')->on('curso')->cascadeOnDelete();
                if (Schema::hasTable('persona')) {
                    $table->foreign('id_persona')->references('id_persona')->on('persona');
                }
                $table->unique(['id_curso','id_persona'], 'uq_curso_docente');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('curso_docente');
    }
};


