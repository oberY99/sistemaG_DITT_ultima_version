<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ProyectoCumplimiento;
use App\Models\Proyecto;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class ProyectosCumplimiento extends Component
{
    use WithPagination;

    // Propiedades de filtros y búsqueda
    public $search = '';
    public $filtroAno = '';
    public $filtroEstado = '';
    
    // Propiedades de ordenamiento
    public $sortField = 'id';
    public $sortDirection = 'asc';

    // Propiedades del formulario simplificado
    public $id_proyecto_subvencionado = '';
    public $porcentaje_avance = 0;
    public $estado = '';
    public $fecha_vencimiento = '';
    public $mes_cumplimiento = '';

    // Propiedades para modales
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;
    public $selectedCumplimiento = null;
    public $cumplimientoEditandoId = null;

    // Propiedades para estadísticas
    public $estadisticas = [];

    protected $rules = [
        'id_proyecto_subvencionado' => 'required|exists:proyecto,id_proyecto',
        'porcentaje_avance' => 'required|numeric|min:0|max:100',
        'estado' => 'required|in:Pendiente,En Progreso,Completado,Retrasado,En Riesgo',
        'fecha_vencimiento' => 'required|date',
        'mes_cumplimiento' => 'required|numeric|min:1|max:12',
    ];

    protected $messages = [
        'id_proyecto_subvencionado.required' => 'Debe seleccionar un proyecto.',
        'id_proyecto_subvencionado.exists' => 'El proyecto seleccionado no existe.',
        'porcentaje_avance.required' => 'El porcentaje de cumplimiento es obligatorio.',
        'porcentaje_avance.numeric' => 'El porcentaje debe ser un número.',
        'porcentaje_avance.min' => 'El porcentaje no puede ser menor a 0.',
        'porcentaje_avance.max' => 'El porcentaje no puede ser mayor a 100.',
        'fecha_vencimiento.required' => 'La fecha de vencimiento es obligatoria.',
        'fecha_vencimiento.date' => 'La fecha de vencimiento debe ser una fecha válida.',
        'estado.required' => 'Debe seleccionar un estado.',
        'estado.in' => 'El estado seleccionado no es válido.',
        'mes_cumplimiento.required' => 'Debe seleccionar un mes.',
        'mes_cumplimiento.numeric' => 'El mes debe ser un número.',
        'mes_cumplimiento.min' => 'El mes debe ser entre 1 y 12.',
        'mes_cumplimiento.max' => 'El mes debe ser entre 1 y 12.',
    ];

    protected $listeners = ['refreshComponent' => '$refresh'];

    public function mount()
    {
        $this->filtroAno = date('Y');
        $this->calcularEstadisticas();
    }

    public function render()
    {
        $cumplimientos = $this->obtenerCumplimientos();
        $proyectosAgrupados = $this->agruparProyectosPorMes($cumplimientos);
        $proyectosDisponibles = $this->obtenerProyectosDisponibles();

        return view('livewire.proyectos-cumplimiento', [
            'cumplimientos' => $cumplimientos,
            'proyectosAgrupados' => $proyectosAgrupados,
            'proyectosDisponibles' => $proyectosDisponibles
        ]);
    }

    private function obtenerCumplimientos()
    {
        $query = ProyectoCumplimiento::query();

        // Filtro por búsqueda
        if ($this->search) {
            $query->where(function($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                  ->orWhere('titulo', 'like', '%' . $this->search . '%')
                  ->orWhere('estado', 'like', '%' . $this->search . '%')
                  ->orWhere('id_proyecto_subvencionado', 'like', '%' . $this->search . '%');
            });
        }

        // Filtro por estado
        if ($this->filtroEstado) {
            $query->where('estado', $this->filtroEstado);
        }

        // Filtro por año
        if ($this->filtroAno) {
            $query->whereYear('fecha_vencimiento', $this->filtroAno);
        }

        return $query->orderBy('id_proyecto_subvencionado')
                    ->orderByRaw('MONTH(fecha_vencimiento)')
                    ->get();
    }

    private function agruparProyectosPorMes($cumplimientos)
    {
        $proyectosAgrupados = [];
        
        // Obtener todos los proyectos únicos
        $proyectosUnicos = $cumplimientos->groupBy('id_proyecto_subvencionado');
        
        foreach ($proyectosUnicos as $proyectoId => $cumplimientosProyecto) {
            // Obtener información del proyecto
            $proyecto = Proyecto::find($proyectoId);
            
            if (!$proyecto) continue;
            
            $proyectosAgrupados[] = [
                'id' => $proyectoId,
                'titulo' => $proyecto->titulo ?? 'Sin título',
                'subvencion' => null, // Ya que no tienes subvenciones en tu modelo
                'meses' => $cumplimientosProyecto->mapWithKeys(function ($cumplimiento) {
                    $mes = Carbon::parse($cumplimiento->fecha_vencimiento)->month;
                    return [$mes => [
                        'id' => $cumplimiento->id,
                        'porcentaje_avance' => $cumplimiento->porcentaje_avance,
                        'estado' => $cumplimiento->estado,
                        'fecha_vencimiento' => $cumplimiento->fecha_vencimiento,
                    ]];
                })->toArray()
            ];
        }
        
        return collect($proyectosAgrupados);
    }

    private function obtenerProyectosDisponibles()
    {
        return Proyecto::where('id_fase', 1)
                     ->orderBy('titulo')
                     ->get()
                     ->map(function ($proyecto) {
                         return (object)[
                             'id_proyecto' => $proyecto->id_proyecto,
                             'titulo' => $proyecto->titulo ?? 'Sin título',
                         ];
                     });
    }

    private function calcularEstadisticas()
    {
        $this->estadisticas = [
            'total' => ProyectoCumplimiento::count(),
            'completados' => ProyectoCumplimiento::where('estado', 'Completado')->count(),
            'en_progreso' => ProyectoCumplimiento::where('estado', 'En Progreso')->count(),
            'retrasados' => ProyectoCumplimiento::where('estado', 'Retrasado')->count(),
        ];
    }

    // ========== MÉTODOS DE MODALES ==========
    
    public function abrirModalCrear()
    {
        $this->resetearFormulario();
        $this->showCreateModal = true;
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->resetearFormulario();
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->resetearFormulario();
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedCumplimiento = null;
    }

    public function cerrarModalEliminar()
    {
        $this->showDeleteModal = false;
        $this->selectedCumplimiento = null;
    }

    // ========== MÉTODOS CRUD ==========
    
    public function guardarCumplimiento()
    {
        $this->validate();

        // Calcular el mes basado en la fecha de vencimiento si no se proporciona
        if (empty($this->mes_cumplimiento)) {
            $this->mes_cumplimiento = Carbon::parse($this->fecha_vencimiento)->month;
        }

        try {
            ProyectoCumplimiento::create([
                'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
                'porcentaje_avance' => $this->porcentaje_avance,
                'estado' => $this->estado,
                'fecha_vencimiento' => $this->fecha_vencimiento,
                // Los campos que no usamos los ponemos como null
                'titulo' => null,
                'descripcion' => null,
                'prioridad' => null,
                'fecha_inicio' => null,
                'fecha_completado' => null,
                'observaciones' => null,
                'riesgos_identificados' => null,
                'acciones_correctivas' => null,
            ]);

            Log::info('Cumplimiento creado:', [
                'data' => [
                    'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
                    'estado' => $this->estado,
                    'porcentaje_avance' => $this->porcentaje_avance,
                    'fecha_vencimiento' => $this->fecha_vencimiento,
                ]
            ]);

            $this->cerrarModalCrear();
            $this->calcularEstadisticas();
            session()->flash('message', 'Cumplimiento creado exitosamente.');
            
        } catch (\Exception $e) {
            Log::error('Error al crear cumplimiento: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            session()->flash('error', 'Error al crear el cumplimiento: ' . $e->getMessage());
        }
    }

    public function editarCumplimiento($id)
    {
        $cumplimiento = ProyectoCumplimiento::find($id);
        
        if (!$cumplimiento) {
            session()->flash('error', 'Cumplimiento no encontrado.');
            return;
        }

        $this->cumplimientoEditandoId = $id;
        $this->id_proyecto_subvencionado = $cumplimiento->id_proyecto_subvencionado;
        $this->porcentaje_avance = $cumplimiento->porcentaje_avance;
        $this->estado = $cumplimiento->estado;
        $this->fecha_vencimiento = $cumplimiento->fecha_vencimiento;
        $this->mes_cumplimiento = Carbon::parse($cumplimiento->fecha_vencimiento)->month;

        $this->showEditModal = true;
        $this->showViewModal = false;
    }

    public function actualizarCumplimiento()
    {
        $this->validate();

        // Calcular el mes basado en la fecha de vencimiento si no se proporciona
        if (empty($this->mes_cumplimiento)) {
            $this->mes_cumplimiento = Carbon::parse($this->fecha_vencimiento)->month;
        }

        try {
            $cumplimiento = ProyectoCumplimiento::find($this->cumplimientoEditandoId);
            
            $cumplimiento->update([
                'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
                'porcentaje_avance' => $this->porcentaje_avance,
                'estado' => $this->estado,
                'fecha_vencimiento' => $this->fecha_vencimiento,
            ]);

            Log::info('Cumplimiento actualizado:', [
                'id' => $this->cumplimientoEditandoId,
                'data' => [
                    'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
                    'estado' => $this->estado,
                    'porcentaje_avance' => $this->porcentaje_avance,
                    'fecha_vencimiento' => $this->fecha_vencimiento,
                ]
            ]);

            $this->cerrarModalEditar();
            $this->calcularEstadisticas();
            session()->flash('message', 'Cumplimiento actualizado exitosamente.');
            
        } catch (\Exception $e) {
            Log::error('Error al actualizar cumplimiento: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            session()->flash('error', 'Error al actualizar el cumplimiento: ' . $e->getMessage());
        }
    }

    public function verCumplimiento($id)
    {
        $this->selectedCumplimiento = ProyectoCumplimiento::find($id);
        
        if (!$this->selectedCumplimiento) {
            session()->flash('error', 'Cumplimiento no encontrado.');
            return;
        }

        $this->showViewModal = true;
    }

    public function confirmarEliminar($id, $titulo = null)
    {
        $this->selectedCumplimiento = ProyectoCumplimiento::find($id);
        
        if (!$this->selectedCumplimiento) {
            session()->flash('error', 'Cumplimiento no encontrado.');
            return;
        }

        $this->showDeleteModal = true;
    }

    public function eliminarCumplimiento()
    {
        try {
            if ($this->selectedCumplimiento) {
                $this->selectedCumplimiento->delete();
                $this->cerrarModalEliminar();
                $this->calcularEstadisticas();
                session()->flash('message', 'Cumplimiento eliminado exitosamente.');
            }
        } catch (\Exception $e) {
            Log::error('Error al eliminar cumplimiento: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            session()->flash('error', 'Error al eliminar el cumplimiento: ' . $e->getMessage());
        }
    }

    // ========== MÉTODOS AUXILIARES ==========
    
    public function verProyecto($proyectoId)
    {
        // Redirigir a la vista del proyecto
        return redirect()->route('proyectos.show', $proyectoId);
    }

    public function agregarCumplimiento($proyectoId)
    {
        $this->resetearFormulario();
        $this->id_proyecto_subvencionado = $proyectoId;
        $this->showCreateModal = true;
    }

    public function limpiarBusqueda()
    {
        $this->search = '';
        $this->filtroAno = '';
        $this->filtroEstado = '';
        $this->resetPage();
    }

    public function limpiarFiltros()
    {
        $this->search = '';
        $this->filtroAno = '';
        $this->filtroEstado = '';
        $this->resetPage();
    }

    public function obtenerNombreMes($numeroMes)
    {
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return $meses[$numeroMes] ?? 'Mes ' . $numeroMes;
    }

    private function resetearFormulario()
    {
        $this->id_proyecto_subvencionado = '';
        $this->porcentaje_avance = 0;
        $this->estado = '';
        $this->fecha_vencimiento = '';
        $this->mes_cumplimiento = '';
        $this->cumplimientoEditandoId = null;
        $this->resetErrorBag();
    }

    // ========== LISTENERS PARA ACTUALIZACIONES EN TIEMPO REAL ==========
    
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFiltroAno()
    {
        $this->resetPage();
        $this->calcularEstadisticas();
    }

    public function updatedFiltroEstado()
    {
        $this->resetPage();
    }

    public function updatedPorcentajeAvance()
    {
        // Auto-actualizar estado basado en porcentaje
        if ($this->porcentaje_avance == 100) {
            $this->estado = 'Completado';
        } elseif ($this->porcentaje_avance >= 75) {
            $this->estado = 'En Progreso';
        } elseif ($this->porcentaje_avance >= 50) {
            $this->estado = 'En Progreso';
        } elseif ($this->porcentaje_avance >= 25) {
            $this->estado = 'En Riesgo';
        } elseif ($this->porcentaje_avance > 0) {
            $this->estado = 'Pendiente';
        }
    }

    public function updatedFechaVencimiento()
    {
        // Auto-calcular el mes basado en la fecha
        if ($this->fecha_vencimiento) {
            $this->mes_cumplimiento = Carbon::parse($this->fecha_vencimiento)->month;
        }
    }

    // ========== MÉTODOS DE ORDENAMIENTO ==========
    
 
    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }
}