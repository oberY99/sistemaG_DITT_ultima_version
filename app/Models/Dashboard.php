<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class Dashboard extends Model
{
    protected $table = 'proyecto'; // Tabla principal
    
    /**
     * Obtener métricas principales del dashboard
     */
    public static function getMainMetrics()
    {
        return Cache::remember('dashboard_main_metrics', 300, function () {
            return [
                'total_proyectos' => self::getTotalProyectos(),
                'proyectos_progreso' => self::getProyectosEnProgreso(),
                'proyectos_innovacion' => self::getProyectosInnovacion(),
                'proyectos_mes_actual' => self::getProyectosMesActual(),
                'proyectos_subvencionados' => self::getProyectosSubvencionados(),
                'cumplimiento_promedio' => self::getCumplimientoPromedio(),
                'semilleros_activos' => self::getSemillerosActivos(),
            ];
        });
    }

    /**
     * Total de proyectos activos
     */
    public static function getTotalProyectos()
    {
        return DB::table('proyecto')
            ->whereIn('id_estado_proyecto', [1, 2, 3]) // Estados activos
            ->count();
    }

    /**
     * Proyectos en progreso
     */
    public static function getProyectosEnProgreso()
    {
        return DB::table('proyecto')
            ->whereIn('id_estado_proyecto', [1, 2]) // En desarrollo o en ejecución
            ->count();
    }

    /**
     * Proyectos de innovación
     */
    public static function getProyectosInnovacion()
    {
        return DB::table('proyecto')
            ->where('id_tipo_proyecto', 1) // Asumiendo que 1 es innovación
            ->count();
    }

    /**
     * Proyectos creados este mes
     */
    public static function getProyectosMesActual()
    {
        return DB::table('proyecto')
            ->whereBetween('created_at', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth()
            ])
            ->count();
    }

    /**
     * Proyectos subvencionados
     */
    public static function getProyectosSubvencionados()
    {
        return DB::table('proyectos_subvencionados')
            ->join('proyecto', 'proyectos_subvencionados.id_proyecto', '=', 'proyecto.id_proyecto')
            ->where('proyecto.id_estado_proyecto', '!=', 4) // No finalizados
            ->count();
    }

    /**
     * Promedio de cumplimiento
     */
    public static function getCumplimientoPromedio()
    {
        return DB::table('cumplimiento')
            ->join('proyecto', 'cumplimiento.id_proyecto', '=', 'proyecto.id_proyecto')
            ->where('proyecto.id_estado_proyecto', '!=', 4)
            ->avg('cumplimiento.porcentaje_cumplimiento') ?? 0;
    }

    /**
     * Semilleros activos
     */
    public static function getSemillerosActivos()
    {
        return DB::table('semillero')
            ->where('estado', 'activo')
            ->count();
    }

    /**
     * Datos para gráficos de tendencias
     */
    public static function getTendenciasProyectos($meses = 12)
    {
        return Cache::remember("tendencias_proyectos_{$meses}", 600, function () use ($meses) {
            $fechaInicio = Carbon::now()->subMonths($meses);
            
            return DB::table('proyecto')
                ->select(
                    DB::raw('YEAR(created_at) as año'),
                    DB::raw('MONTH(created_at) as mes'),
                    DB::raw('COUNT(*) as total'),
                    DB::raw('SUM(CASE WHEN id_estado_proyecto = 4 THEN 1 ELSE 0 END) as completados')
                )
                ->where('created_at', '>=', $fechaInicio)
                ->groupBy('año', 'mes')
                ->orderBy('año', 'mes')
                ->get()
                ->map(function ($item) {
                    $item->mes_nombre = Carbon::create($item->año, $item->mes, 1)->format('M Y');
                    return $item;
                });
        });
    }

    /**
     * Distribución por escuelas
     */
    public static function getDistribucionEscuelas()
    {
        return Cache::remember('distribucion_escuelas', 600, function () {
            return DB::table('proyecto')
                ->join('escuela', 'proyecto.id_escuela', '=', 'escuela.id_escuela')
                ->select(
                    'escuela.nombre as escuela',
                    DB::raw('COUNT(*) as total_proyectos'),
                    DB::raw('AVG(COALESCE(cumplimiento.porcentaje_cumplimiento, 0)) as promedio_cumplimiento')
                )
                ->leftJoin('cumplimiento', 'proyecto.id_proyecto', '=', 'cumplimiento.id_proyecto')
                ->where('proyecto.id_estado_proyecto', '!=', 4)
                ->groupBy('escuela.id_escuela', 'escuela.nombre')
                ->orderBy('total_proyectos', 'desc')
                ->limit(10)
                ->get();
        });
    }

    /**
     * Proyectos recientes para la tabla
     */
    public static function getProyectosRecientes($limit = 10)
    {
        return DB::table('proyecto')
            ->join('escuela', 'proyecto.id_escuela', '=', 'escuela.id_escuela')
            ->leftJoin('estado_proyecto', 'proyecto.id_estado_proyecto', '=', 'estado_proyecto.id_estado_proyecto')
            ->leftJoin('cumplimiento', 'proyecto.id_proyecto', '=', 'cumplimiento.id_proyecto')
            ->select(
                'proyecto.*',
                'escuela.nombre as escuela_nombre',
                'estado_proyecto.nombre as estado_nombre',
                'cumplimiento.porcentaje_cumplimiento'
            )
            ->orderBy('proyecto.created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Análisis predictivo básico
     */
    public static function getAnalisisPredictivo()
    {
        return Cache::remember('analisis_predictivo', 900, function () {
            // Datos históricos de los últimos 12 meses
            $datosHistoricos = self::getTendenciasProyectos(12);
            
            // Calcular tendencia usando regresión lineal simple
            $n = $datosHistoricos->count();
            if ($n < 3) {
                return [
                    'tendencia' => 'insuficiente',
                    'prediccion_proximo_mes' => 0,
                    'confianza' => 0
                ];
            }

            $sumX = 0;
            $sumY = 0;
            $sumXY = 0;
            $sumX2 = 0;

            $datosHistoricos->each(function ($dato, $index) use (&$sumX, &$sumY, &$sumXY, &$sumX2) {
                $x = $index + 1;
                $y = $dato->total;
                
                $sumX += $x;
                $sumY += $y;
                $sumXY += $x * $y;
                $sumX2 += $x * $x;
            });

            $slope = ($n * $sumXY - $sumX * $sumY) / ($n * $sumX2 - $sumX * $sumX);
            $intercept = ($sumY - $slope * $sumX) / $n;
            
            $prediccionProximoMes = round($slope * ($n + 1) + $intercept);
            $tendencia = $slope > 0 ? 'creciente' : ($slope < 0 ? 'decreciente' : 'estable');
            $confianza = min(95, abs($slope * 10) + 60);

            return [
                'tendencia' => $tendencia,
                'prediccion_proximo_mes' => max(0, $prediccionProximoMes),
                'confianza' => round($confianza),
                'slope' => $slope
            ];
        });
    }

    /**
     * Clustering automático de proyectos
     */
    public static function getClusteringProyectos()
    {
        return Cache::remember('clustering_proyectos', 600, function () {
            $proyectos = DB::table('proyecto')
                ->leftJoin('cumplimiento', 'proyecto.id_proyecto', '=', 'cumplimiento.id_proyecto')
                ->select(
                    'proyecto.id_proyecto',
                    'proyecto.titulo',
                    'cumplimiento.porcentaje_cumplimiento',
                    DB::raw('DATEDIFF(NOW(), proyecto.fecha_inicio) as dias_transcurridos'),
                    DB::raw('CASE 
                        WHEN proyecto.id_estado_proyecto = 4 THEN 100
                        ELSE COALESCE(cumplimiento.porcentaje_cumplimiento, 0)
                    END as progreso_real')
                )
                ->where('proyecto.id_estado_proyecto', '!=', 4)
                ->get();

            $clusters = [
                'alto_rendimiento' => $proyectos->where('progreso_real', '>=', 80)->count(),
                'progreso_normal' => $proyectos->whereBetween('progreso_real', [50, 79])->count(),
                'necesita_atencion' => $proyectos->whereBetween('progreso_real', [20, 49])->count(),
                'critico' => $proyectos->where('progreso_real', '<', 20)->count(),
            ];

            return $clusters;
        });
    }

    /**
     * Alertas inteligentes
     */
    public static function getAlertasInteligentes()
    {
        $alertas = [];

        // Proyectos con retrasos
        $proyectosRetrasados = DB::table('proyecto')
            ->leftJoin('cumplimiento', 'proyecto.id_proyecto', '=', 'cumplimiento.id_proyecto')
            ->where('proyecto.id_estado_proyecto', '!=', 4)
            ->where(function($query) {
                $query->whereNull('cumplimiento.porcentaje_cumplimiento')
                      ->orWhere('cumplimiento.porcentaje_cumplimiento', '<', 30);
            })
            ->count();

        if ($proyectosRetrasados > 0) {
            $alertas[] = [
                'tipo' => 'warning',
                'titulo' => 'Proyectos en Riesgo',
                'mensaje' => "{$proyectosRetrasados} proyectos requieren atención inmediata",
                'prioridad' => 'high'
            ];
        }

        // Docentes sobrecargados
        $docentesSobrecargados = DB::table('proyecto')
            ->select('nombre_docente', DB::raw('COUNT(*) as total_proyectos'))
            ->where('id_estado_proyecto', '!=', 4)
            ->groupBy('nombre_docente')
            ->having('total_proyectos', '>', 3)
            ->get();

        if ($docentesSobrecargados->count() > 0) {
            $alertas[] = [
                'tipo' => 'info',
                'titulo' => 'Sobrecarga Detectada',
                'mensaje' => "{$docentesSobrecargados->count()} docentes con más de 3 proyectos activos",
                'prioridad' => 'medium'
            ];
        }

        // Oportunidades de mejora
        $escuelaBajoRendimiento = DB::table('proyecto')
            ->join('escuela', 'proyecto.id_escuela', '=', 'escuela.id_escuela')
            ->leftJoin('cumplimiento', 'proyecto.id_proyecto', '=', 'cumplimiento.id_proyecto')
            ->select(
                'escuela.nombre',
                DB::raw('AVG(COALESCE(cumplimiento.porcentaje_cumplimiento, 0)) as promedio')
            )
            ->where('proyecto.id_estado_proyecto', '!=', 4)
            ->groupBy('escuela.id_escuela', 'escuela.nombre')
            ->having('promedio', '<', 50)
            ->first();

        if ($escuelaBajoRendimiento) {
            $alertas[] = [
                'tipo' => 'info',
                'titulo' => 'Oportunidad de Mejora',
                'mensaje' => "Escuela {$escuelaBajoRendimiento->nombre} necesita apoyo adicional",
                'prioridad' => 'medium'
            ];
        }

        return $alertas;
    }

    /**
     * Limpiar caché del dashboard
     */
    public static function limpiarCache()
    {
        Cache::forget('dashboard_main_metrics');
        Cache::forget('tendencias_proyectos_12');
        Cache::forget('distribucion_escuelas');
        Cache::forget('analisis_predictivo');
        Cache::forget('clustering_proyectos');
    }

    /**
     * Estadísticas avanzadas para reportes
     */
    public static function getEstadisticasAvanzadas()
    {
        return [
            'tasa_exito' => self::getTasaExito(),
            'tiempo_promedio_completacion' => self::getTiempoPromedioCompletacion(),
            'inversion_total' => self::getInversionTotal(),
            'roi_promedio' => self::getROIPromedio(),
        ];
    }

    private static function getTasaExito()
    {
        $total = DB::table('proyecto')->count();
        $exitosos = DB::table('proyecto')->where('id_estado_proyecto', 4)->count();
        
        return $total > 0 ? round(($exitosos / $total) * 100, 2) : 0;
    }

    private static function getTiempoPromedioCompletacion()
    {
        return DB::table('proyecto')
            ->where('id_estado_proyecto', 4)
            ->whereNotNull('fecha_inicio')
            ->whereNotNull('fecha_fin')
            ->selectRaw('AVG(DATEDIFF(fecha_fin, fecha_inicio)) as promedio_dias')
            ->value('promedio_dias') ?? 0;
    }

    private static function getInversionTotal()
    {
        return DB::table('proyectos_subvencionados')
            ->join('proyecto', 'proyectos_subvencionados.id_proyecto', '=', 'proyecto.id_proyecto')
            ->sum('proyectos_subvencionados.monto') ?? 0;
    }

    private static function getROIPromedio()
    {
        // Implementar cálculo de ROI basado en tu lógica de negocio
        return 85; // Placeholder
    }
}