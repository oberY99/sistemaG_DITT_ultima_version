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
        if (!Schema::hasTable('contratos_transferencia')) {
            Schema::create('contratos_transferencia', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_transferencia')->constrained('transferencias_tecnologicas', 'id_transferencia');
                $table->unsignedBigInteger('id_tipo_contrato')->nullable();
                $table->string('numero_contrato', 50)->nullable();
                $table->text('objeto_contrato')->nullable();
                $table->date('fecha_firma')->nullable();
                $table->date('fecha_inicio')->nullable();
                $table->date('fecha_fin')->nullable();
                $table->decimal('valor_economico', 12, 2)->default(0.00);
                $table->text('condiciones_pago')->nullable();
                $table->text('confidencialidad')->nullable();
                $table->unsignedBigInteger('id_documento_adjunto')->nullable();
                $table->enum('estado', ['Borrador', 'Firmado', 'Vigente', 'Finalizado', 'Cancelado'])->default('Borrador');
                $table->unsignedBigInteger('creado_por')->nullable();
                $table->boolean('activo')->default(true);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contratos_transferencia');
    }
};
