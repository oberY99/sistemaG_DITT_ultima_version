<?php

namespace App\Livewire;

use Livewire\Component;

class WizardProyecto extends Component
{
    public $mostrarModal = false;
    public $vinculacionExistente = null;

    protected $listeners = [
        'abrirWizardProyecto' => 'mostrarWizard',
        'setOerSeleccionado' => 'setOerSeleccionado',
        'setAersSeleccionados' => 'setAersSeleccionados',
        'setOdsSeleccionados' => 'setOdsSeleccionados'
    ];

    public function mount()
    {
        $this->cargarCategorias();
    }

    public function mostrarWizard($proyecto_id = null)
    {
        $this->resetearWizard();

        // Si tenemos un ID de proyecto, intentamos cargar su vinculación
        if ($proyecto_id) {
            $this->cargarVinculacionExistente($proyecto_id);
        }

        $this->mostrarModal = true;
    }

    public function cerrarWizard()
    {
        $this->mostrarModal = false;
        // Emitir los integrantes al frontend JS
        $this->dispatch('sincronizar-integrantes', [
            'integrantes' => $this->integrantes
        ]);
    }

    public function resetearWizard()
    {
        $this->paso = 1;
        // Resetea aquí todos los campos necesarios a sus valores por defecto
        // Ejemplo:
        // $this->datosGenerales = [...];
        // $this->integrantes = [];
        // $this->vinculacion = [];
        // $this->instituciones = [];
    }

    // Métodos para el flujo del wizard
    public function guardarPaso1()
    {
        // Validación básica del primer paso
        $this->validate([
            'datosGenerales.titulo' => 'required|string|max:255',
            // Agrega aquí el resto de tus reglas si es necesario
        ]);
        $this->siguiente();
    }

    public function siguiente()
    {
        if ($this->paso < $this->maxPaso) {
            $this->paso++;
        }
    }

    // Paso 2: Integrantes
    public $integrantes = [];

    // Propiedades para el multiselect de categorías
    public $categoriasSeleccionadas = [];
    public $todasCategorias = [];
    public $nuevoIntegrante = [
        'dni' => '',
        'nombre' => '',
        'correo' => '',
        'rol' => '',
        'id_persona' => null,
    ];
    // Paso 3: Vinculación OER/AER
    public $oerSeleccionado = '';
    public $aersSeleccionados = [];
    public $odsSeleccionados = [];

    // Lista temporal de vinculaciones agregadas
    public $vinculaciones = [];

    /**
     * Método público que maneja el evento emitido desde JS cuando se selecciona un OER
     */
    public function setOerSeleccionado($oerId)
    {
        \Illuminate\Support\Facades\Log::info('WizardProyecto: setOerSeleccionado llamado', ['oerId' => $oerId]);
        $this->oerSeleccionado = $oerId;
        // Esto activará automáticamente el método updatedOerSeleccionado que ya existe
    }

    /**
     * Método público que maneja el evento emitido desde JS cuando se seleccionan AERs
     */
    public function setAersSeleccionados($aers)
    {
        \Illuminate\Support\Facades\Log::info('WizardProyecto: setAersSeleccionados llamado', ['aers' => $aers]);
        $this->aersSeleccionados = $aers;
        // Limpiar errores si hay selección válida
        if (!empty($aers)) {
            $this->resetErrorBag('aersSeleccionados');
        }
    }

    /**
     * Método público que maneja el evento emitido desde JS cuando se seleccionan ODS
     */
    public function setOdsSeleccionados($ods)
    {
        \Illuminate\Support\Facades\Log::info('WizardProyecto: setOdsSeleccionados llamado', ['ods' => $ods]);
        $this->odsSeleccionados = $ods;
        // Limpiar errores si hay selección válida
        if (!empty($ods)) {
            $this->resetErrorBag('odsSeleccionados');
        }
    }

