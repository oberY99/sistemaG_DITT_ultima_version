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
        if (!Schema::hasTable('institucion_colaboradora')) {
            Schema::create('institucion_colaboradora', function (Blueprint $table) {
                $table->bigIncrements('id_institucion_colaboradora');
                $table->unsignedBigInteger('id_vinculacion');
                $table->enum('tipo', ['privada', 'publica', 'sin_fines_lucro']);
                $table->string('nombre_institucion');
                $table->unsignedBigInteger('id_representante')->nullable(); // FK opcional a persona
                $table->string('nombre_representante')->nullable();
                $table->string('dni_representante', 15)->nullable();
                $table->timestamps();
                $table->foreign('id_vinculacion')->references('id_vinculacion')->on('vinculacion')->onDelete('cascade');
                $table->foreign('id_representante')->references('id_persona')->on('persona')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institucion_colaboradora');
    }
};
