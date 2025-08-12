<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ProyectoCumplimiento;
use App\Models\Proyecto;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ProyectosCumplimiento extends Component
{
    use WithPagination;

    // Propiedades de filtros y búsqueda
    public $search = '';
    public $filtroAno = '';
    public $filtroEstado = '';
    
    // Propiedades de ordenamiento
    public $sortField = 'id_proyecto_subvencionado';
    public $sortDirection = 'asc';

    // Propiedades del formulario - AGREGADA fecha_completado
    public $id_proyecto_subvencionado = '';
    public $titulo = '';
    public $porcentaje_avance = 0;
    public $estado = '';
    public $fecha_vencimiento = '';
    public $fecha_inicio = '';
    public $fecha_completado = ''; // NUEVA PROPIEDAD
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
        'titulo' => 'required|string|max:255',
        'porcentaje_avance' => 'required|numeric|min:0|max:100',
        'estado' => 'required|in:Pendiente,En Progreso,Completado,Retrasado,En Riesgo',
        'fecha_vencimiento' => 'required|date',
        'fecha_inicio' => 'nullable|date',
        'fecha_completado' => 'nullable|date', // NUEVA REGLA
    ];

    protected $messages = [
        'id_proyecto_subvencionado.required' => 'Debe seleccionar un proyecto.',
        'id_proyecto_subvencionado.exists' => 'El proyecto seleccionado no existe.',
        'titulo.required' => 'El título del cumplimiento es obligatorio.',
        'titulo.string' => 'El título debe ser un texto.',
        'titulo.max' => 'El título no puede exceder los 255 caracteres.',
        'porcentaje_avance.required' => 'El porcentaje de cumplimiento es obligatorio.',
        'porcentaje_avance.numeric' => 'El porcentaje debe ser un número.',
        'porcentaje_avance.min' => 'El porcentaje no puede ser menor a 0.',
        'porcentaje_avance.max' => 'El porcentaje no puede ser mayor a 100.',
        'fecha_vencimiento.required' => 'La fecha de vencimiento es obligatoria.',
        'fecha_vencimiento.date' => 'La fecha de vencimiento debe ser una fecha válida.',
        'fecha_inicio.date' => 'La fecha de inicio debe ser una fecha válida.',
        'fecha_completado.date' => 'La fecha de completado debe ser una fecha válida.',
        'estado.required' => 'Debe seleccionar un estado.',
        'estado.in' => 'El estado seleccionado no es válido.',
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
        $proyectosDisponibles = $this->obtenerProyectosDisponibles();

        return view('livewire.proyectos-cumplimiento', [
            'cumplimientos' => $cumplimientos,
            'proyectosDisponibles' => $proyectosDisponibles
        ]);
    }

    private function obtenerCumplimientos()
    {
        $query = ProyectoCumplimiento::with('proyecto');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                  ->orWhere('estado', 'like', '%' . $this->search . '%')
                  ->orWhere('id_proyecto_subvencionado', 'like', '%' . $this->search . '%')
                  ->orWhere('titulo', 'like', '%' . $this->search . '%')
                  ->orWhereHas('proyecto', function ($q) {
                      $q->where('titulo', 'like', '%' . $this->search . '%');
                  });
            });
        }

        if ($this->filtroEstado) {
            $query->where('estado', $this->filtroEstado);
        }

        if ($this->filtroAno) {
            $query->whereYear('fecha_vencimiento', $this->filtroAno);
        }

        return $query->orderBy($this->sortField, $this->sortDirection)->paginate(10);
    }

    private function obtenerProyectosDisponibles()
    {
        return Proyecto::where('id_fase', 1)
                     ->where('activo', '1')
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
        $baseQuery = ProyectoCumplimiento::query();
        
        if ($this->filtroAno) {
            $baseQuery->whereYear('fecha_vencimiento', $this->filtroAno);
        }

        $this->estadisticas = [
            'total' => $baseQuery->count(),
            'completados' => (clone $baseQuery)->where('estado', 'Completado')->count(),
            'en_progreso' => (clone $baseQuery)->where('estado', 'En Progreso')->count(),
            'retrasados' => (clone $baseQuery)->where('estado', 'Retrasado')->count(),
            'en_riesgo' => (clone $baseQuery)->where('estado', 'En Riesgo')->count(),
            'pendientes' => (clone $baseQuery)->where('estado', 'Pendiente')->count(),
        ];
    }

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

    public function guardarCumplimiento()
    {
        $this->validate();

        if (empty($this->mes_cumplimiento)) {
            $this->mes_cumplimiento = Carbon::parse($this->fecha_vencimiento)->month;
        }

        // LÓGICA MEJORADA PARA FECHA DE COMPLETADO
        $fechaCompletado = null;
        if ($this->estado === 'Completado') {
            if ($this->fecha_completado) {
                $fechaCompletado = $this->fecha_completado;
            } else {
                $fechaCompletado = now()->format('Y-m-d');
            }
        }

        $data = [
            'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
            'titulo' => $this->titulo,
            'porcentaje_avance' => $this->porcentaje_avance,
            'estado' => $this->estado,
            'fecha_vencimiento' => $this->fecha_vencimiento,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_completado' => $fechaCompletado,
        ];

        Log::info('Intentando guardar cumplimiento:', $data);

        try {
            $cumplimiento = ProyectoCumplimiento::create($data);

            if ($cumplimiento) {
                Log::info('Cumplimiento creado exitosamente:', ['id' => $cumplimiento->id, 'data' => $data]);
                $this->cerrarModalCrear();
                $this->calcularEstadisticas();
                session()->flash('message', 'Cumplimiento creado exitosamente.');
            } else {
                Log::warning('Creación de cumplimiento falló silenciosamente:', $data);
                session()->flash('error', 'No se pudo crear el cumplimiento. Verifique los datos.');
            }
        } catch (\Exception $e) {
            Log::error('Error al crear cumplimiento: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $data,
            ]);
            session()->flash('error', 'Error al crear el cumplimiento: ' . $e->getMessage());
        }
    }
    
    public function editarCumplimiento($id)
    {
        Log::info('Iniciando edición de cumplimiento:', ['id' => $id]);
        
        $cumplimiento = ProyectoCumplimiento::find($id);
        
        if (!$cumplimiento) {
            Log::error('Cumplimiento no encontrado:', ['id' => $id]);
            session()->flash('error', 'Cumplimiento no encontrado.');
            return;
        }

        Log::info('Cumplimiento encontrado:', [
            'id' => $cumplimiento->id,
            'titulo' => $cumplimiento->titulo,
            'fecha_vencimiento' => $cumplimiento->fecha_vencimiento,
            'fecha_inicio' => $cumplimiento->fecha_inicio,
            'fecha_completado' => $cumplimiento->fecha_completado,
        ]);

        $this->cumplimientoEditandoId = $id;
        $this->id_proyecto_subvencionado = $cumplimiento->id_proyecto_subvencionado;
        $this->titulo = $cumplimiento->titulo ?? '';
        $this->porcentaje_avance = $cumplimiento->porcentaje_avance ?? 0;
        $this->estado = $cumplimiento->estado ?? '';
        
        // MANEJO SEGURO DE FECHAS NULL
        $this->fecha_vencimiento = '';
        $this->fecha_inicio = '';
        $this->fecha_completado = '';
        
        if ($cumplimiento->fecha_vencimiento) {
            try {
                $this->fecha_vencimiento = Carbon::parse($cumplimiento->fecha_vencimiento)->format('Y-m-d');
                Log::info('Fecha vencimiento parseada:', ['fecha' => $this->fecha_vencimiento]);
            } catch (\Exception $e) {
                Log::error('Error parseando fecha_vencimiento: ' . $e->getMessage());
            }
        }
        
        if ($cumplimiento->fecha_inicio) {
            try {
                $this->fecha_inicio = Carbon::parse($cumplimiento->fecha_inicio)->format('Y-m-d');
                Log::info('Fecha inicio parseada:', ['fecha' => $this->fecha_inicio]);
            } catch (\Exception $e) {
                Log::error('Error parseando fecha_inicio: ' . $e->getMessage());
            }
        }
        
        if ($cumplimiento->fecha_completado) {
            try {
                $this->fecha_completado = Carbon::parse($cumplimiento->fecha_completado)->format('Y-m-d');
                Log::info('Fecha completado parseada:', ['fecha' => $this->fecha_completado]);
            } catch (\Exception $e) {
                Log::error('Error parseando fecha_completado: ' . $e->getMessage());
            }
        }
        
        // Calcular mes de cumplimiento
        if ($this->fecha_vencimiento) {
            try {
                $this->mes_cumplimiento = Carbon::parse($this->fecha_vencimiento)->month;
            } catch (\Exception $e) {
                $this->mes_cumplimiento = date('m');
            }
        }

        $this->showEditModal = true;
        $this->showViewModal = false;
        
        // DEBUG FINAL: Verificar que los datos se cargaron
        Log::info('Datos finales cargados:', [
            'cumplimientoEditandoId' => $this->cumplimientoEditandoId,
            'titulo' => $this->titulo,
            'estado' => $this->estado,
            'fecha_vencimiento' => $this->fecha_vencimiento,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_completado' => $this->fecha_completado,
        ]);
    }

    public function actualizarCumplimiento()
    {
        $this->validate();

        try {
            $cumplimiento = ProyectoCumplimiento::find($this->cumplimientoEditandoId);
            
            if (!$cumplimiento) {
                session()->flash('error', 'Cumplimiento no encontrado.');
                return;
            }
            
            // Datos a actualizar
            $dataToUpdate = [
                'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
                'titulo' => $this->titulo,
                'porcentaje_avance' => $this->porcentaje_avance,
                'estado' => $this->estado,
                'fecha_vencimiento' => $this->fecha_vencimiento ?: null,
                'fecha_inicio' => $this->fecha_inicio ?: null,
                'fecha_completado' => $this->fecha_completado ?: null,
            ];
            
            // Si el estado es completado y no hay fecha, asignar hoy
            if ($this->estado === 'Completado' && empty($this->fecha_completado)) {
                $dataToUpdate['fecha_completado'] = now()->format('Y-m-d');
            }
            
            // Log para debug
            Log::info('Actualizando cumplimiento:', [
                'id' => $this->cumplimientoEditandoId,
                'data' => $dataToUpdate
            ]);
            
            $result = $cumplimiento->update($dataToUpdate);
            
            if ($result) {
                $this->cerrarModalEditar();
                $this->calcularEstadisticas();
                session()->flash('message', 'Cumplimiento actualizado exitosamente.');
            } else {
                session()->flash('error', 'No se pudo actualizar el cumplimiento.');
            }
            
        } catch (\Exception $e) {
            Log::error('Error al actualizar cumplimiento: ' . $e->getMessage(), [
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);
            session()->flash('error', 'Error: ' . $e->getMessage());
        }
    }

    public function verCumplimiento($id)
    {
        $this->selectedCumplimiento = ProyectoCumplimiento::with('proyecto')->find($id);
        
        if (!$this->selectedCumplimiento) {
            session()->flash('error', 'Cumplimiento no encontrado.');
            return;
        }

        $this->showViewModal = true;
    }

    public function confirmarEliminar($id)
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

    public function verProyecto($proyectoId)
    {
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
        $this->calcularEstadisticas();
    }

    public function limpiarFiltros()
    {
        $this->search = '';
        $this->filtroAno = '';
        $this->filtroEstado = '';
        $this->resetPage();
        $this->calcularEstadisticas();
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
        $this->titulo = '';
        $this->porcentaje_avance = 0;
        $this->estado = '';
        $this->fecha_vencimiento = '';
        $this->fecha_inicio = '';
        $this->fecha_completado = ''; // NUEVA PROPIEDAD A RESETEAR
        $this->mes_cumplimiento = '';
        $this->cumplimientoEditandoId = null;
        $this->resetErrorBag();
    }

    // NUEVOS MÉTODOS AGREGADOS

    // Método para actualizar fecha de completado automáticamente
    public function updatedEstado()
    {
        if ($this->estado === 'Completado' && empty($this->fecha_completado)) {
            $this->fecha_completado = now()->format('Y-m-d');
        } elseif ($this->estado !== 'Completado') {
            $this->fecha_completado = '';
        }
    }

    // Método helper para obtener estado de cumplimiento
    public function obtenerEstadoCumplimiento($fechaCompletado)
    {
        if ($fechaCompletado) {
            return [
                'texto' => Carbon::parse($fechaCompletado)->format('d/m/Y'),
                'clase' => 'text-success',
                'icono' => 'fas fa-check-circle'
            ];
        } else {
            return [
                'texto' => 'Sin cumplir',
                'clase' => 'text-warning',
                'icono' => 'fas fa-clock'
            ];
        }
    }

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
        $this->calcularEstadisticas();
    }

    public function updatedPorcentajeAvance()
    {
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
        if ($this->fecha_vencimiento) {
            $this->mes_cumplimiento = Carbon::parse($this->fecha_vencimiento)->month;
        }
    }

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