<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * 🚨 CORRECCIÓN CRÍTICA: Arreglar id_proyecto en proyectos_subvencionados
     * 
     * PROBLEMA: proyectos_subvencionados.id_proyecto almacena códigos ('PROJ001') 
     * en lugar de IDs numéricos (141, 142, etc.)
     * 
     * SOLUCIÓN: Corregir datos existentes y cambiar tipo de campo
     */
    public function up()
    {
        try {
            DB::beginTransaction();
            
            // 🔍 PASO 1: Verificar datos existentes
            $registrosIncorrectos = DB::table('proyectos_subvencionados')
                ->whereRaw('id_proyecto REGEXP "^[A-Z]"') // Códigos que empiezan con letra
                ->get();
                
            echo "📊 Registros con códigos incorrectos encontrados: " . $registrosIncorrectos->count() . "\n";
            
            // 🔧 PASO 2: Corregir cada registro
            foreach ($registrosIncorrectos as $registro) {
                echo "🔍 Procesando registro ID {$registro->id} con id_proyecto: '{$registro->id_proyecto}'\n";
                
                // Buscar proyecto por código
                $proyecto = DB::table('proyecto')
                    ->where('codigo', $registro->id_proyecto)
                    ->first();
                    
                if ($proyecto) {
                    // ✅ CORRECCIÓN: Actualizar con ID numérico correcto
                    DB::table('proyectos_subvencionados')
                        ->where('id', $registro->id)
                        ->update(['id_proyecto' => $proyecto->id_proyecto]);
                        
                    echo "✅ Corregido: '{$registro->id_proyecto}' → {$proyecto->id_proyecto}\n";
                } else {
                    // ⚠️ ADVERTENCIA: Proyecto no encontrado
                    echo "⚠️ ADVERTENCIA: No se encontró proyecto con código '{$registro->id_proyecto}'\n";
                    
                    // Opción: Establecer como NULL o buscar por título
                    DB::table('proyectos_subvencionados')
                        ->where('id', $registro->id)
                        ->update(['id_proyecto' => null]);
                        
                    echo "🔧 Establecido como NULL para revisión manual\n";
                }
            }
            
            // 🔧 PASO 3: Cambiar tipo de campo a INT (opcional)
            // NOTA: Solo si todos los datos están corregidos
            if ($registrosIncorrectos->count() > 0) {
                echo "\n🔄 MODIFICANDO ESTRUCTURA DE CAMPO...\n";
                
                // Cambiar tipo de campo de VARCHAR a INT
                Schema::table('proyectos_subvencionados', function (Blueprint $table) {
                    $table->unsignedInteger('id_proyecto')->nullable()->change();
                });
                
                // Agregar clave foránea
                Schema::table('proyectos_subvencionados', function (Blueprint $table) {
                    $table->foreign('id_proyecto')
                          ->references('id_proyecto')
                          ->on('proyecto')
                          ->onDelete('set null')
                          ->onUpdate('cascade');
                });
                
                echo "✅ Campo id_proyecto convertido a INT con clave foránea\n";
            }
            
            DB::commit();
            echo "\n🎯 ¡CORRECCIÓN COMPLETADA EXITOSAMENTE!\n";
            
        } catch (\Exception $e) {
            DB::rollBack();
            echo "\n❌ ERROR EN LA CORRECCIÓN: " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    /**
     * Revertir los cambios (rollback)
     */
    public function down()
    {
        try {
            // Eliminar clave foránea
            Schema::table('proyectos_subvencionados', function (Blueprint $table) {
                $table->dropForeign(['id_proyecto']);
            });
            
            // Revertir tipo de campo a VARCHAR
            Schema::table('proyectos_subvencionados', function (Blueprint $table) {
                $table->string('id_proyecto', 50)->nullable()->change();
            });
            
            echo "🔄 Cambios revertidos\n";
            
        } catch (\Exception $e) {
            echo "❌ Error al revertir: " . $e->getMessage() . "\n";
            throw $e;
        }
    }
};
