<?php

namespace App\Livewire;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Persona;
use App\Models\TipoDocPerson;
use App\Models\TipoPersona;
use App\Models\Genero;
use Illuminate\Support\Facades\Log;

class WizardPersona extends Component
{
    public $personaId;
    public $mostrarModal = false;
    public $paso = 1;
    public $modo = 'crear'; // 'crear' o 'editar'

    // Propiedades del formulario
    public $datosPersonales = [
        'nombres' => '',
        'id_tipo_doc_person' => '',
        'nro_doc' => '',
        'correo' => '',
        'telefono' => '',
        'direccion' => '',
        'fecha_nacimiento' => '',
        'id_genero' => '',
        'url_foto' => '',
        'id_tipo_persona' => '',
        'activo' => true
    ];

    // Datos para los selects
    public $tiposDocumento = [];
    public $tiposPersona = [];
    public $generos = [];

    protected $listeners = [
        'abrirWizardCreacion' => 'mostrarWizard',
        'abrirWizardEdicion' => 'mostrarWizardEdicion',
    ];

    public function mount($modo = 'crear', $personaId = null)
    {
        $this->modo = $modo;
        $this->personaId = $personaId;
        $this->cargarDatosSelect();

        if ($this->modo === 'editar' && $personaId) {
            $this->cargarDatosPersona($personaId);
        }
    }

