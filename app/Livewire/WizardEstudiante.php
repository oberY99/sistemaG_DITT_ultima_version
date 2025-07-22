<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Persona;
use App\Models\Estudiante;
use App\Models\TipoDocPerson;
use App\Models\Genero;
use App\Models\TipoPersona;
use App\Models\Escuela;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class WizardEstudiante extends Component
{
    public $pasoActual = 1;
    public $modo = 'crear'; // 'crear' o 'editar'
    public $estudianteId;
    public $personaId;

    // Arrays para almacenar los datos del formulario
    public $datosPersonales = [];
    public $datosEstudiante = [];

    // Para cargar los selects
    public $escuelas = [];
    public $tiposDocumento = [];
    public $generos = [];
    public $tiposPersona = [];

    public function mount($estudianteId = null)
    {
        $this->estudianteId = $estudianteId;
        $this->resetearFormulario();
        $this->cargarSelects();

        if ($this->estudianteId) {
            $this->modo = 'editar';
            $estudiante = Estudiante::with('persona')->findOrFail($this->estudianteId);
            $this->personaId = $estudiante->id_persona;

            $this->datosPersonales = $estudiante->persona->toArray();
            $this->datosEstudiante = $estudiante->toArray();
        }
    }

    public function cargarSelects()
    {
        $this->escuelas = Escuela::all();
        $this->tiposDocumento = TipoDocPerson::all();
        $this->generos = Genero::all();
        $this->tiposPersona = TipoPersona::all();
    }

    public function wizardSiguiente()
    {
        if ($this->pasoActual === 1) {
            $this->validate([
                'datosPersonales.nombres' => 'required|string|max:150',
                'datosPersonales.id_tipo_doc_person' => 'required|exists:tipo_doc_person,id_tipo_doc_person',
                'datosPersonales.nro_doc' => ['required', 'string', 'max:20', Rule::unique('persona', 'nro_doc')->ignore($this->personaId, 'id_persona')],
                'datosPersonales.correo' => ['required', 'email', 'max:100', Rule::unique('persona', 'correo')->ignore($this->personaId, 'id_persona')],
            ]);
        }

        $this->pasoActual++;
    }

    public function wizardAnterior()
    {
        $this->pasoActual--;
    }


    public function guardar()
    {
        $this->validate([
            'datosEstudiante.id_escuela' => 'required|exists:escuela,id_escuela',
            'datosEstudiante.codigo' => ['required', 'string', 'max:20', Rule::unique('estudiante', 'codigo')->ignore($this->estudianteId, 'id_estudiante')],
        ]);

        try {
            $tipoPersona = TipoPersona::where('descripcion', 'Estudiante')->firstOrFail();

            $persona = Persona::updateOrCreate(
                ['id_persona' => $this->personaId],
                array_merge($this->datosPersonales, ['id_tipo_persona' => $tipoPersona->id_tipo_persona])
            );

            Estudiante::updateOrCreate(
                ['id_estudiante' => $this->estudianteId],
                array_merge($this->datosEstudiante, ['id_persona' => $persona->id_persona])
            );

            $this->dispatch('personaCreada');
            $this->resetearFormulario();

        } catch (\Exception $e) {
            Log::error('Error al guardar estudiante: ' . $e->getMessage());
        }
    }

    public function resetearFormulario()
    {
        $this->reset(['pasoActual', 'modo', 'estudianteId', 'personaId', 'datosPersonales', 'datosEstudiante']);
        $this->modo = 'crear';
        $this->pasoActual = 1;
    }

    public function render()
    {
        return view('livewire.wizard-estudiante', [
            'tiposDocumentos' => $this->tiposDocumento,
            'generos' => $this->generos,
            'escuelas' => $this->escuelas,
            'tiposPersona' => $this->tiposPersona, // Variable que faltaba
        ]);
    }
}
