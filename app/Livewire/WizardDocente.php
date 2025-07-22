<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Persona;
use App\Models\TipoDocPerson;
use App\Models\TipoPersona;
use App\Models\Docente;
use App\Models\Escuela;
use App\Models\Genero;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class WizardDocente extends Component
{
    public $pasoActual = 1;
    public $modo = 'crear'; // 'crear' o 'editar'
    public $docenteId;
    public $personaId;

    // Arrays para almacenar los datos del formulario
    public $datosPersonales = [];
    public $datosDocente = [];

    // Para cargar los selects
    public $escuelas = [];
    public $tiposDocumento = [];
    public $generos = [];
    public $tiposPersona = [];

    public function mount($docenteId = null)
    {
        $this->docenteId = $docenteId;
        $this->resetearFormulario();
        $this->cargarSelects();

        if ($this->docenteId) {
            $this->modo = 'editar';
            // Cargar datos del docente y persona para edición
            $docente = Docente::with('persona')->findOrFail($this->docenteId);
            $this->personaId = $docente->id_persona;

            $this->datosPersonales = $docente->persona->toArray();
            $this->datosDocente = $docente->toArray();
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
            'datosDocente.id_escuela' => 'required|exists:escuela,id_escuela',
            // Añadir aquí más validaciones para datos específicos de docente si es necesario
        ]);

        try {
            $tipoPersona = TipoPersona::where('descripcion', 'Docente')->firstOrFail();

            // Guardar o actualizar Persona
            $persona = Persona::updateOrCreate(
                ['id_persona' => $this->personaId],
                array_merge($this->datosPersonales, ['id_tipo_persona' => $tipoPersona->id_tipo_persona])
            );

            // Guardar o actualizar Docente
            Docente::updateOrCreate(
                ['id_docente' => $this->docenteId],
                array_merge($this->datosDocente, ['id_persona' => $persona->id_persona])
            );

            $this->dispatch('personaCreada'); // O 'personaActualizada'
            $this->resetearFormulario();

        } catch (\Exception $e) {
            Log::error('Error al guardar docente: ' . $e->getMessage());
            // Enviar evento para mostrar alerta de error
        }
    }

    public function resetearFormulario()
    {
        $this->reset(['pasoActual', 'modo', 'docenteId', 'personaId', 'datosPersonales', 'datosDocente']);
        $this->modo = 'crear';
        $this->pasoActual = 1;
    }

    public function render()
    {
        return view('livewire.wizard-docente', [
            'tiposDocumentos' => $this->tiposDocumento,
            'generos' => $this->generos,
            'escuelas' => $this->escuelas,
            'tiposPersona' => $this->tiposPersona, // Variable que faltaba
        ]);
    }
}
