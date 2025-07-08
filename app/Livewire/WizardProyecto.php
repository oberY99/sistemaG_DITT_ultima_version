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
    public $oersSeleccionados = [];
    public $oerSeleccionado = ''; // Mantenemos por compatibilidad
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
        
        // Si no hay AERs seleccionados, no hacemos nada
        if (empty($this->aersSeleccionados)) {
            return;
        }
        
        // Verificar todos los AERs seleccionados y asegurarnos de que sus OERs estén seleccionados
        $aers = \App\Models\Aer::with('oer')->whereIn('id_aer', $this->aersSeleccionados)->get();
        $oersActualizados = [];
        
        foreach ($aers as $aer) {
            if ($aer->oer && !in_array($aer->oer->id_oer, $this->oersSeleccionados)) {
                $this->oersSeleccionados[] = $aer->oer->id_oer;
                $oersActualizados[] = $aer->oer->id_oer;
                
                // Mantener actualizado el campo de compatibilidad con el último OER
                $this->oerSeleccionado = $aer->oer->id_oer;
            }
        }
        
        // Si no había OERs seleccionados antes, actualizar la lista de AERs filtrados
        if (count($this->aersFiltrados) == 0 && !empty($oersActualizados)) {
            $primerOerId = reset($oersActualizados);
            $oer = \App\Models\Oer::with('aers')->find($primerOerId);
            if ($oer) {
                $this->aersFiltrados = $oer->aers->toArray();
            }
        }
        
        if (!empty($oersActualizados)) {
            \Illuminate\Support\Facades\Log::info('WizardProyecto: OERs agregados automáticamente', [
                'oersSeleccionados' => $this->oersSeleccionados,
                'oersActualizados' => $oersActualizados
            ]);

            // Forzar la actualización del DOM para reflejar los OERs seleccionados
            $this->dispatch('oer-seleccionado-auto', oers: $this->oersSeleccionados);
        }
    }



    /**
 * Agrega una nueva vinculación OER-AER-ODS al array temporal y limpia selects.
 * Emite evento para reinicializar Select2 tras render Livewire.
 */
public function agregarVinculacion()
{
    $this->validate([
        'oersSeleccionados' => 'required|array|min:1',
        'aersSeleccionados' => 'required|array|min:1',
        'odsSeleccionados' => 'required|array|min:1',
    ]);
    // Limpiar errores previos
    $this->resetErrorBag();

    // Guardar vinculación en el array
    $oers = \App\Models\Oer::whereIn('id_oer', $this->oersSeleccionados)->get();
    $aers = \App\Models\Aer::whereIn('id_aer', $this->aersSeleccionados)->get();
    $ods = \App\Models\Ods::whereIn('id_ods', $this->odsSeleccionados)->get();
    $this->vinculaciones[] = [
        'oers' => $oers,
        'aers' => $aers,
        'ods' => $ods,
    ];

    // Limpiar selects y arrays
    $this->oersSeleccionados = [];
    $this->oerSeleccionado = ''; // Para compatibilidad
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
        'nuevoIntegrante.dni' => 'required|digits:8',
        'nuevoIntegrante.nombre' => 'required|string|max:255',
        'nuevoIntegrante.correo' => 'required|email|max:255',
        'nuevoIntegrante.rol' => 'required|string',
    ]);

    // Verificar si el integrante ya fue agregado por DNI
    foreach ($this->integrantes as $integrante) {
        if ($integrante['dni'] === $this->nuevoIntegrante['dni']) {
            $this->dispatch('notificar', ['tipo' => 'error', 'titulo' => 'Error', 'mensaje' => 'El integrante con DNI ' . $this->nuevoIntegrante['dni'] . ' ya ha sido agregado.']);
            return;
        }
    }

    $this->integrantes[] = $this->nuevoIntegrante;
    $this->dispatch('notificar', ['tipo' => 'success', 'titulo' => 'Éxito', 'mensaje' => 'Integrante agregado correctamente.']);
    
    // Limpiar el formulario para el siguiente integrante
    $this->nuevoIntegrante = [
        'dni' => '',
        'nombre' => '',
        'correo' => '',
        'rol' => 'Estudiante', // Restablecer al rol por defecto
        'id_persona' => null,
    ];
}

public function buscarDni()
{
    $dni = trim($this->nuevoIntegrante['dni']);
    $this->dniBuscado = $dni;
    $this->dniEncontrado = false;
    $this->dniYaAgregado = false;

    if (strlen($dni) !== 8 || !ctype_digit($dni)) {
        $this->dispatch('notificar', ['tipo' => 'error', 'titulo' => 'DNI Inválido', 'mensaje' => 'El DNI debe contener exactamente 8 dígitos numéricos.']);
        $this->reset('nuevoIntegrante');
        return;
    }

    // Verificar si el DNI ya está en la lista de integrantes
    foreach ($this->integrantes as $integrante) {
        if ($integrante['dni'] === $dni) {
            $this->dniYaAgregado = true;
            // No es necesario continuar si ya está agregado
        }
    }

    $persona = \Illuminate\Support\Facades\DB::table('persona')->where('nro_doc', $dni)->first();

    if ($persona) {
        // Asignar usando los nombres de columna exactos de la tabla 'persona'
        $this->nuevoIntegrante['nombre'] = $persona->nombres;
        $this->nuevoIntegrante['correo'] = $persona->correo;
        $this->nuevoIntegrante['id_persona'] = $persona->id_persona;
        $this->dniEncontrado = true;

        $this->dispatch('notificar', ['tipo' => 'success', 'titulo' => 'Persona Encontrada', 'mensaje' => 'Datos de ' . $this->nuevoIntegrante['nombre'] . ' cargados.']);
    } else {
        $this->reset('nuevoIntegrante.nombre', 'nuevoIntegrante.correo', 'nuevoIntegrante.id_persona');
        $this->dispatch('notificar', ['tipo' => 'info', 'titulo' => 'No Encontrado', 'mensaje' => 'No se encontró una persona con DNI ' . $dni . '. Puede registrar los datos manualmente.']);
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

    // Propiedades para la gestión de integrantes
    public $dniBuscado = '';
    public $dniEncontrado = false;
    public $dniYaAgregado = false;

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
