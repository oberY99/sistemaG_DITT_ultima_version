<?php

namespace App\Livewire;

use App\Models\ActividadFormativa;
use App\Models\ActividadHorario;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class ActividadCronograma extends Component
{
    public int $actividadId;
    public array $form = [
        'fecha' => '',
        'hora_inicio' => '',
        'hora_fin' => '',
        'modalidad' => 'Presencial',
        'aula_o_lugar' => null,
        'enlace_virtual' => null,
    ];

    public function mount(int $actividadId): void
    {
        $this->actividadId = $actividadId;
        Log::info('ActividadCronograma mounted', ['actividadId' => $actividadId]);
    }

    private function hayTraslape(string $fecha, string $inicio, string $fin): bool
    {
        $sesiones = ActividadHorario::where('id_actividad_formativa', $this->actividadId)
            ->whereDate('fecha', $fecha)->get();
        foreach ($sesiones as $s) {
            $a1 = $inicio; $b1 = $fin; $a2 = (string)$s->hora_inicio; $b2 = (string)$s->hora_fin;
            if ($a1 < $b2 && $a2 < $b1) return true; // traslape si intervalos se intersectan
        }
        return false;
    }

    public function guardar(): void
    {
        \Gate::authorize('manage', \App\Models\ActividadFormativa::findOrFail($this->actividadId));
        $this->validate([
            'form.fecha' => ['required','date'],
            'form.hora_inicio' => ['required'],
            'form.hora_fin' => ['required','after:form.hora_inicio'],
            'form.modalidad' => ['required','string','max:50'],
        ]);
        if ($this->hayTraslape($this->form['fecha'], $this->form['hora_inicio'], $this->form['hora_fin'])) {
            $this->dispatch('toast', type: 'warning', message: 'Existe un traslape con otra sesión en la misma fecha.');
            return;
        }
        ActividadHorario::create(array_merge($this->form, [ 'id_actividad_formativa' => $this->actividadId ]));
        $this->dispatch('toast', type: 'success', message: 'Sesión creada');
        $this->form = [
            'fecha' => '', 'hora_inicio' => '', 'hora_fin' => '', 'modalidad' => 'Presencial', 'aula_o_lugar' => null, 'enlace_virtual' => null
        ];
    }

    public function eliminar(int $id): void
    {
        \Gate::authorize('manage', \App\Models\ActividadFormativa::findOrFail($this->actividadId));
        $h = ActividadHorario::where('id_actividad_formativa', $this->actividadId)->findOrFail($id);
        $h->delete();
        $this->dispatch('toast', type: 'success', message: 'Sesión eliminada');
    }

    public function render()
    {
        $actividad = ActividadFormativa::with('horarios')->findOrFail($this->actividadId);
        \Gate::authorize('view', $actividad);
        return view('livewire.actividad-cronograma', compact('actividad'));
    }
}


