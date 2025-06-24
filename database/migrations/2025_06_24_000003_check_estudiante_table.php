<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CheckEstudianteTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        if (Schema::hasTable('estudiante')) {
            $columns = Schema::getColumnListing('estudiante');
            \Log::info('Estructura de la tabla estudiante:', $columns);
            echo "Estructura de la tabla estudiante: " . implode(', ', $columns) . "\n";
            
            // Mostrar algunos datos de ejemplo
            $sample = DB::table('estudiante')->first();
            echo "\nDatos de ejemplo: " . json_encode($sample, JSON_PRETTY_PRINT) . "\n";
        } else {
            echo "La tabla estudiante no existe.\n";
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Esta migración no hace cambios en la base de datos
    }
}
