<?php

namespace App\Livewire\Traits;

use App\Models\TipoDocPerson;
use App\Models\TipoPersona;
use App\Models\Genero;
use App\Models\Escuela;

trait WithSelects
{
    public $tiposDocumentos = [];
    public $tiposPersona = [];
    public $generos = [];
    public $escuelas = [];

    public function loadSelects()
    {
        $this->tiposDocumentos = TipoDocPerson::where('activo', 1)->orderBy('tipo')->get();
        $this->tiposPersona = TipoPersona::where('activo', 1)->orderBy('tipo')->get();
        $this->generos = Genero::orderBy('nombre')->get();
        $this->escuelas = Escuela::where('activo', 1)->orderBy('nombre')->get();
    }

    public function mountWithSelects()
    {
        $this->loadSelects();
    }
}
