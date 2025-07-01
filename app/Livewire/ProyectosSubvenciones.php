<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Proyecto;
use App\Models\Subvenciones;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class ProyectosSubvenciones extends Component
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

    // Propiedades del formulario corregidas
    public $codigo_subvencion;
    public $nombre_subvencion = '';
    public $entidad_financiadora = '';
    public $monto_subvencion = '';
    public $fecha_inicio_subvencion = '';
    public $fecha_fin_subvencion = '';
    public $estado_subvencion = 'Activo';
    public $observaciones = '';
    public $id_proyecto_selected = null;
    public $proyectoSeleccionado = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'filtroEstado' => ['except' => ''],
        'filtroEntidad' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
    ];

    // Reglas de validación corregidas
    protected $rules = [
        'nombre_subvencion' => 'required|string|max:255',
        'entidad_financiadora' => 'required|string|max:255',
        'monto_subvencion' => 'required|numeric|min:0',
        'fecha_inicio_subvencion' => 'required|date',
        'fecha_fin_subvencion' => 'nullable|date|after_or_equal:fecha_inicio_subvencion',
        'estado_subvencion' => 'required|in:Activo,PENDIENTE,EN_EVALUACION,APROBADA,RECHAZADA,CANCELADA,EN_EJECUCION,FINALIZADA',
        'observaciones' => 'nullable|string|max:1000',
        'codigo_subvencion' => 'nullable|string|max:100|unique:subvenciones,codigo_subvencion',
    ];

    protected $messages = [
        'nombre_subvencion.required' => 'El nombre de la subvención es obligatorio',
        'entidad_financiadora.required' => 'La entidad financiadora es obligatoria',
        'monto_subvencion.required' => 'El monto de la subvención es obligatorio',
        'monto_subvencion.min' => 'El monto debe ser mayor o igual a 0',
        'fecha_inicio_subvencion.required' => 'La fecha de inicio es obligatoria',
        'fecha_fin_subvencion.after_or_equal' => 'La fecha de fin debe ser posterior o igual a la fecha de inicio',
        'estado_subvencion.required' => 'El estado es obligatorio',
        'estado_subvencion.in' => 'El estado seleccionado no es válido',
        'codigo_subvencion.unique' => 'El código de subvención ya está en uso',
    ];

    public function mount()
    {
        try {
            $this->codigo_subvencion = Subvenciones::generarCodigo() ?? 'SUB-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        } catch (\Exception $e) {
            $this->codigo_subvencion = 'SUB-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
            \Log::error('Error al generar código de subvención: ' . $e->getMessage());
        }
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
        try {
            $query = Subvenciones::query();

            if ($this->search) {
                $query->where(function ($q) {
                    $q->where('nombre_subvencion', 'like', '%' . $this->search . '%')
                      ->orWhere('entidad_financiadora', 'like', '%' . $this->search . '%')
                      ->orWhere('codigo_subvencion', 'like', '%' . $this->search . '%')
                      ->orWhere('estado_subvencion', 'like', '%' . $this->search . '%')
                      ->orWhere('observaciones', 'like', '%' . $this->search . '%');
                });
            }

            if ($this->filtroEstado) {
                $query->where('estado_subvencion', $this->filtroEstado);
            }

            if ($this->filtroEntidad) {
                $query->where('entidad_financiadora', 'like', '%' . $this->filtroEntidad . '%');
            }

            $query->orderBy($this->sortField, $this->sortDirection);

            return $query->paginate($this->perPage);
        } catch (\Exception $e) {
            \Log::error('Error en getSubvencionesProperty: ' . $e->getMessage());
            return new \Illuminate\Pagination\LengthAwarePaginator(
                collect([]),
                0,
                $this->perPage,
                1,
                ['path' => request()->url()]
            );
        }
    }

    public function getEstadosSubvencionProperty()
    {
        return [
            'Activo' => 'Activo',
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
            return Subvenciones::distinct('entidad_financiadora')
                              ->whereNotNull('entidad_financiadora')
                              ->where('entidad_financiadora', '!=', '')
                              ->pluck('entidad_financiadora')
                              ->filter()
                              ->toArray();
        } catch (\Exception $e) {
            \Log::error('Error en getEntidadesFinanciadorasProperty: ' . $e->getMessage());
            return [];
        }
    }

    public function getProyectosDisponiblesProperty()
    {
        try {
            return Proyecto::where('activo', true)
                          ->orderBy('titulo')
                          ->get();
        } catch (\Exception $e) {
            \Log::error('Error en getProyectosDisponiblesProperty: ' . $e->getMessage());
            return collect([]);
        }
    }

    public function abrirModalCrear()
    {
        $this->resetForm();
        try {
            $this->codigo_subvencion = Subvenciones::generarCodigo() ?? 'SUB-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        } catch (\Exception $e) {
            $this->codigo_subvencion = 'SUB-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
            \Log::error('Error al generar código en abrirModalCrear: ' . $e->getMessage());
        }
        $this->showCreateModal = true;
        $this->dispatch('modal-opened');
    }

    public function cerrarModalCrear()
    {
        $this->showCreateModal = false;
        $this->resetForm();
        $this->dispatch('modal-closed');
    }

    public function abrirModalEditar($id)
    {
        try {
            $this->selectedSubvencion = Subvenciones::findOrFail($id);
            $this->cargarDatosFormulario();
            $this->showEditModal = true;
            $this->dispatch('modal-opened');
        } catch (\Exception $e) {
            \Log::error('Error al abrir modal editar: ' . $e->getMessage());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar la subvención para edición'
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

    public function verSubvencion($id)
    {
        try {
            $this->selectedSubvencion = Subvenciones::findOrFail($id);
            $this->showViewModal = true;
            $this->dispatch('modal-opened');
        } catch (\Exception $e) {
            \Log::error('Error al abrir modal ver: ' . $e->getMessage());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar los detalles de la subvención'
            ]);
        }
    }

    public function cerrarModalVer()
    {
        $this->showViewModal = false;
        $this->selectedSubvencion = null;
        $this->dispatch('modal-closed');
    }

    public function confirmarEliminar($id)
    {
        try {
            $this->selectedSubvencion = Subvenciones::findOrFail($id);
            $this->showDeleteModal = true;
            $this->dispatch('modal-opened');
        } catch (\Exception $e) {
            \Log::error('Error al abrir modal eliminar: ' . $e->getMessage());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al cargar la subvención para eliminar'
            ]);
        }
    }

    public function cerrarModalEliminar()
    {
        $this->showDeleteModal = false;
        $this->selectedSubvencion = null;
        $this->dispatch('modal-closed');
    }

    public function guardarSubvencion()
    {
        \Log::info('Método guardarSubvencion iniciado', ['time' => now()]);

        try {
            $validated = $this->validate([
                'nombre_subvencion' => 'required|string|max:255',
                'entidad_financiadora' => 'required|string|max:255',
                'monto_subvencion' => 'required|numeric|min:0',
                'fecha_inicio_subvencion' => 'required|date',
                'fecha_fin_subvencion' => 'nullable|date|after_or_equal:fecha_inicio_subvencion',
                'estado_subvencion' => 'required|in:Activo,PENDIENTE,EN_EVALUACION,APROBADA,RECHAZADA,CANCELADA,EN_EJECUCION,FINALIZADA',
                'observaciones' => 'nullable|string|max:1000',
                'codigo_subvencion' => 'nullable|string|max:100|unique:subvenciones,codigo_subvencion',
            ]);
            \Log::info('Validación exitosa', ['validated' => $validated]);

            $validated['fecha_inicio_subvencion'] = Carbon::createFromFormat('Y-m-d', $this->fecha_inicio_subvencion)->toDateString();
            if ($this->fecha_fin_subvencion) {
                $validated['fecha_fin_subvencion'] = Carbon::createFromFormat('Y-m-d', $this->fecha_fin_subvencion)->toDateString();
            }
            \Log::info('Fechas convertidas', ['inicio' => $validated['fecha_inicio_subvencion'], 'fin' => $validated['fecha_fin_subvencion'] ?? null]);

            $proyectoId = $this->id_proyecto_selected;
            if ($proyectoId && !Proyecto::where('id_proyecto', $proyectoId)->exists()) {
                throw new \Exception('El proyecto seleccionado no existe o no es válido.');
            }
            \Log::info('Proyecto ID determinado', ['proyecto_id' => $proyectoId]);

            \Log::info('Intentando crear subvención', ['data' => array_merge($validated, ['id_proyecto' => $proyectoId])]);
            $subvencion = Subvenciones::create(array_merge($validated, [
                'id_proyecto' => $proyectoId,
            ]));

            if (!$subvencion || !$subvencion->wasRecentlyCreated) {
                throw new \Exception('Fallo al crear la subvención en la base de datos.');
            }
            \Log::info('Subvención creada exitosamente', ['id' => $subvencion->id]);

            $this->cerrarModalCrear();
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Subvención creada exitosamente' . ($proyectoId ? ' y asociada al proyecto seleccionado' : ''),
                'id' => uniqid()
            ]);

            try {
                $this->codigo_subvencion = Subvenciones::generarCodigo() ?? 'SUB-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
            } catch (\Exception $e) {
                $this->codigo_subvencion = 'SUB-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
                \Log::warning('Fallo al generar código, usando valor por defecto', ['error' => $e->getMessage()]);
            }

        } catch (ValidationException $e) {
            \Log::error('Error de validación al guardar subvención', ['errors' => $e->errors()]);
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error de validación: ' . implode(', ', $e->errors()),
                'id' => uniqid()
            ]);
        } catch (\Exception $e) {
            \Log::error('Error al guardar subvención: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al crear la subvención: ' . $e->getMessage(),
                'id' => uniqid()
            ]);
        }
    }
    public function actualizarSubvencion()
    {
        try {
            if (!$this->selectedSubvencion) {
                throw new \Exception('No se ha seleccionado una subvención para actualizar');
            }

            $validated = $this->validate();

            // Convertir fechas a formato compatible con la base de datos
            $validated['fecha_inicio_subvencion'] = Carbon::parse($this->fecha_inicio_subvencion)->toDateString();
            if ($this->fecha_fin_subvencion) {
                $validated['fecha_fin_subvencion'] = Carbon::parse($this->fecha_fin_subvencion)->toDateString();
            }

            // Determinar el ID del proyecto a asociar
            $proyectoId = $this->id_proyecto_selected;

            $this->selectedSubvencion->update(array_merge($validated, [
                'id_proyecto' => $proyectoId,
            ]));

            $this->cerrarModalEditar();
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Subvención actualizada exitosamente'
            ]);

        } catch (ValidationException $e) {
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error de validación: ' . implode(', ', $e->errors())
            ]);
        } catch (\Exception $e) {
            \Log::error('Error al actualizar subvención: ' . $e->getMessage());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al actualizar la subvención: ' . $e->getMessage()
            ]);
        }
    }

    public function eliminarSubvencion()
    {
        try {
            if (!$this->selectedSubvencion) {
                throw new \Exception('No se ha seleccionado una subvención para eliminar');
            }

            $this->selectedSubvencion->delete();

            $this->cerrarModalEliminar();
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Subvención eliminada exitosamente'
            ]);

        } catch (\Exception $e) {
            \Log::error('Error al eliminar subvención: ' . $e->getMessage());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al eliminar la subvención: ' . $e->getMessage()
            ]);
        }
    }

    private function resetForm()
    {
        $this->codigo_subvencion = Subvenciones::generarCodigo() ?? 'SUB-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        $this->nombre_subvencion = '';
        $this->entidad_financiadora = '';
        $this->monto_subvencion = '';
        $this->fecha_inicio_subvencion = '';
        $this->fecha_fin_subvencion = '';
        $this->estado_subvencion = 'Activo';
        $this->observaciones = '';
        $this->id_proyecto_selected = null;
        $this->proyectoSeleccionado = null;
        $this->resetErrorBag();
    }

    private function cargarDatosFormulario()
    {
        if ($this->selectedSubvencion) {
            $this->codigo_subvencion = $this->selectedSubvencion->codigo_subvencion;
            $this->nombre_subvencion = $this->selectedSubvencion->nombre_subvencion;
            $this->entidad_financiadora = $this->selectedSubvencion->entidad_financiadora;
            $this->monto_subvencion = $this->selectedSubvencion->monto_subvencion;
            $this->fecha_inicio_subvencion = $this->selectedSubvencion->fecha_inicio_subvencion?->format('Y-m-d');
            $this->fecha_fin_subvencion = $this->selectedSubvencion->fecha_fin_subvencion?->format('Y-m-d');
            $this->estado_subvencion = $this->selectedSubvencion->estado_subvencion;
            $this->observaciones = $this->selectedSubvencion->observaciones;

            if ($this->selectedSubvencion->id_proyecto) {
                $this->id_proyecto_selected = $this->selectedSubvencion->id_proyecto;
                $this->seleccionarProyecto();
            } else {
                $this->id_proyecto_selected = null;
                $this->proyectoSeleccionado = null;
            }
        }
    }

    public function getEstadisticasProperty()
    {
        try {
            return Subvenciones::obtenerEstadisticas() ?? [
                'total' => 0,
                'activas' => 0,
                'aprobadas' => 0,
                'pendientes' => 0,
                'rechazadas' => 0,
                'este_ano' => 0,
                'monto_total_solicitado' => 0,
                'monto_total_aprobado' => 0,
                'promedio_financiacion' => 0,
                'entidades_unicas' => 0,
            ];
        } catch (\Exception $e) {
            \Log::error('Error en getEstadisticasProperty: ' . $e->getMessage());
            return [
                'total' => 0,
                'activas' => 0,
                'aprobadas' => 0,
                'pendientes' => 0,
                'rechazadas' => 0,
                'este_ano' => 0,
                'monto_total_solicitado' => 0,
                'monto_total_aprobado' => 0,
                'promedio_financiacion' => 0,
                'entidades_unicas' => 0,
            ];
        }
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
        return view('livewire.proyectos-subvenciones', [
            'subvenciones' => $this->subvenciones,
            'estadisticas' => $this->estadisticas,
            'estadosSubvencion' => $this->estadosSubvencion,
            'entidadesFinanciadoras' => $this->entidadesFinanciadoras,
            'proyectosDisponibles' => $this->proyectosDisponibles,
        ]);
    }

    public function seleccionarProyecto()
    {
        if ($this->id_proyecto_selected) {
            try {
                $this->proyectoSeleccionado = Proyecto::find($this->id_proyecto_selected);

                if ($this->proyectoSeleccionado && !$this->nombre_subvencion) {
                    $this->nombre_subvencion = "Subvención para: " . $this->proyectoSeleccionado->titulo;
                }
            } catch (\Exception $e) {
                \Log::error('Error en seleccionarProyecto: ' . $e->getMessage());
                $this->proyectoSeleccionado = null;
                $this->dispatch('mostrar-alerta', [
                    'tipo' => 'error',
                    'mensaje' => 'Error al cargar el proyecto seleccionado'
                ]);
            }
        } else {
            $this->proyectoSeleccionado = null;
            $this->nombre_subvencion = ''; // Resetear si no hay proyecto seleccionado
        }
    }
}