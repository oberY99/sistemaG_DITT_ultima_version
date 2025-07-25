<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Log;
use App\Models\Persona;

class PersonasListado extends Component
{
    public $showDeletePermanentModal = false;
    public $personaIdEliminarPermanentemente = null;
    public $showWizardAdministrativoModal = false;
    public $showDeleteModal = false;
    use WithPagination;

    protected $listeners = [
        // Eventos generales
        'personaGuardada' => 'render',
        'personaActualizada' => 'cerrarModalEditar',
        'cerrarModal',
        'eliminarPersonaConfirmado' => 'eliminarPersona',
        'abrirModalCrearPersona' => 'abrirModalCrearPersona',

        // Eventos para abrir modales desde el dropdown
        'abrir-modal-administrativo' => 'abrirModalAdministrativo',
        'abrir-modal-docente' => 'abrirModalDocente',
        'abrir-modal-estudiante' => 'abrirModalEstudiante',

        // Eventos para cerrar modales específicos
        'cerrarModalAdministrativo' => 'cerrarModalAdministrativo',
        'cerrarModalDocente' => 'cerrarModalDocente',
        'cerrarModalEstudiante' => 'cerrarModalEstudiante',
        
        // Eventos para cerrar modales de edición
        'cerrarModalEditarAdministrativo' => 'cerrarModalEditarAdministrativo',
        'cerrarModalEditarDocente' => 'cerrarModalEditarDocente',
        'cerrarModalEditarEstudiante' => 'cerrarModalEditarEstudiante'
    ];

    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $filtroTipoPersona = ''; // Filtro por tipo: '', 'Administrativo', 'Docente', 'Estudiante'

    // Propiedades para modales
    public $showViewModal = false;
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showCreateAdministrativoModal = false;
    public $showEditarAdministrativoModal = false;
    public $showCreateDocenteModal = false;
    public $showEditarDocenteModal = false;
    public $showCreateEstudianteModal = false;
    public $showEditarEstudianteModal = false;
    public $selectedPersona = null;

    public $showCreatePersonaModal = false;

    public function abrirModalCrearPersona()
    {
        $this->showCreatePersonaModal = true;
    }
    public function cerrarModalCrearPersona()
    {
        $this->showCreatePersonaModal = false;
    }

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function limpiarBusqueda()
    {
        $this->reset('search');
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

    public function verPersona($personaId)
    {
        try {
            $this->selectedPersona = Persona::with(['tipoDocumento', 'tipoPersona', 'genero'])
                ->where('id_persona', $personaId)
                ->where('activo', true)
                ->first();

            if (!$this->selectedPersona) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Persona no encontrada'
                ]);
                return;
            }

