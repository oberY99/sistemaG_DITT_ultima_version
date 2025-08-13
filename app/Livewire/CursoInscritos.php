<?php

namespace App\Livewire;

use App\Models\Curso;
use App\Models\CursoInscripcion;
use App\Models\Persona;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class CursoInscritos extends Component
{
    public int $cursoId;

    public array $form = [
        'id_persona' => null,
        'tipo_participante' => null,
        'fuente' => 'Interno',
        'observaciones' => null,
    ];
    public string $busqueda = '';
    public array $sugerencias = [];
    public bool $seleccionReciente = false;

    public function mount(int $cursoId): void
    {
        $this->cursoId = $cursoId;
    }

    public function updatedBusqueda(): void
    {
        $q = trim($this->busqueda);
        Log::info('CursoInscritos.updatedBusqueda', ['q' => $q]);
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
            ->get(['id_persona','nro_doc','nombres','correo'])
            ->map(fn($p) => ['id' => $p->id_persona, 'label' => $p->nro_doc.' - '.$p->nombres])
            ->toArray();
    }

    public function seleccionarPersona(int $id): void
    {
        \Gate::authorize('manage', \App\Models\Curso::findOrFail($this->cursoId));
        Log::info('CursoInscritos.seleccionarPersona', ['id_persona' => $id]);

        $persona = Persona::find($id);
        if (!$persona) {
            Log::warning('Persona not found', ['id' => $id]);
            return;
        }

        $this->form['id_persona'] = $id;
        $label = $persona->nro_doc . ' - ' . $persona->nombres;
        $this->busqueda = $label;
        $this->sugerencias = [];
        $this->seleccionReciente = true;


        $this->js("document.getElementById('busquedaInput').value = " . json_encode($label) . ";");
    }

    public function inscribir(): void
    {
        \Gate::authorize('manage', \App\Models\Curso::findOrFail($this->cursoId));
        Log::info('CursoInscritos.inscribir click', ['cursoId' => $this->cursoId, 'form' => $this->form]);
        if (!$this->form['id_persona']) {
            // Fallback: intentar resolver por el texto actual del buscador (DNI al inicio)
            $dni = preg_replace('/[^0-9]/', '', (string) $this->busqueda);
            if ($dni !== '') {
                $pp = Persona::where('nro_doc', 'like', $dni.'%')->first();
                if ($pp) {
                    $this->form['id_persona'] = $pp->id_persona;
                    Log::info('CursoInscritos.inscribir fallback resolved persona', ['id_persona' => $pp->id_persona]);
                }
            }
        }
        $this->validate([
            'form.id_persona' => ['required','integer','exists:persona,id_persona'],
            'form.tipo_participante' => ['required','string','max:50'],
            'form.fuente' => ['required','string','max:50'],

        ]);
        $p = Persona::findOrFail($this->form['id_persona']);
        CursoInscripcion::firstOrCreate([
            'id_curso' => $this->cursoId,
            'id_persona' => $p->id_persona,
        ], [
            'dni' => $p->nro_doc,
            'nombre' => $p->nombres,
            'correo' => $p->correo,
            'estado' => 'Inscrito',
            'fecha_inscripcion' => now()->toDateString(),
            'tipo_participante' => $this->form['tipo_participante'],
            'fuente' => $this->form['fuente'],
        ]);
        Log::info('CursoInscritos.inscribir OK');
        $this->dispatch('toast', type: 'success', message: 'Inscripción registrada');
        $this->form = [
            'id_persona' => null,
            'tipo_participante' => null,
            'fuente' => 'Interno',
            'observaciones' => null,
        ];
        $this->busqueda = '';
    }

    public function cambiarEstado(int $id, string $estado): void
    {
        \Gate::authorize('manage', \App\Models\Curso::findOrFail($this->cursoId));
        Log::info('CursoInscritos.cambiarEstado', ['id' => $id, 'estado' => $estado]);
        $ins = CursoInscripcion::where('id_curso', $this->cursoId)->findOrFail($id);
        $ins->update(['estado' => $estado]);
        $this->dispatch('toast', type: 'success', message: 'Estado actualizado');
    }

    public function quitar(int $id): void
    {
        \Gate::authorize('manage', \App\Models\Curso::findOrFail($this->cursoId));
        Log::info('CursoInscritos.quitar', ['id' => $id]);
        CursoInscripcion::where('id_curso', $this->cursoId)->findOrFail($id)->delete();
        $this->dispatch('toast', type: 'success', message: 'Inscrito removido');
    }

    public function render()
    {
        $curso = Curso::with(['inscripciones' => fn($q) => $q->orderByDesc('created_at')])->findOrFail($this->cursoId);
        \Gate::authorize('view', $curso);
        return view('livewire.curso-inscritos', compact('curso'));
    }
}


