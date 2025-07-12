<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateAerOerTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Crear la tabla si no existe
        if (!Schema::hasTable('aer_oer')) {
            Schema::create('aer_oer', function (Blueprint $table) {
                // Usar integer para que coincida con las tablas existentes
                $table->integer('id_oer');
                $table->integer('id_aer');

                // Crear la clave primaria compuesta
                $table->primary(['id_oer', 'id_aer']);
                
                // Índices para mejorar el rendimiento
                $table->index('id_oer');
                $table->index('id_aer');
            });
            
            // Asegurarse de que las tablas referenciadas existen antes de crear las claves foráneas
            if (Schema::hasTable('oer') && Schema::hasColumn('oer', 'id_oer') &&
                Schema::hasTable('aer') && Schema::hasColumn('aer', 'id_aer')) {
                
                // Crear las claves foráneas en una transacción para asegurar la integridad
                DB::transaction(function () {
                    // Clave foránea para oer
                    if (!Schema::hasColumn('aer_oer', 'id_oer')) {
                        Schema::table('aer_oer', function (Blueprint $table) {
                            $table->integer('id_oer')->after('id');
                        });
                    }
                    
                    // Clave foránea para aer
                    if (!Schema::hasColumn('aer_oer', 'id_aer')) {
                        Schema::table('aer_oer', function (Blueprint $table) {
                            $table->integer('id_aer')->after('id_oer');
                        });
                    }
                    
                    // Asegurarse de que los índices existan
                    Schema::table('aer_oer', function (Blueprint $table) {
                        $sm = Schema::getConnection()->getDoctrineSchemaManager();
                        $indexes = $sm->listTableIndexes('aer_oer');
                        
                        // Crear índice para id_oer si no existe
                        if (!isset($indexes['aer_oer_id_oer_index'])) {
                            $table->index('id_oer');
                        }
                        
                        // Crear índice para id_aer si no existe
                        if (!isset($indexes['aer_oer_id_aer_index'])) {
                            $table->index('id_aer');
                        }
                    });
                    
                    // Crear claves foráneas sin verificar restricciones temporalmente
                    DB::statement('SET FOREIGN_KEY_CHECKS=0');
                    
                    // Crear clave foránea para oer
                    if (!Schema::hasColumn('aer_oer', 'id_oer')) {
                        Schema::table('aer_oer', function (Blueprint $table) {
                            $table->foreign('id_oer')
                                  ->references('id_oer')
                                  ->on('oer')
                                  ->onDelete('cascade');
                        });
                    }
                    
                    // Crear clave foránea para aer
                    if (!Schema::hasColumn('aer_oer', 'id_aer')) {
                        Schema::table('aer_oer', function (Blueprint $table) {
                            $table->foreign('id_aer')
                                  ->references('id_aer')
                                  ->on('aer')
                                  ->onDelete('cascade');
                        });
                    }
                    
                    // Reactivar verificación de claves foráneas
                    DB::statement('SET FOREIGN_KEY_CHECKS=1');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Eliminar claves foráneas primero
        if (Schema::hasTable('aer_oer')) {
            Schema::table('aer_oer', function (Blueprint $table) {
                // Eliminar claves foráneas si existen
                $sm = Schema::getConnection()->getDoctrineSchemaManager();
                $indexes = $sm->listTableForeignKeys('aer_oer');
                
                if (isset($indexes['aer_oer_id_oer_foreign'])) {
                    $table->dropForeign('aer_oer_id_oer_foreign');
                }
                
                if (isset($indexes['aer_oer_id_aer_foreign'])) {
                    $table->dropForeign('aer_oer_id_aer_foreign');
                }
            });
            
            // Eliminar la tabla
            Schema::dropIfExists('aer_oer');
        }
    }
}
