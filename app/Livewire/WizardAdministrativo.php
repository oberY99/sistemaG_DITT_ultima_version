<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Log;
use Illuminate\Log\LogManager;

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
            'datosPersonales.nro_doc' => ['required', 'digits:8', 'numeric'],
            'datosPersonales.nombres' => 'required|string|max:50',
            'datosPersonales.id_tipo_doc_person' => 'required|exists:tipo_doc_person,id_tipo_doc_person',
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

    public function mount($id = null, $idPersona = null, $modoEdicion = false)
    {
        $this->mountWithSelects();
        $this->resetearFormulario();
        
        Log::info('WizardAdministrativo mount', [
            'id' => $id,
            'idPersona' => $idPersona,
            'modoEdicion' => $modoEdicion
        ]);
        
        // Si viene del modal de edición de persona
        if ($modoEdicion && $idPersona) {
            $this->modalTitle = 'Editar Administrativo';
            $persona = Persona::findOrFail($idPersona);
            $this->datosPersonales = $persona->toArray();
            
            // Buscar el administrativo asociado a esta persona
            $administrativo = Administrativo::where('id_persona', $idPersona)->first();
            if ($administrativo) {
                $this->administrativoId = $administrativo->id_administrativo;
                $this->datosAdministrativo = $administrativo->toArray();
            }
            
            Log::info('Datos cargados en edición', [
                'personaId' => $idPersona,
                'administrativoId' => $this->administrativoId,
                'datosPersonales' => $this->datosPersonales
            ]);
        }
        // Carga directa por ID de administrativo (caso anterior)
        elseif ($id) {
            $this->cargarAdministrativo($id);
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

            $this->dispatch('mostrar-alerta', ['tipo' => 'warning', 'mensaje' => 'El DNI ya existe.']);
        } else {
            $this->dispatch('mostrar-alerta', ['tipo' => 'info', 'mensaje' => 'Persona no encontrada: Puede registrarse.']);
        }
    }

    public function siguientePaso()
    {
        // Bloquear avance si el DNI está duplicado en el paso 1
        if ($this->pasoActual == 1 && $this->dniDuplicado) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'El número de documento ya existe.'
            ]);
            return;
        }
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
        // Validación extra: bloquear guardado si DNI duplicado
        if ($this->dniDuplicado) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'El número de DNI ya existe.'
            ]);
            return;
        }

        DB::beginTransaction();
        try {
            $this->validate($this->getReglasPaso1());

            $tipoAdministrativo = TipoPersona::where('tipo', 'Administrativo')->firstOrFail();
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

            Log::info('Antes de dispatch mostrar-alerta 1');
$this->dispatch('mostrar-alerta', ['tipo' => 'success', 'mensaje' => 'Administrativo guardado exitosamente 1']);
Log::info('Después de dispatch mostrar-alerta 1');

            DB::commit();

            Log::info('Administrativo guardado exitosamente', [
                'administrativoId' => $this->administrativoId,
                'personaId' => $persona->id_persona,
            ]);

            Log::info('Antes de dispatch mostrar-alerta 2');
$this->dispatch('mostrar-alerta', ['tipo' => 'success', 'mensaje' => 'Administrativo guardado exitosamente 2']);
Log::info('Después de dispatch mostrar-alerta 2');

            $this->dispatch('cerrarModalAdministrativo');
            Log::info('Antes de dispatch mostrar-alerta 3');
$this->dispatch('mostrar-alerta', ['tipo' => 'success', 'mensaje' => 'Administrativo guardado exitosamente']);
Log::info('Después de dispatch mostrar-alerta 3');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error al guardar administrativo', [
                'mensaje' => $e->getMessage(),
                'archivo' => $e->getFile(),
                'linea'   => $e->getLine(),
                'traza'   => $e->getTraceAsString(),
                'datosPersonales' => $this->datosPersonales,
                'datosAdministrativo' => $this->datosAdministrativo,
            ]);

            $this->dispatch('mostrar-alerta', ['tipo' => 'error', 'mensaje' => 'Error al guardar: ' . $e->getMessage()]);
        }
    }

    public function render()
    {
        $this->oficinas = Oficina::orderBy('nombre')->get();
        $this->cargos = Cargo::where('activo', 1)->orderBy('nombre_cargo')->get();

        return view('livewire.wizard-administrativo');
    }

    public $dniDuplicado = false;

    // Validación en tiempo real de DNI (solo cuando tiene 8 dígitos)
    public function updatedDatosPersonalesNroDoc($value)
    {
        if (strlen($value) !== 8 || !ctype_digit($value)) {
            $this->dniDuplicado = false;
            return;
        }
        $existe = \App\Models\Persona::where('nro_doc', $value)
            ->when(isset($this->datosPersonales['id_persona']), function($q) {
                $q->where('id_persona', '!=', $this->datosPersonales['id_persona']);
            })
            ->exists();
        $this->dniDuplicado = $existe;
        if ($existe) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'warning',
                'mensaje' => 'Ya existe una persona con ese documento.'
            ]);
        }
    }
}

