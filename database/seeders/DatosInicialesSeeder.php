<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatosInicialesSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        // Insertar Estados de Proyecto
        $estadosProyecto = [
            ['nombre' => 'En Planificación', 'descripcion' => 'Proyecto en etapa de planificación inicial', 'color' => '#ffc107', 'activo' => true, 'orden' => 1],
            ['nombre' => 'En Desarrollo', 'descripcion' => 'Proyecto en fase de desarrollo', 'color' => '#007bff', 'activo' => true, 'orden' => 2],
            ['nombre' => 'En Pruebas', 'descripcion' => 'Proyecto en fase de pruebas y validación', 'color' => '#fd7e14', 'activo' => true, 'orden' => 3],
            ['nombre' => 'Finalizado', 'descripcion' => 'Proyecto completado exitosamente', 'color' => '#28a745', 'activo' => true, 'orden' => 4],
            ['nombre' => 'Suspendido', 'descripcion' => 'Proyecto temporalmente suspendido', 'color' => '#6c757d', 'activo' => true, 'orden' => 5],
            ['nombre' => 'Cancelado', 'descripcion' => 'Proyecto cancelado', 'color' => '#dc3545', 'activo' => true, 'orden' => 6],
        ];

        foreach ($estadosProyecto as $estado) {
            DB::table('estado_proyecto')->updateOrInsert(
                ['nombre' => $estado['nombre']],
                array_merge($estado, [
                    'created_at' => $now,
                    'updated_at' => $now
                ])
            );
        }

        // Insertar Tipos de Proyecto
        $tiposProyecto = [
            ['nombre' => 'Investigación Aplicada', 'descripcion' => 'Proyectos de investigación con aplicación práctica'],
            ['nombre' => 'Desarrollo Tecnológico', 'descripcion' => 'Desarrollo de nuevas tecnologías o mejora de existentes'],
            ['nombre' => 'Innovación Social', 'descripcion' => 'Proyectos enfocados en resolver problemas sociales'],
            ['nombre' => 'Emprendimiento', 'descripcion' => 'Proyectos con potencial comercial o de negocio'],
            ['nombre' => 'Tesis', 'descripcion' => 'Proyectos de tesis de pregrado o posgrado'],
            ['nombre' => 'Extensión Universitaria', 'descripcion' => 'Proyectos de vinculación con la comunidad'],
        ];

        foreach ($tiposProyecto as $tipo) {
            DB::table('tipo_proyecto')->updateOrInsert(
                ['nombre' => $tipo['nombre']],
                array_merge($tipo, [
                    'activo' => true,
                    'created_at' => $now,
                    'updated_at' => $now
                ])
            );
        }

        // Insertar Escuelas con campos exactos de tu BD
        $escuelas = [
            [
                'codigo' => 'EIS',
                'nombre' => 'Escuela de Ingeniería de Sistemas e Informática',
                'abreviatura' => 'EIS',
                'descripcion' => 'Escuela Profesional de Ingeniería de Sistemas e Informática'
            ],
            [
                'codigo' => 'EII',
                'nombre' => 'Escuela de Ingeniería Industrial',
                'abreviatura' => 'EII',
                'descripcion' => 'Escuela Profesional de Ingeniería Industrial'
            ],
            [
                'codigo' => 'EIC',
                'nombre' => 'Escuela de Ingeniería Civil',
                'abreviatura' => 'EIC',
                'descripcion' => 'Escuela Profesional de Ingeniería Civil'
            ],
            [
                'codigo' => 'EIE',
                'nombre' => 'Escuela de Ingeniería Electrónica',
                'abreviatura' => 'EIE',
                'descripcion' => 'Escuela Profesional de Ingeniería Electrónica'
            ],
            [
                'codigo' => 'EAR',
                'nombre' => 'Escuela de Arquitectura',
                'abreviatura' => 'EAR',
                'descripcion' => 'Escuela Profesional de Arquitectura'
            ],
            [
                'codigo' => 'EAD',
                'nombre' => 'Escuela de Administración',
                'abreviatura' => 'EAD',
                'descripcion' => 'Escuela Profesional de Administración'
            ],
            [
                'codigo' => 'ECO',
                'nombre' => 'Escuela de Contabilidad',
                'abreviatura' => 'ECO',
                'descripcion' => 'Escuela Profesional de Contabilidad'
            ],
            [
                'codigo' => 'EEC',
                'nombre' => 'Escuela de Economía',
                'abreviatura' => 'EEC',
                'descripcion' => 'Escuela Profesional de Economía'
            ],
            [
                'codigo' => 'EDE',
                'nombre' => 'Escuela de Derecho',
                'abreviatura' => 'EDE',
                'descripcion' => 'Escuela Profesional de Derecho'
            ],
            [
                'codigo' => 'EPS',
                'nombre' => 'Escuela de Psicología',
                'abreviatura' => 'EPS',
                'descripcion' => 'Escuela Profesional de Psicología'
            ],
            [
                'codigo' => 'EED',
                'nombre' => 'Escuela de Educación',
                'abreviatura' => 'EED',
                'descripcion' => 'Escuela Profesional de Educación'
            ],
            [
                'codigo' => 'EEN',
                'nombre' => 'Escuela de Enfermería',
                'abreviatura' => 'EEN',
                'descripcion' => 'Escuela Profesional de Enfermería'
            ],
            [
                'codigo' => 'EME',
                'nombre' => 'Escuela de Medicina',
                'abreviatura' => 'EME',
                'descripcion' => 'Escuela Profesional de Medicina'
            ],
            [
                'codigo' => 'EOD',
                'nombre' => 'Escuela de Odontología',
                'abreviatura' => 'EOD',
                'descripcion' => 'Escuela Profesional de Odontología'
            ],
            [
                'codigo' => 'EAG',
                'nombre' => 'Escuela de Agronomía',
                'abreviatura' => 'EAG',
                'descripcion' => 'Escuela Profesional de Agronomía'
            ]
        ];

        foreach ($escuelas as $escuela) {
            DB::table('escuela')->updateOrInsert(
                ['codigo' => $escuela['codigo']],
                array_merge($escuela, [
                    'id_director' => null,
                    'id_facultad' => 1, // Ajusta según tu tabla facultad
                    'activo' => true,
                    'created_at' => $now,
                    'updated_at' => $now
                ])
            );
        }

        // Insertar Áreas internas
        $areasInternas = [
            [
                'nombre' => 'Innovación',
                'descripcion' => 'Área de Innovación',
                'activo' => true,
                'orden' => 1
            ],
            [
                'nombre' => 'Transferencia Tecnológica',
                'descripcion' => 'Área de Transferencia Tecnológica',
                'activo' => true,
                'orden' => 2
            ],
            [
                'nombre' => 'Propiedad Intelectual',
                'descripcion' => 'Área de Propiedad Intelectual',
                'activo' => true,
                'orden' => 3
            ],
        ];
        foreach ($areasInternas as $area) {
            DB::table('areas')->updateOrInsert(
                ['nombre' => $area['nombre']],
                array_merge($area, [
                    'created_at' => $now,
                    'updated_at' => $now
                ])
            );
        }

        echo "✅ Datos iniciales insertados correctamente:\n";
        echo "- " . count($estadosProyecto) . " Estados de Proyecto\n";
        echo "- " . count($tiposProyecto) . " Tipos de Proyecto\n";
        echo "- " . count($escuelas) . " Escuelas Profesionales\n";
    }
}
