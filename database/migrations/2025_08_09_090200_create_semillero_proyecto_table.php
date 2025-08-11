<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semillero_proyecto', function (Blueprint $table) {
            $table->id('id_semillero_proyecto');
            $table->unsignedBigInteger('id_semillero');
            $table->unsignedBigInteger('id_proyecto');
            $table->string('rol', 50)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(['id_semillero', 'id_proyecto']);
            $table->foreign('id_semillero')->references('id_semillero')->on('semillero')->cascadeOnDelete();
            $table->foreign('id_proyecto')->references('id_proyecto')->on('proyecto')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semillero_proyecto');
    }
};
