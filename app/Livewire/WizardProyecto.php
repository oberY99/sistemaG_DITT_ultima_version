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
        ]);
    }
}
