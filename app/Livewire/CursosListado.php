<?php

namespace App\Livewire;

use App\Models\Curso;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Log;

class CursosListado extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    public ?int $editingId = null;
    public bool $onlyForm = false;
    public array $form = [
        'nombre' => '',
        'descripcion' => '',
        'modalidad' => 'Presencial',
        'fecha_inicio' => null,
        'fecha_fin' => null,
        'duracion_horas' => null,
        'cupos' => null,
        'estado' => 'Programado',
    ];
    public bool $showModal = false;
    public bool $showForm = false;

    // KPIs
    public int $kpiTotal = 0;
    public int $kpiProgramados = 0;
    public int $kpiEnCurso = 0;
    public int $kpiFinalizados = 0;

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
        Log::info('Livewire CursosListado mounted', ['startInForm' => $startInForm, 'onlyForm' => $onlyForm, 'editingId' => $editingId]);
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
        // KPIs globales (no filtrados)
        $this->kpiTotal = (int) Curso::count();
        $this->kpiProgramados = (int) Curso::where('estado','Programado')->count();
        $this->kpiEnCurso = (int) Curso::where('estado','En curso')->count();
        $this->kpiFinalizados = (int) Curso::where('estado','Finalizado')->count();

        $cursos = collect();
        if (!$this->onlyForm) {
            $query = Curso::query()->orderByDesc('created_at');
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
                $query->whereDate('fecha_inicio', '>=', $this->filtroDesde);
            }
            if ($this->filtroHasta) {
                $query->whereDate('fecha_fin', '<=', $this->filtroHasta);
            }
            if ($this->search) {
                $query->where(function($q){
                    $q->where('nombre','like','%'.$this->search.'%')
                      ->orWhere('codigo','like','%'.$this->search.'%');
                });
            }
            $cursos = $query->paginate($this->perPage);
        }
        return view('livewire.cursos-listado', compact('cursos'));
    }

    public function openCreate(): void
    {
        Log::info('Livewire CursosListado: openCreate clicked');
        $this->editingId = null;
        $this->form = [
            'nombre' => '',
            'descripcion' => '',
            'modalidad' => 'Presencial',
            'fecha_inicio' => now()->toDateString(),
            'fecha_fin' => null,
            'duracion_horas' => 8,
            'cupos' => 30,
            'estado' => 'Programado',
        ];
        $this->showForm = true;
        Log::info('Livewire CursosListado: showForm set to true');
        $this->dispatch('form-opened');
    }

    public function openEdit(int $id): void
    {
        Log::info('Livewire CursosListado: openEdit', ['id' => $id]);
        $curso = Curso::findOrFail($id);
        $this->editingId = $id;
        $this->form = [
            'nombre' => $curso->nombre,
            'descripcion' => $curso->descripcion,
            'modalidad' => $curso->modalidad,
            'fecha_inicio' => optional($curso->fecha_inicio)->toDateString(),
            'fecha_fin' => optional($curso->fecha_fin)->toDateString(),
            'duracion_horas' => $curso->duracion_horas,
            'cupos' => $curso->cupos,
            'estado' => $curso->estado,
        ];
        $this->showForm = true;
        $this->dispatch('form-opened');
    }

    public function save(): void
    {
        Log::info('Livewire CursosListado: save called', ['editingId' => $this->editingId]);
        $this->validate([
            'form.nombre' => ['required','string','max:255'],
            'form.descripcion' => ['nullable','string'],
            'form.modalidad' => ['required','string','max:50'],
            'form.fecha_inicio' => ['nullable','date'],
            'form.fecha_fin' => ['nullable','date','after_or_equal:form.fecha_inicio'],
            'form.duracion_horas' => ['nullable','integer','min:1'],
            'form.cupos' => ['nullable','integer','min:1'],
            'form.estado' => ['required','string','max:50'],
        ]);

        if ($this->editingId) {
            $curso = Curso::findOrFail($this->editingId);
            $curso->update($this->form);
        } else {
            $data = $this->form;
            $data['codigo'] = Curso::generarCodigo();
            Curso::create($data);
        }

        $this->dispatch('toast', type: 'success', message: 'Curso guardado');
        Log::info('Livewire CursosListado: saved OK');
        if ($this->onlyForm) {
            // En página dedicada, redirigir al listado
            $this->redirectRoute('proyectos.cursos', navigate: true);
            return;
        }
        // En listado, solo cerrar el formulario
        $this->showForm = false;
    }

    public function toggleEstado(int $id): void
    {
        Log::info('Livewire CursosListado: toggleEstado', ['id' => $id]);
        $c = Curso::findOrFail($id);
        $c->update(['activo' => !$c->activo]);
        $this->dispatch('toast', type: 'success', message: 'Estado del curso actualizado');
    }

    public function confirmDelete(int $id): void
    {
        $this->dispatch('swal:confirm', [
            'id' => $id,
            'title' => '¿Eliminar curso?',
            'text' => 'Esta acción no se puede deshacer',
            'confirmText' => 'Sí, eliminar',
        ]);
    }

    public function delete(int $id): void
    {
        $curso = Curso::findOrFail($id);
        $curso->delete();
        $this->dispatch('toast', type: 'success', message: 'Curso eliminado');
    }
}
