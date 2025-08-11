<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semillero_area', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_semillero');
            $table->unsignedInteger('id_area');
            $table->timestamps();
            $table->unique(['id_semillero','id_area'], 'uq_semillero_area');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semillero_area');
    }
};


