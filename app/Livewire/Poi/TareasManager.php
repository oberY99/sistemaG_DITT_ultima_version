<?php

namespace App\Livewire\Poi;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\PoiTarea;
use App\Models\Area;

class TareasManager extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $area_id = '';
    public $estado = '';
    public $sort_by = 'fecha_limite';
    public $sort_direction = 'asc';

    protected $queryString = [
        'search' => ['except' => ''],
        'area_id' => ['except' => ''],
        'estado' => ['except' => '']
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingAreaId()
    {
        $this->resetPage();
    }

    public function updatingEstado()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sort_by === $field) {
            $this->sort_direction = $this->sort_direction === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sort_direction = 'asc';
        }
        $this->sort_by = $field;
    }

    public function render()
    {
        $query = PoiTarea::with(['area', 'usuario.persona'])
            ->select('poi_tareas.*');

        if ($this->search) {
            $query->where(function($q) {
                $q->where('tarea_operativa_poi_2025', 'like', "%{$this->search}%")
                  ->orWhere('descripcion', 'like', "%{$this->search}%")
                  ->orWhereHas('area', function($areaQuery) {
                      $areaQuery->where('nombre', 'like', "%{$this->search}%");
                  })
                  ->orWhereHas('usuario.persona', function($userQuery) {
                      $userQuery->where('nombres', 'like', "%{$this->search}%");
                  });
            });
        }

        if ($this->area_id) {
            $query->where('area_id', $this->area_id);
        }

        if ($this->estado) {
            $query->where('estado', $this->estado);
        }

        $tareas = $query->orderBy($this->sort_by, $this->sort_direction)->paginate(10);
        $areas = Area::activas()->ordenadas()->get();

        return view('livewire.poi.tareas-manager', [
            'tareas' => $tareas,
            'areas' => $areas
        ]);
    }
}
