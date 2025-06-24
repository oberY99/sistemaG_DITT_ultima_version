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
        Schema::create('docente_escuela', function (Blueprint $table) {
            $table->id('id_docente_escuela');
            $table->unsignedBigInteger('id_persona');
            $table->unsignedBigInteger('id_escuela');
            $table->string('cargo', 100)->nullable();
            $table->date('fecha_inicio');
            $table->boolean('activo')->default(true);
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('id_persona')->references('id_persona')->on('persona');
            $table->foreign('id_escuela')->references('id_escuela')->on('escuela');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('docente_escuela');
    }
};
