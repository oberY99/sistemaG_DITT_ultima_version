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
        Schema::create('reporte_metricas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_id');
            $table->string('modelo', 100);
            $table->decimal('tiempo_ejecucion', 10, 2); // en milisegundos
            $table->bigInteger('memoria_utilizada'); // en bytes
            $table->integer('registros_procesados');
            $table->integer('consultas_ejecutadas');
            $table->boolean('cache_hit')->default(false);
            $table->json('filtros_aplicados')->nullable();
            $table->json('columnas_seleccionadas')->nullable();
            $table->timestamp('created_at');

            // Índices para optimización de consultas analytics
            $table->index(['usuario_id', 'created_at'], 'idx_metricas_usuario_fecha');
            $table->index(['modelo', 'created_at'], 'idx_metricas_modelo_fecha');
            $table->index(['tiempo_ejecucion', 'created_at'], 'idx_metricas_tiempo_fecha');
            $table->index(['cache_hit', 'created_at'], 'idx_metricas_cache_fecha');
            $table->index('created_at', 'idx_metricas_created');

            // Clave foránea
            $table->foreign('usuario_id')->references('id')->on('usuario')->onDelete('cascade');
            $table->foreign('id_reporte')->references('id')->on('reportes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reporte_metricas');
    }
};
