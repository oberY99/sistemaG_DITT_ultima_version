<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semillero_integrante', function (Blueprint $table) {
            $table->id('id_semillero_integrante');
            $table->unsignedBigInteger('id_semillero');
            $table->unsignedInteger('id_persona')->nullable();
            $table->string('dni', 12)->nullable();
            $table->string('nombre', 255)->nullable();
            $table->string('correo', 255)->nullable();
            $table->string('rol', 50)->default('Miembro');
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index(['id_semillero']);
            $table->index(['id_persona']);

            $table->foreign('id_semillero')->references('id_semillero')->on('semillero')->cascadeOnDelete();
            if (Schema::hasTable('persona')) {
                $table->foreign('id_persona')->references('id_persona')->on('persona');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semillero_integrante');
    }
};
