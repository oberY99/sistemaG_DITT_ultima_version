<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('presupuesto', function (Blueprint $table) {
            $table->id('id_presupuesto');
            $table->unsignedBigInteger('proyecto_id');
            $table->string('descripcion')->nullable();
            $table->decimal('monto', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('proyecto_id')
                  ->references('id_proyecto')->on('proyecto')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('presupuesto');
    }
};
