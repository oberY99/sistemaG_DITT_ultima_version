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

    // Propiedades del formulario simplificado
    public $id_proyecto_subvencionado = '';
    public $titulo = ''; // **Modificación: Agrega esta nueva propiedad**
    public $porcentaje_avance = 0;
    public $estado = '';
    public $fecha_vencimiento = '';
    public $fecha_inicio = '';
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
        'titulo' => 'required|string|max:255', // **Modificación: Agrega esta nueva regla**
        'porcentaje_avance' => 'required|numeric|min:0|max:100',
        'estado' => 'required|in:Pendiente,En Progreso,Completado,Retrasado,En Riesgo',
        'fecha_vencimiento' => 'required|date',
        'fecha_inicio' => 'nullable|date',
    ];

    protected $messages = [
        'id_proyecto_subvencionado.required' => 'Debe seleccionar un proyecto.',
        'id_proyecto_subvencionado.exists' => 'El proyecto seleccionado no existe.',
        'titulo.required' => 'El título del cumplimiento es obligatorio.', // **Modificación: Agrega este mensaje**
        'titulo.string' => 'El título debe ser un texto.',
        'titulo.max' => 'El título no puede exceder los 255 caracteres.',
        'porcentaje_avance.required' => 'El porcentaje de cumplimiento es obligatorio.',
        'porcentaje_avance.numeric' => 'El porcentaje debe ser un número.',
        'porcentaje_avance.min' => 'El porcentaje no puede ser menor a 0.',
        'porcentaje_avance.max' => 'El porcentaje no puede ser mayor a 100.',
        'fecha_vencimiento.required' => 'La fecha de vencimiento es obligatoria.',
        'fecha_vencimiento.date' => 'La fecha de vencimiento debe ser una fecha válida.',
        'fecha_inicio.date' => 'La fecha de inicio debe ser una fecha válida.',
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
            $query->where(function($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                  ->orWhere('estado', 'like', '%' . $this->search . '%')
                  ->orWhere('id_proyecto_subvencionado', 'like', '%' . $this->search . '%')
                  ->orWhere('titulo', 'like', '%' . $this->search . '%') // **Modificación: Agrega búsqueda por título**
                  ->orWhereHas('proyecto', function($q) {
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

        $data = [
            'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
            'titulo' => $this->titulo, // **Modificación: Agrega el título al array de datos**
            'porcentaje_avance' => $this->porcentaje_avance,
            'estado' => $this->estado,
            'fecha_vencimiento' => $this->fecha_vencimiento,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_completado' => $this->estado === 'Completado' ? now() : null,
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
        $cumplimiento = ProyectoCumplimiento::find($id);
        
        if (!$cumplimiento) {
            session()->flash('error', 'Cumplimiento no encontrado.');
            return;
        }

        $this->cumplimientoEditandoId = $id;
        $this->id_proyecto_subvencionado = $cumplimiento->id_proyecto_subvencionado;
        $this->titulo = $cumplimiento->titulo; // **Modificación: Carga el título existente**
        $this->porcentaje_avance = $cumplimiento->porcentaje_avance;
        $this->estado = $cumplimiento->estado;
        $this->fecha_vencimiento = $cumplimiento->fecha_vencimiento;
        $this->fecha_inicio = $cumplimiento->fecha_inicio;
        $this->mes_cumplimiento = Carbon::parse($cumplimiento->fecha_vencimiento)->month;

        $this->showEditModal = true;
        $this->showViewModal = false;
    }

    public function actualizarCumplimiento()
    {
        $this->validate();

        if (empty($this->mes_cumplimiento)) {
            $this->mes_cumplimiento = Carbon::parse($this->fecha_vencimiento)->month;
        }

        try {
            $cumplimiento = ProyectoCumplimiento::find($this->cumplimientoEditandoId);
            
            $cumplimiento->update([
                'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
                'titulo' => $this->titulo, // **Modificación: Actualiza el título**
                'porcentaje_avance' => $this->porcentaje_avance,
                'estado' => $this->estado,
                'fecha_vencimiento' => $this->fecha_vencimiento,
                'fecha_inicio' => $this->fecha_inicio,
                'fecha_completado' => $this->estado === 'Completado' ? now() : null,
            ]);

            Log::info('Cumplimiento actualizado:', [
                'id' => $this->cumplimientoEditandoId,
                'data' => [
                    'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
                    'titulo' => $this->titulo,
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
        $this->selectedCumplimiento = ProyectoCumplimiento::with('proyecto')->find($id);
        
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
        $this->calcularEstadísticas();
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
        $this->titulo = ''; // **Modificación: Resetea el título**
        $this->porcentaje_avance = 0;
        $this->estado = '';
        $this->fecha_vencimiento = '';
        $this->fecha_inicio = '';
        $this->mes_cumplimiento = '';
        $this->cumplimientoEditandoId = null;
        $this->resetErrorBag();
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