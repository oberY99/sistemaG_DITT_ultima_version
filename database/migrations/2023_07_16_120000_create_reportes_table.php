<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reportes', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->string('modelo');
            // Usar text en vez de json para mayor compatibilidad
            $table->text('columnas');
            $table->text('filtros')->nullable();
            // Primero crear la columna y luego la restricción
            $table->unsignedBigInteger('usuario_id');
            $table->foreign('usuario_id')->references('id')->on('users')->onDelete('cascade');
            $table->boolean('es_publico')->default(false);
            // Agregar columnas adicionales que pueden ser útiles
            $table->string('orden_columna')->nullable();
            $table->string('orden_direccion')->nullable()->default('asc');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reportes');
    }
};
