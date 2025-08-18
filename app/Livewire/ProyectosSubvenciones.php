<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Subvenciones;
use App\Models\Proyecto;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ProyectosSubvenciones extends Component
{
    use WithPagination;

    // Propiedades públicas para filtros y búsqueda - CORREGIDO
    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'desc';
    public $filtroEstado = '';
    public $filtroEntidad = '';
    
    // ✅ NUEVAS PROPIEDADES AGREGADAS
    public $filtroMontoMin = '';
    public $filtroMontoMax = '';
    public $soloActivas = false;

    // Propiedades del formulario
    public $codigo_subvencion;
    public $nombre_subvencion;
    public $entidad_financiadora;
    public $monto_subvencion;
    public $id_proyecto_selected;
    public $estado_subvencion = 'Activo';
    public $fecha_inicio_subvencion;
    public $fecha_fin_subvencion;
    public $observaciones;

    // Estados de modales
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;

    // Subvención seleccionada
    public $selectedSubvencion;
    public $subvencionEditandoId = null;

    // Estados disponibles
    public $estadosSubvencion = [
        'Activo' => 'Activo',
        'Finalizado' => 'Finalizado',
        'Suspendido' => 'Suspendido',
        'Cancelado' => 'Cancelado'
    ];

    // Entidades financiadoras disponibles
    public $entidadesFinanciadoras = [
        'UNHEVAL-DITT' => 'UNHEVAL-DITT',
        'Otros' => 'Otros'
    ];

    protected $paginationTheme = 'bootstrap';

    // Reglas de validación actualizadas
    protected $rules = [
        'nombre_subvencion' => 'required|string|max:255',
        'entidad_financiadora' => 'required|in:UNHEVAL-DITT,Otros',
        'monto_subvencion' => 'required|numeric|min:0',
        'estado_subvencion' => 'required|in:Activo,Finalizado,Suspendido,Cancelado',
        'fecha_inicio_subvencion' => 'required|date',
        'fecha_fin_subvencion' => 'nullable|date|after_or_equal:fecha_inicio_subvencion',
        'observaciones' => 'nullable|string|max:1000',
        'id_proyecto_selected' => 'nullable|exists:proyecto,id_proyecto'
    ];

    protected $messages = [
        'nombre_subvencion.required' => 'El nombre de la subvención es obligatorio.',
        'entidad_financiadora.required' => 'La entidad financiadora es obligatoria.',
        'entidad_financiadora.in' => 'La entidad financiadora debe ser UNHEVAL-DITT u Otros.',
        'monto_subvencion.required' => 'El monto es obligatorio.',
        'monto_subvencion.numeric' => 'El monto debe ser un número.',
        'monto_subvencion.min' => 'El monto no puede ser negativo.',
        'estado_subvencion.required' => 'Debe seleccionar un estado.',
        'fecha_inicio_subvencion.required' => 'La fecha de inicio es obligatoria.',
        'fecha_fin_subvencion.after_or_equal' => 'La fecha de fin debe ser posterior o igual a la fecha de inicio.',
    ];

    // Listeners para actualizar la paginación
    protected $listeners = [
        'refreshComponent' => '$refresh'
    ];

    public function mount()
    {
        $this->generarCodigoSubvencion();
    }

    // ✅ MÉTODOS UPDATING CORREGIDOS Y AMPLIADOS
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedFiltroEstado()
    {
        $this->resetPage();
        $this->dispatch('filtroAplicado', ['tipo' => 'estado', 'valor' => $this->filtroEstado]);
    }

    public function updatedFiltroEntidad()
    {
        $this->resetPage();
        $this->dispatch('filtroAplicado', ['tipo' => 'entidad', 'valor' => $this->filtroEntidad]);
    }

    // ✅ NUEVOS MÉTODOS PARA LOS FILTROS AGREGADOS
    public function updatedFiltroMontoMin()
    {
        $this->resetPage();
        $this->dispatch('filtroAplicado', ['tipo' => 'montoMin', 'valor' => $this->filtroMontoMin]);
    }

    public function updatedFiltroMontoMax()
    {
        $this->resetPage();
        $this->dispatch('filtroAplicado', ['tipo' => 'montoMax', 'valor' => $this->filtroMontoMax]);
    }

    public function updatedSoloActivas()
    {
        if ($this->soloActivas) {
            $this->filtroEstado = 'Activo';
        } else {
            $this->filtroEstado = '';
        }
        $this->resetPage();
        $this->dispatch('filtroAplicado', ['tipo' => 'soloActivas', 'valor' => $this->soloActivas]);
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    // ✅ MÉTODO LIMPIAR FILTROS AMPLIADO
    public function limpiarFiltros()
    {
        $this->filtroEstado = '';
        $this->filtroEntidad = '';
        $this->filtroMontoMin = '';
        $this->filtroMontoMax = '';
        $this->soloActivas = false;
        $this->resetPage();
        
        // Emitir evento para JavaScript
        $this->dispatch('filtrosLimpiados');
    }

    public function limpiarBusqueda()
    {
        $this->search = '';
        $this->limpiarFiltros();
    }

    public function generarCodigoSubvencion()
    {
        $this->codigo_subvencion = Subvenciones::generarCodigo();
    }

    // ========== MÉTODOS DE MODALES ==========

    public function abrirModalCrear()
    {
        $this->resetForm();
        $this->generarCodigoSubvencion();
        $this->showCreateModal = true;
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->resetForm();
        $this->resetErrorBag();
    }

    public function abrirModalEditar($id)
    {
        $this->selectedSubvencion = Subvenciones::find($id);
        
        if ($this->selectedSubvencion) {
            $this->subvencionEditandoId = $id;
            $this->codigo_subvencion = $this->selectedSubvencion->codigo_subvencion;
            $this->nombre_subvencion = $this->selectedSubvencion->nombre_subvencion;
            $this->entidad_financiadora = $this->selectedSubvencion->entidad_financiadora;
            $this->monto_subvencion = $this->selectedSubvencion->monto_subvencion;
            $this->id_proyecto_selected = $this->selectedSubvencion->id_proyecto;
            $this->estado_subvencion = $this->selectedSubvencion->estado_subvencion;
            
            // CORRECCIÓN: Formatear fechas correctamente para input type="date"
            $this->fecha_inicio_subvencion = $this->selectedSubvencion->fecha_inicio_subvencion 
                ? Carbon::parse($this->selectedSubvencion->fecha_inicio_subvencion)->format('Y-m-d') 
                : '';
                
            $this->fecha_fin_subvencion = $this->selectedSubvencion->fecha_fin_subvencion 
                ? Carbon::parse($this->selectedSubvencion->fecha_fin_subvencion)->format('Y-m-d') 
                : '';
            
            $this->observaciones = $this->selectedSubvencion->observaciones;
            
            $this->showEditModal = true;
        }
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->resetForm();
        $this->resetErrorBag();
    }

    public function verSubvencion($id)
    {
        $this->selectedSubvencion = Subvenciones::find($id);
        if ($this->selectedSubvencion) {
            $this->showViewModal = true;
        }
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedSubvencion = null;
    }

    public function confirmarEliminar($id)
    {
        $this->selectedSubvencion = Subvenciones::find($id);
        if ($this->selectedSubvencion) {
            $this->showDeleteModal = true;
        }
    }

    public function cerrarModalEliminar()
    {
        $this->showDeleteModal = false;
        $this->selectedSubvencion = null;
    }

    // ========== MÉTODOS CRUD ==========

    public function guardarSubvencion()
    {
        $this->validate();

        try {
            // Check if id_proyecto is already associated with another subvención
            if ($this->id_proyecto_selected) {
                $existingSubvencion = Subvenciones::where('id_proyecto', $this->id_proyecto_selected)->first();
                if ($existingSubvencion) {
                    session()->flash('error', 'El proyecto seleccionado ya está asociado a otra subvención.');
                    return;
                }
            }

            Subvenciones::create([
                'codigo_subvencion' => $this->codigo_subvencion,
                'nombre_subvencion' => $this->nombre_subvencion,
                'entidad_financiadora' => $this->entidad_financiadora,
                'monto_subvencion' => $this->monto_subvencion,
                'id_proyecto' => $this->id_proyecto_selected ?: null,
                'estado_subvencion' => $this->estado_subvencion,
                'fecha_inicio_subvencion' => $this->fecha_inicio_subvencion,
                'fecha_fin_subvencion' => $this->fecha_fin_subvencion ?: null,
                'observaciones' => $this->observaciones,
            ]);

            Log::info('Subvención creada:', [
                'codigo' => $this->codigo_subvencion,
                'nombre' => $this->nombre_subvencion
            ]);

            session()->flash('message', 'Subvención creada exitosamente.');
            $this->cerrarModalCrear();
            $this->dispatch('refreshComponent');
        } catch (\Exception $e) {
            Log::error('Error al crear subvención: ' . $e->getMessage());
            session()->flash('error', 'Error al crear la subvención: ' . $e->getMessage());
        }
    }

    public function actualizarSubvencion()
    {
        $this->validate([
            'nombre_subvencion' => 'required|string|max:255',
            'entidad_financiadora' => 'required|in:UNHEVAL-DITT,Otros',
            'monto_subvencion' => 'required|numeric|min:0',
            'estado_subvencion' => 'required|in:Activo,Finalizado,Suspendido,Cancelado',
            'fecha_inicio_subvencion' => 'required|date',
            'fecha_fin_subvencion' => 'nullable|date|after_or_equal:fecha_inicio_subvencion',
            'observaciones' => 'nullable|string|max:1000',
            'id_proyecto_selected' => 'nullable|exists:proyecto,id_proyecto'
        ]);

        try {
            // CORRECCIÓN: Verificar si el proyecto ya está asociado a otra subvención (excluyendo la actual)
            if ($this->id_proyecto_selected) {
                $existingSubvencion = Subvenciones::where('id_proyecto', $this->id_proyecto_selected)
                    ->where('id', '!=', $this->selectedSubvencion->id) // Excluir la subvención actual
                    ->first();
                    
                if ($existingSubvencion) {
                    session()->flash('error', 'El proyecto seleccionado ya está asociado a otra subvención.');
                    return;
                }
            }

            $this->selectedSubvencion->update([
                'nombre_subvencion' => $this->nombre_subvencion,
                'entidad_financiadora' => $this->entidad_financiadora,
                'monto_subvencion' => $this->monto_subvencion,
                'id_proyecto' => $this->id_proyecto_selected ?: null,
                'estado_subvencion' => $this->estado_subvencion,
                'fecha_inicio_subvencion' => $this->fecha_inicio_subvencion,
                'fecha_fin_subvencion' => $this->fecha_fin_subvencion ?: null,
                'observaciones' => $this->observaciones,
            ]);

            Log::info('Subvención actualizada:', [
                'id' => $this->selectedSubvencion->id,
                'codigo' => $this->selectedSubvencion->codigo_subvencion
            ]);

            session()->flash('message', 'Subvención actualizada exitosamente.');
            $this->cerrarModalEditar();
            $this->dispatch('refreshComponent');
        } catch (\Exception $e) {
            Log::error('Error al actualizar subvención: ' . $e->getMessage());
            session()->flash('error', 'Error al actualizar la subvención: ' . $e->getMessage());
        }
    }

    public function eliminarSubvencion()
    {
        try {
            $codigo = $this->selectedSubvencion->codigo_subvencion;
            $this->selectedSubvencion->delete();
            
            Log::info('Subvención eliminada:', ['codigo' => $codigo]);
            
            session()->flash('message', 'Subvención eliminada exitosamente.');
            $this->cerrarModalEliminar();
            $this->dispatch('refreshComponent');
        } catch (\Exception $e) {
            Log::error('Error al eliminar subvención: ' . $e->getMessage());
            session()->flash('error', 'Error al eliminar la subvención: ' . $e->getMessage());
        }
    }

    // ========== MÉTODOS AUXILIARES ==========

    public function seleccionarProyecto()
    {
        // Método para manejar cambios en la selección del proyecto
    }

    private function resetForm()
    {
        $this->codigo_subvencion = '';
        $this->nombre_subvencion = '';
        $this->entidad_financiadora = '';
        $this->monto_subvencion = '';
        $this->id_proyecto_selected = '';
        $this->estado_subvencion = 'Activo';
        $this->fecha_inicio_subvencion = '';
        $this->fecha_fin_subvencion = '';
        $this->observaciones = '';
        $this->selectedSubvencion = null;
        $this->subvencionEditandoId = null;
    }

    public function obtenerProyectosDisponibles()
    {
        try {
            return Proyecto::select('id_proyecto', 'codigo', 'titulo')
                ->where('id_fase', 1) // Solo proyectos en fase 1
                ->orderBy('codigo')
                ->get();
        } catch (\Exception $e) {
            Log::error('Error al obtener proyectos: ' . $e->getMessage());
            return collect(); // Retorna colección vacía en caso de error
        }
    }

    // ✅ MÉTODO RENDER COMPLETAMENTE CORREGIDO
    public function render()
    {
        $query = Subvenciones::with(['proyecto' => function($q) {
            $q->select('id_proyecto', 'codigo', 'titulo');
        }]);

        // Aplicar filtros de búsqueda
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('codigo_subvencion', 'like', '%' . $this->search . '%')
                  ->orWhere('nombre_subvencion', 'like', '%' . $this->search . '%')
                  ->orWhere('entidad_financiadora', 'like', '%' . $this->search . '%');
            });
        }

        // ✅ FILTRO "SOLO ACTIVAS" - CORREGIDO
        if ($this->soloActivas) {
            $query->where('estado_subvencion', 'Activo');
        } elseif ($this->filtroEstado) {
            // Solo aplicar filtro de estado si "Solo activas" no está marcado
            $query->where('estado_subvencion', $this->filtroEstado);
        }

        // Aplicar filtro de entidad
        if ($this->filtroEntidad) {
            $query->where('entidad_financiadora', 'like', '%' . $this->filtroEntidad . '%');
        }

        // ✅ NUEVOS FILTROS DE MONTO AGREGADOS
        if ($this->filtroMontoMin !== '' && $this->filtroMontoMin !== null) {
            $query->where('monto_subvencion', '>=', $this->filtroMontoMin);
        }

        if ($this->filtroMontoMax !== '' && $this->filtroMontoMax !== null) {
            $query->where('monto_subvencion', '<=', $this->filtroMontoMax);
        }

        // Aplicar ordenamiento
        $query->orderBy($this->sortField, $this->sortDirection);

        $subvenciones = $query->paginate(10);

        return view('livewire.proyectos-subvenciones', [
            'subvenciones' => $subvenciones,
            'proyectosDisponibles' => $this->obtenerProyectosDisponibles(),
        ]);
    }
}