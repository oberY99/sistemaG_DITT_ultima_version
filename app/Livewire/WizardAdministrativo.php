<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Persona;
use App\Models\Administrativo;
use App\Models\TipoPersona;
use App\Models\TipoDocPerson;
use App\Models\Genero;
use App\Models\Oficina;
use App\Models\Cargo;
use Illuminate\Support\Facades\DB;

class WizardAdministrativo extends Component
{
    public $modalTitle = 'Registrar Administrativo';
    public $administrativoId = null;
    public $personaId = null;
    
    // Datos de persona
    public $nombres = '';
    public $idTipoDocPerson = '';
    public $nroDoc = '';
    public $correo = '';
    public $telefono = '';
    public $direccion = '';
    public $fechaNacimiento = '';
    public $idGenero = '';
    public $activo = true;
    
    // Datos de administrativo
    public $idOficina = '';
    public $idCargo = '';

    protected $listeners = ['cargarAdministrativo', 'resetWizard'];

    protected function rules()
    {
        $rules = [
            'nombres' => 'required|string|max:50',
            'idTipoDocPerson' => 'required|exists:tipo_doc_person,id_tipo_doc_person',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'fechaNacimiento' => 'nullable|date',
            'idGenero' => 'required|exists:genero,id_genero',
            'idOficina' => 'required|exists:oficina,id_oficina',
            'idCargo' => 'required|exists:cargo,id_cargo',
        ];
        
        if ($this->personaId) {
            $rules['nroDoc'] = 'required|string|max:20|unique:persona,nro_doc,' . $this->personaId . ',id_persona';
            $rules['correo'] = 'required|email|max:100|unique:persona,correo,' . $this->personaId . ',id_persona';
        } else {
            $rules['nroDoc'] = 'required|string|max:20|unique:persona,nro_doc';
            $rules['correo'] = 'required|email|max:100|unique:persona,correo';
        }
        
        return $rules;
    }

    public function mount()
    {
        $this->resetearFormulario();
    }

    public function resetWizard()
    {
        $this->resetearFormulario();
    }

    public function cargarAdministrativo($id)
    {
        $administrativo = Administrativo::with('persona')->findOrFail($id);
        $this->administrativoId = $administrativo->id_administrativo;
        $this->personaId = $administrativo->id_persona;
        $this->modalTitle = 'Editar Administrativo';

        $this->nombres = $administrativo->persona->nombres;
        $this->idTipoDocPerson = $administrativo->persona->id_tipo_doc_person;
        $this->nroDoc = $administrativo->persona->nro_doc;
        $this->correo = $administrativo->persona->correo;
        $this->telefono = $administrativo->persona->telefono;
        $this->direccion = $administrativo->persona->direccion;
        $this->fechaNacimiento = $administrativo->persona->fecha_nacimiento ? $administrativo->persona->fecha_nacimiento->format('Y-m-d') : null;
        $this->idGenero = $administrativo->persona->id_genero;
        $this->activo = $administrativo->activo;
        
        $this->idOficina = $administrativo->id_oficina;
        $this->idCargo = $administrativo->id_cargo;
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetearFormulario()
    {
        $this->administrativoId = null;
        $this->personaId = null;
        $this->nombres = '';
        $this->idTipoDocPerson = '';
        $this->nroDoc = '';
        $this->correo = '';
        $this->telefono = '';
        $this->direccion = '';
        $this->fechaNacimiento = '';
        $this->idGenero = '';
        $this->activo = true;
        $this->idOficina = '';
        $this->idCargo = '';
        $this->modalTitle = 'Registrar Administrativo';
        $this->resetValidation();
    }

    public function buscarPorDNI()
    {
        if (empty($this->nroDoc)) return;
        
        $persona = Persona::where('nro_doc', $this->nroDoc)->first();
        
        if ($persona) {
            $this->personaId = $persona->id_persona;
            $this->nombres = $persona->nombres;
            $this->idTipoDocPerson = $persona->id_tipo_doc_person;
            $this->correo = $persona->correo;
            $this->telefono = $persona->telefono;
            $this->direccion = $persona->direccion;
            $this->fechaNacimiento = $persona->fecha_nacimiento ? $persona->fecha_nacimiento->format('Y-m-d') : null;
            $this->idGenero = $persona->id_genero;
            $this->activo = $persona->activo;
            
            $administrativo = Administrativo::where('id_persona', $persona->id_persona)->first();
            if ($administrativo) {
                $this->administrativoId = $administrativo->id_administrativo;
                $this->idOficina = $administrativo->id_oficina;
                $this->idCargo = $administrativo->id_cargo;
            }
            
            $this->dispatch('mostrarAlerta', ['mensaje' => 'Persona encontrada. Campos autocompletados.', 'tipo' => 'info']);
        } else {
            $this->dispatch('mostrarAlerta', ['mensaje' => 'Persona no encontrada.', 'tipo' => 'warning']);
        }
    }

    public function save()
    {
        $this->validate();
        
        DB::beginTransaction();
        try {
            $tipoAdministrativo = TipoPersona::where('descripcion', 'Administrativo')->firstOrFail();

            $persona = Persona::updateOrCreate(
                ['id_persona' => $this->personaId],
                [
                    'nombres' => $this->nombres,
                    'id_tipo_doc_person' => $this->idTipoDocPerson,
                    'nro_doc' => $this->nroDoc,
                    'correo' => $this->correo,
                    'telefono' => $this->telefono,
                    'direccion' => $this->direccion,
                    'fecha_nacimiento' => $this->fechaNacimiento,
                    'id_genero' => $this->idGenero,
                    'id_tipo_persona' => $tipoAdministrativo->id_tipo_persona,
                    'activo' => $this->activo
                ]
            );

            Administrativo::updateOrCreate(
                ['id_administrativo' => $this->administrativoId],
                [
                    'id_persona' => $persona->id_persona,
                    'id_oficina' => $this->idOficina,
                    'id_cargo' => $this->idCargo,
                    'activo' => $this->activo
                ]
            );
            
            DB::commit();
            
            $this->dispatch('administrativoGuardado');
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('mostrarAlerta', ['mensaje' => 'Error al guardar: ' . $e->getMessage(), 'tipo' => 'error']);
        }
    }

    public function render()
    {
        $oficinas = Oficina::where('activo', 1)->get();
        $cargos = Cargo::where('activo', 1)->get();
        $tiposDocumento = TipoDocPerson::all();
        $generos = Genero::all();

        return view('livewire.wizard-administrativo', [
            'oficinas' => $oficinas,
            'cargos' => $cargos,
            'tiposDocumento' => $tiposDocumento,
            'generos' => $generos,
        ]);
    }
}
