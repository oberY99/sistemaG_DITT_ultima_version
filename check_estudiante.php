<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

// Verificar si la tabla existe
if (Schema::hasTable('estudiante')) {
    echo "La tabla 'estudiante' existe.\n";
    
    // Obtener las columnas
    $columns = Schema::getColumnListing('estudiante');
    echo "\nColumnas en la tabla 'estudiante':\n";
    print_r($columns);
    
    // Mostrar algunos datos de ejemplo
    echo "\nDatos de ejemplo de la tabla 'estudiante':\n";
    $sample = DB::table('estudiante')->first();
    print_r($sample);
    
    // Mostrar la estructura de la tabla
    echo "\n\nEstructura SQL de la tabla 'estudiante':\n";
    $result = DB::select(DB::raw('SHOW CREATE TABLE estudiante'));
    echo $result[0]->{'Create Table'} . "\n";
} else {
    echo "La tabla 'estudiante' NO existe en la base de datos.\n";
}
