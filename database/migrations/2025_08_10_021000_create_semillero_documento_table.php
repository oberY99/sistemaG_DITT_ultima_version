<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('semillero_documento')) {
            Schema::create('semillero_documento', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('id_semillero');
                $table->string('titulo', 150)->nullable();
                $table->string('tipo', 50)->nullable();
                $table->string('path', 255);
                $table->string('original_name', 255)->nullable();
                $table->string('mime', 100)->nullable();
                $table->unsignedBigInteger('size')->nullable();
                $table->timestamps();

                $table->index('id_semillero');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('semillero_documento');
    }
};


