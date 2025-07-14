<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use App\Models\Proyecto;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class EquiposListado extends Component
{
    // Propiedades para el modal de gestión de integrantes
    public $showModalGestionarEquipo = false;
    public $proyectoSeleccionadoId = null;
    public $proyectoSeleccionadoTitulo = '';
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $sortField = 'titulo';
    public $sortDirection = 'asc';

    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'titulo'],
        'sortDirection' => ['except' => 'asc'],
    ];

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
        $query = Proyecto::with(['integrantes', 'escuela'])
            ->where('activo', true);

        if ($this->search) {
            $searchTerm = '%' . $this->search . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->where('titulo', 'like', $searchTerm)
                  ->orWhere('codigo', 'like', $searchTerm)
                  ->orWhere('descripcion', 'like', $searchTerm)
                  ->orWhereHas('escuela', function($q) use ($searchTerm) {
                      $q->where('nombre', 'like', $searchTerm);
                  });
            });
        }

        $proyectos = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.equipos-listado', [
            'proyectos' => $proyectos
        ]);
    }

    /**
     * Abre el modal para gestionar los integrantes de un proyecto
     */
    public function gestionarEquipo($proyectoId)
    {
        \Log::info('=== INICIO gestionarEquipo ===');
        \Log::info('ID del proyecto recibido:', ['proyectoId' => $proyectoId]);
        
        try {
            $proyecto = \App\Models\Proyecto::with('integrantes')->find($proyectoId);
            
            if ($proyecto) {
                \Log::info('✅ Proyecto encontrado en la base de datos:', [
                    'id' => $proyecto->id_proyecto, 
                    'titulo' => $proyecto->titulo,
                    'integrantes_count' => $proyecto->integrantes->count()
                ]);
                
                // Actualizar propiedades
                $this->proyectoSeleccionadoId = $proyecto->id_proyecto;
                $this->proyectoSeleccionadoTitulo = $proyecto->titulo;
                $this->showModalGestionarEquipo = true;
                
                \Log::info('📝 Propiedades actualizadas:', [
                    'proyectoSeleccionadoId' => $this->proyectoSeleccionadoId,
                    'showModalGestionarEquipo' => $this->showModalGestionarEquipo ? 'true' : 'false'
                ]);
                
                // Forzar la actualización del DOM
                \Log::info('🔄 Forzando actualización del DOM...');
                $this->dispatch('$refresh')->self();
                
                // Usar un pequeño retraso para asegurar que el DOM se haya actualizado
                \Log::info('🚀 Enviando evento mostrarModalGestionarEquipo...');
                $this->dispatch('mostrarModalGestionarEquipo');
                
                \Log::info('✅ Evento de mostrar modal enviado correctamente');
            } else {
                $errorMsg = 'No se pudo encontrar el proyecto con ID: ' . $proyectoId;
                \Log::error($errorMsg);
                
                $this->dispatch('notificar', [
                    'tipo' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => $errorMsg
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Error en gestionarEquipo:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            $this->dispatch('notificar', [
                'tipo' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al intentar gestionar el equipo.'
            ]);
        }
    }

    /**
     * Cierra el modal de gestión de integrantes
     */
    public function cerrarModalGestionarEquipo()
    {
        $this->reset(['showModalGestionarEquipo', 'proyectoSeleccionadoId', 'proyectoSeleccionadoTitulo']);
    }

    /**
     * Maneja el evento cuando se guardan los cambios en los integrantes
     */
    #[On('integrantesActualizados')]
    public function onIntegrantesActualizados()
    {
        $this->cerrarModalGestionarEquipo();
        $this->dispatch('notificar', [
            'tipo' => 'success',
            'titulo' => 'Éxito',
            'mensaje' => 'Los integrantes del proyecto se han actualizado correctamente.'
        ]);
    }
}
