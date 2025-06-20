<?php

namespace App\Http\Livewire;

use Livewire\Component;

class WizardProyecto extends Component
{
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
        'datosGenerales.id_linea_investigacion' => 'required',
        'datosGenerales.nombre_comercial' => 'nullable|string|max:255',
        'datosGenerales.id_escuela' => 'required',
        'datosGenerales.id_tipo_proyecto' => 'required',
        'datosGenerales.id_trl' => 'nullable',
        'datosGenerales.id_fase' => 'required',
        'datosGenerales.fecha_inicio' => 'required|date',
        'datosGenerales.fecha_fin' => 'nullable|date|after:datosGenerales.fecha_inicio',
        'datosGenerales.presupuesto' => 'nullable|numeric|min:0',
        'datosGenerales.resumen_ejecutivo' => 'required|string',
        'datosGenerales.problema' => 'required|string',
        'datosGenerales.beneficiario' => 'required|string',
        'datosGenerales.solucion' => 'required|string',
        'datosGenerales.descripcion' => 'required|string',
    ];

    public $integrantes = [];
    public $vinculacion = [];
    public $instituciones = [];

    public $lineasInvestigacion = [];
    public $escuelas = [];
    public $tiposProyecto = [];
    public $trlNiveles = [];

    public $nuevoIntegrante = [
        'dni' => '',
        'nombre' => '',
        'correo' => '',
        'rol' => '',
    ];
    public $rolesProyecto = [
        'Líder' => 'Líder',
        'Integrante' => 'Integrante',
        'Asesor' => 'Asesor',
    ];

    public $oers = [];
    public $aers = [];
    public $ods = [];
    public $oerSeleccionado = '';
    public $aersSeleccionados = [];
    public $odsSeleccionados = [];
    public $vinculacionesOerAer = [];

    public $nuevaInstitucion = [
        'tipo' => '',
        'nombre' => '',
        'dni_representante' => '',
        'nombre_representante' => '',
        'correo_representante' => '',
        'cargo_representante' => '',
    ];
    public $tiposInstitucion = [
        'privada' => 'Privada',
        'publica' => 'Pública',
        'ong' => 'ONG',
    ];

    public $fases = [];

    protected function rulesIntegrantes()
    {
        return [
            'nuevoIntegrante.dni' => 'required|digits:8|unique_integrantes',
            'nuevoIntegrante.nombre' => 'required|string|min:3',
            'nuevoIntegrante.correo' => 'required|email',
            'nuevoIntegrante.rol' => 'required',
        ];
    }

    protected function rulesInstitucion()
    {
        return [
            'nuevaInstitucion.tipo' => 'required',
            'nuevaInstitucion.nombre' => 'required|string|min:3',
            'nuevaInstitucion.dni_representante' => 'required|digits:8',
            'nuevaInstitucion.nombre_representante' => 'required|string|min:3',
            'nuevaInstitucion.correo_representante' => 'required|email',
            'nuevaInstitucion.cargo_representante' => 'required|string|min:3',
        ];
    }

    public function mount()
    {
        // Aquí deberías cargar los catálogos desde la base de datos
        $this->lineasInvestigacion = \App\Models\LineaInvestigacion::all();
        $this->escuelas = \App\Models\Escuela::all();
        $this->tiposProyecto = \App\Models\TipoProyecto::all();
        $this->trlNiveles = [
            1 => 'Principio básico observado',
            2 => 'Concepto tecnológico formulado',
            3 => 'Prueba experimental de concepto',
            4 => 'Validación de tecnología en laboratorio',
            5 => 'Validación de tecnología en entorno relevante',
            6 => 'Demostración de sistema/subsistema en entorno relevante',
            7 => 'Demostración de sistema en entorno real',
            8 => 'Sistema completo y calificado',
            9 => 'Producto funcionando en el mundo real',
        ];
        $this->oers = \App\Models\Oer::all();
        $this->aers = \App\Models\Aer::all();
        $this->ods = \App\Models\Ods::all();
        $this->fases = \App\Models\FasesDitt::all();
    }

    public function agregarIntegrante()
    {
        $this->validate($this->rulesIntegrantes());
        // Validar que el DNI no se repita
        foreach ($this->integrantes as $i) {
            if ($i['dni'] === $this->nuevoIntegrante['dni']) {
                $this->addError('nuevoIntegrante.dni', 'Este DNI ya fue agregado.');
                return;
            }
        }
        $this->integrantes[] = $this->nuevoIntegrante;
        $this->nuevoIntegrante = [ 'dni' => '', 'nombre' => '', 'correo' => '', 'rol' => '' ];
    }

    public function eliminarIntegrante($index)
    {
        unset($this->integrantes[$index]);
        $this->integrantes = array_values($this->integrantes);
    }

    public function agregarVinculacionOerAer()
    {
        if (!$this->oerSeleccionado || count($this->aersSeleccionados) === 0) {
            $this->addError('vinculacionesOerAer', 'Debe seleccionar un OER y al menos un AER.');
            return;
        }
        // Evitar duplicados
        foreach ($this->vinculacionesOerAer as $v) {
            if ($v['oer'] == $this->oerSeleccionado) {
                $this->addError('vinculacionesOerAer', 'Este OER ya fue vinculado.');
                return;
            }
        }
        $this->vinculacionesOerAer[] = [
            'oer' => $this->oerSeleccionado,
            'aers' => $this->aersSeleccionados
        ];
        $this->oerSeleccionado = '';
        $this->aersSeleccionados = [];
    }

    public function eliminarVinculacionOerAer($index)
    {
        unset($this->vinculacionesOerAer[$index]);
        $this->vinculacionesOerAer = array_values($this->vinculacionesOerAer);
    }

    public function agregarInstitucion()
    {
        $this->validate($this->rulesInstitucion());
        $this->instituciones[] = $this->nuevaInstitucion;
        $this->nuevaInstitucion = [
            'tipo' => '',
            'nombre' => '',
            'dni_representante' => '',
            'nombre_representante' => '',
            'correo_representante' => '',
            'cargo_representante' => '',
        ];
    }

    public function eliminarInstitucion($index)
    {
        unset($this->instituciones[$index]);
        $this->instituciones = array_values($this->instituciones);
    }

    public function guardarPaso1()
    {
        $this->validateOnly('datosGenerales');
        $this->siguiente();
    }

    public function siguiente()
    {
        if ($this->paso < $this->maxPaso) {
            $this->paso++;
        }
    }

    public function anterior()
    {
        if ($this->paso > 1) {
            $this->paso--;
        }
    }

    public function guardarPaso2()
    {
        if (count($this->integrantes) < 3) {
            $this->addError('integrantes', 'Debe agregar al menos 3 integrantes.');
            return;
        }
        $this->siguiente();
    }

    public function guardarPaso3()
    {
        if (count($this->vinculacionesOerAer) === 0) {
            $this->addError('vinculacionesOerAer', 'Debe agregar al menos una vinculación OER-AER.');
            return;
        }
        if (count($this->odsSeleccionados) === 0) {
            $this->addError('odsSeleccionados', 'Debe seleccionar al menos un ODS.');
            return;
        }
        $this->siguiente();
    }

    public function guardarPaso4()
    {
        if (count($this->instituciones) === 0) {
            $this->addError('instituciones', 'Debe agregar al menos una institución colaboradora.');
            return;
        }
        $this->siguiente();
    }

    public function guardarProyectoFinal()
    {
        $this->validate();
        if (count($this->integrantes) < 3) {
            $this->addError('integrantes', 'Debe agregar al menos 3 integrantes.');
            return;
        }
        if (count($this->vinculacionesOerAer) < 1) {
            $this->addError('vinculacionesOerAer', 'Debe agregar al menos una vinculación OER-AER.');
            return;
        }
        if (count($this->odsSeleccionados) < 1) {
            $this->addError('odsSeleccionados', 'Debe seleccionar al menos un ODS.');
            return;
        }
        if (count($this->instituciones) < 1) {
            $this->addError('instituciones', 'Debe agregar al menos una institución.');
            return;
        }

        \DB::beginTransaction();
        try {
            // 1. Crear el proyecto
            $proyecto = \App\Models\Proyecto::create([
                'titulo' => $this->datosGenerales['titulo'],
                'nombre_comercial' => $this->datosGenerales['nombre_comercial'],
                'descripcion' => $this->datosGenerales['descripcion'],
                'resumen_ejecutivo' => $this->datosGenerales['resumen_ejecutivo'],
                'fecha_inicio' => $this->datosGenerales['fecha_inicio'],
                'fecha_fin' => $this->datosGenerales['fecha_fin'],
                'presupuesto' => $this->datosGenerales['presupuesto'],
                'id_tipo_proyecto' => $this->datosGenerales['id_tipo_proyecto'],
                'id_escuela' => $this->datosGenerales['id_escuela'],
                'id_trl' => $this->datosGenerales['id_trl'],
                'id_linea_investigacion' => $this->datosGenerales['id_linea_investigacion'],
                'id_fase' => $this->datosGenerales['id_fase'],
                // 'codigo' => $this->generarCodigo(), // Si tienes lógica para código
                // 'id_estado_proyecto' => 1, // Estado inicial
            ]);

            // 2. Guardar integrantes
            foreach ($this->integrantes as $integrante) {
                $proyecto->integrantes()->create([
                    'dni' => $integrante['dni'],
                    'nombre' => $integrante['nombre'],
                    'correo' => $integrante['correo'],
                    'rol' => $integrante['rol'],
                ]);
            }

            // 3. Guardar vinculaciones OER-AER
            foreach ($this->vinculacionesOerAer as $vinc) {
                $vinculacion = $proyecto->vinculacionesOerAer()->create([
                    'id_oer' => $vinc['oer'],
                ]);
                $vinculacion->aers()->sync($vinc['aers']);
            }

            // 4. Guardar ODS vinculados
            $proyecto->ods()->sync($this->odsSeleccionados);

            // 5. Guardar instituciones colaboradoras
            foreach ($this->instituciones as $inst) {
                $proyecto->institucionesColaboradoras()->create([
                    'tipo' => $inst['tipo'],
                    'nombre' => $inst['nombre'],
                    'dni_representante' => $inst['dni_representante'],
                    'nombre_representante' => $inst['nombre_representante'],
                    'correo_representante' => $inst['correo_representante'],
                    'cargo_representante' => $inst['cargo_representante'],
                ]);
            }

            \DB::commit();

            $this->reset();
            session()->flash('success', '¡Proyecto registrado correctamente!');
            return redirect()->route('proyectos.index');
        } catch (\Exception $e) {
            \DB::rollBack();
            $this->addError('general', 'Ocurrió un error al guardar el proyecto: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.wizard-proyecto');
    }
}
