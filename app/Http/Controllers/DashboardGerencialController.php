<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DashboardService;
use App\Exports\DashboardExport;
// Evitar importar la Facade Excel para no generar errores de tipos cuando el paquete no esté instalado
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Proyecto;
use App\Models\Escuela;
use App\Models\EstadoProyecto;
use App\Models\Facultad;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;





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

            Log::info('DashboardGerencialController::tareasPoiAjax', [
                'area_id' => $areaId,
                'estado' => $estado
            ]);

            // Query optimizada para obtener datos reales de POI
            $query = DB::table('poi_tareas as pt')
                ->leftJoin('areas as a', 'pt.area_id', '=', 'a.id')
                ->leftJoin('areas as at', 'pt.area_tematica_id', '=', 'at.id')
                ->leftJoin('usuario as u', 'pt.usuario_id', '=', 'u.id_usuario')
                ->leftJoin('persona as p', 'u.id_persona', '=', 'p.id_persona');

            // Aplicar filtros si existen
            if ($areaId && $areaId !== '') {
                $query->where('pt.area_id', $areaId);
            }

            if ($estado && $estado !== '') {
                $query->where('pt.estado', $estado);
            }

            $tareas = $query->select(
                'pt.id',
                'pt.tarea_operativa_poi_2025',
                'pt.estado',
                'pt.porcentaje_cumplimiento',
                'pt.fecha_limite',
                'pt.created_at',
                'a.nombre as area_nombre',
                'at.nombre as area_tematica_nombre',
                DB::raw('COALESCE(u.id_usuario, 0) as usuario_id'),
                DB::raw('COALESCE(p.nombres, "Sin asignar") as responsable_nombre'),
                DB::raw('CONCAT(COALESCE(p.nombres, "")) as responsable_completo')
            )->orderBy('pt.fecha_limite', 'asc')->get();

            // Formatear datos para el frontend con validación
            $data = $tareas->map(function($t) {
                // Determinar color del estado
                $estadoColor = $this->getEstadoColor($t->estado);

                return [
                    'id' => $t->id,
                    'tarea_operativa_poi_2025' => $t->tarea_operativa_poi_2025 ?: 'Sin descripción',
                    'estado' => $t->estado ?: 'pendiente',
                    'estado_label' => ucfirst(str_replace('_', ' ', $t->estado ?: 'pendiente')),
                    'estado_color' => $estadoColor,
                    'porcentaje_cumplimiento' => (float)($t->porcentaje_cumplimiento ?: 0),
                    'fecha_limite' => $t->fecha_limite,
                    'fecha_limite_formatted' => $t->fecha_limite ? Carbon::parse($t->fecha_limite)->format('d/m/Y') : '-',
                    'area' => [
                        'nombre' => $t->area_nombre ?: 'Sin área asignada'
                    ],
                    'area_tematica_nombre' => $t->area_tematica_nombre ?: 'Sin área temática',
                    'usuario' => [
                        'id' => (int)$t->usuario_id,
                        'persona' => [
                            'nombres' => trim($t->responsable_completo) ?: 'Sin asignar'
                        ]
                    ],
                    'responsable_nombre' => trim($t->responsable_completo) ?: 'Sin asignar'
                ];
            });

            Log::info('DashboardGerencialController::tareasPoiAjax resultado', [
                'total' => $data->count(),
                'primeros_3' => $data->take(3)
            ]);

            return response()->json([
                'success' => true,
                'data' => $data,
                'total' => $data->count(),
                'message' => 'Tareas POI cargadas correctamente'
            ]);

        } catch (\Exception $e) {
            Log::error('Error en tareasPoiAjax: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'error' => 'Error al obtener tareas POI',
                'message' => $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    /**
     * Obtener color del badge según el estado
     */
    private function getEstadoColor($estado)
    {
        $colores = [
            'completado' => 'success',
            'completada' => 'success',
            'en_progreso' => 'primary',
            'en_proceso' => 'primary',
            'pendiente' => 'warning',
            'retrasado' => 'danger',
            'retrasada' => 'danger'
        ];

        return $colores[strtolower($estado ?? 'pendiente')] ?? 'secondary';
    }
    /**
     * Muestra el dashboard gerencial POI con métricas y gráficos consolidados.
     */
    public function index(Request $request)
    {
        // Si se solicita la vista Livewire, usar la nueva vista
        if ($request->get('livewire') === '1' || $request->get('transferencia') === '1') {
            return view('dashboard.gerencial-livewire');
        }

        // Mantener la vista original para compatibilidad
        // Áreas disponibles para filtros
        $areas = DB::table('areas')->select('id', 'nombre')->orderBy('nombre')->get();

        // Considerar por defecto las tres áreas internas de la DITT
        $areasInternas = DB::table('areas')
            ->whereIn('nombre', ['Innovación', 'Transferencia Tecnológica', 'Propiedad Intelectual'])
            ->pluck('id');

        // Estadísticas generales corregidas
        $ahora = Carbon::now();

        // Consulta base para estadísticas
        $totalTareas = DB::table('poi_tareas')->count();
        $tareasCompletadas = DB::table('poi_tareas')
            ->whereIn('estado', ['completado', 'completada'])
            ->count();
        $tareasRetrasadas = DB::table('poi_tareas')
            ->whereNotIn('estado', ['completado', 'completada'])
            ->where('fecha_limite', '<', $ahora)
            ->count();
        $promedioCumplimiento = DB::table('poi_tareas')
            ->avg('porcentaje_cumplimiento');

        $estadisticasGenerales = [
            'total_tareas_poi' => $totalTareas,
            'tareas_completadas' => $tareasCompletadas,
            'tareas_retrasadas' => $tareasRetrasadas,
            'promedio_cumplimiento_general' => round($promedioCumplimiento ?? 0, 1),
        ];

        // Indicadores por temática principal (corregido)
        $tematicas = [];
        $areasConsulta = [
            'innovacion' => 'Innovación',
            'transferencia' => 'Transferencia Tecnológica',
            'propiedad' => 'Propiedad Intelectual'
        ];

        foreach ($areasConsulta as $clave => $nombreArea) {
            $stats = DB::table('poi_tareas')
                ->leftJoin('areas', 'poi_tareas.area_id', '=', 'areas.id')
                ->where('areas.nombre', $nombreArea)
                ->select(
                    DB::raw('COUNT(*) as total'),
                    DB::raw("SUM(CASE WHEN poi_tareas.estado IN ('completado', 'completada') THEN 1 ELSE 0 END) as completadas"),
                    DB::raw('AVG(poi_tareas.porcentaje_cumplimiento) as avance')
                )
                ->first();

            $tematicas[$clave] = [
                'total' => (int)($stats->total ?? 0),
                'completadas' => (int)($stats->completadas ?? 0),
                'avance' => round($stats->avance ?? 0, 1),
            ];
        }

        // Cuadros por área (corregido)
        $cuadrosPorArea = DB::table('poi_tareas')
            ->leftJoin('areas', 'poi_tareas.area_id', '=', 'areas.id')
            ->select(
                DB::raw('COALESCE(areas.nombre, "Sin área") as nombre'),
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN poi_tareas.estado IN ('completado', 'completada') THEN 1 ELSE 0 END) as completadas"),
                DB::raw('ROUND(AVG(COALESCE(poi_tareas.porcentaje_cumplimiento, 0)), 1) as avance')
            )
            ->groupBy('areas.nombre')
            ->orderBy('areas.nombre')
            ->get()
            ->map(function ($r) {
                return [
                    'nombre' => $r->nombre,
                    'total' => (int)$r->total,
                    'completadas' => (int)$r->completadas,
                    'avance' => (float)$r->avance,
                ];
            })
            ->toArray();

        // Datos para gráficos (corregidos)
        $porArea = DB::table('poi_tareas')
            ->leftJoin('areas', 'poi_tareas.area_id', '=', 'areas.id')
            ->select(
                DB::raw('COALESCE(areas.nombre, "Sin área") as area'),
                DB::raw("SUM(CASE WHEN poi_tareas.estado = 'pendiente' THEN 1 ELSE 0 END) as pendiente"),
                DB::raw("SUM(CASE WHEN poi_tareas.estado IN ('en_progreso', 'en_proceso') THEN 1 ELSE 0 END) as en_progreso"),
                DB::raw("SUM(CASE WHEN poi_tareas.estado IN ('completado', 'completada') THEN 1 ELSE 0 END) as completado"),
                DB::raw("SUM(CASE WHEN poi_tareas.estado NOT IN ('completado', 'completada') AND poi_tareas.fecha_limite < NOW() THEN 1 ELSE 0 END) as retrasado")
            )
            ->groupBy('areas.nombre')
            ->orderBy('areas.nombre')
            ->get();

        $porEstado = DB::table('poi_tareas')
            ->select(
                DB::raw("SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendiente"),
                DB::raw("SUM(CASE WHEN estado IN ('en_progreso', 'en_proceso') THEN 1 ELSE 0 END) as en_progreso"),
                DB::raw("SUM(CASE WHEN estado IN ('completado', 'completada') THEN 1 ELSE 0 END) as completado"),
                DB::raw("SUM(CASE WHEN estado NOT IN ('completado', 'completada') AND fecha_limite < NOW() THEN 1 ELSE 0 END) as retrasado")
            )
            ->first();

        $porEstadoArray = [
            'pendiente' => (int)($porEstado->pendiente ?? 0),
            'en_progreso' => (int)($porEstado->en_progreso ?? 0),
            'completado' => (int)($porEstado->completado ?? 0),
            'retrasado' => (int)($porEstado->retrasado ?? 0),
        ];

        $porMes = DB::table('poi_tareas')
            ->select(
                DB::raw("DATE_FORMAT(COALESCE(fecha_limite, created_at), '%Y-%m') as mes"),
                DB::raw("SUM(CASE WHEN estado IN ('completado', 'completada') THEN 1 ELSE 0 END) as completadas")
            )
            ->groupBy(DB::raw("DATE_FORMAT(COALESCE(fecha_limite, created_at), '%Y-%m')"))
            ->orderBy(DB::raw("DATE_FORMAT(COALESCE(fecha_limite, created_at), '%Y-%m')"))
            ->get();

        $graficosAvanzadosPoi = [
            'por_area' => $porArea,
            'por_estado' => $porEstadoArray,
            'por_mes' => $porMes,
        ];

        // Log para debugging
        Log::info('Dashboard POI - Estadísticas calculadas', [
            'estadisticas_generales' => $estadisticasGenerales,
            'cuadros_por_area_count' => count($cuadrosPorArea),
            'graficos_por_area_count' => $porArea->count()
        ]);

        return view('dashboard.gerencial.index', compact(
            'areas',
            'estadisticasGenerales',
            'tematicas',
            'cuadrosPorArea',
            'graficosAvanzadosPoi'
        ));
    }

    /**
     * Indicadores POI por Área Temática (para gráficos y KPIs).
     */
    public function indicadoresTematicasPoi(Request $request)
    {
        try {
            $rows = DB::table('poi_tareas')
                ->leftJoin('areas as atem', 'poi_tareas.area_tematica_id', '=', 'atem.id')
                ->select(
                    DB::raw('COALESCE(atem.nombre, "Sin temática") as tematica'),
                    DB::raw("SUM(CASE WHEN poi_tareas.estado='pendiente' THEN 1 ELSE 0 END) as pendiente"),
                    DB::raw("SUM(CASE WHEN poi_tareas.estado IN ('en_progreso', 'en_proceso') THEN 1 ELSE 0 END) as en_progreso"),
                    DB::raw("SUM(CASE WHEN poi_tareas.estado IN ('completado', 'completada') THEN 1 ELSE 0 END) as completado"),
                    DB::raw("SUM(CASE WHEN poi_tareas.estado NOT IN ('completado', 'completada') AND poi_tareas.fecha_limite < NOW() THEN 1 ELSE 0 END) as retrasado"),
                    DB::raw('COUNT(*) as total'),
                    DB::raw('ROUND(AVG(COALESCE(poi_tareas.porcentaje_cumplimiento, 0)),1) as avance')
                )
                ->groupBy('atem.nombre')
                ->orderBy('atem.nombre')
                ->get();

            $labels = $rows->pluck('tematica');
            $barras = [
                'labels' => $labels,
                'datasets' => [
                    ['label' => 'Pendiente', 'data' => $rows->pluck('pendiente'), 'backgroundColor' => '#f6c23e'],
                    ['label' => 'En Proceso', 'data' => $rows->pluck('en_progreso'), 'backgroundColor' => '#36b9cc'],
                    ['label' => 'Completada', 'data' => $rows->pluck('completado'), 'backgroundColor' => '#1cc88a'],
                    ['label' => 'Retrasada', 'data' => $rows->pluck('retrasado'), 'backgroundColor' => '#e74a3b'],
                ]
            ];

            $dona = [
                'labels' => $labels,
                'data' => $rows->pluck('total')
            ];

            $kpis = $rows->map(function ($r) {
                return [
                    'tematica' => $r->tematica,
                    'total' => (int)$r->total,
                    'completadas' => (int)$r->completado,
                    'avance' => (float)$r->avance,
                ];
            });

            return response()->json([
                'success' => true,
                'barras' => $barras,
                'dona' => $dona,
                'kpis' => $kpis,
            ]);
        } catch (\Exception $e) {
            Log::error('Error indicadoresTematicasPoi: '.$e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al calcular indicadores por temática'], 500);
        }
    }

    /**
     * Indicadores de Gestión General (POI, Presupuesto, ROI, Ranking)
     */
    public function indicadoresGeneral(Request $request)
    {
        try {
            $anio = (int)($request->input('anio') ?? date('Y'));

            // Cumplimiento POI
            $cumplimientoPoi = (float) (DB::table('poi_tareas')
                ->whereYear('created_at', $anio)
                ->avg('porcentaje_cumplimiento') ?? 0);

            // Ejecución Presupuestal (soporte para columna/tabla opcional)
            $ejecucion = 0.0;
            if (Schema::hasTable('presupuesto')) {
                $montoProgramado = (float) (DB::table('presupuesto')->sum('monto') ?? 0);

                $montoEjecutado = 0.0;
                if (Schema::hasColumn('presupuesto', 'monto_ejecutado')) {
                    $montoEjecutado = (float) (DB::table('presupuesto')->sum('monto_ejecutado') ?? 0);
                } elseif (Schema::hasTable('presupuesto_ejecuciones')) {
                    $montoEjecutado = (float) (DB::table('presupuesto_ejecuciones')->sum('monto_ejecutado') ?? 0);
                    if ($montoProgramado <= 0) {
                        $montoProgramado = (float) (DB::table('presupuesto_ejecuciones')->sum('monto_programado') ?? 0);
                    }
                }
                $ejecucion = $montoProgramado > 0 ? round(($montoEjecutado / $montoProgramado) * 100, 1) : 0.0;
            }

            // ROI (ingresos contratos / costos)
            $ingresos = 0.0;
            if (Schema::hasTable('contratos_transferencia')) {
                $ingresos = (float) (DB::table('contratos_transferencia')->sum('valor_economico') ?? 0);
            }
            $costos = (float) (Schema::hasTable('presupuesto') ? (DB::table('presupuesto')->sum('monto') ?? 0) : 0);
            $roi = $costos > 0 ? round($ingresos / $costos, 2) : null;

            // Ranking de Innovación (si existe)
            $ranking = null;
            if (Schema::hasTable('ranking_innovacion')) {
                $ranking = DB::table('ranking_innovacion')
                    ->orderByDesc('fecha')
                    ->limit(1)
                    ->first();
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'cumplimiento_poi' => $cumplimientoPoi,
                    'ejecucion_presupuestal' => $ejecucion,
                    'roi' => $roi,
                    'ranking' => $ranking,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error indicadoresGeneral: '.$e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al calcular indicadores generales'], 500);
        }
    }

    /**
     * Indicadores de Innovación
     */
    public function indicadoresInnovacion(Request $request)
    {
        try {
            // DOI: usar tabla propia si existe; si no, proxy con solicitudes PI por proyecto
            $doi = 0;
            if (Schema::hasTable('divulgaciones_innovacion')) {
                $doi = (int) DB::table('divulgaciones_innovacion')->count();
            } elseif (Schema::hasTable('solicitud_pi')) {
                $doi = (int) DB::table('solicitud_pi')->distinct('id_proyecto')->count('id_proyecto');
            }

            // Distribución TRL
            $trlDistrib = [];
            if (Schema::hasTable('proyecto')) {
                $trlDistrib = DB::table('proyecto')
                    ->select('id_trl as nivel_trl', DB::raw('COUNT(*) as cantidad'))
                    ->groupBy('id_trl')
                    ->orderBy('id_trl')
                    ->get();
            }

            // Proyectos financiados externos
            $financiados = ['cantidad' => 0, 'monto' => 0.0];
            if (Schema::hasTable('proyectos_subvencionados')) {
                $financiados['cantidad'] = (int) DB::table('proyectos_subvencionados')->count();
                if (Schema::hasColumn('proyectos_subvencionados', 'monto_total')) {
                    $financiados['monto'] = (float) DB::table('proyectos_subvencionados')->sum('monto_total');
                }
            }

            // Índice de calidad: proyectos con PI / total
            $indiceCalidad = 0.0;
            if (Schema::hasTable('proyecto')) {
                $totalProy = (int) DB::table('proyecto')->count();
                $conPI = 0;
                if (Schema::hasTable('solicitud_pi')) {
                    $conPI = (int) DB::table('solicitud_pi')->distinct('id_proyecto')->count('id_proyecto');
                }
                $indiceCalidad = $totalProy > 0 ? round(($conPI / $totalProy) * 100, 1) : 0.0;
            }

            // Eventos de Innovación
            $eventos = 0;
            if (Schema::hasTable('evento')) {
                $eventos = (int) DB::table('evento')->count();
            }

            return response()->json([
                'success' => true,
                'data' => compact('doi', 'trlDistrib', 'financiados', 'indiceCalidad', 'eventos'),
            ]);
        } catch (\Exception $e) {
            Log::error('Error indicadoresInnovacion: '.$e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

    /**
     * Indicadores de Propiedad Intelectual
     */
    public function indicadoresPI(Request $request)
    {
        try {
            $tasaExito = null; $portafolio = 0; $valorCartera = null; $asesorias = 0; $eventos = 0;

            if (Schema::hasTable('solicitud_pi')) {
                $total = (int) DB::table('solicitud_pi')->count();
                // Estados posibles dependen de tu data; usamos 'Concedida' como referencia
                $concedidas = (int) DB::table('solicitud_pi')->where('estado', 'Concedida')->count();
                $tasaExito = $total > 0 ? round(($concedidas / $total) * 100, 1) : null;
                $portafolio = $total; // simplificado: total vigentes si no hay campo de vigencia
            }

            if (Schema::hasTable('valor_pi')) {
                $valorCartera = (float) DB::table('valor_pi')->sum('valor_estimado');
            }

            if (Schema::hasTable('evento')) {
                $eventos = (int) DB::table('evento')->count();
            }

            // Asesorías/capacitaciones (si hay tabla especifica)
            if (Schema::hasTable('asesorias_pi')) {
                $asesorias = (int) DB::table('asesorias_pi')->count();
            }

            return response()->json([
                'success' => true,
                'data' => compact('tasaExito', 'portafolio', 'valorCartera', 'asesorias', 'eventos'),
            ]);
        } catch (\Exception $e) {
            Log::error('Error indicadoresPI: '.$e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

    /**
     * Indicadores de Transferencia Tecnológica
     */
    public function indicadoresTransferencia(Request $request)
    {
        try {
            $contratosPorTipo = []; $ingresos = 0.0; $spinOffs = 0; $valorPromedio = null; $eventos = 0;

            if (Schema::hasTable('contratos_transferencia')) {
                $contratosPorTipo = DB::table('contratos_transferencia')
                    ->leftJoin('tipos_contrato', 'contratos_transferencia.id_tipo_contrato', '=', 'tipos_contrato.id_tipo_contrato')
                    ->select(DB::raw('COALESCE(tipos_contrato.nombre, "Sin Tipo") as tipo'), DB::raw('COUNT(*) as total'), DB::raw('SUM(contratos_transferencia.valor_economico) as monto'))
                    ->groupBy('tipo')
                    ->orderBy('tipo')
                    ->get();

                $ingresos = (float) DB::table('contratos_transferencia')->sum('valor_economico');
                $valorPromedio = (float) DB::table('contratos_transferencia')->avg('valor_economico');
            }

            if (Schema::hasTable('spin_offs')) {
                $spinOffs = (int) DB::table('spin_offs')->count();
            }

            if (Schema::hasTable('evento')) {
                $eventos = (int) DB::table('evento')->count();
            }

            return response()->json([
                'success' => true,
                'data' => compact('contratosPorTipo', 'ingresos', 'spinOffs', 'valorPromedio', 'eventos'),
            ]);
        } catch (\Exception $e) {
            Log::error('Error indicadoresTransferencia: '.$e->getMessage());
            return response()->json(['success' => false], 500);
        }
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

            $excelFacade = 'Maatwebsite\\Excel\\Facades\\Excel';
            if (class_exists($excelFacade)) {
                return call_user_func([$excelFacade, 'download'], new DashboardExport($filtros), $filename);
            }

            return response()->json([
                'success' => false,
                'message' => 'El paquete maatwebsite/excel no está instalado en este entorno.'
            ], 501);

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
