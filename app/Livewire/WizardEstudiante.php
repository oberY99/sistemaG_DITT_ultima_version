<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Estudiante;
use App\Models\Persona;
use App\Models\Escuela;
use App\Models\TipoDocPerson;
use App\Models\Genero;
use App\Models\TipoPersona;
use App\Livewire\Traits\WithSelects; // Importar el Trait
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class WizardEstudiante extends Component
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
    public $estudianteId;
    public $personaId;

    // Arrays para almacenar los datos del formulario
    public $datosPersonales = [];
    public $datosEstudiante = [];



    public function mount($estudianteId = null, $idPersona = null, $modoEdicion = false)
    {
        $this->mountWithSelects();
        
        Log::info('WizardEstudiante mount', [
            'estudianteId' => $estudianteId,
            'idPersona' => $idPersona,
            'modoEdicion' => $modoEdicion
        ]);
        
        $this->resetearFormulario();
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
            
            // Buscar el estudiante asociado a esta persona
            $estudiante = Estudiante::where('id_persona', $idPersona)->first();
            if ($estudiante) {
                $this->estudianteId = $estudiante->id_estudiante;
                $this->datosEstudiante = $estudiante->toArray();
            }
            
            Log::info('Datos cargados en edición', [
                'personaId' => $this->personaId,
                'estudianteId' => $this->estudianteId,
                'datosPersonales' => $this->datosPersonales
            ]);
        }
        // Carga directa por ID de estudiante (caso anterior)
        elseif ($estudianteId) {
            $this->estudianteId = $estudianteId;
            $this->modo = 'editar';
            $estudiante = Estudiante::with('persona')->findOrFail($this->estudianteId);
            $this->personaId = $estudiante->id_persona;

            $this->datosPersonales = $estudiante->persona->toArray();
            $this->datosEstudiante = $estudiante->toArray();
        }
    }



    public function wizardSiguiente()
    {
        if ($this->pasoActual === 1) {
            if ($this->dniDuplicado && !$this->estudianteId) {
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
            Log::info('El número de DNI ya existe.');
            $this->dispatch('mostrar-alerta', [

                'tipo' => 'error',
                'mensaje' => 'El número de DNI ya existe.'
            ]);
            return;
        }

        $this->validate([
            'datosEstudiante.id_escuela' => 'required|exists:escuela,id_escuela',
            'datosEstudiante.codigo' => ['required', 'string', 'max:10', Rule::unique('estudiante', 'codigo')->ignore($this->estudianteId, 'id_estudiante')],
            'datosEstudiante.correo_inst' => ['required', 'email', 'max:50'],
        ]);

        try {
    // ... lógica de guardado
    Log::info('Antes de dispatch mostrar-alerta ESTUDIANTE');
            $tipoPersona = TipoPersona::where('tipo', 'Estudiante')->firstOrFail();

            $persona = Persona::updateOrCreate(
                ['id_persona' => $this->personaId],
                array_merge($this->datosPersonales, ['id_tipo_persona' => $tipoPersona->id_tipo_persona])
            );

            Estudiante::updateOrCreate(
                ['id_estudiante' => $this->estudianteId],
                array_merge($this->datosEstudiante, ['id_persona' => $persona->id_persona])
            );

            // ALERTA DE ÉXITO
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Estudiante guardado exitosamente'
            ]);
            $this->dispatch('personaCreada');
            $this->resetearFormulario();
            $this->dispatch('cerrarModalEstudiante');

        } catch (\Exception $e) {
            Log::error('Error al guardar estudiante: ' . $e->getMessage());
            // ALERTA DE ERROR
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al guardar estudiante: ' . $e->getMessage()
            ]);
        }
    }

    public function resetearFormulario()
    {
        $this->reset(['pasoActual', 'modo', 'estudianteId', 'personaId', 'datosPersonales', 'datosEstudiante']);
        $this->modo = 'crear';
        $this->pasoActual = 1;
    }

    public function render()
    {
        $this->loadSelects();
        return view('livewire.wizard-estudiante', ['component' => $this]);
    }
}
