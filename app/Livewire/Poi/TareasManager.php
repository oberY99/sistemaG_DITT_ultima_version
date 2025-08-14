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
    public ?string $desde = null;
    public ?string $hasta = null;
    public bool $soloActivos = false;

    // KPIs
    public int $kpiTotal = 0;
    public int $kpiPendientes = 0;
    public int $kpiEnProgreso = 0;
    public int $kpiCompletadas = 0;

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

    public function updatingDesde()
    {
        $this->resetPage();
    }

    public function updatingHasta()
    {
        $this->resetPage();
    }

    public function updatingSoloActivos()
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
        // Solo autenticados pueden ver
        if (!auth()->check()) {
            abort(403);
        }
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

        // Restringir por áreas internas asignadas al usuario (excepto admin/superadmin y cuentas núcleo)
        $user = auth()->user();
        if ($user) {
            $roleId = (int)($user->id_rol_usuario ?? 0);
            $username = strtolower((string)($user->username ?? ''));
            $esSuperAdmin = ($roleId === 5) || in_array($username, ['ober','ever'], true);
        }
        if ($user && !$esSuperAdmin && (($user->id_rol_usuario ?? null) !== 1)) {
            // Si el usuario tiene áreas vinculadas, filtrar por ellas
            if (method_exists($user, 'areas')) {
                $userAreaIds = $user->areas()->pluck('id');
                if ($userAreaIds->isNotEmpty()) {
                    $query->whereIn('area_id', $userAreaIds);
                }
            }
        }

        if (!empty($this->desde)) {
            $query->whereDate('fecha_limite', '>=', $this->desde);
        }
        if (!empty($this->hasta)) {
            $query->whereDate('fecha_limite', '<=', $this->hasta);
        }
        if ($this->soloActivos) {
            $query->where('activo', 1);
        }

        $tareas = $query->orderBy($this->sort_by, $this->sort_direction)->paginate(10);
        $areas = Area::activas()->ordenadas()->get();

        // KPIs globales (no filtran por búsqueda para dar visión general como Cursos/Actividades)
        $this->kpiTotal = (int) PoiTarea::count();
        $this->kpiPendientes = (int) PoiTarea::where('estado', 'pendiente')->count();
        $this->kpiEnProgreso = (int) PoiTarea::where('estado', 'en_progreso')->count();
        $this->kpiCompletadas = (int) PoiTarea::where('estado', 'completado')->count();

        return view('livewire.poi.tareas-manager', [
            'tareas' => $tareas,
            'areas' => $areas
        ]);
    }
}
