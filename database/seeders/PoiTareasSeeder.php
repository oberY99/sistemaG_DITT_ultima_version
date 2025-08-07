<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Area;
use App\Models\Usuario;
use App\Models\PoiTarea;

class PoiTareasSeeder extends Seeder
{
    public function run(): void
    {
        $areas = Area::all();
        $usuarios = Usuario::take(5)->get();

        if ($areas->count() > 0 && $usuarios->count() > 0) {
            $tareas = [
                [
                    'tarea' => 'Implementar programa de capacitación en innovación tecnológica',
                    'descripcion' => 'Desarrollar y ejecutar un programa integral de capacitación para estudiantes y docentes en temas de innovación tecnológica y emprendimiento.',
                    'unidad_medida' => 'Participantes',
                    'meta_anual' => 150,
                    'resultado_actual' => 75,
                    'fecha_inicio' => now()->subDays(60),
                    'fecha_limite' => now()->addDays(120),
                    'estado' => 'en_progreso',
                    'prioridad' => 'alta'
                ],
                [
                    'tarea' => 'Establecer alianzas estratégicas con el sector empresarial',
                    'descripcion' => 'Crear convenios y alianzas con empresas del sector privado para facilitar la transferencia de tecnología y conocimiento.',
                    'unidad_medida' => 'Convenios',
                    'meta_anual' => 8,
                    'resultado_actual' => 3,
                    'fecha_inicio' => now()->subDays(30),
                    'fecha_limite' => now()->addDays(180),
                    'estado' => 'en_progreso',
                    'prioridad' => 'alta'
                ],
                [
                    'tarea' => 'Desarrollar plataforma digital de gestión de proyectos',
                    'descripcion' => 'Crear una plataforma web para la gestión integral de proyectos de innovación, transferencia tecnológica y propiedad intelectual.',
                    'unidad_medida' => 'Módulos',
                    'meta_anual' => 5,
                    'resultado_actual' => 2,
                    'fecha_inicio' => now()->subDays(45),
                    'fecha_limite' => now()->addDays(90),
                    'estado' => 'en_progreso',
                    'prioridad' => 'critica'
                ],
                [
                    'tarea' => 'Registrar solicitudes de patentes institucionales',
                    'descripcion' => 'Gestionar el registro de patentes para las innovaciones desarrolladas por la comunidad universitaria.',
                    'unidad_medida' => 'Solicitudes',
                    'meta_anual' => 12,
                    'resultado_actual' => 8,
                    'fecha_inicio' => now()->subDays(90),
                    'fecha_limite' => now()->addDays(60),
                    'estado' => 'en_progreso',
                    'prioridad' => 'media'
                ],
                [
                    'tarea' => 'Organizar eventos de transferencia tecnológica',
                    'descripcion' => 'Planificar y ejecutar eventos para promover la transferencia de tecnología entre la universidad y el sector productivo.',
                    'unidad_medida' => 'Eventos',
                    'meta_anual' => 6,
                    'resultado_actual' => 6,
                    'fecha_inicio' => now()->subDays(120),
                    'fecha_limite' => now()->addDays(30),
                    'estado' => 'completado',
                    'prioridad' => 'media'
                ],
                [
                    'tarea' => 'Crear spin-offs universitarios',
                    'descripcion' => 'Facilitar la creación de empresas spin-off basadas en tecnologías desarrolladas en la universidad.',
                    'unidad_medida' => 'Spin-offs',
                    'meta_anual' => 3,
                    'resultado_actual' => 1,
                    'fecha_inicio' => now()->subDays(15),
                    'fecha_limite' => now()->addDays(150),
                    'estado' => 'pendiente',
                    'prioridad' => 'alta'
                ],
                [
                    'tarea' => 'Capacitar en redacción de propuestas de innovación',
                    'descripcion' => 'Desarrollar talleres para mejorar las habilidades de redacción de propuestas de proyectos de innovación.',
                    'unidad_medida' => 'Talleres',
                    'meta_anual' => 4,
                    'resultado_actual' => 1,
                    'fecha_inicio' => now()->addDays(15),
                    'fecha_limite' => now()->addDays(200),
                    'estado' => 'pendiente',
                    'prioridad' => 'baja'
                ],
                [
                    'tarea' => 'Implementar sistema de vigilancia tecnológica',
                    'descripcion' => 'Establecer un sistema para monitorear tendencias tecnológicas y oportunidades de mercado.',
                    'unidad_medida' => 'Reportes',
                    'meta_anual' => 12,
                    'resultado_actual' => 0,
                    'fecha_inicio' => now()->subDays(5),
                    'fecha_limite' => now()->addDays(10),
                    'estado' => 'retrasado',
                    'prioridad' => 'critica'
                ]
            ];

            foreach ($areas as $area) {
                // Distribuir tareas entre áreas
                $tareasDelArea = array_slice($tareas, 0, 3); // Primeras 3 tareas para cada área

                foreach ($tareasDelArea as $index => $tareaData) {
                    $usuario = $usuarios->random();

                    $tarea = PoiTarea::create([
                        'area_id' => $area->id,
                        'usuario_id' => $usuario->id_usuario,
                        'tarea_operativa_poi_2025' => $tareaData['tarea'],
                        'descripcion' => $tareaData['descripcion'],
                        'unidad_medida' => $tareaData['unidad_medida'],
                        'meta_anual' => $tareaData['meta_anual'],
                        'resultado_actual' => $tareaData['resultado_actual'],
                        'fecha_inicio' => $tareaData['fecha_inicio'],
                        'fecha_limite' => $tareaData['fecha_limite'],
                        'estado' => $tareaData['estado'],
                        'prioridad' => $tareaData['prioridad'],
                        'propuesta_mejora_ajustes' => 'Se requiere acelerar el ritmo de ejecución para cumplir con los objetivos planteados en el POI 2025.',
                        'observaciones' => 'Tarea creada para el seguimiento del POI 2025.',
                        'ultima_actualizacion' => now(),
                        'responsable_seguimiento_id' => $usuarios->random()->id_usuario
                    ]);

                    // Actualizar porcentaje de cumplimiento
                    $tarea->calcularPorcentajeCumplimiento();
                    $tarea->save();
                }

                // Rotar el array de tareas para la siguiente área
                $tareas = array_merge(array_slice($tareas, 3), array_slice($tareas, 0, 3));
            }

            $this->command->info('✅ Datos de prueba para POI Tareas creados exitosamente');
            $this->command->info('📊 Total de tareas creadas: ' . PoiTarea::count());
        } else {
            $this->command->error('❌ No hay áreas o usuarios disponibles para crear tareas POI');
        }
    }
}
