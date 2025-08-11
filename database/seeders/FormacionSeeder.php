<?php

namespace Database\Seeders;

use App\Models\Curso;
use App\Models\ActividadFormativa;
use Illuminate\Database\Seeder;

class FormacionSeeder extends Seeder
{
    public function run(): void
    {
        // CURSOS TRANSVERSALES POR SUB-ÁREA
        $cursos = [
            // INNOVACIÓN
            [
                'nombre' => 'Design Thinking para Innovación',
                'descripcion' => 'Metodología centrada en el usuario para el desarrollo de soluciones innovadoras. Incluye técnicas de empatía, definición, ideación, prototipado y testeo.',
                'modalidad' => 'Presencial',
                'duracion_horas' => 40,
                'cupos' => 25,
                'area_objetivo' => 'Innovación',
                'fecha_inicio' => now()->addWeeks(2),
                'fecha_fin' => now()->addWeeks(4),
            ],
            [
                'nombre' => 'Metodologías Ágiles para Proyectos de Innovación',
                'descripcion' => 'Scrum, Kanban y Lean Startup aplicados a proyectos de investigación e innovación tecnológica.',
                'modalidad' => 'Virtual',
                'duracion_horas' => 32,
                'cupos' => 30,
                'area_objetivo' => 'Innovación',
                'fecha_inicio' => now()->addWeeks(3),
                'fecha_fin' => now()->addWeeks(5),
            ],
            [
                'nombre' => 'Validación de Modelos de Negocio',
                'descripcion' => 'Canvas de modelo de negocio, validación de hipótesis y desarrollo de propuestas de valor sostenibles.',
                'modalidad' => 'Híbrido',
                'duracion_horas' => 24,
                'cupos' => 20,
                'area_objetivo' => 'Innovación',
                'fecha_inicio' => now()->addMonth(),
                'fecha_fin' => now()->addMonth()->addWeeks(2),
            ],

            // PROPIEDAD INTELECTUAL
            [
                'nombre' => 'Fundamentos de Propiedad Intelectual',
                'descripcion' => 'Introducción a patentes, marcas, derechos de autor y secretos comerciales. Marco legal nacional e internacional.',
                'modalidad' => 'Presencial',
                'duracion_horas' => 20,
                'cupos' => 40,
                'area_objetivo' => 'Propiedad Intelectual',
                'fecha_inicio' => now()->addWeeks(1),
                'fecha_fin' => now()->addWeeks(2),
            ],
            [
                'nombre' => 'Redacción de Divulgaciones de Invención (DOI)',
                'descripcion' => 'Taller práctico para redactar divulgaciones técnicas y evaluaciones de patentabilidad.',
                'modalidad' => 'Presencial',
                'duracion_horas' => 16,
                'cupos' => 15,
                'area_objetivo' => 'Propiedad Intelectual',
                'fecha_inicio' => now()->addWeeks(4),
                'fecha_fin' => now()->addWeeks(5),
            ],
            [
                'nombre' => 'Búsqueda y Análisis de Patentes',
                'descripcion' => 'Herramientas y técnicas para búsquedas de estado del arte, análisis de patentabilidad y vigilancia tecnológica.',
                'modalidad' => 'Virtual',
                'duracion_horas' => 12,
                'cupos' => 35,
                'area_objetivo' => 'Propiedad Intelectual',
                'fecha_inicio' => now()->addWeeks(6),
                'fecha_fin' => now()->addWeeks(7),
            ],

            // TRANSFERENCIA TECNOLÓGICA
            [
                'nombre' => 'Negociación de Licencias Tecnológicas',
                'descripcion' => 'Estrategias y técnicas para la negociación efectiva de contratos de licencia y transferencia de tecnología.',
                'modalidad' => 'Presencial',
                'duracion_horas' => 18,
                'cupos' => 20,
                'area_objetivo' => 'Transferencia Tecnológica',
                'fecha_inicio' => now()->addWeeks(5),
                'fecha_fin' => now()->addWeeks(6),
            ],
            [
                'nombre' => 'Creación y Gestión de Spin-Offs',
                'descripcion' => 'Desde la idea hasta la empresa: constitución legal, financiación, gestión y escalamiento de spin-offs universitarios.',
                'modalidad' => 'Híbrido',
                'duracion_horas' => 36,
                'cupos' => 15,
                'area_objetivo' => 'Transferencia Tecnológica',
                'fecha_inicio' => now()->addWeeks(8),
                'fecha_fin' => now()->addWeeks(11),
            ],
        ];

        foreach ($cursos as $cursoData) {
            Curso::create([
                'codigo' => 'CUR-' . date('Y') . '-' . str_pad(Curso::count() + 1, 3, '0', STR_PAD_LEFT),
                'nombre' => $cursoData['nombre'],
                'descripcion' => $cursoData['descripcion'],
                'modalidad' => $cursoData['modalidad'],
                'duracion_horas' => $cursoData['duracion_horas'],
                'cupos' => $cursoData['cupos'],
                'fecha_inicio' => $cursoData['fecha_inicio'],
                'fecha_fin' => $cursoData['fecha_fin'],
                'estado' => 'Programado',
                'activo' => true,
            ]);
        }

        // ACTIVIDADES FORMATIVAS (más cortas, específicas)
        $actividades = [
            [
                'nombre' => 'Webinar: Tendencias en IA 2025',
                'descripcion' => 'Conferencia sobre las últimas tendencias en inteligencia artificial y su aplicación en la investigación universitaria.',
                'tipo' => 'Webinar',
                'modalidad' => 'Virtual',
                'duracion_horas' => 2,
                'cupos' => 100,
                'area_objetivo' => 'Innovación',
                'fecha' => now()->addWeeks(1),
            ],
            [
                'nombre' => 'Taller: Prototipado Rápido con Arduino',
                'descripcion' => 'Sesión práctica de desarrollo de prototipos electrónicos usando Arduino y sensores.',
                'tipo' => 'Taller',
                'modalidad' => 'Presencial',
                'duracion_horas' => 4,
                'cupos' => 20,
                'area_objetivo' => 'Innovación',
                'fecha' => now()->addWeeks(2),
            ],
            [
                'nombre' => 'Seminario: Registro de Marcas en el Perú',
                'descripcion' => 'Procedimientos y requisitos para el registro de marcas ante INDECOPI.',
                'tipo' => 'Seminario',
                'modalidad' => 'Presencial',
                'duracion_horas' => 3,
                'cupos' => 50,
                'area_objetivo' => 'Propiedad Intelectual',
                'fecha' => now()->addWeeks(3),
            ],
            [
                'nombre' => 'Mesa Redonda: Casos Exitosos de Transferencia',
                'descripcion' => 'Experiencias de investigadores que han logrado transferir exitosamente sus tecnologías al mercado.',
                'tipo' => 'Mesa Redonda',
                'modalidad' => 'Híbrido',
                'duracion_horas' => 2.5,
                'cupos' => 60,
                'area_objetivo' => 'Transferencia Tecnológica',
                'fecha' => now()->addWeeks(4),
            ],
            [
                'nombre' => 'Workshop: Pitch para Inversionistas',
                'descripcion' => 'Técnicas para presentar proyectos tecnológicos ante potenciales inversionistas y socios estratégicos.',
                'tipo' => 'Workshop',
                'modalidad' => 'Presencial',
                'duracion_horas' => 6,
                'cupos' => 25,
                'area_objetivo' => 'Transferencia Tecnológica',
                'fecha' => now()->addWeeks(6),
            ],
        ];

        foreach ($actividades as $actData) {
            ActividadFormativa::create([
                'codigo' => 'ACT-' . date('Y') . '-' . str_pad(ActividadFormativa::count() + 1, 3, '0', STR_PAD_LEFT),
                'nombre' => $actData['nombre'],
                'descripcion' => $actData['descripcion'],
                'tipo' => $actData['tipo'],
                'modalidad' => $actData['modalidad'],
                'duracion_horas' => $actData['duracion_horas'],
                'cupos' => $actData['cupos'],
                'fecha' => $actData['fecha'],
                'estado' => 'Programado',
                'activo' => true,
            ]);
        }
    }
}
