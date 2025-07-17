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
        // Asegurarse de que la tabla 'proyecto' esté presente para la cláusula whereBetween
        $query->where(function($q) use ($fechaInicio, $fechaFin, $crossFilterEscuela, $crossFilterEstado) {
            if ($fechaInicio && $fechaFin) {
                // Asumimos que la consulta principal es sobre 'proyecto' o tiene un join claro.
                // Si la consulta es un join, el nombre de la tabla debe ser explícito.
                $q->whereBetween('proyecto.created_at', [Carbon::parse($fechaInicio)->startOfDay(), Carbon::parse($fechaFin)->endOfDay()]);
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

    public static function obtenerProyectosPorEstado($fechaInicio = null, $fechaFin = null, $crossFilterEscuela = null, $crossFilterEstado = null)
    {
        $query = Proyecto::join('estado_proyecto', 'proyecto.id_estado_proyecto', '=', 'estado_proyecto.id_estado_proyecto')
            ->select('estado_proyecto.nombre as estado', DB::raw('count(proyecto.id_proyecto) as total'));
        
        $query = self::aplicarFiltrosBase($query, $fechaInicio, $fechaFin, $crossFilterEscuela, $crossFilterEstado);

        $resultados = $query->groupBy('estado_proyecto.nombre')->get();
        $labels = $resultados->pluck('estado');

        return [
            'labels' => $labels,
            'values' => $resultados->pluck('total'),
            'colors' => self::generarColores($labels->count()),
        ];
    }

    public static function obtenerProyectosPorEscuela($fechaInicio = null, $fechaFin = null, $crossFilterEscuela = null, $crossFilterEstado = null)
    {
        $query = Proyecto::join('escuela', 'proyecto.id_escuela', '=', 'escuela.id_escuela')
            ->select('escuela.nombre as escuela', DB::raw('count(proyecto.id_proyecto) as total'));
        
        $query = self::aplicarFiltrosBase($query, $fechaInicio, $fechaFin, $crossFilterEscuela, $crossFilterEstado);

        $resultados = $query->groupBy('escuela.nombre')->get();
        $labels = $resultados->pluck('escuela');

        return [
            'labels' => $labels,
            'values' => $resultados->pluck('total'),
            'colors' => self::generarColores($labels->count()),
        ];
    }

    public static function obtenerEvolucionProyectosPorMes($fechaInicio = null, $fechaFin = null, $crossFilterEscuela = null, $crossFilterEstado = null)
    {
        $query = Proyecto::select(
                DB::raw("DATE_FORMAT(proyecto.created_at, '%Y-%m') as mes"), 
                DB::raw('count(proyecto.id_proyecto) as total')
            );

        $query = self::aplicarFiltrosBase($query, $fechaInicio, $fechaFin, $crossFilterEscuela, $crossFilterEstado);

        $resultados = $query->groupBy('mes')->orderBy('mes', 'asc')->get();
        $labels = $resultados->pluck('mes');

        return [
            'labels' => $labels,
            'values' => $resultados->pluck('total'),
            'colors' => self::generarColores($labels->count()),
        ];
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

    public static function obtenerTopProyectosPorPresupuesto($fechaInicio = null, $fechaFin = null, $limit = 5, $crossFilterEscuela = null, $crossFilterEstado = null)
    {
        $query = Proyecto::with('escuela')
            ->orderBy('presupuesto', 'desc')
            ->limit($limit);

        $query = self::aplicarFiltrosBase($query, $fechaInicio, $fechaFin, $crossFilterEscuela, $crossFilterEstado);

        return $query->get();
    }
}
