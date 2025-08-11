<?php

namespace App\Livewire;

use App\Models\ActividadFormativa;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Log;

class ActividadesListado extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    public ?int $editingId = null;
    public bool $onlyForm = false;
    public array $form = [
        'nombre' => '',
        'descripcion' => '',
        'tipo' => 'Taller',
        'modalidad' => 'Presencial',
        'fecha' => null,
        'duracion_horas' => null,
        'cupos' => null,
        'estado' => 'Programado',
    ];
    public bool $showModal = false;
    public bool $showForm = false;

    // KPIs
    public int $kpiTotal = 0;
    public int $kpiProgramadas = 0;
    public int $kpiEnCurso = 0;
    public int $kpiFinalizadas = 0;

    // Filtros
    public string $filtroEstado = '';
    public string $filtroModalidad = '';
    public ?string $filtroDesde = null;
    public ?string $filtroHasta = null;
    public bool $soloActivos = false;

    public function updatingFiltroEstado(){ $this->resetPage(); }
    public function updatingFiltroModalidad(){ $this->resetPage(); }
    public function updatingFiltroDesde(){ $this->resetPage(); }
    public function updatingFiltroHasta(){ $this->resetPage(); }
    public function updatingSoloActivos(){ $this->resetPage(); }

    public function updatingSearch(){ $this->resetPage(); }

    public function mount(bool $startInForm = false, bool $onlyForm = false, ?int $editingId = null): void
    {
        Log::info('Livewire ActividadesListado mounted', ['startInForm' => $startInForm, 'onlyForm' => $onlyForm, 'editingId' => $editingId]);
        $this->onlyForm = $onlyForm;
        $this->editingId = $editingId;
        if ($startInForm) {
            if ($this->editingId) {
                $this->openEdit($this->editingId);
            } else {
                $this->openCreate();
            }
        }
    }

    public function render()
    {
        $this->kpiTotal = (int) ActividadFormativa::count();
        $this->kpiProgramadas = (int) ActividadFormativa::where('estado','Programado')->count();
        $this->kpiEnCurso = (int) ActividadFormativa::where('estado','En curso')->count();
        $this->kpiFinalizadas = (int) ActividadFormativa::where('estado','Finalizado')->count();

        $actividades = collect();
        if (!$this->onlyForm) {
            $query = ActividadFormativa::query()->orderByDesc('created_at');
            if ($this->soloActivos) {
                $query->where('activo', true);
            }
            if ($this->filtroEstado !== '') {
                $query->where('estado', $this->filtroEstado);
            }
            if ($this->filtroModalidad !== '') {
                $query->where('modalidad', $this->filtroModalidad);
            }
            if ($this->filtroDesde) {
                $query->whereDate('fecha', '>=', $this->filtroDesde);
            }
            if ($this->filtroHasta) {
                $query->whereDate('fecha', '<=', $this->filtroHasta);
            }
            if ($this->search) {
                $query->where(function($q){
                    $q->where('nombre','like','%'.$this->search.'%')
                      ->orWhere('codigo','like','%'.$this->search.'%');
                });
            }
            $actividades = $query->paginate($this->perPage);
        }
        return view('livewire.actividades-listado', compact('actividades'));
    }

    public function openCreate(): void
    {
        Log::info('Livewire ActividadesListado: openCreate clicked');
        $this->editingId = null;
        $this->form = [
            'nombre' => '',
            'descripcion' => '',
            'tipo' => 'Taller',
            'modalidad' => 'Presencial',
            'fecha' => now()->toDateString(),
            'duracion_horas' => 4,
            'cupos' => 50,
            'estado' => 'Programado',
        ];
        $this->showForm = true;
        Log::info('Livewire ActividadesListado: showForm set to true');
        $this->dispatch('form-opened');
    }

    public function openEdit(int $id): void
    {
        Log::info('Livewire ActividadesListado: openEdit', ['id' => $id]);
        $a = ActividadFormativa::findOrFail($id);
        $this->editingId = $id;
        $this->form = [
            'nombre' => $a->nombre,
            'descripcion' => $a->descripcion,
            'tipo' => $a->tipo,
            'modalidad' => $a->modalidad,
            'fecha' => optional($a->fecha)->toDateString(),
            'duracion_horas' => $a->duracion_horas,
            'cupos' => $a->cupos,
            'estado' => $a->estado,
        ];
        $this->showForm = true;
        $this->dispatch('form-opened');
    }

    public function save(): void
    {
        Log::info('Livewire ActividadesListado: save called', ['editingId' => $this->editingId]);
        $this->validate([
            'form.nombre' => ['required','string','max:255'],
            'form.descripcion' => ['nullable','string'],
            'form.tipo' => ['required','string','max:50'],
            'form.modalidad' => ['required','string','max:50'],
            'form.fecha' => ['nullable','date'],
            'form.duracion_horas' => ['nullable','integer','min:1'],
            'form.cupos' => ['nullable','integer','min:1'],
            'form.estado' => ['required','string','max:50'],
        ]);

        if ($this->editingId) {
            $a = ActividadFormativa::findOrFail($this->editingId);
            $a->update($this->form);
        } else {
            $data = $this->form;
            $data['codigo'] = ActividadFormativa::generarCodigo();
            ActividadFormativa::create($data);
        }

        $this->dispatch('toast', type: 'success', message: 'Actividad guardada');
        Log::info('Livewire ActividadesListado: saved OK');
        if ($this->onlyForm) {
            $this->redirectRoute('proyectos.actividades', navigate: true);
            return;
        }
        $this->showForm = false;
    }

    public function toggleEstado(int $id): void
    {
        Log::info('Livewire ActividadesListado: toggleEstado', ['id' => $id]);
        $a = ActividadFormativa::findOrFail($id);
        $a->update(['activo' => !$a->activo]);
        $this->dispatch('toast', type: 'success', message: 'Estado de actividad actualizado');
    }

    public function confirmDelete(int $id): void
    {
        $this->dispatch('swal:confirm', [
            'id' => $id,
            'title' => '¿Eliminar actividad?',
            'text' => 'Esta acción no se puede deshacer',
            'confirmText' => 'Sí, eliminar',
        ]);
    }

    public function delete(int $id): void
    {
        $a = ActividadFormativa::findOrFail($id);
        $a->delete();
        $this->dispatch('toast', type: 'success', message: 'Actividad eliminada');
    }
}
