<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        if (!Schema::hasTable('cargo_administrativo')) {
            Schema::create('cargo_administrativo', function (Blueprint $table) {
                $table->increments('id_cargo');
                $table->string('nombre', 100)->unique();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('cargo_administrativo');
    }
};
