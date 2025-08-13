<?php

namespace App\Livewire;

use App\Models\Persona;
use App\Models\Semillero;
use Livewire\Component;
use Livewire\WithPagination;

class SemillerosListado extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    // Filtros
    public string $filtroEstado = '';
    public string $filtroLider = '';
    public ?string $filtroDesde = null;
    public ?string $filtroHasta = null;
    public bool $soloActivos = false;

    // KPIs
    public int $kpiTotal = 0;
    public int $kpiActivos = 0;
    public int $kpiInactivos = 0;
    public int $kpiConProyecto = 0;

    public function updatingSearch(){ $this->resetPage(); }
    public function updatingFiltroEstado(){ $this->resetPage(); }
    public function updatingFiltroLider(){ $this->resetPage(); }
    public function updatingFiltroDesde(){ $this->resetPage(); }
    public function updatingFiltroHasta(){ $this->resetPage(); }
    public function updatingSoloActivos(){ $this->resetPage(); }

    public function render()
    {
        // KPIs globales
        $this->kpiTotal = (int) Semillero::count();
        $this->kpiActivos = (int) Semillero::where('activo', true)->count();
        $this->kpiInactivos = $this->kpiTotal - $this->kpiActivos;
        $this->kpiConProyecto = (int) Semillero::whereNotNull('id_proyecto')->count();

        $query = Semillero::query()->with('coordinador')->orderByDesc('created_at');

        if ($this->search !== '') {
            $term = trim($this->search);
            $query->where(function ($q) use ($term) {
                $q->where('nombre', 'like', "%{$term}%")
                  ->orWhere('codigo', 'like', "%{$term}%");
            });
        }
        if ($this->soloActivos) {
            $query->where('activo', true);
        }
        if ($this->filtroEstado !== '') {
            $query->where('activo', $this->filtroEstado === 'Activo');
        }
        if ($this->filtroLider !== '') {
            $query->where('id_coordinador', (int) $this->filtroLider);
        }
        if ($this->filtroDesde) {
            $query->whereDate('fecha_creacion', '>=', $this->filtroDesde);
        }
        if ($this->filtroHasta) {
            $query->whereDate('fecha_creacion', '<=', $this->filtroHasta);
        }
        if ($this->search) {
            $query->where(function($q){
                $q->where('nombre','like','%'.$this->search.'%')
                  ->orWhere('codigo','like','%'.$this->search.'%');
            });
        }

        $semilleros = $query->paginate($this->perPage);
        $coordinadores = Persona::orderBy('nombres')->get(['id_persona','nombres']);

        return view('livewire.semilleros-listado', [
            'semilleros' => $semilleros,
            'coordinadores' => $coordinadores,
        ]);
    }

    public function toggleEstado(int $id): void
    {
        $s = \App\Models\Semillero::findOrFail($id);
        $s->update(['activo' => !$s->activo]);
        $this->dispatch('toast', type: 'success', message: 'Estado actualizado');
    }
}