            $this->showViewModal = true;
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar la persona: ' . $e->getMessage()
            ]);
        }
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedPersona = null;
        $this->dispatch('modal-closed');
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->selectedPersona = null;
        $this->dispatch('modal-closed');
    }

    // MÉTODOS PARA MANEJAR LOS MODALES DEL DROPDOWN 'NUEVA PERSONA'

    public function abrirModalAdministrativo()
    {
        Log::info('PersonasListado: Intentando abrir el modal administrativo.');
        $this->reset(['selectedPersona']);
        $this->showCreateAdministrativoModal = true; // Usamos la variable que ya controla el modal del wizard
        $this->dispatch('modal-opened');
    }

    public function abrirModalDocente()
    {
        $this->reset(['selectedPersona']);
        $this->showCreateDocenteModal = true;
        $this->dispatch('modal-opened');
    }

    public function abrirModalEstudiante()
    {
        $this->reset(['selectedPersona']);
        $this->showCreateEstudianteModal = true;
        $this->dispatch('modal-opened');
    }

    // MÉTODOS PARA CERRAR LOS MODALES

    public function cerrarModalAdministrativo()
    {
        $this->showCreateAdministrativoModal = false;
        $this->dispatch('modal-closed');
        $this->render();
    }

    public function cerrarModalDocente()
    {
        $this->showCreateDocenteModal = false;
        $this->dispatch('modal-closed');
        $this->render();
    }

    public function cerrarModalEstudiante()
    {
        $this->showCreateEstudianteModal = false;
        $this->dispatch('modal-closed');
        $this->render();
    }
    
    // Métodos para la edición por tipo de persona
    
    public function abrirModalEditarEstudiante($personaId)
    {
        $this->selectedPersona = Persona::findOrFail($personaId);
        $this->showEditarEstudianteModal = true;
        $this->dispatch('modal-opened');
        Log::info('Abriendo modal editar estudiante', ['id' => $personaId, 'selectedPersona' => $this->selectedPersona->toArray()]);
    }
    
    public function cerrarModalEditarEstudiante()
    {
        $this->showEditarEstudianteModal = false;
        $this->dispatch('modal-closed');
        $this->render();
    }
    
    public function abrirModalEditarDocente($personaId)
    {
        $this->selectedPersona = Persona::findOrFail($personaId);
        $this->showEditarDocenteModal = true;
        $this->dispatch('modal-opened');
        Log::info('Abriendo modal editar docente', ['id' => $personaId, 'selectedPersona' => $this->selectedPersona->toArray()]);
    }
    
    public function cerrarModalEditarDocente()
    {
        $this->showEditarDocenteModal = false;
        $this->dispatch('modal-closed');
        $this->render();
    }
    
    public function abrirModalEditarAdministrativo($personaId)
    {
        $this->selectedPersona = Persona::findOrFail($personaId);
        $this->showEditarAdministrativoModal = true;
        $this->dispatch('modal-opened');
        Log::info('Abriendo modal editar administrativo', ['id' => $personaId, 'selectedPersona' => $this->selectedPersona->toArray()]);
    }
    
    public function cerrarModalEditarAdministrativo()
    {
        $this->showEditarAdministrativoModal = false;
        $this->dispatch('modal-closed');
        $this->render();
    }

    public function abrirModalVer($id)
    {
        $this->selectedPersona = Persona::find($id);
        $this->showEditModal = true;
    }

    public function cerrarModalEliminar()
    {
        $this->showDeleteModal = false;
        $this->selectedPersona = null;
        $this->dispatch('modal-closed');
    }

    public function eliminarPersona()
    {
        if ($this->selectedPersona) {
            $this->selectedPersona->update(['activo' => false]);
            $this->cerrarModalEliminar();
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Persona eliminada correctamente.'
            ]);
        }
    }

    public function cerrarModalesWizard()
    {

        $this->reset('selectedPersona');
        $this->dispatch('mostrar-alerta', [
            'tipo' => 'success',
            'mensaje' => 'Datos guardados correctamente.'
        ]);
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->dispatch('modal-closed');
    }

    public function cambiarEstado($personaId)
    {
        $persona = Persona::find($personaId);
        if ($persona) {
            try {
                $persona = Persona::findOrFail($personaId);
                $nuevoEstado = !$persona->activo;
                $persona->activo = $nuevoEstado;
                $persona->save();

                $mensaje = $nuevoEstado ? 'Persona activada correctamente.' : 'Persona desactivada correctamente.';
                $this->dispatch('mostrar-alerta', ['tipo' => 'success', 'mensaje' => 'Estado de la persona actualizado.']);
            } catch (\Exception $e) {
                $this->dispatch('mostrar-alerta', ['tipo' => 'error', 'mensaje' => 'Error al cambiar el estado de la persona.']);
            }
        }
    }

    // Métodos para controlar los modales
    public function abrirModalCrear()
    {
        $this->reset(['selectedPersona']);
        $this->showCreateModal = true;
    }

    public function abrirModalEditar($id)
    {
        $persona = Persona::find($id);
        if (!$persona) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Persona no encontrada'
            ]);
            return;
        }
        
        $this->selectedPersona = $persona;
        
        // Dirigir al wizard correspondiente según el tipo de persona
        switch ($persona->id_tipo_persona) {
            case 1: // Estudiante
                $this->abrirModalEditarEstudiante($id);
                break;
            case 2: // Docente
                $this->abrirModalEditarDocente($id);
                break;
            case 3: // Administrativo
                $this->abrirModalEditarAdministrativo($id);
                break;
            default:
                // Fallback al modal genérico de edición
                $this->showEditModal = true;
                break;
        }
        
        // Log para depuración
        Log::info('Editando persona', ['id' => $id, 'tipo' => $persona->id_tipo_persona, 'selectedPersona' => $this->selectedPersona->toArray()]);
    }

    // Método para editar desde el botón de edición en la vista de detalles
    public function editarPersona($personaId)
    {
        $this->cerrarModalVer(); // Cerrar el modal de ver detalles si está abierto
        $this->abrirModalEditar($personaId); // Abrir el modal de edición correspondiente
    }
    
    public function confirmarEliminar($id)
    {
        $this->selectedPersona = Persona::find($id);
        $this->showDeleteModal = true;
    }

    /**
     * Obtiene el nombre descriptivo del tipo de persona según su ID
     * 
     * @return string
     */
    public function getNombreTipoPersona()
    {
        switch($this->filtroTipoPersona) {
            case '1':
                return 'Estudiantes';
            case '2':
                return 'Docentes';
            case '3':
                return 'Administrativos';
            case '4':
                return 'Externos';
            default:
                return 'Personas';
        }
    }
    
    public function render()
    {
        $query = Persona::query()
            ->with(['tipoDocumento', 'tipoPersona', 'genero'])
            ->where('activo', true)
            ->when($this->search, function ($q) {
                $q->where(function($subQuery) {
                    $subQuery->where('nombres', 'like', '%'.$this->search.'%')
                             ->orWhere('nro_doc', 'like', '%'.$this->search.'%')
                             ->orWhere('correo', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filtroTipoPersona, function ($q) {
                $q->where('id_tipo_persona', $this->filtroTipoPersona);
            });

        $total = $query->count();

        $personas = $query
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.personas-listado', [
            'personas' => $personas,
            'total' => $total,
            'tipoSeleccionado' => $this->getNombreTipoPersona()
        ]);
    }
}
