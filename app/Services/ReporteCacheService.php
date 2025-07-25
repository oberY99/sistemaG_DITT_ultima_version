<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReporteCacheService
{
    private const CACHE_PREFIX = 'reporte:';
    private const DEFAULT_TTL = 3600; // 1 hora
    private const COMPLEX_QUERY_TTL = 1800; // 30 minutos para consultas complejas
    private const STATS_TTL = 300; // 5 minutos para estadísticas

    /**
     * Obtiene datos del caché o ejecuta la consulta si no existe
     */
    public static function remember(string $key, callable $callback, int $ttl = self::DEFAULT_TTL)
    {
        $cacheKey = self::CACHE_PREFIX . $key;

        try {
            return Cache::remember($cacheKey, $ttl, function() use ($callback, $key) {
                $startTime = microtime(true);
                $result = $callback();
                $executionTime = round((microtime(true) - $startTime) * 1000, 2);

                // Registrar estadísticas de caché miss
                self::recordCacheStats($key, 'miss', $executionTime);

                return $result;
            });
        } catch (\Exception $e) {
            Log::error("Error en caché de reporte: {$e->getMessage()}", [
                'key' => $key,
                'trace' => $e->getTraceAsString()
            ]);

            // Si falla el caché, ejecutar directamente
            return $callback();
        }
    }

    /**
     * Genera clave de caché única para consultas de reporte
     */
    public static function generateReportKey(array $params): string
    {
        $keyData = [
            'modelo' => $params['modelo'] ?? '',
            'columnas' => $params['columnas'] ?? [],
            'filtros' => $params['filtros'] ?? [],
            'ordenamiento' => $params['ordenamiento'] ?? [],
            'usuario_id' => Auth::id(),
            'rol' => Auth::user()->id_rol_usuario ?? 'guest'
        ];

        return 'query:' . md5(serialize($keyData));
    }

    /**
     * Caché específico para reportes complejos con múltiples relaciones
     */
    public static function cacheComplexReport(string $modelo, array $params, callable $callback)
    {
        $key = self::generateReportKey(array_merge(['modelo' => $modelo], $params));
        return self::remember($key, $callback, self::COMPLEX_QUERY_TTL);
    }

    /**
     * Caché para estadísticas de dashboard
     */
    public static function cacheDashboardStats(string $statsType, callable $callback)
    {
        $key = "dashboard:stats:{$statsType}:" . Auth::user()->id();
        return self::remember($key, $callback, self::STATS_TTL);
    }

    /**
     * Caché para opciones de filtros (valores únicos de campos)
     */
    public static function cacheFilterOptions(string $modelo, string $campo, callable $callback)
    {
        $key = "filter_options:{$modelo}:{$campo}";
        return self::remember($key, $callback, 7200); // 2 horas
    }

    /**
     * Invalida caché relacionado con un modelo específico
     */
    public static function invalidateModelCache(string $modelo): void
    {
        try {
            $pattern = self::CACHE_PREFIX . "*{$modelo}*";
            $keys = Redis::keys($pattern);

            if (!empty($keys)) {
                Redis::del($keys);
                Log::info("Invalidated cache for model: {$modelo}", ['keys_count' => count($keys)]);
            }
        } catch (\Exception $e) {
            Log::error("Error invalidating cache for model {$modelo}: {$e->getMessage()}");
        }
    }

    /**
     * Invalida caché de reportes de un usuario específico
     */
    public static function invalidateUserReports(int $userId): void
    {
        try {
            $pattern = self::CACHE_PREFIX . "*usuario:{$userId}*";
            $keys = Redis::keys($pattern);

            if (!empty($keys)) {
                Redis::del($keys);
                Log::info("Invalidated user reports cache", ['user_id' => $userId, 'keys_count' => count($keys)]);
            }
        } catch (\Exception $e) {
            Log::error("Error invalidating user cache {$userId}: {$e->getMessage()}");
        }
    }

    /**
     * Obtiene estadísticas de uso del caché
     */
    public static function getCacheStats(): array
    {
        try {
            $info = Redis::info('memory');
            $keyspace = Redis::info('keyspace');

            return [
                'memory_used' => $info['used_memory_human'] ?? 'N/A',
                'memory_peak' => $info['used_memory_peak_human'] ?? 'N/A',
                'total_keys' => $keyspace['db0']['keys'] ?? 0,
                'hit_rate' => self::calculateHitRate(),
                'cache_size' => self::getCacheSize()
            ];
        } catch (\Exception $e) {
            return [
                'error' => 'No se pudieron obtener estadísticas de caché',
                'details' => $e->getMessage()
            ];
        }
    }

    /**
     * Registra estadísticas de hit/miss del caché
     */
    private static function recordCacheStats(string $key, string $type, float $executionTime = 0): void
    {
        try {
            $statsKey = 'cache_stats:' . date('Y-m-d-H');
            $stats = Cache::get($statsKey, ['hits' => 0, 'misses' => 0, 'total_time' => 0]);

            if ($type === 'hit') {
                $stats['hits']++;
            } else {
                $stats['misses']++;
                $stats['total_time'] += $executionTime;
            }

            Cache::put($statsKey, $stats, 3600); // Mantener por 1 hora
        } catch (\Exception $e) {
            // Silencioso para no afectar el rendimiento
        }
    }

    /**
     * Calcula la tasa de aciertos del caché
     */
    private static function calculateHitRate(): float
    {
        try {
            $statsKey = 'cache_stats:' . date('Y-m-d-H');
            $stats = Cache::get($statsKey, ['hits' => 0, 'misses' => 0]);

            $total = $stats['hits'] + $stats['misses'];
            return $total > 0 ? round(($stats['hits'] / $total) * 100, 2) : 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Obtiene el tamaño aproximado del caché de reportes
     */
    private static function getCacheSize(): string
    {
        try {
            $pattern = self::CACHE_PREFIX . '*';
            $keys = Redis::keys($pattern);
            $totalSize = 0;

            foreach ($keys as $key) {
                $totalSize += Redis::memory('usage', $key);
            }

            return self::formatBytes($totalSize);
        } catch (\Exception $e) {
            return 'N/A';
        }
    }

    /**
     * Formatea bytes a formato legible
     */
    private static function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, 2) . ' ' . $units[$pow];
    }

    /**
     * Limpia caché expirado y optimiza
     */
    public static function cleanup(): void
    {
        try {
            $pattern = self::CACHE_PREFIX . '*';
            $keys = Redis::keys($pattern);
            $cleaned = 0;

            foreach ($keys as $key) {
                $ttl = Redis::ttl($key);
                if ($ttl === -1) { // Sin expiración
                    Redis::expire($key, self::DEFAULT_TTL);
                    $cleaned++;
                }
            }

            Log::info("Cache cleanup completed", ['keys_processed' => count($keys), 'keys_cleaned' => $cleaned]);
        } catch (\Exception $e) {
            Log::error("Error during cache cleanup: {$e->getMessage()}");
        }
    }

    /**
     * Precarga caché para reportes frecuentes
     */
    public static function warmupCache(): void
    {
        try {
            // Precarga estadísticas básicas
            $commonStats = [
                'total_proyectos',
                'proyectos_activos',
                'total_personas',
                'integrantes_activos'
            ];

            foreach ($commonStats as $stat) {
                self::cacheDashboardStats($stat, function() use ($stat) {
                    return self::calculateCommonStat($stat);
                });
            }

            Log::info("Cache warmup completed", ['stats_preloaded' => count($commonStats)]);
        } catch (\Exception $e) {
            Log::error("Error during cache warmup: {$e->getMessage()}");
        }
    }

    /**
     * Calcula estadísticas comunes para precarga
     */
    private static function calculateCommonStat(string $stat)
    {
        switch ($stat) {
            case 'total_proyectos':
                return \App\Models\Proyecto::where('activo', true)->count();
            case 'proyectos_activos':
                return \App\Models\Proyecto::where('activo', true)
                    ->whereHas('estadoProyecto', function($q) {
                        $q->where('nombre', 'Activo');
                    })->count();
            case 'total_personas':
                return \App\Models\Persona::where('activo', true)->count();
            case 'integrantes_activos':
                return \App\Models\Integrante::where('activo', true)->count();
            default:
                return 0;
        }
    }
}
