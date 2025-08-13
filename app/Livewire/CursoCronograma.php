<?php

namespace App\Livewire;

use App\Models\Curso;
use App\Models\CursoHorario;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class CursoCronograma extends Component
{
    public int $cursoId;
    public array $form = [
        'fecha' => '',
        'hora_inicio' => '',
        'hora_fin' => '',
        'modalidad' => 'Presencial',
        'aula_o_lugar' => null,
        'enlace_virtual' => null,
    ];

    public function mount(int $cursoId): void
    {
        $this->cursoId = $cursoId;
        Log::info('CursoCronograma mounted', ['cursoId' => $cursoId]);
    }

    public function guardar(): void
    {
        \Gate::authorize('manage', \App\Models\Curso::findOrFail($this->cursoId));
        Log::info('CursoCronograma.guardar', $this->form);
        $this->validate([
            'form.fecha' => ['required','date'],
            'form.hora_inicio' => ['required'],
            'form.hora_fin' => ['required','after:form.hora_inicio'],
            'form.modalidad' => ['required','string','max:50'],
        ]);

        // Validar traslapes en misma fecha
        $sesiones = CursoHorario::where('id_curso', $this->cursoId)
            ->whereDate('fecha', $this->form['fecha'])->get();
        foreach ($sesiones as $s) {
            $a1 = $this->form['hora_inicio'];
            $b1 = $this->form['hora_fin'];
            $a2 = (string)$s->hora_inicio;
            $b2 = (string)$s->hora_fin;
            if ($a1 < $b2 && $a2 < $b1) {
                $this->dispatch('toast', type: 'warning', message: 'Existe un traslape con otra sesión en la misma fecha.');
                return;
            }
        }

        CursoHorario::create(array_merge($this->form, [ 'id_curso' => $this->cursoId ]));
        $this->dispatch('toast', type: 'success', message: 'Sesión creada');
        $this->reset('form');
    }

    public function eliminar(int $id): void
    {
        \Gate::authorize('manage', \App\Models\Curso::findOrFail($this->cursoId));
        Log::info('CursoCronograma.eliminar', ['id' => $id]);
        $h = CursoHorario::where('id_curso', $this->cursoId)->findOrFail($id);
        $h->delete();
        $this->dispatch('toast', type: 'success', message: 'Sesión eliminada');
    }

    public function render()
    {
        $curso = Curso::with('horarios')->findOrFail($this->cursoId);
        \Gate::authorize('view', $curso);
        return view('livewire.curso-cronograma', [
            'curso' => $curso,
        ]);
    }
}


