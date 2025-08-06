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
        if (!Schema::hasTable('evaluaciones_trl')) {
            Schema::create('evaluaciones_trl', function (Blueprint $table) {
                $table->id('id_evaluacion_trl');
                $table->unsignedBigInteger('id_transferencia');
                $table->integer('nivel_trl_anterior')->nullable();
                $table->integer('nivel_trl_actual');
                $table->date('fecha_evaluacion');
                $table->unsignedBigInteger('evaluado_por');
                $table->text('justificacion');
                $table->json('evidencias')->nullable();
                $table->text('observaciones')->nullable();
                $table->text('recomendaciones')->nullable();
                $table->date('proxima_evaluacion')->nullable();
                $table->boolean('aprobado')->default(false);
                $table->unsignedBigInteger('aprobado_por')->nullable();
                $table->datetime('fecha_aprobacion')->nullable();
                $table->boolean('activo')->default(true);
                $table->timestamps();
                $table->char('trial677', 1)->nullable()->comment('TRIAL');

                // Foreign keys (asumiendo nombres de tablas y columnas estándar)
                $table->foreign('id_transferencia')->references('id_transferencia')->on('transferencias_tecnologicas')->onDelete('cascade');
                $table->foreign('evaluado_por')->references('id')->on('users')->onDelete('restrict');
                $table->foreign('aprobado_por')->references('id')->on('users')->onDelete('restrict');

                // Indexes
                $table->index(['id_transferencia', 'nivel_trl_actual']);
                $table->index('activo');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluaciones_trl');
    }
};