    public function cargarDatosPersona($personaId)
    {
        Log::info("=== INICIO: Cargando persona con ID: {$personaId} ===");

        try {
            // Cargamos la persona con todas las relaciones necesarias
            $persona = Persona::with([
                'tipoDocumento',
                'tipoPersona',
                'genero'
            ])->findOrFail($personaId);

            // Cargar datos de la persona principal
            $this->datosPersonales = [
                'nombres' => $persona->nombres ?? '',
                'id_tipo_doc_person' => $persona->id_tipo_doc_person ?? '',
                'nro_doc' => $persona->nro_doc ?? '',
                'correo' => $persona->correo ?? '',
                'telefono' => $persona->telefono ?? '',
                'direccion' => $persona->direccion ?? '',
                'fecha_nacimiento' => $persona->fecha_nacimiento ? $persona->fecha_nacimiento->format('Y-m-d') : '',
                'id_genero' => $persona->id_genero ?? '',
                'url_foto' => $persona->url_foto ?? '',
                'id_tipo_persona' => $persona->id_tipo_persona ?? '',
                'activo' => $persona->activo ?? true
            ];

            Log::info("Datos de persona cargados exitosamente", $this->datosPersonales);

        } catch (\Exception $e) {
            Log::error("Error al cargar persona: " . $e->getMessage());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar los datos de la persona: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Método para abrir el wizard en modo creación
     */
    public function mostrarWizard()
    {
        $this->modo = 'crear';
        $this->resetearWizard();
        $this->cargarDatosSelect();
        $this->mostrarModal = true;
        $this->dispatch('modal-opened');
    }

    /**
     * Método para abrir el wizard en modo edición
     */
    public function mostrarWizardEdicion($personaId)
    {
        $this->modo = 'editar';
        $this->personaId = $personaId;
        $this->cargarDatosSelect();
        $this->cargarDatosPersona($personaId);
        $this->mostrarModal = true;
        $this->dispatch('modal-opened');
    }

    public function cerrarWizard()
    {
        $this->mostrarModal = false;
        $this->resetearWizard();
        $this->dispatch('modal-closed');
    }

    public function resetearWizard()
    {
        $this->personaId = null;
        $this->modo = 'crear';

        // Buscar el ID del DNI para preseleccionarlo
        $dni = TipoDocPerson::where('descripcion', 'Documento Nacional de Identidad')->first();

        // Resetear datos del formulario
        $this->datosPersonales = [
            'nombres' => '',
            'id_tipo_doc_person' => $dni ? $dni->id_tipo_doc_person : '', // ID del DNI por defecto
            'nro_doc' => '',
            'correo' => '',
            'telefono' => '',
            'direccion' => '',
            'fecha_nacimiento' => '',
            'id_genero' => '',
            'url_foto' => '',
            'id_tipo_persona' => '',
            'activo' => true,
        ];
    }

    public function cargarDatosSelect()
    {
        try {
            $this->tiposDocumento = TipoDocPerson::where('activo', true)->orderBy('descripcion')->get();
            $this->tiposPersona = TipoPersona::where('activo', true)->orderBy('descripcion')->get();
            $this->generos = Genero::orderBy('nombre')->get();
        } catch (\Exception $e) {
            Log::error("Error al cargar datos de selects: " . $e->getMessage());
        }
    }

    protected function rules()
    {
        return [
            'datosPersonales.nombres' => 'required|string|max:50',
            'datosPersonales.id_tipo_doc_person' => 'required|exists:tipo_doc_person,id_tipo_doc_person',
            'datosPersonales.nro_doc' => 'required|string|max:20|unique:persona,nro_doc,' . ($this->personaId ?? 'NULL') . ',id_persona',
            'datosPersonales.correo' => 'required|email|max:100|unique:persona,correo,' . ($this->personaId ?? 'NULL') . ',id_persona',
            'datosPersonales.telefono' => 'nullable|string|max:20',
            'datosPersonales.direccion' => 'nullable|string|max:100',
            'datosPersonales.fecha_nacimiento' => 'nullable|date|before:today',
            'datosPersonales.id_genero' => 'nullable|exists:genero,id_genero',
            'datosPersonales.url_foto' => 'nullable|string|max:200',
            'datosPersonales.id_tipo_persona' => 'required|exists:tipo_persona,id_tipo_persona',
            'datosPersonales.activo' => 'boolean'
        ];
    }

    protected function messages()
    {
        return [
            'datosPersonales.nombres.required' => 'El campo nombres es obligatorio.',
            'datosPersonales.nro_doc.required' => 'El número de documento es obligatorio.',
            'datosPersonales.nro_doc.unique' => 'Ya existe una persona con este número de documento.',
            'datosPersonales.correo.required' => 'El correo electrónico es obligatorio.',
            'datosPersonales.correo.email' => 'El correo electrónico debe tener un formato válido.',
            'datosPersonales.correo.unique' => 'Ya existe una persona con este correo electrónico.',
            'datosPersonales.fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
            'datosPersonales.id_tipo_doc_person.required' => 'El tipo de documento es obligatorio.',
            'datosPersonales.id_tipo_persona.required' => 'El tipo de persona es obligatorio.'
        ];
    }

    public function siguientePaso()
    {
        // Por ahora, solo hay un paso, así que esto guardará directamente.
        // En el futuro, se puede expandir para validar y pasar al siguiente paso.
        $this->guardarWizardCompleto();
    }

    public function pasoAnterior()
    {
        if ($this->paso > 1) {
            $this->paso--;
        }
    }

    public function guardarWizardCompleto()
    {
        // Validar todos los datos
        $this->validate();

        DB::beginTransaction();
        try {
            Log::info("=== INICIO: Guardando persona ===");
            Log::info("Modo: " . $this->modo);
            Log::info("Datos a guardar:", $this->datosPersonales);

            if ($this->modo === 'editar') {
                $persona = Persona::findOrFail($this->personaId);
                $persona->update([
                    'nombres' => $this->datosPersonales['nombres'],
                    'id_tipo_doc_person' => $this->datosPersonales['id_tipo_doc_person'],
                    'nro_doc' => $this->datosPersonales['nro_doc'],
                    'correo' => $this->datosPersonales['correo'],
                    'telefono' => $this->datosPersonales['telefono'],
                    'direccion' => $this->datosPersonales['direccion'],
                    'fecha_nacimiento' => $this->datosPersonales['fecha_nacimiento'],
                    'id_genero' => $this->datosPersonales['id_genero'],
                    'url_foto' => $this->datosPersonales['url_foto'],
                    'id_tipo_persona' => $this->datosPersonales['id_tipo_persona'],
                    'activo' => $this->datosPersonales['activo']
                ]);
                $mensaje = 'Persona actualizada correctamente';
            } else {
                $persona = Persona::create([
                    'nombres' => $this->datosPersonales['nombres'],
                    'id_tipo_doc_person' => $this->datosPersonales['id_tipo_doc_person'],
                    'nro_doc' => $this->datosPersonales['nro_doc'],
                    'correo' => $this->datosPersonales['correo'],
                    'telefono' => $this->datosPersonales['telefono'],
                    'direccion' => $this->datosPersonales['direccion'],
                    'fecha_nacimiento' => $this->datosPersonales['fecha_nacimiento'],
                    'id_genero' => $this->datosPersonales['id_genero'],
                    'url_foto' => $this->datosPersonales['url_foto'],
                    'id_tipo_persona' => $this->datosPersonales['id_tipo_persona'],
                    'activo' => $this->datosPersonales['activo']
                ]);
                $mensaje = 'Persona creada correctamente';
            }

            // Confirmar la transacción
            DB::commit();

            // Notificar éxito
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => $mensaje
            ]);

            // Cerrar el modal
            $this->mostrarModal = false;

            // Emitir evento para actualizar el listado de personas
            $this->dispatch('persona-guardada');

            // Resetear el wizard
            $this->resetearWizard();

            Log::info("=== FIN: Persona guardada exitosamente ===");

        } catch (\Exception $e) {
            // Revertir la transacción en caso de error
            DB::rollBack();

            Log::error('Error al guardar persona: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);

            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al guardar la persona: ' . $e->getMessage()
            ]);
        }
    }

    public function buscarPorDNI()
    {
        if (empty($this->datosPersonales['nro_doc'])) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'warning',
                'mensaje' => 'Ingrese un número de documento para buscar'
            ]);
            return;
        }

        try {
            $persona = Persona::with(['tipoDocumento', 'tipoPersona', 'genero'])
                ->where('nro_doc', $this->datosPersonales['nro_doc'])
                ->first();

            if ($persona) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'info',
                    'mensaje' => 'Persona encontrada: ' . $persona->nombres
                ]);

                // Cargar datos de la persona encontrada
                $this->cargarDatosPersona($persona->id_persona);
            } else {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'info',
                    'mensaje' => 'No se encontró ninguna persona con el documento: ' . $this->datosPersonales['nro_doc']
                ]);
            }
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error en la búsqueda: ' . $e->getMessage()
            ]);
        }
    }

    public function render()
    {
        return view('livewire.wizard-persona', [
            'tiposDocumento' => $this->tiposDocumento,
            'tiposPersona' => $this->tiposPersona,
            'generos' => $this->generos,
        ]);
    }
}
