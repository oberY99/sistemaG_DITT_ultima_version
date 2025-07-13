<?php

namespace App\Livewire;

use Livewire\Component;

class ProyectosManager extends Component
{
    public $proyectoIdParaEditar = null;

    protected $listeners = ['solicitarEdicionProyecto' => 'handleSolicitarEdicion'];

    public function handleSolicitarEdicion($proyectoId)
    {
        $this->proyectoIdParaEditar = $proyectoId;
    }

    public function render()
    {
        return view('livewire.proyectos-manager', [
            'proyectoIdParaEditar' => $this->proyectoIdParaEditar
        ]);
    }
}
