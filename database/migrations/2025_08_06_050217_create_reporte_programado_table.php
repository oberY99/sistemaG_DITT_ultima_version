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
        if (!Schema::hasTable('reporte_programado')) {
            Schema::create('reporte_programado', function (Blueprint $table) {
                $table->id('id_reporte_programado');
                $table->foreignId('id_reporte_personalizado')->constrained('reportes_personalizados', 'id_reporte_personalizado');
                $table->string('formato', 20); // pdf, excel
                $table->string('frecuencia', 50); // diario, semanal, mensual
                $table->json('configuracion_frecuencia')->nullable(); // dia_semana, dia_mes, etc.
                $table->time('hora_ejecucion');
                $table->json('destinatarios'); // array de correos
                $table->boolean('activo')->default(true);
                $table->timestamp('ultima_ejecucion')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reporte_programado');
    }
};
