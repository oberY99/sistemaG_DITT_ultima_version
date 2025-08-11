<?php

namespace App\Livewire;

use App\Models\ActividadFormativa;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class ActividadManager extends Component
{
    public int $actividadId;
    public string $tab = 'general';

    public function mount(int $actividadId): void
    {
        $this->actividadId = $actividadId;
        Log::info('ActividadManager mounted', ['actividadId' => $actividadId]);
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
    }

    public function render()
    {
        $actividad = ActividadFormativa::findOrFail($this->actividadId);
        return view('livewire.actividad-manager', compact('actividad'));
    }
}


