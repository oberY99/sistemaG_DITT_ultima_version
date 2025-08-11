<?php

namespace Database\Seeders;

use App\Models\Persona;
use App\Models\Semillero;
use App\Models\SemilleroIntegrante;
use Illuminate\Database\Seeder;

class SemillerosSeeder extends Seeder
{
    public function run(): void
    {
        // Buscar personas existentes para usar como líderes
        $personas = Persona::where('activo', true)->take(10)->get();
        
        // Si no hay personas, crear algunas básicas
        if ($personas->isEmpty()) {
            $personas = collect([
                Persona::create([
                    'nombres' => 'Dr. Carlos Rodriguez',
                    'id_tipo_doc_person' => 1,
                    'nro_doc' => '12345678',
                    'correo' => 'carlos.rodriguez@unheval.edu.pe',
                    'telefono' => '962123456',
                    'id_tipo_persona' => 2, // Docente
                    'id_genero' => 1,
                    'activo' => true
                ]),
                Persona::create([
                    'nombres' => 'Dra. Ana Martinez',
                    'id_tipo_doc_person' => 1,
                    'nro_doc' => '87654321',
                    'correo' => 'ana.martinez@unheval.edu.pe',
                    'telefono' => '962654321',
                    'id_tipo_persona' => 2, // Docente
                    'id_genero' => 2,
                    'activo' => true
                ]),
                Persona::create([
                    'nombres' => 'Mg. Luis Vargas',
                    'id_tipo_doc_person' => 1,
                    'nro_doc' => '11223344',
                    'correo' => 'luis.vargas@unheval.edu.pe',
                    'telefono' => '962112233',
                    'id_tipo_persona' => 2, // Docente
                    'id_genero' => 1,
                    'activo' => true
                ])
            ]);
        }

        $semillerosData = [
            [
                'nombre' => 'Inteligencia Artificial y Machine Learning',
                'descripcion' => 'Semillero enfocado en el desarrollo de soluciones de IA para problemas locales y regionales. Trabaja en proyectos de visión por computadora, procesamiento de lenguaje natural y sistemas expertos.',
                'estado' => 'Activo',
                'fecha_creacion' => now()->subMonths(6),
            ],
            [
                'nombre' => 'Biotecnología Aplicada',
                'descripcion' => 'Investigación en biotecnología para el desarrollo sostenible. Enfoque en biorremediación, biocombustibles y aplicaciones médicas de la biotecnología.',
                'estado' => 'Activo',
                'fecha_creacion' => now()->subMonths(8),
            ],
            [
                'nombre' => 'Tecnologías Verdes y Energías Renovables',
                'descripcion' => 'Desarrollo de tecnologías limpias y sistemas de energía renovable adaptados a la región Huánuco. Incluye proyectos de energía solar, eólica y biomasa.',
                'estado' => 'En formación',
                'fecha_creacion' => now()->subMonths(3),
            ],
            [
                'nombre' => 'Ingeniería de Software y Sistemas',
                'descripcion' => 'Desarrollo de aplicaciones web, móviles y sistemas de gestión. Enfoque en metodologías ágiles y tecnologías emergentes.',
                'estado' => 'Activo',
                'fecha_creacion' => now()->subYear(),
            ],
            [
                'nombre' => 'Agricultura de Precisión',
                'descripcion' => 'Aplicación de tecnología IoT y sensores para optimizar la producción agrícola. Desarrollo de sistemas de monitoreo y control automatizado.',
                'estado' => 'Activo',
                'fecha_creacion' => now()->subMonths(4),
            ]
        ];

        foreach ($semillerosData as $index => $data) {
            $lider = $personas->get($index % $personas->count());
            
            $semillero = Semillero::create([
                'codigo' => 'SEM-' . date('Y') . '-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'nombre' => $data['nombre'],
                'descripcion' => $data['descripcion'],
                'mision' => 'Desarrollar investigación e innovación en ' . $data['nombre'],
                'vision' => 'Ser referente en ' . $data['nombre'] . ' a nivel regional',
                'fecha_creacion' => $data['fecha_creacion'],
                'email_contacto' => $lider->correo,
                'id_coordinador' => $lider->id_persona,
                'id_documento_constitucion' => \DB::table('documento')->first()->id_documento ?? 1, // usar documento existente
                'activo' => $data['estado'] === 'Activo',
            ]);

            // Agregar integrantes al semillero
            $otrosIntegrantes = $personas->where('id_persona', '!=', $lider->id_persona)->take(3);
            foreach ($otrosIntegrantes as $integrante) {
                SemilleroIntegrante::create([
                    'id_semillero' => $semillero->id_semillero,
                    'id_persona' => $integrante->id_persona,
                    'dni' => $integrante->nro_doc,
                    'nombre' => $integrante->nombres,
                    'correo' => $integrante->correo,
                    'rol' => 'Miembro',
                    'fecha_inicio' => $data['fecha_creacion'],
                    'activo' => true,
                ]);
            }
        }
    }
}
