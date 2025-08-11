<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('actividad_inscripcion')) {
            Schema::table('actividad_inscripcion', function (Blueprint $table) {
                $table->string('tipo_participante', 50)->nullable()->after('correo');
                $table->string('fuente', 50)->nullable()->after('tipo_participante');
                $table->date('fecha_inscripcion')->nullable()->after('fuente');
                $table->boolean('certificado_emitido')->default(false)->after('fecha_inscripcion');
                $table->text('observaciones')->nullable()->after('certificado_emitido');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('actividad_inscripcion')) {
            Schema::table('actividad_inscripcion', function (Blueprint $table) {
                $table->dropColumn([
                    'tipo_participante', 'fuente', 'fecha_inscripcion', 'certificado_emitido', 'observaciones'
                ]);
            });
        }
    }
};


