<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Proyecto;
use Illuminate\Database\Eloquent\Builder;

class ProyectosInnovacion extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    
    // Propiedades para modales
    public $showViewModal = false;
    public $showEditModal = false;
    public $showCreateModal = false;
    public $selectedProyecto = null;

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

    public function render()
    {
        $proyectos = Proyecto::query()
            ->with(['escuela', 'estadoProyecto']) // Cargar relaciones
            ->innovacion() // Usar el scope del modelo (maneja id_fase automáticamente)
            ->activos() // Solo proyectos activos
            ->when($this->search, function (Builder $query) {
                $query->buscar($this->search); // Usar el scope buscar del modelo
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.proyectos-innovacion', compact('proyectos'));
    }

    // MÉTODO CORREGIDO: verProyecto - usando id_proyecto
    public function verProyecto($proyectoId)
    {
        try {
            $this->selectedProyecto = Proyecto::with(['escuela', 'estadoProyecto'])
                ->where('id_proyecto', $proyectoId) // ✅ USAR LA PRIMARY KEY CORRECTA
                ->firstOrFail();
            $this->showViewModal = true;
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Proyecto cargado correctamente'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar el proyecto: ' . $e->getMessage()
            ]);
        }
    }

    // MÉTODO CORREGIDO: editarProyecto - usando id_proyecto
    public function editarProyecto($proyectoId = null)
    {
        if (!$proyectoId) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'ID de proyecto no válido'
            ]);
            return;
        }

        try {
            $this->selectedProyecto = Proyecto::where('id_proyecto', $proyectoId) // ✅ USAR LA PRIMARY KEY CORRECTA
                ->firstOrFail();
            $this->showEditModal = true;
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Modo edición activado'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Proyecto no encontrado: ' . $e->getMessage()
            ]);
        }
    }

    // MÉTODO CORREGIDO: eliminarProyecto - usando id_proyecto
    public function eliminarProyecto($proyectoId)
    {
        try {
            $proyecto = Proyecto::where('id_proyecto', $proyectoId) // ✅ USAR LA PRIMARY KEY CORRECTA
                ->firstOrFail();
            
            // Verificar si puede eliminarse usando el método del modelo
            if (!$proyecto->puedeEliminarse()) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'No se puede eliminar este proyecto porque tiene datos relacionados'
                ]);
                return;
            }
            
            // Cambiar estado en lugar de eliminar físicamente (recomendado)
            $proyecto->activo = false;
            $proyecto->save();
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Proyecto desactivado correctamente'
            ]);
            
            // Refrescar la vista
            $this->render();
            
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al eliminar el proyecto: ' . $e->getMessage()
            ]);
        }
    }

    // Métodos para manejar modales
    public function abrirModalCrear()
    {
        $this->showCreateModal = true;
        $this->selectedProyecto = null;
        $this->dispatch('modal-opened');
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }

    // Método para refrescar la lista
    public function refreshProyectos()
    {
        $this->resetPage();
        $this->render();
    }

    // ✅ MÉTODOS ADICIONALES ÚTILES

    /**
     * Cambiar estado del proyecto (activar/desactivar)
     */
    public function cambiarEstadoProyecto($proyectoId)
    {
        try {
            $proyecto = Proyecto::where('id_proyecto', $proyectoId)->firstOrFail();
            $proyecto->activo = !$proyecto->activo;
            $proyecto->save();
            
            $estado = $proyecto->activo ? 'activado' : 'desactivado';
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => "Proyecto {$estado} correctamente"
            ]);
            
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cambiar estado: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Limpiar búsqueda
     */
    public function limpiarBusqueda()
    {
        $this->search = '';
        $this->resetPage();
    }

    /**
     * Cambiar número de elementos por página
     */
    public function updatedPerPage()
    {
        $this->resetPage();
    }

    /**
     * Obtener estadísticas para mostrar en la vista
     */
    public function getEstadisticasProperty()
    {
        try {
            return [
                'total' => Proyecto::innovacion()->activos()->count(),
                'esta_semana' => Proyecto::innovacion()->activos()
                    ->where('created_at', '>=', now()->subDays(7))->count(),
                'completados' => Proyecto::innovacion()->activos()
                    ->whereHas('estadoProyecto', function($q) {
                        $q->where('nombre', 'like', '%completado%');
                    })->count(),
            ];
        } catch (\Exception $e) {
            return [
                'total' => 0,
                'esta_semana' => 0,
                'completados' => 0,
            ];
        }
    }
}