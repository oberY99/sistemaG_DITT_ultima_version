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
        if (!Schema::hasTable('sectores_aplicacion')) {
            Schema::create('sectores_aplicacion', function (Blueprint $table) {
                $table->id('id_sector');
                $table->string('nombre');
                $table->text('descripcion')->nullable();
                $table->string('codigo', 20);
                $table->json('areas_aplicacion')->nullable();
                $table->boolean('activo')->default(true);
                $table->timestamps();
                $table->char('trial677', 1)->nullable()->comment('TRIAL');

                $table->unique('codigo');
                $table->index(['activo']);
            });

            // Insertar sectores básicos
            DB::table('sectores_aplicacion')->insert([
                [
                    'nombre' => 'Salud y Medicina',
                    'descripcion' => 'Aplicaciones en el sector salud, medicina, biotecnología médica',
                    'codigo' => 'SALUD',
                    'areas_aplicacion' => json_encode(['Medicina', 'Biotecnología', 'Farmacología', 'Dispositivos Médicos']),
                    'activo' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'nombre' => 'Agricultura y Alimentación',
                    'descripcion' => 'Tecnologías para agricultura, ganadería, procesamiento de alimentos',
                    'codigo' => 'AGRO',
                    'areas_aplicacion' => json_encode(['Agricultura', 'Ganadería', 'Procesamiento', 'Biotecnología Agrícola']),
                    'activo' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'nombre' => 'Tecnologías de Información',
                    'descripcion' => 'Software, sistemas, aplicaciones digitales',
                    'codigo' => 'TIC',
                    'areas_aplicacion' => json_encode(['Software', 'Sistemas', 'Aplicaciones Móviles', 'Inteligencia Artificial']),
                    'activo' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'nombre' => 'Energía y Ambiente',
                    'descripcion' => 'Tecnologías ambientales, energías renovables, sostenibilidad',
                    'codigo' => 'ENERGIA',
                    'areas_aplicacion' => json_encode(['Energías Renovables', 'Tratamiento de Aguas', 'Gestión Ambiental', 'Eficiencia Energética']),
                    'activo' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'nombre' => 'Educación y Capacitación',
                    'descripcion' => 'Metodologías educativas, herramientas pedagógicas',
                    'codigo' => 'EDUC',
                    'areas_aplicacion' => json_encode(['Metodologías', 'Herramientas Digitales', 'Capacitación', 'E-learning']),
                    'activo' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'nombre' => 'Industria y Manufactura',
                    'descripcion' => 'Procesos industriales, manufactura, automatización',
                    'codigo' => 'INDUST',
                    'areas_aplicacion' => json_encode(['Automatización', 'Procesos', 'Control de Calidad', 'Optimización']),
                    'activo' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'nombre' => 'Servicios Sociales',
                    'descripcion' => 'Aplicaciones para desarrollo social, comunitario',
                    'codigo' => 'SOCIAL',
                    'areas_aplicacion' => json_encode(['Desarrollo Comunitario', 'Servicios Públicos', 'Inclusión Social', 'Bienestar']),
                    'activo' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sectores_aplicacion');
    }
};
