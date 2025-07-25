<?php

namespace App\Livewire;

use App\Models\Evento;
use App\Models\Inscripcion;
use App\Models\Persona;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class InscripcionesEvento extends Component
{
    use WithPagination;

    // Propiedades de paginación y búsqueda
    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    // Propiedades para el formulario
    public $id_inscripcion;
    public $id_evento;
    public $id_persona;
    public $asistio = false;
    public $observacion;
    public $evento;
    
    // Propiedades para modales
    public $showModal = false;
    public $modalMode = 'create'; // create, edit
    
    // Listeners
    protected $listeners = [
        'refreshInscripciones' => '$refresh'
    ];
    
    // Reglas de validación
    protected function rules()
    {
        return [
            'id_evento' => 'required|exists:evento,id_evento',
            'id_persona' => 'required|exists:persona,id_persona',
            'asistio' => 'boolean',
            'observacion' => 'nullable|string|max:500',
        ];
    }
    
    public function mount($id_evento)
    {
        $this->id_evento = $id_evento;
        $this->evento = Evento::findOrFail($id_evento);
    }
    
    public function render()
    {
        $inscripciones = Inscripcion::where('id_evento', $this->id_evento)
            ->when($this->search, function ($query) {
                $query->whereHas('persona', function ($q) {
                    $q->where('nombre', 'like', '%' . $this->search . '%')
                      ->orWhere('apellido', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);
        
        $personasDisponibles = Persona::where('estado', 1)
            ->whereNotIn('id_persona', Inscripcion::where('id_evento', $this->id_evento)->pluck('id_persona'))
            ->get();
            
        return view('livewire.inscripciones-evento', [
            'inscripciones' => $inscripciones,
            'personasDisponibles' => $personasDisponibles
        ]);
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
    
    public function openModal($mode = 'create', $id = null)
    {
        $this->resetValidation();
        $this->resetForm();
        
        $this->modalMode = $mode;
        $this->showModal = true;
        
        if ($mode === 'edit' && $id) {
            $inscripcion = Inscripcion::findOrFail($id);
            $this->id_inscripcion = $inscripcion->id_inscripcion;
            $this->id_persona = $inscripcion->id_persona;
            $this->asistio = (bool) $inscripcion->asistio;
            $this->observacion = $inscripcion->observacion;
        }

        $this->dispatch('showInscripcionModal');
    }
    
    public function closeModal()
    {
        $this->showModal = false;
    }
    
    public function resetForm()
    {
        $this->id_inscripcion = null;
        $this->id_persona = null;
        $this->asistio = false;
        $this->observacion = null;
    }
    
    public function save()
    {
        $this->validate();
        
        try {
            DB::beginTransaction();
            
            // Verificar si el evento tiene cupo disponible
            $evento = Evento::findOrFail($this->id_evento);
            
            if ($this->modalMode === 'create' && $evento->inscritos_actual >= $evento->cupo_max) {
                $this->dispatch('inscripcion-error', 'No hay cupo disponible para este evento.');
                return;
            }
            
            if ($this->modalMode === 'create') {
                // Verificar si la persona ya está inscrita
                $exists = Inscripcion::where('id_evento', $this->id_evento)
                    ->where('id_persona', $this->id_persona)
                    ->exists();
                    
                if ($exists) {
                    $this->addError('id_persona', 'Esta persona ya está inscrita en el evento.');
                    return;
                }
                
                Inscripcion::create([
                    'id_evento' => $this->id_evento,
                    'id_persona' => $this->id_persona,
                    'asistio' => $this->asistio,
                    'observacion' => $this->observacion,
                ]);
                
                // Actualizar contador de inscritos
                $evento->increment('inscritos_actual');
                
                $this->dispatch('inscripcion-guardada', 'Persona inscrita correctamente.');
            } else {
                $inscripcion = Inscripcion::findOrFail($this->id_inscripcion);
                $inscripcion->update([
                    'asistio' => $this->asistio,
                    'observacion' => $this->observacion,
                ]);
                
                $this->dispatch('inscripcion-guardada', 'Inscripción actualizada correctamente.');
            }
            
            DB::commit();
            $this->closeModal();
            $this->resetForm();
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('inscripcion-error', 'Error al guardar: ' . $e->getMessage());
        }
    }
    
    public function delete($id)
    {
        try {
            DB::beginTransaction();
            
            $inscripcion = Inscripcion::findOrFail($id);
            $inscripcion->delete();
            
            // Actualizar contador de inscritos
            $evento = Evento::findOrFail($this->id_evento);
            $evento->decrement('inscritos_actual');
            
            DB::commit();
            $this->dispatch('inscripcion-guardada', 'Inscripción eliminada correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('inscripcion-error', 'Error al eliminar: ' . $e->getMessage());
        }
    }
    
    public function registrarAsistencia($id, $asistio)
    {
        try {
            $inscripcion = Inscripcion::findOrFail($id);
            $inscripcion->update([
                'asistio' => $asistio
            ]);
            
            $mensaje = $asistio ? 'Asistencia registrada' : 'Asistencia cancelada';
            $this->dispatch('inscripcion-guardada', $mensaje);
        } catch (\Exception $e) {
            $this->dispatch('inscripcion-error', 'Error al actualizar asistencia: ' . $e->getMessage());
        }
    }
}
