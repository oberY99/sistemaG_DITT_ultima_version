<?php

namespace App\Livewire;

use Livewire\Component;

class ProyectosManager extends Component
{
    // Escucha el evento que viene DESDE el listado de proyectos (hijo)
    protected $listeners = ['solicitarEdicionProyecto' => 'prepararEdicion'];

    /**
     * Recibe la solicitud del hijo y le da una orden directa al otro hijo (el wizard).
     */
    public function prepararEdicion($proyectoId)
    {
        // Emite un evento que SÓLO el componente 'wizard-proyecto' escuchará.
        $this->dispatch('abrirWizardEdicion', $proyectoId)->to('wizard-proyecto');
    }

    public function render()
    {
        return view('livewire.proyectos-manager');
    }
}
