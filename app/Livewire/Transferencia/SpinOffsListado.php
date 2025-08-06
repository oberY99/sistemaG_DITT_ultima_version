<?php

namespace App\Livewire\Transferencia;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\SpinOff;
use App\Models\TransferenciaTecnologica;
use App\Models\Persona;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SpinOffsListado extends Component
{
    use WithPagination;

    // Propiedades de filtros
    public $buscar = '';
    public $filtroEstado = '';
    public $filtroTipoEmpresa = '';
    public $filtroParticipacionUniversidad = '';

    // Propiedades del modal
    public $mostrarModal = false;
    public $editando = false;
    public $spinoff_id = null;

    // Propiedades del formulario
    public $id_transferencia = '';
    public $id_emprendedor_lider = '';
    public $nombre_empresa = '';
    public $razon_social = '';
    public $ruc = '';
    public $tipo_empresa = 'Spin-off';
    public $sector_economico = '';
    public $descripcion_negocio = '';
    public $fecha_constitucion = '';
    public $capital_inicial = '';
    public $participacion_universidad = '';
    public $porcentaje_participacion = '';
    public $estado = 'En Formación';
    public $direccion = '';
    public $telefono = '';
    public $email = '';
    public $sitio_web = '';
    public $numero_empleados = 0;
    public $ingresos_anuales = '';
    public $observaciones = '';
    public $activo = true;

    protected $paginationTheme = 'bootstrap';

    protected $listeners = [
        'confirmarEliminacion' => 'eliminar',
        'spinoffsActualizados' => '$refresh'
    ];

    public function rules()
    {
        return [
            'id_transferencia' => 'nullable|exists:transferencias_tecnologicas,id_transferencia',
            'id_emprendedor_lider' => 'required|exists:persona,id_persona',
            'nombre_empresa' => 'required|string|max:255',
            'razon_social' => 'nullable|string|max:255',
            'ruc' => [
                'nullable',
                'string',
                'size:11',
                Rule::unique('spin_offs', 'ruc')->ignore($this->spinoff_id, 'id_spinoff')
            ],
            'tipo_empresa' => 'required|in:Spin-off,Startup',
            'sector_economico' => 'required|string|max:255',
            'descripcion_negocio' => 'required|string',
            'fecha_constitucion' => 'nullable|date',
            'capital_inicial' => 'nullable|numeric|min:0',
            'participacion_universidad' => 'required|in:Sí,No',
            'porcentaje_participacion' => 'nullable|numeric|min:0|max:100',
            'estado' => 'required|in:En Formación,Constituida,Operativa,Inactiva,Disuelta',
            'direccion' => 'nullable|string|max:500',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'sitio_web' => 'nullable|url|max:255',
            'numero_empleados' => 'nullable|integer|min:0',
            'ingresos_anuales' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
            'activo' => 'boolean'
        ];
    }

    public function mount()
    {
        $this->resetearFormulario();
    }

    public function render()
    {
        $spinoffs = SpinOff::query()
            ->with([
                'transferencia',
                'emprendedorLider'
            ])
            ->when($this->buscar, function ($query) {
                $query->where(function ($q) {
                    $q->where('nombre_empresa', 'like', '%' . $this->buscar . '%')
                      ->orWhere('razon_social', 'like', '%' . $this->buscar . '%')
                      ->orWhere('ruc', 'like', '%' . $this->buscar . '%')
                      ->orWhere('sector_economico', 'like', '%' . $this->buscar . '%')
                      ->orWhereHas('emprendedorLider', function ($subQ) {
                          $subQ->where('nombres', 'like', '%' . $this->buscar . '%')
                               ->orWhere('apellidos', 'like', '%' . $this->buscar . '%');
                      });
                });
            })
            ->when($this->filtroEstado, function ($query) {
                $query->where('estado', $this->filtroEstado);
            })
            ->when($this->filtroTipoEmpresa, function ($query) {
                $query->where('tipo_empresa', $this->filtroTipoEmpresa);
            })
            ->when($this->filtroParticipacionUniversidad, function ($query) {
                $query->where('participacion_universidad', $this->filtroParticipacionUniversidad);
            })
            ->where('activo', true)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $transferencias = TransferenciaTecnologica::where('activo', true)
            ->orderBy('titulo')
            ->get();
        
        $emprendedores = Persona::whereHas('docenteEscuela')
            ->orWhereHas('estudiante')
            ->orderBy('apellidos')
            ->get();

        return view('livewire.transferencia.spin-offs-listado', [
            'spinoffs' => $spinoffs,
            'transferencias' => $transferencias,
            'emprendedores' => $emprendedores,
            'estadosDisponibles' => ['En Formación', 'Constituida', 'Operativa', 'Inactiva', 'Disuelta'],
            'tiposEmpresa' => ['Spin-off', 'Startup'],
            'participacionOptions' => ['Sí', 'No']
        ]);
    }

    public function limpiarFiltros()
    {
        $this->reset([
            'buscar',
            'filtroEstado',
            'filtroTipoEmpresa',
            'filtroParticipacionUniversidad'
        ]);
        $this->resetPage();
    }

    public function nuevoSpinOff()
    {
        $this->resetearFormulario();
        $this->mostrarModal = true;
    }

    public function editarSpinOff($id)
    {
        try {
            $spinoff = SpinOff::findOrFail($id);
            
            $this->spinoff_id = $spinoff->id_spinoff;
            $this->id_transferencia = $spinoff->id_transferencia;
            $this->id_emprendedor_lider = $spinoff->id_emprendedor_lider;
            $this->nombre_empresa = $spinoff->nombre_empresa;
            $this->razon_social = $spinoff->razon_social;
            $this->ruc = $spinoff->ruc;
            $this->tipo_empresa = $spinoff->tipo_empresa;
            $this->sector_economico = $spinoff->sector_economico;
            $this->descripcion_negocio = $spinoff->descripcion_negocio;
            $this->fecha_constitucion = $spinoff->fecha_constitucion?->format('Y-m-d');
            $this->capital_inicial = $spinoff->capital_inicial;
            $this->participacion_universidad = $spinoff->participacion_universidad;
            $this->porcentaje_participacion = $spinoff->porcentaje_participacion;
            $this->estado = $spinoff->estado;
            $this->direccion = $spinoff->direccion;
            $this->telefono = $spinoff->telefono;
            $this->email = $spinoff->email;
            $this->sitio_web = $spinoff->sitio_web;
            $this->numero_empleados = $spinoff->numero_empleados;
            $this->ingresos_anuales = $spinoff->ingresos_anuales;
            $this->observaciones = $spinoff->observaciones;
            $this->activo = $spinoff->activo;

            $this->editando = true;
            $this->mostrarModal = true;
        } catch (\Exception $e) {
            session()->flash('error', 'Error al cargar el spin-off: ' . $e->getMessage());
        }
    }

    public function guardar()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $datos = [
                'id_transferencia' => $this->id_transferencia ?: null,
                'id_emprendedor_lider' => $this->id_emprendedor_lider,
                'nombre_empresa' => $this->nombre_empresa,
                'razon_social' => $this->razon_social,
                'ruc' => $this->ruc,
                'tipo_empresa' => $this->tipo_empresa,
                'sector_economico' => $this->sector_economico,
                'descripcion_negocio' => $this->descripcion_negocio,
                'fecha_constitucion' => $this->fecha_constitucion ?: null,
                'capital_inicial' => $this->capital_inicial ?: null,
                'participacion_universidad' => $this->participacion_universidad,
                'porcentaje_participacion' => $this->porcentaje_participacion ?: null,
                'estado' => $this->estado,
                'direccion' => $this->direccion,
                'telefono' => $this->telefono,
                'email' => $this->email,
                'sitio_web' => $this->sitio_web,
                'numero_empleados' => $this->numero_empleados ?: 0,
                'ingresos_anuales' => $this->ingresos_anuales ?: null,
                'observaciones' => $this->observaciones,
                'activo' => $this->activo
            ];

            if ($this->editando) {
                $spinoff = SpinOff::findOrFail($this->spinoff_id);
                $spinoff->update($datos);
                $mensaje = 'Spin-off actualizado exitosamente.';
            } else {
                SpinOff::create($datos);
                $mensaje = 'Spin-off creado exitosamente.';
            }

            DB::commit();

            $this->cerrarModal();
            session()->flash('success', $mensaje);
            $this->dispatch('spinoffsActualizados');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Error al guardar: ' . $e->getMessage());
        }
    }

    public function confirmarEliminacion($id)
    {
        $this->dispatch('confirmar-eliminacion', [
            'id' => $id,
            'mensaje' => '¿Está seguro de que desea eliminar este spin-off?'
        ]);
    }

    public function eliminar($id)
    {
        try {
            DB::beginTransaction();

            $spinoff = SpinOff::findOrFail($id);
            $spinoff->update(['activo' => false]);

            DB::commit();

            session()->flash('success', 'Spin-off eliminado exitosamente.');
            $this->dispatch('spinoffsActualizados');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }

    public function cerrarModal()
    {
        $this->mostrarModal = false;
        $this->resetearFormulario();
    }

    private function resetearFormulario()
    {
        $this->reset([
            'spinoff_id',
            'editando',
            'id_transferencia',
            'id_emprendedor_lider',
            'nombre_empresa',
            'razon_social',
            'ruc',
            'sector_economico',
            'descripcion_negocio',
            'fecha_constitucion',
            'capital_inicial',
            'porcentaje_participacion',
            'direccion',
            'telefono',
            'email',
            'sitio_web',
            'numero_empleados',
            'ingresos_anuales',
            'observaciones'
        ]);

        $this->tipo_empresa = 'Spin-off';
        $this->participacion_universidad = 'Sí';
        $this->estado = 'En Formación';
        $this->activo = true;
    }

    public function updatingBuscar()
    {
        $this->resetPage();
    }

    public function updatingFiltroEstado()
    {
        $this->resetPage();
    }

    public function updatingFiltroTipoEmpresa()
    {
        $this->resetPage();
    }

    public function updatingFiltroParticipacionUniversidad()
    {
        $this->resetPage();
    }
}
