<?php

namespace App\Services;

use App\Models\Proyecto;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardService
{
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
}
