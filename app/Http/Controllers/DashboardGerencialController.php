<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DashboardService;
use App\Exports\DashboardExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Proyecto;
use App\Models\Escuela;
use App\Models\EstadoProyecto;
use App\Models\Facultad;
use Carbon\Carbon;





class DashboardGerencialController extends Controller
{
    /**
     * Endpoint AJAX para Listado de Tareas POI en el dashboard gerencial.
     */
    public function tareasPoiAjax(Request $request)
    {
        try {
            $areaId = $request->input('area_id');
            $estado = $request->input('estado');

            // Log de depuración
            Log::info('DashboardGerencialController::tareasPoiAjax', [
                'area_id' => $areaId,
                'estado' => $estado
            ]);

            // Construir query base para tareas POI

            $query = DB::table('poi_tareas')
                ->leftJoin('areas', 'poi_tareas.area_id', '=', 'areas.id')
                ->leftJoin('usuarios', 'poi_tareas.usuario_id', '=', 'usuarios.id')
                ->leftJoin('persona', 'usuarios.id_persona', '=', 'persona.id_persona');


            if ($areaId) {
                $query->where('poi_tareas.area_id', $areaId);
            }
            if ($estado) {
                $query->where('poi_tareas.estado', $estado);
            }

            $tareas = $query->select(
                'poi_tareas.id',
                'areas.nombre as area_nombre',
                'poi_tareas.area_tematica_nombre',
                'poi_tareas.tarea_operativa_poi_2025',
                'poi_tareas.estado',
                'poi_tareas.porcentaje_cumplimiento',
                'poi_tareas.fecha_limite',
                'usuarios.id as usuario_id',
                'persona.nombres as responsable_nombre'
            )->orderBy('poi_tareas.fecha_limite', 'asc')->get();

            // Formatear datos para el frontend
            $data = $tareas->map(function($t) {
                return [
                    'id' => $t->id,
                    'area' => ['nombre' => $t->area_nombre],
                    'area_tematica_nombre' => $t->area_tematica_nombre,
                    'tarea_operativa_poi_2025' => $t->tarea_operativa_poi_2025,
                    'estado' => $t->estado,
                    'porcentaje_cumplimiento' => $t->porcentaje_cumplimiento,
                    'fecha_limite' => $t->fecha_limite,
                    'usuario' => [
                        'id' => $t->usuario_id,
                        'persona' => [
                            'nombres' => $t->responsable_nombre
                        ]
                    ]
                ];
            });

            // Log de resultado
            Log::info('DashboardGerencialController::tareasPoiAjax resultado', [
                'total' => $data->count(),
                'data' => $data
            ]);

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            Log::error('Error en tareasPoiAjax: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Error al obtener tareas POI',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    /**
     * Muestra el dashboard gerencial con los gráficos y estadísticas iniciales.
     */
    public function index(Request $request)
    {
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        $graficosAvanzadosPoi = DashboardService::obtenerKpisEjecutivos();

        // Obtener todos los datos necesarios para la carga inicial
        $kpis = DashboardService::obtenerKPIs($fechaInicio, $fechaFin);
        $proyectosPorEscuela = DashboardService::obtenerProyectosPorEscuela($fechaInicio, $fechaFin);
        $proyectosPorEstado = DashboardService::obtenerProyectosPorEstado($fechaInicio, $fechaFin);
        $evolucionProyectos = DashboardService::obtenerEvolucionProyectosPorMes($fechaInicio, $fechaFin);
        $topProyectos = DashboardService::obtenerTopProyectosPorPresupuesto($fechaInicio, $fechaFin, 5);

        // La tabla de proyectos también debe respetar los filtros iniciales
        $proyectos = $this->obtenerProyectosFiltrados($request);

        // Obtener filtros disponibles para la interactividad
        $escuelas = Escuela::orderBy('nombre')->get();
        $estados = EstadoProyecto::orderBy('nombre')->get();
        $facultades = Facultad::orderBy('nombre')->get();

        return view('dashboards.gerencial', compact(
            'kpis',
            'proyectosPorEscuela',
            'proyectosPorEstado',
            'evolucionProyectos',
            'topProyectos',
            'proyectos',
            'escuelas',
            'estados',
            'facultades',
            'fechaInicio',
            'fechaFin'
        ));
    }

    /**
     * Endpoint AJAX para filtrar todos los datos del dashboard dinámicamente.
     */
    public function filtrarDatos(Request $request)
    {
        try {
            $fechaInicio = $request->input('fecha_inicio');
            $fechaFin = $request->input('fecha_fin');
            $crossFilterEscuela = $request->input('cross_filter_escuela');
            $crossFilterEstado = $request->input('cross_filter_estado');

            // Debug: Registrar los parámetros recibidos
            Log::info('Parámetros recibidos en filtrarDatos:', [
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'cross_filter_escuela' => $crossFilterEscuela,
                'cross_filter_estado' => $crossFilterEstado
            ]);

            // Pasar todos los filtros, incluyendo los de cross-filtering, al servicio
            $kpis = DashboardService::obtenerKPIs($fechaInicio, $fechaFin, $crossFilterEscuela, $crossFilterEstado);
            $proyectosPorEstado = DashboardService::obtenerProyectosPorEstado($fechaInicio, $fechaFin, $crossFilterEscuela, $crossFilterEstado);
            $proyectosPorEscuela = DashboardService::obtenerProyectosPorEscuela($fechaInicio, $fechaFin, $crossFilterEscuela, $crossFilterEstado);
            $evolucionProyectos = DashboardService::obtenerEvolucionProyectosPorMes($fechaInicio, $fechaFin, $crossFilterEscuela, $crossFilterEstado);
            $topProyectos = DashboardService::obtenerTopProyectosPorPresupuesto($fechaInicio, $fechaFin, 5, $crossFilterEscuela, $crossFilterEstado);

            // Obtener proyectos filtrados
            $proyectos = $this->obtenerProyectosFiltrados($request);

            // Renderizar vistas parciales
            $kpisHtml = view('dashboards.partials.kpis', compact('kpis'))->render();
            $topProyectosHtml = view('dashboards.partials.top-proyectos', ['topProyectos' => $topProyectos])->render();
            $tablaProyectosHtml = view('dashboards.partials.tabla-proyectos', compact('proyectos'))->render();

            // Debug: Verificar estructura de datos antes de enviar
            $responseData = [
                'kpis_html' => $kpisHtml,
                'top_proyectos_html' => $topProyectosHtml,
                'tabla_proyectos_html' => $tablaProyectosHtml,
                'graficos' => [
                    'proyectosPorEstado' => $proyectosPorEstado,
                    'proyectosPorEscuela' => $proyectosPorEscuela,
                    'evolucionProyectos' => $evolucionProyectos,
                ],
            ];

            Log::info('Estructura de respuesta:', $responseData);

            return response()->json($responseData);

        } catch (\Exception $e) {
            Log::error('Error en filtrarDatos: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return response()->json([
                'error' => 'Error al procesar la solicitud',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Método para obtener datos de drill-down.
     */
    public function getDrilldownData(Request $request)
    {
        $kpiId = $request->input('kpi_id');
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $crossFilters = $request->input('cross_filters', []);

        // Usamos data_get para un acceso seguro y limpio a los filtros anidados.
        $crossFilterEscuela = data_get($crossFilters, 'escuela.value');
        $crossFilterEstado = data_get($crossFilters, 'estado.value');

        $proyectosQuery = \App\Services\DashboardService::obtenerDetalleKpi(
            $kpiId,
            $fechaInicio,
            $fechaFin,
            $crossFilterEscuela,
            $crossFilterEstado
        );

        $proyectos = $proyectosQuery->with(['escuela', 'estadoProyecto'])->paginate(10);

        return view('dashboards.partials.drilldown-tabla', compact('proyectos'));
    }

    /**
     * Maneja la solicitud de exportación de datos del dashboard a Excel.
     */
    public function exportarExcel(Request $request)
    {
        try {
            $crossFiltersInput = $request->input('cross_filters');
            $crossFilters = $crossFiltersInput ? json_decode($crossFiltersInput, true) : [];

            $filtros = [
                'fecha_inicio' => $request->input('fecha_inicio'),
                'fecha_fin' => $request->input('fecha_fin'),
                'cross_filter_escuela' => $crossFilters['escuela']['value'] ?? null,
                'cross_filter_estado' => $crossFilters['estado']['value'] ?? null,
            ];

            $timestamp = now()->format('Ymd_His');
            $filename = "dashboard_gerencial_{$timestamp}.xlsx";

            return Excel::download(new DashboardExport($filtros), $filename);

        } catch (\Exception $e) {
            Log::error('Error al exportar dashboard a Excel: ' . $e->getMessage());
            Log::error($e->getTraceAsString());

            // Devolver una respuesta de error que el frontend podría interceptar si se ajustara para ello.
            // Por ahora, esto principalmente ayuda a la depuración del lado del servidor.
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al generar el archivo Excel. Revise los logs para más detalles.'
            ], 500);
        }
    }

    /**
     * Endpoint AJAX para obtener datos reales de gráficos del dashboard.
     * Usado por el dashboard interactivo con Alpine.js y Chart.js
     */
    public function obtenerDatosGraficos(Request $request)
    {
        try {
            $fechaInicio = $request->input('fecha_inicio');
            $fechaFin = $request->input('fecha_fin');
            $periodo = $request->input('periodo', '30');

            // Si no se proporcionan fechas, calcularlas según el período
            if (!$fechaInicio || !$fechaFin) {
                $fechaFin = now()->format('Y-m-d');
                switch($periodo) {
                    case '7':
                        $fechaInicio = now()->subDays(7)->format('Y-m-d');
                        break;
                    case '30':
                        $fechaInicio = now()->subDays(30)->format('Y-m-d');
                        break;
                    case '90':
                        $fechaInicio = now()->subDays(90)->format('Y-m-d');
                        break;
                    case '365':
                        $fechaInicio = now()->subDays(365)->format('Y-m-d');
                        break;
                    case 'all':
                        $fechaInicio = '2020-01-01';
                        break;
                    default:
                        $fechaInicio = now()->subDays(30)->format('Y-m-d');
                }
            }

            // 📊 OBTENER KPIs EJECUTIVOS COMPLETOS
            $kpisEjecutivos = DashboardService::obtenerKpisEjecutivos($fechaInicio, $fechaFin);

            // 🔄 FORMATEAR DATOS PARA DASHBOARD INTERACTIVO
            $data = [
                // 📈 PROYECTOS POR FASE (FLUJO PRINCIPAL)
                'proyectos_fase' => [
                    'labels' => array_column($kpisEjecutivos['proyectos_por_fase'], 'fase'),
                    'data' => array_column($kpisEjecutivos['proyectos_por_fase'], 'total'),
                    'presupuestos' => array_column($kpisEjecutivos['proyectos_por_fase'], 'presupuesto_total'),
                    'backgroundColor' => ['#3B82F6', '#10B981', '#F59E0B', '#EF4444']
                ],

                // 💰 PROYECTOS FINANCIADOS (CRÍTICO)
                'proyectos_financiados' => [
                    'labels' => ['Subvencionados', 'Con Presupuesto'],
                    'data' => [
                        $kpisEjecutivos['proyectos_financiados']['subvencionados']->cantidad ?? 0,
                        $kpisEjecutivos['proyectos_financiados']['con_presupuesto']->cantidad ?? 0
                    ],
                    'montos' => [
                        $kpisEjecutivos['proyectos_financiados']['subvencionados']->monto_total ?? 0,
                        $kpisEjecutivos['proyectos_financiados']['con_presupuesto']->monto_total ?? 0
                    ],
                    'backgroundColor' => ['#059669', '#0D9488']
                ],

                // 🏆 RESULTADOS DE CONCURSOS
                'resultados_concursos' => [
                    'labels' => array_column($kpisEjecutivos['resultados_concursos'], 'nombre_programa_concurso'),
                    'participaciones' => array_column($kpisEjecutivos['resultados_concursos'], 'participaciones'),
                    'ganadores' => array_column($kpisEjecutivos['resultados_concursos'], 'ganadores'),
                    'backgroundColor' => DashboardService::generarColores(count($kpisEjecutivos['resultados_concursos']))
                ],

                // 📊 DISTRIBUCIÓN TRL
                'distribucion_trl' => [
                    'labels' => array_column($kpisEjecutivos['distribucion_trl'], 'nivel_trl'),
                    'data' => array_column($kpisEjecutivos['distribucion_trl'], 'cantidad'),
                    'porcentajes' => array_column($kpisEjecutivos['distribucion_trl'], 'porcentaje'),
                    'backgroundColor' => DashboardService::generarColores(count($kpisEjecutivos['distribucion_trl']))
                ],

                // 🎓 IMPACTO POR ESCUELA
                'impacto_escuelas' => [
                    'labels' => array_column($kpisEjecutivos['impacto_escuelas'], 'escuela'),
                    'proyectos' => array_column($kpisEjecutivos['impacto_escuelas'], 'total_proyectos'),
                    'presupuestos' => array_column($kpisEjecutivos['impacto_escuelas'], 'presupuesto_total'),
                    'transferencia' => array_column($kpisEjecutivos['impacto_escuelas'], 'proyectos_transferencia'),
                    'backgroundColor' => DashboardService::generarColores(count($kpisEjecutivos['impacto_escuelas']))
                ],

                // 💼 MÉTRICAS DE PRESUPUESTO
                'metricas_presupuesto' => $kpisEjecutivos['metricas_presupuesto'],

                // ⚠️ ALERTAS DE SEGUIMIENTO
                'alertas_seguimiento' => $kpisEjecutivos['alertas_seguimiento']
            ];

            return response()->json([
                'success' => true,
                'data' => $data,
                'kpis_ejecutivos' => $kpisEjecutivos,
                'timestamp' => now()->toISOString(),
                'periodo' => [
                    'inicio' => $fechaInicio,
                    'fin' => $fechaFin
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error obteniendo datos ejecutivos: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'error' => 'Error interno del servidor',
                'data' => [
                    'proyectos_fase' => ['labels' => [], 'data' => [], 'backgroundColor' => []],
                    'proyectos_financiados' => ['labels' => [], 'data' => [], 'backgroundColor' => []],
                    'resultados_concursos' => ['labels' => [], 'participaciones' => [], 'ganadores' => []],
                    'distribucion_trl' => ['labels' => [], 'data' => [], 'backgroundColor' => []],
                    'impacto_escuelas' => ['labels' => [], 'proyectos' => [], 'presupuestos' => []],
                    'metricas_presupuesto' => ['presupuesto_asignado' => 0, 'financiamiento_externo' => 0],
                    'alertas_seguimiento' => ['total_alertas' => 0]
                ]
            ], 500);
        }
    }

    /**
     * Método privado para obtener y filtrar la lista de proyectos.
     * @param Request $request
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    private function obtenerProyectosFiltrados(Request $request)
    {
        $query = Proyecto::with(['escuela', 'estadoProyecto', 'integrantes']);

        // Filtros del formulario
        if ($request->filled('escuela_id')) {
            $query->where('proyecto.id_escuela', $request->input('escuela_id'));
        }
        if ($request->filled('estado_id')) {
            $query->where('proyecto.id_estado_proyecto', $request->input('estado_id'));
        }
        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $query->whereBetween('proyecto.created_at', [
                Carbon::parse($request->input('fecha_inicio'))->startOfDay(),
                Carbon::parse($request->input('fecha_fin'))->endOfDay()
            ]);
        }

        // Filtros de los gráficos (cross-filtering)
        if ($request->filled('cross_filter_escuela')) {
            $query->whereHas('escuela', function ($q) use ($request) {
                $q->where('nombre', $request->input('cross_filter_escuela'));
            });
        }
        if ($request->filled('cross_filter_estado')) {
            $query->whereHas('estadoProyecto', function ($q) use ($request) {
                $q->where('nombre', $request->input('cross_filter_estado'));
            });
        }

        return $query->latest('proyecto.created_at')->paginate(10);
    }
}
