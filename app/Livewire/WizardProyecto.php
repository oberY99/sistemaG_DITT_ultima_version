<?php

namespace App\Livewire;

use Livewire\Component;

class WizardProyecto extends Component
{
    public $mostrarModal = false;

    protected $listeners = ['abrirWizardProyecto' => 'mostrarWizard'];

    public function mostrarWizard()
    {
        $this->resetearWizard();
        $this->mostrarModal = true;
    }

    public function cerrarWizard()
    {
        $this->mostrarModal = false;
        // Emitir los integrantes al frontend JS
        $this->dispatchBrowserEvent('sincronizar-integrantes', [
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

    public function updatedOerSeleccionado($oerId)
    {
        // Filtrar AERs según OER seleccionado
        $oer = \App\Models\Oer::with('aers')->find($oerId);
        $this->aersFiltrados = $oer ? $oer->aers->toArray() : [];
        $this->aersSeleccionados = [];
    }

    public function agregarVinculacion()
    {
        $this->validate([
            'oerSeleccionado' => 'required',
            'aersSeleccionados' => 'required|array|min:1',
            'odsSeleccionados' => 'required|array|min:1',
        ]);
        $oer = \App\Models\Oer::find($this->oerSeleccionado);
        $aers = \App\Models\Aer::whereIn('id_aer', $this->aersSeleccionados)->get();
        $ods = \App\Models\Ods::whereIn('id_ods', $this->odsSeleccionados)->get();
        $this->vinculaciones[] = [
            'oer' => $oer,
            'aers' => $aers,
            'ods' => $ods,
        ];
        $this->oerSeleccionado = '';
        $this->aersSeleccionados = [];
        $this->odsSeleccionados = [];
        $this->aersFiltrados = [];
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
        ]);
    }
}
