<?php

namespace App\Livewire;

use App\Models\Proyecto;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class EquiposListado extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $sortField = 'titulo';
    public $sortDirection = 'asc';

    public $showModalGestionarEquipo = false;
    public $showEditModal = false;
    public $selectedProyecto = null;

    public $proyectoSeleccionadoId = null;
    public $proyectoSeleccionadoTitulo = '';

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'titulo'],
        'sortDirection' => ['except' => 'asc'],

    ];

    protected $listeners = ['integrantesActualizados' => 'onIntegrantesActualizados' ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function limpiarBusqueda()
    {
        $this->reset('search');
        $this->resetPage();
        $this->dispatch('search-cleared');
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortField = $field;
    }

    public function render()
    {
        $query = Proyecto::query()
            ->where('activo', true)
            ->with(['integrantes', 'escuela'])
            ->when($this->search, function ($q) {
                $searchTerm = '%' . $this->search . '%';
                $q->where(function ($subQuery) use ($searchTerm) {
                    $subQuery->where('titulo', 'like', $searchTerm)
                        ->orWhere('codigo', 'like', $searchTerm)
                        ->orWhere('descripcion', 'like', $searchTerm)
                        ->orWhereHas('escuela', function ($escuelaQuery) use ($searchTerm) {
                            $escuelaQuery->where('nombre', 'like', $searchTerm);
                        })
                        ->orWhereHas('integrantes', function ($integranteQuery) use ($searchTerm) {
                            $integranteQuery->where('nombre', 'like', $searchTerm);
                        });
                });
            });

        $proyectos = $query
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.equipos-listado', [
            'titulo' => 'Gestión de Equipos de Proyectos',
            'proyectos' => $proyectos,
            'total' => $proyectos->total(),
            'showModalGestionarEquipo' => $this->showModalGestionarEquipo,
            'showEditModal' => $this->showEditModal,
            'selectedProyecto' => $this->selectedProyecto,
            'proyectoSeleccionadoId' => $this->proyectoSeleccionadoId,
            'proyectoSeleccionadoTitulo' => $this->proyectoSeleccionadoTitulo,
        ]);
    }

    public function gestionarEquipo($proyectoId)
    {
        Log::info("Gestionando equipo para el proyecto ID: {$proyectoId}");
        $proyecto = Proyecto::find($proyectoId);
        if ($proyecto) {
            $this->reset(['showModalGestionarEquipo', 'proyectoSeleccionadoId', 'proyectoSeleccionadoTitulo']);
            $this->proyectoSeleccionadoId = $proyecto->id_proyecto;
            $this->proyectoSeleccionadoTitulo = $proyecto->titulo;
            $this->showModalGestionarEquipo = true;
            $this->dispatch('mostrarModalGestionarEquipo');
        } else {
            Log::error("Proyecto no encontrado con ID: {$proyectoId}");
        }
    }

    public function cerrarModalGestionarEquipo()
    {
        $this->reset(['showModalGestionarEquipo', 'proyectoSeleccionadoId', 'proyectoSeleccionadoTitulo']);
    }

    public function abrirModalEditar($proyectoId)
    {
        $this->selectedProyecto = Proyecto::find($proyectoId);
        $this->showEditModal = true;
        $this->dispatch('modal-opened');
    }

    public function cerrarModalEditar()
    {
        $this->reset('showEditModal', 'selectedProyecto');
        $this->dispatch('modal-closed');
    }

    public function onIntegrantesActualizados()
    {
        $this->cerrarModalGestionarEquipo();
        $this->dispatch('notificar', [
            'tipo' => 'success',
            'titulo' => 'Éxito',
            'mensaje' => 'Integrantes actualizados correctamente.'
        ]);
    }
}

