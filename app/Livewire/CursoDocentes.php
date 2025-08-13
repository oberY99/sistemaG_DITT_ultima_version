<?php

namespace App\Livewire;

use App\Models\Curso;
use App\Models\Persona;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Livewire\Component;

class CursoDocentes extends Component
{
    public int $cursoId;

    public array $form = [
        'id_persona' => null,
        'rol' => 'Principal',
        'horas_asignadas' => null,
        'remuneracion' => null,
        'observaciones' => null,
    ];

    public string $busqueda = '';
    public array $sugerencias = [];
    public bool $seleccionReciente = false;

    public function mount(int $cursoId): void
    {
        $this->cursoId = $cursoId;
        Log::info('CursoDocentes mounted', ['cursoId' => $cursoId]);
    }

    public function updatedBusqueda(): void
    {
        $q = trim($this->busqueda);
        Log::info('CursoDocentes.updatedBusqueda', ['q' => $q]);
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
            ->orderBy('nombres')->limit(10)
            ->get(['id_persona', 'nro_doc', 'nombres'])
            ->map(fn($p) => ['id' => $p->id_persona, 'label' => $p->nro_doc.' - '.$p->nombres])
            ->toArray();
    }

    public function seleccionarPersona(int $id): void  // Remove the $label parameter
    {
        \Gate::authorize('manage', \App\Models\Curso::findOrFail($this->cursoId));
        Log::info('CursoDocentes.seleccionarPersona', ['id_persona' => $id]);

        $persona = Persona::find($id);
        if (!$persona) {
            Log::warning('Persona not found', ['id' => $id]);
            return;
        }

        $this->form['id_persona'] = $id;
        $label = $persona->nro_doc . ' - ' . $persona->nombres;  // Build the label here
        $this->busqueda = $label; // Backend update (for reactivity)
        $this->sugerencias = [];  // Clear suggestions
        $this->seleccionReciente = true; // Prevent re-triggering

        // Force client-side input update with JS
        $this->js("document.getElementById('busquedaInput').value = " . json_encode($label) . ";");
    }

    public function agregar(): void
    {
        \Gate::authorize('manage', \App\Models\Curso::findOrFail($this->cursoId));
        Log::info('CursoDocentes.agregar click', ['cursoId' => $this->cursoId, 'form' => $this->form]);
        // Fallback antes de validar: si no quedó seteada la selección, intentar con el DNI del input
        if (!$this->form['id_persona']) {
            $dni = preg_replace('/[^0-9]/', '', (string) $this->busqueda);
            if ($dni !== '') {
                $p = Persona::where('nro_doc', 'like', $dni.'%')->first();
                if ($p) {
                    $this->form['id_persona'] = $p->id_persona;
                    Log::info('CursoDocentes.agregar fallback resolved persona', ['id_persona' => $p->id_persona]);
                }
            }
        }
        $this->validate([
            'form.id_persona' => ['required','integer','exists:persona,id_persona'],
            'form.rol' => ['required','string','max:50'],
            'form.horas_asignadas' => ['nullable','integer','min:1'],
            'form.remuneracion' => ['nullable','numeric','min:0'],
        ]);
        $curso = Curso::findOrFail($this->cursoId);
        $curso->docentes()->syncWithoutDetaching([
            $this->form['id_persona'] => [
                'rol' => $this->form['rol'],
                'horas_asignadas' => $this->form['horas_asignadas'],
                'remuneracion' => $this->form['remuneracion'],
                'observaciones' => $this->form['observaciones'],
            ]
        ]);
        Log::info('CursoDocentes.agregar OK');
        $this->dispatch('toast', type: 'success', message: 'Docente asignado');
        $this->form = [
            'id_persona' => null,
            'rol' => 'Principal',
            'horas_asignadas' => null,
            'remuneracion' => null,
            'observaciones' => null,
        ];
        $this->busqueda = '';
    }

    public function quitar(int $id_persona): void
    {
        \Gate::authorize('manage', \App\Models\Curso::findOrFail($this->cursoId));
        $curso = Curso::findOrFail($this->cursoId);
        $curso->docentes()->detach($id_persona);
        $this->dispatch('toast', type: 'success', message: 'Docente removido');
    }

    public function render()
    {
        $curso = Curso::with('docentes')->findOrFail($this->cursoId);
        \Gate::authorize('view', $curso);
        return view('livewire.curso-docentes', [
            'curso' => $curso,
        ]);
    }
}


