<?php

namespace App\Livewire;

use App\Models\TransferenciaTecnologica;
use App\Models\Persona;
use App\Models\EstadoTransferencia;
use App\Models\SectorAplicacion;
use App\Models\TipoTransferencia;
use Livewire\Component;
use Livewire\WithPagination;

class TransferenciaTecnologicaListado extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    // Filtros
    public string $filtroEstado = '';
    public string $filtroModalidad = '';
    public string $filtroSector = '';
    public string $filtroTipo = '';
    public string $filtroResponsable = '';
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
    public function updatingFiltroModalidad(){ $this->resetPage(); }
    public function updatingFiltroSector(){ $this->resetPage(); }
    public function updatingFiltroTipo(){ $this->resetPage(); }
    public function updatingFiltroResponsable(){ $this->resetPage(); }
    public function updatingFiltroDesde(){ $this->resetPage(); }
    public function updatingFiltroHasta(){ $this->resetPage(); }
    public function updatingSoloActivos(){ $this->resetPage(); }

    public function render()
    {
        // KPIs globales
        $this->kpiTotal = (int) TransferenciaTecnologica::count();
        $this->kpiActivos = (int) TransferenciaTecnologica::where('activo', true)->count();
        $this->kpiInactivos = $this->kpiTotal - $this->kpiActivos;
        $this->kpiConProyecto = (int) TransferenciaTecnologica::whereNotNull('id_proyecto')->count();

        $query = TransferenciaTecnologica::query()
            ->with(['proyecto', 'investigadorPrincipal', 'tipoTransferencia', 'sectorAplicacion', 'estado'])
            ->orderByDesc('created_at');

        if ($this->search !== '') {
            $term = trim($this->search);
            $query->where(function ($q) use ($term) {
                $q->where('titulo', 'like', "%{$term}%")
                  ->orWhere('descripcion_tecnologia', 'like', "%{$term}%")
                  ->orWhereHas('investigadorPrincipal', function($sq) use ($term) {
                      $sq->where('nombres', 'like', "%{$term}%");
                  });
            });
        }
        if ($this->soloActivos) {
            $query->where('activo', true);
        }
        if ($this->filtroEstado !== '') {
            $query->where('estado_id', (int) $this->filtroEstado);
        }
        if ($this->filtroModalidad !== '') {
            $query->where('modalidad', $this->filtroModalidad);
        }
        if ($this->filtroSector !== '') {
            $query->where('id_sector_aplicacion', (int) $this->filtroSector);
        }
        if ($this->filtroTipo !== '') {
            $query->where('id_tipo_transferencia', (int) $this->filtroTipo);
        }
        if ($this->filtroResponsable !== '') {
            $query->where('id_investigador_principal', (int) $this->filtroResponsable);
        }
        if ($this->filtroDesde) {
            $query->whereDate('fecha_solicitud', '>=', $this->filtroDesde);
        }
        if ($this->filtroHasta) {
            $query->whereDate('fecha_solicitud', '<=', $this->filtroHasta);
        }

        $transferencias = $query->paginate($this->perPage);
        $responsables = Persona::orderBy('nombres')->get(['id_persona','nombres']);
        $estados = EstadoTransferencia::orderBy('nombre')->get();

        // Verificar si las tablas tienen columna activo antes de filtrar
        $sectoresQuery = SectorAplicacion::query();
        if (\Schema::hasColumn('sectores_aplicacion', 'activo')) {
            $sectoresQuery->where('activo', true);
        }
        $sectores = $sectoresQuery->orderBy('nombre')->get();

        $tiposQuery = TipoTransferencia::query();
        if (\Schema::hasColumn('tipos_transferencia', 'activo')) {
            $tiposQuery->where('activo', true);
        }
        $tipos = $tiposQuery->orderBy('nombre')->get();

        return view('livewire.transferencia-tecnologica-listado', [
            'transferencias' => $transferencias,
            'responsables' => $responsables,
            'estados' => $estados,
            'sectores' => $sectores,
            'tipos' => $tipos,
        ]);
    }



    public function confirmDelete(int $id): void
    {
        $this->dispatch('confirm-delete', [
            'title' => '¿Eliminar transferencia tecnológica?',
            'text' => 'Esta acción no se puede deshacer.',
            'id' => $id
        ]);
    }

    public function delete(int $id): void
    {
        try {
            $transferencia = TransferenciaTecnologica::findOrFail($id);
            $transferencia->delete();
            $this->dispatch('toast', type: 'success', message: 'Transferencia tecnológica eliminada correctamente');
        } catch (\Exception $e) {
            $this->dispatch('toast', type: 'error', message: 'Error al eliminar la transferencia tecnológica');
        }
    }
}
