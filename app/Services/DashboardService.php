<?php

namespace App\Services;

use App\Models\Proyecto;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class DashboardService
{
    /**
     * 🎯 OBTENER KPIs EJECUTIVOS PARA LA DIRECCIÓN
     * Métricas críticas para mostrar al Rector
     */
    public static function obtenerKpisEjecutivos($fechaInicio = null, $fechaFin = null)
    {
        try {
            return [
                // 📊 PROYECTOS POR FASE (FLUJO PRINCIPAL)
                'proyectos_por_fase' => self::obtenerProyectosPorFase($fechaInicio, $fechaFin),
                
                // 💰 PROYECTOS CON FINANCIAMIENTO (CRÍTICO PARA SEGUIMIENTO)
                'proyectos_financiados' => self::obtenerProyectosFinanciados($fechaInicio, $fechaFin),
                
                // 🏆 RESULTADOS DE CONCURSOS
                'resultados_concursos' => self::obtenerResultadosConcursos($fechaInicio, $fechaFin),
                
                // 📈 NIVEL TRL (MADUREZ TECNOLÓGICA)
                'distribucion_trl' => self::obtenerDistribucionTRL($fechaInicio, $fechaFin),
                
                // 💼 PRESUPUESTO Y ROI
                'metricas_presupuesto' => self::obtenerMetricasPresupuesto($fechaInicio, $fechaFin),
                
                // 🎓 IMPACTO POR ESCUELA
                'impacto_escuelas' => self::obtenerImpactoPorEscuela($fechaInicio, $fechaFin),
                
                // ⚠️ ALERTAS Y SEGUIMIENTO
                'alertas_seguimiento' => self::obtenerAlertasSeguimiento($fechaInicio, $fechaFin)
            ];
        } catch (\Exception $e) {
            Log::error('Error obteniendo KPIs ejecutivos: ' . $e->getMessage());
            return self::obtenerKpisVacios();
        }
    }
    /**
     * Aplica de forma centralizada todos los filtros a una consulta base.
     *
     * @param \Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder $query
     * @param string|null $fechaInicio
     * @param string|null $fechaFin
     * @param string|null $crossFilterEscuela
     * @param string|null $crossFilterEstado
     * @return \Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder
     */
    private static function aplicarFiltrosBase($query, $fechaInicio, $fechaFin, $crossFilterEscuela, $crossFilterEstado)
    {
        $query->where(function ($q) use ($fechaInicio, $fechaFin) {
            // Blindaje: Solo aplicar el filtro si las fechas son válidas y no son 'Invalid date'.
            if ($fechaInicio && $fechaFin && $fechaInicio !== 'Invalid date' && $fechaFin !== 'Invalid date') {
                try {
                    $fechaInicioParsed = Carbon::parse($fechaInicio)->startOfDay();
                    $fechaFinParsed = Carbon::parse($fechaFin)->endOfDay();
                    // Asegurarse de que la columna de fecha esté calificada para evitar ambigüedad en joins
                    $q->whereBetween('proyecto.fecha_inicio', [$fechaInicioParsed, $fechaFinParsed]);
                } catch (\Exception $e) {
                    // Si las fechas son inválidas, no hacer nada y simplemente ignorar el filtro.
                    // Opcionalmente, registrar el error para diagnóstico futuro.
                    // Log::warning('Se recibió una fecha inválida para el filtro del dashboard: ' . $e->getMessage());
                }
            }
        });

        if ($crossFilterEscuela) {
            $query->whereHas('escuela', function ($q) use ($crossFilterEscuela) {
                $q->where('nombre', $crossFilterEscuela);
            });
        }

        if ($crossFilterEstado) {
            $query->whereHas('estadoProyecto', function ($q) use ($crossFilterEstado) {
                $q->where('nombre', $crossFilterEstado);
            });
        }

        return $query;
    }

    public static function obtenerKPIs($fechaInicio = null, $fechaFin = null, $crossFilterEscuela = null, $crossFilterEstado = null)
    {
        $query = self::aplicarFiltrosBase(Proyecto::query(), $fechaInicio, $fechaFin, $crossFilterEscuela, $crossFilterEstado);

        $queryFinalizados = self::aplicarFiltrosBase(Proyecto::query(), $fechaInicio, $fechaFin, $crossFilterEscuela, $crossFilterEstado)
            ->whereHas('estadoProyecto', function ($q) {
                $q->whereIn('nombre', ['Finalizado', 'Completado']);
            });

        $totalProyectos = (clone $query)->count();
        $totalFinalizados = (clone $queryFinalizados)->count();
        $tasaFinalizacion = $totalProyectos > 0 ? ($totalFinalizados / $totalProyectos) * 100 : 0;

        return [
            'total_proyectos' => $totalProyectos,
            'presupuesto_total' => (clone $query)->sum('presupuesto'),
            'proyectos_completados' => $totalFinalizados,
            'tasa_finalizacion' => round($tasaFinalizacion, 2),
        ];
    }

    /**
     * Obtiene la consulta de proyectos para el detalle de un KPI (drill-down).
     *
     * @param string $kpiId
     * @param mixed $fechaInicio
     * @param mixed $fechaFin
     * @param mixed $crossFilterEscuela
     * @param mixed $crossFilterEstado
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function obtenerDetalleKpi($kpiId, $fechaInicio = null, $fechaFin = null, $crossFilterEscuela = null, $crossFilterEstado = null)
    {
        $query = self::aplicarFiltrosBase(Proyecto::query(), $fechaInicio, $fechaFin, $crossFilterEscuela, $crossFilterEstado);

        switch ($kpiId) {
            case 'proyectos_completados':
                $query->whereHas('estadoProyecto', function ($q) {
                    $q->whereIn('nombre', ['Finalizado', 'Completado']);
                });
                break;

            case 'total_proyectos':
                // La consulta base ya es correcta para el total.
                break;

            // Nota: 'tasa_finalizacion' y 'presupuesto_total' no tienen un desglose de proyectos directo.
            // Se podría definir qué mostrar, pero por ahora devuelven el total de proyectos filtrados.
            case 'tasa_finalizacion':
            case 'presupuesto_total':
            default:
                // Por defecto, devuelve todos los proyectos que coinciden con los filtros base.
                break;
        }

        return $query;
    }

    public static function obtenerProyectosPorEstado($fechaInicio = null, $fechaFin = null, $escuelaId = null, $estadoId = null)
    {
        try {
            $query = DB::table('proyectos as p')
                ->select('ep.id_estado_proyecto', 'ep.nombre as estado', DB::raw('COUNT(p.id_proyecto) as total'))
                ->join('estado_proyecto as ep', 'p.id_estado_proyecto', '=', 'ep.id_estado_proyecto')
                ->where('p.activo', true)
                ->groupBy('ep.id_estado_proyecto', 'ep.nombre');

            if ($fechaInicio && $fechaFin) {
                $query->whereBetween('p.fecha_inicio', [$fechaInicio, $fechaFin]);
            }

            if ($escuelaId) {
                $query->where('p.id_escuela', $escuelaId);
            }

            if ($estadoId) {
                $query->where('p.id_estado_proyecto', $estadoId);
            }

            $resultados = $query->get();

            $labels = $resultados->pluck('estado')->toArray();
            $values = $resultados->pluck('total')->toArray();
            $colors = self::generarColores(count($labels));

            return [
                'labels' => $labels,
                'values' => $values,
                'colors' => $colors
            ];
        } catch (\Exception $e) {
            \Log::error('Error en obtenerProyectosPorEstado: ' . $e->getMessage());
            return [
                'labels' => [],
                'values' => [],
                'colors' => []
            ];
        }
    }

    public static function obtenerProyectosPorEscuela($fechaInicio = null, $fechaFin = null, $escuelaId = null, $estadoId = null)
    {
        try {
            $query = DB::table('proyectos as p')
                ->select('e.id_escuela', 'e.nombre as escuela', DB::raw('COUNT(p.id_proyecto) as total'))
                ->join('escuelas as e', 'p.id_escuela', '=', 'e.id_escuela')
                ->where('p.activo', true)
                ->groupBy('e.id_escuela', 'e.nombre');

            if ($fechaInicio && $fechaFin) {
                $query->whereBetween('p.fecha_inicio', [$fechaInicio, $fechaFin]);
            }

            if ($escuelaId) {
                $query->where('p.id_escuela', $escuelaId);
            }

            if ($estadoId) {
                $query->where('p.id_estado_proyecto', $estadoId);
            }

            $resultados = $query->get();

            // Asegurarse de que siempre devolvamos arrays, incluso si están vacíos
            $labels = $resultados->pluck('escuela')->toArray();
            $values = $resultados->pluck('total')->toArray();
            $colors = self::generarColores(count($labels));

            return [
                'labels' => $labels,
                'values' => $values,
                'colors' => $colors
            ];
        } catch (\Exception $e) {
            \Log::error('Error en obtenerProyectosPorEscuela: ' . $e->getMessage());
            return [
                'labels' => [],
                'values' => [],
                'colors' => []
            ];
        }
    }

    public static function obtenerEvolucionProyectosPorMes($fechaInicio = null, $fechaFin = null, $escuelaId = null, $estadoId = null)
    {
        try {
            // Si no se especifican fechas, usamos el último año
            if (!$fechaInicio || !$fechaFin) {
                $fechaFin = now();
                $fechaInicio = now()->subYear();
            }

            $query = DB::table('proyectos as p')
                ->select(
                    DB::raw('YEAR(p.fecha_inicio) as year'),
                    DB::raw('MONTH(p.fecha_inicio) as month'),
                    DB::raw('COUNT(*) as total')
                )
                ->where('p.activo', true)
                ->groupBy('year', 'month')
                ->orderBy('year')
                ->orderBy('month');

            if ($fechaInicio && $fechaFin) {
                $query->whereBetween('p.fecha_inicio', [$fechaInicio, $fechaFin]);
            }

            if ($escuelaId) {
                $query->where('p.id_escuela', $escuelaId);
            }

            if ($estadoId) {
                $query->where('p.id_estado_proyecto', $estadoId);
            }

            $resultados = $query->get();

            // Generar etiquetas para todos los meses en el rango
            $fechaActual = \Carbon\Carbon::parse($fechaInicio);
            $fechaFinObj = \Carbon\Carbon::parse($fechaFin);
            $labels = [];
            $values = [];
            $colors = [];

            while ($fechaActual <= $fechaFinObj) {
                $year = $fechaActual->year;
                $month = $fechaActual->month;
                $label = $fechaActual->format('M Y');
                
                $total = $resultados->where('year', $year)
                                  ->where('month', $month)
                                  ->first();
                
                $labels[] = $label;
                $values[] = $total ? (int)$total->total : 0;
                $colors[] = '#4e73df'; // Mismo color para todos los puntos
                
                $fechaActual->addMonth();
            }

            return [
                'labels' => $labels,
                'values' => $values,
                'colors' => $colors
            ];
        } catch (\Exception $e) {
            \Log::error('Error en obtenerEvolucionProyectosPorMes: ' . $e->getMessage());
            return [
                'labels' => [],
                'values' => [],
                'colors' => []
            ];
        }
    }

    public static function obtenerTopProyectosPorPresupuesto($fechaInicio = null, $fechaFin = null, $limit = 5, $escuelaId = null, $estadoId = null)
    {
        try {
            $query = DB::table('proyectos as p')
                ->select(
                    'p.id_proyecto',
                    'p.nombre',
                    'p.presupuesto',
                    'e.nombre as escuela'
                )
                ->join('escuelas as e', 'p.id_escuela', '=', 'e.id_escuela')
                ->where('p.activo', true)
                ->orderBy('p.presupuesto', 'desc')
                ->limit($limit);

            if ($fechaInicio && $fechaFin) {
                $query->whereBetween('p.fecha_inicio', [$fechaInicio, $fechaFin]);
            }

            if ($escuelaId) {
                $query->where('p.id_escuela', $escuelaId);
            }

            if ($estadoId) {
                $query->where('p.id_estado_proyecto', $estadoId);
            }

            return $query->get();
        } catch (\Exception $e) {
            \Log::error('Error en obtenerTopProyectosPorPresupuesto: ' . $e->getMessage());
            return collect();
        }
    }



    private static function generarColores($cantidad)
    {
        $coloresBase = [
            'rgba(54, 162, 235, 0.7)', 'rgba(255, 99, 132, 0.7)', 'rgba(255, 206, 86, 0.7)',
            'rgba(75, 192, 192, 0.7)', 'rgba(153, 102, 255, 0.7)', 'rgba(255, 159, 64, 0.7)',
            'rgba(199, 199, 199, 0.7)', 'rgba(83, 102, 255, 0.7)', 'rgba(40, 159, 64, 0.7)',
            'rgba(210, 99, 132, 0.7)'
        ];
        $colores = [];
        for ($i = 0; $i < $cantidad; $i++) {
            $colores[] = $coloresBase[$i % count($coloresBase)];
        }
        return $colores;
    }

    // ========== NUEVOS MÉTODOS PARA KPIs EJECUTIVOS ==========

    /**
     * 📊 PROYECTOS POR FASE - FLUJO PRINCIPAL DE LA DIRECCIÓN
     */
    public static function obtenerProyectosPorFase($fechaInicio = null, $fechaFin = null)
    {
        try {
            $query = DB::table('proyecto as p')
                ->select(
                    DB::raw('CASE 
                        WHEN p.id_fase = 1 THEN "Innovación"
                        WHEN p.id_fase = 2 THEN "Desarrollo"
                        WHEN p.id_fase = 3 THEN "Transferencia"
                        WHEN p.id_fase = 4 THEN "Comercialización"
                        ELSE "Sin Definir"
                    END as fase'),
                    DB::raw('COUNT(*) as total'),
                    DB::raw('SUM(p.presupuesto) as presupuesto_total'),
                    DB::raw('AVG(p.presupuesto) as presupuesto_promedio')
                )
                ->where('p.activo', true);

            if ($fechaInicio && $fechaFin) {
                $query->whereBetween('p.created_at', [$fechaInicio, $fechaFin]);
            }

            return $query->groupBy('p.id_fase')
                        ->orderBy('p.id_fase')
                        ->get()
                        ->toArray();
        } catch (\Exception $e) {
            Log::error('Error obteniendo proyectos por fase: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * 💰 PROYECTOS FINANCIADOS - CRÍTICO PARA SEGUIMIENTO
     */
    public static function obtenerProyectosFinanciados($fechaInicio = null, $fechaFin = null)
    {
        try {
            // Proyectos subvencionados (con financiamiento externo)
            $subvencionados = DB::table('proyectos_subvencionados as ps')
                ->select(
                    DB::raw('"Subvencionados" as tipo'),
                    DB::raw('COUNT(*) as cantidad'),
                    DB::raw('SUM(ps.monto_subvencion) as monto_total'),
                    DB::raw('AVG(ps.monto_subvencion) as monto_promedio')
                )
                ->where('ps.estado_subvencion', 'Activo');

            if ($fechaInicio && $fechaFin) {
                $subvencionados->whereBetween('ps.fecha_inicio_subvencion', [$fechaInicio, $fechaFin]);
            }

            // Proyectos con presupuesto asignado interno
            $conPresupuesto = DB::table('proyecto as p')
                ->select(
                    DB::raw('"Con Presupuesto" as tipo'),
                    DB::raw('COUNT(*) as cantidad'),
                    DB::raw('SUM(p.presupuesto) as monto_total'),
                    DB::raw('AVG(p.presupuesto) as monto_promedio')
                )
                ->where('p.activo', true)
                ->where('p.presupuesto', '>', 0);

            if ($fechaInicio && $fechaFin) {
                $conPresupuesto->whereBetween('p.created_at', [$fechaInicio, $fechaFin]);
            }

            return [
                'subvencionados' => $subvencionados->first(),
                'con_presupuesto' => $conPresupuesto->first(),
                'total_financiamiento' => DB::table('proyectos_subvencionados')
                    ->where('estado_subvencion', 'Activo')
                    ->sum('monto_subvencion') + 
                    DB::table('proyecto')
                    ->where('activo', true)
                    ->sum('presupuesto')
            ];
        } catch (\Exception $e) {
            Log::error('Error obteniendo proyectos financiados: ' . $e->getMessage());
            return ['subvencionados' => null, 'con_presupuesto' => null, 'total_financiamiento' => 0];
        }
    }

    /**
     * 🏆 RESULTADOS DE CONCURSOS
     */
    public static function obtenerResultadosConcursos($fechaInicio = null, $fechaFin = null)
    {
        try {
            $query = DB::table('postulacion_concurso as pc')
                ->join('proyecto as p', 'pc.proyecto_id', '=', 'p.id_proyecto')
                ->select(
                    'pc.tipo_postulacion',
                    'pc.nombre_programa_concurso',
                    DB::raw('COUNT(*) as participaciones'),
                    DB::raw('SUM(CASE WHEN pc.premio_obtenido IS NOT NULL THEN 1 ELSE 0 END) as ganadores'),
                    DB::raw('GROUP_CONCAT(DISTINCT pc.premio_obtenido) as premios')
                )
                ->where('pc.activo', true);

            if ($fechaInicio && $fechaFin) {
                $query->whereBetween('pc.created_at', [$fechaInicio, $fechaFin]);
            }

            return $query->groupBy('pc.tipo_postulacion', 'pc.nombre_programa_concurso')
                        ->get()
                        ->toArray();
        } catch (\Exception $e) {
            Log::error('Error obteniendo resultados de concursos: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * 📈 DISTRIBUCIÓN TRL (MADUREZ TECNOLÓGICA)
     */
    public static function obtenerDistribucionTRL($fechaInicio = null, $fechaFin = null)
    {
        try {
            $query = DB::table('proyecto as p')
                ->leftJoin('trl as t', 'p.id_trl', '=', 't.id')
                ->select(
                    DB::raw('COALESCE(t.descripcion, "Sin Definir") as nivel_trl'),
                    DB::raw('COUNT(*) as cantidad'),
                    DB::raw('ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM proyecto WHERE activo = 1)), 2) as porcentaje')
                )
                ->where('p.activo', true);

            if ($fechaInicio && $fechaFin) {
                $query->whereBetween('p.created_at', [$fechaInicio, $fechaFin]);
            }

            return $query->groupBy('p.id_trl', 't.descripcion')
                        ->orderBy('p.id_trl')
                        ->get()
                        ->toArray();
        } catch (\Exception $e) {
            Log::error('Error obteniendo distribución TRL: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * 💼 MÉTRICAS DE PRESUPUESTO Y ROI
     */
    public static function obtenerMetricasPresupuesto($fechaInicio = null, $fechaFin = null)
    {
        try {
            // Presupuesto total asignado
            $presupuestoAsignado = DB::table('proyecto')
                ->where('activo', true)
                ->sum('presupuesto');

            // Financiamiento externo
            $financiamientoExterno = DB::table('proyectos_subvencionados')
                ->where('estado_subvencion', 'Activo')
                ->sum('monto_subvencion');

            // Gastos ejecutados (de informes)
            $gastosEjecutados = DB::table('informes')
                ->sum('gasto');

            return [
                'presupuesto_asignado' => $presupuestoAsignado,
                'financiamiento_externo' => $financiamientoExterno,
                'gastos_ejecutados' => $gastosEjecutados,
                'presupuesto_disponible' => ($presupuestoAsignado + $financiamientoExterno) - $gastosEjecutados,
                'porcentaje_ejecucion' => $presupuestoAsignado > 0 ? 
                    round(($gastosEjecutados / ($presupuestoAsignado + $financiamientoExterno)) * 100, 2) : 0
            ];
        } catch (\Exception $e) {
            Log::error('Error obteniendo métricas de presupuesto: ' . $e->getMessage());
            return [
                'presupuesto_asignado' => 0,
                'financiamiento_externo' => 0,
                'gastos_ejecutados' => 0,
                'presupuesto_disponible' => 0,
                'porcentaje_ejecucion' => 0
            ];
        }
    }

    /**
     * 🎓 IMPACTO POR ESCUELA
     */
    public static function obtenerImpactoPorEscuela($fechaInicio = null, $fechaFin = null)
    {
        try {
            $query = DB::table('proyecto as p')
                ->join('escuela as e', 'p.id_escuela', '=', 'e.id_escuela')
                ->select(
                    'e.nombre as escuela',
                    DB::raw('COUNT(*) as total_proyectos'),
                    DB::raw('SUM(p.presupuesto) as presupuesto_total'),
                    DB::raw('SUM(CASE WHEN p.id_fase >= 3 THEN 1 ELSE 0 END) as proyectos_transferencia'),
                    DB::raw('ROUND(AVG(CASE WHEN p.id_trl IS NOT NULL THEN p.id_trl ELSE 0 END), 1) as trl_promedio')
                )
                ->where('p.activo', true);

            if ($fechaInicio && $fechaFin) {
                $query->whereBetween('p.created_at', [$fechaInicio, $fechaFin]);
            }

            return $query->groupBy('e.id_escuela', 'e.nombre')
                        ->orderBy('total_proyectos', 'desc')
                        ->get()
                        ->toArray();
        } catch (\Exception $e) {
            Log::error('Error obteniendo impacto por escuela: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * ⚠️ ALERTAS Y SEGUIMIENTO
     */
    public static function obtenerAlertasSeguimiento($fechaInicio = null, $fechaFin = null)
    {
        try {
            // Proyectos con informes atrasados
            $informesAtrasados = DB::table('informes as i')
                ->join('proyecto as p', 'i.id_proyecto', '=', 'p.id_proyecto')
                ->where('i.estado', '!=', 'Aprobado')
                ->where('i.fecha_informe', '<', now()->subDays(30))
                ->count();

            // Proyectos próximos a vencer
            $proximosVencer = DB::table('proyecto')
                ->where('activo', true)
                ->where('fecha_fin', '<=', now()->addDays(30))
                ->where('fecha_fin', '>=', now())
                ->count();

            // Proyectos sin actividad reciente
            $sinActividad = DB::table('proyecto')
                ->where('activo', true)
                ->where('updated_at', '<', now()->subDays(60))
                ->count();

            return [
                'informes_atrasados' => $informesAtrasados,
                'proximos_vencer' => $proximosVencer,
                'sin_actividad' => $sinActividad,
                'total_alertas' => $informesAtrasados + $proximosVencer + $sinActividad
            ];
        } catch (\Exception $e) {
            Log::error('Error obteniendo alertas de seguimiento: ' . $e->getMessage());
            return [
                'informes_atrasados' => 0,
                'proximos_vencer' => 0,
                'sin_actividad' => 0,
                'total_alertas' => 0
            ];
        }
    }

    /**
     * 🔄 KPIs VACÍOS PARA FALLBACK
     */
    private static function obtenerKpisVacios()
    {
        return [
            'proyectos_por_fase' => [],
            'proyectos_financiados' => ['subvencionados' => null, 'con_presupuesto' => null, 'total_financiamiento' => 0],
            'resultados_concursos' => [],
            'distribucion_trl' => [],
            'metricas_presupuesto' => [
                'presupuesto_asignado' => 0,
                'financiamiento_externo' => 0,
                'gastos_ejecutados' => 0,
                'presupuesto_disponible' => 0,
                'porcentaje_ejecucion' => 0
            ],
            'impacto_escuelas' => [],
            'alertas_seguimiento' => [
                'informes_atrasados' => 0,
                'proximos_vencer' => 0,
                'sin_actividad' => 0,
                'total_alertas' => 0
            ]
        ];
    }
}
