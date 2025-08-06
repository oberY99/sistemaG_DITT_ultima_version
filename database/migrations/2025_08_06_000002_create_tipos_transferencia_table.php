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
        if (!Schema::hasTable('tipos_transferencia')) {
            Schema::create('tipos_transferencia', function (Blueprint $table) {
                $table->id('id_tipo_transferencia');
                $table->string('nombre');
                $table->text('descripcion')->nullable();
                $table->enum('categoria', ['Comercial', 'No Comercial', 'Empresa'])->default('No Comercial');
                $table->json('caracteristicas')->nullable();
                $table->boolean('requiere_contrato')->default(false);
                $table->boolean('genera_ingresos')->default(false);
                $table->boolean('activo')->default(true);
                $table->timestamps();
                $table->char('trial677', 1)->nullable()->comment('TRIAL');

                $table->index(['categoria', 'activo']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipos_transferencia');
    }
};
