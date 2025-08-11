<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('poi_tareas')) {
        Schema::create('poi_tareas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')->constrained('areas')->onDelete('cascade');
            $table->unsignedBigInteger('usuario_id');
            $table->foreign('usuario_id')->references('id_usuario')->on('usuario')->onDelete('cascade');
            
            // Campos principales del POI
            $table->string('tarea_operativa_poi_2025', 500);
            $table->text('descripcion');
            $table->string('unidad_medida', 100);
            $table->decimal('meta_anual', 10, 2);
            $table->decimal('resultado_actual', 10, 2)->default(0);
            $table->decimal('porcentaje_cumplimiento', 5, 2)->default(0);
            $table->text('propuesta_mejora_ajustes')->nullable();
            
            // Campos adicionales para gestión
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_limite')->nullable();
            $table->enum('estado', ['pendiente', 'en_progreso', 'completado', 'retrasado'])->default('pendiente');
            $table->enum('prioridad', ['baja', 'media', 'alta', 'critica'])->default('media');
            
            // Campos de seguimiento
            $table->text('observaciones')->nullable();
            $table->date('ultima_actualizacion')->nullable();
            $table->unsignedBigInteger('responsable_seguimiento_id')->nullable();
            $table->foreign('responsable_seguimiento_id')->references('id_usuario')->on('usuario');
            
            $table->boolean('activo')->default(true);
            $table->timestamps();
            
            // Índices para optimización
            $table->index(['area_id', 'usuario_id']);
            $table->index(['estado', 'prioridad']);
            $table->index('porcentaje_cumplimiento');
        });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('poi_tareas');
    }
};