<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportePersonalizadoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reporte_personalizado', function (Blueprint $table) {
            $table->id('id_reporte');
            $table->unsignedBigInteger('id_usuario'); // Usuario que creó el reporte
            $table->string('nombre', 100); // Nombre descriptivo del reporte
            $table->string('descripcion', 255)->nullable(); // Descripción opcional
            $table->string('modelo_base', 100); // Modelo principal del reporte (ej: 'Proyecto')
            $table->json('columnas_seleccionadas'); // Columnas seleccionadas (JSON)
            $table->json('filtros')->nullable(); // Filtros guardados (JSON)
            $table->json('ordenamiento')->nullable(); // Ordenamiento guardado (JSON)
            $table->boolean('es_publico')->default(false); // Si es visible para otros usuarios
            $table->boolean('activo')->default(true); // Soft delete
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('id_usuario')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reporte_personalizado');
    }
}
