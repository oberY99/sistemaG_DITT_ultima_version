<?php

namespace App\Livewire;

use App\Models\PoiTarea;
use App\Models\Proyecto;
use App\Models\TransferenciaTecnologica;
use App\Models\SpinOff;
use App\Models\SolicitudPi;
use App\Models\Area;
use App\Models\Presupuesto;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardGerencial extends Component
{
    public string $filtroRango = 'month'; // month, quarter, year
    public string $filtroArea = '';
    public string $vistaActiva = 'general'; // general, poi, innovacion, transferencia, pi

    // KPIs
    public array $kpisGenerales = [];
    public array $kpisPoi = [];
    public array $kpisInnovacion = [];
    public array $kpisTransferencia = [];
    public array $kpisPi = [];

    // Datos para gráficos
    public array $datosGraficos = [];

    public function mount()
    {
        $this->cargarDatos();
    }

    public function updatedFiltroRango()
    {
        $this->cargarDatos();
    }

    public function updatedFiltroArea()
    {
        $this->cargarDatos();
    }

    public function cambiarVista($vista)
    {
        $this->vistaActiva = $vista;
        $this->dispatch('vista-cambiada', vista: $vista);
    }

    private function cargarDatos()
    {
        $this->cargarKPIsGenerales();
        $this->cargarKPIsPOI();
        $this->cargarKPIsInnovacion();
        $this->cargarKPIsTransferencia();
        $this->cargarKPIsPI();
        $this->cargarDatosGraficos();
    }

    private function cargarKPIsGenerales()
    {
        // Total proyectos activos
        $proyectosActivos = Proyecto::where('activo', true)->count();

        // Ejecución presupuestal
        $presupuestoTotal = Presupuesto::sum('monto');
        $presupuestoEjecutado = Presupuesto::sum('monto');
        $porcentajeEjecucion = $presupuestoTotal > 0 ? round(($presupuestoEjecutado / $presupuestoTotal) * 100, 1) : 0;

        // Cumplimiento POI
        $tareasTotal = PoiTarea::count();
        $tareasCompletadas = PoiTarea::where('estado', 'completado')->count();
        $cumplimientoPoi = $tareasTotal > 0 ? round(($tareasCompletadas / $tareasTotal) * 100, 1) : 0;

        // Productividad (proyectos completados este mes)
        $proyectosCompletadosMes = Proyecto::whereHas('estadoProyecto', function ($query) {
            $query->where('nombre', 'finalizado');  // Usa 'nombre' como columna correcta
        })
        ->whereMonth('updated_at', Carbon::now()->month)
        ->where('activo', true)
        ->count();

        $this->kpisGenerales = [
            'proyectos_activos' => $proyectosActivos,
            'ejecucion_presupuestal' => $porcentajeEjecucion,
            'cumplimiento_poi' => $cumplimientoPoi,
            'productividad_mes' => $proyectosCompletadosMes,
        ];
    }

    private function cargarKPIsPOI()
    {
        $query = PoiTarea::query();

        if ($this->filtroArea) {
            $query->where('area_id', $this->filtroArea);
        }

        $total = $query->count();
        $completadas = (clone $query)->where('estado', 'completado')->count();
        $enProceso = (clone $query)->where('estado', 'en_progreso')->count();
        $retrasadas = (clone $query)->where('estado', 'retrasado')->count();
        $promedioCumplimiento = (clone $query)->avg('porcentaje_cumplimiento') ?? 0;

        $this->kpisPoi = [
            'total' => $total,
            'completadas' => $completadas,
            'en_proceso' => $enProceso,
            'retrasadas' => $retrasadas,
            'promedio_cumplimiento' => round($promedioCumplimiento, 1),
        ];
    }

    private function cargarKPIsInnovacion()
    {
        // Proyectos con DOI
   // Proyectos con DOI
   // $proyectosConDoi = Proyecto::whereNotNull('doi')->where('activo', true)->count();
       /* $proyectosConDoi = 0;  // Valor temporal; reemplaza con un KPI válido si es necesario

        // Proyectos financiados externamente
        $proyectosFinanciados = Proyecto::where('financiamiento_externo', true)->count();

        // Índice de calidad (proyectos con publicaciones)
        $proyectosConPublicaciones = Proyecto::whereHas('publicaciones')->count();
        $totalProyectos = Proyecto::count();
        $indiceCalidad = $totalProyectos > 0 ? round(($proyectosConPublicaciones / $totalProyectos) * 100, 1) : 0;

        // Colaboraciones internacionales
        $colaboracionesInternacionales = Proyecto::where('colaboracion_internacional', true)->count();

        $this->kpisInnovacion = [
            'proyectos_doi' => $proyectosConDoi,
            'proyectos_financiados' => $proyectosFinanciados,
            'indice_calidad' => $indiceCalidad,
            'colaboraciones_int' => $colaboracionesInternacionales,
        ];*/
    }

    private function cargarKPIsTransferencia()
    {
        // Total transferencias
        $totalTransferencias = TransferenciaTecnologica::count();

        // Spin-offs activas
        $spinOffsActivas = SpinOff::whereHas('estado', function($q) {
            $q->whereIn('nombre', ['Operación', 'Escalamiento', 'Consolidado']);
        })->count();

        // Contratos firmados este año
        $contratosAnio = DB::table('contratos_transferencia')
            ->whereYear('fecha_firma', Carbon::now()->year)
            ->count();

        // Valor económico generado
        $valorEconomico = DB::table('contratos_transferencia')
            ->whereYear('fecha_firma', Carbon::now()->year)
            ->sum('valor_economico');

        $this->kpisTransferencia = [
            'total_transferencias' => $totalTransferencias,
            'spin_offs_activas' => $spinOffsActivas,
            'contratos_anio' => $contratosAnio,
            'valor_economico' => $valorEconomico,
        ];
    }

    private function cargarKPIsPI()
    {
        // Solicitudes PI
       /* $totalSolicitudes = SolicitudPi::count();
        $solicitudesAprobadas = SolicitudPi::where('estado', 'aprobado')->count();
        $tasaAprobacion = $totalSolicitudes > 0 ? round(($solicitudesAprobadas / $totalSolicitudes) * 100, 1) : 0;

        // Patentes activas
        $patentesActivas = SolicitudPi::where('tipo_propiedad', 'patente')
            ->where('estado', 'aprobado')
            ->count();

        // Tiempo promedio de aprobación
        $tiempoPromedio = SolicitudPi::where('estado', 'aprobado')
            ->whereNotNull('fecha_solicitud')
            ->whereNotNull('fecha_aprobacion')
            ->selectRaw('AVG(DATEDIFF(fecha_aprobacion, fecha_solicitud)) as promedio')
            ->first()
            ->promedio ?? 0;

        $this->kpisPi = [
            'total_solicitudes' => $totalSolicitudes,
            'tasa_aprobacion' => $tasaAprobacion,
            'patentes_activas' => $patentesActivas,
            'tiempo_promedio' => round($tiempoPromedio),
        ];*/
    }

    private function cargarDatosGraficos()
    {
        // Datos para gráfico de tendencia mensual
        $tendenciaMensual = $this->obtenerTendenciaMensual();

        // Distribución por área
        $distribucionArea = $this->obtenerDistribucionPorArea();

        // Estado de proyectos
        $estadoProyectos = $this->obtenerEstadoProyectos();

        // Comparativa anual
        $comparativaAnual = $this->obtenerComparativaAnual();

        $this->datosGraficos = [
            'tendencia_mensual' => $tendenciaMensual,
            'distribucion_area' => $distribucionArea,
            'estado_proyectos' => $estadoProyectos,
            'comparativa_anual' => $comparativaAnual,
        ];
    }

    private function obtenerTendenciaMensual()
    {
        $meses = collect();
        for ($i = 5; $i >= 0; $i--) {
            $fecha = Carbon::now()->subMonths($i);
            $meses->push([
                'mes' => $fecha->format('M Y'),
                'proyectos' => Proyecto::whereMonth('created_at', $fecha->month)
                    ->whereYear('created_at', $fecha->year)
                    ->count(),
                'tareas_completadas' => PoiTarea::where('estado', 'completado')
                    ->whereMonth('updated_at', $fecha->month)
                    ->whereYear('updated_at', $fecha->year)
                    ->count(),
            ]);
        }
        return $meses->toArray();
    }

    private function obtenerDistribucionPorArea()
    {
        return Area::withCount(['poiTareas'])
            ->where('activo', true)
            ->orderBy('poi_tareas_count', 'desc')
            ->take(5)
            ->get()
            ->map(function($area) {
                return [
                    'area' => $area->nombre,
                    'total' => $area->poi_tareas_count,
                    'completadas' => $area->poiTareas()->where('estado', 'completado')->count(),
                ];
            })
            ->toArray();
    }

    private function obtenerEstadoProyectos()
    {
        $estados = DB::table('estado_proyecto')
            ->leftJoin('proyecto', 'estado_proyecto.id_estado_proyecto', '=', 'proyecto.id_estado_proyecto')
            ->select('estado_proyecto.nombre', DB::raw('COUNT(proyecto.id_proyecto) as total'))
            ->groupBy('estado_proyecto.id_estado_proyecto', 'estado_proyecto.nombre')
            ->get()
            ->map(function($estado) {
                return [
                    'estado' => $estado->nombre,
                    'total' => $estado->total,
                ];
            })
            ->toArray();

        return $estados;
    }

    private function obtenerComparativaAnual()
    {
        $anioActual = Carbon::now()->year;
        $anioAnterior = $anioActual - 1;

        return [
            'anio_actual' => [
                'proyectos' => Proyecto::whereYear('created_at', $anioActual)->count(),
                'transferencias' => TransferenciaTecnologica::whereYear('created_at', $anioActual)->count(),
                'solicitudes_pi' => SolicitudPi::whereYear('fecha_solicitud', $anioActual)->count(),
            ],
            'anio_anterior' => [
                'proyectos' => Proyecto::whereYear('created_at', $anioAnterior)->count(),
                'transferencias' => TransferenciaTecnologica::whereYear('created_at', $anioAnterior)->count(),
                'solicitudes_pi' => SolicitudPi::whereYear('fecha_solicitud', $anioAnterior)->count(),
            ],
        ];
    }

    public function render()
    {
        $areas = Area::where('activo', true)->orderBy('nombre')->get();

        return view('livewire.dashboard-gerencial', [
            'areas' => $areas,
        ]);
    }
}
