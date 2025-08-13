<?php

namespace App\Livewire;

use App\Models\Semillero;
use Livewire\Component;

class SemilleroManager extends Component
{
    public int $semilleroId;
    public string $tab = 'general';

    public function mount(int $id): void
    {
        $this->semilleroId = $id;
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
    }

    public function render()
    {
        $semillero = Semillero::with(['coordinador'])->findOrFail($this->semilleroId);
        return view('livewire.semillero-manager', compact('semillero'));
    }
}


