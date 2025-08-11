<?php

namespace App\Livewire;

use App\Models\Curso;
use Livewire\Component;

class CursoAsistencia extends Component
{
    public int $cursoId;

    public function mount(int $cursoId): void
    {
        $this->cursoId = $cursoId;
    }

    public function toggle(int $inscripcionId, int $horarioId): void
    {
        // Código incorrecto que causa el error:
        // $this->firstOrCreate([...]);  // Esto falla porque $this es el componente, no el modelo
    
        // Código corregido: Usa el modelo directamente
        $asistencia = \App\Models\CursoAsistencia::firstOrCreate([
            'id_curso_inscripcion' => $inscripcionId,
            'id_curso_horario' => $horarioId,
        ], [
            'asistio' => true,  // Valor inicial si se crea (puedes ajustarlo)
        ]);
    
        // Si necesitas toggle real (cambiar entre true/false o eliminar si se desmarca):
        if ($asistencia->wasRecentlyCreated) {
            // Si se creó, ya está en true; no hagas nada más
        } else {
            // Si ya existía, toggle el valor
            $asistencia->asistio = !$asistencia->asistio;
            if (!$asistencia->asistio) {
                $asistencia->delete();  // Opcional: Elimina si se desmarca, para no dejar registros falsos
            } else {
                $asistencia->save();
            }
        }
    }

    public function render()
    {
        $curso = Curso::with(['inscripciones','horarios'])->findOrFail($this->cursoId);
        return view('livewire.curso-asistencia', compact('curso'));
    }


}


