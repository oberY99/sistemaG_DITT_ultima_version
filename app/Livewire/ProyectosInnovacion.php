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
    public $showDeleteModal = false; // ✅ AGREGAR ESTA VARIABLE QUE FALTABA
    public $selectedProyecto = null;

    protected $paginationTheme = 'bootstrap';

    // ✅ AGREGAR MÉTODOS DISPONIBLES PARA DEBUG
    public function getListeners()
    {
        return [
            'refreshComponent' => '$refresh',
        ];
    }

    public function mount()
    {
        // Debug: verificar que el componente se carga
        logger('ProyectosInnovacion mounted successfully');
    }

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
        try {
            $proyectos = Proyecto::query()
                ->with(['escuela', 'estadoProyecto'])
                ->where('activo', true) // Proyectos activos primero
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

            logger('Proyectos cargados: ' . $proyectos->count());
            
            return view('livewire.proyectos-innovacion', compact('proyectos'));
        } catch (\Exception $e) {
            logger('Error en render: ' . $e->getMessage());
            
            // Retornar vista con datos vacíos en caso de error
            $proyectos = new \Illuminate\Pagination\LengthAwarePaginator([], 0, $this->perPage);
            return view('livewire.proyectos-innovacion', compact('proyectos'));
        }
    }

    // ✅ MÉTODO PRINCIPAL: verProyecto
    public function verProyecto($proyectoId)
    {
        logger('verProyecto called with ID: ' . $proyectoId);
        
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
            
            logger('Proyecto cargado exitosamente: ' . $this->selectedProyecto->titulo);
            
        } catch (\Exception $e) {
            logger('Error en verProyecto: ' . $e->getMessage());
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar el proyecto: ' . $e->getMessage()
            ]);
        }
    }

    // ✅ MÉTODO: editarProyecto
    public function editarProyecto($proyectoId = null)
    {
        logger('editarProyecto called with ID: ' . $proyectoId);
        
        if (!$proyectoId) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'ID de proyecto no válido'
            ]);
            return;
        }

        try {
            $this->selectedProyecto = Proyecto::where('id_proyecto', $proyectoId)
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
            logger('Error en editarProyecto: ' . $e->getMessage());
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    // ✅ NUEVO MÉTODO: confirmarEliminar
    public function confirmarEliminar($proyectoId, $titulo = '')
    {
        logger('confirmarEliminar called with ID: ' . $proyectoId);
        
        try {
            $this->selectedProyecto = Proyecto::where('id_proyecto', $proyectoId)
                ->first();
            
            if (!$this->selectedProyecto) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Proyecto no encontrado'
                ]);
                return;
            }
            
            $this->showDeleteModal = true;
            $this->dispatch('modal-opened');
            
            logger('Modal de confirmación abierto para: ' . $this->selectedProyecto->titulo);
            
        } catch (\Exception $e) {
            logger('Error en confirmarEliminar: ' . $e->getMessage());
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    // ✅ MÉTODO MODIFICADO: eliminarProyecto (sin parámetros)
    public function eliminarProyecto()
    {
        logger('eliminarProyecto called');
        
        try {
            if (!$this->selectedProyecto) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'No hay proyecto seleccionado para eliminar'
                ]);
                return;
            }
            
            $tituloProyecto = $this->selectedProyecto->titulo;
            
            // Desactivar en lugar de eliminar
            $this->selectedProyecto->activo = false;
            $this->selectedProyecto->save();
            
            // Cerrar modal primero
            $this->cerrarModalEliminar();
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Proyecto eliminado: ' . $tituloProyecto
            ]);
            
            logger('Proyecto eliminado exitosamente: ' . $tituloProyecto);
            
        } catch (\Exception $e) {
            logger('Error en eliminarProyecto: ' . $e->getMessage());
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al eliminar: ' . $e->getMessage()
            ]);
        }
    }

    // ✅ MÉTODOS DE MODALES
    public function abrirModalCrear()
    {
        logger('abrirModalCrear called');
        $this->showCreateModal = true;
        $this->selectedProyecto = null;
        $this->dispatch('modal-opened');
    }

    public function cerrarModalVer()
    {
        logger('cerrarModalVer called');
        $this->showViewModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }

    public function cerrarModalCrear()
    {
        logger('cerrarModalCrear called');
        $this->showCreateModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }

    public function cerrarModalEditar()
    {
        logger('cerrarModalEditar called');
        $this->showEditModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }

    // ✅ NUEVO MÉTODO: cerrarModalEliminar
    public function cerrarModalEliminar()
    {
        logger('cerrarModalEliminar called');
        $this->showDeleteModal = false;
        $this->selectedProyecto = null;
        $this->dispatch('modal-closed');
    }

    public function limpiarBusqueda()
    {
        $this->search = '';
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    // ✅ MÉTODO DE PRUEBA
    public function testMethod()
    {
        logger('testMethod called - Component is working!');
        
        $this->dispatch('mostrar-alerta', [
            'tipo' => 'success',
            'mensaje' => 'Componente funcionando correctamente!'
        ]);
    }

    // ✅ VERIFICAR QUE LOS MÉTODOS ESTÉN DISPONIBLES
    public function getMethods()
    {
        $reflection = new \ReflectionClass($this);
        $methods = [];
        
        foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
            if ($method->class === static::class && !str_starts_with($method->name, '__')) {
                $methods[] = $method->name;
            }
        }
        
        logger('Métodos disponibles: ' . implode(', ', $methods));
        
        return $methods;
    }
}