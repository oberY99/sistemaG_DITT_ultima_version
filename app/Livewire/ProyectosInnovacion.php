<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Proyecto;
use Illuminate\Database\Eloquent\Builder;

class ProyectosInnovacion extends Component
{
    use WithPagination;

    // Propiedades de búsqueda y filtrado
    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    // Propiedades para modales (reintroducidas)
    public $showViewModal = false;
    public $showEditModal = false;
    public $showCreateModal = false;
    public $selectedProyecto = null;

    protected $paginationTheme = 'bootstrap';

    protected $listeners = [
        'mostrarDetallesProyecto' => 'verDetalles',
        'editarProyecto' => 'editarProyecto',
        'eliminarProyecto' => 'eliminarProyecto'
    ];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortField = $field;
        $this->resetPage();
    }

    public function render()
    {
        $proyectos = Proyecto::query()
            ->where('id_fase', 1) // Solo proyectos de innovación
            ->when($this->search, function (Builder $query) {
                $query->where(function ($q) {
                    $q->where('titulo', 'like', '%' . $this->search . '%')
                      ->orWhere('codigo', 'like', '%' . $this->search . '%')
                      ->orWhere('nombre_comercial', 'like', '%' . $this->search . '%')
                      ->orWhere('descripcion', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.proyectos-innovacion', compact('proyectos'));
    }

    public function verDetalles($proyectoId)
    {
        try {
            $this->selectedProyecto = Proyecto::findOrFail($proyectoId);
            $this->showViewModal = true;
            $this->dispatch('modal-opened');
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', ['tipo' => 'error', 'mensaje' => 'No se pudo cargar el proyecto.']);
        }
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }

    public function editarProyecto($proyectoId)
    {
        try {
            $this->selectedProyecto = Proyecto::findOrFail($proyectoId);
            $this->showEditModal = true;
            $this->dispatch('modal-opened');
            $this->dispatch('mostrar-alerta', ['tipo' => 'info', 'mensaje' => 'Funcionalidad de edición en desarrollo']);
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', ['tipo' => 'error', 'mensaje' => 'No se pudo cargar el proyecto para editar.']);
        }
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }

    public function abrirModalCrear()
    {
        $this->showCreateModal = true;
        $this->dispatch('modal-opened');
        $this->dispatch('mostrar-alerta', ['tipo' => 'info', 'mensaje' => 'Modal de creación abierto (funcionalidad en desarrollo)']);
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->dispatch('modal-closed');
    }

    public function eliminarProyecto($proyectoId)
    {
        try {
            $proyecto = Proyecto::findOrFail($proyectoId);
            $proyecto->delete();
            $this->dispatch('proyecto-eliminado', ['mensaje' => 'Proyecto eliminado correctamente']);
            $this->resetPage();
        } catch (\Exception $e) {
            $this->dispatch('error', 'No se pudo eliminar el proyecto.');
        }
    }

    public function cerrarTodosLosModales()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showViewModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }
}