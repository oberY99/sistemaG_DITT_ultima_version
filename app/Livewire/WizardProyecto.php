<?php

namespace App\Livewire;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\On; 
use App\Models\Proyecto;

class WizardProyecto extends Component
{
    public $proyecto_id;
    public $mostrarModal = false;

    // Propiedad pública para ser actualizada por el componente padre
    public $proyectoIdParaEditar = null;
    public $paso = 1;
    public $modo = 'crear'; // 'crear' o 'editar'
    public $modoEdicion = false; // Indica si estamos editando un proyecto existente o creando uno nuevo
    public $institucionesColaboradoras = [];
    public $vinculacionExistente = null;
    
    
    // Propiedades para Línea y Sublínea de Investigación
    public $lineasInvestigacion = [];
    public $subLineasInvestigacion = [];
    public $selectedLinea = null;
    public $selectedSubLinea = null;

    protected $listeners = [
        'abrirWizardProyecto' => 'mostrarWizard',
        'abrirWizardEdicion' => 'mostrarWizardEdicion',
        'setOerSeleccionado' => 'setOerSeleccionado',
        'setAersSeleccionados' => 'setAersSeleccionados',
        'setOdsSeleccionados' => 'setOdsSeleccionados'
    ];


    public function mount($modo = 'crear', $proyectoId = null)
    {
        $this->modo = $modo;
        $this->proyecto_id = $proyectoId;
        $this->cargarCategorias();
        $this->lineasInvestigacion = \App\Models\LineaInvestigacion::orderBy('nombre')->get();
    
        if ($this->modo === 'editar' && $proyectoId) {
            $this->cargarDatosProyecto($proyectoId);
        }
    }

    


