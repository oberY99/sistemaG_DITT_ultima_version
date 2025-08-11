<?php

namespace App\Livewire;

use App\Models\Curso;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class CursoManager extends Component
{
    public int $cursoId;
    public string $tab = 'general';

    public function mount(int $cursoId): void
    {
        $this->cursoId = $cursoId;
        Log::info('CursoManager mounted', ['cursoId' => $cursoId]);
    }

    public function setTab(string $tab): void
    {
        Log::info('CursoManager.setTab', ['tab' => $tab]);
        $this->tab = $tab;
    }

    public function render()
    {
        $curso = Curso::findOrFail($this->cursoId);
        return view('livewire.curso-manager', compact('curso'));
    }
}


