<?php

namespace App\Livewire;

use App\Models\DocenteEscuela;
use App\Models\Escuela;
use App\Models\Genero;
use App\Models\Persona;
use App\Models\TipoDocPerson;
use App\Models\TipoPersona;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;

class WizardDocente extends Component
{
    public $modo = 'crear';
    public $docenteId = null;
    public $personaId = null;

    // Datos de persona y docente
    public $nombres = '';
    public $idTipoDocPerson = '';
    public $nroDoc = '';
    public $correo = '';
    public $telefono = '';
    public $direccion = '';
    public $fechaNacimiento = '';
    public $idGenero = '';
    public $activo = true;
    public $idEscuela = '';
    public $cargo = '';
    public $fechaInicio = '';

    public function mount($docenteId = null)
    {
        $this->docenteId = $docenteId;
        $this->resetearFormulario();

        if ($this->docenteId) {
            $this->modo = 'editar';
            $docente = DocenteEscuela::with('persona')->findOrFail($this->docenteId);
            $this->personaId = $docente->id_persona;
            $this->idEscuela = $docente->id_escuela;
            $this->cargo = $docente->cargo;
            $this->fechaInicio = optional($docente->fecha_inicio)->format('Y-m-d');

            $persona = $docente->persona;
            $this->nombres = $persona->nombres;
            $this->idTipoDocPerson = $persona->id_tipo_doc_person;
            $this->nroDoc = $persona->nro_doc;
            $this->correo = $persona->correo;
            $this->telefono = $persona->telefono;
            $this->direccion = $persona->direccion;
            $this->fechaNacimiento = optional($persona->fecha_nacimiento)->format('Y-m-d');
            $this->idGenero = $persona->id_genero;
            $this->activo = $persona->activo;
        } else {
            $this->modo = 'crear';
        }
    }

    protected function rules()
    {
        return [
            'nombres' => 'required|string|max:150',
            'idTipoDocPerson' => 'required|exists:tipo_doc_person,id_tipo_doc_person',
            'nroDoc' => ['required', 'string', 'max:20', Rule::unique('persona', 'nro_doc')->ignore($this->personaId, 'id_persona')],
            'correo' => ['required', 'email', 'max:100', Rule::unique('persona', 'correo')->ignore($this->personaId, 'id_persona')],
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:100',
            'fechaNacimiento' => 'nullable|date',
            'idGenero' => 'required|exists:genero,id_genero',
            'idEscuela' => 'required|exists:escuela,id_escuela',
            'cargo' => 'required|string|max:100',
            'fechaInicio' => 'required|date',
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function guardar()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $tipoDocente = TipoPersona::where('descripcion', 'Docente')->firstOrFail();

            $persona = Persona::updateOrCreate(
                ['id_persona' => $this->personaId],
                [
                    'nombres' => $this->nombres,
                    'id_tipo_doc_person' => $this->idTipoDocPerson,
                    'nro_doc' => $this->nroDoc,
                    'correo' => $this->correo,
                    'telefono' => $this->telefono,
                    'direccion' => $this->direccion,
                    'fecha_nacimiento' => $this->fechaNacimiento,
                    'id_genero' => $this->idGenero,
                    'id_tipo_persona' => $tipoDocente->id_tipo_persona,
                    'activo' => $this->activo,
                ]
            );

            DocenteEscuela::updateOrCreate(
                ['id_docente_escuela' => $this->docenteId],
                [
                    'id_persona' => $persona->id_persona,
                    'id_escuela' => $this->idEscuela,
                    'cargo' => $this->cargo,
                    'fecha_inicio' => $this->fechaInicio,
                    'activo' => $this->activo,
                ]
            );

            DB::commit();
            
            $this->dispatch('docente-guardado');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('mostrar-alerta', ['tipo' => 'error', 'mensaje' => 'Error al guardar los datos: ' . $e->getMessage()]);
        }
    }

    public function buscarPorDNI()
    {
        if (empty($this->nroDoc)) return;

        $persona = Persona::where('nro_doc', $this->nroDoc)->first();

        if ($persona) {
            $this->personaId = $persona->id_persona;
            $this->nombres = $persona->nombres;
            $this->idTipoDocPerson = $persona->id_tipo_doc_person;
            $this->correo = $persona->correo;
            $this->telefono = $persona->telefono;
            $this->direccion = $persona->direccion;
            $this->fechaNacimiento = optional($persona->fecha_nacimiento)->format('Y-m-d');
            $this->idGenero = $persona->id_genero;
            $this->activo = $persona->activo;

            $docente = DocenteEscuela::where('id_persona', $persona->id_persona)->first();
            if ($docente) {
                $this->docenteId = $docente->id_docente_escuela;
                $this->idEscuela = $docente->id_escuela;
                $this->cargo = $docente->cargo;
                $this->fechaInicio = optional($docente->fecha_inicio)->format('Y-m-d');
            }

            $this->dispatch('mostrar-alerta', ['tipo' => 'info', 'mensaje' => 'Persona encontrada. Los campos han sido autocompletados.']);
        } else {
            $this->dispatch('mostrar-alerta', ['tipo' => 'warning', 'mensaje' => 'No se encontró persona con ese DNI.']);
        }
    }

    private function resetearFormulario()
    {
        $this->reset(['personaId', 'nombres', 'idTipoDocPerson', 'nroDoc', 'correo', 'telefono', 'direccion', 'fechaNacimiento', 'idGenero', 'idEscuela', 'cargo', 'fechaInicio']);
        $this->activo = true;
    }

    public function render()
    {
        $escuelas = Escuela::where('activo', true)->get();
        $tiposDocumento = TipoDocPerson::where('activo', true)->get();
        $generos = Genero::where('activo', true)->get();

        return view('livewire.wizard-docente', compact('escuelas', 'tiposDocumento', 'generos'));
    }
}
