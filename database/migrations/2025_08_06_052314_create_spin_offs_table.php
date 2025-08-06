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
        if (!Schema::hasTable('spin_offs')) {
            Schema::create('spin_offs', function (Blueprint $table) {
                $table->id('id_spin_off');
                $table->string('nombre_empresa');
                $table->string('ruc', 11)->unique();
                $table->date('fecha_creacion');
                $table->string('tipo'); // Spin-Off, Startup
                $table->string('estado'); // Activa, Inactiva, En liquidación

                $table->foreignId('id_emprendedor_lider')->constrained('personas', 'id_persona');
                $table->foreignId('id_transferencia')->nullable()->constrained('transferencias_tecnologicas', 'id_transferencia');

                $table->text('descripcion_actividades');
                $table->string('sector_industrial');
                
                $table->decimal('participacion_unheval', 5, 2)->nullable(); // Porcentaje
                $table->decimal('valorizacion_empresa', 15, 2)->nullable();
                $table->decimal('inversion_total', 15, 2)->nullable();

                $table->string('pagina_web')->nullable();
                $table->string('email_contacto')->nullable();
                $table->string('telefono_contacto')->nullable();
                $table->text('direccion_fiscal')->nullable();

                $table->text('hitos_relevantes')->nullable();
                $table->json('documentos_adjuntos')->nullable();

                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spin_offs');
    }
};
