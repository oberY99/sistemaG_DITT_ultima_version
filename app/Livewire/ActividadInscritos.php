<?php

namespace App\Livewire;

use App\Models\ActividadFormativa;
use App\Models\ActividadInscripcion;
use App\Models\Persona;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class ActividadInscritos extends Component
{
    public int $actividadId;
    public string $busqueda = '';
    public array $sugerencias = [];
    public bool $seleccionReciente = false;
    public array $form = [
        'id_persona' => null,
        'tipo_participante' => null,
        'fuente' => 'Interno',
    ];

    public function mount(int $actividadId): void
    {
        $this->actividadId = $actividadId;
    }

    public function updatedBusqueda(): void
    {
        $q = trim($this->busqueda);
        if ($this->seleccionReciente) { $this->seleccionReciente = false; $this->sugerencias = []; return; }
        if ($q === '') { $this->sugerencias = []; return; }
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
        \Gate::authorize('manage', \App\Models\ActividadFormativa::findOrFail($this->actividadId));
        $p = Persona::findOrFail($id);
        $this->form['id_persona'] = $id;
        $label = $p->nro_doc.' - '.$p->nombres;
        $this->busqueda = $label;
        $this->sugerencias = [];
        $this->seleccionReciente = true;
        // Forzar actualización visual inmediata como en Cursos
        $this->js("document.getElementById('busquedaInput').value = " . json_encode($label) . ";");
    }

    public function inscribir(): void
    {
        \Gate::authorize('manage', \App\Models\ActividadFormativa::findOrFail($this->actividadId));
        Log::info('ActividadInscritos.inscribir click', ['actividadId' => $this->actividadId, 'form' => $this->form]);
        if (!$this->form['id_persona']) {
            $dni = preg_replace('/[^0-9]/', '', (string) $this->busqueda);
            if ($dni !== '') {
                $pp = Persona::where('nro_doc','like',$dni.'%')->first();
                if ($pp) { $this->form['id_persona'] = $pp->id_persona; }
            }
        }
        $this->validate([
            'form.id_persona' => ['required','integer','exists:persona,id_persona'],
            'form.tipo_participante' => ['required','string','max:50'],
            'form.fuente' => ['required','string','max:50'],
        ]);
        $p = Persona::findOrFail($this->form['id_persona']);
        ActividadInscripcion::firstOrCreate([
            'id_actividad_formativa' => $this->actividadId,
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
        $this->dispatch('toast', type: 'success', message: 'Inscripción registrada');
        $this->form = ['id_persona'=>null,'tipo_participante'=>null,'fuente'=>'Interno'];
        $this->busqueda = '';
    }

    public function cambiarEstado(int $id, string $estado): void
    {
        \Gate::authorize('manage', \App\Models\ActividadFormativa::findOrFail($this->actividadId));
        $ins = ActividadInscripcion::where('id_actividad_formativa', $this->actividadId)->findOrFail($id);
        $ins->update(['estado' => $estado]);
        $this->dispatch('toast', type: 'success', message: 'Estado actualizado');
    }

    public function quitar(int $id): void
    {
        \Gate::authorize('manage', \App\Models\ActividadFormativa::findOrFail($this->actividadId));
        ActividadInscripcion::where('id_actividad_formativa', $this->actividadId)->findOrFail($id)->delete();
        $this->dispatch('toast', type: 'success', message: 'Inscrito removido');
    }

    public function render()
    {
        $actividad = ActividadFormativa::with(['inscripciones' => fn($q) => $q->orderByDesc('created_at')])->findOrFail($this->actividadId);
        \Gate::authorize('view', $actividad);
        return view('livewire.actividad-inscritos', compact('actividad'));
    }
}


