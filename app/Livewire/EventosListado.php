<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Evento;
use App\Models\TipoEvento;
use App\Models\Persona;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Livewire\WithFileUploads;

class EventosListado extends Component
{
    use WithPagination;
    use WithFileUploads;

    // Para el modal de eliminación permanente
    public $showDeleteModal = false;
    public $eventoIdEliminar = null;
    
    // Lista de eventos que este componente escucha
    protected $listeners = [
        'evento-guardado' => 'handleEventoGuardado',
        'evento-eliminado' => 'handleEventoEliminado'
    ];

    public $search = '';
    public $perPage = 10;
    public $sortField = 'fecha_inicio';
    public $sortDirection = 'desc';
    public $selectedEvento = null;
    public $showViewModal = false;
    public $showCreateModal = false;
    public $showEditModal = false;

    // Variables para formulario
    public $codigo;
    public $nombre;
    public $descripcion;
    public $fecha_inicio;
    public $fecha_fin;
    public $ubicacion;
    public $cupo_max;
    public $id_tipo_evento;
    public $id_responsable;
    public $imagen;
    public $tempImagen;
    public $estado;
    
    // Listas para selects
    public $tiposEvento = [];
    public $responsables = [];
    
    protected $paginationTheme = 'bootstrap';
    
    // Reglas de validación
    protected $rules = [
        'codigo' => 'required|max:20',
        'nombre' => 'required|max:255',
        'descripcion' => 'required',
        'fecha_inicio' => 'required|date',
        'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        'ubicacion' => 'required|max:255',
        'cupo_max' => 'required|integer|min:1',
        'id_tipo_evento' => 'required|exists:tipo_evento,id_tipo_evento',
        'id_responsable' => 'required|exists:persona,id_persona',
        'tempImagen' => 'nullable|image|max:2048',
        'estado' => 'boolean'
    ];
    
    protected $validationAttributes = [
        'codigo' => 'código',
        'nombre' => 'nombre',
        'descripcion' => 'descripción',
        'fecha_inicio' => 'fecha de inicio',
        'fecha_fin' => 'fecha de finalización',
        'ubicacion' => 'ubicación',
        'cupo_max' => 'cupo máximo',
        'id_tipo_evento' => 'tipo de evento',
        'id_responsable' => 'responsable',
        'tempImagen' => 'imagen',
        'estado' => 'estado'
    ];

    public function mount()
    {
        $this->tiposEvento = TipoEvento::activos()->get();
        $this->responsables = Persona::where('estado', 1)->get();
    }
    
    public function updatingSearch()
    {
        $this->resetPage();
    }

