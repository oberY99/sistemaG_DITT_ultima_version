<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        // Verificar si la tabla administrativo existe
        if (!Schema::hasTable('administrativo')) {
            return;
        }

        // Verificar si la columna id_oficina existe
        if (!Schema::hasColumn('administrativo', 'id_oficina')) {
            return;
        }

        // Verificar si la tabla de destino existe
        if (!Schema::hasTable('oficina_dep')) {
            return;
        }

        // Intentar eliminar la FK si existe, pero no fallar si no existe
        try {
            Schema::table('administrativo', function (Blueprint $table) {
                $table->dropForeign(['id_oficina']);
            });
        } catch (\Exception $e) {
            // Ignorar el error si la FK no existe
            if (!str_contains($e->getMessage(), 'check that it exists')) {
                throw $e;
            }
        }

        // Crear la nueva FK hacia oficina_dep
        Schema::table('administrativo', function (Blueprint $table) {
            $table->foreign('id_oficina')
                  ->references('id_oficina')
                  ->on('oficina_dep')
                  ->onDelete('no action')
                  ->onUpdate('no action');
        });
    }
    public function down() {
        // Verificar si la tabla administrativo existe
        if (!Schema::hasTable('administrativo')) {
            return;
        }

        // Verificar si la columna id_oficina existe
        if (!Schema::hasColumn('administrativo', 'id_oficina')) {
            return;
        }

        // Verificar si la tabla de destino (oficina) existe
        if (!Schema::hasTable('oficina')) {
            return;
        }

        // Intentar eliminar la FK si existe, pero no fallar si no existe
        try {
            Schema::table('administrativo', function (Blueprint $table) {
                $table->dropForeign(['id_oficina']);
            });
        } catch (\Exception $e) {
            // Ignorar el error si la FK no existe
            if (!str_contains($e->getMessage(), 'check that it exists')) {
                throw $e;
            }
        }

        // Restaurar FK a oficina
        Schema::table('administrativo', function (Blueprint $table) {
            $table->foreign('id_oficina')
                  ->references('id_oficina')
                  ->on('oficina')
                  ->onDelete('no action')
                  ->onUpdate('no action');
        });
    }
};
