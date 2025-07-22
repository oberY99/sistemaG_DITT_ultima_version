<?php

namespace App\Livewire;

use Livewire\Component;
use App\Livewire\Traits\WithSelects;
use App\Models\Administrativo;
use App\Models\Persona;
use App\Models\TipoDocPerson;
use App\Models\TipoPersona;
use App\Models\Oficina;
use App\Models\Cargo;
use Illuminate\Support\Facades\DB;


class WizardAdministrativo extends Component
{
    use WithSelects;

    // Estado del Wizard
    public $pasoActual = 1;
    public $totalPasos = 2;
    public $modalTitle = 'Registrar Administrativo';
    public $administrativoId = null;

    // "Caja" para los datos de la persona (reutilizable)
    public $datosPersonales = [];

    // "Caja" para los datos específicos del administrativo
    public $datosAdministrativo = [];

    // Datos para los selects
    public $oficinas = [];
    public $cargos = [];

    protected $listeners = ['cargarAdministrativo', 'resetWizard'];

    // Reglas de validación para el Paso 1
    protected function getReglasPaso1()
    {
        $personaId = $this->datosPersonales['id_persona'] ?? null;
        return [
            'datosPersonales.nombres' => 'required|string|max:50',
            'datosPersonales.id_tipo_doc_person' => 'required|exists:tipo_doc_person,id_tipo_doc_person',
            'datosPersonales.nro_doc' => ['required', 'string', 'max:20', \Illuminate\Validation\Rule::unique('persona', 'nro_doc')->ignore($personaId, 'id_persona')],
            'datosPersonales.correo' => ['required', 'email', 'max:100', \Illuminate\Validation\Rule::unique('persona', 'correo')->ignore($personaId, 'id_persona')],
            'datosPersonales.telefono' => 'nullable|string|max:20',
            'datosPersonales.direccion' => 'nullable|string|max:255',
            'datosPersonales.fecha_nacimiento' => 'nullable|date',
            'datosPersonales.id_genero' => 'required|exists:genero,id_genero',
        ];
    }

    // Reglas de validación para el Paso 2
    protected function getReglasPaso2()
    {
        return [
            'datosAdministrativo.id_oficina' => 'required|exists:oficina_dep,id_oficina',
            'datosAdministrativo.id_cargo' => 'required|exists:cargo,id_cargo',
        ];
    }

    public function mount($id = null)
    {
        $this->mountWithSelects();
        if ($id) {
            $this->cargarAdministrativo($id);
        } else {
            $this->resetearFormulario();
        }
    }

    public function resetWizard()
    {
        $this->resetearFormulario();
    }

    public function cargarAdministrativo($id)
    {
        $administrativo = Administrativo::with('persona')->findOrFail($id);
        $this->administrativoId = $administrativo->id_administrativo;
        $this->modalTitle = 'Editar Administrativo';

        $this->datosPersonales = $administrativo->persona->toArray();
        $this->datosAdministrativo = $administrativo->toArray();
    }

    public function updated($propertyName)
    {
        if ($this->pasoActual == 1) {
            $this->validateOnly($propertyName, $this->getReglasPaso1());
        } elseif ($this->pasoActual == 2) {
            $this->validateOnly($propertyName, $this->getReglasPaso2());
        }
    }

    private function resetearFormulario()
    {
        $this->reset();
        $this->modalTitle = 'Registrar Administrativo';
        $this->pasoActual = 1; // Ensure wizard starts at step 1

        // Pre-seleccionar DNI por defecto
        $dni = TipoDocPerson::where('descripcion', 'Documento Nacional de Identidad')->first();
        if ($dni) {
            $this->datosPersonales['id_tipo_doc_person'] = $dni->id_tipo_doc_person;
        }
    }

    public function buscarPorDNI()
    {
        if (empty($this->datosPersonales['nro_doc'])) return;

        $persona = Persona::where('nro_doc', $this->datosPersonales['nro_doc'])->first();

        if ($persona) {
            $this->datosPersonales = $persona->toArray();

            $administrativo = Administrativo::where('id_persona', $persona->id_persona)->first();
            if ($administrativo) {
                $this->administrativoId = $administrativo->id_administrativo;
                $this->datosAdministrativo = $administrativo->toArray();
            }

            $this->dispatch('mostrarAlerta', ['mensaje' => 'Persona encontrada. Campos autocompletados.', 'tipo' => 'info']);
        } else {
            $this->dispatch('mostrarAlerta', ['mensaje' => 'Persona no encontrada.', 'tipo' => 'warning']);
        }
    }

    public function siguientePaso()
    {
        $this->validate($this->getReglasPaso1());
        $this->pasoActual++;
    }

    public function pasoAnterior()
    {
        $this->pasoActual--;
    }

    public function save()
    {
        $this->validate($this->getReglasPaso2());

        DB::beginTransaction();
        try {
            $this->validate($this->getReglasPaso1());

            $tipoAdministrativo = TipoPersona::where('descripcion', 'Administrativo')->firstOrFail();
            $this->datosPersonales['id_tipo_persona'] = $tipoAdministrativo->id_tipo_persona;

            $persona = Persona::updateOrCreate(
                ['id_persona' => $this->datosPersonales['id_persona'] ?? null],
                $this->datosPersonales
            );

            $this->datosAdministrativo['id_persona'] = $persona->id_persona;

            Administrativo::updateOrCreate(
                ['id_administrativo' => $this->administrativoId],
                $this->datosAdministrativo
            );

            DB::commit();

            $this->dispatch('cerrarModalAdministrativo');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('mostrarAlerta', ['mensaje' => 'Error al guardar: ' . $e->getMessage(), 'tipo' => 'error']);
        }
    }

    public function render()
    {
        $this->oficinas = Oficina::orderBy('nombre')->get();
        $this->cargos = Cargo::where('activo', 1)->orderBy('nombre_cargo')->get();

        return view('livewire.wizard-administrativo');
    }
}
