<?php

namespace App\Livewire;

use App\Models\Persona;
use App\Models\Semillero;
use App\Models\SemilleroIntegrante;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class SemilleroIntegrantes extends Component
{
    public int $semilleroId;
    public string $busqueda = '';
    public array $sugerencias = [];
    public bool $seleccionReciente = false;
    public ?int $idPersona = null;

    public function updatedBusqueda(): void
    {
        $this->authorizeView();
        $q = trim($this->busqueda);
        if ($this->seleccionReciente) { $this->seleccionReciente = false; $this->sugerencias = []; return; }
        if ($q === '') { $this->sugerencias = []; $this->idPersona = null; return; }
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
        $this->authorizeManage();
        $p = Persona::findOrFail($id);
        $this->idPersona = $id;
        $label = $p->nro_doc.' - '.$p->nombres;
        $this->busqueda = $label;
        $this->sugerencias = [];
        $this->seleccionReciente = true;
        $this->js("document.getElementById('busquedaInput').value = " . json_encode($label) . ";");
    }

    public function agregar(): void
    {
        $this->authorizeManage();
        if (!$this->idPersona) {
            $dni = preg_replace('/[^0-9]/', '', (string)$this->busqueda);
            if ($dni !== '') {
                $pp = Persona::where('nro_doc', 'like', $dni.'%')->first();
                if ($pp) { $this->idPersona = $pp->id_persona; }
            }
        }
        $this->validate(['idPersona' => ['required','integer','exists:persona,id_persona']]);
        $s = Semillero::findOrFail($this->semilleroId);
        $p = Persona::findOrFail($this->idPersona);
        $defaults = [
            'dni' => $p->nro_doc,
            'nombre' => $p->nombres,
            'correo' => $p->correo,
            'rol' => 'Miembro',
            'fecha_inicio' => now()->toDateString(),
            'fecha_ingreso' => now()->toDateString(),
            'activo' => true,
        ];
        $insert = [];
        foreach ($defaults as $col => $val) {
            if (Schema::hasColumn('semillero_integrante', $col)) {
                $insert[$col] = $val;
            }
        }
        // Compatibilidad: algunos esquemas requieren id_rol_proyecto no nulo
        if (Schema::hasColumn('semillero_integrante', 'id_rol_proyecto') && !isset($insert['id_rol_proyecto'])) {
            $insert['id_rol_proyecto'] = 1; // 1 = Miembro genérico
        }
        SemilleroIntegrante::firstOrCreate([
            'id_semillero' => $s->id_semillero,
            'id_persona' => $p->id_persona,
        ], $insert);
        $this->dispatch('toast', type: 'success', message: 'Integrante agregado');
        $this->idPersona = null; $this->busqueda = ''; $this->sugerencias = [];
    }

    public function quitar(int $idIntegrante): void
    {
        $this->authorizeManage();
        $i = SemilleroIntegrante::where('id_semillero', $this->semilleroId)->findOrFail($idIntegrante);
        $i->delete();
        $this->dispatch('toast', type: 'success', message: 'Integrante removido');
    }

    public function render()
    {
        $semillero = Semillero::with(['integrantesTodos' => fn($q) => $q->orderByDesc('created_at'), 'integrantesTodos.persona'])->findOrFail($this->semilleroId);
        $this->authorize('view', $semillero);
        return view('livewire.semillero-integrantes', compact('semillero'));
    }

    private function authorizeView(): void
    {
        $semillero = Semillero::findOrFail($this->semilleroId);
        \Gate::authorize('view', $semillero);
    }

    private function authorizeManage(): void
    {
        $semillero = Semillero::findOrFail($this->semilleroId);
        \Gate::authorize('manage', $semillero);
    }
}