    // Guardar todas las vinculaciones OER-AER-ODS al finalizar el wizard
    public function guardarVinculaciones($proyecto_id)
    {
        // Asume que $proyecto_id está disponible (puede ser propiedad o parámetro)
        $proyecto = \App\Models\Proyecto::findOrFail($proyecto_id);
        // Eliminar vinculaciones previas si es necesario
        if ($proyecto->vinculacion) {
            $proyecto->vinculacion->vinculacionOer()->delete();
            $proyecto->vinculacion->vinculacionOds()->delete();
            $proyecto->vinculacion->delete();
        }
        // Crear nueva vinculación
        $vinculacion = new \App\Models\Vinculacion();
        $vinculacion->id_proyecto = $proyecto->id_proyecto;
        $vinculacion->save();
        // Recorrer vinculaciones temporales
        foreach ($this->vinculaciones as $vinc) {
            // OER
            $oer = $vinc['oer'];
            $vincOer = new \App\Models\VinculacionOer();
            $vincOer->id_vinculacion = $vinculacion->id_vinculacion;
            $vincOer->id_oer = $oer->id_oer;
            $vincOer->save();
            // AERs
            foreach ($vinc['aers'] as $aer) {
                $vincOerAer = new \App\Models\VinculacionOerAer();
                $vincOerAer->id_vinculacion_oer = $vincOer->id_vinculacion_oer;
                $vincOerAer->id_aer = $aer->id_aer;
                $vincOerAer->save();
            }
            // ODS
            foreach ($vinc['ods'] as $ods) {
                $vincOds = new \App\Models\VinculacionOds();
                $vincOds->id_vinculacion = $vinculacion->id_vinculacion;
                $vincOds->id_ods = $ods->id_ods;
                $vincOds->save();
            }
        }
    }

    // AERs filtrados según OER seleccionado
    public $aersFiltrados = [];

    /**
     * Cuando cambia el OER seleccionado, filtra las AER disponibles y limpia selección previa.
     * Mejora robustez, UX y sincronización JS.
     */
    public function updatedOerSeleccionado($oerId)
    {
        \Illuminate\Support\Facades\Log::info('WizardProyecto: updatedOerSeleccionado llamado', ['oerId' => $oerId]);
        if (!$oerId || !is_numeric($oerId)) {
            \Illuminate\Support\Facades\Log::info('WizardProyecto: OER inválido', ['oerId' => $oerId]);
            $this->aersFiltrados = [];
            // No limpiamos aersSeleccionados para mantener las selecciones previas
            $this->resetErrorBag('aersSeleccionados');
            $this->dispatch('reinicializar-select2-aer');
            return;
        }

        $oer = \App\Models\Oer::with('aers')->find($oerId);
        \Illuminate\Support\Facades\Log::info('WizardProyecto: OER encontrado', ['oer' => $oer]);
        $this->aersFiltrados = $oer ? $oer->aers->toArray() : [];
        \Illuminate\Support\Facades\Log::info('WizardProyecto: AER filtrados', ['aersFiltrados' => $this->aersFiltrados]);
        // No limpiamos aersSeleccionados para mantener las selecciones previas
        $this->resetErrorBag('aersSeleccionados');
        $this->dispatch('reinicializar-select2-aer');
    }
    
    public function updatedAersSeleccionados($aers)
    {
        \Illuminate\Support\Facades\Log::info('WizardProyecto: updatedAersSeleccionados llamado', ['aers' => $aers]);
        
        // Si ya hay un OER seleccionado o no hay AERs seleccionados, no hacemos nada
        if ($this->oerSeleccionado || empty($this->aersSeleccionados)) {
            return;
        }
        
        // Buscar el último AER seleccionado
        $ultimoAerId = end($this->aersSeleccionados);
        
        // Buscar a qué OER pertenece este AER
        $aer = \App\Models\Aer::with('oer')->find($ultimoAerId);
        
        if ($aer && $aer->oer) {
            // Seleccionar automáticamente el OER correspondiente
            $this->oerSeleccionado = $aer->oer->id_oer;
            
            // Actualizar la lista de AERs filtrados
            $oer = \App\Models\Oer::with('aers')->find($this->oerSeleccionado);
            $this->aersFiltrados = $oer ? $oer->aers->toArray() : [];
            
            \Illuminate\Support\Facades\Log::info('WizardProyecto: OER seleccionado automáticamente', [
                'oerSeleccionado' => $this->oerSeleccionado, 
                'porAer' => $ultimoAerId
            ]);
        }
    }



