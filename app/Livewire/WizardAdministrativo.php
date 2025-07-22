<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Persona;
use App\Models\Administrativo;
use App\Models\TipoPersona;
use App\Models\TipoDocPerson;
use App\Models\Genero;
use App\Models\Oficina;
use App\Models\Cargo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WizardAdministrativo extends Component
{
    // Estado del Wizard
    public $pasoActual = 1;
    public $totalPasos = 2;

    public $modalTitle = 'Registrar Administrativo';
    public $administrativoId = null;

    // "Caja" para los datos de la persona (reutilizable)
    public $datosPersonales = [];

    // "Caja" para los datos específicos del administrativo
    public $datosAdministrativo = [];

    // Propiedades para cargar los selects
    public $tiposDocumentos = [];
    public $generos = [];
    public $tiposPersona = [];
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
            'datosAdministrativo.id_oficina' => 'required|exists:oficina,id_oficina',
            'datosAdministrativo.id_cargo' => 'required|exists:cargo,id_cargo',
        ];
    }

    public function mount()
    {
        Log::info('WizardAdministrativo: Componente MONTADO.');
        $this->cargarSelects();
        $this->resetearFormulario(false); // No recargar selects aquí
    }

    public function resetWizard()
    {
        $this->resetearFormulario();
    }

    public function cargarSelects()
    {
        $this->oficinas = Oficina::all();
        $this->cargos = Cargo::all();
        $this->tiposDocumentos = TipoDocPerson::all();
        $this->generos = Genero::all();
        $this->tiposPersona = TipoPersona::all();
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
        // Validar en tiempo real solo para el paso actual
        if ($this->pasoActual == 1) {
            $this->validateOnly($propertyName, $this->getReglasPaso1());
        } elseif ($this->pasoActual == 2) {
            $this->validateOnly($propertyName, $this->getReglasPaso2());
        }
    }

    private function resetearFormulario($recargarSelects = true)
    {
        $this->reset(); // Resetea todas las propiedades públicas

        if ($recargarSelects) {
            $this->cargarSelects(); // Recarga los selects si es necesario
        }

        $this->modalTitle = 'Registrar Administrativo';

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
        // Validar los datos del paso actual (Paso 2)
        $this->validate($this->getReglasPaso2());

        DB::beginTransaction();
        try {
            // Asegurarse de que los datos del paso 1 también son válidos antes de guardar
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
        Log::info('WizardAdministrativo: Componente RENDERIZADO.');
        return view('livewire.wizard-administrativo', [
            'tiposDocumentos' => $this->tiposDocumentos,
            'generos' => $this->generos,
            'tiposPersona' => $this->tiposPersona, // Variable que faltaba
            'oficinas' => $this->oficinas,
            'cargos' => $this->cargos,
        ]);
    }
}
