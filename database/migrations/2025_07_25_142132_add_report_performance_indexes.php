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
        // Índices para tabla proyecto (consultas frecuentes en reportes)
        Schema::table('proyecto', function (Blueprint $table) {
            $table->index(['id_estado_proyecto', 'activo'], 'idx_proyecto_estado_activo');
            $table->index(['id_escuela', 'activo'], 'idx_proyecto_escuela_activo');
            $table->index(['fecha_inicio', 'fecha_fin'], 'idx_proyecto_fechas');
            $table->index(['id_asesor', 'activo'], 'idx_proyecto_asesor_activo');
            $table->index(['created_at', 'activo'], 'idx_proyecto_created_activo');
        });

        // Índices para tabla persona (búsquedas frecuentes)
        Schema::table('persona', function (Blueprint $table) {
            $table->index(['nombres', 'activo'], 'idx_persona_nombres_activo');
            $table->index(['nro_doc', 'activo'], 'idx_persona_doc_activo');
            $table->index(['correo', 'activo'], 'idx_persona_correo_activo');
            $table->index(['id_tipo_persona', 'activo'], 'idx_persona_tipo_activo');
        });

        // Índices para tabla proyecto_integrante (relaciones frecuentes)
        Schema::table('proyecto_integrante', function (Blueprint $table) {
            $table->index(['id_proyecto', 'activo'], 'idx_integrante_proyecto_activo');
            $table->index(['persona_id', 'activo'], 'idx_integrante_persona_activo');
            $table->index(['id_proyecto', 'persona_id', 'activo'], 'idx_integrante_proyecto_persona_activo');
        });

        // Índices para tabla vinculacion (reportes de vinculación)
        Schema::table('vinculacion', function (Blueprint $table) {
            $table->index(['id_proyecto', 'activo'], 'idx_vinculacion_proyecto_activo');
            $table->index(['created_at', 'activo'], 'idx_vinculacion_created_activo');
        });

        // Índices para tabla presupuesto (análisis financiero)
        Schema::table('presupuesto', function (Blueprint $table) {
            $table->index(['id_proyecto', 'activo'], 'idx_presupuesto_proyecto_activo');
            $table->index(['monto', 'activo'], 'idx_presupuesto_monto_activo');
        });

        // Índices para tabla usuario (reportes de usuarios)
        Schema::table('usuario', function (Blueprint $table) {
            $table->index(['estado', 'created_at'], 'idx_usuario_estado_created');
            $table->index(['id_rol_usuario', 'estado'], 'idx_usuario_rol_estado');
        });

        // Índices para tabla reporte_personalizado (acceso rápido a reportes guardados)
        Schema::table('reporte_personalizado', function (Blueprint $table) {
            $table->index(['id_usuario', 'activo'], 'idx_reporte_usuario_activo');
            $table->index(['es_publico', 'activo'], 'idx_reporte_publico_activo');
            $table->index(['modelo_base', 'activo'], 'idx_reporte_modelo_activo');
            $table->index(['created_at', 'activo'], 'idx_reporte_created_activo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proyecto', function (Blueprint $table) {
            $table->dropIndex('idx_proyecto_estado_activo');
            $table->dropIndex('idx_proyecto_escuela_activo');
            $table->dropIndex('idx_proyecto_fechas');
            $table->dropIndex('idx_proyecto_asesor_activo');
            $table->dropIndex('idx_proyecto_created_activo');
        });

        Schema::table('persona', function (Blueprint $table) {
            $table->dropIndex('idx_persona_nombres_activo');
            $table->dropIndex('idx_persona_doc_activo');
            $table->dropIndex('idx_persona_correo_activo');
            $table->dropIndex('idx_persona_tipo_activo');
        });

        Schema::table('proyecto_integrante', function (Blueprint $table) {
            $table->dropIndex('idx_integrante_proyecto_activo');
            $table->dropIndex('idx_integrante_persona_activo');
            $table->dropIndex('idx_integrante_proyecto_persona_activo');
        });

        Schema::table('vinculacion', function (Blueprint $table) {
            $table->dropIndex('idx_vinculacion_proyecto_activo');
            $table->dropIndex('idx_vinculacion_created_activo');
        });

        Schema::table('presupuesto', function (Blueprint $table) {
            $table->dropIndex('idx_presupuesto_proyecto_activo');
            $table->dropIndex('idx_presupuesto_monto_activo');
        });

        Schema::table('usuario', function (Blueprint $table) {
            $table->dropIndex('idx_usuario_estado_created');
            $table->dropIndex('idx_usuario_rol_estado');
        });

        Schema::table('reporte_personalizado', function (Blueprint $table) {
            $table->dropIndex('idx_reporte_usuario_activo');
            $table->dropIndex('idx_reporte_publico_activo');
            $table->dropIndex('idx_reporte_modelo_activo');
            $table->dropIndex('idx_reporte_created_activo');
        });
    }
};
