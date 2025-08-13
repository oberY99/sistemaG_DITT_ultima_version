<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('area_usuario')) {
            Schema::create('area_usuario', function (Blueprint $table) {
                $table->unsignedBigInteger('area_id');
                $table->unsignedBigInteger('usuario_id');
                $table->timestamps();
                $table->primary(['area_id','usuario_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('area_usuario');
    }
};


