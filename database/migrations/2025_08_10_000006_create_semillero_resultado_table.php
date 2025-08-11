<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semillero_resultado', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_semillero');
            $table->string('titulo', 150);
            $table->enum('tipo', ['Publicación','Prototipo','Divulgación','Otro'])->default('Otro');
            $table->text('descripcion')->nullable();
            $table->date('fecha')->nullable();
            $table->string('evidencia_url', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semillero_resultado');
    }
};


