<?php

namespace App\Livewire\Concerns;

use App\Models\Cargo;
use App\Models\Escuela;
use App\Models\Genero;
use App\Models\Oficina;
use App\Models\TipoDocPerson;
use App\Models\TipoPersona;
use Illuminate\Support\Facades\Log;

trait WithSelects
{
    // Propiedades para almacenar los datos de los selects
    public $tiposDocumento = [];
    public $tiposPersona = [];
    public $generos = [];
    public $escuelas = [];
    public $oficinas = [];
    public $cargos = [];

    /**
     * Carga todos los datos necesarios para los selects de los formularios.
     * Centraliza la lógica para ser reutilizada en los wizards.
     */
    public function cargarSelectsComunes()
    {
        try {
            $this->tiposDocumento = TipoDocPerson::where('activo', true)->orderBy('tipo')->get();
            $this->tiposPersona = TipoPersona::where('activo', true)->orderBy('tipo')->get();
            $this->generos = Genero::orderBy('nombre')->get();
            $this->escuelas = Escuela::where('activo', true)->orderBy('nombre')->get();
            $this->oficinas = Oficina::where('activo', true)->orderBy('nombre')->get();
            $this->cargos = Cargo::where('activo', true)->orderBy('nombre')->get();
        } catch (\Exception $e) {
            Log::error("Error al cargar datos de selects: " . $e->getMessage());
            // Opcional: Despachar un evento de error para notificar al usuario en el frontend
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'No se pudieron cargar los datos maestros. Intente de nuevo.'
            ]);
        }
    }
}
