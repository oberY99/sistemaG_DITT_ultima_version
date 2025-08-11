<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semillero', function (Blueprint $table) {
            $table->id('id_semillero');
            $table->string('codigo', 50)->unique();
            $table->string('nombre', 255);
            $table->text('descripcion')->nullable();
            $table->unsignedBigInteger('id_escuela')->nullable();
            $table->unsignedInteger('id_lider')->nullable(); // referencia a persona
            $table->date('fecha_creacion')->nullable();
            $table->string('estado', 50)->default('Activo');
            $table->boolean('activo')->default(true);
            $table->timestamps();

            // Índices
            $table->index(['id_escuela']);
            $table->index(['id_lider']);

            // FKs opcionales (no fallan si no existen en SQLite)
            if (Schema::hasTable('persona')) {
                $table->foreign('id_lider')->references('id_persona')->on('persona');
            }
            if (Schema::hasTable('escuela')) {
                $table->foreign('id_escuela')->references('id_escuela')->on('escuela');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semillero');
    }
};
