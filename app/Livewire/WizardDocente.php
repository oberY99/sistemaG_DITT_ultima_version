<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Docente;
use App\Models\Persona;
use App\Models\Escuela;
use App\Models\TipoDocPerson;
use App\Models\Genero;
use App\Models\TipoPersona;
use App\Livewire\Traits\WithSelects; // Importar el Trait
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

use function Illuminate\Log\log;

class WizardDocente extends Component
{
    public $dniDuplicado = false;

    // ...

    /*public function buscarPorDNI()
    {
        if (empty($this->datosPersonales['nro_doc'])) return;

        $persona = \App\Models\Persona::where('nro_doc', $this->datosPersonales['nro_doc'])->first();

        if ($persona) {
            $this->datosPersonales = $persona->toArray();
            $this->personaId = $persona->id_persona;
            $this->dniDuplicado = true;
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'warning',
                'mensaje' => 'El DNI ya existe.'
            ]);
        } else {
            $this->dniDuplicado = false;
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'info',
                'mensaje' => 'Persona no encontrada: Puede registrarse.'
            ]);
        }
    }*/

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

    use WithSelects; // Usar el Trait

    public $pasoActual = 1;
    public $totalPasos = 2; // Añadido para evitar division por cero
    public $modo = 'crear'; // 'crear' o 'editar'
    public $docenteId;
    public $personaId;

    // Arrays para almacenar los datos del formulario
    public $datosPersonales = [];
    public $datosDocente = [];



    public function mount($docenteId = null, $idPersona = null, $modoEdicion = false)
    {
        $this->resetearFormulario();
        $this->mountWithSelects();
        
        Log::info('WizardDocente mount', [
            'docenteId' => $docenteId,
            'idPersona' => $idPersona,
            'modoEdicion' => $modoEdicion
        ]);
        
        // Inicializar tipo documento con DNI por defecto (después de resetearFormulario)
        $dniTipo = \App\Models\TipoDocPerson::whereRaw('LOWER(tipo) = ?', ['dni'])->first();
        if ($dniTipo) {
            $this->datosPersonales['id_tipo_doc_person'] = $dniTipo->id_tipo_doc_person;
        }

        // Si viene del modal de edición de persona
        if ($modoEdicion && $idPersona) {
            $this->modo = 'editar';
            $persona = Persona::findOrFail($idPersona);
            $this->personaId = $persona->id_persona;
            $this->datosPersonales = $persona->toArray();
            
            // Buscar el docente asociado a esta persona
            $docente = Docente::where('id_persona', $idPersona)->first();
            if ($docente) {
                $this->docenteId = $docente->id_docente_escuela;
                $this->datosDocente = $docente->toArray();
            }
            
            Log::info('Datos cargados en edición', [
                'personaId' => $this->personaId,
                'docenteId' => $this->docenteId,
                'datosPersonales' => $this->datosPersonales
            ]);
        }
        // Carga directa por ID de docente (caso anterior)
        elseif ($docenteId) {
            $this->docenteId = $docenteId;
            $this->modo = 'editar';
            // Cargar datos del docente y persona para edición
            $docente = Docente::with('persona')->findOrFail($this->docenteId);
            $this->personaId = $docente->id_persona;

            $this->datosPersonales = $docente->persona->toArray();
            $this->datosDocente = $docente->toArray();
        }
    }



    public function wizardSiguiente()
    {
        if ($this->pasoActual === 1) {
            if ($this->dniDuplicado && !$this->docenteId) {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'El número de DNI ya existe.'
                ]);
                return;
            }
            $this->validate([
                'datosPersonales.nombres' => 'required|string|max:150',
                'datosPersonales.id_tipo_doc_person' => 'required|exists:tipo_doc_person,id_tipo_doc_person',
                'datosPersonales.nro_doc' => ['required', 'string', 'max:20', Rule::unique('persona', 'nro_doc')->ignore($this->personaId, 'id_persona')],
                'datosPersonales.correo' => ['required', 'email', 'max:100', Rule::unique('persona', 'correo')->ignore($this->personaId, 'id_persona')],
            ]);
        }

        $this->pasoActual++;
    }

    public function wizardAnterior()
    {
        $this->pasoActual--;
    }

    public function guardar()
    {
        if ($this->dniDuplicado) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'El número de DNI ya existe.'
            ]);
            return;
        }

        $this->validate([
            'datosDocente.id_escuela' => 'required|exists:escuela,id_escuela',
            'datosDocente.correo_inst' => ['required', 'email', 'max:50'],
        ]);

        try {
            Log::info('Antes de dispatch mostrar-alerta DOCENTE');
            $this->dispatch('mostrar-alerta', ['tipo' => 'success', 'mensaje' => 'Docente guardado exitosamente']);
            Log::info('Después de dispatch mostrar-alerta DOCENTE');

            $tipoPersona = TipoPersona::where('tipo', 'Docente')->firstOrFail();

            // Guardar o actualizar Persona
            $persona = Persona::updateOrCreate(
                ['id_persona' => $this->personaId],
                array_merge($this->datosPersonales, ['id_tipo_persona' => $tipoPersona->id_tipo_persona])
            );

            // Guardar o actualizar Docente
            Docente::updateOrCreate(
                ['id_docente_escuela' => $this->docenteId],
                array_merge($this->datosDocente, ['id_persona' => $persona->id_persona])
            );

            $this->dispatch('personaCreada'); // O 'personaActualizada'
            $this->dispatch('cerrarModalDocente');
            $this->resetearFormulario();

        } catch (\Exception $e) {
            Log::error('Error al guardar docente: ' . $e->getMessage());
            Log::error('Error al guardar docente: ' . $e->getMessage());
$this->dispatch('mostrar-alerta', ['tipo' => 'error', 'mensaje' => 'Error al guardar docente: ' . $e->getMessage()]);
        }
    }

    public function resetearFormulario()
    {
        $this->reset(['pasoActual', 'modo', 'docenteId', 'personaId', 'datosPersonales', 'datosDocente']);
        $this->modo = 'crear';
        $this->pasoActual = 1;
    }

    public function render()
    {
        $this->loadSelects();
        return view('livewire.wizard-docente', [
            'component' => $this
        ]);
    }
}
