<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ProyectoCumplimiento;
use App\Models\Proyecto;
use App\Models\Informes;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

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

    // Propiedades del formulario
    public $id_proyecto_subvencionado = '';
    public $titulo = '';
    public $porcentaje_avance = 0;
    public $estado = '';
    public $fecha_vencimiento = '';
    public $fecha_inicio = '';
    public $fecha_completado = '';
    public $mes_cumplimiento = '';

    // Propiedades para modales
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;
    public $selectedCumplimiento = null;
    public $cumplimientoEditandoId = null;

    // NUEVA PROPIEDAD PARA CONTROLAR FILAS EXPANDIDAS
    public $filasExpandidas = [];

    // Propiedades para estadísticas
    public $estadisticas = [];

    protected $rules = [
        'id_proyecto_subvencionado' => 'required|exists:proyecto,id_proyecto',
        'titulo' => 'required|string|max:255',
        'porcentaje_avance' => 'required|numeric|min:0|max:100',
        'estado' => 'required|in:Pendiente,En Progreso,Completado,Retrasado,En Riesgo',
        'fecha_vencimiento' => 'required|date',
        'fecha_inicio' => 'nullable|date',
        'fecha_completado' => 'nullable|date',
    ];

    protected $messages = [
        'id_proyecto_subvencionado.required' => 'Debe seleccionar un proyecto.',
        'id_proyecto_subvencionado.exists' => 'El proyecto seleccionado no existe.',
        'id_proyecto_subvencionado.unique' => 'Ya existe un cumplimiento para este proyecto en el año actual.',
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
        $anoActual = date('Y');
        
        return Proyecto::where('id_fase', 1)
                     ->where('activo', '1')
                     ->whereYear('created_at', $anoActual) // Solo proyectos del año actual
                     ->whereNotExists(function ($query) use ($anoActual) {
                         $query->select(\DB::raw(1))
                               ->from('cumplimiento')
                               ->whereColumn('cumplimiento.id_proyecto_subvencionado', 'proyecto.id_proyecto')
                               ->whereYear('cumplimiento.created_at', $anoActual);
                     })
                     ->orderBy('titulo')
                     ->get()
                     ->map(function ($proyecto) {
                         return (object)[
                             'id_proyecto' => $proyecto->id_proyecto,
                             'titulo' => $proyecto->titulo ?? 'Sin título',
                         ];
                     });
    }

    // NUEVO MÉTODO PARA ALTERNAR EXPANSIÓN DE FILAS
    public function toggleFila($cumplimientoId)
    {
        if (in_array($cumplimientoId, $this->filasExpandidas)) {
            $this->filasExpandidas = array_diff($this->filasExpandidas, [$cumplimientoId]);
        } else {
            $this->filasExpandidas[] = $cumplimientoId;
        }
    }

    // NUEVO MÉTODO PARA OBTENER INFORMES POR CUMPLIMIENTO
    public function obtenerInformesPorCumplimiento($cumplimientoId)
    {
        // Hacer debug de los informes
        $informes = $this->debugInformes($cumplimientoId);
        
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        $informesPorMes = [];
        
        foreach ($meses as $numeroMes => $nombreMes) {
            // Buscar informe por nombre del mes (ENERO, FEBRERO, etc.)
            $informe = $informes->where('mes', strtoupper($nombreMes))->first();
            
            // Si no encuentra por nombre en mayúsculas, buscar por nombre normal
            if (!$informe) {
                $informe = $informes->where('mes', $nombreMes)->first();
            }
            
            // Si no encuentra por nombre, buscar por número de mes
            if (!$informe) {
                $informe = $informes->where('mes', $numeroMes)->first();
            }
            
            // Si no encuentra por número, buscar por número como string
            if (!$informe) {
                $informe = $informes->where('mes', (string)$numeroMes)->first();
            }
            
            // Si no encuentra por número simple, buscar con cero al inicio (01, 02, etc.)
            if (!$informe) {
                $informe = $informes->where('mes', str_pad($numeroMes, 2, '0', STR_PAD_LEFT))->first();
            }
            
            Log::info("Mes $nombreMes ($numeroMes): " . ($informe ? 'ENCONTRADO' : 'NO ENCONTRADO'));
            
            $informesPorMes[] = (object)[
                'numero_mes' => $numeroMes,
                'nombre_mes' => $nombreMes,
                'tiene_informe' => $informe ? true : false,
                'informe' => $informe,
                'gasto' => $informe ? $informe->gasto : 0,
                'estado' => $informe ? $informe->estado : 'Sin informe',
                'fecha_informe' => $informe ? $informe->fecha_informe : null,
            ];
        }

        return collect($informesPorMes);
    }

    // MÉTODO PARA CALCULAR TOTAL DE GASTOS POR CUMPLIMIENTO
    public function calcularTotalGastos($cumplimientoId)
    {
        return Informes::where('id_cumplimiento', $cumplimientoId)->sum('gasto');
    }

    // MÉTODO PARA CONTAR INFORMES COMPLETADOS
    public function contarInformesCompletados($cumplimientoId)
    {
        return Informes::where('id_cumplimiento', $cumplimientoId)->count();
    }

    // MÉTODO DEBUG PARA VER LOS VALORES DE MES EN LA BD
    public function debugInformes($cumplimientoId)
    {
        $informes = Informes::where('id_cumplimiento', $cumplimientoId)->get();
        Log::info('DEBUG - Informes encontrados para cumplimiento ' . $cumplimientoId . ':', [
            'total_informes' => $informes->count(),
            'valores_mes' => $informes->pluck('mes')->toArray(),
            'informes_completos' => $informes->map(function($informe) {
                return [
                    'id' => $informe->id,
                    'mes' => $informe->mes,
                    'gasto' => $informe->gasto,
                    'estado' => $informe->estado
                ];
            })->toArray()
        ]);
        return $informes;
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
        // Validación personalizada para proyecto único por año
        $this->validarProyectoUnicoPorAno();
        
        $this->validate();

        if (empty($this->mes_cumplimiento)) {
            $this->mes_cumplimiento = Carbon::parse($this->fecha_vencimiento)->month;
        }

        // Lógica corregida para fecha_completado
        $fechaCompletado = null;
        if ($this->estado === 'Completado' && $this->fecha_completado) {
            $fechaCompletado = $this->fecha_completado;
        } elseif ($this->estado === 'Completado' && !$this->fecha_completado) {
            $fechaCompletado = now()->format('Y-m-d');
        }
        // Si no está completado, fecha_completado queda en null

        $data = [
            'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
            'titulo' => $this->titulo,
            'porcentaje_avance' => $this->porcentaje_avance,
            'estado' => $this->estado,
            'fecha_vencimiento' => $this->fecha_vencimiento,
            'fecha_inicio' => $this->fecha_inicio ?: null,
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

    // NUEVO MÉTODO PARA VALIDAR PROYECTO ÚNICO POR AÑO
    private function validarProyectoUnicoPorAno()
    {
        if (empty($this->id_proyecto_subvencionado)) {
            return;
        }

        $anoActual = date('Y');
        
        // Verificar si el proyecto subvencionado pertenece al año actual
        $proyecto = Proyecto::where('id_proyecto', $this->id_proyecto_subvencionado)
                           ->where('id_fase', 1)
                           ->where('activo', '1')
                           ->whereYear('created_at', $anoActual)
                           ->first();

        if (!$proyecto) {
            $this->addError('id_proyecto_subvencionado', 'El proyecto seleccionado no es válido para el año actual o no cumple los requisitos.');
            return;
        }

        // Verificar si ya existe un cumplimiento para este proyecto en el año actual
        $cumplimientoExistente = ProyectoCumplimiento::where('id_proyecto_subvencionado', $this->id_proyecto_subvencionado)
                                                    ->whereYear('created_at', $anoActual);

        // Si estamos editando, excluir el cumplimiento actual
        if ($this->cumplimientoEditandoId) {
            $cumplimientoExistente->where('id', '!=', $this->cumplimientoEditandoId);
        }

        if ($cumplimientoExistente->exists()) {
            $this->addError('id_proyecto_subvencionado', 'Ya existe un cumplimiento para este proyecto en el año actual (' . $anoActual . ').');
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

        $this->cumplimientoEditandoId = $id;
        $this->id_proyecto_subvencionado = $cumplimiento->id_proyecto_subvencionado;
        $this->titulo = $cumplimiento->titulo ?? '';
        $this->porcentaje_avance = $cumplimiento->porcentaje_avance ?? 0;
        $this->estado = $cumplimiento->estado ?? '';
        
        $this->fecha_vencimiento = '';
        $this->fecha_inicio = '';
        $this->fecha_completado = '';
        
        if ($cumplimiento->fecha_vencimiento) {
            try {
                $this->fecha_vencimiento = Carbon::parse($cumplimiento->fecha_vencimiento)->format('Y-m-d');
            } catch (\Exception $e) {
                Log::error('Error parseando fecha_vencimiento: ' . $e->getMessage());
            }
        }
        
        if ($cumplimiento->fecha_inicio) {
            try {
                $this->fecha_inicio = Carbon::parse($cumplimiento->fecha_inicio)->format('Y-m-d');
            } catch (\Exception $e) {
                Log::error('Error parseando fecha_inicio: ' . $e->getMessage());
            }
        }
        
        if ($cumplimiento->fecha_completado) {
            try {
                $this->fecha_completado = Carbon::parse($cumplimiento->fecha_completado)->format('Y-m-d');
            } catch (\Exception $e) {
                Log::error('Error parseando fecha_completado: ' . $e->getMessage());
            }
        }
        
        if ($this->fecha_vencimiento) {
            try {
                $this->mes_cumplimiento = Carbon::parse($this->fecha_vencimiento)->month;
            } catch (\Exception $e) {
                $this->mes_cumplimiento = date('m');
            }
        }

        $this->showEditModal = true;
        $this->showViewModal = false;
    }

    public function actualizarCumplimiento()
    {
        // Validación personalizada para proyecto único por año
        $this->validarProyectoUnicoPorAno();
        
        $this->validate();

        try {
            $cumplimiento = ProyectoCumplimiento::find($this->cumplimientoEditandoId);
            
            if (!$cumplimiento) {
                session()->flash('error', 'Cumplimiento no encontrado.');
                return;
            }
            
            $dataToUpdate = [
                'id_proyecto_subvencionado' => $this->id_proyecto_subvencionado,
                'titulo' => $this->titulo,
                'porcentaje_avance' => $this->porcentaje_avance,
                'estado' => $this->estado,
                'fecha_vencimiento' => $this->fecha_vencimiento ?: null,
                'fecha_inicio' => $this->fecha_inicio ?: null,
                'fecha_completado' => $this->fecha_completado ?: null,
            ];
            
            if ($this->estado === 'Completado' && empty($this->fecha_completado)) {
                $dataToUpdate['fecha_completado'] = now()->format('Y-m-d');
            }
            
            $result = $cumplimiento->update($dataToUpdate);
            
            if ($result) {
                $this->cerrarModalEditar();
                $this->calcularEstadisticas();
                session()->flash('message', 'Cumplimiento actualizado exitosamente.');
            } else {
                session()->flash('error', 'No se pudo actualizar el cumplimiento.');
            }
            
        } catch (\Exception $e) {
            Log::error('Error al actualizar cumplimiento: ' . $e->getMessage());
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
            Log::error('Error al eliminar cumplimiento: ' . $e->getMessage());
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
        $this->fecha_completado = '';
        $this->mes_cumplimiento = '';
        $this->cumplimientoEditandoId = null;
        $this->resetErrorBag();
    }

    public function updatedEstado()
    {
        // Solo establecer fecha_completado automáticamente si el estado es Completado
        // y no hay una fecha ya establecida
        if ($this->estado === 'Completado' && empty($this->fecha_completado)) {
            $this->fecha_completado = now()->format('Y-m-d');
        }
        // Si el estado NO es Completado, limpiar la fecha de completado
        elseif ($this->estado !== 'Completado') {
            $this->fecha_completado = '';
        }
    }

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