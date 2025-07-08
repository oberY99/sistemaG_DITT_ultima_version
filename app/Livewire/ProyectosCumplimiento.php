<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Cumplimiento;
use App\Models\Proyecto;

class ProyectosCumplimiento extends Component
{
    public $search = '';
    public $filtroEstado = '';
    public $filtroProyecto = '';
    public $sortField = 'id_cumplimiento';
    public $sortDirection = 'asc';
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;
    public $selectedCumplimiento = null;

    public $id_proyecto, $subsidized, $description, $state, $priority, $start_date, $end_date, $completion_date, $percentage, $advance, $observations, $identified_issues, $corrective_actions;

    protected $rules = [
        'id_proyecto' => 'required|exists:proyectos,id_proyecto',
        'subsidized' => 'required|boolean',
        'description' => 'nullable|string',
        'state' => 'required|in:pending,progress,completed',
        'priority' => 'required|in:initial,medium,high',
        'start_date' => 'required|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
        'completion_date' => 'nullable|date|after_or_equal:start_date',
        'percentage' => 'required|integer|min:0|max:100',
        'advance' => 'nullable|string',
        'observations' => 'nullable|string',
        'identified_issues' => 'nullable|string',
        'corrective_actions' => 'nullable|string',
    ];

    public function mount()
    {
        $this->subsidized = false; // Valor por defecto
    }

    public function render()
    {
        $cumplimientos = Cumplimiento::query()
            ->with('proyecto')
            ->when($this->search, function ($query) {
                $query->where('id_cumplimiento', 'like', "%{$this->search}%")
                      ->orWhereHas('proyecto', function ($q) {
                          $q->where('titulo', 'like', "%{$this->search}%");
                      })
                      ->orWhere('state', 'like', "%{$this->search}%");
            })
            ->when($this->filtroEstado, function ($query) {
                $query->where('state', $this->filtroEstado);
            })
            ->when($this->filtroProyecto, function ($query) {
                $query->whereHas('proyecto', function ($q) {
                    $q->where('titulo', 'like', "%{$this->filtroProyecto}%");
                });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        $proyectosDisponibles = Proyecto::all();

        return view('livewire.proyectos-cumplimiento', [
            'cumplimientos' => $cumplimientos,
            'proyectosDisponibles' => $proyectosDisponibles,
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

    public function abrirModalCrear()
    {
        $this->reset([
            'id_proyecto', 'subsidized', 'description', 'state', 'priority', 'start_date', 'end_date',
            'completion_date', 'percentage', 'advance', 'observations', 'identified_issues', 'corrective_actions'
        ]);
        $this->subsidized = false;
        $this->showCreateModal = true;
    }

    public function guardarCumplimiento()
    {
        $this->validate();
        Cumplimiento::create([
            'id_proyecto' => $this->id_proyecto,
            'subsidized' => $this->subsidized,
            'description' => $this->description,
            'state' => $this->state,
            'priority' => $this->priority,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'completion_date' => $this->completion_date,
            'percentage' => $this->percentage,
            'advance' => $this->advance,
            'observations' => $this->observations,
            'identified_issues' => $this->identified_issues,
            'corrective_actions' => $this->corrective_actions,
        ]);
        $this->showCreateModal = false;
        session()->flash('message', 'Cumplimiento creado exitosamente.');
    }

    public function abrirModalEditar($id)
    {
        $this->selectedCumplimiento = Cumplimiento::findOrFail($id);
        $this->id_proyecto = $this->selectedCumplimiento->id_proyecto;
        $this->subsidized = $this->selectedCumplimiento->subsidized;
        $this->description = $this->selectedCumplimiento->description;
        $this->state = $this->selectedCumplimiento->state;
        $this->priority = $this->selectedCumplimiento->priority;
        $this->start_date = $this->selectedCumplimiento->start_date;
        $this->end_date = $this->selectedCumplimiento->end_date;
        $this->completion_date = $this->selectedCumplimiento->completion_date;
        $this->percentage = $this->selectedCumplimiento->percentage;
        $this->advance = $this->selectedCumplimiento->advance;
        $this->observations = $this->selectedCumplimiento->observations;
        $this->identified_issues = $this->selectedCumplimiento->identified_issues;
        $this->corrective_actions = $this->selectedCumplimiento->corrective_actions;
        $this->showEditModal = true;
    }

    public function actualizarCumplimiento()
    {
        $this->validate();
        $this->selectedCumplimiento->update([
            'id_proyecto' => $this->id_proyecto,
            'subsidized' => $this->subsidized,
            'description' => $this->description,
            'state' => $this->state,
            'priority' => $this->priority,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'completion_date' => $this->completion_date,
            'percentage' => $this->percentage,
            'advance' => $this->advance,
            'observations' => $this->observations,
            'identified_issues' => $this->identified_issues,
            'corrective_actions' => $this->corrective_actions,
        ]);
        $this->showEditModal = false;
        session()->flash('message', 'Cumplimiento actualizado exitosamente.');
    }

    public function abrirModalVer($id)
    {
        $this->selectedCumplimiento = Cumplimiento::with('proyecto')->findOrFail($id);
        $this->showViewModal = true;
    }

    public function abrirModalEliminar($id)
    {
        $this->selectedCumplimiento = Cumplimiento::findOrFail($id);
        $this->showDeleteModal = true;
    }

    public function eliminarCumplimiento()
    {
        $this->selectedCumplimiento->delete();
        $this->showDeleteModal = false;
        session()->flash('message', 'Cumplimiento eliminado exitosamente.');
    }

    public function limpiarBusqueda()
    {
        $this->reset(['search', 'filtroEstado', 'filtroProyecto']);
    }

    public function cerrarModalCrear() { $this->showCreateModal = false; }
    public function cerrarModalEditar() { $this->showEditModal = false; }
    public function cerrarModalVer() { $this->showViewModal = false; }
    public function cerrarModalEliminar() { $this->showDeleteModal = false; }
}