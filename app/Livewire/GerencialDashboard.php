<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Proyecto;
use App\Models\Subvenciones;
use App\Models\SolicitudPi;
use App\Models\Facultad;
use App\Models\Escuela;
use Carbon\Carbon;
use App\Models\ResolucionIndecopi;
use App\Models\Informes;

class GerencialDashboard extends Component
{
    protected $listeners = ['filtersUpdated' => 'applyFilters'];
    // Propiedades para los KPIs
    public $proyectosActivos = 0;
    public $presupuestoTotal = 0;
    public $financiamientoExterno = 0;
    public $solicitudesPatente = 0;

    // KPIs Sección 2: Producción y Propiedad Intelectual
    public $patentesSolicitadasHistorico = 0;
    public $patentesConcedidasHistorico = 0;
    public $registrosSoftware = 0;
    public $derechosAutor = 0;
    public $tasaExitoPatentes = 0;
    public $publicacionesCientificas = 0;
    public $proyectosSpinOff = 0;

    // KPIs Sección 3: Impacto Financiero
    public $ejecucionPresupuestal = 0;
    public $ingresosPorLicenciamiento = 0;

    // Datos para gráficos estadisticos
    public $datosPatentesPorEstado = [];
    public $datosProyectosPorFacultad = [];

    // Propiedades para los filtros
    public $fechaInicio;
    public $fechaFin;
    public $selectedFacultad = 'all'; // 'all', 'NA', or faculty ID
    public $facultades;

    // Propiedad para controlar la pestaña activa
    public $activeTab = 'resumen';

    public function mount()
    {
        // Inicializar fechas al año actual por defecto
        $this->fechaInicio = Carbon::now()->startOfYear()->toDateString();
        $this->fechaFin = Carbon::now()->endOfYear()->toDateString();
        
        // Cargar facultades para el dropdown
        $this->facultades = Facultad::where('activo', 1)->get();
        
        // Cargar datos iniciales
        $this->loadData();
    }

