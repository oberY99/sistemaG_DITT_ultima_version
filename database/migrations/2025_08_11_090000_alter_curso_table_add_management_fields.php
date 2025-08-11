<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('curso', function (Blueprint $table) {
            $table->string('lugar', 255)->nullable()->after('estado');
            $table->string('enlace_virtual', 255)->nullable()->after('lugar');
            $table->unsignedInteger('responsable_persona_id')->nullable()->after('enlace_virtual');
            $table->string('organizador', 255)->nullable()->after('responsable_persona_id');
            $table->boolean('certificado')->default(false)->after('organizador');
            $table->text('requisitos')->nullable()->after('certificado');
            $table->text('objetivos')->nullable()->after('requisitos');
            $table->longText('temario')->nullable()->after('objetivos');
            $table->decimal('costo', 12, 2)->nullable()->after('temario');
        });
    }

    public function down(): void
    {
        Schema::table('curso', function (Blueprint $table) {
            $table->dropColumn([
                'lugar',
                'enlace_virtual',
                'responsable_persona_id',
                'organizador',
                'certificado',
                'requisitos',
                'objetivos',
                'temario',
                'costo',
            ]);
        });
    }
};


