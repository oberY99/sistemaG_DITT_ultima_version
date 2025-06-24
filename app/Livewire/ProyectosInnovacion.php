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

    // Propiedades para modales
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $selectedProyecto = null;

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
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
        try {
            $proyectos = Proyecto::query()
                ->with(['escuela', 'estadoProyecto', 'tipoProyecto']) 
                ->where('id_fase', 1) // Solo proyectos de innovación
                ->where('activo', true) // Solo proyectos activos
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

            return view('livewire.proyectos-innovacion', [
                'proyectos' => $proyectos,
                'escuelas' => collect([]), 
                'lineasInvestigacion' => collect([]),
                'tiposProyecto' => collect([]),
                'trls' => collect([])
            ]);

        } catch (\Exception $e) {
            \Log::error('Error en ProyectosInnovacion: ' . $e->getMessage());
            
            // En caso de error, crear paginador vacío
            $proyectosVacios = new \Illuminate\Pagination\LengthAwarePaginator(
                [],
                0,
                $this->perPage,
                1,
                ['path' => request()->url()]
            );

            return view('livewire.proyectos-innovacion', [
                'proyectos' => $proyectosVacios,
                'escuelas' => collect([]),
                'lineasInvestigacion' => collect([]),
                'tiposProyecto' => collect([]),
                'trls' => collect([])
            ]);
        }
    }

    public function verProyecto($proyectoId)
    {
        try {
            $this->selectedProyecto = Proyecto::with(['escuela', 'estadoProyecto', 'tipoProyecto'])
                ->findOrFail($proyectoId);
            
            $this->showViewModal = true;
            $this->dispatch('modal-opened'); // Disparar evento para JavaScript
            
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'No se pudo cargar el proyecto.'
            ]);
        }
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed'); // Disparar evento para JavaScript
    }

    public function editarProyecto($proyectoId)
    {
        try {
            $this->selectedProyecto = Proyecto::findOrFail($proyectoId);
            $this->showEditModal = true;
            $this->dispatch('modal-opened');
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'info',
                'mensaje' => 'Funcionalidad de edición en desarrollo'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'No se pudo cargar el proyecto para editar.'
            ]);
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
        
        $this->dispatch('mostrar-alerta', [
            'tipo' => 'info',
            'mensaje' => 'Modal de creación abierto (funcionalidad en desarrollo)'
        ]);
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->dispatch('modal-closed');
    }

    public function cerrarTodosLosModales()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showViewModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }

    // Métodos de compatibilidad
    public function verDetalles($proyectoId)
    {
        $this->verProyecto($proyectoId);
    }
}