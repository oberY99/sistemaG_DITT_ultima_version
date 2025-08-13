<?php

namespace App\Livewire;

use App\Models\ActividadFormativa;
use App\Models\Persona;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class ActividadDocentes extends Component
{
    public int $actividadId;
    public string $busqueda = '';
    public array $sugerencias = [];
    public bool $seleccionReciente = false;
    public array $form = [
        'id_persona' => null,
        'rol' => 'Facilitador',
        'horas_asignadas' => null,
        'remuneracion' => null,
        'observaciones' => null,
    ];

    public function mount(int $actividadId): void
    {
        $this->actividadId = $actividadId;
        Log::info('ActividadDocentes mounted', ['actividadId' => $actividadId]);
    }

    public function updatedBusqueda(): void
    {
        $q = trim($this->busqueda);
        Log::info('ActividadDocentes.updatedBusqueda', ['q' => $q]);
        if ($this->seleccionReciente) {
            $this->seleccionReciente = false;
            $this->sugerencias = [];
            return;
        }
        if ($q === '') {
            $this->sugerencias = [];
            $this->form['id_persona'] = null;
            return;
        }
        $this->sugerencias = Persona::query()
            ->when(is_numeric($q), fn($qq) => $qq->where('nro_doc', 'like', "%$q%"))
            ->orWhere('nombres', 'like', "%$q%")
            ->orderBy('nombres')
            ->limit(10)
            ->get(['id_persona', 'nro_doc', 'nombres'])
            ->map(fn($p) => ['id' => $p->id_persona, 'label' => $p->nro_doc . ' - ' . $p->nombres])
            ->toArray();
    }

    public function seleccionarPersona(int $id): void
    {
        \Gate::authorize('manage', \App\Models\ActividadFormativa::findOrFail($this->actividadId));
        Log::info('ActividadDocentes.seleccionarPersona', ['id_persona' => $id]);
        $persona = Persona::find($id);
        if (!$persona) {
            Log::warning('Persona not found', ['id' => $id]);
            $this->addError('form.id_persona', 'Persona no encontrada.');
            return;
        }
        $this->form['id_persona'] = $id;
        $label = $persona->nro_doc . ' - ' . $persona->nombres;
        $this->busqueda = $label;
        $this->sugerencias = [];
        $this->seleccionReciente = true;
        // Fuerza actualización visual inmediata con $this->js() (mismo comportamiento que en cursos)
        $this->js("document.getElementById('busquedaInput').value = " . json_encode($label) . ";");
    }

    public function agregar(): void
    {
        \Gate::authorize('manage', \App\Models\ActividadFormativa::findOrFail($this->actividadId));
        if (!$this->form['id_persona']) {
            $dni = preg_replace('/[^0-9]/', '', (string) $this->busqueda);
            if ($dni !== '') {
                $p = Persona::where('nro_doc', 'like', $dni . '%')->first();
                if ($p) {
                    $this->form['id_persona'] = $p->id_persona;
                } else {
                    $this->addError('form.id_persona', 'No se encontró una persona con el DNI ingresado.');
                    return;
                }
            } else {
                $this->addError('form.id_persona', 'Debe seleccionar o ingresar un DNI válido.');
                return;
            }
        }
        $this->validate([
            'form.id_persona' => ['required', 'integer', 'exists:persona,id_persona'],
            'form.rol' => ['required', 'string', 'max:50'],
            'form.horas_asignadas' => ['nullable', 'integer', 'min:1'],
            'form.remuneracion' => ['nullable', 'numeric', 'min:0'],
        ]);
        $actividad = ActividadFormativa::findOrFail($this->actividadId);
        $actividad->belongsToMany(Persona::class, 'actividad_docente', 'id_actividad_formativa', 'id_persona')
            ->withPivot(['rol', 'horas_asignadas', 'remuneracion', 'observaciones'])
            ->syncWithoutDetaching([
                $this->form['id_persona'] => [
                    'rol' => $this->form['rol'],
                    'horas_asignadas' => $this->form['horas_asignadas'],
                    'remuneracion' => $this->form['remuneracion'],
                    'observaciones' => $this->form['observaciones'],
                ]
            ]);
        Log::info('ActividadDocentes.agregar', ['actividadId' => $this->actividadId, 'form' => $this->form]);
        $this->dispatch('toast', type: 'success', message: 'Docente agregado');
        $this->form = [
            'id_persona' => null,
            'rol' => 'Facilitador',
            'horas_asignadas' => null,
            'remuneracion' => null,
            'observaciones' => null,
        ];
        $this->busqueda = '';
    }

    public function quitar(int $id_persona): void
    {
        \Gate::authorize('manage', \App\Models\ActividadFormativa::findOrFail($this->actividadId));
        $actividad = ActividadFormativa::findOrFail($this->actividadId);
        $actividad->belongsToMany(Persona::class, 'actividad_docente', 'id_actividad_formativa', 'id_persona')->detach($id_persona);
        $this->dispatch('toast', type: 'success', message: 'Docente removido');
    }

    public function render()
    {
        $actividad = ActividadFormativa::with(['inscripciones'])->findOrFail($this->actividadId);
        \Gate::authorize('view', $actividad);
        $docentes = \DB::table('actividad_docente as ad')
            ->join('persona as p', 'p.id_persona', '=', 'ad.id_persona')
            ->select('p.id_persona', 'p.nro_doc', 'p.nombres', 'ad.rol', 'ad.horas_asignadas', 'ad.remuneracion', 'ad.observaciones')
            ->where('ad.id_actividad_formativa', $this->actividadId)
            ->orderBy('p.nombres')
            ->get();
        Log::info('ActividadDocentes.render', ['actividadId' => $this->actividadId, 'docentes' => $docentes->toArray()]);
        return view('livewire.actividad-docentes', compact('actividad', 'docentes'));
    }
}
