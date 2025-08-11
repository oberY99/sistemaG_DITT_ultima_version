<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('curso_inscripcion', function (Blueprint $table) {
            $table->string('tipo_participante', 50)->nullable()->after('correo');
            $table->string('fuente', 50)->nullable()->after('tipo_participante');
            $table->date('fecha_inscripcion')->nullable()->after('fuente');
            $table->string('pago_estado', 50)->nullable()->after('fecha_inscripcion');
            $table->boolean('certificado_emitido')->default(false)->after('pago_estado');
            $table->text('observaciones')->nullable()->after('certificado_emitido');
        });
    }

    public function down(): void
    {
        Schema::table('curso_inscripcion', function (Blueprint $table) {
            $table->dropColumn([
                'tipo_participante', 'fuente', 'fecha_inscripcion', 'pago_estado', 'certificado_emitido', 'observaciones'
            ]);
        });
    }
};


