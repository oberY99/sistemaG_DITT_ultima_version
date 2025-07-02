<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Subvenciones;
use App\Models\Proyecto;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class ProyectosSubvenciones extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // Propiedades públicas
    public $search = '';
    public $filtroEstado = '';
    public $filtroEntidad = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $perPage = 10;

    // Estados de modales
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;

    public $selectedSubvencion = null;

    // Campos del formulario
    public $codigo_subvencion = '';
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

    // ⭐ REGLAS DE VALIDACIÓN CORREGIDAS
    protected function rules()
    {
        $rules = [
            'nombre_subvencion' => 'required|string|max:255',
            'entidad_financiadora' => 'required|string|max:255',
            'monto_subvencion' => 'required|numeric|min:0',
            'fecha_inicio_subvencion' => 'required|date',
            'fecha_fin_subvencion' => 'nullable|date|after_or_equal:fecha_inicio_subvencion',
            'estado_subvencion' => 'required|in:Activo,PENDIENTE,EN_EVALUACION,APROBADA,RECHAZADA,CANCELADA,EN_EJECUCION,FINALIZADA',
            'observaciones' => 'nullable|string|max:1000',
            'id_proyecto_selected' => 'nullable|exists:proyectos,id_proyecto',
        ];

        // ⭐ VALIDACIÓN UNIQUE CORREGIDA
        if ($this->selectedSubvencion) {
            // Para editar: excluir el registro actual usando 'id'
            $rules['codigo_subvencion'] = 'required|string|max:100|unique:proyectos_subvencionados,codigo_subvencion,' . $this->selectedSubvencion->id;
        } else {
            // Para crear: unique normal
            $rules['codigo_subvencion'] = 'required|string|max:100|unique:proyectos_subvencionados,codigo_subvencion';
        }

        return $rules;
    }

    protected $messages = [
        'nombre_subvencion.required' => 'El nombre de la subvención es obligatorio',
        'entidad_financiadora.required' => 'La entidad financiadora es obligatoria',
        'monto_subvencion.required' => 'El monto de la subvención es obligatorio',
        'monto_subvencion.min' => 'El monto debe ser mayor o igual a 0',
        'monto_subvencion.numeric' => 'El monto debe ser un número válido',
        'fecha_inicio_subvencion.required' => 'La fecha de inicio es obligatoria',
        'fecha_fin_subvencion.after_or_equal' => 'La fecha de fin debe ser posterior o igual a la fecha de inicio',
        'estado_subvencion.required' => 'El estado es obligatorio',
        'estado_subvencion.in' => 'El estado seleccionado no es válido',
        'codigo_subvencion.required' => 'El código de subvención es obligatorio',
        'codigo_subvencion.unique' => 'El código de subvención ya está en uso',
        'id_proyecto_selected.exists' => 'El proyecto seleccionado no existe',
    ];

    public function mount()
    {
        $this->codigo_subvencion = Subvenciones::generarCodigo();
    }

    // Métodos de actualización
    public function updatingSearch() { $this->resetPage(); }
    public function updatingFiltroEstado() { $this->resetPage(); }
    public function updatingFiltroEntidad() { $this->resetPage(); }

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

    // ⭐ PROPIEDADES COMPUTADAS
    public function getSubvencionesProperty()
    {
        try {
            $query = Subvenciones::query();

            if ($this->search) {
                $query->buscar($this->search);
            }

            if ($this->filtroEstado) {
                $query->porEstado($this->filtroEstado);
            }

            if ($this->filtroEntidad) {
                $query->porEntidadFinanciadora($this->filtroEntidad);
            }

            $query->orderBy($this->sortField, $this->sortDirection);

            return $query->paginate($this->perPage);
        } catch (\Exception $e) {
            \Log::error('Error en getSubvencionesProperty: ' . $e->getMessage());
            return new \Illuminate\Pagination\LengthAwarePaginator(
                collect([]), 0, $this->perPage, 1, ['path' => request()->url()]
            );
        }
    }

    public function getEstadosSubvencionProperty()
    {
        return [
            'Activo' => 'Activo', 'PENDIENTE' => 'Pendiente', 'EN_EVALUACION' => 'En Evaluación',
            'APROBADA' => 'Aprobada', 'RECHAZADA' => 'Rechazada', 'CANCELADA' => 'Cancelada',
            'EN_EJECUCION' => 'En Ejecución', 'FINALIZADA' => 'Finalizada',
        ];
    }

    public function getEntidadesFinanciadorasProperty()
    {
        try {
            return Subvenciones::obtenerEntidadesFinanciadoras()->toArray();
        } catch (\Exception $e) {
            \Log::error('Error en getEntidadesFinanciadorasProperty: ' . $e->getMessage());
            return [];
        }
    }

    public function getProyectosDisponiblesProperty()
    {
        try {
            return Proyecto::where('activo', true)->orderBy('titulo')->get();
        } catch (\Exception $e) {
            \Log::error('Error en getProyectosDisponiblesProperty: ' . $e->getMessage());
            return collect([]);
        }
    }

    // ⭐ MÉTODOS DE MODAL CORREGIDOS
    public function abrirModalCrear()
    {
        $this->resetForm();
        $this->codigo_subvencion = Subvenciones::generarCodigo();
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
            // ⭐ USAR 'id' NO 'id_proyecto'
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
            // ⭐ USAR 'id' NO 'id_proyecto'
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
            // ⭐ USAR 'id' NO 'id_proyecto'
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

    // ⭐ MÉTODO GUARDAR SUBVENCIÓN CORREGIDO
    public function guardarSubvencion()
    {
        \Log::info('=== INICIO GUARDAR SUBVENCIÓN ===', [
            'datos' => [
                'codigo_subvencion' => $this->codigo_subvencion,
                'nombre_subvencion' => $this->nombre_subvencion,
                'entidad_financiadora' => $this->entidad_financiadora,
                'monto_subvencion' => $this->monto_subvencion,
                'fecha_inicio_subvencion' => $this->fecha_inicio_subvencion,
                'fecha_fin_subvencion' => $this->fecha_fin_subvencion,
                'estado_subvencion' => $this->estado_subvencion,
                'observaciones' => $this->observaciones,
                'id_proyecto_selected' => $this->id_proyecto_selected,
            ]
        ]);

        try {
            // ⭐ VALIDACIÓN
            $validated = $this->validate($this->rules(), $this->messages);
            \Log::info('✅ Validación exitosa', $validated);

            // ⭐ VALIDACIÓN ADICIONAL DEL PROYECTO
            if ($this->id_proyecto_selected) {
                $proyecto = Proyecto::find($this->id_proyecto_selected);
                if (!$proyecto) {
                    throw new \Exception('El proyecto seleccionado no existe.');
                }
                \Log::info('✅ Proyecto validado', ['proyecto_id' => $proyecto->id_proyecto]);
            }

            // ⭐ PREPARAR DATOS PARA INSERCIÓN
            $subvencionData = [
                'codigo_subvencion' => $validated['codigo_subvencion'],
                'nombre_subvencion' => $validated['nombre_subvencion'],
                'entidad_financiadora' => $validated['entidad_financiadora'],
                'monto_subvencion' => (float) $validated['monto_subvencion'],
                'fecha_inicio_subvencion' => $validated['fecha_inicio_subvencion'],
                'fecha_fin_subvencion' => $validated['fecha_fin_subvencion'],
                'estado_subvencion' => $validated['estado_subvencion'],
                'observaciones' => $validated['observaciones'],
                'id_proyecto' => $this->id_proyecto_selected, // ⭐ PUEDE SER NULL
            ];

            \Log::info('📝 Datos preparados para inserción', $subvencionData);

            // ⭐ CREAR SUBVENCIÓN
            $subvencion = Subvenciones::create($subvencionData);

            if (!$subvencion) {
                throw new \Exception('Error al crear la subvención en la base de datos.');
            }

            \Log::info('✅ Subvención creada exitosamente', [
                'id' => $subvencion->id,  // ⭐ USAR 'id' NO 'id_proyecto'
                'codigo' => $subvencion->codigo_subvencion
            ]);

            // ⭐ CERRAR MODAL Y MOSTRAR MENSAJE
            $this->cerrarModalCrear();
            
            $mensaje = 'Subvención creada exitosamente';
            if ($this->id_proyecto_selected) {
                $mensaje .= ' y asociada al proyecto seleccionado';
            }

            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => $mensaje,
                'id' => uniqid()
            ]);

            // ⭐ LIMPIAR FORMULARIO
            $this->resetForm();
            $this->codigo_subvencion = Subvenciones::generarCodigo();

            \Log::info('=== GUARDADO COMPLETADO CON ÉXITO ===');

        } catch (ValidationException $e) {
            \Log::error('❌ Error de validación:', [
                'errors' => $e->errors(),
                'message' => $e->getMessage()
            ]);
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error de validación: ' . collect($e->errors())->flatten()->implode(', '),
                'id' => uniqid()
            ]);
            
        } catch (\Exception $e) {
            \Log::error('❌ Error general al guardar subvención:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al crear la subvención: ' . $e->getMessage(),
                'id' => uniqid()
            ]);
        }
    }

    // ⭐ MÉTODO ACTUALIZAR SUBVENCIÓN CORREGIDO
    public function actualizarSubvencion()
    {
        \Log::info('=== INICIO ACTUALIZAR SUBVENCIÓN ===');
        
        try {
            if (!$this->selectedSubvencion) {
                throw new \Exception('No se ha seleccionado una subvención para actualizar');
            }

            $validated = $this->validate($this->rules(), $this->messages);
            \Log::info('✅ Validación de actualización exitosa', $validated);

            if ($this->id_proyecto_selected) {
                $proyecto = Proyecto::find($this->id_proyecto_selected);
                if (!$proyecto) {
                    throw new \Exception('El proyecto seleccionado no existe.');
                }
            }

            $updateData = array_merge($validated, [
                'id_proyecto' => $this->id_proyecto_selected,
            ]);

            $this->selectedSubvencion->update($updateData);

            \Log::info('✅ Subvención actualizada exitosamente', [
                'id' => $this->selectedSubvencion->id  // ⭐ USAR 'id' NO 'id_proyecto'
            ]);

            $this->cerrarModalEditar();
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'success',
                'mensaje' => 'Subvención actualizada exitosamente'
            ]);

        } catch (ValidationException $e) {
            \Log::error('❌ Error de validación en actualización:', $e->errors());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error de validación: ' . collect($e->errors())->flatten()->implode(', ')
            ]);
        } catch (\Exception $e) {
            \Log::error('❌ Error al actualizar subvención: ' . $e->getMessage());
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
            \Log::error('❌ Error al eliminar subvención: ' . $e->getMessage());
            $this->dispatch('mostrar-alerta', [
                'tipo' => 'error',
                'mensaje' => 'Error al eliminar la subvención: ' . $e->getMessage()
            ]);
        }
    }

    // ⭐ MÉTODO RESET FORM MEJORADO
    private function resetForm()
    {
        $this->codigo_subvencion = '';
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
        $this->resetValidation();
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
            $this->id_proyecto_selected = $this->selectedSubvencion->id_proyecto;
            $this->seleccionarProyecto();
        }
    }

    public function getEstadisticasProperty()
    {
        try {
            return Subvenciones::obtenerEstadisticas() ?? [
                'total' => 0, 'activas' => 0, 'aprobadas' => 0, 'pendientes' => 0,
                'rechazadas' => 0, 'este_ano' => 0, 'monto_total_solicitado' => 0,
                'monto_total_aprobado' => 0, 'promedio_financiacion' => 0, 'entidades_unicas' => 0,
            ];
        } catch (\Exception $e) {
            \Log::error('Error en getEstadisticasProperty: ' . $e->getMessage());
            return [
                'total' => 0, 'activas' => 0, 'aprobadas' => 0, 'pendientes' => 0,
                'rechazadas' => 0, 'este_ano' => 0, 'monto_total_solicitado' => 0,
                'monto_total_aprobado' => 0, 'promedio_financiacion' => 0, 'entidades_unicas' => 0,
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
            if (!$this->selectedSubvencion) {
                $this->nombre_subvencion = '';
            }
        }
    }
}