    /**
     * Limpia el término de búsqueda y restablece la paginación
     */
    public function limpiarBusqueda()
    {
        $this->reset('search');
        $this->resetPage();
        $this->dispatch('search-cleared');
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function openViewModal($eventoId)
    {
        $this->selectedEvento = Evento::with(['tipoEvento', 'responsable', 'proyectosEvento', 'inscripciones'])
            ->findOrFail($eventoId);
        $this->showViewModal = true;
    }

    public function closeViewModal()
    {
        $this->showViewModal = false;
        $this->selectedEvento = null;
    }

    public function openCreateModal()
    {
        $this->reset(['codigo', 'nombre', 'descripcion', 'fecha_inicio', 'fecha_fin', 
                     'ubicacion', 'cupo_max', 'id_tipo_evento', 'id_responsable', 'tempImagen']);
        $this->estado = true;
        $this->showCreateModal = true;
    }

    public function closeCreateModal()
    {
        $this->showCreateModal = false;
        $this->resetErrorBag();
        $this->reset(['codigo', 'nombre', 'descripcion', 'fecha_inicio', 'fecha_fin', 
                     'ubicacion', 'cupo_max', 'id_tipo_evento', 'id_responsable', 'tempImagen']);
    }

    public function openEditModal($eventoId)
    {
        $evento = Evento::findOrFail($eventoId);
        
        $this->selectedEvento = $evento;
        $this->codigo = $evento->codigo;
        $this->nombre = $evento->nombre;
        $this->descripcion = $evento->descripcion;
        $this->fecha_inicio = $evento->fecha_inicio;
        $this->fecha_fin = $evento->fecha_fin;
        $this->ubicacion = $evento->ubicacion;
        $this->cupo_max = $evento->cupo_max;
        $this->id_tipo_evento = $evento->id_tipo_evento;
        $this->id_responsable = $evento->id_responsable;
        $this->imagen = $evento->url_imagen;
        $this->estado = $evento->estado == 1;
        
        $this->showEditModal = true;
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->resetErrorBag();
        $this->selectedEvento = null;
    }

    public function openDeleteModal($eventoId)
    {
        $this->eventoIdEliminar = $eventoId;
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->showDeleteModal = false;
        $this->eventoIdEliminar = null;
    }

    public function createEvento()
    {
        // Validación especial para el código único al crear
        $this->rules['codigo'] = 'required|unique:evento,codigo|max:20';
        $this->validate();
        
        $evento = new Evento();
        $evento->codigo = $this->codigo;
        $evento->nombre = $this->nombre;
        $evento->descripcion = $this->descripcion;
        $evento->fecha_inicio = $this->fecha_inicio;
        $evento->fecha_fin = $this->fecha_fin;
        $evento->ubicacion = $this->ubicacion;
        $evento->cupo_max = $this->cupo_max;
        $evento->inscritos_actual = 0; // Inicialmente sin inscritos
        $evento->id_tipo_evento = $this->id_tipo_evento;
        $evento->id_responsable = $this->id_responsable;
        $evento->estado = $this->estado ? 1 : 0;
        
        // Manejo de la imagen
        if ($this->tempImagen) {
            $path = $this->tempImagen->store('eventos', 'public');
            $evento->url_imagen = $path;
        }
        
        $evento->save();
        
        $this->closeCreateModal();
        $this->dispatch('evento-guardado', 'Evento creado con éxito');
    }

    public function updateEvento()
    {
        // Validación especial para el código único al editar
        $this->rules['codigo'] = 'required|unique:evento,codigo,'.$this->selectedEvento->id_evento.',id_evento|max:20';
        $this->validate();
        
        $evento = $this->selectedEvento;
        
        $evento->codigo = $this->codigo;
        $evento->nombre = $this->nombre;
        $evento->descripcion = $this->descripcion;
        $evento->fecha_inicio = $this->fecha_inicio;
        $evento->fecha_fin = $this->fecha_fin;
        $evento->ubicacion = $this->ubicacion;
        $evento->cupo_max = $this->cupo_max;
        $evento->id_tipo_evento = $this->id_tipo_evento;
        $evento->id_responsable = $this->id_responsable;
        $evento->estado = $this->estado ? 1 : 0;
        
        // Manejo de la imagen
        if ($this->tempImagen) {
            // Eliminar imagen anterior si existe
            if ($evento->url_imagen && Storage::disk('public')->exists($evento->url_imagen)) {
                Storage::disk('public')->delete($evento->url_imagen);
            }
            
            $path = $this->tempImagen->store('eventos', 'public');
            $evento->url_imagen = $path;
        }
        
        $evento->save();
        
        $this->closeEditModal();
        $this->dispatch('evento-guardado', 'Evento actualizado con éxito');
    }

    public function deleteEvento()
    {
        $evento = Evento::findOrFail($this->eventoIdEliminar);
        
        // Verificar si tiene inscripciones activas
        if ($evento->inscripciones()->activas()->count() > 0) {
            $this->closeDeleteModal();
            $this->dispatch('evento-error', 'No se puede eliminar un evento con inscripciones activas');
            return;
        }
        
        // Verificar si tiene proyectos asignados
        if ($evento->proyectosEvento()->count() > 0) {
            $this->closeDeleteModal();
            $this->dispatch('evento-error', 'No se puede eliminar un evento con proyectos asignados');
            return;
        }
        
        // Eliminar imagen si existe
        if ($evento->url_imagen && Storage::disk('public')->exists($evento->url_imagen)) {
            Storage::disk('public')->delete($evento->url_imagen);
        }
        
        $evento->delete();
        
        $this->closeDeleteModal();
        $this->dispatch('evento-eliminado', 'Evento eliminado con éxito');
    }

    public function handleEventoGuardado($message)
    {
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => $message
        ]);
    }
    
    public function handleEventoEliminado($message)
    {
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => $message
        ]);
    }

    public function render()
    {
        $eventos = Evento::query()
            ->with(['tipoEvento', 'responsable'])
            ->when($this->search, function ($query) {
                return $query->where(function ($query) {
                    $query->where('codigo', 'like', "%{$this->search}%")
                        ->orWhere('nombre', 'like', "%{$this->search}%")
                        ->orWhere('ubicacion', 'like', "%{$this->search}%");
                });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);
            
        return view('livewire.eventos-listado', [
            'eventos' => $eventos
        ]);
    }
}
