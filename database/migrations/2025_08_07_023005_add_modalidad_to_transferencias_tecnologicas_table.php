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
        Schema::table('transferencias_tecnologicas', function (Blueprint $table) {
            $table->string('modalidad')->nullable()->after('id_tipo_transferencia');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transferencias_tecnologicas', function (Blueprint $table) {
            $table->dropColumn('modalidad');
        });
    }
};
