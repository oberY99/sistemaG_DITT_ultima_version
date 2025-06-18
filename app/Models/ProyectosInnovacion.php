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

    public function render()
    {
        $proyectos = Proyecto::query()
            ->where('id_fase', 1) // Solo proyectos de innovación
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

        return view('livewire.proyectos-innovacion', compact('proyectos'));
    }

    public function verDetalles($proyectoId)
    {
        $this->dispatch('mostrar-detalles-proyecto', proyectoId: $proyectoId);
    }

    public function editarProyecto($proyectoId)
    {
        $this->dispatch('editar-proyecto', proyectoId: $proyectoId);
    }
}