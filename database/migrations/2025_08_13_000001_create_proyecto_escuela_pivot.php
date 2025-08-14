<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('proyecto_escuela')) {
            Schema::create('proyecto_escuela', function (Blueprint $table) {
                $table->unsignedBigInteger('id_proyecto');
                $table->unsignedBigInteger('id_escuela');
                $table->timestamps();
                $table->primary(['id_proyecto','id_escuela']);
                $table->foreign('id_proyecto')->references('id_proyecto')->on('proyecto')->onDelete('cascade');
                $table->foreign('id_escuela')->references('id_escuela')->on('escuela')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('proyecto_escuela');
    }
};