    /**
 * Agrega una nueva vinculación OER-AER-ODS al array temporal y limpia selects.
 * Emite evento para reinicializar Select2 tras render Livewire.
 */
public function agregarVinculacion()
{
    $this->validate([
        'oerSeleccionado' => 'required',
        'aersSeleccionados' => 'required|array|min:1',
        'odsSeleccionados' => 'required|array|min:1',
    ]);
    // Limpiar errores previos
    $this->resetErrorBag();

    // Guardar vinculación en el array
    $oer = \App\Models\Oer::find($this->oerSeleccionado);
    $aers = \App\Models\Aer::whereIn('id_aer', $this->aersSeleccionados)->get();
    $ods = \App\Models\Ods::whereIn('id_ods', $this->odsSeleccionados)->get();
    $this->vinculaciones[] = [
        'oer' => $oer,
        'aers' => $aers,
        'ods' => $ods,
    ];

    // Limpiar selects y arrays
    $this->oerSeleccionado = '';
    $this->aersSeleccionados = [];
    $this->odsSeleccionados = [];
    $this->aersFiltrados = [];

    // Emitir evento JS para reinicializar Select2 tras el render
    $this->dispatch('reinicializar-select2-todos');
}

    public function eliminarVinculacion($index)
    {
        unset($this->vinculaciones[$index]);
        $this->vinculaciones = array_values($this->vinculaciones);
    }

    public function agregarIntegrante()
    {
        $this->validate([
            'nuevoIntegrante.dni' => 'required',
            'nuevoIntegrante.nombre' => 'required',
            'nuevoIntegrante.correo' => 'required|email',
            'nuevoIntegrante.rol' => 'required',
        ]);
        $this->integrantes[] = $this->nuevoIntegrante;
        $this->nuevoIntegrante = [
            'dni' => '',
            'nombre' => '',
            'correo' => '',
            'rol' => '',
            'id_persona' => null,
        ];
    }

    // Autocompletado solo por botón
    public function buscarDni()
    {
        $dni = $this->nuevoIntegrante['dni'];
        if(strlen($dni) === 8) {
            $persona = \Illuminate\Support\Facades\DB::table('persona')->where('nro_doc', $dni)->first();
            if ($persona) {
                $this->nuevoIntegrante['nombre'] = $persona->nombres ?? ($persona->nombre ?? ($persona->nombre_completo ?? ''));
                $this->nuevoIntegrante['correo'] = $persona->correo ?? ($persona->email ?? '');
                $this->nuevoIntegrante['id_persona'] = $persona->id_persona ?? $persona->id ?? null;
            } else {
                $this->nuevoIntegrante['nombre'] = '';
                $this->nuevoIntegrante['correo'] = '';
                $this->nuevoIntegrante['id_persona'] = null;
            }
        } else {
            $this->nuevoIntegrante['nombre'] = '';
            $this->nuevoIntegrante['correo'] = '';
            $this->nuevoIntegrante['id_persona'] = null;
        }
    }

    public function eliminarIntegrante($index)
    {
        $integrantes = $this->integrantes;
        unset($integrantes[$index]);
        $this->integrantes = array_values($integrantes);
        // Forzar reactividad manual si necesario (Livewire v3):
        $this->integrantes = collect($this->integrantes)->values()->toArray();
    }

    public function anterior()
    {
        if ($this->paso > 1) {
            $this->paso--;
        }
    }
    // ...el resto de tu lógica del wizard

