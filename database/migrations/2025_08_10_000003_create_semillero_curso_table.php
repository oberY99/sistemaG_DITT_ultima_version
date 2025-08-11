<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semillero_curso', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_semillero');
            $table->unsignedInteger('id_curso');
            $table->date('fecha')->nullable();
            $table->timestamps();
            $table->unique(['id_semillero','id_curso'], 'uq_semillero_curso');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semillero_curso');
    }
};


