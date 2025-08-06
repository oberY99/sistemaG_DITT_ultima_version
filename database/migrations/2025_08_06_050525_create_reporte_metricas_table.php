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
        if (!Schema::hasTable('reporte_metricas')) {
            Schema::create('reporte_metricas', function (Blueprint $table) {
                $table->id('id_metrica');
                $table->foreignId('id_reporte_personalizado')->constrained('reportes_personalizados', 'id_reporte_personalizado');
                $table->string('nombre_metrica');
                $table->string('tipo_visualizacion'); // 'numero', 'grafico_barras', 'grafico_torta'
                $table->json('configuracion_metrica');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reporte_metricas');
    }
};
