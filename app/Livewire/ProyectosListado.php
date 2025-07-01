<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Proyecto;

class ProyectosListado extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $selectedProyecto = null;
    public $showViewModal = false;
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showDeleteModal = false;

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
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
    }

    // === Métodos igualados a Innovación ===
    public function verProyecto($proyectoId)
    {
        try {
            $this->selectedProyecto = Proyecto::with(['escuela', 'estadoProyecto'])
                ->where('id_proyecto', $proyectoId)
                ->first();

            if (!$this->selectedProyecto) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Proyecto no encontrado con ID: ' . $proyectoId
                ]);
                return;
            }

            $this->showViewModal = true;
            $this->dispatch('modal-opened');
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar el proyecto: ' . $e->getMessage()
            ]);
        }
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }

    public function abrirModalCrear()
    {
        $this->showCreateModal = true;
        $this->dispatch('modal-opened');
    }
    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->dispatch('modal-closed');
    }

    public function editarProyecto($proyectoId)
    {
        try {
            $this->selectedProyecto = Proyecto::with(['escuela', 'estadoProyecto'])
                ->where('id_proyecto', $proyectoId)
                ->first();

            if (!$this->selectedProyecto) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Proyecto no encontrado'
                ]);
                return;
            }

            $this->showEditModal = true;
            $this->dispatch('modal-opened');
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }

    public function confirmarEliminar($proyectoId, $titulo = '')
    {
        try {
            $this->selectedProyecto = Proyecto::where('id_proyecto', $proyectoId)->first();

            if (!$this->selectedProyecto) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Proyecto no encontrado'
                ]);
                return;
            }

            $this->showDeleteModal = true;
            $this->dispatch('modal-opened');
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function cerrarModalEliminar()
    {
        $this->showDeleteModal = false;
        $this->dispatch('modal-closed');
    }

    public function eliminarProyecto()
    {
        try {
            if (!$this->selectedProyecto) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'No hay proyecto seleccionado para eliminar'
                ]);
                return;
            }
            $tituloProyecto = $this->selectedProyecto->titulo ?? '';
            // Solo desactivar
            $this->selectedProyecto->activo = false;
            $this->selectedProyecto->save();

            $this->cerrarModalEliminar();

            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Proyecto eliminado: ' . $tituloProyecto
            ]);
            $this->selectedProyecto = null;
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al eliminar: ' . $e->getMessage()
            ]);
        }
    }

    public function render()
    {
        $query = Proyecto::query()
            ->with(['escuela', 'estadoProyecto'])
            ->where('activo', true)
            ->when($this->search, function ($q) {
                $q->where('titulo', 'like', '%'.$this->search.'%')
                  ->orWhere('codigo', 'like', '%'.$this->search.'%')
                  ->orWhere('nombre_comercial', 'like', '%'.$this->search.'%');
            });

        $total = $query->count();

        $proyectos = $query
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.proyectos-listado', [
            'proyectos' => $proyectos,
            'total' => $total,
            'showViewModal' => $this->showViewModal,
            'showCreateModal' => $this->showCreateModal,
            'showEditModal' => $this->showEditModal,
            'selectedProyecto' => $this->selectedProyecto,
        ]);
    }
}
