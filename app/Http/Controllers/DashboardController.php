<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Proyecto;
use App\Models\Escuela;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // 📊 MÉTRICAS PRINCIPALES CORREGIDAS
            $metricas = $this->getMetricasPrincipales();
            
            // 📋 PROYECTOS RECIENTES
            $proyectosRecientes = $this->getProyectosRecientes();
            
            // 📈 DATOS ADICIONALES PARA ANALYTICS
            $datosAdicionales = [
                'distribucion_escuelas' => $this->getDistribucionEscuelas(),
                'analisis_predictivo' => $this->getAnalisisPredictivo(),
                'clustering' => $this->getClusteringProyectos(),
                'alertas' => $this->getAlertasInteligentes(),
                'tendencias' => $this->getTendenciasProyectos(),
            ];

            // 👥 ESTADÍSTICAS DE USUARIOS (tu código existente mejorado)
            $estadisticasUsuarios = [
                'total_usuarios' => Usuario::count(),
                'usuarios_activos' => Usuario::where('estado', true)->count(),
                'usuarios_inactivos' => Usuario::where('estado', false)->count(),
                'usuarios_recientes' => Usuario::with('persona')
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get()
            ];

            return view('inicio', compact(
                'metricas',
                'proyectosRecientes', 
                'datosAdicionales',
                'estadisticasUsuarios'
            ));

        } catch (\Exception $e) {
            Log::error('Error en dashboard: ' . $e->getMessage());
            
            // Valores por defecto en caso de error
            return view('inicio', [
                'metricas' => $this->getMetricasDefault(),
                'proyectosRecientes' => collect(),
                'datosAdicionales' => [],
                'estadisticasUsuarios' => [
                    'total_usuarios' => 0,
                    'usuarios_activos' => 0,
                    'usuarios_inactivos' => 0,
                    'usuarios_recientes' => collect()
                ]
            ]);
        }
    }

    /**
     * 📊 Obtener métricas principales del dashboard
     */
    private function getMetricasPrincipales()
    {
        return Cache::remember('dashboard_metricas', 300, function () {
            // Total de proyectos activos
            $totalProyectos = Proyecto::where('activo', true)->count();
            
            // Proyectos este mes
            $proyectosEsteMes = Proyecto::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->where('activo', true)
                ->count();
            
            // Proyectos en progreso (asumiendo estados 1,2 = en progreso)
            $proyectosProgreso = Proyecto::whereIn('id_estado_proyecto', [1, 2])
                ->where('activo', true)
                ->count();
            
            // Proyectos de innovación (asumiendo tipo 1 = innovación)
            $proyectosInnovacion = Proyecto::where('id_tipo_proyecto', 1)
                ->where('activo', true)
                ->count();
            
            // Proyectos subvencionados
            $proyectosSubvencionados = DB::table('proyectos_subvencionados')
                ->join('proyecto', 'proyectos_subvencionados.id_proyecto', '=', 'proyecto.id_proyecto')
                ->where('proyecto.activo', true)
                ->count();
            
            // Promedio de cumplimiento
            $cumplimientoPromedio = DB::table('cumplimiento')
                ->join('proyecto', 'cumplimiento.id_proyecto', '=', 'proyecto.id_proyecto')
                ->where('proyecto.activo', true)
                ->avg('cumplimiento.porcentaje_cumplimiento') ?? 0;
            
            // Semilleros activos (columna 'activo' booleana)
            $semillerosActivos = DB::table('semillero')
                ->where('activo', 1)
                ->count();

            return [
                'total_proyectos' => $totalProyectos,
                'proyectos_mes_actual' => $proyectosEsteMes,
                'proyectos_progreso' => $proyectosProgreso,
                'proyectos_innovacion' => $proyectosInnovacion,
                'proyectos_subvencionados' => $proyectosSubvencionados,
                'cumplimiento_promedio' => round($cumplimientoPromedio, 1),
                'semilleros_activos' => $semillerosActivos,
            ];
        });
    }

    /**
     * 📋 Obtener proyectos recientes con relaciones
     */
    private function getProyectosRecientes($limit = 10)
    {
        return Proyecto::with(['escuela', 'estadoProyecto'])
            ->leftJoin('cumplimiento', 'proyecto.id_proyecto', '=', 'cumplimiento.id_proyecto')
            ->select('proyecto.*', 'cumplimiento.porcentaje_cumplimiento')
            ->where('proyecto.activo', true)
            ->orderBy('proyecto.created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * 🏫 Distribución por escuelas CORREGIDA
     */
    private function getDistribucionEscuelas()
    {
        return Cache::remember('distribucion_escuelas', 600, function () {
            return DB::table('proyecto')
                ->join('escuela', 'proyecto.id_escuela', '=', 'escuela.id_escuela')
                ->leftJoin('cumplimiento', 'proyecto.id_proyecto', '=', 'cumplimiento.id_proyecto')
                ->select(
                    'escuela.nombre as escuela',
                    DB::raw('COUNT(proyecto.id_proyecto) as total_proyectos'),
                    DB::raw('AVG(COALESCE(cumplimiento.porcentaje_cumplimiento, 0)) as promedio_cumplimiento')
                )
                ->where('proyecto.activo', true)
                ->where('escuela.activo', true)
                ->groupBy('escuela.id_escuela', 'escuela.nombre')
                ->orderBy('total_proyectos', 'desc')
                ->limit(10)
                ->get();
        });
    }

    /**
     * 📈 Análisis predictivo con Machine Learning básico
     */
    private function getAnalisisPredictivo()
    {
        return Cache::remember('analisis_predictivo', 900, function () {
            // Obtener datos históricos de los últimos 12 meses
            $datosHistoricos = DB::table('proyecto')
                ->select(
                    DB::raw('YEAR(created_at) as año'),
                    DB::raw('MONTH(created_at) as mes'),
                    DB::raw('COUNT(*) as total')
                )
                ->where('created_at', '>=', Carbon::now()->subMonths(12))
                ->where('activo', true)
                ->groupBy('año', 'mes')
                ->orderBy('año', 'mes')
                ->get();

            if ($datosHistoricos->count() < 3) {
                return [
                    'tendencia' => 'insuficiente',
                    'prediccion_proximo_mes' => 0,
                    'confianza' => 0
                ];
            }

            // Regresión lineal simple
            $n = $datosHistoricos->count();
            $sumX = 0; $sumY = 0; $sumXY = 0; $sumX2 = 0;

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
     * 🎯 Clustering automático de proyectos
     */
    private function getClusteringProyectos()
    {
        return Cache::remember('clustering_proyectos', 600, function () {
            $proyectos = DB::table('proyecto')
                ->leftJoin('cumplimiento', 'proyecto.id_proyecto', '=', 'cumplimiento.id_proyecto')
                ->select(
                    DB::raw('CASE 
                        WHEN proyecto.id_estado_proyecto = 4 THEN 100
                        ELSE COALESCE(cumplimiento.porcentaje_cumplimiento, 0)
                    END as progreso_real')
                )
                ->where('proyecto.activo', true)
                ->get();

            return [
                'alto_rendimiento' => $proyectos->where('progreso_real', '>=', 80)->count(),
                'progreso_normal' => $proyectos->whereBetween('progreso_real', [50, 79])->count(),
                'necesita_atencion' => $proyectos->whereBetween('progreso_real', [20, 49])->count(),
                'critico' => $proyectos->where('progreso_real', '<', 20)->count(),
            ];
        });
    }

    /**
     * ⚠️ Alertas inteligentes del sistema
     */
    private function getAlertasInteligentes()
    {
        $alertas = [];

        // Proyectos con bajo rendimiento
        $proyectosCriticos = DB::table('proyecto')
            ->leftJoin('cumplimiento', 'proyecto.id_proyecto', '=', 'cumplimiento.id_proyecto')
            ->where('proyecto.activo', true)
            ->where(function($query) {
                $query->whereNull('cumplimiento.porcentaje_cumplimiento')
                      ->orWhere('cumplimiento.porcentaje_cumplimiento', '<', 30);
            })
            ->count();

        if ($proyectosCriticos > 0) {
            $alertas[] = [
                'tipo' => 'warning',
                'titulo' => 'Proyectos en Riesgo',
                'mensaje' => "{$proyectosCriticos} proyectos requieren atención inmediata",
                'prioridad' => 'high'
            ];
        }

        // Docentes sobrecargados
        $docentesSobrecargados = DB::table('proyecto')
            ->select('nombre_docente', DB::raw('COUNT(*) as total_proyectos'))
            ->where('activo', true)
            ->groupBy('nombre_docente')
            ->having('total_proyectos', '>', 3)
            ->count();

        if ($docentesSobrecargados > 0) {
            $alertas[] = [
                'tipo' => 'info',
                'titulo' => 'Sobrecarga Detectada',
                'mensaje' => "{$docentesSobrecargados} docentes con más de 3 proyectos activos",
                'prioridad' => 'medium'
            ];
        }

        return $alertas;
    }

    /**
     * 📊 Tendencias de proyectos para gráficos
     */
    private function getTendenciasProyectos($meses = 6)
    {
        return Cache::remember("tendencias_proyectos_{$meses}", 600, function () use ($meses) {
            $fechaInicio = Carbon::now()->subMonths($meses);
            
            return DB::table('proyecto')
                ->select(
                    DB::raw('DATE_FORMAT(created_at, "%Y-%m") as periodo'),
                    DB::raw('COUNT(*) as total'),
                    DB::raw('SUM(CASE WHEN id_estado_proyecto = 4 THEN 1 ELSE 0 END) as completados')
                )
                ->where('created_at', '>=', $fechaInicio)
                ->where('activo', true)
                ->groupBy('periodo')
                ->orderBy('periodo')
                ->get();
        });
    }

    /**
     * 🔄 API para datos en tiempo real
     */
    public function datosEnTiempoReal()
    {
        try {
            $metricas = $this->getMetricasPrincipales();
            
            return response()->json([
                'success' => true,
                'data' => $metricas,
                'timestamp' => now()->toISOString()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener datos del dashboard'
            ], 500);
        }
    }

    /**
     * 📈 API para gráfico de tendencias
     */
    public function tendenciasGrafico(Request $request)
    {
        $periodo = $request->get('periodo', '30d');
        
        $meses = match($periodo) {
            '7d' => 1,
            '30d' => 3,
            '90d' => 6,
            '1y' => 12,
            default => 3
        };

        try {
            $tendencias = $this->getTendenciasProyectos($meses);
            
            return response()->json([
                'labels' => $tendencias->pluck('periodo'),
                'datasets' => [
                    [
                        'label' => 'Proyectos Iniciados',
                        'data' => $tendencias->pluck('total'),
                        'borderColor' => '#667eea',
                        'backgroundColor' => 'rgba(102, 126, 234, 0.1)',
                    ],
                    [
                        'label' => 'Proyectos Completados',
                        'data' => $tendencias->pluck('completados'),
                        'borderColor' => '#f093fb',
                        'backgroundColor' => 'rgba(240, 147, 251, 0.1)',
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error generando gráfico'], 500);
        }
    }

    /**
     * 🎯 API para clustering
     */
    public function clusteringDatos()
    {
        try {
            $clustering = $this->getClusteringProyectos();
            
            return response()->json([
                'labels' => ['Alto Rendimiento', 'Progreso Normal', 'Necesita Atención', 'Crítico'],
                'data' => [
                    $clustering['alto_rendimiento'],
                    $clustering['progreso_normal'],
                    $clustering['necesita_atencion'],
                    $clustering['critico']
                ],
                'backgroundColor' => ['#43e97b', '#4facfe', '#f093fb', '#f5576c']
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error en clustering'], 500);
        }
    }

    /**
     * 🔍 Búsqueda de proyectos
     */
    public function buscarProyectos(Request $request)
    {
        $termino = $request->get('q', '');
        
        try {
            $proyectos = Proyecto::with(['escuela', 'estadoProyecto'])
                ->where(function($query) use ($termino) {
                    $query->where('titulo', 'LIKE', "%{$termino}%")
                          ->orWhere('codigo', 'LIKE', "%{$termino}%")
                          ->orWhere('nombre_docente', 'LIKE', "%{$termino}%");
                })
                ->where('activo', true)
                ->limit(10)
                ->get();

            return response()->json($proyectos);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error en búsqueda'], 500);
        }
    }

    /**
     * 🗑️ Limpiar caché
     */
    public function limpiarCache()
    {
        try {
            Cache::forget('dashboard_metricas');
            Cache::forget('distribucion_escuelas');
            Cache::forget('analisis_predictivo');
            Cache::forget('clustering_proyectos');
            Cache::forget('tendencias_proyectos_6');
            
            return response()->json(['message' => 'Caché limpiado correctamente']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error limpiando caché'], 500);
        }
    }

    /**
     * 📤 Exportar datos
     */
    public function exportarDatos(Request $request)
    {
        $formato = $request->get('formato', 'json');
        
        try {
            $datos = [
                'metricas' => $this->getMetricasPrincipales(),
                'tendencias' => $this->getTendenciasProyectos(12),
                'distribucion_escuelas' => $this->getDistribucionEscuelas(),
                'generated_at' => now()->toISOString()
            ];

            if ($formato === 'csv') {
                return response()->streamDownload(function() use ($datos) {
                    $output = fopen('php://output', 'w');
                    fputcsv($output, ['Métrica', 'Valor']);
                    
                    foreach ($datos['metricas'] as $key => $value) {
                        fputcsv($output, [$key, $value]);
                    }
                    
                    fclose($output);
                }, 'dashboard-' . date('Y-m-d') . '.csv');
            }

            return response()->json($datos);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error exportando datos'], 500);
        }
    }

    /**
     * ⚙️ Métricas por defecto en caso de error
     */
    private function getMetricasDefault()
    {
        return [
            'total_proyectos' => 0,
            'proyectos_mes_actual' => 0,
            'proyectos_progreso' => 0,
            'proyectos_innovacion' => 0,
            'proyectos_subvencionados' => 0,
            'cumplimiento_promedio' => 0,
            'semilleros_activos' => 0,
        ];
    }
}