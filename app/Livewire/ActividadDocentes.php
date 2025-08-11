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
        if ($this->seleccionReciente) { $this->seleccionReciente = false; $this->sugerencias = []; return; }
        if ($q === '') { $this->sugerencias = []; return; }
        $this->sugerencias = Persona::query()
            ->when(is_numeric($q), fn($qq) => $qq->where('nro_doc', 'like', "%$q%"))
            ->orWhere('nombres', 'like', "%$q%")
            ->orderBy('nombres')->limit(10)
            ->get(['id_persona','nro_doc','nombres'])
            ->map(fn($p) => ['id' => $p->id_persona, 'label' => $p->nro_doc.' - '.$p->nombres])
            ->toArray();
    }

    public function seleccionarPersona(int $id): void
    {
        $p = Persona::findOrFail($id);
        $this->form['id_persona'] = $id;
        $this->busqueda = $p->nro_doc.' - '.$p->nombres;
        $this->sugerencias = [];
        $this->seleccionReciente = true;
    }

    public function agregar(): void
    {
        if (!$this->form['id_persona']) {
            $dni = preg_replace('/[^0-9]/', '', (string) $this->busqueda);
            if ($dni !== '') {
                $p = Persona::where('nro_doc','like',$dni.'%')->first();
                if ($p) $this->form['id_persona'] = $p->id_persona;
            }
        }
        $this->validate([
            'form.id_persona' => ['required','integer','exists:persona,id_persona'],
            'form.rol' => ['required','string','max:50'],
            'form.horas_asignadas' => ['nullable','integer','min:1'],
            'form.remuneracion' => ['nullable','numeric','min:0'],
        ]);
        $actividad = ActividadFormativa::findOrFail($this->actividadId);
        // relación many-to-many con pivot
        $actividad->belongsToMany(Persona::class, 'actividad_docente', 'id_actividad_formativa', 'id_persona')
            ->withPivot(['rol','horas_asignadas','remuneracion','observaciones'])->syncWithoutDetaching([
                $this->form['id_persona'] => [
                    'rol' => $this->form['rol'],
                    'horas_asignadas' => $this->form['horas_asignadas'],
                    'remuneracion' => $this->form['remuneracion'],
                    'observaciones' => $this->form['observaciones'],
                ]
            ]);
        $this->dispatch('toast', type: 'success', message: 'Docente agregado');
        $this->form = ['id_persona'=>null,'rol'=>'Facilitador','horas_asignadas'=>null,'remuneracion'=>null,'observaciones'=>null];
        $this->busqueda = '';
    }

    public function quitar(int $id_persona): void
    {
        $actividad = ActividadFormativa::findOrFail($this->actividadId);
        $actividad->belongsToMany(Persona::class, 'actividad_docente', 'id_actividad_formativa', 'id_persona')->detach($id_persona);
        $this->dispatch('toast', type: 'success', message: 'Docente removido');
    }

    public function render()
    {
        $actividad = ActividadFormativa::with(['inscripciones'])->findOrFail($this->actividadId);
        // cargar docentes actuales
        $docentes = \DB::table('actividad_docente as ad')
            ->join('persona as p','p.id_persona','=','ad.id_persona')
            ->select('p.id_persona','p.nro_doc','p.nombres','ad.rol','ad.horas_asignadas','ad.remuneracion')
            ->where('ad.id_actividad_formativa', $this->actividadId)
            ->orderBy('p.nombres')->get();
        return view('livewire.actividad-docentes', compact('actividad','docentes'));
    }
}


