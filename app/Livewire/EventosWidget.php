<?php

namespace App\Livewire;

use App\Models\Evento;
use Carbon\Carbon;
use Livewire\Component;

class EventosWidget extends Component
{
    public $proximosEventos = [];
    public $cantidadMostrar = 3;
    
    public function mount()
    {
        $this->cargarEventos();
    }
    
    public function cargarEventos()
    {
        $this->proximosEventos = Evento::where('fecha_inicio', '>=', now())
            ->where('estado', 1)
            ->with(['tipoEvento'])
            ->orderBy('fecha_inicio', 'asc')
            ->limit($this->cantidadMostrar)
            ->get();
    }

    public function formatearFecha($fecha)
    {
        return Carbon::parse($fecha)->format('d M Y H:i');
    }

    public function render()
    {
        return view('livewire.eventos-widget');
    }
}
