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
        \Illuminate\Support\Facades\Log::info("=== confirmarEliminar INICIO ===");
        \Illuminate\Support\Facades\Log::info("ID del proyecto: {$proyectoId}");
        \Illuminate\Support\Facades\Log::info("Título: {$titulo}");
        \Illuminate\Support\Facades\Log::info("selectedProyecto ANTES: " . ($this->selectedProyecto ? $this->selectedProyecto->id_proyecto : 'null'));
        \Illuminate\Support\Facades\Log::info("showDeleteModal ANTES: " . ($this->showDeleteModal ? 'true' : 'false'));
        
        try {
            $this->selectedProyecto = Proyecto::where('id_proyecto', $proyectoId)->first();
            \Illuminate\Support\Facades\Log::info("Proyecto encontrado: " . ($this->selectedProyecto ? 'Sí' : 'No'));

            if (!$this->selectedProyecto) {
                $mensajeError = 'Proyecto no encontrado con ID: ' . $proyectoId;
                \Illuminate\Support\Facades\Log::error($mensajeError);
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => $mensajeError
                ]);
                return;
            }

            $this->showDeleteModal = true;
            $this->dispatch('modal-opened');
            \Illuminate\Support\Facades\Log::info("Modal abierto. showDeleteModal = true");
            \Illuminate\Support\Facades\Log::info("selectedProyecto DESPUÉS: " . $this->selectedProyecto->id_proyecto);
        } catch (\Exception $e) {
            $errorMsg = 'Error en confirmarEliminar: ' . $e->getMessage();
            \Illuminate\Support\Facades\Log::error($errorMsg);
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => $errorMsg
            ]);
        }
        \Illuminate\Support\Facades\Log::info("=== confirmarEliminar FIN ===");
    }

    public function cerrarModalEliminar()
    {
        \Illuminate\Support\Facades\Log::info("=== cerrarModalEliminar INICIO ===");
        \Illuminate\Support\Facades\Log::info("showDeleteModal ANTES: " . ($this->showDeleteModal ? 'true' : 'false'));
        \Illuminate\Support\Facades\Log::info("selectedProyecto ANTES: " . ($this->selectedProyecto ? $this->selectedProyecto->id_proyecto : 'null'));
        
        $this->showDeleteModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
        
        \Illuminate\Support\Facades\Log::info("showDeleteModal DESPUÉS: " . ($this->showDeleteModal ? 'true' : 'false'));
        \Illuminate\Support\Facades\Log::info("selectedProyecto DESPUÉS: " . ($this->selectedProyecto ? $this->selectedProyecto->id_proyecto : 'null'));
        \Illuminate\Support\Facades\Log::info("Emitiendo evento de refresco");
        
        // Forzar un pequeño retraso para asegurar que el modal se cierre completamente
        $this->dispatch('$refresh');
        \Illuminate\Support\Facades\Log::info("=== cerrarModalEliminar FIN ===");
    }

    public function eliminarProyecto()
    {
        \Illuminate\Support\Facades\Log::info("=== eliminarProyecto INICIO ===");
        \Illuminate\Support\Facades\Log::info('Proyecto seleccionado:', [
            'id' => $this->selectedProyecto?->id_proyecto,
            'titulo' => $this->selectedProyecto?->titulo
        ]);
        
        if (!$this->selectedProyecto) {
            $mensajeError = 'No hay proyecto seleccionado para eliminar';
            \Illuminate\Support\Facades\Log::error($mensajeError);
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => $mensajeError
            ]);
            return;
        }

        try {
            $tituloProyecto = $this->selectedProyecto->titulo ?? '';
            $proyectoId = $this->selectedProyecto->id_proyecto;
            
            \Illuminate\Support\Facades\Log::info("Iniciando eliminación del proyecto ID: {$proyectoId}");
            \Illuminate\Support\Facades\Log::info("Estado ANTES de cerrar modal - showDeleteModal: " . ($this->showDeleteModal ? 'true' : 'false'));
            \Illuminate\Support\Facades\Log::info("Estado ANTES de cerrar modal - selectedProyecto: " . ($this->selectedProyecto ? $this->selectedProyecto->id_proyecto : 'null'));
            
            // Cerrar el modal inmediatamente
            $this->showDeleteModal = false;
            $this->dispatch('modal-closed');
            
            \Illuminate\Support\Facades\Log::info("Modal cerrado. Actualizando estado en la base de datos...");
            
            // Desactivar el proyecto
            $actualizados = Proyecto::where('id_proyecto', $proyectoId)->update(['activo' => false]);
            \Illuminate\Support\Facades\Log::info("Registros actualizados en BD: " . $actualizados);
            
            // Mostrar mensaje de éxito
            $mensajeExito = 'Proyecto eliminado: ' . $tituloProyecto;
            \Illuminate\Support\Facades\Log::info($mensajeExito);
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => $mensajeExito
            ]);
            
            // Limpiar el estado
            $this->selectedProyecto = null;
            
            \Illuminate\Support\Facades\Log::info("Estado DESPUÉS de limpiar - selectedProyecto: " . ($this->selectedProyecto ? 'no-nulo' : 'null'));
            \Illuminate\Support\Facades\Log::info("Forzando resetPage...");
            
            // Forzar un refresco completo del componente
            $this->resetPage();
            \Illuminate\Support\Facades\Log::info("resetPage() ejecutado");
            \Illuminate\Support\Facades\Log::info("=== eliminarProyecto FIN ===");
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
                $q->where(function($subQuery) {
                    $subQuery->where('titulo', 'like', '%'.$this->search.'%')
                             ->orWhere('codigo', 'like', '%'.$this->search.'%')
                             ->orWhere('nombre_comercial', 'like', '%'.$this->search.'%');
                });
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
