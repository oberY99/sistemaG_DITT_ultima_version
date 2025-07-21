<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Persona;
use App\Models\Estudiante;
use App\Models\TipoDocPerson;
use App\Models\TipoPersona;
use App\Models\Genero;
use App\Models\Escuela;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class WizardEstudiante extends Component
{
    // IDs y estado del modal
    public $estudianteId, $personaId;
    public $modo = 'crear';

    // Propiedades de Persona
    public $nombres = '';
    public $id_tipo_doc_person = '';
    public $nro_doc = '';
    public $correo = '';
    public $telefono = '';
    public $direccion = '';
    public $fecha_nacimiento = '';
    public $id_genero = '';
    public $activo = true;

    // Propiedades de Estudiante
    public $id_escuela = '';
    public $codigo = '';

    // Datos para selects
    public $tiposDocumento = [];
    public $generos = [];
    public $escuelas = [];

    public function mount()
    {
        $this->cargarDatosSelect();
    }

    #[On('abrirWizardCreacion')]
    public function crear()
    {
        $this->modo = 'crear';
        $this->resetInputFields();
        $this->dispatch('modal-opened');
    }

    #[On('abrirWizardEdicion')]
    public function editar($estudianteId)
    {
        $this->modo = 'editar';
        $this->resetInputFields();
        $this->estudianteId = $estudianteId;
        $this->cargarDatosEstudiante();
        $this->dispatch('modal-opened');
    }

    public function cerrarModal()
    {
        $this->dispatch('modal-closed');
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->reset();
        $this->mount(); // Recarga los selects
        $this->activo = true; // Valor por defecto
    }

    private function cargarDatosSelect()
    {
        $this->tiposDocumento = TipoDocPerson::all();
        $this->generos = Genero::all();
        $this->escuelas = Escuela::all();
    }

    private function cargarDatosEstudiante()
    {
        try {
            $estudiante = Estudiante::with('persona')->findOrFail($this->estudianteId);
            $this->personaId = $estudiante->id_persona;

            // Cargar datos de Persona
            $this->nombres = $estudiante->persona->nombres;
            $this->id_tipo_doc_person = $estudiante->persona->id_tipo_doc_person;
            $this->nro_doc = $estudiante->persona->nro_doc;
            $this->correo = $estudiante->persona->correo;
            $this->telefono = $estudiante->persona->telefono;
            $this->direccion = $estudiante->persona->direccion;
            $this->fecha_nacimiento = optional($estudiante->persona->fecha_nacimiento)->format('Y-m-d');
            $this->id_genero = $estudiante->persona->id_genero;
            $this->activo = $estudiante->persona->activo;

            // Cargar datos de Estudiante
            $this->id_escuela = $estudiante->id_escuela;
            $this->codigo = $estudiante->codigo;

        } catch (\Exception $e) {
            Log::error('Error al cargar datos del estudiante: ' . $e->getMessage());
            $this->dispatch('mostrar-alerta', ['tipo' => 'error', 'mensaje' => 'No se pudieron cargar los datos.']);
            $this->cerrarModal();
        }
    }

    protected function rules()
    {
        return [
            'nombres' => 'required|string|max:50',
            'id_tipo_doc_person' => 'required|exists:tipo_doc_person,id_tipo_doc_person',
            'nro_doc' => ['required', 'string', 'max:20', Rule::unique('persona', 'nro_doc')->ignore($this->personaId, 'id_persona')],
            'correo' => ['required', 'email', 'max:100', Rule::unique('persona', 'correo')->ignore($this->personaId, 'id_persona')],
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:100',
            'fecha_nacimiento' => 'nullable|date',
            'id_genero' => 'required|exists:genero,id_genero',
            'id_escuela' => 'required|exists:escuela,id_escuela',
            'codigo' => ['required', 'string', 'max:20', Rule::unique('estudiante', 'codigo')->ignore($this->estudianteId, 'id_estudiante')],
            'activo' => 'boolean'
        ];
    }

    public function guardar()
    {
        $this->validate();

        DB::beginTransaction();
        try {
            $tipoEstudiante = TipoPersona::where('descripcion', 'Estudiante')->firstOrFail();

            $datosPersona = [
                'nombres' => $this->nombres,
                'id_tipo_doc_person' => $this->id_tipo_doc_person,
                'nro_doc' => $this->nro_doc,
                'correo' => $this->correo,
                'telefono' => $this->telefono,
                'direccion' => $this->direccion,
                'fecha_nacimiento' => $this->fecha_nacimiento,
                'id_genero' => $this->id_genero,
                'activo' => $this->activo,
                'id_tipo_persona' => $tipoEstudiante->id_tipo_persona
            ];

            $persona = Persona::updateOrCreate(['id_persona' => $this->personaId], $datosPersona);

            $datosEstudiante = [
                'id_persona' => $persona->id_persona,
                'id_escuela' => $this->id_escuela,
                'codigo' => $this->codigo
            ];

            Estudiante::updateOrCreate(['id_estudiante' => $this->estudianteId], $datosEstudiante);

            DB::commit();

            $this->cerrarModal();
            $this->dispatch('estudianteGuardado');
            $this->dispatch('mostrar-alerta', ['tipo' => 'success', 'mensaje' => 'Estudiante guardado correctamente.']);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al guardar estudiante: ' . $e->getMessage());
            $this->dispatch('mostrar-alerta', ['tipo' => 'error', 'mensaje' => 'Hubo un error al guardar el estudiante.']);
        }
    }
    
    public function render()
    {
        return view('livewire.wizard-estudiante');
    }
}
