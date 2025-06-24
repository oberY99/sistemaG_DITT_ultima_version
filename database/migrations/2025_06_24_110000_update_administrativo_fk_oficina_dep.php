<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        // Primero, eliminar la FK antigua si existe
        Schema::table('administrativo', function (Blueprint $table) {
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $doctrineTable = $sm->listTableDetails('administrativo');
            if ($doctrineTable->hasForeignKey('administrativo_id_oficina_fkey')) {
                $table->dropForeign('administrativo_id_oficina_fkey');
            }
        });
        // Ahora crear la nueva FK hacia oficina_dep
        Schema::table('administrativo', function (Blueprint $table) {
            $table->foreign('id_oficina')
                  ->references('id_oficina')->on('oficina_dep')
                  ->onDelete('no action')->onUpdate('no action');
        });
    }
    public function down() {
        Schema::table('administrativo', function (Blueprint $table) {
            $table->dropForeign(['id_oficina']);
            // Restaurar FK a oficina si fuera necesario
            $table->foreign('id_oficina')
                  ->references('id_oficina')->on('oficina')
                  ->onDelete('no action')->onUpdate('no action');
        });
    }
};
