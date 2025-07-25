<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReporteAnalyticsService
{
    private const CACHE_TTL = 300; // 5 minutos

    /**
     * Registra métricas de rendimiento de consulta
     */
    public static function registrarMetricasConsulta(array $metricas): void
    {
        try {
            DB::table('reporte_metricas')->insert([
                'usuario_id' => Auth::id(),
                'modelo' => $metricas['modelo'],
                'tiempo_ejecucion' => $metricas['tiempo_ejecucion'],
                'memoria_utilizada' => $metricas['memoria_utilizada'],
                'registros_procesados' => $metricas['registros_procesados'],
                'consultas_ejecutadas' => $metricas['consultas_ejecutadas'],
                'cache_hit' => $metricas['cache_hit'] ?? false,
                'filtros_aplicados' => json_encode($metricas['filtros'] ?? []),
                'columnas_seleccionadas' => json_encode($metricas['columnas'] ?? []),
                'created_at' => now()
            ]);
        } catch (\Exception $e) {
            Log::error("Error registrando métricas: " . $e->getMessage());
        }
    }

    /**
     * Obtiene estadísticas de rendimiento optimizadas
     */
    public static function obtenerEstadisticasRendimiento(): array
    {
        return Cache::remember('analytics:rendimiento', self::CACHE_TTL, function() {
            $stats = DB::table('reporte_metricas')
                ->where('created_at', '>=', now()->subDays(7))
                ->selectRaw('
                    COUNT(*) as total_consultas,
                    AVG(tiempo_ejecucion) as tiempo_promedio,
                    MAX(tiempo_ejecucion) as tiempo_maximo,
                    MIN(tiempo_ejecucion) as tiempo_minimo,
                    AVG(memoria_utilizada) as memoria_promedio,
                    SUM(registros_procesados) as total_registros,
                    SUM(CASE WHEN cache_hit = 1 THEN 1 ELSE 0 END) as cache_hits,
                    COUNT(DISTINCT usuario_id) as usuarios_activos
                ')
                ->first();

            $hitRate = $stats->total_consultas > 0 
                ? round(($stats->cache_hits / $stats->total_consultas) * 100, 2) 
                : 0;

            return [
                'total_consultas' => $stats->total_consultas ?? 0,
                'tiempo_promedio' => round($stats->tiempo_promedio ?? 0, 2),
                'tiempo_maximo' => round($stats->tiempo_maximo ?? 0, 2),
                'tiempo_minimo' => round($stats->tiempo_minimo ?? 0, 2),
                'memoria_promedio' => self::formatearBytes($stats->memoria_promedio ?? 0),
                'total_registros' => $stats->total_registros ?? 0,
                'tasa_cache_hit' => $hitRate,
                'usuarios_activos' => $stats->usuarios_activos ?? 0,
                'consultas_por_hora' => self::calcularConsultasPorHora(),
                'modelos_mas_usados' => self::obtenerModelosMasUsados()
            ];
        });
    }

    /**
     * Obtiene métricas de concurrencia
     */
    public static function obtenerMetricasConcurrencia(): array
    {
        return Cache::remember('analytics:concurrencia', self::CACHE_TTL, function() {
            // Usuarios activos en los últimos 15 minutos
            $usuariosActivos = DB::table('reporte_metricas')
                ->where('created_at', '>=', now()->subMinutes(15))
                ->distinct('usuario_id')
                ->count();

            // Consultas simultáneas (aproximación)
            $consultasSimultaneas = DB::table('reporte_metricas')
                ->where('created_at', '>=', now()->subMinutes(5))
                ->count();

            // Picos de uso por hora
            $picosPorHora = DB::table('reporte_metricas')
                ->where('created_at', '>=', now()->subDay())
                ->selectRaw('HOUR(created_at) as hora, COUNT(*) as consultas')
                ->groupBy('hora')
                ->orderBy('consultas', 'desc')
                ->limit(5)
                ->get();

            return [
                'usuarios_activos_15min' => $usuariosActivos,
                'consultas_simultaneas_5min' => $consultasSimultaneas,
                'picos_uso_por_hora' => $picosPorHora->toArray(),
                'carga_servidor' => self::obtenerCargaServidor(),
                'conexiones_db_activas' => self::obtenerConexionesDB()
            ];
        });
    }

    /**
     * Analiza consultas lentas y sugiere optimizaciones
     */
    public static function analizarConsultasLentas(): array
    {
        $consultasLentas = DB::table('reporte_metricas')
            ->where('tiempo_ejecucion', '>', 5000) // Más de 5 segundos
            ->where('created_at', '>=', now()->subDays(7))
            ->orderBy('tiempo_ejecucion', 'desc')
            ->limit(10)
            ->get();

        $sugerencias = [];
        foreach ($consultasLentas as $consulta) {
            $filtros = json_decode($consulta->filtros_aplicados, true) ?? [];
            $columnas = json_decode($consulta->columnas_seleccionadas, true) ?? [];
            
            $sugerencias[] = [
                'modelo' => $consulta->modelo,
                'tiempo' => $consulta->tiempo_ejecucion,
                'registros' => $consulta->registros_procesados,
                'sugerencias' => self::generarSugerenciasOptimizacion($consulta->modelo, $filtros, $columnas)
            ];
        }

        return [
            'consultas_lentas' => $consultasLentas->toArray(),
            'sugerencias_optimizacion' => $sugerencias,
            'indices_recomendados' => self::analizarIndicesRecomendados()
        ];
    }

    /**
     * Obtiene estadísticas de uso por usuario
     */
    public static function obtenerEstadisticasUsuario(?int $usuarioId = null): array
    {
        $usuarioId = $usuarioId ?? Auth::id();
        
        return Cache::remember("analytics:usuario:{$usuarioId}", self::CACHE_TTL, function() use ($usuarioId) {
            $stats = DB::table('reporte_metricas')
                ->where('usuario_id', $usuarioId)
                ->where('created_at', '>=', now()->subDays(30))
                ->selectRaw('
                    COUNT(*) as total_reportes,
                    AVG(tiempo_ejecucion) as tiempo_promedio,
                    SUM(registros_procesados) as total_registros,
                    COUNT(DISTINCT modelo) as modelos_utilizados,
                    MAX(created_at) as ultimo_uso
                ')
                ->first();

            $modelosFavoritos = DB::table('reporte_metricas')
                ->where('usuario_id', $usuarioId)
                ->where('created_at', '>=', now()->subDays(30))
                ->selectRaw('modelo, COUNT(*) as uso_count')
                ->groupBy('modelo')
                ->orderBy('uso_count', 'desc')
                ->limit(5)
                ->get();

            $usoSemanal = DB::table('reporte_metricas')
                ->where('usuario_id', $usuarioId)
                ->where('created_at', '>=', now()->subWeeks(4))
                ->selectRaw('WEEK(created_at) as semana, COUNT(*) as reportes')
                ->groupBy('semana')
                ->orderBy('semana')
                ->get();

            return [
                'total_reportes' => $stats->total_reportes ?? 0,
                'tiempo_promedio' => round($stats->tiempo_promedio ?? 0, 2),
                'total_registros' => $stats->total_registros ?? 0,
                'modelos_utilizados' => $stats->modelos_utilizados ?? 0,
                'ultimo_uso' => $stats->ultimo_uso,
                'modelos_favoritos' => $modelosFavoritos->toArray(),
                'uso_semanal' => $usoSemanal->toArray(),
                'eficiencia_score' => self::calcularEficienciaUsuario($usuarioId)
            ];
        });
    }

    /**
     * Genera dashboard de métricas en tiempo real
     */
    public static function obtenerDashboardTiempoReal(): array
    {
        return [
            'metricas_actuales' => [
                'consultas_ultimo_minuto' => self::contarConsultasUltimoMinuto(),
                'tiempo_respuesta_promedio' => self::obtenerTiempoRespuestaPromedio(),
                'usuarios_conectados' => self::contarUsuariosConectados(),
                'cache_hit_rate_actual' => self::obtenerCacheHitRateActual()
            ],
            'alertas_rendimiento' => self::verificarAlertasRendimiento(),
            'recursos_sistema' => [
                'cpu_usage' => self::obtenerUsoCPU(),
                'memory_usage' => self::obtenerUsoMemoria(),
                'disk_usage' => self::obtenerUsoDisco(),
                'db_connections' => self::obtenerConexionesDB()
            ],
            'tendencias_5min' => self::obtenerTendencias5Minutos()
        ];
    }

    /**
     * Calcula consultas por hora
     */
    private static function calcularConsultasPorHora(): float
    {
        $consultas24h = DB::table('reporte_metricas')
            ->where('created_at', '>=', now()->subDay())
            ->count();
        
        return round($consultas24h / 24, 2);
    }

    /**
     * Obtiene modelos más usados
     */
    private static function obtenerModelosMasUsados(): array
    {
        return DB::table('reporte_metricas')
            ->where('created_at', '>=', now()->subDays(7))
            ->selectRaw('modelo, COUNT(*) as uso_count')
            ->groupBy('modelo')
            ->orderBy('uso_count', 'desc')
            ->limit(5)
            ->pluck('uso_count', 'modelo')
            ->toArray();
    }

    /**
     * Genera sugerencias de optimización
     */
    private static function generarSugerenciasOptimizacion(string $modelo, array $filtros, array $columnas): array
    {
        $sugerencias = [];
        
        // Analizar filtros
        if (count($filtros) > 5) {
            $sugerencias[] = "Considera reducir el número de filtros para mejorar el rendimiento";
        }
        
        // Analizar columnas
        if (count($columnas) > 20) {
            $sugerencias[] = "Selecciona solo las columnas necesarias para optimizar la consulta";
        }
        
        // Sugerencias específicas por modelo
        switch ($modelo) {
            case 'Proyecto':
                $sugerencias[] = "Usa filtros por fecha para limitar el rango temporal";
                break;
            case 'Persona':
                $sugerencias[] = "Filtra por tipo de persona para reducir el conjunto de datos";
                break;
        }
        
        return $sugerencias;
    }

    /**
     * Analiza índices recomendados
     */
    private static function analizarIndicesRecomendados(): array
    {
        // Analizar consultas frecuentes y sugerir índices
        $consultasFrecuentes = DB::table('reporte_metricas')
            ->selectRaw('modelo, filtros_aplicados, COUNT(*) as frecuencia')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('modelo', 'filtros_aplicados')
            ->having('frecuencia', '>', 10)
            ->get();
        
        $indicesRecomendados = [];
        foreach ($consultasFrecuentes as $consulta) {
            $filtros = json_decode($consulta->filtros_aplicados, true) ?? [];
            foreach ($filtros as $filtro) {
                if (isset($filtro['campo'])) {
                    $indicesRecomendados[] = [
                        'tabla' => strtolower($consulta->modelo),
                        'columna' => $filtro['campo'],
                        'frecuencia_uso' => $consulta->frecuencia
                    ];
                }
            }
        }
        
        return $indicesRecomendados;
    }

    /**
     * Calcula eficiencia del usuario
     */
    private static function calcularEficienciaUsuario(int $usuarioId): float
    {
        $metricas = DB::table('reporte_metricas')
            ->where('usuario_id', $usuarioId)
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('
                AVG(tiempo_ejecucion) as tiempo_promedio,
                AVG(CASE WHEN cache_hit = 1 THEN 1 ELSE 0 END) as cache_rate,
                COUNT(*) as total_consultas
            ')
            ->first();
        
        if (!$metricas || $metricas->total_consultas == 0) {
            return 0;
        }
        
        // Fórmula de eficiencia: cache_rate * 50 + (1 / log(tiempo_promedio + 1)) * 50
        $eficiencia = ($metricas->cache_rate * 50) + 
                     ((1 / log($metricas->tiempo_promedio + 1)) * 50);
        
        return round(min($eficiencia, 100), 2);
    }

    /**
     * Métodos auxiliares para métricas del sistema
     */
    private static function contarConsultasUltimoMinuto(): int
    {
        return DB::table('reporte_metricas')
            ->where('created_at', '>=', now()->subMinute())
            ->count();
    }

    private static function obtenerTiempoRespuestaPromedio(): float
    {
        return DB::table('reporte_metricas')
            ->where('created_at', '>=', now()->subMinutes(5))
            ->avg('tiempo_ejecucion') ?? 0;
    }

    private static function contarUsuariosConectados(): int
    {
        return DB::table('reporte_metricas')
            ->where('created_at', '>=', now()->subMinutes(5))
            ->distinct('usuario_id')
            ->count();
    }

    private static function obtenerCacheHitRateActual(): float
    {
        $stats = DB::table('reporte_metricas')
            ->where('created_at', '>=', now()->subMinutes(15))
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN cache_hit = 1 THEN 1 ELSE 0 END) as hits
            ')
            ->first();
        
        return $stats->total > 0 ? round(($stats->hits / $stats->total) * 100, 2) : 0;
    }

    private static function verificarAlertasRendimiento(): array
    {
        $alertas = [];
        
        // Verificar tiempo de respuesta alto
        $tiempoPromedio = self::obtenerTiempoRespuestaPromedio();
        if ($tiempoPromedio > 3000) {
            $alertas[] = [
                'tipo' => 'warning',
                'mensaje' => "Tiempo de respuesta alto: {$tiempoPromedio}ms",
                'accion' => 'Revisar consultas lentas'
            ];
        }
        
        // Verificar baja tasa de cache
        $cacheRate = self::obtenerCacheHitRateActual();
        if ($cacheRate < 50) {
            $alertas[] = [
                'tipo' => 'info',
                'mensaje' => "Baja tasa de cache: {$cacheRate}%",
                'accion' => 'Optimizar estrategia de caché'
            ];
        }
        
        return $alertas;
    }

    private static function obtenerCargaServidor(): array
    {
        return [
            'load_average' => sys_getloadavg(),
            'memory_usage' => memory_get_usage(true),
            'peak_memory' => memory_get_peak_usage(true)
        ];
    }

    private static function obtenerConexionesDB(): int
    {
        try {
            return DB::select("SHOW STATUS LIKE 'Threads_connected'")[0]->Value ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    private static function obtenerUsoCPU(): float
    {
        // Implementación básica - puede mejorarse con herramientas específicas
        return 0.0;
    }

    private static function obtenerUsoMemoria(): array
    {
        return [
            'used' => memory_get_usage(true),
            'peak' => memory_get_peak_usage(true),
            'limit' => ini_get('memory_limit')
        ];
    }

    private static function obtenerUsoDisco(): array
    {
        $path = storage_path();
        return [
            'free' => disk_free_space($path),
            'total' => disk_total_space($path)
        ];
    }

    private static function obtenerTendencias5Minutos(): array
    {
        return DB::table('reporte_metricas')
            ->where('created_at', '>=', now()->subMinutes(30))
            ->selectRaw('
                MINUTE(created_at) DIV 5 as intervalo,
                COUNT(*) as consultas,
                AVG(tiempo_ejecucion) as tiempo_promedio
            ')
            ->groupBy('intervalo')
            ->orderBy('intervalo')
            ->get()
            ->toArray();
    }

    private static function formatearBytes(float $bytes): string
    {
        $unidades = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($unidades) - 1);
        
        $bytes /= pow(1024, $pow);
        
        return round($bytes, 2) . ' ' . $unidades[$pow];
    }
}
