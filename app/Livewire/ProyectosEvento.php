<?php

namespace App\Livewire;

use App\Models\Evento;
use App\Models\ProyectoEvento;
use App\Models\Proyecto;
use App\Models\Situacion;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ProyectosEvento extends Component
{
    use WithPagination;

    // Propiedades de paginación y búsqueda
    public $search = '';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    // Propiedades para el formulario
    public $id_proyecto_evento;
    public $id_evento;
    public $id_proyecto;
    public $id_situacion;
    public $observaciones;
    public $evento;
    
    // Propiedades para modales
    public $showModal = false;
    public $modalMode = 'create'; // create, edit
    
    // Listeners
    protected $listeners = [
        'refreshProyectosEvento' => '$refresh'
    ];
    
    // Reglas de validación
    protected function rules()
    {
        return [
            'id_evento' => 'required|exists:evento,id_evento',
            'id_proyecto' => 'required|exists:proyecto,id_proyecto',
            'id_situacion' => 'required|exists:situacion,id_situacion',
            'observaciones' => 'nullable|string|max:500',
        ];
    }
    
    public function mount($id_evento)
    {
        $this->id_evento = $id_evento;
        $this->evento = Evento::findOrFail($id_evento);
    }
    
    public function render()
    {
        $proyectosEvento = ProyectoEvento::where('id_evento', $this->id_evento)
            ->when($this->search, function ($query) {
                $query->whereHas('proyecto', function ($q) {
                    $q->where('codigo', 'like', '%' . $this->search . '%')
                      ->orWhere('nombre', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);
        
        $proyectosDisponibles = Proyecto::where('estado', 1)
            ->whereNotIn('id_proyecto', ProyectoEvento::where('id_evento', $this->id_evento)->pluck('id_proyecto'))
            ->get();
            
        $situaciones = Situacion::where('estado', 1)->get();
        
        return view('livewire.proyectos-evento', [
            'proyectosEvento' => $proyectosEvento,
            'proyectosDisponibles' => $proyectosDisponibles,
            'situaciones' => $situaciones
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
            $proyectoEvento = ProyectoEvento::findOrFail($id);
            $this->id_proyecto_evento = $proyectoEvento->id_proyecto_evento;
            $this->id_proyecto = $proyectoEvento->id_proyecto;
            $this->id_situacion = $proyectoEvento->id_situacion;
            $this->observaciones = $proyectoEvento->observaciones;
        }
    }
    
    public function closeModal()
    {
        $this->showModal = false;
    }
    
    public function resetForm()
    {
        $this->id_proyecto_evento = null;
        $this->id_proyecto = null;
        $this->id_situacion = null;
        $this->observaciones = null;
    }
    
    public function save()
    {
        $this->validate();
        
        try {
            DB::beginTransaction();
            
            if ($this->modalMode === 'create') {
                // Verificar si ya existe el proyecto en el evento
                $exists = ProyectoEvento::where('id_evento', $this->id_evento)
                    ->where('id_proyecto', $this->id_proyecto)
                    ->exists();
                    
                if ($exists) {
                    $this->addError('id_proyecto', 'Este proyecto ya está asignado al evento.');
                    return;
                }
                
                ProyectoEvento::create([
                    'id_evento' => $this->id_evento,
                    'id_proyecto' => $this->id_proyecto,
                    'id_situacion' => $this->id_situacion,
                    'observaciones' => $this->observaciones,
                ]);
                
                $this->dispatch('evento-guardado', 'Proyecto asignado correctamente al evento.');
            } else {
                $proyectoEvento = ProyectoEvento::findOrFail($this->id_proyecto_evento);
                $proyectoEvento->update([
                    'id_situacion' => $this->id_situacion,
                    'observaciones' => $this->observaciones,
                ]);
                
                $this->dispatch('evento-guardado', 'Información del proyecto actualizada correctamente.');
            }
            
            DB::commit();
            $this->closeModal();
            $this->resetForm();
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('evento-error', 'Error al guardar: ' . $e->getMessage());
        }
    }
    
    public function delete($id)
    {
        try {
            $proyectoEvento = ProyectoEvento::findOrFail($id);
            $proyectoEvento->delete();
            
            $this->dispatch('evento-guardado', 'Proyecto eliminado del evento correctamente.');
        } catch (\Exception $e) {
            $this->dispatch('evento-error', 'Error al eliminar: ' . $e->getMessage());
        }
    }
}
