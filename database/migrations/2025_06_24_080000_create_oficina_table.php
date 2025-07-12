<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        if (!Schema::hasTable('oficina')) {
            Schema::create('oficina', function (Blueprint $table) {
                $table->increments('id_oficina');
                $table->string('nombre', 100)->unique();
                $table->timestamps();
            });
        }
    }
    public function down() {
        Schema::dropIfExists('oficina');
    }
};
