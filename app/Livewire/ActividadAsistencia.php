<?php

namespace App\Livewire;

use App\Models\ActividadAsistencia as Asistencia;
use App\Models\ActividadFormativa;
use Livewire\Component;

class ActividadAsistencia extends Component
{
    public int $actividadId;

    public function mount(int $actividadId): void
    {
        $this->actividadId = $actividadId;
    }

    public function toggle(int $inscripcionId, int $horarioId): void
    {
        $as = Asistencia::firstOrCreate([
            'id_actividad_inscripcion' => $inscripcionId,
            'id_actividad_horario' => $horarioId,
        ]);
        $as->update(['asistio' => !$as->asistio]);
    }

    public function render()
    {
        $actividad = ActividadFormativa::with(['inscripciones','horarios'])->findOrFail($this->actividadId);
        return view('livewire.actividad-asistencia', compact('actividad'));
    }
}