    public $paso = 1;
    public $maxPaso = 5;

    // Datos de cada paso (se irán llenando en los siguientes pasos)
    public $datosGenerales = [
        'titulo' => '',
        'id_linea_investigacion' => '',
        'nombre_comercial' => '',
        'id_escuela' => '',
        'id_tipo_proyecto' => '',
        'id_trl' => '',
        'id_fase' => '',
        'fecha_inicio' => '',
        'fecha_fin' => '',
        'presupuesto' => '',
        'resumen_ejecutivo' => '',
        'problema' => '',
        'beneficiario' => '',
        'solucion' => '',
        'descripcion' => '',
    ];

    protected $rules = [
        'datosGenerales.titulo' => 'required|string|max:255',
        // ... el resto de tus reglas
    ];

    /**
     * Carga datos de una vinculación existente para un proyecto
     * @param int $proyecto_id ID del proyecto
     */
    public function cargarVinculacionExistente($proyecto_id)
    {
        // Buscar vinculación existente con todas sus relaciones
        $vinculacion = \App\Models\Vinculacion::with([
            'vinculacionOer',
            'vinculacionOds.ods',
            'instituciones'
        ])->where('id_proyecto', $proyecto_id)->first();

        if ($vinculacion) {
            $this->vinculacionExistente = $vinculacion;

            // Inicializar vinculaciones desde los datos existentes
            foreach ($vinculacion->vinculacionOer as $vincOer) {
                $oer = \App\Models\Oer::find($vincOer->id_oer);

                // Obtener AERs asociados a este OER para esta vinculación
                $aersIds = \App\Models\VinculacionOerAer::where('id_vinculacion_oer', $vincOer->id_vinculacion_oer)
                    ->pluck('id_aer')
                    ->toArray();
                $aers = \App\Models\Aer::whereIn('id_aer', $aersIds)->get();

                // Obtener ODS vinculados a esta vinculación
                $odsIds = $vinculacion->vinculacionOds->pluck('id_ods')->toArray();
                $odsRelacionados = \App\Models\Ods::whereIn('id_ods', $odsIds)->get();

                // Agregar a nuestra lista temporal de vinculaciones
                $this->vinculaciones[] = [
                    'oer' => $oer,
                    'aers' => $aers,
                    'ods' => $odsRelacionados
                ];
            }
        }
    }

    public function cargarCategorias()
    {
        $this->todasCategorias = [
            (object)[
                'nombre' => 'Tecnología',
                'children' => [
                    (object)['id' => 1, 'nombre' => 'Frontend'],
                    (object)['id' => 2, 'nombre' => 'Backend'],
                    (object)['id' => 3, 'nombre' => 'DevOps'],
                ]
            ],
            (object)[
                'nombre' => 'Salud',
                'children' => [
                    (object)['id' => 4, 'nombre' => 'Nutrición'],
                    (object)['id' => 5, 'nombre' => 'Deporte'],
                ]
            ]
        ];
    }

    public function render()
    {
        return view('livewire.wizard-proyecto', [
            'lineasInvestigacion' => \App\Models\LineaInvestigacion::all(),
            'escuelas' => \App\Models\Escuela::all(),
            'tiposProyecto' => \App\Models\TipoProyecto::all(),
            'trlNiveles' => \App\Models\Trl::pluck('descripcion', 'id'),
            'fases' => \Illuminate\Support\Facades\DB::table('fases_ditt')->get(),
            'instituciones' => \Illuminate\Support\Facades\DB::table('institucion_colaboradora')->get(),
            'rolesProyecto' => ['Investigador Principal', 'Investigador', 'Colaborador', 'Estudiante', 'Responsable Técnico'],
            'oers' => \App\Models\Oer::all(),
            'aers' => \App\Models\Aer::all(),
            'ods' => \App\Models\Ods::all(),
            'tieneVinculacionExistente' => $this->vinculacionExistente !== null
        ]);
    }
}
