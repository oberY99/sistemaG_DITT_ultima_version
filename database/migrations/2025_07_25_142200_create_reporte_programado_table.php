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
        Schema::create('reporte_programado', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_reporte');
            $table->unsignedBigInteger('id_usuario');
            $table->enum('frecuencia', ['diario', 'semanal', 'mensual', 'trimestral', 'anual']);
            $table->enum('formato', ['excel', 'pdf', 'csv'])->default('excel');
            $table->boolean('enviar_email')->default(false);
            $table->boolean('guardar_archivo')->default(true);
            $table->boolean('activo')->default(true);
            $table->datetime('proxima_ejecucion');
            $table->datetime('ultima_ejecucion')->nullable();
            $table->enum('ultimo_estado', ['pendiente', 'exitoso', 'fallido'])->default('pendiente');
            $table->text('ultimo_error')->nullable();
            $table->integer('total_ejecuciones')->default(0);
            $table->integer('intentos_fallidos')->default(0);
            $table->timestamps();

            // Índices para optimización
            $table->index(['activo', 'proxima_ejecucion'], 'idx_reporte_prog_activo_proxima');
            $table->index(['id_usuario', 'activo'], 'idx_reporte_prog_usuario_activo');
            $table->index(['frecuencia', 'activo'], 'idx_reporte_prog_frecuencia_activo');
            $table->index(['ultimo_estado', 'ultima_ejecucion'], 'idx_reporte_prog_estado_ultima');

            // Claves foráneas
            $table->foreign('id_reporte')->references('id')->on('reportes')->onDelete('cascade');
            $table->foreign('id_usuario')->references('usuario_id')->on('usuario')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reporte_programado');
    }
};
