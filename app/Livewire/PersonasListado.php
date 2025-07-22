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
        'cerrarModalEstudiante' => 'cerrarModalEstudiante'
    ];

    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    // Propiedades para modales
    public $showViewModal = false;
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showCreateAdministrativoModal = false;
    public $showEditarAdministrativoModal = false;
    public $showCreateDocenteModal = false;
    public $showCreateEstudianteModal = false;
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
        $this->dispatch('mostrar-alerta', ['tipo' => 'success', 'mensaje' => 'Administrativo guardado correctamente.']);
        $this->render();
    }

    public function cerrarModalDocente()
    {
        $this->showCreateDocenteModal = false;
        $this->dispatch('modal-closed');
        $this->dispatch('mostrar-alerta', ['tipo' => 'success', 'mensaje' => 'Docente guardado correctamente.']);
        $this->render();
    }

    public function cerrarModalEstudiante()
    {
        $this->showCreateEstudianteModal = false;
        $this->dispatch('modal-closed');
        $this->dispatch('mostrar-alerta', ['tipo' => 'success', 'mensaje' => 'Estudiante guardado con éxito.']);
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
                'mensaje' => 'Persona desactivada correctamente.'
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
        $this->selectedPersona = Persona::find($id);
        $this->showEditModal = true;
    }

    public function confirmarEliminar($id)
    {
        $this->selectedPersona = Persona::find($id);
        $this->showDeleteModal = true;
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
            });

        $total = $query->count();

        $personas = $query
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.personas-listado', [
            'personas' => $personas,
            'total' => $total,
        ]);
    }
}
