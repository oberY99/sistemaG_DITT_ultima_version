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

    // Propiedades del modal
    public $mostrarModal = false;
    public $editando = false;
    public $transferencia_id = null;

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
        'confirmarEliminacion' => 'eliminar',
        'transferenciasActualizadas' => '$refresh'
    ];

    public function mount()
    {
        $this->resetearFormulario();
        $this->proyectos = Proyecto::where('activo', true)->orderBy('nombre')->get();
        $this->investigadores = Persona::whereHas('docenteEscuela')->orderBy('apellidos')->get();
        $this->tiposTransferencia = TipoTransferencia::where('activo', true)->orderBy('nombre')->get();
        $this->sectores = SectorAplicacion::where('activo', true)->orderBy('nombre')->get();
        $this->nivelesTrl = NivelTrl::orderBy('nivel')->get();
    }

    public function render()
    {
        $transferencias = TransferenciaTecnologica::query()
            ->with([
                'proyecto',
                'investigadorPrincipal',
                'tipoTransferencia',
                'sectorAplicacion',
                'nivelTrlActual'
            ])
            ->when($this->buscar, function ($query) {
                $query->where(function ($q) {
                    $q->where('titulo', 'like', '%' . $this->buscar . '%')
                      ->orWhere('descripcion', 'like', '%' . $this->buscar . '%')
                      ->orWhereHas('investigadorPrincipal', function ($subQ) {
                          $subQ->where('nombres', 'like', '%' . $this->buscar . '%')
                               ->orWhere('apellidos', 'like', '%' . $this->buscar . '%');
                      });
                });
            })
            ->when($this->filtroEstado, function ($query) {
                $query->where('estado', $this->filtroEstado);
            })
            ->when($this->filtroModalidad, function ($query) {
                $query->where('modalidad', $this->filtroModalidad);
            })
            ->when($this->filtroTipoTransferencia, function ($query) {
                $query->where('id_tipo_transferencia', $this->filtroTipoTransferencia);
            })
            ->when($this->filtroSector, function ($query) {
                $query->where('id_sector_aplicacion', $this->filtroSector);
            })
            ->when($this->filtroNivelTrl, function ($query) {
                $query->where('nivel_trl', $this->filtroNivelTrl);
            })
            ->activos()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.transferencia.transferencias-listado', [
            'transferencias' => $transferencias,
            'estadosDisponibles' => ['Borrador', 'En Evaluación', 'Aprobado', 'En Proceso', 'Completado', 'Cancelado'],
            'modalidadesDisponibles' => ['Comercial', 'No Comercial', 'Mixta']
        ]);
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
            $transferencia = TransferenciaTecnologica::findOrFail($id);
            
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
                $transferencia = TransferenciaTecnologica::findOrFail($this->transferencia_id);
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

    public function eliminar($id)
    {
        try {
            DB::beginTransaction();

            $transferencia = TransferenciaTecnologica::findOrFail($id);
            $transferencia->update(['activo' => false]);

            DB::commit();

            session()->flash('success', 'Transferencia tecnológica eliminada exitosamente.');
            $this->dispatch('transferenciasActualizadas');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Error al eliminar: ' . $e->getMessage());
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
}
