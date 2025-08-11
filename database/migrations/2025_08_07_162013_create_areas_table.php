<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('areas')) {
            Schema::create('areas', function (Blueprint $table) {
                $table->id();
                $table->string('nombre', 100);
                $table->string('codigo', 10)->unique();
                $table->text('descripcion')->nullable();
                $table->string('color_primario', 7)->default('#3498db');
                $table->string('color_secundario', 7)->default('#2980b9');
                $table->string('icono', 50)->default('fas fa-chart-line');
                $table->integer('orden')->default(1);
                $table->timestamps();
            });

            // Insertar las 3 áreas principales
            DB::table('areas')->insert([
                [
                    'nombre' => 'Innovación',
                    'codigo' => 'INNOV',
                    'descripcion' => 'Área de gestión de proyectos de innovación y desarrollo tecnológico',
                    'color_primario' => '#e74c3c',
                    'color_secundario' => '#c0392b',
                    'icono' => 'fas fa-lightbulb',
                    'orden' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'nombre' => 'Transferencia Tecnológica',
                    'codigo' => 'TRANSF',
                    'descripcion' => 'Área de transferencia de conocimiento y tecnología',
                    'color_primario' => '#f39c12',
                    'color_secundario' => '#e67e22',
                    'icono' => 'fas fa-exchange-alt',
                    'orden' => 2,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'nombre' => 'Propiedad Intelectual',
                    'codigo' => 'PROPINT',
                    'descripcion' => 'Área de gestión de propiedad intelectual y patentes',
                    'color_primario' => '#9b59b6',
                    'color_secundario' => '#8e44ad',
                    'icono' => 'fas fa-copyright',
                    'orden' => 3,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('areas');
    }
};