    public function cargarDatosProyecto($proyectoId)
    {
        \Log::info("=== INICIO: Cargando proyecto con ID: {$proyectoId} ===");
        
        try {
            // Cargamos el proyecto con todas las relaciones necesarias
            $proyecto = Proyecto::with([
                'integrantes.persona',
                'vinculacion',
                'vinculacion.institucionesColaboradoras',
                'estadoProyecto',
                'tipoProyecto',
                'escuela',
                'sublineaInvestigacion',
                'lineaInvestigacion',
                'fase',
                'asesor',
                'trl'
            ])->findOrFail($proyectoId);
            
            // 1. Cargar datos del proyecto principal
            $this->datosGenerales = $proyecto->only([
                'id_proyecto', 'titulo', 'nombre_comercial', 'descripcion', 'resumen_ejecutivo',
                'id_tipo_proyecto', 'id_estado_proyecto', 'id_escuela', 'id_trl', 'id_fase',
                'presupuesto', 'id_sublinea_investigacion'
            ]);

            // 2. Formatear fechas
            $this->datosGenerales['fecha_inicio'] = $proyecto->fecha_inicio ? $proyecto->fecha_inicio->format('Y-m-d') : null;
            $this->datosGenerales['fecha_fin'] = $proyecto->fecha_fin ? $proyecto->fecha_fin->format('Y-m-d') : null;

            // 3. Cargar datos desde la relación resumenProyecto (la clave del problema)
            
            if ($proyecto->resumenProyecto) {
                $this->datosGenerales['problema'] = $proyecto->resumenProyecto->problema;
                $this->datosGenerales['beneficiario'] = $proyecto->resumenProyecto->beneficiario;
                $this->datosGenerales['solucion'] = $proyecto->resumenProyecto->solucion_propuesta;
                // Puedes añadir más campos del resumen aquí si es necesario
            }

            // 4. Cargar y seleccionar Línea y Sublínea de Investigación
            if ($proyecto->sublineaInvestigacion) {
                $this->datosGenerales['id_linea_investigacion'] = $proyecto->sublineaInvestigacion->id_linea_investigacion;
                // Esto llenará el select de sublíneas
                $this->updatedDatosGeneralesIdLineaInvestigacion($this->datosGenerales['id_linea_investigacion']);
                // Esto seleccionará la sublínea correcta
                $this->datosGenerales['id_sublinea_investigacion'] = $proyecto->id_sublinea_investigacion;
            }

            \Log::info("Datos generales cargados y formateados (con resumen)", ['datos' => $this->datosGenerales]);
            
            // 2. Cargar integrantes, incluyendo el correo desde la relación 'persona'
            $this->integrantes = $proyecto->integrantes->map(function ($integrante) {
                return [
                    'id_integrante' => $integrante->id_integrante,
                    'id_persona' => $integrante->id_persona,
                    'dni' => $integrante->dni,
                    'nombre' => $integrante->nombre,
                    'rol' => $integrante->vinculo,
                    'correo' => $integrante->persona->correo ?? 'N/A', // Tomamos el correo de la relación
                    'editando' => false
                ];
            })->toArray();
            \Log::info("Integrantes cargados", ['count' => count($this->integrantes)]);
            
            // 3. Cargar vinculación si existe
            if ($proyecto->vinculacion) {
                // Cargar relaciones necesarias con consultas optimizadas
                $vinculacion = $proyecto->vinculacion->load([
                    'institucionesColaboradoras',
                    'vinculacionOer' => function($query) {
                        $query->with(['oer', 'vinculacionOerAer.aer']);
                    },
                    'vinculacionOds.ods'
                ]);

                // Cargar instituciones colaboradoras
                $this->institucionesColaboradoras = $vinculacion->institucionesColaboradoras->toArray();

                // Cargar y reestructurar OER/AER/ODS para reflejar la estructura guardada
                $this->vinculaciones = [];
                
                // 1. Obtener todos los OER y AER vinculados
                $oers = $vinculacion->vinculacionOer->pluck('oer')->filter()->unique('id_oer');
                $aers = $vinculacion->vinculacionOer->flatMap(function($vincOer) {
                    return $vincOer->vinculacionOerAer->pluck('aer');
                })->filter()->unique('id_aer');

                // 2. Obtener todos los ODS vinculados
                $ods = $vinculacion->vinculacionOds->pluck('ods')->flatten()->filter()->unique('id_ods');

                // 3. Si hay alguna vinculación, crear una única entrada para la tabla
                if ($oers->isNotEmpty() || $aers->isNotEmpty() || $ods->isNotEmpty()) {
                    $this->vinculaciones[] = [
                        'oers' => $oers->values(),
                        'aers' => $aers->values(),
                        'ods' => $ods->values(),
                    ];
                }

                \Log::info("Vinculación, OER/AER/ODS e instituciones cargadas", [
                    'vinculacion_id' => $proyecto->vinculacion->id_vinculacion,
                    'vinculaciones_count' => count($this->vinculaciones),
                    'instituciones_count' => count($this->institucionesColaboradoras)
                ]);
            } else {
                $this->vinculaciones = [];
                $this->institucionesColaboradoras = [];
                \Log::info("No se encontró vinculación para el proyecto");
            }
            
            \Log::info("=== FIN: Datos cargados correctamente para el proyecto ID: {$proyectoId} ===");
        } catch (\Exception $e) {
            \Log::error("Error al cargar datos del proyecto ID {$proyectoId}: " . $e->getMessage());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar los datos del proyecto.'
            ]);
        }
    }

    /**
     * Método para abrir el wizard en modo creación
     * @param int|null $proyecto_id ID opcional de proyecto para cargar vinculación
     */
    public function mostrarWizard($proyecto_id = null)
    {
        $this->resetearWizard();
        $this->modoEdicion = false;

        // Si tenemos un ID de proyecto, intentamos cargar su vinculación
        if ($proyecto_id) {
            $this->cargarVinculacionExistente($proyecto_id);
        }

        $this->mostrarModal = true;
    }
    
    /**
     * Método para abrir el wizard en modo edición
     * @param int $proyecto_id ID del proyecto a editar
     */
    #[On('abrirWizardEdicion')]
    public function mostrarWizardEdicion($proyecto_id)
    {
        \Illuminate\Support\Facades\Log::info("PASO 4: WizardProyecto - Recibida orden final para mostrar modal para el proyecto ID: {$proyecto_id}");

        \Illuminate\Support\Facades\Log::info("Abriendo wizard para editar proyecto: {$proyecto_id}");
        
        try {
            // 1. Resetear el estado del wizard para asegurar un inicio limpio
            $this->resetearWizard();
            $this->modoEdicion = true;
            $this->proyecto_id = $proyecto_id;
            
            // 2. Centralizar la carga de datos llamando al método que ya hemos corregido.
            $this->cargarDatosProyecto($proyecto_id);
            
            
            \Illuminate\Support\Facades\Log::info("Proyecto cargado con éxito para edición: {$proyecto->titulo}");
            
            // 4. Mostrar el modal solo si todo lo anterior fue exitoso
            $this->mostrarModal = true;

            \Illuminate\Support\Facades\Log::info("Modal de edición abierto con éxito para proyecto ID: {$proyecto_id}");


            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            \Illuminate\Support\Facades\Log::error("Error al cargar proyecto para edición: No se encontró el proyecto {$proyecto_id}");
            $this->dispatch('mostrar-alerta', ['tipo' => 'error', 'mensaje' => 'No se encontró el proyecto seleccionado.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Error al cargar proyecto para edición: " . $e->getMessage());
            \Illuminate\Support\Facades\Log::error($e->getTraceAsString());
            $this->dispatch('mostrar-alerta', ['tipo' => 'error', 'mensaje' => 'Ocurrió un error inesperado al cargar el proyecto.']);
        }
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
        $this->reset([
            'paso',
            'datosGenerales',
            'integrantes',
            'vinculaciones',
            'institucionesColaboradoras',
            'selectedLinea',
            'selectedSubLinea',
            'modoEdicion',
            'proyecto_id'
        ]);
        $this->subLineasInvestigacion = [];
        $this->paso = 1;
        $this->modoEdicion = false;
        
        // Inicializar datos generales con valores por defecto
        $this->datosGenerales = [
            'titulo' => '',
            'nombre_comercial' => '',
            'descripcion' => '',
            'resumen_ejecutivo' => '',
            'objetivo_general' => '',
            'justificacion' => '',
            'fecha_inicio' => date('Y-m-d'),
            'fecha_fin' => date('Y-m-d', strtotime('+6 months')),
            'id_escuela' => null,
            'id_tipo_proyecto' => null,
            'id_estado_proyecto' => 1, // Por defecto 'En Proceso'
            'id_linea_investigacion' => null,
            'id_sublinea_investigacion' => null,
            'id_trl' => null,
            'id_fase' => null,
            'nro_celular' => '',
            'correo' => ''
        ];
        
        // Otros arrays vacíos
        $this->integrantes = [];
        $this->vinculaciones = [];
        $this->institucionesColaboradoras = [];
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
        'id_persona' => '',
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

    // --- Validación de duplicados por combinación OER+AER+ODS ---
    $duplicados = [];
    $combinacionesExistentes = collect();
    foreach ($this->vinculaciones as $vinc) {
        foreach ($vinc['oers'] as $oer) {
            foreach ($vinc['aers'] as $aer) {
                foreach ($vinc['ods'] as $ods) {
                    $combinacionesExistentes->push([
                        'oer' => $oer->id_oer,
                        'aer' => $aer->id_aer,
                        'ods' => $ods->id_ods
                    ]);
                }
            }
        }
    }

    $combinacionesDuplicadas = [];
    foreach ($this->oersSeleccionados as $oerId) {
        foreach ($this->aersSeleccionados as $aerId) {
            foreach ($this->odsSeleccionados as $odsId) {
                $yaExiste = $combinacionesExistentes->contains(function($comb) use ($oerId, $aerId, $odsId) {
                    return $comb['oer'] == $oerId && $comb['aer'] == $aerId && $comb['ods'] == $odsId;
                });
                if ($yaExiste) {
                    $oer = \App\Models\Oer::find($oerId);
                    $aer = \App\Models\Aer::find($aerId);
                    $ods = \App\Models\Ods::find($odsId);
                    $combinacionesDuplicadas[] = "OER: '{$oer->nombre}', AER: '{$aer->nombre}', ODS: '{$ods->nombre}'";
                }
            }
        }
    }

    if (!empty($combinacionesDuplicadas)) {
        $mensaje = "Ya existe(n) la(s) siguiente(s) combinación(es):\n" . implode("\n", $combinacionesDuplicadas);
        $this->dispatch('notificar', [
            'tipo' => 'error',
            'titulo' => 'Combinación duplicada',
            'mensaje' => $mensaje
        ]);
        // También marcamos el error en los campos para mayor claridad
        $this->addError('oersSeleccionados', 'Ya existe una combinación igual.');
        $this->addError('aersSeleccionados', 'Ya existe una combinación igual.');
        $this->addError('odsSeleccionados', 'Ya existe una combinación igual.');
        return;
    }
    // --- Fin de la validación de duplicados por combinación ---

    // Guardar vinculación en el array
    $oers = \App\Models\Oer::whereIn('id_oer', $this->oersSeleccionados)->get();
    $aers = \App\Models\Aer::whereIn('id_aer', $this->aersSeleccionados)->get();
    $ods = \App\Models\Ods::whereIn('id_ods', $this->odsSeleccionados)->get();
    
    // Como ahora todo se agrupa, fusionamos con la vinculación existente si la hay
    if (isset($this->vinculaciones[0])) {
        $this->vinculaciones[0]['oers'] = collect($this->vinculaciones[0]['oers'])->merge($oers)->unique('id_oer');
        $this->vinculaciones[0]['aers'] = collect($this->vinculaciones[0]['aers'])->merge($aers)->unique('id_aer');
        $this->vinculaciones[0]['ods'] = collect($this->vinculaciones[0]['ods'])->merge($ods)->unique('id_ods');
    } else {
        $this->vinculaciones[] = [
            'oers' => $oers,
            'aers' => $aers,
            'ods' => $ods,
        ];
    }

    // Limpiar selects y arrays
    $this->oersSeleccionados = [];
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
        $this->nuevoIntegrante['nombre'] = '';
            $this->nuevoIntegrante['correo'] = '';
            $this->nuevoIntegrante['id_persona'] = null;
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

    public $maxPaso = 5;

    public $tiposInstitucion = [
        'Pública' => 'Pública',
        'Privada' => 'Privada',
        'Sin fines de lucro' => 'Sin fines de lucro'
    ];

    // Propiedades para la gestión de integrantes
    public $dniBuscado = '';
    public $dniEncontrado = false;
    public $dniYaAgregado = false;

    // Propiedades para la gestión de instituciones colaboradoras
    public $nuevaInstitucion = [
        'tipo' => '',
        'nombre' => '',
        'dni_representante' => '',
        'nombre_representante' => '',
        'correo_representante' => '',
        'cargo_representante' => '',
    ];

    // Datos de cada paso (se irán llenando en los siguientes pasos)
    public $datosGenerales = [
        'titulo' => '',
        'id_linea_investigacion' => '',
        'id_sublinea_investigacion' => '',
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

    public function agregarInstitucion()
    {
        $this->validate([
            'nuevaInstitucion.tipo' => 'required',
            'nuevaInstitucion.nombre_institucion' => 'required|string|max:255',
            'nuevaInstitucion.dni_representante' => 'nullable|digits:8',
            'nuevaInstitucion.nombre_representante' => 'required|string|max:255',
            'nuevaInstitucion.correo_representante' => 'required|email|max:255',
            'nuevaInstitucion.cargo_representante' => 'required|string|max:255',
        ]);

        $this->institucionesColaboradoras[] = $this->nuevaInstitucion;

        $this->reset('nuevaInstitucion');

        $this->dispatch('notificar', ['tipo' => 'success', 'titulo' => 'Éxito', 'mensaje' => 'Institución agregada correctamente.']);
    }

    public function eliminarInstitucion($index)
    {
        if (isset($this->institucionesColaboradoras[$index])) {
            unset($this->institucionesColaboradoras[$index]);
            $this->institucionesColaboradoras = array_values($this->institucionesColaboradoras); // Re-indexar el array
            $this->dispatch('notificar', ['tipo' => 'info', 'titulo' => 'Eliminado', 'mensaje' => 'Institución eliminada de la lista.']);
        }
    }

    public function pasoAnterior()
    {
        if ($this->paso > 1) {
            $this->paso--;
        }
    }

    public function siguientePaso()
    {
        // Debug - Log de valores antes de validar
        \Illuminate\Support\Facades\Log::info('Valores al intentar pasar de paso:', [
            'id_linea_investigacion' => $this->datosGenerales['id_linea_investigacion'] ?? 'no definido',
            'id_sublinea_investigacion' => $this->datosGenerales['id_sublinea_investigacion'] ?? 'no definido',
        ]);

        // Debug - Mostrar los valores actuales
        $this->js("console.log('Valores actuales:',{\n    linea: '" . ($this->datosGenerales['id_linea_investigacion'] ?? 'no definido') . "',\n    sublinea: '" . ($this->datosGenerales['id_sublinea_investigacion'] ?? 'no definido') . "'\n});");

        // Validaciones según el paso actual
        if ($this->paso == 1) {
            // Si la sublínea está seleccionada pero sigue dando error, forzamos su valor como entero
            if (!empty($this->datosGenerales['id_sublinea_investigacion'])) {
                $this->datosGenerales['id_sublinea_investigacion'] = (int)$this->datosGenerales['id_sublinea_investigacion'];
            }
            if (!empty($this->datosGenerales['id_linea_investigacion'])) {
                $this->datosGenerales['id_linea_investigacion'] = (int)$this->datosGenerales['id_linea_investigacion'];
            }

            // Reiniciar mensajes de error manualmente
            $this->resetErrorBag(['datosGenerales.id_sublinea_investigacion', 'datosGenerales.id_linea_investigacion']);

            $this->validate([
                'datosGenerales.titulo' => 'required|string|max:255',
                'datosGenerales.id_tipo_proyecto' => 'required|integer',
                'datosGenerales.fecha_inicio' => 'required|date',
                'datosGenerales.id_linea_investigacion' => 'required|integer',
                'datosGenerales.id_sublinea_investigacion' => 'required|integer',
            ], [
                'datosGenerales.id_linea_investigacion.required' => 'Debe seleccionar una línea de investigación.',
                'datosGenerales.id_sublinea_investigacion.required' => 'Debe seleccionar una sublínea de investigación.',
            ]);
        } elseif ($this->paso == 2) {
            // Validar que haya al menos un integrante
            if (empty($this->integrantes)) {
                $this->dispatch('notificar', [
                    'tipo' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Debes agregar al menos un integrante al proyecto.'
                ]);
                return;
            }
        }
        // Agregar más validaciones según sea necesario para otros pasos

        // Si pasa todas las validaciones, avanzar al siguiente paso
        if ($this->paso < 5) { // Asumiendo que hay 5 pasos en total
            $this->paso++;
        }
    }

    public function guardarWizardCompleto()
    {
        // Mostrar mensaje de inicio para debugging
        $this->js("console.log('Iniciando proceso de guardado...')");

        try {
            // Validar datos requeridos
            $this->validate([
                'datosGenerales.titulo' => 'required|string|max:255',
                'datosGenerales.id_tipo_proyecto' => 'required|exists:tipo_proyecto,id_tipo_proyecto',
                'datosGenerales.fecha_inicio' => 'required|date',
                'datosGenerales.id_sublinea_investigacion' => 'required|exists:sub_linea_investigacion,id',
                'datosGenerales.id_fase' => 'required|exists:fases_ditt,id',
                'datosGenerales.id_trl' => 'nullable|exists:trl,id',
            ], [
                'datosGenerales.id_sublinea_investigacion.required' => 'La sublínea de investigación es obligatoria',
                'datosGenerales.id_sublinea_investigacion.exists' => 'La sublínea de investigación seleccionada no es válida',
                'datosGenerales.id_fase.required' => 'La fase/unidad es obligatoria',
                'datosGenerales.id_fase.exists' => 'La fase/unidad seleccionada no es válida',
                'datosGenerales.id_trl.exists' => 'El nivel TRL seleccionado no es válido',
            ]);

            // Validar que la fecha de fin sea posterior a la de inicio si ambas están presentes
            if (!empty($this->datosGenerales['fecha_fin'])) {
                $fechaInicio = \Carbon\Carbon::parse($this->datosGenerales['fecha_inicio']);
                $fechaFin = \Carbon\Carbon::parse($this->datosGenerales['fecha_fin']);

                if ($fechaFin->lessThan($fechaInicio)) {
                    throw new \Exception('La fecha de finalización debe ser posterior a la fecha de inicio');
                }
            }

            // Verificar que haya al menos un integrante
            if (empty($this->integrantes)) {
                throw new \Exception('Debe agregar al menos un integrante al proyecto');
            }

            // Iniciar transacción para asegurar atomicidad
            DB::beginTransaction();

            // 1. Crear o actualizar el proyecto
            if ($this->modo === 'editar' && !empty($this->proyecto_id)) {
                // Modo edición: Buscar el proyecto existente
                $proyecto = \App\Models\Proyecto::findOrFail($this->proyecto_id);
                $codigo = $proyecto->codigo; // Mantener el código existente
            } else {
                // Modo creación: Crear nuevo proyecto
                $proyecto = new \App\Models\Proyecto();
                
                // Generar código único solo para proyectos nuevos
                $ultimoCodigo = \App\Models\Proyecto::where('codigo', 'like', 'PROY-%')
                    ->orderByRaw('CAST(SUBSTRING(codigo, 6) AS UNSIGNED) DESC')
                    ->first();

                if ($ultimoCodigo) {
                    $numeroActual = (int) str_replace('PROY-', '', $ultimoCodigo->codigo);
                    $siguienteNumero = $numeroActual + 1;
                } else {
                    $siguienteNumero = 1;
                }
                $codigo = 'PROY-' . str_pad($siguienteNumero, 4, '0', STR_PAD_LEFT);
                
                // Asegurarse de que el código no exista
                while (\App\Models\Proyecto::where('codigo', $codigo)->exists()) {
                    $siguienteNumero++;
                    $codigo = 'PROY-' . str_pad($siguienteNumero, 4, '0', STR_PAD_LEFT);
                }
                
                // Asignar el código generado al proyecto
                $proyecto->codigo = $codigo;
            }

            // Asignar datos del proyecto principal
            $proyecto->titulo = $this->datosGenerales['titulo'];
            $proyecto->nombre_comercial = $this->datosGenerales['nombre_comercial'] ?? null;
            $proyecto->id_tipo_proyecto = $this->datosGenerales['id_tipo_proyecto'];
            $proyecto->id_sublinea_investigacion = $this->datosGenerales['id_sublinea_investigacion'];
            $proyecto->id_fase = $this->datosGenerales['id_fase'];
            $proyecto->id_trl = $this->datosGenerales['id_trl'] ?? null;

            // Asegurar que las fechas estén en el formato correcto
            if (!empty($this->datosGenerales['fecha_inicio'])) {
                try {
                    // Convertir explícitamente a formato string para la base de datos
                    $fecha_inicio = \Carbon\Carbon::parse($this->datosGenerales['fecha_inicio'])->toDateTimeString();
                    $proyecto->fecha_inicio = $fecha_inicio;
                } catch (\Exception $e) {
                    \Log::warning('Error al convertir fecha_inicio: ' . $e->getMessage());
                    $proyecto->fecha_inicio = now();
                }
            } else {
                $proyecto->fecha_inicio = now();
            }

            if (!empty($this->datosGenerales['fecha_fin'])) {
                try {
                    // Convertir explícitamente a formato string para la base de datos
                    $proyecto->fecha_fin = \Carbon\Carbon::parse($this->datosGenerales['fecha_fin'])->toDateTimeString();
                } catch (\Exception $e) {
                    \Log::warning('Error al convertir fecha_fin: ' . $e->getMessage());
                    $proyecto->fecha_fin = null; // Nulo como respaldo para fecha_fin
                }
            } else {
                $proyecto->fecha_fin = null; // Es aceptable que fecha_fin sea null
            }

            $proyecto->presupuesto = $this->datosGenerales['presupuesto'] ?? 0;

            // Asignar campos obligatorios sin valores por defecto
            // La descripción es un campo obligatorio según el error SQL
            if (isset($this->datosGenerales['descripcion']) && !empty($this->datosGenerales['descripcion'])) {
                $proyecto->descripcion = $this->datosGenerales['descripcion'];
            } else {
                // Si no hay descripción específica, usar resumen ejecutivo como descripción
                $proyecto->descripcion = $this->datosGenerales['resumen_ejecutivo'] ?? 'Descripción del proyecto: ' . $this->datosGenerales['titulo'];
            }

            // Guardar el resumen ejecutivo en la tabla de proyecto
            // Asegurarse de que no sea nulo ni esté vacío
            $proyecto->resumen_ejecutivo = !empty($this->datosGenerales['resumen_ejecutivo'])
                ? $this->datosGenerales['resumen_ejecutivo']
                : 'Resumen ejecutivo pendiente';

            // Debugging
            \Illuminate\Support\Facades\Log::debug('Datos para proyecto', [
                'titulo' => $proyecto->titulo,
                'resumen_ejecutivo' => $proyecto->resumen_ejecutivo,
                'descripcion' => $proyecto->descripcion
            ]);

            // Asignar sublínea de investigación
            //$proyecto->id_sublinea_investigacion = $this->selectedSubLinea;
            $proyecto->id_sublinea_investigacion = $this->datosGenerales['id_sublinea_investigacion'] ?? null;


            $proyecto->id_trl = $this->datosGenerales['id_trl'] ?? null;

            $proyecto->id_fase = $this->datosGenerales['id_fase'] ?? null;

            // Asignar valores por defecto a campos obligatorios
            $proyecto->id_estado_proyecto = 1; // Estado por defecto: En proceso
            $proyecto->activo = true;

            // Usar los timestamps de Laravel (created_at, updated_at)
            // en lugar de fecha_registro y fecha_actualizacion

            // Guardar el proyecto principal
            $proyecto->save();
            
            // Si estamos en modo edición, actualizar el resumen del proyecto si existe
            if ($this->modo === 'editar' && $this->proyecto_id) {
                $resumenProyecto = \App\Models\ResumenProyecto::where('id_proyecto', $proyecto->id_proyecto)->first();
                if (!$resumenProyecto) {
                    $resumenProyecto = new \App\Models\ResumenProyecto();
                    $resumenProyecto->id_proyecto = $proyecto->id_proyecto;
                }
            } else {
                // Para nuevo proyecto, crear un nuevo resumen
                $resumenProyecto = new \App\Models\ResumenProyecto();
                $resumenProyecto->id_proyecto = $proyecto->id_proyecto;
            }
            
            // Asignar valores al resumen del proyecto
            $resumenProyecto->problema = !empty($this->datosGenerales['problema'])
                ? $this->datosGenerales['problema']
                : 'Problema por definir';
                
            $resumenProyecto->beneficiario = !empty($this->datosGenerales['beneficiario'])
                ? $this->datosGenerales['beneficiario']
                : 'Beneficiario por definir';
                
            $resumenProyecto->solucion_propuesta = !empty($this->datosGenerales['solucion'])
                ? $this->datosGenerales['solucion']
                : 'Solución por definir';
                
            $resumenProyecto->activo = true;

            // Guardar el resumen del proyecto
            if (!$resumenProyecto->save()) {
                throw new \Exception('Error al guardar el resumen del proyecto');
            }
            
            // Debugging
            \Illuminate\Support\Facades\Log::debug('Datos guardados en resumen_proyecto', [
                'id_proyecto' => $proyecto->id_proyecto,
                'problema' => $resumenProyecto->problema,
                'beneficiario' => $resumenProyecto->beneficiario,
                'solucion_propuesta' => $resumenProyecto->solucion_propuesta,
                'modo' => $this->modo,
                'proyecto_id' => $this->proyecto_id
            ]);

            // 2. Guardar integrantes del proyecto
            if ($this->modo === 'editar' && $this->proyecto_id) {
                // En modo edición, primero desactivamos todos los integrantes existentes
                // y luego creamos los nuevos/actualizados
                \App\Models\Integrante::where('proyecto_id', $proyecto->id_proyecto)
                    ->where('activo', true)
                    ->update(['activo' => false]);
            }
            
            foreach ($this->integrantes as $integranteData) {
                // Si estamos en modo edición y el integrante ya tiene un ID, actualizarlo
                if ($this->modo === 'editar' && isset($integranteData['id_integrante'])) {
                    $integrante = \App\Models\Integrante::find($integranteData['id_integrante']);
                    if ($integrante) {
                        $integrante->id_persona = $integranteData['id_persona'] ?? null;
                        $integrante->dni = $integranteData['dni'];
                        $integrante->nombre = $integranteData['nombre'] ?? 'Sin nombre';
                        $integrante->vinculo = $integranteData['rol'] ?? 'Investigador';
                        $integrante->activo = true;
                        $integrante->save();
                        continue; // Continuar con el siguiente integrante
                    }
                }
                
                // Verificar si ya existe el integrante para evitar duplicados
                $existeIntegrante = \App\Models\Integrante::where('dni', $integranteData['dni'])
                    ->where('proyecto_id', $proyecto->id_proyecto)
                    ->where('activo', true)
                    ->exists();

                if (!$existeIntegrante) {
                    // Crear el integrante con solo los campos definidos en el modelo
                    $integrante = new \App\Models\Integrante([
                        'id_persona' => $integranteData['id_persona'] ?? null,
                        'proyecto_id' => $proyecto->id_proyecto,
                        'dni' => $integranteData['dni'],
                        'nombre' => $integranteData['nombre'] ?? 'Sin nombre',
                        'vinculo' => $integranteData['rol'] ?? 'Investigador',
                        'activo' => true
                    ]);

                    if (!$integrante->save()) {
                        throw new \Exception('Error al guardar el integrante: ' . ($integranteData['nombre'] ?? 'Desconocido'));
                    }
                }
            }

            // 3. Manejar instituciones colaboradoras
            if ($this->modo === 'editar' && $this->proyecto_id) {
                // En modo edición, primero desactivamos todas las instituciones existentes
                $vinculacion = \App\Models\Vinculacion::where('id_proyecto', $proyecto->id_proyecto)->first();
                
                if ($vinculacion) {
                    // Eliminar instituciones existentes para reemplazarlas
                    \App\Models\InstitucionColaboradora::where('id_vinculacion', $vinculacion->id_vinculacion)
                        ->delete();
                } else {
                    // Si no existe vinculación, creamos una nueva
                    $vinculacion = new \App\Models\Vinculacion([
                        'id_proyecto' => $proyecto->id_proyecto
                    ]);
                    
                    if (!$vinculacion->save()) {
                        throw new \Exception('Error al crear la vinculación del proyecto');
                    }
                }
            } else {
                // En modo creación, creamos una nueva vinculación
                $vinculacion = new \App\Models\Vinculacion([
                    'id_proyecto' => $proyecto->id_proyecto
                ]);
                
                if (!$vinculacion->save()) {
                    throw new \Exception('Error al crear la vinculación del proyecto');
                }
            }

            // Guardar las instituciones colaboradoras
            if (!empty($this->institucionesColaboradoras)) {
                foreach ($this->institucionesColaboradoras as $institucion) {
                    // Verificar si la institución ya existe (en caso de edición)
                    $institucionExistente = null;
                    if (isset($institucion['id_institucion'])) {
                        $institucionExistente = \App\Models\InstitucionColaboradora::find($institucion['id_institucion']);
                    }
                    
                    if ($institucionExistente) {
                        // Actualizar institución existente
                        $institucionExistente->update([
                            'tipo' => $institucion['tipo'],
                            'nombre_institucion' => $institucion['nombre_institucion'] ?? 'Sin nombre',
                            'dni_representante' => $institucion['dni_representante'] ?? null,
                            'nombre_representante' => $institucion['nombre_representante'] ?? null,
                            'correo_representante' => $institucion['correo_representante'] ?? null,
                            'cargo_representante' => $institucion['cargo_representante'] ?? null
                        ]);
                    } else {
                        // Crear nueva institución
                        $nuevaInstitucion = new \App\Models\InstitucionColaboradora([
                            'id_vinculacion' => $vinculacion->id_vinculacion,
                            'tipo' => $institucion['tipo'],
                            'nombre_institucion' => $institucion['nombre_institucion'] ?? 'Sin nombre',
                            'dni_representante' => $institucion['dni_representante'] ?? null,
                            'nombre_representante' => $institucion['nombre_representante'] ?? null,
                            'correo_representante' => $institucion['correo_representante'] ?? null,
                            'cargo_representante' => $institucion['cargo_representante'] ?? null
                        ]);
                        
                        if (!$nuevaInstitucion->save()) {
                            throw new \Exception('Error al guardar la institución colaboradora: ' . ($institucion['nombre_institucion'] ?? 'sin nombre'));
                        }
                    }
                }
            }

            // 4. Manejar vinculaciones OER-AER-ODS
            if ($this->modo === 'editar' && $this->proyecto_id) {
                // En modo edición, desactivar todas las vinculaciones existentes
                $vinculacion = \App\Models\Vinculacion::where('id_proyecto', $proyecto->id_proyecto)->first();
                
                if ($vinculacion) {
                    // Eliminar en cascada las vinculaciones existentes
                    $vinculacionesOer = \App\Models\VinculacionOer::where('id_vinculacion', $vinculacion->id_vinculacion)->get();
                    foreach ($vinculacionesOer as $vOer) {
                        // Eliminar AERs asociados
                        \App\Models\VinculacionOerAer::where('id_vinculacion_oer', $vOer->id_vinculacion_oer)->delete();
                    }
                    // Eliminar OERs
                    \App\Models\VinculacionOer::where('id_vinculacion', $vinculacion->id_vinculacion)->delete();
                    
                    // Eliminar ODSs
                    \App\Models\VinculacionOds::where('id_vinculacion', $vinculacion->id_vinculacion)->delete();
                } else {
                    // Si no existe vinculación, creamos una nueva
                    $vinculacion = new \App\Models\Vinculacion([
                        'id_proyecto' => $proyecto->id_proyecto
                    ]);
                    
                    if (!$vinculacion->save()) {
                        throw new \Exception('Error al crear la vinculación del proyecto');
                    }
                }
            } elseif (!isset($vinculacion)) {
                // En modo creación, crear una nueva vinculación si no existe
                $vinculacion = new \App\Models\Vinculacion([
                    'id_proyecto' => $proyecto->id_proyecto
                ]);
                
                if (!$vinculacion->save()) {
                    throw new \Exception('Error al crear la vinculación del proyecto');
                }
            }

            // Guardar vinculaciones OER-AER-ODS si existen
            if (!empty($this->vinculaciones)) {
                \Log::debug('Iniciando guardado de vinculaciones', [
                    'cantidad' => count($this->vinculaciones),
                    'estructura' => $this->vinculaciones
                ]);

                // Guardar cada vinculación OER-AER-ODS
                foreach ($this->vinculaciones as $index => $vinc) {
                    \Log::debug("Procesando vinculación #$index", [
                        'oers' => $vinc['oers'] ?? null,
                        'aers' => $vinc['aers'] ?? null,
                        'ods' => $vinc['ods'] ?? null,
                    ]);

                    // Guardar cada OER de la vinculación
                    if (!empty($vinc['oers'])) {
                        foreach ($vinc['oers'] as $oer) {
                            // Verificar si ya existe esta vinculación OER
                            $vinculacionOer = \App\Models\VinculacionOer::where([
                                'id_vinculacion' => $vinculacion->id_vinculacion,
                                'id_oer' => $oer->id_oer
                            ])->first();
                            
                            if (!$vinculacionOer) {
                                $vinculacionOer = new \App\Models\VinculacionOer();
                                $vinculacionOer->id_vinculacion = $vinculacion->id_vinculacion;
                                $vinculacionOer->id_oer = $oer->id_oer;
                                if (!$vinculacionOer->save()) {
                                    throw new \Exception('Error al guardar la vinculación OER');
                                }
                            } else {
                                // La vinculación ya existe, no es necesario hacer nada
                            }

                            // Guardar todos los AER asociados a este OER
                            if (!empty($vinc['aers'])) {
                    foreach ($vinc['aers'] as $aer) {
                        $vinculacionAer = new \App\Models\VinculacionOerAer();
                        $vinculacionAer->id_vinculacion_oer = $vinculacionOer->id_vinculacion_oer;
                        $vinculacionAer->id_aer = $aer->id_aer;

                        if (!$vinculacionAer->save()) {
                            throw new \Exception('Error al guardar la relación OER-AER');
                        }
                    }
                }
            }
        }

        // Guardar todos los ODS asociados a la vinculación
        if (!empty($vinc['ods'])) {
            foreach ($vinc['ods'] as $ods) {
                $vinculacionOds = new \App\Models\VinculacionOds();
                $vinculacionOds->id_vinculacion = $vinculacion->id_vinculacion;
                $vinculacionOds->id_ods = $ods->id_ods;

                if (!$vinculacionOds->save()) {
                    throw new \Exception('Error al guardar la vinculación ODS');
                }
            }
        }
    }
}


            // Ya manejamos las instituciones colaboradoras arriba

            // Confirmar la transacción
            DB::commit();

            // Notificar éxito con mensaje específico para edición o creación
            if ($this->modo === 'editar') {
                $mensaje = 'El proyecto se ha actualizado correctamente: ' . $proyecto->titulo;
            } else {
                $mensaje = 'El proyecto se ha creado correctamente con código: ' . $proyecto->codigo;
            }
            
            $this->dispatch('notificar', [
                'tipo' => 'success',
                'titulo' => '¡Éxito!',
                'mensaje' => $mensaje
            ]);

            // Cerrar el modal
            $this->mostrarModal = false;
            
            // Emitir evento para actualizar el listado de proyectos
            $this->dispatch('proyecto-guardado');

            // Resetear el wizard
            $this->resetearWizard();

            // Emitir evento para actualizar la lista de proyectos si es necesario
            $this->dispatch('proyectoGuardado');

            // Redirigir o actualizar la vista según sea necesario
            return redirect()->route('proyectos.show', $proyecto->id_proyecto);

        } catch (\Exception $e) {
            // Revertir la transacción en caso de error
            DB::rollBack();

            // Mostrar mensaje de error detallado
            $this->js("alert('Error al guardar el proyecto: ' + " . json_encode($e->getMessage()) . ");");

            // También registrar el error en los logs
            \Log::error('Error al guardar proyecto: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    public function registrarSublinea($sublinea_id)
    {
        $this->datosGenerales['id_sublinea_investigacion'] = $sublinea_id;
        \Illuminate\Support\Facades\Log::info('Sublínea registrada (vía wire:change):', ['id_sublinea_investigacion' => $sublinea_id]);
    }

    public function updatedDatosGeneralesIdLineaInvestigacion($linea_id)
    {
        if (!empty($linea_id)) {
            // Cargar las sublíneas basadas en la línea seleccionada
            $this->subLineasInvestigacion = \App\Models\SublineaInvestigacion::where('id_linea_investigacion', $linea_id)
                ->orderBy('nombre')
                ->get();

            // Resetear la sublínea si no es válida para la nueva línea
            if (!empty($this->datosGenerales['id_sublinea_investigacion'])) {
                $sublineaValida = $this->subLineasInvestigacion->contains('id_sublinea_investigacion', $this->datosGenerales['id_sublinea_investigacion']);
                if (!$sublineaValida) {
                    $this->datosGenerales['id_sublinea_investigacion'] = '';
                }
            }
        } else {
            $this->subLineasInvestigacion = [];
            $this->datosGenerales['id_sublinea_investigacion'] = '';
        }
    }


    public function render()
    {
        return view('livewire.wizard-proyecto', [
            'lineasInvestigacion' => \App\Models\LineaInvestigacion::all(),
            'escuelas' => \App\Models\Escuela::all(),
            'tiposProyecto' => \App\Models\TipoProyecto::all(),
            'trlNiveles' => \App\Models\Trl::pluck('descripcion', 'id'),
            'fases' => \Illuminate\Support\Facades\DB::table('fases_ditt')->get(),
            'institucionesColaboradoras' => \Illuminate\Support\Facades\DB::table('institucion_colaboradora')->get(),
            'rolesProyecto' => ['Investigador Principal', 'Investigador', 'Colaborador', 'Estudiante', 'Responsable Técnico'],
            'oers' => \App\Models\Oer::all(),
            'aers' => \App\Models\Aer::all(),
            'ods' => \App\Models\Ods::all(),
            'tieneVinculacionExistente' => $this->vinculacionExistente !== null
        ]);
    }


}
