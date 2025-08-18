<?php

namespace App\Livewire;

use App\Models\SpinOff;
use App\Models\Persona;
use App\Models\EstadoSpinOff;
use App\Models\TransferenciaTecnologica;
use Livewire\Component;
use Livewire\WithPagination;

class SpinOffsListado extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    // Filtros
    public string $filtroEstado = '';
    public string $filtroTipo = '';
    public string $filtroLider = '';
    public ?string $filtroDesde = null;
    public ?string $filtroHasta = null;

    // KPIs
    public int $kpiTotal = 0;
    public int $kpiConstituidas = 0;
    public int $kpiOperativas = 0;
    public int $kpiEmpleos = 0;

    public function updatingSearch(){ $this->resetPage(); }
    public function updatingFiltroEstado(){ $this->resetPage(); }
    public function updatingFiltroTipo(){ $this->resetPage(); }
    public function updatingFiltroLider(){ $this->resetPage(); }
    public function updatingFiltroDesde(){ $this->resetPage(); }
    public function updatingFiltroHasta(){ $this->resetPage(); }

    public function render()
    {
        // KPIs globales
        $this->kpiTotal = (int) SpinOff::count();
        $this->kpiConstituidas = (int) SpinOff::whereHas('estado', function($q) {
            $q->whereIn('nombre', ['Constitución', 'Operación', 'Escalamiento', 'Consolidado']);
        })->count();
        $this->kpiOperativas = (int) SpinOff::whereHas('estado', function($q) {
            $q->whereIn('nombre', ['Operación', 'Escalamiento', 'Consolidado']);
        })->count();
        // Para empleos, necesitaríamos un campo en la tabla o calcularlo de otra forma
        $this->kpiEmpleos = 0; // Por ahora

        $query = SpinOff::query()
            ->with(['transferencia', 'liderEmprendedor', 'estado'])
            ->orderByDesc('created_at');

        if ($this->search !== '') {
            $term = trim($this->search);
            $query->where(function ($q) use ($term) {
                $q->where('nombre_empresa', 'like', "%{$term}%")
                  ->orWhere('ruc', 'like', "%{$term}%")
                  ->orWhere('descripcion', 'like', "%{$term}%")
                  ->orWhereHas('liderEmprendedor', function($sq) use ($term) {
                      $sq->where('nombres', 'like', "%{$term}%");
                  });
            });
        }
        
        if ($this->filtroEstado !== '') {
            $query->where('estado_spin_off_id', (int) $this->filtroEstado);
        }
        
        if ($this->filtroTipo !== '') {
            $query->where('tipo', $this->filtroTipo);
        }
        
        if ($this->filtroLider !== '') {
            $query->where('id_lider_emprendedor', (int) $this->filtroLider);
        }
        
        if ($this->filtroDesde) {
            $query->whereDate('fecha_creacion', '>=', $this->filtroDesde);
        }
        
        if ($this->filtroHasta) {
            $query->whereDate('fecha_creacion', '<=', $this->filtroHasta);
        }

        $spinOffs = $query->paginate($this->perPage);
        $lideres = Persona::orderBy('nombres')->get(['id_persona','nombres']);
        $estados = EstadoSpinOff::orderBy('orden')->get();

        return view('livewire.spin-offs-listado', [
            'spinOffs' => $spinOffs,
            'lideres' => $lideres,
            'estados' => $estados,
        ]);
    }

    public function confirmDelete(int $id): void
    {
        $this->dispatch('confirm-delete', [
            'title' => '¿Eliminar Spin-Off/Startup?',
            'text' => 'Esta acción no se puede deshacer.',
            'id' => $id
        ]);
    }

    public function delete(int $id): void
    {
        try {
            $spinOff = SpinOff::findOrFail($id);
            $spinOff->delete();
            $this->dispatch('toast', type: 'success', message: 'Spin-Off/Startup eliminada correctamente');
        } catch (\Exception $e) {
            $this->dispatch('toast', type: 'error', message: 'Error al eliminar: ' . $e->getMessage());
        }
    }
}
