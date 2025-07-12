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
        // Migración neutralizada: la tabla ya fue creada por una migración anterior.
        // Esta migración se deja vacía para evitar conflictos.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No se debe eliminar la tabla aquí para evitar pérdida de datos.
        // La migración está neutralizada.
    }
};
