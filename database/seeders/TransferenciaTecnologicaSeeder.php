<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransferenciaTecnologicaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Verificar si ya existen datos
        if (DB::table('transferencias_tecnologicas')->count() > 0) {
            $this->command->info('Ya existen datos de transferencias tecnológicas.');
            return;
        }

        // Crear estados de transferencia si no existen
        $estadosTransferencia = [
            ['nombre' => 'Activa', 'descripcion' => 'Transferencia activa'],
            ['nombre' => 'Inactiva', 'descripcion' => 'Transferencia inactiva'],
            ['nombre' => 'En Proceso', 'descripcion' => 'Transferencia en proceso'],
            ['nombre' => 'Completada', 'descripcion' => 'Transferencia completada'],
        ];

        foreach ($estadosTransferencia as $estado) {
            DB::table('estado_transferencias')->insertOrIgnore($estado);
        }

        // Crear estados de spin-off si no existen
        $estadosSpinOff = [
            ['nombre' => 'Planificación', 'descripcion' => 'En etapa de planificación'],
            ['nombre' => 'Incubación', 'descripcion' => 'En proceso de incubación'],
            ['nombre' => 'Constituida', 'descripcion' => 'Empresa constituida legalmente'],
            ['nombre' => 'Operación', 'descripcion' => 'En operación comercial'],
            ['nombre' => 'Cerrada', 'descripcion' => 'Empresa cerrada'],
        ];

        foreach ($estadosSpinOff as $estado) {
            DB::table('estados_spin_off')->insertOrIgnore($estado);
        }

        // Crear niveles TRL si no existen
        $nivelesTRL = [
            ['nombre' => 'TRL 1', 'descripcion' => 'Principios básicos observados'],
            ['nombre' => 'TRL 2', 'descripcion' => 'Concepto tecnológico formulado'],
            ['nombre' => 'TRL 3', 'descripcion' => 'Prueba de concepto analítica y experimental'],
            ['nombre' => 'TRL 4', 'descripcion' => 'Validación tecnológica en laboratorio'],
            ['nombre' => 'TRL 5', 'descripcion' => 'Validación tecnológica en entorno relevante'],
            ['nombre' => 'TRL 6', 'descripcion' => 'Demostración tecnológica en entorno relevante'],
            ['nombre' => 'TRL 7', 'descripcion' => 'Demostración de prototipo en entorno operacional'],
            ['nombre' => 'TRL 8', 'descripcion' => 'Sistema completo y calificado'],
            ['nombre' => 'TRL 9', 'descripcion' => 'Sistema real probado en entorno operacional'],
        ];

        foreach ($nivelesTRL as $nivel) {
            DB::table('niveles_trl')->insertOrIgnore($nivel);
        }

        // Obtener IDs de estados
        $estadoActiva = DB::table('estado_transferencias')->where('nombre', 'Activa')->first();
        $estadoInactiva = DB::table('estado_transferencias')->where('nombre', 'Inactiva')->first();

        $estadoConstituida = DB::table('estados_spin_off')->where('nombre', 'Constituida')->first();
        $estadoOperacion = DB::table('estados_spin_off')->where('nombre', 'Operación')->first();

        // Crear transferencias de ejemplo
        $transferencias = [
            [
                'titulo' => 'Sistema de Monitoreo Ambiental IoT',
                'resumen' => 'Sistema inteligente para monitoreo de calidad del aire y agua',
                'descripcion_tecnologia' => 'Tecnología basada en sensores IoT para monitoreo ambiental',
                'nivel_trl' => 3,
                'estado_id' => $estadoActiva->id ?? 1,
                'fecha_solicitud' => Carbon::now()->subMonths(6),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'titulo' => 'Plataforma de Gestión Académica',
                'resumen' => 'Sistema web para gestión integral de procesos académicos',
                'descripcion_tecnologia' => 'Plataforma web desarrollada con tecnologías modernas',
                'nivel_trl' => 4,
                'estado_id' => $estadoActiva->id ?? 1,
                'fecha_solicitud' => Carbon::now()->subMonths(4),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'titulo' => 'App Móvil de Turismo Regional',
                'resumen' => 'Aplicación móvil para promoción del turismo local',
                'descripcion_tecnologia' => 'Aplicación móvil multiplataforma con geolocalización',
                'nivel_trl' => 9,
                'estado_id' => $estadoInactiva->id ?? 2,
                'fecha_solicitud' => Carbon::now()->subMonths(8),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'titulo' => 'Sistema de Análisis de Datos Agrícolas',
                'resumen' => 'Herramienta de análisis predictivo para agricultura',
                'descripcion_tecnologia' => 'Sistema de machine learning para análisis agrícola',
                'nivel_trl' => 6,
                'estado_id' => $estadoInactiva->id ?? 2,
                'fecha_solicitud' => Carbon::now()->subMonths(3),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        foreach ($transferencias as $transferencia) {
            DB::table('transferencias_tecnologicas')->insert($transferencia);
        }

        // Crear spin-offs de ejemplo
        $spinOffs = [
            [
                'nombre_empresa' => 'TechSolutions EIRL',
                'ruc' => '20123456789',
                'fecha_creacion' => Carbon::now()->subMonths(12),
                'tipo' => 'Spin-Off',
                'estado_spin_off_id' => $estadoConstituida->id ?? 1,
                'descripcion' => 'Empresa de desarrollo de soluciones tecnológicas',
                'sector_industrial' => 'Tecnología',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nombre_empresa' => 'EcoMonitor SAC',
                'ruc' => '20987654321',
                'fecha_creacion' => Carbon::now()->subMonths(8),
                'tipo' => 'Startup',
                'estado_spin_off_id' => $estadoOperacion->id ?? 2,
                'descripcion' => 'Startup especializada en monitoreo ambiental',
                'sector_industrial' => 'Medio Ambiente',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nombre_empresa' => 'AgriData Solutions',
                'ruc' => '20456789123',
                'fecha_creacion' => Carbon::now()->subMonths(6),
                'tipo' => 'Spin-Off',
                'estado_spin_off_id' => $estadoConstituida->id ?? 1,
                'descripcion' => 'Análisis de datos para el sector agrícola',
                'sector_industrial' => 'Agricultura',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nombre_empresa' => 'TurismoApp Peru',
                'ruc' => '20789123456',
                'fecha_creacion' => Carbon::now()->subMonths(4),
                'tipo' => 'Startup',
                'estado_spin_off_id' => $estadoConstituida->id ?? 1,
                'descripcion' => 'Aplicaciones móviles para turismo',
                'sector_industrial' => 'Turismo',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        foreach ($spinOffs as $spinOff) {
            DB::table('spin_offs')->insert($spinOff);
        }

        $this->command->info('Datos de ejemplo de transferencia tecnológica creados exitosamente.');
    }
}
