<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Proyecto;

class SubvencionesProyectos extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // Propiedades para búsqueda y filtros
    public $search = '';
    public $filtroEstado = '';
    public $filtroEntidad = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $perPage = 10;

    // Propiedades para modales
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;
    
    // Propiedad para la subvención seleccionada
    public $selectedSubvencion = null;

    // Propiedades del formulario
    public $codigo_subvencion;
    public $nombre_programa;
    public $entidad_financiadora;
    public $monto_solicitado;
    public $monto_aprobado;
    public $fecha_convocatoria;
    public $fecha_presentacion;
    public $fecha_resolucion;
    public $estado_subvencion = 'PENDIENTE';
    public $id_proyecto;
    public $observaciones;
    public $numero_expediente;
    public $modalidad_subvencion;
    public $duracion_meses;
    public $porcentaje_financiacion;
    public $contrapartida_requerida;

    protected $queryString = [
        'search' => ['except' => ''],
        'filtroEstado' => ['except' => ''],
        'filtroEntidad' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
    ];

    protected $rules = [
        'nombre_programa' => 'required|string|max:255',
        'entidad_financiadora' => 'required|string|max:255',
        'monto_solicitado' => 'required|numeric|min:0',
        'monto_aprobado' => 'nullable|numeric|min:0',
        'fecha_convocatoria' => 'required|date',
        'fecha_presentacion' => 'nullable|date',
        'fecha_resolucion' => 'nullable|date',
        'estado_subvencion' => 'required|in:PENDIENTE,EN_EVALUACION,APROBADA,RECHAZADA,CANCELADA,EN_EJECUCION,FINALIZADA',
        'id_proyecto' => 'nullable|exists:proyecto,id_proyecto',
        'observaciones' => 'nullable|string',
        'numero_expediente' => 'nullable|string|max:100',
        'modalidad_subvencion' => 'nullable|string|max:100',
        'duracion_meses' => 'nullable|integer|min:1|max:120',
        'porcentaje_financiacion' => 'nullable|numeric|min:0|max:100',
        'contrapartida_requerida' => 'nullable|numeric|min:0',
    ];

    protected $messages = [
        'nombre_programa.required' => 'El nombre del programa es obligatorio',
        'entidad_financiadora.required' => 'La entidad financiadora es obligatoria',
        'monto_solicitado.required' => 'El monto solicitado es obligatorio',
        'monto_solicitado.min' => 'El monto solicitado debe ser mayor a 0',
        'fecha_convocatoria.required' => 'La fecha de convocatoria es obligatoria',
        'estado_subvencion.required' => 'El estado es obligatorio',
        'porcentaje_financiacion.max' => 'El porcentaje no puede ser mayor a 100',
    ];

    public function mount()
    {
        $this->codigo_subvencion = 'SUB-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFiltroEstado()
    {
        $this->resetPage();
    }

    public function updatingFiltroEntidad()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function limpiarBusqueda()
    {
        $this->search = '';
        $this->filtroEstado = '';
        $this->filtroEntidad = '';
        $this->resetPage();
    }

    public function limpiarFiltros()
    {
        $this->filtroEstado = '';
        $this->filtroEntidad = '';
        $this->resetPage();
    }

    public function getSubvencionesProperty()
    {
        // Por ahora devolver colección vacía hasta que se cree el modelo
        try {
            if (class_exists('\App\Models\Subvenciones')) {
                $query = \App\Models\Subvenciones::query();
                
                // Aplicar búsqueda si existe
                if ($this->search) {
                    $query->where(function($q) {
                        $q->where('nombre_programa', 'like', '%' . $this->search . '%')
                          ->orWhere('entidad_financiadora', 'like', '%' . $this->search . '%')
                          ->orWhere('codigo_subvencion', 'like', '%' . $this->search . '%');
                    });
                }

                // Aplicar filtros
                if ($this->filtroEstado) {
                    $query->where('estado_subvencion', $this->filtroEstado);
                }

                if ($this->filtroEntidad) {
                    $query->where('entidad_financiadora', 'like', '%' . $this->filtroEntidad . '%');
                }

                // Aplicar ordenamiento
                $query->orderBy($this->sortField, $this->sortDirection);

                return $query->paginate($this->perPage);
            }
        } catch (\Exception $e) {
            // Si hay error, devolver paginación vacía
        }
        
        return new \Illuminate\Pagination\LengthAwarePaginator(
            collect([]),
            0,
            $this->perPage,
            1,
            ['path' => request()->url()]
        );
    }

    public function getEstadosSubvencionProperty()
    {
        return [
            'PENDIENTE' => 'Pendiente',
            'EN_EVALUACION' => 'En Evaluación',
            'APROBADA' => 'Aprobada',
            'RECHAZADA' => 'Rechazada',
            'CANCELADA' => 'Cancelada',
            'EN_EJECUCION' => 'En Ejecución',
            'FINALIZADA' => 'Finalizada',
        ];
    }

    public function getEntidadesFinanciadorasProperty()
    {
        try {
            if (class_exists('\App\Models\Subvenciones')) {
                return \App\Models\Subvenciones::distinct('entidad_financiadora')
                    ->whereNotNull('entidad_financiadora')
                    ->pluck('entidad_financiadora')
                    ->toArray();
            }
        } catch (\Exception $e) {
            // Si hay error, devolver array vacío
        }
        
        return [];
    }

    public function getProyectosDisponiblesProperty()
    {
        try {
            return Proyecto::where('activo', true)
                          ->orderBy('titulo')
                          ->get();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    // ========== MÉTODOS PARA MODALES ==========

    public function abrirModalCrear()
    {
        $this->resetForm();
        $this->codigo_subvencion = 'SUB-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        $this->showCreateModal = true;
        $this->dispatch('modal-opened');
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->resetForm();
        $this->dispatch('modal-closed');
    }

    public function abrirModalEditar($subvencionId)
    {
        try {
            if (class_exists('\App\Models\Subvenciones')) {
                $this->selectedSubvencion = \App\Models\Subvenciones::findOrFail($subvencionId);
                $this->cargarDatosFormulario();
                $this->showEditModal = true;
                $this->dispatch('modal-opened');
            }
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar la subvención'
            ]);
        }
    }

    public function cerrarModalEditar()
    {
        $this->showEditModal = false;
        $this->resetForm();
        $this->selectedSubvencion = null;
        $this->dispatch('modal-closed');
    }

    public function verSubvencion($subvencionId)
    {
        try {
            if (class_exists('\App\Models\Subvenciones')) {
                $this->selectedSubvencion = \App\Models\Subvenciones::findOrFail($subvencionId);
                $this->showViewModal = true;
                $this->dispatch('modal-opened');
            }
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar la subvención'
            ]);
        }
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedSubvencion = null;
        $this->dispatch('modal-closed');
    }

    public function confirmarEliminar($subvencionId)
    {
        try {
            if (class_exists('\App\Models\Subvenciones')) {
                $this->selectedSubvencion = \App\Models\Subvenciones::findOrFail($subvencionId);
                $this->showDeleteModal = true;
                $this->dispatch('modal-opened');
            }
        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar la subvención'
            ]);
        }
    }

    public function cerrarModalEliminar()
    {
        $this->showDeleteModal = false;
        $this->selectedSubvencion = null;
        $this->dispatch('modal-closed');
    }

    // ========== MÉTODOS CRUD ==========

    public function guardarSubvencion()
    {
        $this->validate();

        try {
            if (class_exists('\App\Models\Subvenciones')) {
                \App\Models\Subvenciones::create([
                    'codigo_subvencion' => $this->codigo_subvencion,
                    'nombre_programa' => $this->nombre_programa,
                    'entidad_financiadora' => $this->entidad_financiadora,
                    'monto_solicitado' => $this->monto_solicitado,
                    'monto_aprobado' => $this->monto_aprobado,
                    'fecha_convocatoria' => $this->fecha_convocatoria,
                    'fecha_presentacion' => $this->fecha_presentacion,
                    'fecha_resolucion' => $this->fecha_resolucion,
                    'estado_subvencion' => $this->estado_subvencion,
                    'id_proyecto' => $this->id_proyecto ?: null,
                    'observaciones' => $this->observaciones,
                    'numero_expediente' => $this->numero_expediente,
                    'modalidad_subvencion' => $this->modalidad_subvencion,
                    'duracion_meses' => $this->duracion_meses,
                    'porcentaje_financiacion' => $this->porcentaje_financiacion,
                    'contrapartida_requerida' => $this->contrapartida_requerida,
                    'activo' => true,
                ]);

                $this->cerrarModalCrear();
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'success',
                    'mensaje' => 'Subvención creada exitosamente'
                ]);
            } else {
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'info',
                    'mensaje' => 'El modelo Subvenciones aún no está implementado'
                ]);
            }

        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al crear la subvención: ' . $e->getMessage()
            ]);
        }
    }

    public function actualizarSubvencion()
    {
        $this->validate();

        try {
            if ($this->selectedSubvencion) {
                $this->selectedSubvencion->update([
                    'codigo_subvencion' => $this->codigo_subvencion,
                    'nombre_programa' => $this->nombre_programa,
                    'entidad_financiadora' => $this->entidad_financiadora,
                    'monto_solicitado' => $this->monto_solicitado,
                    'monto_aprobado' => $this->monto_aprobado,
                    'fecha_convocatoria' => $this->fecha_convocatoria,
                    'fecha_presentacion' => $this->fecha_presentacion,
                    'fecha_resolucion' => $this->fecha_resolucion,
                    'estado_subvencion' => $this->estado_subvencion,
                    'id_proyecto' => $this->id_proyecto ?: null,
                    'observaciones' => $this->observaciones,
                    'numero_expediente' => $this->numero_expediente,
                    'modalidad_subvencion' => $this->modalidad_subvencion,
                    'duracion_meses' => $this->duracion_meses,
                    'porcentaje_financiacion' => $this->porcentaje_financiacion,
                    'contrapartida_requerida' => $this->contrapartida_requerida,
                ]);

                $this->cerrarModalEditar();
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'success',
                    'mensaje' => 'Subvención actualizada exitosamente'
                ]);
            }

        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al actualizar la subvención: ' . $e->getMessage()
            ]);
        }
    }

    public function eliminarSubvencion()
    {
        try {
            if ($this->selectedSubvencion) {
                $this->selectedSubvencion->update(['activo' => false]);

                $this->cerrarModalEliminar();
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'success',
                    'mensaje' => 'Subvención eliminada exitosamente'
                ]);
            }

        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al eliminar la subvención: ' . $e->getMessage()
            ]);
        }
    }

    // ========== MÉTODOS AUXILIARES ==========

    private function resetForm()
    {
        $this->codigo_subvencion = '';
        $this->nombre_programa = '';
        $this->entidad_financiadora = '';
        $this->monto_solicitado = '';
        $this->monto_aprobado = '';
        $this->fecha_convocatoria = '';
        $this->fecha_presentacion = '';
        $this->fecha_resolucion = '';
        $this->estado_subvencion = 'PENDIENTE';
        $this->id_proyecto = '';
        $this->observaciones = '';
        $this->numero_expediente = '';
        $this->modalidad_subvencion = '';
        $this->duracion_meses = '';
        $this->porcentaje_financiacion = '';
        $this->contrapartida_requerida = '';
        $this->resetErrorBag();
    }

    private function cargarDatosFormulario()
    {
        if ($this->selectedSubvencion) {
            $this->codigo_subvencion = $this->selectedSubvencion->codigo_subvencion;
            $this->nombre_programa = $this->selectedSubvencion->nombre_programa;
            $this->entidad_financiadora = $this->selectedSubvencion->entidad_financiadora;
            $this->monto_solicitado = $this->selectedSubvencion->monto_solicitado;
            $this->monto_aprobado = $this->selectedSubvencion->monto_aprobado;
            $this->fecha_convocatoria = $this->selectedSubvencion->fecha_convocatoria?->format('Y-m-d');
            $this->fecha_presentacion = $this->selectedSubvencion->fecha_presentacion?->format('Y-m-d');
            $this->fecha_resolucion = $this->selectedSubvencion->fecha_resolucion?->format('Y-m-d');
            $this->estado_subvencion = $this->selectedSubvencion->estado_subvencion;
            $this->id_proyecto = $this->selectedSubvencion->id_proyecto;
            $this->observaciones = $this->selectedSubvencion->observaciones;
            $this->numero_expediente = $this->selectedSubvencion->numero_expediente;
            $this->modalidad_subvencion = $this->selectedSubvencion->modalidad_subvencion;
            $this->duracion_meses = $this->selectedSubvencion->duracion_meses;
            $this->porcentaje_financiacion = $this->selectedSubvencion->porcentaje_financiacion;
            $this->contrapartida_requerida = $this->selectedSubvencion->contrapartida_requerida;
        }
    }

    // ========== MÉTODOS PARA ESTADÍSTICAS ==========

    public function getEstadisticasProperty()
    {
        try {
            if (class_exists('\App\Models\Subvenciones')) {
                return [
                    'total' => \App\Models\Subvenciones::count(),
                    'pendientes' => \App\Models\Subvenciones::where('estado_subvencion', 'PENDIENTE')->count(),
                    'aprobadas' => \App\Models\Subvenciones::where('estado_subvencion', 'APROBADA')->count(),
                    'en_ejecucion' => \App\Models\Subvenciones::where('estado_subvencion', 'EN_EJECUCION')->count(),
                    'finalizadas' => \App\Models\Subvenciones::where('estado_subvencion', 'FINALIZADA')->count(),
                    'monto_total' => \App\Models\Subvenciones::sum('monto_aprobado') ?: 0,
                ];
            }
        } catch (\Exception $e) {
            // Si hay error, devolver estadísticas vacías
        }
        
        return [
            'total' => 0,
            'pendientes' => 0,
            'aprobadas' => 0,
            'en_ejecucion' => 0,
            'finalizadas' => 0,
            'monto_total' => 0,
        ];
    }

    public function exportarExcel()
    {
        $this->dispatch('mostrar-alerta', [
            'tipo' => 'info',
            'mensaje' => 'Función de exportación en desarrollo'
        ]);
    }

    public function exportarPDF()
    {
        $this->dispatch('mostrar-alerta', [
            'tipo' => 'info',
            'mensaje' => 'Función de exportación en desarrollo'
        ]);
    }

    public function render()
    {
        return view('livewire.subvenciones-proyectos', [
            'subvenciones' => $this->subvenciones,
            'estadisticas' => $this->estadisticas,
            'estadosSubvencion' => $this->estadosSubvencion,
            'entidadesFinanciadoras' => $this->entidadesFinanciadoras,
            'proyectosDisponibles' => $this->proyectosDisponibles,
        ]);
    }
}