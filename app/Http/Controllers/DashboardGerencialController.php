<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DashboardService;
use App\Exports\DashboardExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use App\Models\Proyecto;
use App\Models\Escuela;
use App\Models\EstadoProyecto;
use App\Models\Facultad;
use Carbon\Carbon;

class DashboardGerencialController extends Controller
{
    /**
     * Muestra el dashboard gerencial con los gráficos y estadísticas iniciales.
     */
    public function index(Request $request)
    {
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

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
            \Log::info('Parámetros recibidos en filtrarDatos:', [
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

            \Log::info('Estructura de respuesta:', $responseData);

            return response()->json($responseData);

        } catch (\Exception $e) {
            \Log::error('Error en filtrarDatos: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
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
