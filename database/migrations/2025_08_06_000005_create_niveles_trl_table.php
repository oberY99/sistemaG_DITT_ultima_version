<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('niveles_trl')) {
            Schema::create('niveles_trl', function (Blueprint $table) {
                $table->id('id_nivel_trl');
                $table->integer('nivel')->unique();
                $table->string('nombre');
                $table->text('descripcion');
                $table->text('criterios_evaluacion')->nullable();
                $table->json('indicadores_clave')->nullable();
                $table->text('ejemplos')->nullable();
                $table->text('requisitos_evidencia')->nullable();
                $table->boolean('activo')->default(true);
                $table->timestamps();
                $table->char('trial677', 1)->nullable()->comment('TRIAL');

                $table->index(['nivel', 'activo']);
            });

            // Insertar los 9 niveles TRL estándar
            DB::table('niveles_trl')->insert([
                ['nivel' => 1, 'nombre' => 'TRL 1: Principios básicos observados y reportados', 'descripcion' => 'Investigación básica. Los principios científicos básicos han sido observados y reportados.'],
                ['nivel' => 2, 'nombre' => 'TRL 2: Concepto y/o aplicación tecnológica formulada', 'descripcion' => 'Formulación del concepto de la tecnología y/o su aplicación.'],
                ['nivel' => 3, 'nombre' => 'TRL 3: Prueba de concepto analítica y experimental', 'descripcion' => 'Prueba de concepto. Se ha realizado una prueba de concepto analítica y experimental.'],
                ['nivel' => 4, 'nombre' => 'TRL 4: Validación de componente y/o prototipo en laboratorio', 'descripcion' => 'Validación en entorno de laboratorio. El prototipo ha sido validado en un entorno de laboratorio.'],
                ['nivel' => 5, 'nombre' => 'TRL 5: Validación de componente y/o prototipo en entorno relevante', 'descripcion' => 'Validación en un entorno relevante. El prototipo ha sido validado en un entorno que simula las condiciones reales.'],
                ['nivel' => 6, 'nombre' => 'TRL 6: Demostración de prototipo en un entorno relevante', 'descripcion' => 'Demostración en un entorno relevante. El prototipo ha sido demostrado en un entorno relevante.'],
                ['nivel' => 7, 'nombre' => 'TRL 7: Demostración de prototipo de sistema en un entorno operativo', 'descripcion' => 'Demostración en un entorno operativo. El prototipo ha sido demostrado en un entorno operativo real.'],
                ['nivel' => 8, 'nombre' => 'TRL 8: Sistema completo y calificado', 'descripcion' => 'Sistema completo y calificado a través de pruebas y demostraciones.'],
                ['nivel' => 9, 'nombre' => 'TRL 9: Sistema probado en entorno operativo', 'descripcion' => 'Sistema real probado con éxito en un entorno operativo.'],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('niveles_trl');
    }
};
