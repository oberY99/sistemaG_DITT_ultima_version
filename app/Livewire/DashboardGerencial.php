<?php

namespace App\Livewire;

use App\Models\PoiTarea;
use App\Models\Proyecto;
use App\Models\TransferenciaTecnologica;
use App\Models\SpinOff;
use App\Models\SolicitudPi;
use App\Models\Area;
use App\Models\Presupuesto;
use App\Services\DashboardDataService;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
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

    // Servicio de datos
    protected ?DashboardDataService $dashboardDataService = null;

    public function mount()
    {
        try {
            Log::info('🚀 Iniciando montaje del Dashboard Gerencial');
            $this->dashboardDataService = new DashboardDataService();

            // Cargar datos iniciales
            $this->cargarDatos();

            $this->dispatch('datos-actualizados', [
                'kpisGenerales' => $this->kpisGenerales,
                'kpisPoi' => $this->kpisPoi,
                'kpisInnovacion' => $this->kpisInnovacion,
                'kpisTransferencia' => $this->kpisTransferencia,
                'kpisPi' => $this->kpisPi,
                'datosGraficos' => $this->datosGraficos,
            ]);

            // Forzar la carga de datos específicos para la vista actual
            if (method_exists($this, 'cargarKPIs' . ucfirst($this->vistaActiva))) {
                $method = 'cargarKPIs' . ucfirst($this->vistaActiva);
                $this->$method();
            }

            Log::info('✅ Dashboard Gerencial inicializado correctamente');
        } catch (\Exception $e) {
            Log::error('❌ Error inicializando Dashboard Gerencial: ' . $e->getMessage());
            Log::error($e->getTraceAsString());

            // Inicializar con valores por defecto
            $this->inicializarValoresPorDefecto();
        }
    }

    public function updatedFiltroRango()
    {
        Log::info('Filtro de rango actualizado: ' . $this->filtroRango);
        $this->cargarDatos();
    }

    public function updatedFiltroArea()
    {
        Log::info('Filtro de área actualizado: ' . $this->filtroArea);
        $this->cargarDatos();
    }

    public function cambiarVista($vista)
    {
        try {

            Log::info("🔄 [cambiarVista] Solicitado cambio a vista: " . $vista);

            // Validar que la vista sea válida
            $vistasValidas = ['general', 'poi', 'innovacion', 'transferencia', 'pi'];
            if (!in_array($vista, $vistasValidas)) {
                throw new \Exception("Vista no válida: " . $vista);
            }

            // Actualizar la vista activa
            $this->vistaActiva = $vista;



            // Cargar datos específicos para la vista seleccionada
            $metodoCarga = 'cargarKPIs' . ucfirst($vista);
            if (method_exists($this, $metodoCarga)) {
                Log::info("🔍 Cargando datos para la vista: " . $vista);

                $this->$metodoCarga();
                $this->dispatch('refresh-charts');
            }

            $this->dispatch('datos-actualizados', [
                'kpisGenerales' => $this->kpisGenerales,
                'kpisPoi' => $this->kpisPoi,
                'kpisInnovacion' => $this->kpisInnovacion,
                'kpisTransferencia' => $this->kpisTransferencia,
                'kpisPi' => $this->kpisPi,
                'datosGraficos' => $this->datosGraficos,
            ]);

            // Forzar la recarga de gráficos
            $this->dispatch('vista-cambiada', ['vista' => $vista]);

            Log::info("✅ [cambiarVista] Vista cambiada correctamente a: " . $vista);

        } catch (\Exception $e) {
            Log::error("❌ [cambiarVista] Error: " . $e->getMessage());
            Log::error($e->getTraceAsString());

            // Restaurar la vista anterior en caso de error
            $this->vistaActiva = $this->vistaActiva ?? 'general';
            $this->dispatch('error', message: 'Error al cambiar de vista: ' . $e->getMessage());
        }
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
        try {
            $query = PoiTarea::query()->where('activo', true);

            if ($this->filtroArea) {
                $query->where('area_id', $this->filtroArea);
            }

            // Consulta optimizada para obtener todos los KPIs en una sola query
            $poiData = $query->select([
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN estado = "completado" THEN 1 ELSE 0 END) as completadas'),
                DB::raw('SUM(CASE WHEN estado = "en_progreso" THEN 1 ELSE 0 END) as en_proceso'),
                DB::raw('SUM(CASE WHEN estado = "retrasado" THEN 1 ELSE 0 END) as retrasadas'),
                DB::raw('SUM(CASE WHEN estado = "pendiente" THEN 1 ELSE 0 END) as pendientes'),
                DB::raw('AVG(porcentaje_cumplimiento) as promedio_cumplimiento'),
                DB::raw('SUM(meta_anual) as meta_total'),
                DB::raw('SUM(resultado_actual) as resultado_total')
            ])->first();

            // Tareas próximas a vencer (próximos 7 días)
            $proximasVencer = PoiTarea::where('activo', true)
                ->where('estado', '!=', 'completado')
                ->whereBetween('fecha_limite', [now(), now()->addDays(7)])
                ->count();

            // Tareas críticas (alta prioridad)
            $tareasCriticas = PoiTarea::where('activo', true)
                ->where('prioridad', 'critica')
                ->where('estado', '!=', 'completado')
                ->count();

            $this->kpisPoi = [
                'total' => $poiData->total ?? 0,
                'completadas' => $poiData->completadas ?? 0,
                'en_proceso' => $poiData->en_proceso ?? 0,
                'retrasadas' => $poiData->retrasadas ?? 0,
                'pendientes' => $poiData->pendientes ?? 0,
                'promedio_cumplimiento' => round($poiData->promedio_cumplimiento ?? 0, 1),
                'meta_total' => $poiData->meta_total ?? 0,
                'resultado_total' => $poiData->resultado_total ?? 0,
                'proximas_vencer' => $proximasVencer,
                'tareas_criticas' => $tareasCriticas,
                'eficiencia' => $poiData->meta_total > 0 ?
                    round(($poiData->resultado_total / $poiData->meta_total) * 100, 1) : 0,
            ];

        } catch (\Exception $e) {
            Log::error('Error cargando KPIs POI: ' . $e->getMessage());

            // Valores por defecto en caso de error (todos reales: 0)
            $this->kpisPoi = [
                'total' => 0,
                'completadas' => 0,
                'en_proceso' => 0,
                'retrasadas' => 0,
                'pendientes' => 0,
                'promedio_cumplimiento' => 0,
                'meta_total' => 0,
                'resultado_total' => 0,
                'proximas_vencer' => 0,
                'tareas_criticas' => 0,
                'eficiencia' => 0,
            ];
        }
    }

    private function cargarKPIsInnovacion()
    {
        try {
            // Proyectos financiados externamente
            $proyectosFinanciados = Proyecto::where('activo', true)->count(); // Usar proyectos activos como proxy

            // Índice de calidad (basado en proyectos completados)
            $proyectosCompletados = Proyecto::whereHas('estadoProyecto', function($q) {
                $q->where('nombre', 'finalizado');
            })->count();
            $totalProyectos = Proyecto::count();
            $indiceCalidad = $totalProyectos > 0 ? round(($proyectosCompletados / $totalProyectos) * 100, 1) : 0;

            // Colaboraciones (obtener de base de datos real o 0)
            $colaboracionesInternacionales = 0; // TODO: Implementar consulta real cuando exista la tabla

            $this->kpisInnovacion = [
                'financiados' => $proyectosFinanciados,
                'indiceCalidad' => $indiceCalidad,
                'colaboraciones' => $colaboracionesInternacionales,
                'publicaciones' => 0, // TODO: Implementar consulta real cuando exista la tabla
                'prototipos' => 0, // TODO: Implementar consulta real cuando exista la tabla
                'premios' => 0, // TODO: Implementar consulta real cuando exista la tabla
            ];
        } catch (\Exception $e) {
            // Valores por defecto en caso de error (todos reales: 0)
            $this->kpisInnovacion = [
                'financiados' => 0,
                'indiceCalidad' => 0,
                'colaboraciones' => 0,
                'publicaciones' => 0,
                'prototipos' => 0,
                'premios' => 0,
            ];
        }
    }

    private function cargarKPIsTransferencia()
    {
        try {
            // Asegurar que el servicio esté inicializado
            if (!$this->dashboardDataService) {
                $this->dashboardDataService = new DashboardDataService();
            }

            // Usar el servicio de datos para obtener información real con filtros aplicados
            $this->kpisTransferencia = $this->dashboardDataService->getAllTransferenciaData();

            // Aplicar filtros específicos si están activos
            if ($this->filtroRango || $this->filtroArea) {
                $this->aplicarFiltrosTransferencia();
            }

            // Agregar datos adicionales para gráficos profesionales
            $graficosData = $this->dashboardDataService->getGraficosData();
            $this->kpisTransferencia = array_merge($this->kpisTransferencia, [
                'comercial' => $graficosData['transferencias_realizadas']['comercial'],
                'no_comercial' => $graficosData['transferencias_realizadas']['no_comercial'],
                'empresas_base_tecnologica' => $graficosData['transferencias_realizadas']['empresas_base_tecnologica'],
                'datos_trl' => $graficosData['niveles_trl']
            ]);

            Log::info('KPIs de transferencia cargados con datos reales y filtros aplicados', [
                'filtro_rango' => $this->filtroRango,
                'filtro_area' => $this->filtroArea,
                'total_transferencias' => $this->kpisTransferencia['total_transferencias'],
                'comercial' => $this->kpisTransferencia['comercial'] ?? 'NO_DEFINIDO',
                'no_comercial' => $this->kpisTransferencia['no_comercial'] ?? 'NO_DEFINIDO',
                'empresas_base_tecnologica' => $this->kpisTransferencia['empresas_base_tecnologica'] ?? 'NO_DEFINIDO'
            ]);

            // ✅ Emitir evento con datos actualizados para JavaScript
            $this->dispatch('kpis-transferencia-updated', $this->kpisTransferencia);

        } catch (\Exception $e) {
            Log::error('Error cargando KPIs de transferencia: ' . $e->getMessage());

            // En caso de error, usar valores por defecto pero logear el problema
            $this->kpisTransferencia = [
                'total_transferencias' => 0,
                'activas' => 0,
                'inactivas' => 0,
                'con_proyecto' => 0,
                'spin_offs_total' => 0,
                'spin_offs_constituidas' => 0,
                'spin_offs_en_operacion' => 0,
                'spin_offs_activas' => 0,
                'contratos_anio' => 0,
                'valor_economico' => 0,
                'empleos_generados' => 0,
                'total_niveles' => 0,
                'transferencias_asociadas' => 0,
                'comercial' => 0,
                'no_comercial' => 0,
                'empresas_base_tecnologica' => 0,
                'datos_trl' => []
            ];
        }
    }

    private function aplicarFiltrosTransferencia()
    {
        try {
            // Aplicar filtros específicos a las consultas de transferencia
            $query = DB::table('transferencias_tecnologicas as tt')
                ->leftJoin('estados_transferencia as et', 'tt.estado_id', '=', 'et.id');

            // Aplicar filtro de rango temporal
            if ($this->filtroRango) {
                switch ($this->filtroRango) {
                    case 'month':
                        $query->whereMonth('tt.created_at', Carbon::now()->month)
                              ->whereYear('tt.created_at', Carbon::now()->year);
                        break;
                    case 'quarter':
                        $query->whereBetween('tt.created_at', [
                            Carbon::now()->startOfQuarter(),
                            Carbon::now()->endOfQuarter()
                        ]);
                        break;
                    case 'year':
                        $query->whereYear('tt.created_at', Carbon::now()->year);
                        break;
                }
            }

            // Aplicar filtro por área si existe relación
            if ($this->filtroArea) {
                // Asumir que existe una relación con proyectos que tienen área
                $query->join('proyecto as p', 'tt.id_proyecto', '=', 'p.id_proyecto')
                      ->where('p.id_area', $this->filtroArea);
            }

            // Recalcular KPIs con filtros aplicados
            $transferenciasData = $query->select([
                DB::raw('COUNT(*) as total_transferencias'),
                DB::raw('SUM(CASE WHEN et.nombre = "Activa" THEN 1 ELSE 0 END) as activas'),
                DB::raw('SUM(CASE WHEN et.nombre != "Activa" OR et.nombre IS NULL THEN 1 ELSE 0 END) as inactivas'),
                DB::raw('SUM(CASE WHEN tt.id_proyecto IS NOT NULL THEN 1 ELSE 0 END) as con_proyecto')
            ])->first();

            // Actualizar KPIs con datos filtrados
            $this->kpisTransferencia['total_transferencias'] = $transferenciasData->total_transferencias ?? 0;
            $this->kpisTransferencia['activas'] = $transferenciasData->activas ?? 0;
            $this->kpisTransferencia['inactivas'] = $transferenciasData->inactivas ?? 0;
            $this->kpisTransferencia['con_proyecto'] = $transferenciasData->con_proyecto ?? 0;

        } catch (\Exception $e) {
            Log::error('Error aplicando filtros a transferencias: ' . $e->getMessage());
        }
    }

    private function cargarKPIsPI()
    {
        try {
            // Inicializar con valores reales (0) por defecto
            $totalSolicitudes = 0;
            $tasaExito = 0;
            $valorCartera = 0;
            $asesorias = 0;
            $portafolio = 0;

            // Si existe la tabla de solicitudes PI, usar datos reales
            if (Schema::hasTable('solicitud_pi')) {
                $totalSolicitudes = DB::table('solicitud_pi')->count();
                $portafolio = $totalSolicitudes;

                if ($totalSolicitudes > 0) {
                    $aprobadas = DB::table('solicitud_pi')->where('estado', 'aprobado')->count();
                    $tasaExito = round(($aprobadas / $totalSolicitudes) * 100, 1);
                }

                // TODO: Implementar consultas reales para valorCartera y asesorias cuando existan los campos
            }

            $this->kpisPi = [
                'portafolio' => $portafolio,
                'tasaExito' => $tasaExito,
                'valorCartera' => $valorCartera,
                'asesorias' => $asesorias,
                'patentes_solicitadas' => 0, // TODO: Implementar consulta real cuando exista la tabla
                'patentes' => 0, // TODO: Implementar consulta real cuando exista la tabla
                'marcas' => 0, // TODO: Implementar consulta real cuando exista la tabla
                'derechos_autor' => 0, // TODO: Implementar consulta real cuando exista la tabla
            ];
        } catch (\Exception $e) {
            // Valores por defecto en caso de error (todos reales: 0)
            $this->kpisPi = [
                'portafolio' => 0,
                'tasaExito' => 0,
                'valorCartera' => 0,
                'asesorias' => 0,
                'patentes_solicitadas' => 0,
                'patentes' => 0,
                'marcas' => 0,
                'derechos_autor' => 0,
            ];
        }
    }

    private function cargarDatosGraficos()
    {
        try {
            // Datos para gráfico de tendencia mensual (mantener lógica existente)
            $tendenciaMensual = $this->obtenerTendenciaMensual();

            // Distribución por área (mantener lógica existente)
            $distribucionArea = $this->obtenerDistribucionPorArea();

            // Estado de proyectos (mantener lógica existente)
            $estadoProyectos = $this->obtenerEstadoProyectos();

            // Comparativa anual (mantener lógica existente)
            $comparativaAnual = $this->obtenerComparativaAnual();

            // Datos TRL reales para transferencia
            $datosTRL = $this->obtenerDatosTRL();

            // Datos reales de transferencias para gráficos
            $graficosTransferencia = $this->dashboardDataService->getGraficosData();

            $this->datosGraficos = [
                'tendencia_mensual' => $tendenciaMensual,
                'distribucion_area' => $distribucionArea,
                'estado_proyectos' => $estadoProyectos,
                'comparativa_anual' => $comparativaAnual,
                'datos_trl' => $datosTRL,
                'transferencias_realizadas' => $graficosTransferencia['transferencias_realizadas'],
                'niveles_trl_grafico' => $graficosTransferencia['niveles_trl']
            ];

            // Forzar la actualización de la vista
            $this->dispatch('datosCargados');

            Log::info('Datos de gráficos cargados con información real de transferencias');

        } catch (\Exception $e) {
            Log::error('Error al cargar datos de gráficos: ' . $e->getMessage());

            // Proporcionar estructura mínima en caso de error
            $this->datosGraficos = [
                'tendencia_mensual' => [],
                'distribucion_area' => [],
                'estado_proyectos' => [],
                'comparativa_anual' => [],
                'datos_trl' => [],
                'transferencias_realizadas' => [
                    'comercial' => 0,
                    'no_comercial' => 0,
                    'empresas_base_tecnologica' => 0
                ],
                'niveles_trl_grafico' => []
            ];

            $this->dispatch('datosCargados');
        }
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

    private function obtenerDatosTRL()
    {
        try {
            // Usar el servicio de datos para obtener información TRL real
            $trlData = $this->dashboardDataService->getNivelesTrlData();

            return collect($trlData['datos_trl'])->map(function($item) {
                return [
                    'nivel' => 'TRL ' . $item['nivel'],
                    'nombre' => $item['nombre'] ?? $item['descripcion'] ?? 'Nivel TRL ' . $item['nivel'],
                    'transferencias' => $item['transferencias_count'],
                    'nivel_numero' => $item['nivel'],
                    'categoria' => $this->getTRLCategoria($item['nivel'])
                ];
            })->toArray();

        } catch (\Exception $e) {
            Log::error('Error obteniendo datos TRL: ' . $e->getMessage());

            // Retornar array vacío en caso de error, el servicio ya maneja los defaults
            return [];
        }
    }

    private function getTRLNombre($nivel)
    {
        $nombres = [
            1 => 'Principios básicos observados',
            2 => 'Concepto tecnológico formulado',
            3 => 'Prueba de concepto analítica y experimental',
            4 => 'Validación tecnológica en laboratorio',
            5 => 'Validación tecnológica en entorno relevante',
            6 => 'Demostración tecnológica en entorno relevante',
            7 => 'Demostración de prototipo en entorno operacional',
            8 => 'Sistema completo y calificado',
            9 => 'Sistema real probado en entorno operacional'
        ];

        return $nombres[$nivel] ?? 'Nivel TRL ' . $nivel;
    }

    private function getTRLCategoria($nivel)
    {
        if ($nivel <= 3) return 'Investigación';
        if ($nivel <= 6) return 'Desarrollo';
        return 'Comercialización';
    }

    /**
     * Inicializar valores por defecto en caso de error crítico
     */
    private function inicializarValoresPorDefecto()
    {
        $this->kpisGenerales = [
            'proyectos_activos' => 0,
            'ejecucion_presupuestal' => 0,
            'cumplimiento_poi' => 0,
            'productividad_mes' => 0,
        ];

        $this->kpisPoi = [
            'total' => 0,
            'completadas' => 0,
            'en_proceso' => 0,
            'retrasadas' => 0,
        ];

        $this->kpisInnovacion = [
            'financiados' => 0,
            'indiceCalidad' => 0,
            'colaboraciones' => 0,
            'publicaciones' => 0,
            'prototipos' => 0,
            'premios' => 0,
        ];

        $this->kpisTransferencia = [
            'total_transferencias' => 0,
            'activas' => 0,
            'inactivas' => 0,
            'con_proyecto' => 0,
            'spin_offs_total' => 0,
            'spin_offs_constituidas' => 0,
            'valor_economico' => 0,
            'empleos_generados' => 0,
            'total_niveles' => 0,
            'transferencias_asociadas' => 0,
        ];

        $this->kpisPi = [
            'portafolio' => 0,
            'tasaExito' => 0,
            'valorCartera' => 0,
            'asesorias' => 0,
            'patentes_solicitadas' => 0,
            'patentes' => 0,
            'marcas' => 0,
            'derechos_autor' => 0,
        ];

        $this->datosGraficos = [
            'tendencia_mensual' => [],
            'distribucion_area' => [],
            'estado_proyectos' => [],
            'transferencias_realizadas' => [
                'comercial' => 0,
                'no_comercial' => 0,
                'empresas_base_tecnologica' => 0
            ]
        ];

        Log::info('Valores por defecto inicializados debido a error crítico');
    }

    public function render()
    {
        try {
            $areas = Area::where('activo', true)->orderBy('nombre')->get();
        } catch (\Exception $e) {
            Log::error('Error obteniendo áreas: ' . $e->getMessage());
            $areas = collect(); // Colección vacía en caso de error
        }

        return view('livewire.dashboard-gerencial', [
            'areas' => $areas,
        ]);
    }
}