    public function loadData()
    {
        $query = Proyecto::query();

        // Aplicar filtro de fechas
        if ($this->fechaInicio && $this->fechaFin) {
            $query->whereBetween('fecha_inicio', [$this->fechaInicio, $this->fechaFin]);
        }

        // Aplicar filtro de facultad
        if ($this->selectedFacultad != 'all') {
            if ($this->selectedFacultad == 'NA') {
                $query->whereNull('id_escuela');
            } else {
                $query->where(function ($q) {
                    // Condición 1: El id_escuela del proyecto pertenece a la facultad.
                    $escuelasDeFacultad = Escuela::where('id_facultad', $this->selectedFacultad)->pluck('id_escuela');
                    $q->whereIn('id_escuela', $escuelasDeFacultad);

                    // Condición 2: O, el proyecto tiene al menos un integrante cuya escuela pertenece a la facultad.
                    $q->orWhereHas('integrantes.persona.docenteEscuela.escuela', function ($subQuery) {
                        $subQuery->where('id_facultad', $this->selectedFacultad);
                    });
                });
            }
        }

        // Refinar consulta para Proyectos Activos (en estado 'En Ejecución')
        $query->whereHas('estadoProyecto', function ($q) {
            $q->where('nombre', 'En Ejecución');
        });

        // Obtener los proyectos filtrados
        $proyectos = $query->get();
        $proyectoIds = $proyectos->pluck('id_proyecto');

        // Calcular KPIs
        $this->proyectosActivos = $proyectos->count();
        $this->presupuestoTotal = $proyectos->sum('presupuesto');
        
        $this->financiamientoExterno = Subvenciones::whereIn('id_proyecto', $proyectoIds)->sum('monto_subvencion');
        
        // Solicitudes de patente: Contar solo las de tipo 'Patente' y en estado 'En Trámite'.
        $this->solicitudesPatente = SolicitudPi::whereIn('id_proyecto', $proyectoIds)
            ->where('tipo_pi', 'Patente') // Asumiendo columna 'tipo_pi'
            ->where('estado', 'En Trámite') // Asumiendo columna 'estado'
            ->count();

        // --- KPIs Históricos (Sección 2) ---
        $this->patentesSolicitadasHistorico = SolicitudPi::where('tipo_pi', 'Patente')->count();
        $this->patentesConcedidasHistorico = ResolucionIndecopi::whereHas('solicitud', function ($q) {
            $q->where('tipo_pi', 'Patente');
        })->count(); // Asumiendo relación 'solicitud' en ResolucionIndecopi
        $this->registrosSoftware = SolicitudPi::where('tipo_pi', 'Software')->count();
        $this->derechosAutor = SolicitudPi::where('tipo_pi', 'Derecho de Autor')->count();

        if ($this->patentesSolicitadasHistorico > 0) {
            $this->tasaExitoPatentes = ($this->patentesConcedidasHistorico / $this->patentesSolicitadasHistorico) * 100;
        } else {
            $this->tasaExitoPatentes = 0;
        }

        // Placeholder para KPIs pendientes
        $this->publicacionesCientificas = 0; // Se necesita el modelo Publicacion
        $this->proyectosSpinOff = 0; // Se necesita el modelo SpinOff

        // --- KPIs Sección 3: Impacto Financiero ---
        $gastoTotal = Informes::whereIn('id_proyecto', $proyectoIds)->sum('gasto');
        if ($this->presupuestoTotal > 0) {
            $this->ejecucionPresupuestal = ($gastoTotal / $this->presupuestoTotal) * 100;
        } else {
            $this->ejecucionPresupuestal = 0;
        }
        
        // Ingresos por licenciamiento (placeholder hasta que se implemente la tabla correspondiente)
        $this->ingresosPorLicenciamiento = 0;

        // Datos para gráficos estadísticos
        $this->prepararDatosGraficos($proyectoIds);
    }

    public function applyFilters($fechaInicio, $fechaFin, $selectedFacultad)
    {
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
        $this->selectedFacultad = $selectedFacultad;
        $this->loadData();
    }

    public function changeTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.gerencial-dashboard');
    }

    protected function prepararDatosGraficos($proyectoIds)
    {
        // 1. Datos para gráfico de Patentes por Estado
        $patentesEnTramite = SolicitudPi::where('tipo_pi', 'Patente')
            ->where('estado', 'En Trámite')
            ->count();
            
        $patentesConcedidas = SolicitudPi::where('tipo_pi', 'Patente')
            ->where('estado', 'Concedida')
            ->count();
            
        $this->datosPatentesPorEstado = [
            'labels' => ['En Trámite', 'Concedidas'],
            'datasets' => [[
                'label' => 'Patentes',
                'data' => [$patentesEnTramite, $patentesConcedidas],
                'backgroundColor' => ['#4e73df', '#1cc88a']
            ]]
        ];
        
        // 2. Datos para gráfico de Proyectos por Facultad
        $proyectosPorFacultad = [];
        $facultades = Facultad::where('activo', 1)->get();
        
        foreach ($facultades as $facultad) {
            // Filtrar proyectos de esta facultad usando la relación a través de escuelas e integrantes
            $cantidad = Proyecto::whereIn('id_proyecto', $proyectoIds)
                ->whereHas('integrantes.persona.docenteEscuela.escuela.facultad', function ($query) use ($facultad) {
                    $query->where('id_facultad', $facultad->id_facultad);
                })
                ->distinct()
                ->count('id_proyecto');
                
            if ($cantidad > 0) {
                $proyectosPorFacultad['labels'][] = $facultad->nombre;
                $proyectosPorFacultad['values'][] = $cantidad;
            }
        }
        
        // Agregar categoría para proyectos interdisciplinarios si existen
        $this->datosProyectosPorFacultad = $proyectosPorFacultad;
    }
}
