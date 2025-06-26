<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAerOerTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('aer_oer', function (Blueprint $table) {
            $table->unsignedBigInteger('id_oer');
            $table->unsignedBigInteger('id_aer');

            $table->foreign('id_oer')->references('id_oer')->on('oer')->onDelete('cascade');
            $table->foreign('id_aer')->references('id_aer')->on('aer')->onDelete('cascade');

            $table->primary(['id_oer', 'id_aer']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('aer_oer');
    }
}
