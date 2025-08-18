<?php

namespace App\Livewire\Transferencia;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\TransferenciaTecnologica;
use App\Models\TipoTransferencia;
use App\Models\SectorAplicacion;
use App\Models\Proyecto;
use App\Models\Persona;
use App\Models\NivelTrl;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TransferenciasListado extends Component
{
    use WithPagination;

    // Propiedades de filtros
    public $buscar = '';
    public $filtroEstado = '';
    public $filtroModalidad = '';
    public $filtroTipoTransferencia = '';
    public $filtroSector = '';
    public $filtroNivelTrl = '';
    public $soloActivos = true; // Agregar esta propiedad que faltaba

    // Propiedades del modal
    public $mostrarModal = false;
    public $editando = false;
    public $transferencia_id = null;

    // KPIs - No necesitan ser públicas, se calculan en render()
    public $kpiTotal = 0;
    public $kpiActivos = 0;
    public $kpiInactivos = 0;
    public $kpiConProyecto = 0;
    public $kpiSinProyecto = 0;

    // Propiedades del formulario
    public $id_proyecto = '';
    public $id_investigador_principal = '';
    public $id_tipo_transferencia = '';
    public $id_sector_aplicacion = '';
    public $titulo = '';
    public $descripcion = '';
    public $resumen = '';
    public $objetivos = '';
    public $metodologia = '';
    public $resultados_esperados = '';
    public $impacto_esperado = '';
    public $palabras_clave = [];
    public $nivel_trl = 1;
    public $fecha_inicio = '';
    public $fecha_fin = '';
    public $presupuesto = '';
    public $estado = 'Borrador';
    public $modalidad = 'Comercial';
    public $observaciones = '';
    public $activo = true;

    // Propiedades auxiliares
    public $palabras_clave_input = '';

    // Propiedades para los selectores del formulario
    public $proyectos, $investigadores, $tiposTransferencia, $sectores, $nivelesTrl;

    protected $paginationTheme = 'bootstrap';

    protected $listeners = [
        'toggle' => 'toggleEstado',
        'transferenciasActualizadas' => '$refresh'
    ];

    protected function rules()
    {
        return [
            'id_proyecto' => 'nullable|exists:proyecto,id_proyecto', // Corregir nombre de columna
            'id_investigador_principal' => 'required|exists:persona,id_persona',
            'id_tipo_transferencia' => 'required|exists:tipos_transferencia,id_tipo',
            'id_sector_aplicacion' => 'required|exists:sectores_aplicacion,id_sector',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'resumen' => 'nullable|string|max:1000',
            'objetivos' => 'nullable|string',
            'metodologia' => 'nullable|string',
            'resultados_esperados' => 'nullable|string',
            'impacto_esperado' => 'nullable|string',
            'palabras_clave' => 'nullable|array',
            'nivel_trl' => 'required|integer|min:1|max:9',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'presupuesto' => 'nullable|numeric|min:0',
            'estado' => 'required|in:Borrador,En Evaluación,Aprobado,En Proceso,Completado,Cancelado',
            'modalidad' => 'required|in:Comercial,No Comercial,Mixta',
            'observaciones' => 'nullable|string',
            'activo' => 'boolean'
        ];
    }

    public function mount()
    {
        $this->resetearFormulario();
        $this->cargarDatosSelectores();
    }

    private function cargarDatosSelectores()
    {
        $this->proyectos = Proyecto::where('activo', true)->orderBy('nombre')->get();
        $this->investigadores = Persona::whereHas('docenteEscuela')->orderBy('apellidos')->get();
        $this->tiposTransferencia = TipoTransferencia::where('activo', true)->orderBy('nombre')->get();
        $this->sectores = SectorAplicacion::where('activo', true)->orderBy('nombre')->get();
        $this->nivelesTrl = NivelTrl::orderBy('nivel')->get();
    }

    public function render()
    {
        // Construir query base
        $query = TransferenciaTecnologica::query()
            ->with([
                'proyecto',
                'investigadorPrincipal',
                'tipoTransferencia',
                'sectorAplicacion',
                'nivelTrlActual'
            ]);

        // Aplicar filtros
        if ($this->buscar) {
            $query->where(function ($q) {
                $q->where('titulo', 'like', '%' . $this->buscar . '%')
                  ->orWhere('descripcion', 'like', '%' . $this->buscar . '%')
                  ->orWhereHas('investigadorPrincipal', function ($subQ) {
                      $subQ->where('nombres', 'like', '%' . $this->buscar . '%')
                           ->orWhere('apellidos', 'like', '%' . $this->buscar . '%');
                  });
            });
        }

        if ($this->filtroEstado) {
            $query->where('estado', $this->filtroEstado);
        }

        if ($this->filtroModalidad) {
            $query->where('modalidad', $this->filtroModalidad);
        }

        if ($this->filtroTipoTransferencia) {
            $query->where('id_tipo_transferencia', $this->filtroTipoTransferencia);
        }

        if ($this->filtroSector) {
            $query->where('id_sector_aplicacion', $this->filtroSector);
        }

        if ($this->filtroNivelTrl) {
            $query->where('nivel_trl', $this->filtroNivelTrl);
        }

        // Filtro de activos/inactivos
        if ($this->soloActivos) {
            $query->where('activo', true);
        }

        $transferencias = $query->orderBy('created_at', 'desc')->paginate(10);

        // Calcular KPIs
        $this->calcularKpis();

        return view('livewire.transferencia.transferencias-listado', [
            'transferencias' => $transferencias,
            'estadosDisponibles' => ['Borrador', 'En Evaluación', 'Aprobado', 'En Proceso', 'Completado', 'Cancelado'],
            'modalidadesDisponibles' => ['Comercial', 'No Comercial', 'Mixta'],
            'kpiTotal' => $this->kpiTotal,
            'kpiActivos' => $this->kpiActivos,
            'kpiInactivos' => $this->kpiInactivos,
            'kpiConProyecto' => $this->kpiConProyecto,
            'kpiSinProyecto' => $this->kpiSinProyecto
        ]);
    }

    private function calcularKpis()
    {
        $this->kpiTotal = TransferenciaTecnologica::count();
        $this->kpiActivos = TransferenciaTecnologica::where('activo', true)->count();
        $this->kpiInactivos = TransferenciaTecnologica::where('activo', false)->count();
        $this->kpiConProyecto = TransferenciaTecnologica::whereNotNull('id_proyecto')->count();
        $this->kpiSinProyecto = TransferenciaTecnologica::whereNull('id_proyecto')->count();
    }

    public function limpiarFiltros()
    {
        $this->reset([
            'buscar',
            'filtroEstado',
            'filtroModalidad',
            'filtroTipoTransferencia',
            'filtroSector',
            'filtroNivelTrl'
        ]);
        $this->soloActivos = true; // Mantener este como default
        $this->resetPage();
    }

    public function nuevaTransferencia()
    {
        $this->resetearFormulario();
        $this->mostrarModal = true;
    }

    public function editarTransferencia($id)
    {
        try {
            // Buscar por la clave primaria correcta
            $transferencia = TransferenciaTecnologica::where('id_transferencia', $id)->firstOrFail();
            
            $this->transferencia_id = $transferencia->id_transferencia;
            $this->id_proyecto = $transferencia->id_proyecto;
            $this->id_investigador_principal = $transferencia->id_investigador_principal;
            $this->id_tipo_transferencia = $transferencia->id_tipo_transferencia;
            $this->id_sector_aplicacion = $transferencia->id_sector_aplicacion;
            $this->titulo = $transferencia->titulo;
            $this->descripcion = $transferencia->descripcion;
            $this->resumen = $transferencia->resumen;
            $this->objetivos = $transferencia->objetivos;
            $this->metodologia = $transferencia->metodologia;
            $this->resultados_esperados = $transferencia->resultados_esperados;
            $this->impacto_esperado = $transferencia->impacto_esperado;
            $this->palabras_clave = $transferencia->palabras_clave ?? [];
            $this->palabras_clave_input = implode(', ', $this->palabras_clave);
            $this->nivel_trl = $transferencia->nivel_trl;
            $this->fecha_inicio = $transferencia->fecha_inicio?->format('Y-m-d');
            $this->fecha_fin = $transferencia->fecha_fin?->format('Y-m-d');
            $this->presupuesto = $transferencia->presupuesto;
            $this->estado = $transferencia->estado;
            $this->modalidad = $transferencia->modalidad;
            $this->observaciones = $transferencia->observaciones;
            $this->activo = $transferencia->activo;

            $this->editando = true;
            $this->mostrarModal = true;
        } catch (\Exception $e) {
            session()->flash('error', 'Error al cargar la transferencia: ' . $e->getMessage());
        }
    }

    public function guardar()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            // Procesar palabras clave
            if ($this->palabras_clave_input) {
                $this->palabras_clave = array_map('trim', explode(',', $this->palabras_clave_input));
                $this->palabras_clave = array_filter($this->palabras_clave);
            }

            $datos = [
                'id_proyecto' => $this->id_proyecto ?: null,
                'id_investigador_principal' => $this->id_investigador_principal,
                'id_tipo_transferencia' => $this->id_tipo_transferencia,
                'id_sector_aplicacion' => $this->id_sector_aplicacion,
                'titulo' => $this->titulo,
                'descripcion' => $this->descripcion,
                'resumen' => $this->resumen,
                'objetivos' => $this->objetivos,
                'metodologia' => $this->metodologia,
                'resultados_esperados' => $this->resultados_esperados,
                'impacto_esperado' => $this->impacto_esperado,
                'palabras_clave' => $this->palabras_clave,
                'nivel_trl' => $this->nivel_trl,
                'fecha_inicio' => $this->fecha_inicio,
                'fecha_fin' => $this->fecha_fin ?: null,
                'presupuesto' => $this->presupuesto ?: null,
                'estado' => $this->estado,
                'modalidad' => $this->modalidad,
                'observaciones' => $this->observaciones,
                'activo' => $this->activo
            ];

            if ($this->editando) {
                $transferencia = TransferenciaTecnologica::where('id_transferencia', $this->transferencia_id)->firstOrFail();
                $transferencia->update($datos);
                $mensaje = 'Transferencia tecnológica actualizada exitosamente.';
            } else {
                TransferenciaTecnologica::create($datos);
                $mensaje = 'Transferencia tecnológica creada exitosamente.';
            }

            DB::commit();

            $this->cerrarModal();
            session()->flash('success', $mensaje);
            $this->dispatch('transferenciasActualizadas');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Error al guardar: ' . $e->getMessage());
        }
    }

    public function confirmarEliminacion($id)
    {
        $this->dispatch('confirmar-eliminacion', [
            'id' => $id,
            'mensaje' => '¿Está seguro de que desea eliminar esta transferencia tecnológica?'
        ]);
    }

    public function toggleEstado($id)
    {
        Log::info('TransferenciasListado: toggleEstado llamado', ['id' => $id]);
        try {
            $transferencia = TransferenciaTecnologica::findOrFail($id);
            Log::info('TransferenciasListado: Transferencia encontrada', ['transferencia' => $transferencia->toArray()]);
            
            $transferencia->delete();
            Log::info('TransferenciasListado: Transferencia eliminada exitosamente');
            
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => '¡Transferencia eliminada correctamente!'
            ]);
            
            $this->dispatch('transferenciasActualizadas');
            
        } catch (\Exception $e) {
            Log::error('TransferenciasListado: Error al eliminar transferencia', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Error al eliminar: ' . $e->getMessage()
            ]);
        }
    }

    public function cerrarModal()
    {
        $this->mostrarModal = false;
        $this->resetearFormulario();
    }

    private function resetearFormulario()
    {
        $this->reset([
            'transferencia_id',
            'editando',
            'id_proyecto',
            'id_investigador_principal',
            'id_tipo_transferencia',
            'id_sector_aplicacion',
            'titulo',
            'descripcion',
            'resumen',
            'objetivos',
            'metodologia',
            'resultados_esperados',
            'impacto_esperado',
            'palabras_clave',
            'palabras_clave_input',
            'nivel_trl',
            'fecha_inicio',
            'fecha_fin',
            'presupuesto',
            'observaciones'
        ]);

        $this->estado = 'Borrador';
        $this->modalidad = 'Comercial';
        $this->nivel_trl = 1;
        $this->activo = true;
    }

    // Métodos para resetear paginación cuando cambian los filtros
    public function updatingBuscar()
    {
        $this->resetPage();
    }

    public function updatingFiltroEstado()
    {
        $this->resetPage();
    }

    public function updatingFiltroModalidad()
    {
        $this->resetPage();
    }

    public function updatingFiltroTipoTransferencia()
    {
        $this->resetPage();
    }

    public function updatingFiltroSector()
    {
        $this->resetPage();
    }

    public function updatingFiltroNivelTrl()
    {
        $this->resetPage();
    }

    public function updatingSoloActivos()
    {
        $this->resetPage();
    }
}