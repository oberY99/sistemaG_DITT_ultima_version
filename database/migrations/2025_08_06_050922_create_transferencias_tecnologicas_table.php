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
        if (!Schema::hasTable('transferencias_tecnologicas')) {
            Schema::create('transferencias_tecnologicas', function (Blueprint $table) {
                $table->id('id_transferencia');
                $table->string('titulo_tecnologia');
                $table->text('resumen_tecnologia');
                $table->text('problema_resuelve');
                $table->text('solucion_propuesta');
                
                $table->foreignId('id_proyecto')->nullable()->constrained('proyectos', 'id_proyecto');
                $table->foreignId('id_investigador_principal')->constrained('personas', 'id_persona');
                
                $table->string('tipo_transferencia'); // Comercial, No Comercial, Generación de Empresa
                $table->string('modalidad'); // Licencia, Consultoría, Colaboración, Spin-off, etc.
                $table->string('sector_aplicacion');
                $table->string('estado_actual'); // En evaluación, En negociación, Finalizada, etc.
                
                $table->integer('nivel_trl_inicial');
                $table->integer('nivel_trl_final')->nullable();
                
                $table->date('fecha_inicio');
                $table->date('fecha_finalizacion')->nullable();
                
                $table->decimal('presupuesto', 15, 2)->nullable();
                
                $table->text('grado_innovacion')->nullable();
                $table->text('mercado_potencial')->nullable();
                $table->text('modelo_negocio')->nullable();
                
                $table->string('propiedad_intelectual')->nullable(); // Patente, Derecho de Autor, Secreto Industrial
                $table->json('publicaciones_relacionadas')->nullable();
                $table->json('colaboradores_externos')->nullable();
                $table->json('acuerdos_relacionados')->nullable();
                
                $table->json('palabras_clave')->nullable();
                $table->text('observaciones')->nullable();
                
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transferencias_tecnologicas');
    }
};
